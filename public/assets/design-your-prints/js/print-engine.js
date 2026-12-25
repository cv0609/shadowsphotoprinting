/**
 * print-engine.js
 * -----------------------------------------------------------------------------
 * Centralized Automatic Print Dimension & Image Quality Detection Engine.
 * Uses the exact same config and formulas as app/Services/PrintQualityService.php.
 *
 * - Reads raw EXIF orientation (1-8) from JPEG binary headers.
 * - Uses actual decoded pixels (never trusts embedded DPI metadata).
 * - Never stretches or silently crops: computes fit-within-print-area & margins.
 * - Computes horizontal & vertical PPI independently.
 */

export function getPrintConfig() {
  return window.DYP_QUALITY_CONFIG || {
    target_ppi: 300,
    mm_per_inch: 25.4,
    aspect_ratio_tolerance: 0.02,
    white_border: { border_mm: 4.0, label: '4 mm White Border' },
    thresholds: { excellent: 300, very_good: 250, good: 200, low_quality: 150 },
    canvas_thresholds: { excellent: 200, very_good: 160, good: 120, low_quality: 90 },
    statuses: {
      excellent: { label: 'Excellent', color: 'green', message: 'Excellent quality – Suitable for high-quality printing.' },
      very_good: { label: 'Very Good', color: 'green', message: 'Very good quality – Suitable for high-quality printing.' },
      good: { label: 'Good', color: 'blue', message: 'Good quality – Suitable for printing.' },
      low_quality: { label: 'Low Quality', color: 'orange', message: 'Low quality – This image may appear slightly soft.' },
      poor_quality: { label: 'Poor Quality', color: 'red', message: 'Poor quality – This image may appear blurry when printed at this size.' }
    },
    upload_limits: {
      max_file_size_mb: 50,
      max_dimension_px: 20000,
      allowed_mime_types: ['image/jpeg', 'image/png', 'image/webp', 'image/gif']
    }
  };
}

/**
 * Parse EXIF Orientation tag (0x0112) from a JPEG ArrayBuffer.
 * Returns 1 (normal) if not JPEG or no EXIF orientation tag exists.
 *
 * @param {ArrayBuffer} buffer
 * @returns {number} 1..8
 */
export function readExifOrientation(buffer) {
  const view = new DataView(buffer);
  if (view.byteLength < 12 || view.getUint16(0, false) !== 0xFFD8) {
    return 1;
  }

  let offset = 2;
  const length = view.byteLength;

  while (offset + 4 <= length) {
    const marker = view.getUint16(offset, false);
    offset += 2;

    if (marker === 0xFFE1) {
      // APP1 segment: check "Exif\0\0"
      if (offset + 8 > length) return 1;
      if (view.getUint32(offset + 2, false) !== 0x45786966) return 1;

      const tiffStart = offset + 8;
      if (tiffStart + 8 > length) return 1;
      const littleEndian = view.getUint16(tiffStart, false) === 0x4949;
      const ifdOffset = view.getUint32(tiffStart + 4, littleEndian);
      const dirStart = tiffStart + ifdOffset;
      if (dirStart + 2 > length) return 1;

      const entries = view.getUint16(dirStart, littleEndian);
      for (let i = 0; i < entries; i++) {
        const entryOffset = dirStart + 2 + i * 12;
        if (entryOffset + 12 > length) break;
        if (view.getUint16(entryOffset, littleEndian) === 0x0112) {
          const val = view.getUint16(entryOffset + 8, littleEndian);
          return val >= 1 && val <= 8 ? val : 1;
        }
      }
      return 1;
    }

    if ((marker & 0xFF00) !== 0xFF00) break;
    if (offset + 2 > length) break;
    const segLen = view.getUint16(offset, false);
    if (segLen < 2) break;
    offset += segLen;
  }

  return 1;
}

/**
 * Normalize dimensions for EXIF orientation (5, 6, 7, 8 swap width and height).
 */
export function normalizeDimensionsForExif(widthPx, heightPx, exifOrientation = 1) {
  const swapsAxes = [5, 6, 7, 8].includes(exifOrientation);
  return {
    widthPx: swapsAxes ? heightPx : widthPx,
    heightPx: swapsAxes ? widthPx : heightPx,
    exifOrientation,
    wasRotated: swapsAxes
  };
}

export function detectOrientation(widthPx, heightPx) {
  if (heightPx > widthPx) return 'portrait';
  if (widthPx > heightPx) return 'landscape';
  return 'square';
}

/**
 * Decode an uploaded File once, read EXIF orientation, generate a lightweight
 * oriented thumbnail DataURL/ObjectURL, and return validated metadata.
 * Preserves the original File object untouched for final print production.
 *
 * @param {File} file
 * @returns {Promise<object>}
 */
export async function inspectUploadedImage(file) {
  const cfg = getPrintConfig();
  const limits = cfg.upload_limits || {};
  const maxBytes = (limits.max_file_size_mb || 50) * 1024 * 1024;
  const maxDim = limits.max_dimension_px || 20000;
  const allowed = limits.allowed_mime_types || ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];

  if (!file || (file.type && !allowed.includes(file.type))) {
    throw new Error(`Unsupported file format (${file?.type || 'unknown'}). Please upload JPG, PNG, or WebP.`);
  }
  if (file.size <= 0) {
    throw new Error(`"${file.name}" appears to be empty or corrupted.`);
  }
  if (file.size > maxBytes) {
    throw new Error(`"${file.name}" exceeds the ${limits.max_file_size_mb || 50} MB upload limit.`);
  }

  // Read only first 128 KB for EXIF orientation (fast even for 50 MB photos)
  const headerSlice = file.slice(0, 131072);
  const headerBuf = await headerSlice.arrayBuffer();
  const exifOrientation = readExifOrientation(headerBuf);

  let rawWidth = 0;
  let rawHeight = 0;
  let bitmap = null;

  try {
    if (typeof createImageBitmap === 'function') {
      bitmap = await createImageBitmap(file, { imageOrientation: 'none' });
      rawWidth = bitmap.width;
      rawHeight = bitmap.height;
    }
  } catch {
    bitmap = null;
  }

  let fallbackUrl = null;
  let fallbackImg = null;
  if (!bitmap) {
    fallbackUrl = URL.createObjectURL(file);
    fallbackImg = await new Promise((resolve, reject) => {
      const img = new Image();
      img.onload = () => resolve(img);
      img.onerror = () => reject(new Error(`Unable to decode "${file.name}". The file may be corrupted.`));
      img.src = fallbackUrl;
    });
    // Browser Image() already applies EXIF orientation in modern engines
    rawWidth = fallbackImg.naturalWidth;
    rawHeight = fallbackImg.naturalHeight;
  }

  const normalized = bitmap
    ? normalizeDimensionsForExif(rawWidth, rawHeight, exifOrientation)
    : { widthPx: rawWidth, heightPx: rawHeight, exifOrientation, wasRotated: false };

  if (normalized.widthPx <= 0 || normalized.heightPx <= 0) {
    if (bitmap) bitmap.close();
    if (fallbackUrl) URL.revokeObjectURL(fallbackUrl);
    throw new Error(`Invalid dimensions in "${file.name}".`);
  }
  if (normalized.widthPx > maxDim || normalized.heightPx > maxDim) {
    if (bitmap) bitmap.close();
    if (fallbackUrl) URL.revokeObjectURL(fallbackUrl);
    throw new Error(`"${file.name}" (${normalized.widthPx}×${normalized.heightPx} px) exceeds the ${maxDim} px limit.`);
  }

  // Build single cached lightweight preview thumbnail (max 480px) with EXIF rotation applied once
  const thumbMax = 480;
  const scale = Math.min(1, thumbMax / Math.max(normalized.widthPx, normalized.heightPx));
  const thumbW = Math.max(1, Math.round(normalized.widthPx * scale));
  const thumbH = Math.max(1, Math.round(normalized.heightPx * scale));

  const canvas = document.createElement('canvas');
  canvas.width = thumbW;
  canvas.height = thumbH;
  const ctx = canvas.getContext('2d');

  if (bitmap) {
    applyExifCanvasTransform(ctx, exifOrientation, thumbW, thumbH);
    const drawW = [5, 6, 7, 8].includes(exifOrientation) ? thumbH : thumbW;
    const drawH = [5, 6, 7, 8].includes(exifOrientation) ? thumbW : thumbH;
    ctx.drawImage(bitmap, 0, 0, drawW, drawH);
    bitmap.close();
  } else if (fallbackImg) {
    ctx.drawImage(fallbackImg, 0, 0, thumbW, thumbH);
    URL.revokeObjectURL(fallbackUrl);
  }

  const previewUrl = canvas.toDataURL('image/jpeg', 0.86);

  return {
    filename: file.name,
    format: (file.type || '').replace('image/', '').toUpperCase() || 'IMAGE',
    fileSizeBytes: file.size,
    widthPx: normalized.widthPx,
    heightPx: normalized.heightPx,
    exifOrientation,
    orientation: detectOrientation(normalized.widthPx, normalized.heightPx),
    previewUrl
  };
}

function applyExifCanvasTransform(ctx, orientation, w, h) {
  switch (orientation) {
    case 2: ctx.transform(-1, 0, 0, 1, w, 0); break;
    case 3: ctx.transform(-1, 0, 0, -1, w, h); break;
    case 4: ctx.transform(1, 0, 0, -1, 0, h); break;
    case 5: ctx.transform(0, 1, 1, 0, 0, 0); break;
    case 6: ctx.transform(0, 1, -1, 0, w, 0); break;
    case 7: ctx.transform(0, -1, -1, 0, w, h); break;
    case 8: ctx.transform(0, -1, 1, 0, 0, h); break;
    default: break;
  }
}

export function getThresholdsForCategory(config = getPrintConfig(), isCanvas = false) {
  if (isCanvas) {
    return config.canvas_thresholds || { excellent: 200, very_good: 160, good: 120, low_quality: 90 };
  }
  return config.thresholds || { excellent: 300, very_good: 250, good: 200, low_quality: 150 };
}

/**
 * Classify effective PPI using admin config thresholds.
 */
export function classifyQuality(effectivePpi, config = getPrintConfig(), isCanvas = false) {
  const t = getThresholdsForCategory(config, isCanvas);
  const s = config.statuses || {};

  let key = 'poor_quality';
  if (effectivePpi >= (t.excellent ?? 300)) key = 'excellent';
  else if (effectivePpi >= (t.very_good ?? 250)) key = 'very_good';
  else if (effectivePpi >= (t.good ?? 200)) key = 'good';
  else if (effectivePpi >= (t.low_quality ?? 150)) key = 'low_quality';

  const meta = s[key] || { label: key, color: 'red', message: '' };
  return {
    status: key,
    label: meta.label,
    color: meta.color,
    message: meta.message
  };
}

/**
 * Core Print Dimension & Quality Calculation (mirrors PrintQualityService::calculate 1:1).
 */
export function calculatePrintMetrics({
  sourceWidthPx,
  sourceHeightPx,
  printWidthIn,
  printHeightIn,
  borderMm = 0,
  targetPpi = null,
  printOrientation = null,
  isCanvas = false,
  config = getPrintConfig()
}) {
  const mmPerInch = config.mm_per_inch ?? 25.4;
  const tPpi = targetPpi ?? (config.target_ppi ?? 300);

  let finishedWidthIn = printWidthIn;
  let finishedHeightIn = printHeightIn;
  if (printOrientation === 'portrait' && finishedWidthIn > finishedHeightIn) {
    [finishedWidthIn, finishedHeightIn] = [finishedHeightIn, finishedWidthIn];
  } else if (printOrientation === 'landscape' && finishedHeightIn > finishedWidthIn) {
    [finishedWidthIn, finishedHeightIn] = [finishedHeightIn, finishedWidthIn];
  }

  const borderTotalMm = Math.max(0, borderMm) * 2;
  const borderTotalIn = borderTotalMm / mmPerInch;
  const printableWidthIn = Math.max(0.01, finishedWidthIn - borderTotalIn);
  const printableHeightIn = Math.max(0.01, finishedHeightIn - borderTotalIn);

  const requiredWidthPx = Math.round(printableWidthIn * tPpi);
  const requiredHeightPx = Math.round(printableHeightIn * tPpi);

  const imageRatio = sourceWidthPx / sourceHeightPx;
  const printRatio = printableWidthIn / printableHeightIn;
  const tolerance = config.aspect_ratio_tolerance ?? 0.02;
  const ratioDiffFraction = Math.abs(imageRatio - printRatio) / printRatio;
  const aspectCompatible = ratioDiffFraction <= tolerance;

  const imageOrientation = detectOrientation(sourceWidthPx, sourceHeightPx);
  const targetOrientation = detectOrientation(
    Math.round(printableWidthIn * 1000),
    Math.round(printableHeightIn * 1000)
  );
  const orientationMismatch =
    (imageOrientation === 'portrait' && targetOrientation === 'landscape') ||
    (imageOrientation === 'landscape' && targetOrientation === 'portrait');

  let fittedWidthIn, fittedHeightIn, marginXIn, marginYIn;
  if (imageRatio >= printRatio) {
    fittedWidthIn = printableWidthIn;
    fittedHeightIn = printableWidthIn / imageRatio;
    marginXIn = 0;
    marginYIn = Math.max(0, printableHeightIn - fittedHeightIn);
  } else {
    fittedHeightIn = printableHeightIn;
    fittedWidthIn = printableHeightIn * imageRatio;
    marginXIn = Math.max(0, printableWidthIn - fittedWidthIn);
    marginYIn = 0;
  }

  // Effective PPI for proportional fit-within printing = Source Pixels / Actual Fitted Print Inches
  const horizontalPpi = Math.round((sourceWidthPx / fittedWidthIn) * 100) / 100;
  const verticalPpi = Math.round((sourceHeightPx / fittedHeightIn) * 100) / 100;
  const effectivePpi = Math.round(Math.min(horizontalPpi, verticalPpi) * 100) / 100;

  const fitRequiredWidthPx = Math.round(fittedWidthIn * tPpi);
  const fitRequiredHeightPx = Math.round(fittedHeightIn * tPpi);

  const marginXMm = Math.round(marginXIn * mmPerInch * 100) / 100;
  const marginYMm = Math.round(marginYIn * mmPerInch * 100) / 100;

  let aspectMessage = 'Exact fit – Image aspect ratio matches the print area.';
  if (!aspectCompatible) {
    const imgR = imageRatio.toFixed(2);
    const prtR = printRatio.toFixed(2);
    if (orientationMismatch) {
      aspectMessage = `Orientation & aspect ratio mismatch (${imgR}:1 image vs ${prtR}:1 print). Full image is preserved; unprinted areas remain white margins (~${Math.max(marginXMm, marginYMm).toFixed(1)} mm total).`;
    } else if (marginYMm > 0.1) {
      aspectMessage = `Aspect ratio difference (${imgR}:1 vs ${prtR}:1). Full image fits width with ~${marginYMm.toFixed(1)} mm unprinted white top/bottom margin.`;
    } else {
      aspectMessage = `Aspect ratio difference (${imgR}:1 vs ${prtR}:1). Full image fits height with ~${marginXMm.toFixed(1)} mm unprinted white left/right margin.`;
    }
  }

  const quality = classifyQuality(effectivePpi, config, isCanvas);

  return {
    sourceWidthPx,
    sourceHeightPx,
    imageOrientation,
    printOrientation: targetOrientation,
    finishedWidthIn: Math.round(finishedWidthIn * 10000) / 10000,
    finishedHeightIn: Math.round(finishedHeightIn * 10000) / 10000,
    finishedWidthMm: Math.round(finishedWidthIn * mmPerInch * 100) / 100,
    finishedHeightMm: Math.round(finishedHeightIn * mmPerInch * 100) / 100,
    borderMm,
    printableWidthIn: Math.round(printableWidthIn * 10000) / 10000,
    printableHeightIn: Math.round(printableHeightIn * 10000) / 10000,
    printableWidthMm: Math.round(printableWidthIn * mmPerInch * 100) / 100,
    printableHeightMm: Math.round(printableHeightIn * mmPerInch * 100) / 100,
    targetPpi: tPpi,
    requiredWidthPx,
    requiredHeightPx,
    fitRequiredWidthPx,
    fitRequiredHeightPx,
    horizontalPpi,
    verticalPpi,
    effectivePpi,
    imageAspectRatio: Math.round(imageRatio * 10000) / 10000,
    printAspectRatio: Math.round(printRatio * 10000) / 10000,
    aspectCompatible,
    orientationMismatch,
    fillsCompleteArea: aspectCompatible,
    fittedWidthIn,
    fittedHeightIn,
    unprintedMarginXIn: Math.round(marginXIn * 10000) / 10000,
    unprintedMarginYIn: Math.round(marginYIn * 10000) / 10000,
    unprintedMarginXMm: marginXMm,
    unprintedMarginYMm: marginYMm,
    topMarginIn: Math.round((marginYIn / 2) * 10000) / 10000,
    bottomMarginIn: Math.round((marginYIn / 2) * 10000) / 10000,
    leftMarginIn: Math.round((marginXIn / 2) * 10000) / 10000,
    rightMarginIn: Math.round((marginXIn / 2) * 10000) / 10000,
    topMarginMm: Math.round((marginYMm / 2) * 100) / 100,
    bottomMarginMm: Math.round((marginYMm / 2) * 100) / 100,
    leftMarginMm: Math.round((marginXMm / 2) * 100) / 100,
    rightMarginMm: Math.round((marginXMm / 2) * 100) / 100,
    aspectMessage,
    qualityStatus: quality.status,
    qualityLabel: quality.label,
    qualityColor: quality.color,
    qualityMessage: quality.message
  };
}

/**
 * Cover-fit calculation for Fill Print Area mode:
 * - Scales proportionally to completely cover printableWidthIn × printableHeightIn
 * - Calculates exact source pixel cropRect (x, y, width, height) based on fillOffsetX/Y (-1..+1)
 * - Effective PPI = cropped source pixels / printable print inches (e.g. 3600 / 5 = 720 PPI)
 */
export function calculateFillPrintMetrics({
  sourceWidthPx,
  sourceHeightPx,
  printWidthIn,
  printHeightIn,
  borderMm = 0,
  printOrientation = null,
  fillOffsetX = 0,
  fillOffsetY = 0,
  fillZoom = 1,
  isCanvas = false,
  config = getPrintConfig()
}) {
  const base = calculatePrintMetrics({
    sourceWidthPx,
    sourceHeightPx,
    printWidthIn,
    printHeightIn,
    borderMm,
    printOrientation,
    isCanvas,
    config
  });

  const printableW = base.printableWidthIn;
  const printableH = base.printableHeightIn;
  const imgRatio = sourceWidthPx / sourceHeightPx;
  const printRatio = printableW / printableH;
  const zoom = Math.max(1, Math.min(3, Number(fillZoom) || 1));

  let baseCropWidthPx, baseCropHeightPx;
  if (imgRatio >= printRatio) {
    baseCropHeightPx = sourceHeightPx;
    baseCropWidthPx = Math.min(sourceWidthPx, Math.max(1, Math.round(sourceHeightPx * printRatio)));
  } else {
    baseCropWidthPx = sourceWidthPx;
    baseCropHeightPx = Math.min(sourceHeightPx, Math.max(1, Math.round(sourceWidthPx / printRatio)));
  }

  const cropWidthPx = Math.min(sourceWidthPx, Math.max(1, Math.round(baseCropWidthPx / zoom)));
  const cropHeightPx = Math.min(sourceHeightPx, Math.max(1, Math.round(baseCropHeightPx / zoom)));

  const clampOffX = Math.max(-1, Math.min(1, Number(fillOffsetX) || 0));
  const clampOffY = Math.max(-1, Math.min(1, Number(fillOffsetY) || 0));
  const excessX = Math.max(0, sourceWidthPx - cropWidthPx);
  const excessY = Math.max(0, sourceHeightPx - cropHeightPx);
  const cropX = Math.round((excessX / 2) * (1 - clampOffX));
  const cropY = Math.round((excessY / 2) * (1 - clampOffY));

  const horizontalPpi = Math.round((cropWidthPx / printableW) * 100) / 100;
  const verticalPpi = Math.round((cropHeightPx / printableH) * 100) / 100;
  const effectivePpi = Math.round(Math.min(horizontalPpi, verticalPpi) * 100) / 100;
  const quality = classifyQuality(effectivePpi, config, isCanvas);

  return {
    ...base,
    fitMode: 'fill',
    horizontalPpi,
    verticalPpi,
    effectivePpi,
    fillsCompleteArea: true,
    fittedWidthIn: printableW,
    fittedHeightIn: printableH,
    unprintedMarginXIn: 0,
    unprintedMarginYIn: 0,
    unprintedMarginXMm: 0,
    unprintedMarginYMm: 0,
    topMarginIn: 0,
    bottomMarginIn: 0,
    leftMarginIn: 0,
    rightMarginIn: 0,
    topMarginMm: 0,
    bottomMarginMm: 0,
    leftMarginMm: 0,
    rightMarginMm: 0,
    cropRect: {
      x: cropX,
      y: cropY,
      width: cropWidthPx,
      height: cropHeightPx,
      sourceWidthPx,
      sourceHeightPx
    },
    qualityStatus: quality.status,
    qualityLabel: quality.label,
    qualityColor: quality.color,
    qualityMessage: quality.message
  };
}

/**
 * Recommend a smaller size ONLY if calculation confirms it strictly improves effective PPI.
 */
export function recommendBetterSize({
  sourceWidthPx,
  sourceHeightPx,
  availableSizes,
  currentSizeId,
  currentEffectivePpi,
  borderMm = 0,
  printOrientation = null,
  isCanvas = false,
  config = getPrintConfig()
}) {
  const goodMin = getThresholdsForCategory(config, isCanvas).good ?? 200;
  let bestGood = null;
  let bestGoodArea = -1;
  let bestHigher = null;
  let bestHigherVal = currentEffectivePpi;

  for (const s of availableSizes || []) {
    if (s.id === currentSizeId) continue;
    const candidateBorderMm = (typeof s.hasBorder === 'boolean')
      ? (s.hasBorder ? (config.white_border?.border_mm ?? 4.0) : 0)
      : borderMm;

    const calc = calculatePrintMetrics({
      sourceWidthPx,
      sourceHeightPx,
      printWidthIn: s.widthIn,
      printHeightIn: s.heightIn,
      borderMm: candidateBorderMm,
      printOrientation,
      isCanvas,
      config
    });

    if (calc.effectivePpi <= currentEffectivePpi + 0.5) continue;

    const area = s.widthIn * s.heightIn;
    if (calc.effectivePpi >= goodMin && area > bestGoodArea) {
      bestGood = s;
      bestGoodArea = area;
    } else if (calc.effectivePpi > bestHigherVal) {
      bestHigher = s;
      bestHigherVal = calc.effectivePpi;
    }
  }

  return bestGood || bestHigher;
}

/**
 * Find the closest aspect-ratio size in the same category when large margins exist,
 * preferring sizes that maintain Good+ resolution (>= 200 PPI).
 */
export function findBestAspectFitSize({
  sourceWidthPx,
  sourceHeightPx,
  availableSizes,
  currentSizeId,
  borderMm = 0,
  printOrientation = null,
  isCanvas = false,
  config = getPrintConfig()
}) {
  const goodMin = getThresholdsForCategory(config, isCanvas).good ?? 200;
  let best = null;
  let bestMetrics = null;
  let bestDiff = Infinity;

  for (const s of availableSizes || []) {
    if (s.id === currentSizeId) continue;
    const calc = calculatePrintMetrics({
      sourceWidthPx,
      sourceHeightPx,
      printWidthIn: s.widthIn,
      printHeightIn: s.heightIn,
      borderMm: s.hasBorder ? (config.white_border?.border_mm ?? 4.0) : borderMm,
      printOrientation,
      isCanvas,
      config
    });

    if (calc.effectivePpi < goodMin) continue;
    const diff = Math.abs(calc.imageAspectRatio - calc.printAspectRatio) / calc.printAspectRatio;
    if (diff < bestDiff && diff < 0.12) {
      bestDiff = diff;
      best = s;
      bestMetrics = calc;
    }
  }

  return best ? { size: best, metrics: bestMetrics } : null;
}

export function formatFileSize(bytes) {
  if (bytes < 1024) return `${bytes} B`;
  if (bytes < 1024 * 1024) return `${(bytes / 1024).toFixed(1)} KB`;
  return `${(bytes / (1024 * 1024)).toFixed(2)} MB`;
}

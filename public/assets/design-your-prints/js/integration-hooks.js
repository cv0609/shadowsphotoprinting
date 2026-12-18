/**
 * integration-hooks.js
 * -----------------------------------------------------------------------------
 * Integration boundary for Shadows Photo Printing.
 * Connects frontend calculation payloads with Laravel Session temImages,
 * PrintQualityService validation, and CartController::addToCart.
 */

export function buildOrderLinePayload(item, metrics) {
  return {
    fileKey: item.id,
    imageUrl: item.serverUrl || null,
    originalFilename: item.filename,
    format: item.format,
    fileSizeBytes: item.fileSizeBytes,
    sourceWidthPx: item.naturalWidth,
    sourceHeightPx: item.naturalHeight,
    exifOrientation: item.exifOrientation,
    imageOrientation: item.imageOrientation,
    productId: item.sizeObj?.productId ?? null,
    category: item.categoryId,
    categoryName: item.categoryObj?.name || item.categoryId,
    size: item.sizeId,
    sizeLabel: item.sizeObj?.label || item.sizeId,
    printOrientation: item.printOrientation,
    fitMode: item.fitMode || 'fit',
    isCropped: Boolean(item.isCropped),
    fillOffsetX: Number(item.fillOffsetX || 0),
    fillOffsetY: Number(item.fillOffsetY || 0),
    fillZoom: Number(item.fillZoom || 1),
    cropRect: metrics.cropRect || null,
    isPackage: Boolean(item.sizeObj?.isPackage),
    packageProductId: item.sizeObj?.packageProductId ?? null,
    packagePrice: item.sizeObj?.packagePrice ?? null,
    dbCategoryId: item.sizeObj?.dbCategoryId ?? null,
    quantity: item.quantity,
    borderMm: metrics.borderMm,
    borderOption: item.categoryObj?.isCanvas
      ? `canvas_${item.canvasEdge}`
      : (item.border4mm ? '4mm_white_border' : 'none'),
    finishedWidthIn: metrics.finishedWidthIn,
    finishedHeightIn: metrics.finishedHeightIn,
    printableWidthIn: metrics.printableWidthIn,
    printableHeightIn: metrics.printableHeightIn,
    horizontalPpi: metrics.horizontalPpi,
    verticalPpi: metrics.verticalPpi,
    effectivePpi: metrics.effectivePpi,
    aspectCompatible: metrics.aspectCompatible,
    fillsCompleteArea: metrics.fillsCompleteArea,
    unprintedMarginXMm: metrics.unprintedMarginXMm,
    unprintedMarginYMm: metrics.unprintedMarginYMm,
    qualityStatus: metrics.qualityStatus,
    qualityLabel: metrics.qualityLabel
  };
}

export function getPrice(item) {
  const unit = item?.unitPrice !== undefined && item?.unitPrice !== null
    ? parseFloat(item.unitPrice)
    : null;
  const qty = Math.max(0, parseInt(item?.quantity || 0, 10));

  if (unit !== null && !Number.isNaN(unit)) {
    const lineTotal = Math.round(unit * qty * 100) / 100;
    return {
      unitPrice: unit,
      lineTotal,
      displayText: `$${lineTotal.toFixed(2)}`
    };
  }

  return {
    unitPrice: null,
    lineTotal: null,
    displayText: 'Price shown at cart'
  };
}

export async function addToCart(items, rawItems = []) {
  try {
    const formData = new FormData();
    const attachedKeys = new Set();
    const linePayload = [];

    for (const line of items) {
      if (!line.fileKey || !line.productId || !line.quantity) continue;
      linePayload.push({
        fileKey: line.fileKey,
        imageUrl: line.imageUrl || null,
        productId: line.productId,
        quantity: line.quantity,
        category: line.category,
        sizeLabel: line.sizeLabel,
        effectivePpi: line.effectivePpi,
        fitMode: line.fitMode || 'fit',
        isCropped: Boolean(line.isCropped),
        fillOffsetX: Number(line.fillOffsetX || 0),
        fillOffsetY: Number(line.fillOffsetY || 0),
        fillZoom: Number(line.fillZoom || 1),
        cropRect: line.cropRect || null,
        isPackage: Boolean(line.isPackage),
        packageProductId: line.packageProductId ?? null,
        packagePrice: line.packagePrice ?? null,
        dbCategoryId: line.dbCategoryId ?? null,
        printableWidthIn: line.printableWidthIn,
        printableHeightIn: line.printableHeightIn,
        borderMm: line.borderMm ?? 0
      });

      if (!line.imageUrl && !attachedKeys.has(line.fileKey)) {
        const sourceItem = rawItems.find((r) => r.id === line.fileKey);
        if (sourceItem?.croppedBlob) {
          formData.append(`files[${line.fileKey}]`, sourceItem.croppedBlob, sourceItem.croppedFilename || sourceItem.filename);
          attachedKeys.add(line.fileKey);
        } else if (sourceItem?.file) {
          formData.append(`files[${line.fileKey}]`, sourceItem.file, sourceItem.filename);
          attachedKeys.add(line.fileKey);
        }
      }
    }

    formData.append('lines', JSON.stringify(linePayload));

    const res = await fetch('/design-your-prints/add-to-cart', {
      method: 'POST',
      headers: {
        'Accept': 'application/json',
        'X-CSRF-TOKEN': window.DYP_CSRF_TOKEN || ''
      },
      body: formData
    });

    const data = await res.json();
    if (!res.ok || data.error) {
      return {
        ok: false,
        countryConflict: Boolean(data.country_conflict),
        message: data.message || 'Unable to add items to cart. Please try again.'
      };
    }

    if (data.count !== undefined) {
      document.querySelectorAll('.kt-cart-total').forEach((badge) => {
        badge.textContent = String(data.count);
      });
    }

    if (data.ecommerce && Array.isArray(data.ecommerce.items) && data.ecommerce.items.length > 0 && typeof window.dypPushEcommerce === 'function') {
      window.dypPushEcommerce('add_to_cart', data.ecommerce);
    }

    return {
      ok: true,
      count: data.count,
      redirect: data.redirect || '/cart',
      message: data.message || 'Items added to cart successfully!'
    };
  } catch (err) {
    console.error('[Design Your Prints] addToCart error:', err);
    return {
      ok: false,
      message: 'Network error while adding items to cart.'
    };
  }
}

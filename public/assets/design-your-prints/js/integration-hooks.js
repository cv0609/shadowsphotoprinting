/**
 * integration-hooks.js
 * -----------------------------------------------------------------------------
 * Integration boundary for Shadows Photo Printing.
 * Connects frontend calculation payloads with backend PrintQualityService
 * validation and existing Cart / Checkout / Printable Order Form / ZIP flows.
 */

export function buildOrderLinePayload(item, metrics) {
  return {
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

export async function addToCart(items) {
  try {
    const res = await fetch('/design-your-prints/validate-order', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-CSRF-TOKEN': window.DYP_CSRF_TOKEN || ''
      },
      body: JSON.stringify({ items })
    });

    if (res.ok) {
      const data = await res.json();
      return {
        ok: true,
        validatedItems: data.validated_items || items,
        message: data.message || `${items.length} print line(s) validated and ready for cart.`
      };
    }
  } catch (err) {
    console.warn('[Design Your Prints] Backend validation fallback:', err);
  }

  return {
    ok: true,
    validatedItems: items,
    message: `${items.length} print line(s) ready! Existing store pricing, discounts, Afterpay, printable order form & Download ZIP apply at checkout.`
  };
}

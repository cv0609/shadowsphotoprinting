/**
 * app.js
 * Main controller for the Automatic Print Dimension & Image Quality Detection System.
 * - Zero manual cropping, zero stretching, zero silent cropping.
 * - Uses print-engine.js (EXIF + decoded pixels + fit-within-area + independent H/V PPI).
 */

import {
  getPrintConfig,
  inspectUploadedImage,
  calculatePrintMetrics,
  recommendBetterSize,
  formatFileSize
} from './print-engine.js';
import { Canvas3DPreview } from './canvas3d.js';
import { buildOrderLinePayload, getPrice, addToCart } from './integration-hooks.js';

const state = {
  catalog: null,
  items: [],
  activeIndex: -1,
  viewMode: '2d',
  onlyWarnings: false,
  recommendedSizeId: null
};

const el = {
  dropZone: document.getElementById('dropZone'),
  fileInput: document.getElementById('fileInput'),
  uploadErrorBanner: document.getElementById('uploadErrorBanner'),
  btnAddMore: document.getElementById('btnAddMore'),
  emptyState: document.getElementById('emptyState'),
  workspace: document.getElementById('workspace'),
  thumbnailList: document.getElementById('thumbnailList'),
  photoCount: document.getElementById('photoCount'),
  orderItemCount: document.getElementById('orderItemCount'),
  qualitySummaryText: document.getElementById('qualitySummaryText'),
  filterLowQuality: document.getElementById('filterLowQuality'),
  activeFileName: document.getElementById('activeFileName'),
  activeFileMeta: document.getElementById('activeFileMeta'),
  btnToggleOrientation: document.getElementById('btnToggleOrientation'),
  orientationLabel: document.getElementById('orientationLabel'),
  qualityBanner: document.getElementById('qualityBanner'),
  qualityBadge: document.getElementById('qualityBadge'),
  qualityMessage: document.getElementById('qualityMessage'),
  qualityPpi: document.getElementById('qualityPpi'),
  qualityActionRow: document.getElementById('qualityActionRow'),
  qualityPixelNote: document.getElementById('qualityPixelNote'),
  btnUseRecommendedSize: document.getElementById('btnUseRecommendedSize'),
  aspectBanner: document.getElementById('aspectBanner'),
  aspectBadge: document.getElementById('aspectBadge'),
  aspectMessage: document.getElementById('aspectMessage'),
  stageViewTabs: document.getElementById('stageViewTabs'),
  tab2dPreview: document.getElementById('tab2dPreview'),
  tab3dCanvas: document.getElementById('tab3dCanvas'),
  fitStageWrapper: document.getElementById('fitStageWrapper'),
  fitFrameOuter: document.getElementById('fitFrameOuter'),
  fitPrintableArea: document.getElementById('fitPrintableArea'),
  fitPreviewImg: document.getElementById('fitPreviewImg'),
  fitFrameLabel: document.getElementById('fitFrameLabel'),
  fitStageTip: document.getElementById('fitStageTip'),
  canvas3dWrapper: document.getElementById('canvas3dWrapper'),
  canvas3dScene: document.getElementById('canvas3dScene'),
  canvas3dBox: document.getElementById('canvas3dBox'),
  c3dFront: document.getElementById('c3dFrontImg'),
  c3dTop: document.getElementById('c3dTop'),
  c3dBottom: document.getElementById('c3dBottom'),
  c3dLeft: document.getElementById('c3dLeft'),
  c3dRight: document.getElementById('c3dRight'),
  c3dBack: document.getElementById('c3dBack'),
  btn3dZoomOut: document.getElementById('btn3dZoomOut'),
  btn3dZoomIn: document.getElementById('btn3dZoomIn'),
  c3dZoomLabel: document.getElementById('c3dZoomLabel'),
  btnReset3d: document.getElementById('btnReset3d'),
  metricSourceDim: document.getElementById('metricSourceDim'),
  metricFinishedSize: document.getElementById('metricFinishedSize'),
  metricPrintableArea: document.getElementById('metricPrintableArea'),
  metricRequiredPx: document.getElementById('metricRequiredPx'),
  metricEffectivePpi: document.getElementById('metricEffectivePpi'),
  metricAspectRatio: document.getElementById('metricAspectRatio'),
  categorySelect: document.getElementById('categorySelect'),
  productsTableBody: document.getElementById('productsTableBody'),
  borderGroup: document.getElementById('borderGroup'),
  borderCheckbox: document.getElementById('borderCheckbox'),
  canvasEdgeGroup: document.getElementById('canvasEdgeGroup'),
  canvasEdgeSelect: document.getElementById('canvasEdgeSelect'),
  canvasEdgeDesc: document.getElementById('canvasEdgeDesc'),
  btnApplyAll: document.getElementById('btnApplyAll'),
  applyAllFeedback: document.getElementById('applyAllFeedback'),
  cartHeaderItems: document.getElementById('cartHeaderItems'),
  itemPriceLabel: document.getElementById('itemPriceLabel'),
  btnPanelAddToCart: document.getElementById('btnPanelAddToCart'),
  btnRemoveActive: document.getElementById('btnRemoveActive'),
  btnViewOrderJson: document.getElementById('btnViewOrderJson'),
  btnAddToCart: document.getElementById('btnAddToCart'),
  stickyCartBar: document.getElementById('stickyCartBar'),
  stickySummaryText: document.getElementById('stickySummaryText'),
  btnStickyAddToCart: document.getElementById('btnStickyAddToCart'),
  jsonModal: document.getElementById('jsonModal'),
  jsonModalBackdrop: document.getElementById('jsonModalBackdrop'),
  btnCloseModal: document.getElementById('btnCloseModal'),
  btnCloseModalFooter: document.getElementById('btnCloseModalFooter'),
  btnCopyJson: document.getElementById('btnCopyJson'),
  jsonOutput: document.getElementById('jsonOutput')
};

const canvas3d = new Canvas3DPreview({
  sceneEl: el.canvas3dScene,
  boxEl: el.canvas3dBox,
  faces: {
    front: el.c3dFront,
    back: el.c3dBack,
    top: el.c3dTop,
    bottom: el.c3dBottom,
    left: el.c3dLeft,
    right: el.c3dRight
  },
  onZoomChange: (zoom) => {
    if (el.c3dZoomLabel) el.c3dZoomLabel.textContent = `${Math.round(zoom * 100)}%`;
  }
});

async function init() {
  const res = await fetch('/assets/design-your-prints/config/print-catalog.json');
  const jsonCatalog = await res.json();

  // Merge dynamic DB categories/sizes if provided by Laravel, otherwise use JSON catalog
  if (window.DYP_DB_CATALOG && Array.isArray(window.DYP_DB_CATALOG.categories) && window.DYP_DB_CATALOG.categories.length) {
    state.catalog = {
      ...jsonCatalog,
      categories: window.DYP_DB_CATALOG.categories
    };
  } else {
    state.catalog = jsonCatalog;
  }

  populateCategories();
  populateCanvasEdges();
  bindEvents();
}

function populateCategories() {
  el.categorySelect.innerHTML = '';
  for (const cat of state.catalog.categories) {
    const opt = document.createElement('option');
    opt.value = cat.id;
    opt.textContent = cat.name;
    el.categorySelect.appendChild(opt);
  }
}

function populateCanvasEdges() {
  el.canvasEdgeSelect.innerHTML = '';
  for (const edge of state.catalog.canvasSettings.edgeStyles) {
    const opt = document.createElement('option');
    opt.value = edge.id;
    opt.textContent = edge.label;
    el.canvasEdgeSelect.appendChild(opt);
  }
}

function getCategory(categoryId) {
  return state.catalog.categories.find((c) => c.id === categoryId) || state.catalog.categories[0];
}

function getSize(categoryObj, sizeId) {
  return categoryObj.sizes.find((s) => s.id === sizeId) || categoryObj.sizes[0];
}

function createDefaultSizesQty(categoryObj, activeSizeId = null) {
  const map = {};
  categoryObj.sizes.forEach((s, idx) => {
    map[s.id] = activeSizeId ? (s.id === activeSizeId ? 1 : 0) : (idx === 0 ? 1 : 0);
  });
  return map;
}

function getItemTotalQty(item) {
  return Object.values(item.sizesQty || {}).reduce((sum, q) => sum + Math.max(0, parseInt(q || 0, 10)), 0);
}

function getBorderMmForItem(item) {
  const cfg = getPrintConfig();
  return (item.categoryObj?.supportsBorder && item.border4mm)
    ? (cfg.white_border?.border_mm ?? 4.0)
    : 0;
}

function computeItemMetrics(item, sizeObj = item.sizeObj) {
  return calculatePrintMetrics({
    sourceWidthPx: item.naturalWidth,
    sourceHeightPx: item.naturalHeight,
    printWidthIn: sizeObj.widthIn,
    printHeightIn: sizeObj.heightIn,
    borderMm: getBorderMmForItem(item),
    printOrientation: item.printOrientation
  });
}

function bindEvents() {
  window.addEventListener('beforeunload', (e) => {
    if (state.items.length > 0) {
      e.preventDefault();
      e.returnValue = '';
    }
  });

  window.addEventListener('resize', () => {
    const item = getActiveItem();
    if (item) renderFitPreview(item, computeItemMetrics(item));
  });

  el.dropZone.addEventListener('click', () => el.fileInput.click());
  el.btnAddMore.addEventListener('click', () => el.fileInput.click());
  el.dropZone.addEventListener('keydown', (e) => {
    if (e.key === 'Enter' || e.key === ' ') {
      e.preventDefault();
      el.fileInput.click();
    }
  });

  el.fileInput.addEventListener('change', (e) => {
    handleFiles(e.target.files);
    el.fileInput.value = '';
  });

  el.dropZone.addEventListener('dragover', (e) => {
    e.preventDefault();
    el.dropZone.classList.add('drag-over');
  });
  el.dropZone.addEventListener('dragleave', () => el.dropZone.classList.remove('drag-over'));
  el.dropZone.addEventListener('drop', (e) => {
    e.preventDefault();
    el.dropZone.classList.remove('drag-over');
    handleFiles(e.dataTransfer.files);
  });

  el.filterLowQuality.addEventListener('change', () => {
    state.onlyWarnings = el.filterLowQuality.checked;
    renderThumbnails();
  });

  el.tab2dPreview.addEventListener('click', () => setViewMode('2d'));
  el.tab3dCanvas.addEventListener('click', () => setViewMode('3d'));
  el.btn3dZoomIn?.addEventListener('click', () => canvas3d.zoomIn());
  el.btn3dZoomOut?.addEventListener('click', () => canvas3d.zoomOut());
  el.btnReset3d.addEventListener('click', () => canvas3d.resetAngle());

  el.btnToggleOrientation.addEventListener('click', () => {
    const item = getActiveItem();
    if (!item) return;
    item.printOrientation = item.printOrientation === 'landscape' ? 'portrait' : 'landscape';
    refreshActiveItemDisplay();
  });

  el.btnUseRecommendedSize.addEventListener('click', () => {
    const item = getActiveItem();
    if (!item || !state.recommendedSizeId) return;
    const prevSizeId = item.sizeId;
    const currentQty = Math.max(1, item.sizesQty?.[prevSizeId] || 1);
    item.sizesQty[prevSizeId] = 0;
    item.sizesQty[state.recommendedSizeId] = currentQty;
    switchActiveSize(state.recommendedSizeId);
  });

  el.categorySelect.addEventListener('change', () => {
    const item = getActiveItem();
    if (!item) return;
    const cat = getCategory(el.categorySelect.value);
    item.categoryId = cat.id;
    item.categoryObj = cat;
    item.sizeId = cat.sizes[0].id;
    item.sizeObj = cat.sizes[0];
    item.sizesQty = createDefaultSizesQty(cat, item.sizeId);
    if (!cat.supportsBorder) item.border4mm = false;
    if (!cat.isCanvas && state.viewMode === '3d') setViewMode('2d');
    syncControlsFromActiveItem();
    refreshActiveItemDisplay();
  });

  el.borderCheckbox.addEventListener('change', () => {
    const item = getActiveItem();
    if (!item) return;
    item.border4mm = el.borderCheckbox.checked;
    refreshActiveItemDisplay();
  });

  el.canvasEdgeSelect.addEventListener('change', () => {
    const item = getActiveItem();
    if (!item) return;
    item.canvasEdge = el.canvasEdgeSelect.value;
    updateCanvasEdgeDescription();
    if (state.viewMode === '3d') render3dIfActive();
  });

  el.btnApplyAll.addEventListener('click', () => {
    const source = getActiveItem();
    if (!source) return;
    for (const item of state.items) {
      item.categoryId = source.categoryId;
      item.categoryObj = source.categoryObj;
      item.sizeId = source.sizeId;
      item.sizeObj = source.sizeObj;
      item.sizesQty = { ...source.sizesQty };
      item.printOrientation = source.printOrientation;
      item.border4mm = source.categoryObj.supportsBorder ? source.border4mm : false;
      item.canvasEdge = source.canvasEdge;
      item.metrics = computeItemMetrics(item);
    }
    el.applyAllFeedback.textContent = `Applied to ${state.items.length} photo(s)`;
    el.applyAllFeedback.classList.remove('hidden');
    setTimeout(() => el.applyAllFeedback.classList.add('hidden'), 3000);
    refreshActiveItemDisplay();
  });

  el.btnRemoveActive.addEventListener('click', () => {
    if (state.activeIndex < 0) return;
    state.items.splice(state.activeIndex, 1);

    if (state.items.length === 0) {
      state.activeIndex = -1;
      document.querySelector('.dyp-page-shell')?.classList.remove('has-workspace');
      el.workspace.classList.add('hidden');
      el.stickyCartBar.classList.add('hidden');
      el.emptyState.classList.remove('hidden');
      el.dropZone.classList.remove('compact');
      el.btnViewOrderJson.disabled = true;
      el.btnAddToCart.disabled = true;
      el.orderItemCount.textContent = '0';
    } else {
      selectItem(Math.min(state.activeIndex, state.items.length - 1));
    }
  });

  el.btnViewOrderJson.addEventListener('click', () => {
    const payload = buildAllOrderPayloads();
    el.jsonOutput.textContent = JSON.stringify(payload, null, 2);
    el.jsonModal.classList.remove('hidden');
  });

  const closeModal = () => el.jsonModal.classList.add('hidden');
  el.btnCloseModal.addEventListener('click', closeModal);
  el.btnCloseModalFooter.addEventListener('click', closeModal);
  el.jsonModalBackdrop.addEventListener('click', closeModal);

  el.btnCopyJson.addEventListener('click', async () => {
    try {
      await navigator.clipboard.writeText(el.jsonOutput.textContent);
      el.btnCopyJson.textContent = 'Copied!';
      setTimeout(() => (el.btnCopyJson.textContent = 'Copy JSON'), 1500);
    } catch {
      alert('Copy failed — please select and copy the JSON manually.');
    }
  });

  const handleAddAllToCart = async () => {
    const payload = buildAllOrderPayloads();
    if (!payload.length) {
      alert('Please set a quantity of at least 1 on one or more print sizes.');
      return;
    }
    const result = await addToCart(payload);
    alert(result.message);
  };
  el.btnAddToCart.addEventListener('click', handleAddAllToCart);
  el.btnStickyAddToCart.addEventListener('click', handleAddAllToCart);
  el.btnPanelAddToCart?.addEventListener('click', handleAddAllToCart);
}

async function handleFiles(fileList) {
  const files = Array.from(fileList || []);
  if (!files.length) return;

  el.uploadErrorBanner.classList.add('hidden');
  const errors = [];
  const defaultCat = state.catalog.categories[0];
  const defaultSize = defaultCat.sizes[0];
  const firstNewIndex = state.items.length;
  let added = 0;

  for (const file of files) {
    try {
      const info = await inspectUploadedImage(file);
      const previewImg = new Image();
      await new Promise((resolve) => {
        previewImg.onload = resolve;
        previewImg.onerror = resolve;
        previewImg.src = info.previewUrl;
      });

      const item = {
        id: `${Date.now()}_${Math.random().toString(36).slice(2, 8)}`,
        file,
        filename: info.filename,
        format: info.format,
        fileSizeBytes: info.fileSizeBytes,
        objectUrl: info.previewUrl,
        imgElement: previewImg,
        naturalWidth: info.widthPx,
        naturalHeight: info.heightPx,
        exifOrientation: info.exifOrientation,
        imageOrientation: info.orientation,
        printOrientation: info.orientation === 'portrait' ? 'portrait' : 'landscape',
        categoryId: defaultCat.id,
        categoryObj: defaultCat,
        sizeId: defaultSize.id,
        sizeObj: defaultSize,
        sizesQty: createDefaultSizesQty(defaultCat, defaultSize.id),
        border4mm: false,
        canvasEdge: 'gallery_wrap',
        metrics: null
      };

      item.metrics = computeItemMetrics(item);
      state.items.push(item);
      added++;
    } catch (err) {
      errors.push(err.message || `Could not process "${file.name}".`);
    }
  }

  if (errors.length) {
    el.uploadErrorBanner.textContent = errors.join(' ');
    el.uploadErrorBanner.classList.remove('hidden');
  }

  if (added > 0) {
    document.querySelector('.dyp-page-shell')?.classList.add('has-workspace');
    el.emptyState.classList.add('hidden');
    el.workspace.classList.remove('hidden');
    el.stickyCartBar.classList.remove('hidden');
    el.dropZone.classList.add('compact');
    el.btnViewOrderJson.disabled = false;
    el.btnAddToCart.disabled = false;
    selectItem(state.activeIndex === -1 ? 0 : firstNewIndex);
  }
}

function getActiveItem() {
  return state.items[state.activeIndex] || null;
}

function selectItem(index) {
  state.activeIndex = index;
  const item = getActiveItem();
  if (!item) return;

  if (!item.categoryObj.isCanvas && state.viewMode === '3d') {
    setViewMode('2d');
  }

  syncControlsFromActiveItem();
  refreshActiveItemDisplay();
}

function switchActiveSize(sizeId) {
  const item = getActiveItem();
  if (!item) return;
  item.sizeId = sizeId;
  item.sizeObj = getSize(item.categoryObj, sizeId);
  refreshActiveItemDisplay();
}

function setViewMode(mode) {
  state.viewMode = mode;
  if (mode === '3d') {
    el.tab2dPreview.classList.remove('active');
    el.tab3dCanvas.classList.add('active');
    el.fitStageWrapper.classList.add('hidden');
    el.canvas3dWrapper.classList.remove('hidden');
    render3dIfActive();
  } else {
    el.tab3dCanvas.classList.remove('active');
    el.tab2dPreview.classList.add('active');
    el.canvas3dWrapper.classList.add('hidden');
    el.fitStageWrapper.classList.remove('hidden');
  }
}

async function render3dIfActive() {
  const item = getActiveItem();
  if (!item || !item.categoryObj.isCanvas) return;

  // Load & cache high-resolution original image for sharp 3D zoom (not the 480px thumbnail)
  if (!item.hiResImgElement && item.file) {
    const hiUrl = URL.createObjectURL(item.file);
    const hiImg = new Image();
    await new Promise((resolve) => {
      hiImg.onload = resolve;
      hiImg.onerror = resolve;
      hiImg.src = hiUrl;
    });
    if (hiImg.naturalWidth > 0) {
      item.hiResImgElement = hiImg;
      item.hiResObjectUrl = hiUrl;
    } else {
      URL.revokeObjectURL(hiUrl);
    }
  }

  const metrics = computeItemMetrics(item);
  canvas3d.render(
    item,
    { widthIn: metrics.printableWidthIn, heightIn: metrics.printableHeightIn },
    { showHangingHardware: state.catalog?.canvasSettings?.showHangingHardware !== false }
  );
}

function syncControlsFromActiveItem() {
  const item = getActiveItem();
  if (!item) return;

  el.activeFileName.textContent = item.filename;
  el.activeFileMeta.textContent = `${item.naturalWidth} × ${item.naturalHeight} px • ${item.format} • ${formatFileSize(item.fileSizeBytes)}`;
  el.categorySelect.value = item.categoryId;

  if (item.categoryObj.supportsBorder) {
    el.borderGroup.classList.remove('hidden');
    el.borderCheckbox.checked = item.border4mm;
  } else {
    el.borderGroup.classList.add('hidden');
    el.borderCheckbox.checked = false;
  }

  if (item.categoryObj.isCanvas) {
    el.stageViewTabs.classList.remove('hidden');
    el.canvasEdgeGroup.classList.remove('hidden');
    el.canvasEdgeSelect.value = item.canvasEdge;
    updateCanvasEdgeDescription();
  } else {
    el.stageViewTabs.classList.add('hidden');
    el.canvasEdgeGroup.classList.add('hidden');
  }
}

function updateCanvasEdgeDescription() {
  const edge = state.catalog.canvasSettings.edgeStyles.find(
    (e) => e.id === el.canvasEdgeSelect.value
  );
  el.canvasEdgeDesc.textContent = edge?.description || '';
}

function refreshActiveItemDisplay() {
  const item = getActiveItem();
  if (!item) return;

  const metrics = computeItemMetrics(item);
  item.metrics = metrics;

  el.orientationLabel.textContent = item.printOrientation === 'portrait' ? 'Portrait' : 'Landscape';

  // Quality Banner (Green / Blue / Orange / Red)
  el.qualityBanner.className = `quality-banner quality-${metrics.qualityColor}`;
  el.qualityBadge.className = `quality-pill pill-${metrics.qualityColor}`;
  el.qualityBadge.textContent = metrics.qualityLabel;
  el.qualityMessage.textContent = metrics.qualityMessage;
  el.qualityPpi.textContent = `${metrics.horizontalPpi} H × ${metrics.verticalPpi} V PPI`;

  if (metrics.qualityStatus === 'low_quality' || metrics.qualityStatus === 'poor_quality') {
    const rec = recommendBetterSize({
      sourceWidthPx: item.naturalWidth,
      sourceHeightPx: item.naturalHeight,
      availableSizes: item.categoryObj.sizes,
      currentSizeId: item.sizeId,
      currentEffectivePpi: metrics.effectivePpi,
      borderMm: getBorderMmForItem(item),
      printOrientation: item.printOrientation
    });

    el.qualityPixelNote.textContent = metrics.aspectCompatible
      ? `Source is ${item.naturalWidth}×${item.naturalHeight} px. Target ${metrics.targetPpi} PPI requires ${metrics.requiredWidthPx}×${metrics.requiredHeightPx} px.`
      : `Source is ${item.naturalWidth}×${item.naturalHeight} px. At ${metrics.targetPpi} PPI — Fit-within (with margins): ~${metrics.fitRequiredWidthPx}×${metrics.fitRequiredHeightPx} px • Full-bleed (no margins): ${metrics.requiredWidthPx}×${metrics.requiredHeightPx} px.`;
    if (rec) {
      state.recommendedSizeId = rec.id;
      el.btnUseRecommendedSize.textContent = `Use ${rec.label} instead`;
      el.btnUseRecommendedSize.classList.remove('hidden');
    } else {
      state.recommendedSizeId = null;
      el.btnUseRecommendedSize.classList.add('hidden');
    }
    el.qualityActionRow.classList.remove('hidden');
  } else {
    state.recommendedSizeId = null;
    el.qualityActionRow.classList.add('hidden');
  }

  // Aspect Ratio Banner
  el.aspectBanner.className = `aspect-banner ${metrics.aspectCompatible ? 'aspect-match' : 'aspect-mismatch'}`;
  el.aspectBadge.textContent = metrics.aspectCompatible ? 'Exact Fit' : 'Margins Required';
  el.aspectMessage.textContent = metrics.aspectMessage;

  // Automatic Fit Preview
  renderFitPreview(item, metrics);
  if (state.viewMode === '3d') render3dIfActive();

  // 6 Metrics Cards
  el.metricSourceDim.textContent = `${item.naturalWidth} × ${item.naturalHeight} px (EXIF ${item.exifOrientation})`;
  el.metricFinishedSize.textContent = `${metrics.finishedWidthIn}" × ${metrics.finishedHeightIn}" (${metrics.finishedWidthMm} × ${metrics.finishedHeightMm} mm)`;
  el.metricPrintableArea.textContent = `Fitted: ${metrics.fittedWidthIn.toFixed(2)}" × ${metrics.fittedHeightIn.toFixed(2)}"${metrics.borderMm > 0 ? ' (4 mm border)' : ''}`;
  el.metricRequiredPx.textContent = metrics.aspectCompatible
    ? `${metrics.requiredWidthPx} × ${metrics.requiredHeightPx} px`
    : `Fit: ~${metrics.fitRequiredWidthPx}×${metrics.fitRequiredHeightPx} px • Full: ${metrics.requiredWidthPx}×${metrics.requiredHeightPx} px`;
  el.metricEffectivePpi.textContent = `${metrics.horizontalPpi} H / ${metrics.verticalPpi} V PPI`;
  el.metricAspectRatio.textContent = `${metrics.imageAspectRatio}:1 vs ${metrics.printAspectRatio}:1`;

  renderProductsTable();
  updateSummaryAndTotals();
  updateQualitySummary();
  renderThumbnails();
}

function renderFitPreview(item, metrics) {
  if (el.fitPreviewImg.src !== item.objectUrl) {
    el.fitPreviewImg.src = item.objectUrl;
  }

  const aspect = metrics.finishedWidthIn / metrics.finishedHeightIn;
  const maxW = Math.min(440, Math.max(220, (el.fitStageWrapper.clientWidth || 480) - 48));
  const maxH = 260;

  let frameW, frameH;
  if (maxW / maxH > aspect) {
    frameH = maxH;
    frameW = Math.round(maxH * aspect);
  } else {
    frameW = maxW;
    frameH = Math.round(maxW / aspect);
  }

  el.fitFrameOuter.style.width = `${frameW}px`;
  el.fitFrameOuter.style.height = `${frameH}px`;

  if (metrics.borderMm > 0) {
    const borderPx = Math.max(6, Math.round((metrics.borderMm / 25.4 / metrics.finishedWidthIn) * frameW));
    el.fitFrameOuter.style.padding = `${borderPx}px`;
    el.fitFrameOuter.classList.add('has-white-border');
    el.fitFrameLabel.textContent = `Finished ${item.sizeObj.label} (4 mm White Border)`;
  } else {
    el.fitFrameOuter.style.padding = '0px';
    el.fitFrameOuter.classList.remove('has-white-border');
    el.fitFrameLabel.textContent = `Finished ${item.sizeObj.label}`;
  }

  el.fitStageTip.textContent = metrics.aspectCompatible
    ? 'Exact aspect-ratio match — your image fills 100% of the printable area.'
    : 'White areas show unprinted white margins — your complete original image is preserved without cropping or stretching.';
}

function renderProductsTable() {
  const item = getActiveItem();
  el.productsTableBody.innerHTML = '';
  if (!item) return;

  for (const size of item.categoryObj.sizes) {
    const qty = Math.max(0, parseInt(item.sizesQty?.[size.id] ?? 0, 10));
    const isPreviewing = size.id === item.sizeId;

    const tr = document.createElement('tr');
    if (isPreviewing) tr.classList.add('active-size-row');

    tr.addEventListener('click', (e) => {
      if (e.target.tagName === 'INPUT') return;
      switchActiveSize(size.id);
    });

    const tdQty = document.createElement('td');
    const qtyInput = document.createElement('input');
    qtyInput.type = 'number';
    qtyInput.min = '0';
    qtyInput.max = '999';
    qtyInput.className = 'dyp-prod-qty-input';
    qtyInput.value = String(qty);
    qtyInput.setAttribute('aria-label', `Quantity for ${size.label}`);

    qtyInput.addEventListener('focus', () => {
      if (item.sizeId !== size.id) switchActiveSize(size.id);
    });

    qtyInput.addEventListener('input', () => {
      const nextQty = Math.max(0, Math.min(999, parseInt(qtyInput.value || '0', 10)));
      item.sizesQty[size.id] = nextQty;
      if (nextQty > 0 && item.sizeId !== size.id) {
        switchActiveSize(size.id);
        return;
      }
      const pInfo = getPrice({ unitPrice: size.unitPrice, quantity: nextQty });
      tdTotal.textContent = pInfo.lineTotal !== null ? `$${pInfo.lineTotal.toFixed(2)}` : (nextQty > 0 ? 'At cart' : '—');
      updateSummaryAndTotals();
      renderThumbnails();
    });

    tdQty.appendChild(qtyInput);

    const tdDesc = document.createElement('td');
    tdDesc.textContent = size.label;

    const pInfo = getPrice({ unitPrice: size.unitPrice, quantity: qty });
    const tdPrice = document.createElement('td');
    tdPrice.textContent = pInfo.unitPrice !== null ? `$${pInfo.unitPrice.toFixed(2)}` : 'At cart';

    const tdTotal = document.createElement('td');
    tdTotal.textContent = pInfo.lineTotal !== null ? `$${pInfo.lineTotal.toFixed(2)}` : (qty > 0 ? 'At cart' : '—');

    tr.appendChild(tdQty);
    tr.appendChild(tdDesc);
    tr.appendChild(tdPrice);
    tr.appendChild(tdTotal);
    el.productsTableBody.appendChild(tr);
  }
}

function updateSummaryAndTotals() {
  const orderLines = buildAllOrderPayloads();
  const totalQty = orderLines.reduce((sum, line) => sum + (line.quantity || 0), 0);

  let totalAmount = 0;
  let hasRealPrices = false;
  for (const line of orderLines) {
    const sizeObj = getSize(getCategory(line.category), line.size);
    const p = getPrice({ unitPrice: sizeObj?.unitPrice, quantity: line.quantity });
    if (p.lineTotal !== null) {
      totalAmount += p.lineTotal;
      hasRealPrices = true;
    }
  }

  const priceDisplay = hasRealPrices ? `$${totalAmount.toFixed(2)}` : 'Price shown at cart';
  el.photoCount.textContent = String(state.items.length);
  el.orderItemCount.textContent = String(orderLines.length);
  el.itemPriceLabel.textContent = priceDisplay;
  if (el.cartHeaderItems) {
    el.cartHeaderItems.textContent = `${totalQty} item${totalQty === 1 ? '' : 's'}`;
  }
  el.stickySummaryText.textContent = `${state.items.length} photo(s) • ${orderLines.length} print line(s) • Total qty: ${totalQty} • ${priceDisplay}`;
}

function updateQualitySummary() {
  let ok = 0;
  let warn = 0;
  for (const it of state.items) {
    const st = it.metrics?.qualityStatus;
    if (st === 'low_quality' || st === 'poor_quality') warn++;
    else ok++;
  }
  el.qualitySummaryText.textContent = `${state.items.length} photos: ${ok} good/excellent, ${warn} warning(s)`;
}

function renderThumbnails() {
  el.thumbnailList.innerHTML = '';
  state.items.forEach((item, idx) => {
    const m = item.metrics || computeItemMetrics(item);
    const isWarn = m.qualityStatus === 'low_quality' || m.qualityStatus === 'poor_quality';
    if (state.onlyWarnings && !isWarn) return;

    const card = document.createElement('div');
    card.className = `thumb-card ${idx === state.activeIndex ? 'active' : ''}`;
    card.addEventListener('click', () => selectItem(idx));

    const img = document.createElement('img');
    img.className = 'thumb-img';
    img.src = item.objectUrl;
    img.alt = item.filename;

    const meta = document.createElement('div');
    meta.className = 'thumb-meta';

    const name = document.createElement('div');
    name.className = 'thumb-name';
    name.textContent = item.filename;

    const sub = document.createElement('div');
    sub.className = 'thumb-sub';
    sub.textContent = `${item.naturalWidth}×${item.naturalHeight} • ${item.sizeObj.label} • Qty ${getItemTotalQty(item)}`;

    const pill = document.createElement('span');
    pill.className = `quality-pill pill-${m.qualityColor}`;
    pill.textContent = `${m.qualityLabel} (${Math.round(m.effectivePpi)} PPI)`;

    meta.appendChild(name);
    meta.appendChild(sub);
    meta.appendChild(pill);

    card.appendChild(img);
    card.appendChild(meta);
    el.thumbnailList.appendChild(card);
  });
}

function buildAllOrderPayloads() {
  const lines = [];
  for (const item of state.items) {
    for (const sizeObj of item.categoryObj.sizes) {
      const qty = Math.max(0, parseInt(item.sizesQty?.[sizeObj.id] ?? 0, 10));
      if (qty <= 0) continue;

      const metrics = computeItemMetrics(item, sizeObj);
      lines.push(
        buildOrderLinePayload(
          { ...item, sizeId: sizeObj.id, sizeObj, quantity: qty },
          metrics
        )
      );
    }
  }
  return lines;
}

init();

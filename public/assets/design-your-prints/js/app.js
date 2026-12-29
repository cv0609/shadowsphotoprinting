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
  calculateFillPrintMetrics,
  recommendBetterSize,
  findBestAspectFitSize,
  formatFileSize
} from './print-engine.js?v=20261214';
import { Canvas3DPreview } from './canvas3d.js?v=20261214b';
import { buildOrderLinePayload, getPrice, addToCart } from './integration-hooks.js?v=20261214';

const state = {
  catalog: null,
  items: [],
  activeIndex: -1,
  viewMode: '2d',
  onlyWarnings: false,
  recommendedSizeId: null,
  bestAspectSizeId: null,
  filterCategory: 'all',
  activeCategoryId: null,
  activeSizeId: null,
  sharedSizesQty: {},
  selectedPackageSlug: '',
  packageFrames: [],
  packageJson: null,
  packageQtys: {}
};

const el = {
  initialLoader: document.getElementById('dypInitialLoader'),
  initialLoaderSub: document.getElementById('dypInitialLoaderSub'),
  uploadSection: document.getElementById('uploadSection'),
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
  btnSelectAllPhotos: document.getElementById('btnSelectAllPhotos'),
  btnDeselectAllPhotos: document.getElementById('btnDeselectAllPhotos'),
  activeFileName: document.getElementById('activeFileName'),
  activeFileMeta: document.getElementById('activeFileMeta'),
  btnToggleOrientation: document.getElementById('btnToggleOrientation'),
  orientationLabel: document.getElementById('orientationLabel'),
  photoShapeBadge: document.getElementById('photoShapeBadge'),
  btnAdjustPrint: document.getElementById('btnAdjustPrint'),
  adjustPrintBar: document.getElementById('adjustPrintBar'),
  btnModeFit: document.getElementById('btnModeFit'),
  btnModeFill: document.getElementById('btnModeFill'),
  btnCenterFill: document.getElementById('btnCenterFill'),
  adjustZoomGroup: document.getElementById('adjustZoomGroup'),
  fillZoomRange: document.getElementById('fillZoomRange'),
  fillZoomVal: document.getElementById('fillZoomVal'),
  btnApplyCrop: document.getElementById('btnApplyCrop'),
  btnResetCrop: document.getElementById('btnResetCrop'),
  adjustDragHint: document.getElementById('adjustDragHint'),
  readyToCartPill: document.getElementById('readyToCartPill'),
  qualityBanner: document.getElementById('qualityBanner'),
  qualityBadge: document.getElementById('qualityBadge'),
  qualityMessage: document.getElementById('qualityMessage'),
  qualityPpi: document.getElementById('qualityPpi'),
  qualityActionRow: document.getElementById('qualityActionRow'),
  qualityRecText: document.getElementById('qualityRecText'),
  qualityPixelNote: document.getElementById('qualityPixelNote'),
  btnUseRecommendedSize: document.getElementById('btnUseRecommendedSize'),
  aspectBanner: document.getElementById('aspectBanner'),
  aspectBadge: document.getElementById('aspectBadge'),
  aspectMessage: document.getElementById('aspectMessage'),
  bestAspectRecBox: document.getElementById('bestAspectRecBox'),
  bestAspectDetails: document.getElementById('bestAspectDetails'),
  btnUseBestAspectSize: document.getElementById('btnUseBestAspectSize'),
  stageViewTabs: document.getElementById('stageViewTabs'),
  tab2dPreview: document.getElementById('tab2dPreview'),
  tab3dCanvas: document.getElementById('tab3dCanvas'),
  fitStageWrapper: document.getElementById('fitStageWrapper'),
  fitFrameOuter: document.getElementById('fitFrameOuter'),
  fitCropGhostImg: document.getElementById('fitCropGhostImg'),
  fitPrintableArea: document.getElementById('fitPrintableArea'),
  fitPreviewImg: document.getElementById('fitPreviewImg'),
  fitFrameLabel: document.getElementById('fitFrameLabel'),
  fitDimensionsReadout: document.getElementById('fitDimensionsReadout'),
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
  shopShippingCountrySelect: document.getElementById('shopShippingCountrySelect'),
  weddingPackageDropdown: document.getElementById('wedding-package-dropdown'),
  weddingPackageSelect: document.getElementById('weddingPackageSelect'),
  packageRestrictionsInfo: document.getElementById('package-restrictions-info'),
  restrictionsContent: document.getElementById('restrictions-content'),
  productsTableBody: document.getElementById('productsTableBody'),
  borderGroup: document.getElementById('borderGroup'),
  borderCheckbox: document.getElementById('borderCheckbox'),
  canvasEdgeGroup: document.getElementById('canvasEdgeGroup'),
  canvasEdgeSelect: document.getElementById('canvasEdgeSelect'),
  canvasEdgeButtons: document.getElementById('canvasEdgeButtons'),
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
  jsonOutput: document.getElementById('jsonOutput'),
  dypToast: document.getElementById('dypToast'),
  dypToastMessage: document.getElementById('dypToastMessage'),
  dypToastClose: document.getElementById('dypToastClose')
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
  try {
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
    const firstCat = state.catalog.categories[0];
    const firstGlobal = getAllCatalogSizes()[0];
    state.activeCategoryId = firstGlobal?.categoryId || firstCat?.id || null;
    state.activeSizeId = firstGlobal?.id || firstCat?.sizes?.[0]?.id || null;
    bindEvents();
    renderProductsTable();
    await hydrateFromSessionImages();
  } finally {
    el.initialLoader?.classList.add('hidden');
  }
}

async function hydrateFromSessionImages() {
  const sessionList = Array.isArray(window.DYP_SESSION_IMAGES) ? window.DYP_SESSION_IMAGES : [];
  if (!sessionList.length) return;

  const defaultCat = state.catalog.categories[0];
  const defaultSize = defaultCat.sizes[0];
  const totalCount = sessionList.length;
  let loadedIdx = 0;

  for (const entry of sessionList) {
    loadedIdx++;
    if (el.initialLoaderSub) {
      el.initialLoaderSub.textContent = `Loading photo ${loadedIdx} of ${totalCount}...`;
    }
    if (!entry?.url) continue;
    try {
      let img = new Image();
      img.crossOrigin = 'anonymous';
      try {
        await new Promise((resolve, reject) => {
          img.onload = resolve;
          img.onerror = reject;
          img.src = entry.url;
        });
      } catch {
        img = new Image();
        await new Promise((resolve, reject) => {
          img.onload = resolve;
          img.onerror = reject;
          img.src = entry.url;
        });
      }
      if (!img.naturalWidth || !img.naturalHeight) continue;

      const ori = img.naturalHeight > img.naturalWidth ? 'portrait' : (img.naturalWidth > img.naturalHeight ? 'landscape' : 'square');
      const item = {
        id: `${Date.now()}_${Math.random().toString(36).slice(2, 8)}`,
        file: null,
        serverUrl: entry.url,
        filename: entry.filename || 'photo.jpg',
        format: (entry.url.split('.').pop() || 'JPG').split('?')[0].toUpperCase(),
        fileSizeBytes: Number(entry.sizeBytes) || 0,
        objectUrl: entry.url,
        hiResObjectUrl: entry.url,
        imgElement: img,
        hiResImgElement: img,
        naturalWidth: img.naturalWidth,
        naturalHeight: img.naturalHeight,
        exifOrientation: 1,
        imageOrientation: ori,
        printOrientation: ori === 'portrait' ? 'portrait' : 'landscape',
        categoryId: defaultCat.id,
        categoryObj: defaultCat,
        filterCategory: 'all',
        sizeId: defaultSize.id,
        sizeObj: defaultSize,
        selectedForOrder: false,
        border4mm: false,
        canvasEdge: 'gallery_wrap',
        fitMode: 'fit',
        fillOffsetX: 0,
        fillOffsetY: 0,
        metrics: null
      };
      item.metrics = computeItemMetrics(item);
      state.items.push(item);
    } catch {
      // Skip unreachable temp image
    }
  }

  if (state.items.length > 0) {
    document.querySelector('.dyp-page-shell')?.classList.add('has-workspace');
    el.uploadSection?.classList.add('hidden');
    el.emptyState.classList.add('hidden');
    el.workspace.classList.remove('hidden');
    el.dropZone.classList.add('compact');
    if (el.btnViewOrderJson) el.btnViewOrderJson.disabled = false;
    if (el.btnAddToCart) el.btnAddToCart.disabled = false;
    selectItem(0);
  } else {
    window.location.href = '/shop';
  }
}

function populateCategories() {
  el.categorySelect.innerHTML = '';
  const allOpt = document.createElement('option');
  allOpt.value = 'all';
  allOpt.textContent = 'All';
  el.categorySelect.appendChild(allOpt);

  for (const cat of state.catalog.categories) {
    const opt = document.createElement('option');
    opt.value = cat.id;
    opt.textContent = cat.name;
    el.categorySelect.appendChild(opt);
  }
  el.categorySelect.value = 'all';
}

function populateCanvasEdges() {
  if (el.canvasEdgeSelect) el.canvasEdgeSelect.innerHTML = '';
  if (el.canvasEdgeButtons) el.canvasEdgeButtons.innerHTML = '';

  const swatchMap = {
    gallery_wrap: 'linear-gradient(135deg, #69794E, #FFC205)',
    mirror_edge: 'linear-gradient(135deg, #64748b, #cbd5e1)',
    white_edge: '#ffffff',
    black_edge: '#111111'
  };

  for (const edge of state.catalog.canvasSettings.edgeStyles) {
    if (el.canvasEdgeSelect) {
      const opt = document.createElement('option');
      opt.value = edge.id;
      opt.textContent = edge.label;
      el.canvasEdgeSelect.appendChild(opt);
    }
    if (el.canvasEdgeButtons) {
      const btn = document.createElement('button');
      btn.type = 'button';
      btn.className = 'dyp-edge-btn';
      btn.dataset.edgeId = edge.id;
      const swatch = document.createElement('span');
      swatch.className = 'dyp-edge-swatch';
      swatch.style.background = swatchMap[edge.id] || '#94a3b8';
      btn.appendChild(swatch);
      btn.appendChild(document.createTextNode(edge.label));
      btn.addEventListener('click', () => {
        if (el.canvasEdgeSelect) el.canvasEdgeSelect.value = edge.id;
        const item = getActiveItem();
        if (!item) return;
        item.canvasEdge = edge.id;
        updateCanvasEdgeDescription();
        if (state.viewMode === '3d') render3dIfActive();
      });
      el.canvasEdgeButtons.appendChild(btn);
    }
  }
}

function parseDimensionsFromTitle(title) {
  const t = String(title || '').toLowerCase().trim();
  if (/\ba0\b/i.test(t)) return [46.81, 33.11];
  if (/\ba1\b/i.test(t)) return [33.11, 23.39];
  if (/\ba2\b/i.test(t)) return [23.39, 16.54];
  if (/\ba3\b/i.test(t)) return [16.54, 11.69];
  if (/\ba4\b/i.test(t)) return [11.69, 8.27];
  const m = t.match(/(\d+(?:\.\d+)?)\s*(cm)?\s*[x×]\s*(\d+(?:\.\d+)?)\s*(cm)?/i);
  if (m) {
    let a = parseFloat(m[1]);
    let b = parseFloat(m[3]);
    if (m[2] || m[4]) {
      a = Math.round((a / 2.54) * 100) / 100;
      b = Math.round((b / 2.54) * 100) / 100;
    }
    return [Math.max(a, b), minVal(a, b)];
  }
  return [6.0, 4.0];
}
function minVal(a, b) { return a < b ? a : b; }

function findSizeAcrossCatalog(sizeId) {
  for (const cat of state.catalog.categories) {
    const found = cat.sizes.find((s) => s.id === sizeId);
    if (found) return { cat, size: found };
  }
  const pkgFrame = (state.packageFrames || []).find((s) => s.id === sizeId);
  if (pkgFrame) {
    const isCanvas = String(pkgFrame.label || '').toLowerCase().includes('canvas');
    return {
      cat: { id: 'wedding-package', name: 'Print Bundles for Every Occasion', supportsBorder: !isCanvas, isCanvas, sizes: state.packageFrames },
      size: pkgFrame
    };
  }
  return null;
}

function getAllCatalogSizes() {
  const all = [];
  for (const cat of state.catalog.categories) {
    for (const s of cat.sizes) {
      all.push({ ...s, _cat: cat });
    }
  }
  all.sort((a, b) => (a.position ?? 999999) - (b.position ?? 999999));
  return all;
}

function getSelectedItems() {
  return state.items.filter((i) => i.selectedForOrder !== false);
}

function getSelectedPhotosCount() {
  return getSelectedItems().length;
}

function getSharedTotalQty() {
  const map = (state.filterCategory === 'wedding-package' && state.selectedPackageSlug)
    ? (state.packageQtys || {})
    : (state.sharedSizesQty || {});
  return Object.values(map).reduce((sum, q) => sum + Math.max(0, parseInt(q || 0, 10)), 0);
}

function getActiveCategoryObj() {
  if (state.activeCategoryId === 'wedding-package') {
    const found = findSizeAcrossCatalog(state.activeSizeId);
    if (found?.cat) return found.cat;
  }
  return getCategory(state.activeCategoryId || state.catalog.categories[0].id);
}

function getActiveSizeObj() {
  const cat = getActiveCategoryObj();
  return getSize(cat, state.activeSizeId || cat?.sizes?.[0]?.id);
}

function getCategory(categoryId) {
  if (categoryId === 'all') return null;
  return state.catalog.categories.find((c) => c.id === categoryId) || state.catalog.categories[0];
}

function getSize(categoryObj, sizeId) {
  if (!categoryObj) {
    return findSizeAcrossCatalog(sizeId)?.size || state.catalog.categories[0].sizes[0];
  }
  return categoryObj.sizes?.find((s) => s.id === sizeId)
    || findSizeAcrossCatalog(sizeId)?.size
    || categoryObj.sizes?.[0]
    || state.catalog.categories[0].sizes[0];
}

function getBorderMmForItem(item, sizeObj = getActiveSizeObj(), catObj = getActiveCategoryObj()) {
  const cfg = getPrintConfig();
  const hasBorder = (typeof sizeObj?.hasBorder === 'boolean') ? sizeObj.hasBorder : Boolean(item?.border4mm);
  return (catObj?.supportsBorder && hasBorder)
    ? (cfg.white_border?.border_mm ?? 4.0)
    : 0;
}

function isCanvasCategory(catObj) {
  if (!catObj) return false;
  if (catObj.isCanvas) return true;
  const text = `${catObj.name || ''} ${catObj.id || ''}`.toLowerCase();
  return text.includes('canvas');
}

function computeItemMetrics(item, sizeObj = getActiveSizeObj(), catObj = getActiveCategoryObj()) {
  const params = {
    sourceWidthPx: item.naturalWidth,
    sourceHeightPx: item.naturalHeight,
    printWidthIn: sizeObj.widthIn,
    printHeightIn: sizeObj.heightIn,
    borderMm: getBorderMmForItem(item, sizeObj, catObj),
    printOrientation: item.printOrientation,
    isCanvas: isCanvasCategory(catObj)
  };

  if (item.fitMode === 'fill') {
    return calculateFillPrintMetrics({
      ...params,
      fillOffsetX: item.fillOffsetX || 0,
      fillOffsetY: item.fillOffsetY || 0,
      fillZoom: item.fillZoom || 1
    });
  }

  return calculatePrintMetrics(params);
}

function bindEvents() {
  window.addEventListener('beforeunload', (e) => {
    const hasUnsaved = state.items.some((it) => !it.serverUrl);
    if (hasUnsaved) {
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

  el.btnSelectAllPhotos?.addEventListener('click', () => {
    for (const item of state.items) item.selectedForOrder = true;
    refreshProductsTableTotals();
    updateSummaryAndTotals();
    renderThumbnails();
  });

  el.btnDeselectAllPhotos?.addEventListener('click', () => {
    for (const item of state.items) item.selectedForOrder = false;
    refreshProductsTableTotals();
    updateSummaryAndTotals();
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

  el.btnAdjustPrint?.addEventListener('click', () => {
    el.adjustPrintBar?.classList.toggle('hidden');
  });

  el.btnModeFit?.addEventListener('click', () => {
    const item = getActiveItem();
    if (!item) return;
    item.fitMode = 'fit';
    refreshActiveItemDisplay();
  });

  el.btnModeFill?.addEventListener('click', () => {
    const item = getActiveItem();
    if (!item) return;
    item.fitMode = 'fill';
    refreshActiveItemDisplay();
  });

  const applyFillTransform = (item, maxShiftX, maxShiftY) => {
    const pxX = Math.round((item.fillOffsetX || 0) * maxShiftX);
    const pxY = Math.round((item.fillOffsetY || 0) * maxShiftY);
    el.fitPreviewImg.style.transform = `translate(calc(-50% + ${pxX}px), calc(-50% + ${pxY}px))`;
    if (el.fitCropGhostImg) {
      el.fitCropGhostImg.style.transform = `translate(calc(-50% + ${pxX}px), calc(-50% + ${pxY}px))`;
    }
    if (item.metrics?.cropRect) {
      const cr = item.metrics.cropRect;
      const exX = Math.max(0, cr.sourceWidthPx - cr.width);
      const exY = Math.max(0, cr.sourceHeightPx - cr.height);
      cr.x = Math.round((exX / 2) * (1 - (item.fillOffsetX || 0)));
      cr.y = Math.round((exY / 2) * (1 - (item.fillOffsetY || 0)));
    }
    if (el.btnCenterFill) {
      el.btnCenterFill.disabled = Math.abs(item.fillOffsetX || 0) < 0.01 && Math.abs(item.fillOffsetY || 0) < 0.01;
    }
  };

  el.btnCenterFill?.addEventListener('click', () => {
    const item = getActiveItem();
    if (!item) return;
    item.fillOffsetX = 0;
    item.fillOffsetY = 0;
    const maxShiftX = parseFloat(el.fitPreviewImg.dataset.maxShiftX || '0');
    const maxShiftY = parseFloat(el.fitPreviewImg.dataset.maxShiftY || '0');
    applyFillTransform(item, maxShiftX, maxShiftY);
  });

  el.fillZoomRange?.addEventListener('input', (e) => {
    const item = getActiveItem();
    if (!item) return;
    const pct = Math.max(100, Math.min(300, Number(e.target.value) || 100));
    item.fillZoom = pct / 100;
    if (el.fillZoomVal) el.fillZoomVal.textContent = `${Math.round(pct)}%`;
    refreshActiveItemDisplay();
  });

  el.btnApplyCrop?.addEventListener('click', async () => {
    const item = getActiveItem();
    if (!item || item.fitMode !== 'fill') return;
    const metrics = computeItemMetrics(item);
    const cr = metrics?.cropRect;
    const srcImg = item.hiResImgElement || item.imgElement;
    if (!cr || !srcImg || !cr.width || !cr.height) return;

    if (el.btnApplyCrop) el.btnApplyCrop.disabled = true;
    try {
      const canvas = document.createElement('canvas');
      canvas.width = cr.width;
      canvas.height = cr.height;
      const ctx = canvas.getContext('2d');
      ctx.imageSmoothingEnabled = true;
      ctx.imageSmoothingQuality = 'high';
      ctx.drawImage(srcImg, cr.x, cr.y, cr.width, cr.height, 0, 0, cr.width, cr.height);

      const isPng = String(item.format || '').toUpperCase() === 'PNG';
      const mime = isPng ? 'image/png' : 'image/jpeg';
      const blob = await new Promise((resolve) => canvas.toBlob(resolve, mime, 0.95));
      if (!blob) throw new Error('Unable to generate cropped image.');

      const croppedUrl = URL.createObjectURL(blob);
      const croppedImg = new Image();
      await new Promise((resolve, reject) => {
        croppedImg.onload = resolve;
        croppedImg.onerror = reject;
        croppedImg.src = croppedUrl;
      });

      if (!item.originalBackup) {
        item.originalBackup = {
          naturalWidth: item.naturalWidth,
          naturalHeight: item.naturalHeight,
          objectUrl: item.objectUrl,
          hiResObjectUrl: item.hiResObjectUrl,
          imgElement: item.imgElement,
          hiResImgElement: item.hiResImgElement,
          serverUrl: item.serverUrl,
          file: item.file,
          fileSizeBytes: item.fileSizeBytes
        };
      } else if (item.croppedObjectUrl) {
        try { URL.revokeObjectURL(item.croppedObjectUrl); } catch { }
      }

      item.isCropped = true;
      item.croppedObjectUrl = croppedUrl;
      item.croppedBlob = blob;
      item.croppedFilename = `cropped_${item.filename}`;
      item.naturalWidth = cr.width;
      item.naturalHeight = cr.height;
      item.objectUrl = croppedUrl;
      item.hiResObjectUrl = croppedUrl;
      item.imgElement = croppedImg;
      item.hiResImgElement = croppedImg;
      item.serverUrl = null;
      item.fileSizeBytes = blob.size;
      item.fitMode = 'fit';
      item.fillOffsetX = 0;
      item.fillOffsetY = 0;
      item.fillZoom = 1;
      item.metrics = computeItemMetrics(item);

      renderThumbnails();
      refreshActiveItemDisplay();
      showToast(`Image cropped to ${cr.width} × ${cr.height} px.`);
    } catch (err) {
      showToast(err?.message || 'Unable to crop this image.', true);
    } finally {
      if (el.btnApplyCrop) el.btnApplyCrop.disabled = false;
    }
  });

  el.btnResetCrop?.addEventListener('click', () => {
    const item = getActiveItem();
    if (!item || !item.originalBackup) return;
    const b = item.originalBackup;
    if (item.croppedObjectUrl) {
      try { URL.revokeObjectURL(item.croppedObjectUrl); } catch { }
    }
    item.naturalWidth = b.naturalWidth;
    item.naturalHeight = b.naturalHeight;
    item.objectUrl = b.objectUrl;
    item.hiResObjectUrl = b.hiResObjectUrl;
    item.imgElement = b.imgElement;
    item.hiResImgElement = b.hiResImgElement;
    item.serverUrl = b.serverUrl;
    item.file = b.file;
    item.fileSizeBytes = b.fileSizeBytes;
    item.isCropped = false;
    item.croppedObjectUrl = null;
    item.croppedBlob = null;
    item.croppedFilename = null;
    item.fitMode = 'fit';
    item.fillOffsetX = 0;
    item.fillOffsetY = 0;
    item.fillZoom = 1;
    item.metrics = computeItemMetrics(item);

    renderThumbnails();
    refreshActiveItemDisplay();
    showToast('Original uncropped image restored.');
  });

  // Drag to reposition inside Fill Print Area mode (no resolution recalculation)
  let dragState = null;
  el.fitPrintableArea?.addEventListener('dragstart', (e) => e.preventDefault());
  el.fitPreviewImg?.addEventListener('dragstart', (e) => e.preventDefault());

  el.fitPrintableArea?.addEventListener('pointerdown', (e) => {
    const item = getActiveItem();
    if (!item || item.fitMode !== 'fill') return;
    e.preventDefault();
    const maxShiftX = parseFloat(el.fitPreviewImg.dataset.maxShiftX || '0');
    const maxShiftY = parseFloat(el.fitPreviewImg.dataset.maxShiftY || '0');
    if (maxShiftX <= 0 && maxShiftY <= 0) return;
    dragState = {
      startX: e.clientX,
      startY: e.clientY,
      origOffX: item.fillOffsetX || 0,
      origOffY: item.fillOffsetY || 0,
      maxShiftX,
      maxShiftY
    };
    try { el.fitPrintableArea.setPointerCapture(e.pointerId); } catch { }
  });

  window.addEventListener('pointermove', (e) => {
    if (!dragState) return;
    e.preventDefault();
    const item = getActiveItem();
    if (!item) return;
    const dx = e.clientX - dragState.startX;
    const dy = e.clientY - dragState.startY;
    if (dragState.maxShiftX > 0) {
      item.fillOffsetX = Math.max(-1, Math.min(1, dragState.origOffX + dx / dragState.maxShiftX));
    }
    if (dragState.maxShiftY > 0) {
      item.fillOffsetY = Math.max(-1, Math.min(1, dragState.origOffY + dy / dragState.maxShiftY));
    }
    applyFillTransform(item, dragState.maxShiftX, dragState.maxShiftY);
  });

  const endFillDrag = () => { dragState = null; };
  window.addEventListener('pointerup', endFillDrag);
  window.addEventListener('pointercancel', endFillDrag);

  el.btnUseRecommendedSize.addEventListener('click', () => {
    const item = getActiveItem();
    if (!item || !state.recommendedSizeId) return;
    switchActiveSize(state.recommendedSizeId);
  });

  el.btnUseBestAspectSize?.addEventListener('click', () => {
    const item = getActiveItem();
    if (!item || !state.bestAspectSizeId) return;
    switchActiveSize(state.bestAspectSizeId);
  });

  const showCountryConflictModal = (message, onReplace, onCancel) => {
    const modal = document.getElementById('countryConflictModal');
    const msgEl = document.getElementById('country-conflict-message');
    const replaceBtn = document.getElementById('clear-country-conflict-cart');
    if (!modal || !msgEl || !replaceBtn) {
      if (window.confirm(message)) onReplace?.();
      else onCancel?.();
      return;
    }
    msgEl.textContent = message;
    modal.style.display = 'block';

    const close = (cancelled) => {
      modal.style.display = 'none';
      if (cancelled) onCancel?.();
    };

    modal.querySelectorAll('.country-conflict-cancel').forEach((btn) => {
      btn.onclick = () => close(true);
    });
    modal.onclick = (e) => {
      if (e.target === modal) close(true);
    };
    replaceBtn.disabled = false;
    replaceBtn.textContent = 'Replace Cart';
    replaceBtn.onclick = async () => {
      replaceBtn.disabled = true;
      replaceBtn.textContent = 'Replacing Cart...';
      try {
        await onReplace?.();
        modal.style.display = 'none';
      } catch {
        msgEl.textContent = 'Unable to replace the cart. Please try again.';
      } finally {
        replaceBtn.disabled = false;
        replaceBtn.textContent = 'Replace Cart';
      }
    };
  };

  let prevShippingCountry = el.shopShippingCountrySelect?.value || 'AU';
  el.shopShippingCountrySelect?.addEventListener('change', async () => {
    const code = el.shopShippingCountrySelect.value;
    try {
      const res = await fetch('/shop-shipping-country', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-CSRF-TOKEN': window.DYP_CSRF_TOKEN || ''
        },
        body: JSON.stringify({ country_code: code, force_clear: 0 })
      });
      const data = await res.json();

      if (data?.country_conflict) {
        el.shopShippingCountrySelect.value = prevShippingCountry;
        showCountryConflictModal(
          data.message,
          async () => {
            const clearRes = await fetch('/shop-shipping-country', {
              method: 'POST',
              headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': window.DYP_CSRF_TOKEN || ''
              },
              body: JSON.stringify({ country_code: code, force_clear: 1 })
            });
            if (!clearRes.ok) throw new Error('Clear failed');
            document.querySelectorAll('.kt-cart-total').forEach((b) => { b.textContent = '0'; });
            window.location.reload();
          },
          () => {
            el.shopShippingCountrySelect.value = prevShippingCountry;
          }
        );
        return;
      }

      if (data?.error) {
        showPopupNotice('Shipping Country', data.message || 'Unable to switch shipping country.');
        el.shopShippingCountrySelect.value = prevShippingCountry;
        return;
      }

      prevShippingCountry = code;
      const nameEl = document.getElementById('shopping-country-name');
      if (nameEl) nameEl.textContent = code === 'NZ' ? 'New Zealand' : 'Australia';
      window.location.reload();
    } catch (err) {
      console.warn('Country update failed:', err);
      el.shopShippingCountrySelect.value = prevShippingCountry;
    }
  });

  const setPackageColumnsVisible = (visible) => {
    const ths = document.querySelectorAll('.dyp-products-table thead th');
    if (ths[2]) ths[2].style.display = visible ? '' : 'none';
    if (ths[3]) ths[3].style.display = visible ? '' : 'none';
    const totalsBox = document.querySelector('.dyp-cart-totals');
    if (totalsBox) totalsBox.style.display = visible ? '' : 'none';
  };

  const loadWeddingPackages = async () => {
    try {
      const [listRes, jsonRes] = await Promise.all([
        fetch('/wedding-packages-list'),
        fetch('/wedding-packages-json')
      ]);
      const list = await listRes.json();
      state.packageJson = await jsonRes.json();
      if (el.weddingPackageSelect) {
        let html = '<option value="">Select Bundle Package</option>';
        for (const pkg of (list || [])) {
          html += `<option value="${pkg.slug}">${pkg.name} - $${pkg.price}</option>`;
        }
        el.weddingPackageSelect.innerHTML = html;
      }
    } catch (e) {
      console.warn('Failed to load packages:', e);
    }
  };

  el.weddingPackageSelect?.addEventListener('change', async () => {
    const slug = el.weddingPackageSelect.value;
    state.selectedPackageSlug = slug;
    state.packageQtys = {};
    state.packageFrames = [];

    if (!slug) {
      if (el.packageRestrictionsInfo) el.packageRestrictionsInfo.style.display = 'none';
      setPackageColumnsVisible(true);
      if (el.productsTableBody) {
        el.productsTableBody.innerHTML = '<tr><td colspan="4" style="text-align:center; padding:18px;">Please select a bundle package</td></tr>';
      }
      return;
    }

    // Show package restrictions
    const pkg = state.packageJson?.packages?.find((p) => p.slug === slug);
    if (pkg?.restrictions && el.packageRestrictionsInfo && el.restrictionsContent) {
      const parts = [];
      for (const [k, r] of Object.entries(pkg.restrictions)) {
        const label = k.replace(/_/g, ' ').replace(/\b\w/g, (l) => l.toUpperCase());
        parts.push(`${r.total_limit} ${label}`);
      }
      el.restrictionsContent.textContent = `Package Includes: ${parts.join(' & ')}`;
      el.packageRestrictionsInfo.style.display = 'block';
    } else if (el.packageRestrictionsInfo) {
      el.packageRestrictionsInfo.style.display = 'none';
    }

    // Load package frames HTML from existing endpoint and map to state.packageFrames
    try {
      const fd = new FormData();
      fd.append('package_slug', slug);
      fd.append('_token', window.DYP_CSRF_TOKEN || '');
      const res = await fetch('/wedding-package-frames', { method: 'POST', body: fd });
      const html = await res.text();
      const tmp = document.createElement('tbody');
      tmp.innerHTML = html;
      const frames = [];
      for (const tr of tmp.querySelectorAll('tr')) {
        const inp = tr.querySelector('input[name="quantity"]');
        const tds = tr.querySelectorAll('td');
        if (!inp || !tds[1]) continue;
        const label = tds[1].textContent.replace(/\s+/g, ' ').trim();
        const [wIn, hIn] = parseDimensionsFromTitle(label);
        const prodId = parseInt(inp.dataset.productid || '0', 10);
        frames.push({
          id: `pkg_${prodId}`,
          productId: prodId,
          categoryId: 'wedding-package',
          dbCategoryId: parseInt(inp.dataset.category_id || '0', 10),
          packageProductId: parseInt(inp.dataset.package_product_id || '0', 10),
          packageSlug: inp.dataset.package_slug || slug,
          packagePrice: pkg?.price ? parseFloat(pkg.price) : null,
          isPackage: true,
          label,
          widthIn: wIn,
          heightIn: hIn,
          unitPrice: null,
          hasBorder: label.toLowerCase().includes('4mm') || label.toLowerCase().includes('white border')
        });
      }
      state.packageFrames = frames;
      setPackageColumnsVisible(false);
      renderPackageFramesTable();
      if (frames.length) {
        switchActiveSize(frames[0].id);
      }
    } catch (e) {
      console.warn('Failed to load package frames:', e);
    }
  });

  el.categorySelect.addEventListener('change', () => {
    const val = el.categorySelect.value;
    state.filterCategory = val;

    if (val === 'wedding-package') {
      if (el.weddingPackageDropdown) el.weddingPackageDropdown.style.display = 'block';
      if (el.packageRestrictionsInfo) el.packageRestrictionsInfo.style.display = 'none';
      state.selectedPackageSlug = '';
      state.packageFrames = [];
      state.packageQtys = {};
      setPackageColumnsVisible(false);
      loadWeddingPackages();
      if (el.productsTableBody) {
        el.productsTableBody.innerHTML = '<tr><td colspan="4" style="text-align:center; padding:18px;">Please select a bundle package</td></tr>';
      }
      return;
    }

    if (el.weddingPackageDropdown) el.weddingPackageDropdown.style.display = 'none';
    if (el.packageRestrictionsInfo) el.packageRestrictionsInfo.style.display = 'none';
    state.selectedPackageSlug = '';
    state.packageFrames = [];
    setPackageColumnsVisible(true);

    if (val !== 'all') {
      const cat = getCategory(val);
      state.activeCategoryId = cat.id;
      if (cat.sizes?.length) state.activeSizeId = cat.sizes[0].id;
      if (!cat.isCanvas && state.viewMode === '3d') setViewMode('2d');
    }
    renderProductsTable();
    syncControlsFromActiveItem();
    refreshActiveItemDisplay();
  });

  el.borderCheckbox?.addEventListener('change', () => {
    const item = getActiveItem();
    if (!item) return;
    item.border4mm = el.borderCheckbox.checked;
    refreshActiveItemDisplay();
  });

  el.canvasEdgeSelect?.addEventListener('change', () => {
    const item = getActiveItem();
    if (!item) return;
    item.canvasEdge = el.canvasEdgeSelect.value;
    updateCanvasEdgeDescription();
    if (state.viewMode === '3d') render3dIfActive();
  });

  el.btnApplyAll?.addEventListener('click', () => {
    const source = getActiveItem();
    if (!source) return;
    for (const item of state.items) {
      item.printOrientation = source.printOrientation;
      item.border4mm = getActiveCategoryObj()?.supportsBorder ? source.border4mm : false;
      item.canvasEdge = source.canvasEdge;
      item.metrics = computeItemMetrics(item);
    }
    el.applyAllFeedback.textContent = `Applied to ${state.items.length} photo(s)`;
    el.applyAllFeedback.classList.remove('hidden');
    setTimeout(() => el.applyAllFeedback.classList.add('hidden'), 3000);
    refreshActiveItemDisplay();
  });

  el.btnRemoveActive.addEventListener('click', async () => {
    if (state.activeIndex < 0) return;
    const [removed] = state.items.splice(state.activeIndex, 1);

    if (removed?.serverUrl) {
      try {
        await fetch('/design-your-prints/remove-temp', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': window.DYP_CSRF_TOKEN || ''
          },
          body: JSON.stringify({ url: removed.serverUrl })
        });
      } catch { }
    }

    if (state.items.length === 0) {
      window.location.href = '/shop';
    } else {
      selectItem(Math.min(state.activeIndex, state.items.length - 1));
    }
  });

  el.btnViewOrderJson?.addEventListener('click', () => {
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
      showPopupNotice('Copy Failed', 'Copy failed — please select and copy the JSON manually.');
    }
  });

  el.dypToastClose?.addEventListener('click', () => {
    el.dypToast?.classList.add('hidden');
  });

  let toastTimer = null;
  const showToast = (message, isError = false) => {
    if (!el.dypToast || !el.dypToastMessage) return;
    el.dypToastMessage.textContent = message;
    el.dypToast.classList.toggle('dyp-toast-error', Boolean(isError));
    el.dypToast.classList.remove('hidden');
    if (toastTimer) clearTimeout(toastTimer);
    toastTimer = setTimeout(() => el.dypToast?.classList.add('hidden'), 3000);
  };

  const showPopupNotice = (title, message) => {
    if (typeof window.showV3Notice === 'function') {
      window.showV3Notice(title || 'Notice', message || '', 'OK');
    } else {
      showToast(message, true);
    }
  };

  const showPackageRestrictionModal = (pkgName, violations) => {
    const modal = document.getElementById('packageRestrictionModal');
    const msgEl = document.getElementById('pkg-restriction-message');
    if (!modal || !msgEl) {
      showPopupNotice('Package Restriction', violations.join('\n'));
      return;
    }
    msgEl.innerHTML = `
      <div class="package-violation" style="background-color: #f8f9fa; padding: 15px; border-radius: 0;">
        <h6 class="text-danger mb-3" style="font-weight: bold; margin: 0 0 12px;">
          <i class="fas fa-gift"></i> ${pkgName}
        </h6>
        <ul style="list-style:none; padding:0; margin:0;">
          ${violations.map((v) => `<li style="color:#6c757d; font-size:14px; margin-bottom:8px;"><i class="fas fa-times-circle text-danger"></i> ${v}</li>`).join('')}
        </ul>
      </div>
    `;
    modal.style.display = 'block';
    modal.querySelectorAll('.pkg-modal-close').forEach((b) => {
      b.onclick = () => { modal.style.display = 'none'; };
    });
    modal.onclick = (e) => { if (e.target === modal) modal.style.display = 'none'; };
  };

  const validatePackageRestrictions = () => {
    if (state.filterCategory !== 'wedding-package' || !state.selectedPackageSlug) return true;
    const pkg = state.packageJson?.packages?.find((p) => p.slug === state.selectedPackageSlug);
    if (!pkg?.restrictions) return true;

    const selectedCount = getSelectedPhotosCount();
    const existingTypeCounts = {};
    const newTypeCounts = {};
    let packageProductId = null;

    for (const frame of state.packageFrames) {
      if (!packageProductId && frame.packageProductId) packageProductId = frame.packageProductId;
      const qty = Math.max(0, parseInt(state.packageQtys?.[frame.id] ?? 0, 10));
      if (qty <= 0) continue;
      const def = pkg.frames?.find((f) => Number(f.category_id) === Number(frame.dbCategoryId));
      if (def?.type) {
        const key = def.type.toLowerCase().replace(/\s+/g, '_');
        newTypeCounts[key] = (newTypeCounts[key] || 0) + qty * selectedCount;
      }
    }

    const existingCartItems = Array.isArray(window.DYP_CURRENT_CART_ITEMS) ? window.DYP_CURRENT_CART_ITEMS : [];
    if (existingCartItems.length > 0 && packageProductId) {
      for (const item of existingCartItems) {
        if (Number(item.is_package) === 1 && Number(item.package_product_id) === Number(packageProductId)) {
          const def = pkg.frames?.find((f) => Number(f.category_id) === Number(item.category_id));
          if (def?.type) {
            const key = def.type.toLowerCase().replace(/\s+/g, '_');
            existingTypeCounts[key] = (existingTypeCounts[key] || 0) + parseInt(item.quantity || 0, 10);
          }
        }
      }
    }

    const violations = [];
    for (const [key, r] of Object.entries(pkg.restrictions)) {
      const existingCount = existingTypeCounts[key] || 0;
      const newCount = newTypeCounts[key] || 0;
      const totalCount = existingCount + newCount;
      if (totalCount > r.total_limit) {
        const label = key.replace(/_/g, ' ').replace(/\b\w/g, (l) => l.toUpperCase());
        violations.push(`${label} limit exceeded. You have ${existingCount} in cart and trying to add ${newCount} more, but the limit is ${r.total_limit}.`);
      }
    }

    if (violations.length > 0) {
      showPackageRestrictionModal(pkg.name, violations);
      return false;
    }
    return true;
  };

  let isAddingToCart = false;
  const setAddCartLoading = (loading) => {
    const btns = [el.btnPanelAddToCart, el.btnAddToCart, el.btnStickyAddToCart].filter(Boolean);
    btns.forEach((btn) => {
      btn.disabled = loading;
    });
    if (el.btnPanelAddToCart) {
      el.btnPanelAddToCart.innerHTML = loading
        ? '<span class="dyp-btn-spinner" aria-hidden="true"></span> ADDING TO CART...'
        : 'ADD TO CART';
    }
  };

  const handleAddAllToCart = async () => {
    if (isAddingToCart) return;
    if (getSelectedPhotosCount() === 0) {
      showPopupNotice('No Image Selected', 'Please select an image');
      return;
    }
    const payload = buildAllOrderPayloads();
    if (!payload.length) {
      showPopupNotice('Quantity Required', 'Please set a quantity of at least 1 on one or more print sizes.');
      return;
    }
    if (!validatePackageRestrictions()) return;

    isAddingToCart = true;
    setAddCartLoading(true);
    let succeeded = false;
    try {
      const result = await addToCart(payload, state.items);
      if (result?.ok) {
        succeeded = true;
        state.sharedSizesQty = {};
        renderProductsTable();
        updateSummaryAndTotals();
        renderThumbnails();
        setAddCartLoading(false);
        showToast(result.message || 'Items added to cart successfully!');
        setTimeout(() => {
          window.location.reload();
        }, 1600);
      } else if (result?.countryConflict) {
        isAddingToCart = false;
        setAddCartLoading(false);
        showCountryConflictModal(result.message, async () => {
          const clearRes = await fetch('/clear-cart', {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json',
              'Accept': 'application/json',
              'X-CSRF-TOKEN': window.DYP_CSRF_TOKEN || ''
            },
            body: JSON.stringify({})
          });
          if (!clearRes.ok) throw new Error('Clear failed');
          await handleAddAllToCart();
        });
      } else {
        showPopupNotice('Unable to Add to Cart', result?.message || 'Unable to add items to cart.');
      }
    } finally {
      if (!succeeded) {
        isAddingToCart = false;
        setAddCartLoading(false);
      }
    }
  };
  el.btnAddToCart?.addEventListener('click', handleAddAllToCart);
  el.btnStickyAddToCart?.addEventListener('click', handleAddAllToCart);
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
        serverUrl: null,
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
        filterCategory: 'all',
        sizeId: defaultSize.id,
        sizeObj: defaultSize,
        selectedForOrder: false,
        border4mm: false,
        canvasEdge: 'gallery_wrap',
        fitMode: 'fit',
        fillOffsetX: 0,
        fillOffsetY: 0,
        metrics: null
      };

      item.metrics = computeItemMetrics(item);
      state.items.push(item);
      added++;

      // Persist immediately in Laravel Session temImages (same as existing /shop flow)
      try {
        const fd = new FormData();
        fd.append('files[]', file, file.name);
        const upRes = await fetch('/design-your-prints/upload-temp', {
          method: 'POST',
          headers: {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': window.DYP_CSRF_TOKEN || ''
          },
          body: fd
        });
        if (upRes.ok) {
          const upData = await upRes.json();
          if (upData?.images?.[0]?.url) {
            item.serverUrl = upData.images[0].url;
          }
        }
      } catch (upErr) {
        console.warn('Temp session upload failed:', upErr);
      }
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
    el.uploadSection?.classList.add('hidden');
    el.emptyState.classList.add('hidden');
    el.workspace.classList.remove('hidden');
    el.stickyCartBar?.classList.remove('hidden');
    el.dropZone.classList.add('compact');
    if (el.btnViewOrderJson) el.btnViewOrderJson.disabled = false;
    if (el.btnAddToCart) el.btnAddToCart.disabled = false;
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

  const activeCat = getActiveCategoryObj();
  if (!activeCat.isCanvas && state.viewMode === '3d') {
    setViewMode('2d');
  }

  syncControlsFromActiveItem();
  refreshActiveItemDisplay();
}

function switchActiveSize(sizeId) {
  const item = getActiveItem();
  const found = findSizeAcrossCatalog(sizeId);
  if (found) {
    state.activeCategoryId = found.cat.id;
    state.activeSizeId = found.size.id;
    if (item) {
      if (!found.cat.supportsBorder) item.border4mm = false;
      else if (typeof found.size.hasBorder === 'boolean') item.border4mm = found.size.hasBorder;
    }
    if (!found.cat.isCanvas && state.viewMode === '3d') setViewMode('2d');
  }

  // Highlight active row in-place without rebuilding the table or resetting scroll/QTY
  if (el.productsTableBody) {
    for (const row of el.productsTableBody.querySelectorAll('tr')) {
      row.classList.toggle('active-size-row', row.dataset.sizeId === state.activeSizeId);
    }
  }

  if (!item) return;
  syncControlsFromActiveItem();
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
  const activeCat = getActiveCategoryObj();
  if (!item || !activeCat?.isCanvas) return;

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

  const activeCat = getActiveCategoryObj();
  el.activeFileName.textContent = item.filename;
  const sizePart = item.fileSizeBytes > 0 ? ` • ${formatFileSize(item.fileSizeBytes)}` : '';
  el.activeFileMeta.textContent = `${item.naturalWidth} × ${item.naturalHeight} px • ${item.format}${sizePart}`;
  el.categorySelect.value = state.filterCategory || 'all';

  if (el.borderGroup && el.borderCheckbox) {
    if (activeCat.supportsBorder) {
      el.borderGroup.classList.remove('hidden');
      el.borderCheckbox.checked = item.border4mm;
    } else {
      el.borderGroup.classList.add('hidden');
      el.borderCheckbox.checked = false;
    }
  }

  if (activeCat.isCanvas) {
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
  const activeId = el.canvasEdgeSelect?.value || 'gallery_wrap';
  const edge = state.catalog.canvasSettings.edgeStyles.find(
    (e) => e.id === activeId
  );
  if (el.canvasEdgeDesc) el.canvasEdgeDesc.textContent = edge?.description || '';
  if (el.canvasEdgeButtons) {
    el.canvasEdgeButtons.querySelectorAll('.dyp-edge-btn').forEach((btn) => {
      btn.classList.toggle('active', btn.dataset.edgeId === activeId);
    });
  }
}

function refreshActiveItemDisplay() {
  const item = getActiveItem();
  if (!item) return;

  const activeCat = getActiveCategoryObj();
  const activeSize = getActiveSizeObj();
  const metrics = computeItemMetrics(item, activeSize, activeCat);
  item.metrics = metrics;

  if (el.photoShapeBadge) {
    const photoShape = item.naturalWidth === item.naturalHeight
      ? 'Square'
      : (item.naturalHeight > item.naturalWidth ? 'Portrait' : 'Landscape');
    el.photoShapeBadge.innerHTML = `Photo Shape: <strong>${photoShape}</strong>`;
  }
  const isSquarePrint = Math.abs(metrics.finishedWidthIn - metrics.finishedHeightIn) < 0.01;
  el.orientationLabel.textContent = isSquarePrint
    ? 'Square'
    : (item.printOrientation === 'portrait' ? 'Portrait' : 'Landscape');

  // Quality Banner (Simple, Customer-Friendly Labels)
  el.qualityBanner.className = `quality-banner quality-${metrics.qualityColor}`;
  el.qualityBadge.className = `quality-pill pill-${metrics.qualityColor}`;
  if (metrics.qualityStatus === 'poor_quality' || metrics.qualityStatus === 'low_quality') {
    el.qualityBadge.textContent = 'Low Quality';
    el.qualityMessage.textContent = metrics.qualityStatus === 'poor_quality'
      ? 'This photo may look blurry at this print size. Try a smaller size for sharper results.'
      : 'This photo may look slightly soft at this print size.';
  } else if (metrics.qualityStatus === 'very_good') {
    el.qualityBadge.textContent = 'Very Good';
    el.qualityMessage.textContent = 'Very good quality – Crisp, clear results at this print size.';
  } else if (metrics.qualityStatus === 'good') {
    el.qualityBadge.textContent = 'Good';
    el.qualityMessage.textContent = 'Good quality – Suitable for printing at this size.';
  } else {
    el.qualityBadge.textContent = 'Excellent';
    el.qualityMessage.textContent = 'Excellent quality – Ideal for printing at this size.';
  }
  if (el.qualityPpi) el.qualityPpi.textContent = `${metrics.horizontalPpi} H × ${metrics.verticalPpi} V PPI`;

  // Always populate Advanced Technical Details note
  el.qualityPixelNote.textContent = metrics.aspectCompatible
    ? `Source is ${item.naturalWidth}×${item.naturalHeight} px. Target ${metrics.targetPpi} PPI requires ${metrics.requiredWidthPx}×${metrics.requiredHeightPx} px.`
    : `Source is ${item.naturalWidth}×${item.naturalHeight} px. At ${metrics.targetPpi} PPI — Fit-within (with margins): ~${metrics.fitRequiredWidthPx}×${metrics.fitRequiredHeightPx} px • Full-bleed (no margins): ${metrics.requiredWidthPx}×${metrics.requiredHeightPx} px.`;

  if (metrics.qualityStatus === 'low_quality' || metrics.qualityStatus === 'poor_quality') {
    const rec = recommendBetterSize({
      sourceWidthPx: item.naturalWidth,
      sourceHeightPx: item.naturalHeight,
      availableSizes: activeCat.sizes,
      currentSizeId: activeSize.id,
      currentEffectivePpi: metrics.effectivePpi,
      borderMm: getBorderMmForItem(item, activeSize, activeCat),
      printOrientation: item.printOrientation,
      isCanvas: isCanvasCategory(activeCat)
    });

    if (rec) {
      const recMetrics = computeItemMetrics(item, rec, activeCat);
      const recSimpleLabel = (recMetrics.qualityStatus === 'poor_quality' || recMetrics.qualityStatus === 'low_quality')
        ? 'Low Quality'
        : recMetrics.qualityLabel;
      state.recommendedSizeId = rec.id;
      if (el.qualityRecText) {
        el.qualityRecText.innerHTML =
          `Try <strong>${rec.label}</strong> for sharper results (${recSimpleLabel})`;
      }
      el.btnUseRecommendedSize.textContent = `Switch to ${rec.label}`;
      el.btnUseRecommendedSize.classList.remove('hidden');
      el.qualityActionRow.classList.remove('hidden');
    } else {
      state.recommendedSizeId = null;
      if (el.qualityRecText) {
        el.qualityRecText.textContent = 'No sharper print size is available in this category for this photo.';
      }
      el.btnUseRecommendedSize.classList.add('hidden');
      el.qualityActionRow.classList.remove('hidden');
    }
  } else {
    state.recommendedSizeId = null;
    el.qualityActionRow.classList.add('hidden');
  }

  const isFill = item.fitMode === 'fill';
  el.btnModeFit?.classList.toggle('active', !isFill);
  el.btnModeFill?.classList.toggle('active', isFill);
  el.btnCenterFill?.classList.toggle('hidden', !isFill);
  el.adjustZoomGroup?.classList.toggle('hidden', !isFill);
  el.btnApplyCrop?.classList.toggle('hidden', !isFill);
  el.btnResetCrop?.classList.toggle('hidden', !item.isCropped);
  el.adjustDragHint?.classList.toggle('hidden', !isFill);
  if (isFill) {
    const zoomPct = Math.round(Math.max(1, Math.min(3, Number(item.fillZoom) || 1)) * 100);
    if (el.fillZoomRange) el.fillZoomRange.value = String(zoomPct);
    if (el.fillZoomVal) el.fillZoomVal.textContent = `${zoomPct}%`;
  }

  // White Space Notice (shown only in Fit mode when extra margins appear)
  if (metrics.aspectCompatible || isFill) {
    el.aspectBanner.className = 'aspect-banner aspect-match hidden';
  } else {
    const sideText = metrics.unprintedMarginYMm > 0.1 ? 'top and bottom' : 'left and right';
    el.aspectBanner.className = 'aspect-banner aspect-mismatch';
    el.aspectBadge.textContent = 'White Space Notice';
    el.aspectMessage.textContent = `Your full photo is preserved without cropping — white space will appear on the ${sideText} to fit this print shape.`;
  }

  if (!metrics.aspectCompatible && el.btnUseBestAspectSize) {
    const ratioDiff = Math.abs(metrics.imageAspectRatio - metrics.printAspectRatio) / metrics.printAspectRatio;
    const bestAspect = ratioDiff > 0.15
      ? findBestAspectFitSize({
        sourceWidthPx: item.naturalWidth,
        sourceHeightPx: item.naturalHeight,
        availableSizes: activeCat.sizes,
        currentSizeId: activeSize.id,
        borderMm: getBorderMmForItem(item, activeSize, activeCat),
        printOrientation: item.printOrientation
      })
      : null;

    if (bestAspect && el.bestAspectRecBox && el.bestAspectDetails) {
      const recSize = bestAspect.size;
      const recMetrics = bestAspect.metrics;
      const marginIn = Math.max(
        recMetrics.printableWidthIn - recMetrics.fittedWidthIn,
        recMetrics.printableHeightIn - recMetrics.fittedHeightIn
      );
      const marginText = recMetrics.aspectCompatible
        ? 'None (Exact fit)'
        : `${marginIn.toFixed(2)}" (${Math.max(recMetrics.unprintedMarginXMm, recMetrics.unprintedMarginYMm).toFixed(1)} mm)`;

      const recSimple = (recMetrics.qualityStatus === 'poor_quality' || recMetrics.qualityStatus === 'low_quality')
        ? 'Low Quality'
        : recMetrics.qualityLabel;
      state.bestAspectSizeId = recSize.id;
      el.bestAspectDetails.innerHTML =
        `Best match without extra white space: <strong>${recSize.label}</strong> (${recSimple})`;
      el.btnUseBestAspectSize.textContent = `Switch to ${recSize.label}`;
      el.btnUseBestAspectSize.classList.remove('hidden');
      el.bestAspectRecBox.classList.remove('hidden');
    } else if (el.bestAspectRecBox) {
      state.bestAspectSizeId = null;
      el.bestAspectRecBox.classList.add('hidden');
    }
  } else if (el.bestAspectRecBox) {
    state.bestAspectSizeId = null;
    el.bestAspectRecBox.classList.add('hidden');
  }

  // Automatic Fit Preview
  renderFitPreview(item, metrics, activeSize);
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

  refreshProductsTableTotals();
  updateSummaryAndTotals();
  updateQualitySummary();
  renderThumbnails();
}

function renderFitPreview(item, metrics, activeSize = getActiveSizeObj()) {
  if (el.fitPreviewImg.src !== item.objectUrl) {
    el.fitPreviewImg.src = item.objectUrl;
  }

  const aspect = metrics.finishedWidthIn / metrics.finishedHeightIn;
  const stageAvailW = Math.max(240, (el.fitStageWrapper.clientWidth || 620) - 36);
  const maxW = Math.min(720, stageAvailW);
  const maxH = window.innerWidth <= 600
    ? 300
    : Math.min(460, Math.max(320, Math.round(window.innerHeight * 0.46)));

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

  let borderPx = 0;
  if (metrics.borderMm > 0) {
    borderPx = Math.max(6, Math.round((metrics.borderMm / 25.4 / metrics.finishedWidthIn) * frameW));
    el.fitFrameOuter.style.padding = `${borderPx}px`;
    el.fitFrameOuter.classList.add('has-white-border');
    el.fitFrameLabel.textContent = `Finished ${activeSize.label} (4 mm White Border)`;
  } else {
    el.fitFrameOuter.style.padding = '0px';
    el.fitFrameOuter.classList.remove('has-white-border');
    el.fitFrameLabel.textContent = `Finished ${activeSize.label}`;
  }

  const innerW = Math.max(10, frameW - borderPx * 2);
  const innerH = Math.max(10, frameH - borderPx * 2);
  const isFill = item.fitMode === 'fill';

  if (isFill) {
    el.fitPrintableArea.classList.add('is-fill-mode');
    const imgRatio = item.naturalWidth / item.naturalHeight;
    const printRatio = innerW / innerH;
    const zoom = Math.max(1, Math.min(3, Number(item.fillZoom) || 1));
    let imgWpx, imgHpx;
    if (imgRatio >= printRatio) {
      imgHpx = Math.round(innerH * zoom);
      imgWpx = Math.round(innerH * imgRatio * zoom);
    } else {
      imgWpx = Math.round(innerW * zoom);
      imgHpx = Math.round((innerW / imgRatio) * zoom);
    }
    const maxShiftX = Math.max(0, (imgWpx - innerW) / 2);
    const maxShiftY = Math.max(0, (imgHpx - innerH) / 2);
    el.fitPreviewImg.dataset.maxShiftX = String(maxShiftX);
    el.fitPreviewImg.dataset.maxShiftY = String(maxShiftY);
    el.fitPreviewImg.style.width = `${imgWpx}px`;
    el.fitPreviewImg.style.height = `${imgHpx}px`;
    const pxX = Math.round((item.fillOffsetX || 0) * maxShiftX);
    const pxY = Math.round((item.fillOffsetY || 0) * maxShiftY);
    el.fitPreviewImg.style.transform = `translate(calc(-50% + ${pxX}px), calc(-50% + ${pxY}px))`;
    if (el.fitCropGhostImg) {
      if (el.fitCropGhostImg.src !== item.objectUrl) el.fitCropGhostImg.src = item.objectUrl;
      el.fitCropGhostImg.style.width = `${imgWpx}px`;
      el.fitCropGhostImg.style.height = `${imgHpx}px`;
      el.fitCropGhostImg.style.transform = `translate(calc(-50% + ${pxX}px), calc(-50% + ${pxY}px))`;
      el.fitCropGhostImg.classList.remove('hidden');
    }
    if (el.btnCenterFill) {
      el.btnCenterFill.disabled = Math.abs(item.fillOffsetX || 0) < 0.01 && Math.abs(item.fillOffsetY || 0) < 0.01;
    }
  } else {
    el.fitPrintableArea.classList.remove('is-fill-mode');
    el.fitCropGhostImg?.classList.add('hidden');
    el.fitPreviewImg.dataset.maxShiftX = '0';
    el.fitPreviewImg.dataset.maxShiftY = '0';
    el.fitPreviewImg.style.transform = '';
    const imgWpx = Math.round((metrics.fittedWidthIn / metrics.printableWidthIn) * innerW);
    const imgHpx = Math.round((metrics.fittedHeightIn / metrics.printableHeightIn) * innerH);
    el.fitPreviewImg.style.width = `${imgWpx}px`;
    el.fitPreviewImg.style.height = `${imgHpx}px`;
  }

  const fmtIn2 = (v) => (Math.round((Number(v) + 1e-9) * 100) / 100).toFixed(2);
  if (el.fitDimensionsReadout) {
    const parts = [
      `Outer Print Frame: ${metrics.finishedWidthIn}" × ${metrics.finishedHeightIn}"`,
      ...(metrics.borderMm > 0
        ? [`4 mm White Border: ${metrics.borderMm} mm on all 4 sides (Printable area: ${fmtIn2(metrics.printableWidthIn)}" × ${fmtIn2(metrics.printableHeightIn)}")`]
        : []),
      isFill
        ? `Mode: Fill Print Area — Printed Area: ${fmtIn2(metrics.fittedWidthIn)}" × ${fmtIn2(metrics.fittedHeightIn)}"`
        : `Image Fits: ${fmtIn2(metrics.fittedWidthIn)}" × ${fmtIn2(metrics.fittedHeightIn)}"`,
      ...(isFill && metrics.cropRect
        ? [`Source Crop Region: ${metrics.cropRect.width} × ${metrics.cropRect.height} px (origin x:${metrics.cropRect.x}, y:${metrics.cropRect.y})`]
        : [])
    ];
    if (!isFill && metrics.unprintedMarginYMm > 0.1) {
      parts.push(
        `Additional Aspect-Ratio Margin — Top: ${metrics.topMarginIn.toFixed(2)}" (${metrics.topMarginMm.toFixed(1)} mm) • Bottom: ${metrics.bottomMarginIn.toFixed(2)}" (${metrics.bottomMarginMm.toFixed(1)} mm) • Total extra: ${metrics.unprintedMarginYIn.toFixed(2)}" (${metrics.unprintedMarginYMm.toFixed(1)} mm)`
      );
    } else if (!isFill && metrics.unprintedMarginXMm > 0.1) {
      parts.push(
        `Additional Aspect-Ratio Margin — Left: ${metrics.leftMarginIn.toFixed(2)}" (${metrics.leftMarginMm.toFixed(1)} mm) • Right: ${metrics.rightMarginIn.toFixed(2)}" (${metrics.rightMarginMm.toFixed(1)} mm) • Total extra: ${metrics.unprintedMarginXIn.toFixed(2)}" (${metrics.unprintedMarginXMm.toFixed(1)} mm)`
      );
    }
    el.fitDimensionsReadout.innerHTML = parts.join('<br>');
  }

  if (isFill && !metrics.aspectCompatible) {
    const cropSides = (item.naturalWidth / item.naturalHeight) >= (metrics.printableWidthIn / metrics.printableHeightIn)
      ? 'Left and right edges'
      : 'Top and bottom edges';
    el.fitStageTip.textContent = `Print area filled — ${cropSides} may be cropped. Drag the photo to choose which part stays visible.`;
  } else if (metrics.borderMm > 0 && !metrics.aspectCompatible) {
    el.fitStageTip.textContent = 'Includes a 4 mm white border on all 4 sides, plus extra white space so none of your photo is cropped.';
  } else if (metrics.borderMm > 0) {
    el.fitStageTip.textContent = 'Includes a 4 mm white border on all 4 sides — full photo fits cleanly.';
  } else {
    el.fitStageTip.textContent = metrics.aspectCompatible
      ? 'Full photo fills the entire print area cleanly.'
      : 'Full photo preserved without cropping — white areas show unprinted space.';
  }
}

function renderPackageFramesTable() {
  if (!el.productsTableBody) return;
  el.productsTableBody.innerHTML = '';

  for (const frame of state.packageFrames || []) {
    const qty = Math.max(0, parseInt(state.packageQtys?.[frame.id] ?? 0, 10));
    const tr = document.createElement('tr');
    tr.dataset.sizeId = frame.id;
    if (frame.id === state.activeSizeId) tr.classList.add('active-size-row');

    tr.addEventListener('click', (e) => {
      if (e.target.closest('.dyp-prod-qty-cell, .dyp-prod-qty-input')) return;
      switchActiveSize(frame.id);
    });

    const tdQty = document.createElement('td');
    tdQty.className = 'dyp-prod-qty-cell';
    tdQty.addEventListener('click', (e) => e.stopPropagation());

    const qtyInput = document.createElement('input');
    qtyInput.type = 'number';
    qtyInput.min = '0';
    qtyInput.max = '99999';
    qtyInput.className = 'dyp-prod-qty-input';
    qtyInput.value = String(qty);
    qtyInput.addEventListener('click', (e) => e.stopPropagation());
    qtyInput.addEventListener('mousedown', (e) => e.stopPropagation());

    const onPkgQty = () => {
      const nextQty = Math.max(0, Math.min(99999, parseInt(qtyInput.value || '0', 10)));
      state.packageQtys[frame.id] = nextQty;
      renderThumbnails();
    };
    qtyInput.addEventListener('input', onPkgQty);
    qtyInput.addEventListener('change', (e) => { e.stopPropagation(); onPkgQty(); });
    tdQty.appendChild(qtyInput);

    const tdDesc = document.createElement('td');
    tdDesc.textContent = frame.label;

    tr.appendChild(tdQty);
    tr.appendChild(tdDesc);
    el.productsTableBody.appendChild(tr);
  }
}

function refreshProductsTableTotals() {
  if (!el.productsTableBody) return;
  const selectedCount = Math.max(1, getSelectedPhotosCount());
  for (const row of el.productsTableBody.querySelectorAll('tr')) {
    const sizeId = row.dataset.sizeId;
    const unitPrice = parseFloat(row.dataset.unitPrice || '');
    const qty = Math.max(0, parseInt(state.sharedSizesQty?.[sizeId] ?? 0, 10));
    const tdTotal = row.querySelector('.dyp-prod-total-cell');
    if (!tdTotal) continue;
    const pInfo = getPrice({
      unitPrice: Number.isFinite(unitPrice) ? unitPrice : null,
      quantity: qty * selectedCount
    });
    tdTotal.textContent = pInfo.lineTotal !== null ? `$${pInfo.lineTotal.toFixed(2)}` : (qty > 0 ? 'At cart' : '—');
  }
}

function renderProductsTable() {
  if (!el.productsTableBody) return;
  el.productsTableBody.innerHTML = '';

  const filterVal = state.filterCategory || 'all';
  const rows = filterVal === 'all'
    ? getAllCatalogSizes()
    : (getCategory(filterVal)?.sizes || getActiveCategoryObj().sizes);

  const selectedCount = Math.max(1, getSelectedPhotosCount());

  for (const size of rows) {
    const qty = Math.max(0, parseInt(state.sharedSizesQty?.[size.id] ?? 0, 10));
    const isPreviewing = size.id === state.activeSizeId;

    const tr = document.createElement('tr');
    tr.dataset.sizeId = size.id;
    tr.dataset.unitPrice = size.unitPrice !== null && size.unitPrice !== undefined ? String(size.unitPrice) : '';
    if (isPreviewing) tr.classList.add('active-size-row');

    tr.addEventListener('click', (e) => {
      if (e.target.closest('.dyp-prod-qty-cell, .dyp-prod-qty-input')) return;
      switchActiveSize(size.id);
    });

    const tdQty = document.createElement('td');
    tdQty.className = 'dyp-prod-qty-cell';
    tdQty.addEventListener('click', (e) => e.stopPropagation());

    const qtyInput = document.createElement('input');
    qtyInput.type = 'number';
    qtyInput.min = '0';
    qtyInput.max = '99999';
    qtyInput.className = 'dyp-prod-qty-input';
    qtyInput.value = String(qty);
    qtyInput.setAttribute('aria-label', `Quantity for ${size.label}`);

    qtyInput.addEventListener('click', (e) => e.stopPropagation());
    qtyInput.addEventListener('mousedown', (e) => e.stopPropagation());

    const handleQtyUpdate = () => {
      const nextQty = Math.max(0, Math.min(99999, parseInt(qtyInput.value || '0', 10)));
      if (!state.sharedSizesQty) state.sharedSizesQty = {};
      state.sharedSizesQty[size.id] = nextQty;
      const pInfo = getPrice({ unitPrice: size.unitPrice, quantity: nextQty * Math.max(1, getSelectedPhotosCount()) });
      tdTotal.textContent = pInfo.lineTotal !== null ? `$${pInfo.lineTotal.toFixed(2)}` : (nextQty > 0 ? 'At cart' : '—');
      updateSummaryAndTotals();
      renderThumbnails();
    };

    qtyInput.addEventListener('input', handleQtyUpdate);
    qtyInput.addEventListener('change', (e) => {
      e.stopPropagation();
      handleQtyUpdate();
    });

    tdQty.appendChild(qtyInput);

    const tdDesc = document.createElement('td');
    tdDesc.textContent = size.label;

    const pInfo = getPrice({ unitPrice: size.unitPrice, quantity: qty * selectedCount });
    const tdPrice = document.createElement('td');
    tdPrice.textContent = pInfo.unitPrice !== null ? `$${pInfo.unitPrice.toFixed(2)}` : 'At cart';

    const tdTotal = document.createElement('td');
    tdTotal.className = 'dyp-prod-total-cell';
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
  const effectivePhotos = Math.max(1, getSelectedPhotosCount());

  let totalQty = 0;
  let totalAmount = 0;
  let hasRealPrices = false;
  let hasAnyQty = false;

  for (const [sizeId, rawQty] of Object.entries(state.sharedSizesQty || {})) {
    const qty = Math.max(0, parseInt(rawQty || 0, 10));
    if (qty <= 0) continue;
    hasAnyQty = true;
    const lineQty = qty * effectivePhotos;
    totalQty += lineQty;
    const sizeObj = findSizeAcrossCatalog(sizeId)?.size;
    const p = getPrice({ unitPrice: sizeObj?.unitPrice, quantity: lineQty });
    if (p.lineTotal !== null) {
      totalAmount += p.lineTotal;
      hasRealPrices = true;
    }
  }

  const priceDisplay = hasRealPrices
    ? `$${totalAmount.toFixed(2)}`
    : (!hasAnyQty ? '$0.00' : 'Price shown at cart');
  el.photoCount.textContent = String(state.items.length);
  if (el.orderItemCount) el.orderItemCount.textContent = String(orderLines.length);
  el.itemPriceLabel.textContent = priceDisplay;
  if (el.cartHeaderItems) {
    el.cartHeaderItems.textContent = `${totalQty} item${totalQty === 1 ? '' : 's'}`;
  }
  if (el.stickySummaryText) {
    el.stickySummaryText.textContent = `${state.items.length} photo(s) • ${orderLines.length} print line(s) • Total qty: ${totalQty} • ${priceDisplay}`;
  }
  if (el.readyToCartPill) {
    const isReady = hasAnyQty && getSelectedPhotosCount() > 0;
    el.readyToCartPill.classList.toggle('hidden', !isReady);
  }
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
  const activeCat = getActiveCategoryObj();
  const activeSize = getActiveSizeObj();
  const sharedTotalQty = getSharedTotalQty();

  state.items.forEach((item, idx) => {
    const m = computeItemMetrics(item, activeSize, activeCat);
    item.metrics = m;
    const isWarn = m.qualityStatus === 'low_quality' || m.qualityStatus === 'poor_quality';
    if (state.onlyWarnings && !isWarn) return;

    const isSelectedForOrder = item.selectedForOrder !== false;
    const card = document.createElement('div');
    card.className = `thumb-card ${idx === state.activeIndex ? 'active' : ''}${isSelectedForOrder ? '' : ' excluded'}`;
    card.addEventListener('click', () => selectItem(idx));

    const check = document.createElement('input');
    check.type = 'checkbox';
    check.className = 'thumb-select-check';
    check.checked = isSelectedForOrder;
    check.title = 'Include this photo in order';
    check.setAttribute('aria-label', `Select ${item.filename} for order`);
    check.addEventListener('click', (e) => e.stopPropagation());
    check.addEventListener('change', () => {
      item.selectedForOrder = check.checked;
      refreshProductsTableTotals();
      updateSummaryAndTotals();
      renderThumbnails();
    });

    const img = document.createElement('img');
    img.className = 'thumb-img';
    img.src = item.objectUrl;
    img.alt = item.filename;

    const meta = document.createElement('div');
    meta.className = 'thumb-meta';

    const name = document.createElement('div');
    name.className = 'thumb-name';
    name.textContent = item.filename;

    const statusText = isSelectedForOrder
      ? (sharedTotalQty > 0 ? `Selected • Qty ${sharedTotalQty}` : 'Selected')
      : 'Not selected';
    const sub = document.createElement('div');
    sub.className = 'thumb-sub';
    sub.textContent = `${activeSize.label} • ${statusText}`;

    const pill = document.createElement('span');
    pill.className = `quality-pill pill-${m.qualityColor}`;
    if (m.qualityStatus === 'poor_quality' || m.qualityStatus === 'low_quality') {
      pill.textContent = 'Low Quality';
    } else {
      pill.textContent = m.qualityLabel;
    }

    meta.appendChild(name);
    meta.appendChild(sub);
    meta.appendChild(pill);

    card.appendChild(check);
    card.appendChild(img);
    card.appendChild(meta);
    el.thumbnailList.appendChild(card);
  });
}

function buildAllOrderPayloads() {
  const lines = [];
  const selectedItems = getSelectedItems();
  if (!selectedItems.length) return lines;

  if (state.filterCategory === 'wedding-package' && state.selectedPackageSlug) {
    const pkgCat = { id: 'wedding-package', name: 'Print Bundles for Every Occasion', supportsBorder: true, isCanvas: false };
    for (const item of selectedItems) {
      for (const frame of state.packageFrames || []) {
        const qty = Math.max(0, parseInt(state.packageQtys?.[frame.id] ?? 0, 10));
        if (qty <= 0) continue;
        const scopedItem = { ...item, categoryId: 'wedding-package', categoryObj: pkgCat, sizeId: frame.id, sizeObj: frame, quantity: qty };
        if (typeof frame.hasBorder === 'boolean') scopedItem.border4mm = frame.hasBorder;
        const metrics = computeItemMetrics(scopedItem, frame, pkgCat);
        lines.push(buildOrderLinePayload(scopedItem, metrics));
      }
    }
    return lines;
  }

  for (const item of selectedItems) {
    for (const cat of state.catalog.categories) {
      for (const sizeObj of cat.sizes) {
        const qty = Math.max(0, parseInt(state.sharedSizesQty?.[sizeObj.id] ?? 0, 10));
        if (qty <= 0) continue;

        const scopedItem = { ...item, categoryId: cat.id, categoryObj: cat, sizeId: sizeObj.id, sizeObj, quantity: qty };
        if (typeof sizeObj.hasBorder === 'boolean') scopedItem.border4mm = sizeObj.hasBorder;
        const metrics = computeItemMetrics(scopedItem, sizeObj, cat);
        lines.push(buildOrderLinePayload(scopedItem, metrics));
      }
    }
  }
  return lines;
}

init();

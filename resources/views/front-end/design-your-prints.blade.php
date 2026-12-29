@extends('front-end.layout.main')

@section('styles')
<link rel="stylesheet" href="{{ asset('assets/design-your-prints/css/styles.css') }}?v={{ filemtime(public_path('assets/design-your-prints/css/styles.css')) }}" />
<style>
  /* Hide site-wide floating buttons and footer newsletter strip on this focused ordering page */
  html,
  body,
  .main-page {
    background-color: #FFFFFF !important;
    color: #303632 !important;
  }

  .newsletter-popup-button-container,
  .ambassador-button-container,
  .footer-top-strip {
    display: none !important;
  }
</style>
@endsection

@section('content')
<div class="dyp-page-shell">
  <div class="dyp-topbar">
    <div class="dyp-topbar-inner">
      <div class="dyp-brand">
        <div>
          <h1>Design Your Prints</h1>
          <p class="dyp-subtitle">Automatic print dimension, aspect-ratio, and resolution check before you order.</p>
        </div>
      </div>
      <div class="dyp-header-actions">
        <a href="{{ url('/shop') }}" class="dyp-btn dyp-btn-back" title="Return to Shop order options">
          <span aria-hidden="true">&#8592;</span>
          <span>Choose a different option</span>
        </a>
      </div>
    </div>
  </div>

  <div class="dyp-main">
    <!-- Initial Loader (visible until session images finish loading) -->
    <div id="dypInitialLoader" class="dyp-initial-loader" role="status" aria-live="polite">
      <div class="dyp-loader-spinner" aria-hidden="true"></div>
      <div class="dyp-loader-title">Loading your photos...</div>
      <div id="dypInitialLoaderSub" class="dyp-loader-sub">Preparing print preview and quality check</div>
    </div>

    <!-- Hidden file input container for + Add button inside workspace -->
    <section id="uploadSection" class="dyp-upload-bar hidden">
      <div id="dropZone" class="drop-zone" tabindex="0" role="button" aria-label="Upload photos by dragging and dropping or clicking">
        <input id="fileInput" type="file" accept="image/jpeg,image/png,image/webp,image/gif" multiple hidden />
        <div class="drop-zone-content">
          <div class="drop-icon" aria-hidden="true">🖼️</div>
          <div>
            <strong>Drag &amp; drop your photos here</strong> or <span class="link-like">browse files</span>
            <div class="drop-hint">Supports JPG, PNG, WebP. Upload multiple photos — dimensions and print quality are detected automatically.</div>
          </div>
        </div>
      </div>
      <div id="uploadErrorBanner" class="upload-error-banner hidden" role="alert"></div>
    </section>

    <section id="emptyState" class="empty-state hidden"></section>

    <!-- Main Workspace (shown once >= 1 image is uploaded) -->
    <section id="workspace" class="workspace hidden">
      <!-- Left: Thumbnails List -->
      <aside class="thumb-sidebar" aria-label="Uploaded photos">
        <div class="sidebar-header">
          <h2>Your Photos (<span id="photoCount">0</span>)</h2>
          <button id="btnAddMore" class="dyp-btn dyp-btn-small dyp-btn-secondary" type="button">+ Add</button>
        </div>

        <div class="quality-summary-bar">
          <div id="qualitySummaryText" class="quality-summary-text">0 photos</div>
          <label class="filter-low-label">
            <input id="filterLowQuality" type="checkbox" />
            <span>Show only warnings</span>
          </label>
          <div class="thumb-bulk-actions">
            <button id="btnSelectAllPhotos" class="thumb-bulk-btn" type="button">Select All</button>
            <button id="btnDeselectAllPhotos" class="thumb-bulk-btn" type="button">Deselect All</button>
          </div>
        </div>

        <div id="thumbnailList" class="thumbnail-list"></div>
      </aside>

      <!-- Center: Automatic Fit-Within-Print-Area Preview & Quality Metrics -->
      <section class="stage-panel" aria-label="Automatic print preview and quality analysis">
        <div class="stage-toolbar">
          <div class="stage-file-info">
            <strong id="activeFileName">—</strong>
            <span id="activeFileMeta" class="dyp-muted hidden"></span>
          </div>
          <div class="stage-toolbar-right">
            <span id="photoShapeBadge" class="dyp-shape-pill">Photo Shape: <strong>Square</strong></span>
            <button id="btnToggleOrientation" class="dyp-btn dyp-btn-small dyp-btn-secondary" type="button" title="Switch print shape">
              Print Shape: <strong id="orientationLabel">Landscape</strong>
            </button>
            <button id="btnAdjustPrint" class="dyp-btn dyp-btn-small dyp-btn-secondary" type="button" title="Crop or adjust how your photo fits the print area">
              Crop / Adjust
            </button>
            <button id="btnRemoveActive" class="dyp-btn dyp-btn-small dyp-btn-danger-outline" type="button" title="Remove this photo">
              Remove Photo
            </button>
            <!-- Shown only when Canvas category is active -->
            <div id="stageViewTabs" class="stage-view-tabs hidden">
              <button id="tab2dPreview" class="tab-btn active" type="button">2D Fit Preview</button>
              <button id="tab3dCanvas" class="tab-btn" type="button">3D Canvas Preview (38 mm)</button>
            </div>
          </div>
        </div>

        <!-- Quality Status Banner (Always Visible) -->
        <div id="qualityBanner" class="quality-banner quality-green" role="status">
          <div class="quality-banner-main">
            <span id="qualityBadge" class="quality-pill pill-green">Excellent</span>
            <span id="qualityMessage">Excellent quality – Ideal for printing at this size.</span>
          </div>
          <div id="qualityActionRow" class="quality-action-row hidden">
            <span id="qualityRecText" class="quality-rec-text"></span>
            <button id="btnUseRecommendedSize" class="dyp-btn dyp-btn-small dyp-btn-warn hidden" type="button"></button>
          </div>
        </div>

        <!-- Aspect Ratio Margin Warning (Shown Only When Applicable) -->
        <div id="aspectBanner" class="aspect-banner aspect-mismatch hidden" role="status">
          <div class="aspect-banner-main">
            <span id="aspectBadge" class="aspect-pill">Margins Required</span>
            <span id="aspectMessage">Aspect ratio mismatch – unprinted margins will appear.</span>
          </div>
          <div id="bestAspectRecBox" class="best-aspect-rec-box hidden">
            <div id="bestAspectDetails" class="best-aspect-details"></div>
            <button id="btnUseBestAspectSize" class="dyp-btn dyp-btn-small dyp-btn-warn" type="button"></button>
          </div>
        </div>

        <!-- Automatic Fit-Within-Print-Area Viewport (Default Fit; Fill + Drag via Adjust Print) -->
        <div id="fitStageWrapper" class="crop-stage-wrapper">
          <div id="adjustPrintBar" class="adjust-print-bar hidden">
            <div class="adjust-mode-group" role="group" aria-label="Print fit mode">
              <button id="btnModeFit" class="adjust-mode-btn active" type="button">Fit Entire Photo</button>
              <button id="btnModeFill" class="adjust-mode-btn" type="button">Crop &amp; Fill Area</button>
            </div>
            <button id="btnCenterFill" class="adjust-reset-btn hidden" type="button">Center Photo</button>
            <label id="adjustZoomGroup" class="adjust-zoom-group hidden">
              <span>Crop Zoom</span>
              <input id="fillZoomRange" type="range" min="100" max="300" step="5" value="100" />
              <span id="fillZoomVal" class="mono">100%</span>
            </label>
            <button id="btnApplyCrop" class="adjust-apply-btn hidden" type="button">Apply Crop</button>
            <button id="btnResetCrop" class="adjust-reset-crop-btn hidden" type="button">Reset Crop</button>
            <span id="adjustDragHint" class="adjust-drag-hint hidden">Drag photo to position</span>
          </div>
          <div id="fitFrameLabel" class="fit-frame-top-label">Finished Print Area</div>
          <div class="fit-frame-outer" id="fitFrameOuter">
            <img id="fitCropGhostImg" class="fit-crop-ghost-img hidden" alt="" aria-hidden="true" draggable="false" />
            <div id="fitPrintableArea" class="fit-printable-area">
              <img id="fitPreviewImg" class="fit-preview-img" alt="Full original image fit preview" draggable="false" />
            </div>
          </div>
          <p class="stage-tip" id="fitStageTip">Print preview · Full image preserved without cropping or stretching.</p>
        </div>

        <!-- 3D Canvas Viewport (shown when Canvas category + 3D tab active) -->
        <div id="canvas3dWrapper" class="canvas3d-wrapper hidden">
          <div id="canvasEdgeGroup" class="dyp-canvas-edge-bar hidden">
            <div class="dyp-edge-bar-header">
              <span class="dyp-edge-bar-title">Canvas Edge / Border Style (38 mm sides):</span>
              <small id="canvasEdgeDesc" class="dyp-edge-bar-desc"></small>
            </div>
            <div id="canvasEdgeButtons" class="dyp-edge-btn-group" role="group" aria-label="Canvas edge style"></div>
            <select id="canvasEdgeSelect" class="hidden" aria-hidden="true"></select>
          </div>
          <div id="canvas3dScene" class="canvas3d-scene">
            <div id="canvas3dBox" class="canvas3d-box">
              <div class="c3d-face c3d-front"><img id="c3dFrontImg" alt="3D Canvas Front" draggable="false" /></div>
              <div class="c3d-face c3d-back"><canvas id="c3dBack"></canvas></div>
              <div class="c3d-face c3d-top"><canvas id="c3dTop"></canvas></div>
              <div class="c3d-face c3d-bottom"><canvas id="c3dBottom"></canvas></div>
              <div class="c3d-face c3d-left"><canvas id="c3dLeft"></canvas></div>
              <div class="c3d-face c3d-right"><canvas id="c3dRight"></canvas></div>
            </div>
          </div>
          <div class="canvas3d-controls">
            <button id="btn3dZoomOut" class="dyp-btn dyp-btn-small dyp-btn-secondary" type="button" title="Zoom out">− Zoom Out</button>
            <span id="c3dZoomLabel" class="mono">100%</span>
            <button id="btn3dZoomIn" class="dyp-btn dyp-btn-small dyp-btn-secondary" type="button" title="Zoom in">+ Zoom In</button>
            <button id="btnReset3d" class="dyp-btn dyp-btn-small dyp-btn-secondary" type="button">Reset View</button>
            <span class="stage-tip">Drag to rotate 360° • Scroll to zoom</span>
          </div>
        </div>

        <!-- Single Collapsed Section: Advanced Print Details (Optional) -->
        <details class="dyp-accordion">
          <summary class="dyp-accordion-summary">
            <span>Advanced Print Details</span>
            <small class="dyp-accordion-hint">Source dimensions · Effective PPI · Aspect ratio · Printable area · Margins · 300 PPI specs</small>
          </summary>
          <div class="dyp-accordion-body">
            <div id="fitDimensionsReadout" class="fit-dimensions-readout" style="margin-bottom: 10px;"></div>
            <div class="dyp-metrics-grid" aria-label="Print dimension calculations">
              <div class="metric-card">
                <span class="metric-label">Source Dimensions</span>
                <strong id="metricSourceDim" class="metric-value">—</strong>
              </div>
              <div class="metric-card">
                <span class="metric-label">Finished Print Size</span>
                <strong id="metricFinishedSize" class="metric-value">—</strong>
              </div>
              <div class="metric-card">
                <span class="metric-label">Printable Image Area</span>
                <strong id="metricPrintableArea" class="metric-value">—</strong>
              </div>
              <div class="metric-card">
                <span class="metric-label">Effective Resolution</span>
                <strong id="metricEffectivePpi" class="metric-value">—</strong>
              </div>
              <div class="metric-card">
                <span class="metric-label">Aspect Ratio Fit</span>
                <strong id="metricAspectRatio" class="metric-value">—</strong>
              </div>
              <div class="metric-card">
                <span class="metric-label">Required at 300 PPI</span>
                <strong id="metricRequiredPx" class="metric-value">—</strong>
              </div>
            </div>
            <div id="qualityPixelNote" class="quality-pixel-note" style="margin-top: 8px;"></div>
          </div>
        </details>
      </section>

      <!-- Right: Existing-style White Cart & PRODUCTS Panel (Sticky Header + Sticky Bottom Buttons) -->
      <aside class="options-panel options-panel-light" aria-label="Cart contents and products">
        <div class="dyp-sidebar-header">
          <div class="dyp-cart-head">
            <h3>Cart contents</h3>
            <a href="{{ route('cart') }}" class="dyp-btn dyp-btn-small dyp-btn-primary">VIEW CART</a>
          </div>
          <div class="dyp-cart-totals" style="margin-bottom: 0;">
            <span id="cartHeaderItems">0 items</span>
            <strong id="itemPriceLabel">$0.00</strong>
          </div>
        </div>

        <div class="dyp-sidebar-scroll">
          <div class="dyp-country-pill">
            <span class="dyp-country-icon" aria-hidden="true"><i class="fas fa-map-marker-alt"></i></span>
            <div>
              <small>Shopping Country</small>
              <strong id="shopping-country-name">{{ ($shippingCountry ?? 'AU') === 'NZ' ? 'New Zealand' : 'Australia' }}</strong>
            </div>
          </div>

          <h2 class="dyp-products-heading">PRODUCTS</h2>

          <div class="dyp-filter-row">
            <select id="shopShippingCountrySelect" aria-label="Shopping Country" style="flex: 0 0 42%;">
              @foreach(($shippingCountries ?? []) as $country)
              <option value="{{ $country->code }}" {{ ($shippingCountry ?? 'AU') === $country->code ? 'selected' : '' }}>
                {{ $country->name }}
              </option>
              @endforeach
            </select>
            <select id="categorySelect" aria-label="Product Category" style="flex: 1; min-width: 0;"></select>
          </div>

          <!-- Print Bundles for Every Occasion Dropdown (Hidden by default) -->
          <div id="wedding-package-dropdown" style="display: none; margin-bottom: 8px;">
            <select id="weddingPackageSelect" aria-label="Select Bundle Package" style="width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 5px; font-size: 13px; background: #fff; color: #1c2430;">
              <option value="">Select Bundle Package</option>
            </select>
          </div>

          <!-- Package Restrictions Info (Hidden by default) -->
          <div id="package-restrictions-info" style="display: none; border: 1px solid #e6e4df; border-radius: 4px; padding: 6px 10px; margin: 6px 0 8px; background: #f6f6f6; text-align: center;">
            <span style="color: #f12626; font-size: 11px; font-weight: 600;">
              <i class="fas fa-info-circle"></i>
              <span id="restrictions-content">Package Restrictions</span>
            </span>
          </div>

          <div class="dyp-products-box">
            <table class="dyp-products-table">
              <thead>
                <tr>
                  <th>QTY</th>
                  <th>DESCRIPTION</th>
                  <th>PRICE</th>
                  <th>TOTAL</th>
                </tr>
              </thead>
              <tbody id="productsTableBody"></tbody>
            </table>
          </div>
        </div>

        <div class="dyp-sidebar-footer">
          <div id="readyToCartPill" class="dyp-ready-pill hidden">&#10003; Ready to Add to Cart</div>
          <div class="form-group" style="margin-bottom: 8px;">
            <button id="btnPanelAddToCart" class="dyp-btn dyp-btn-primary dyp-btn-full" type="button">
              ADD TO CART
            </button>
          </div>
          <div class="form-group" style="margin-bottom: 0;">
            <a href="{{ route('cart') }}" class="dyp-btn dyp-btn-primary dyp-btn-full">
              VIEW CART / CHECKOUT
            </a>
          </div>
        </div>
      </aside>
    </section>
  </div>

  <!-- Order Summary JSON Modal -->
  <div id="jsonModal" class="dyp-modal hidden" role="dialog" aria-modal="true" aria-labelledby="jsonModalTitle">
    <div class="dyp-modal-backdrop" id="jsonModalBackdrop"></div>
    <div class="dyp-modal-card">
      <div class="dyp-modal-header">
        <h3 id="jsonModalTitle">Order Summary Data</h3>
        <button id="btnCloseModal" class="dyp-btn dyp-btn-small dyp-btn-ghost" type="button" aria-label="Close modal">✕</button>
      </div>
      <p class="dyp-muted">
        Each line preserves original filename, pixel dimensions, EXIF orientation, category, size, border, quantity, and quality metrics.
      </p>
      <pre id="jsonOutput" class="json-output"></pre>
      <div class="dyp-modal-footer">
        <button id="btnCopyJson" class="dyp-btn dyp-btn-secondary" type="button">Copy JSON</button>
        <button id="btnCloseModalFooter" class="dyp-btn dyp-btn-primary" type="button">Done</button>
      </div>
    </div>
  </div>
  <div id="countryConflictModal" role="dialog" aria-modal="true" aria-labelledby="countryConflictModalLabel"
    style="display: none; position: fixed; inset: 0; z-index: 100020; background: rgba(20, 26, 22, 0.58); backdrop-filter: blur(2px);">
    <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 92%; max-width: 520px; background: #FAF7F0; color: #303632; border: 1px solid #E4DEC9; border-radius: 16px; overflow: hidden; box-shadow: 0 24px 60px rgba(20, 26, 22, 0.32); font-family: 'Figtree', 'DM Sans', sans-serif;">
      <div style="display: flex; align-items: center; justify-content: space-between; padding: 14px 22px; background: #506B5B; border-bottom: 3px solid #E1B1BA;">
        <h5 id="countryConflictModalLabel" style="margin: 0; color: #FFFFFF; font-family: 'Marcellus', Georgia, serif; font-size: 20px; font-weight: 400; display: flex; align-items: center; gap: 10px;">
          <i class="fas fa-exclamation-triangle" style="color: #E1B1BA; font-size: 17px;" aria-hidden="true"></i>
          <span>Different Shipping Country</span>
        </h5>
        <button type="button" class="country-conflict-cancel" aria-label="Close"
          style="width: 32px; height: 32px; border: 0; border-radius: 50%; background: rgba(255, 255, 255, 0.16); color: #FFFFFF; font-size: 20px; line-height: 1; display: inline-flex; align-items: center; justify-content: center; cursor: pointer;">&times;</button>
      </div>
      <div style="padding: 22px 24px; background: #FAF7F0;">
        <div style="background: #FFFFFF; border: 1px solid #E4DEC9; border-left: 4px solid #E1B1BA; border-radius: 10px; padding: 14px 16px;">
          <p id="country-conflict-message" style="color: #303632; font-size: 14.5px; line-height: 1.6; margin: 0;"></p>
        </div>
      </div>
      <div style="display: flex; justify-content: flex-end; flex-wrap: wrap; gap: 10px; padding: 14px 22px; background: #FFFFFF; border-top: 1px solid #ECE7DC;">
        <button type="button" class="btn country-conflict-cancel" style="background: #FAF7F0; color: #303632; border: 1px solid #C8D2CB; border-radius: 8px; padding: 8px 18px; font-size: 14px; font-weight: 600;">Cancel</button>
        <button type="button" class="btn" id="clear-country-conflict-cart" style="background: #9B2C2C; color: #FFFFFF; border: 1px solid #9B2C2C; border-radius: 8px; padding: 8px 20px; font-size: 14px; font-weight: 600;">Replace Cart</button>
      </div>
    </div>
  </div>
  <div id="packageRestrictionModal" role="dialog" aria-modal="true"
    style="display: none; position: fixed; inset: 0; z-index: 100020; background: rgba(20, 26, 22, 0.58); backdrop-filter: blur(2px);">
    <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 92%; max-width: 680px; background: #FAF7F0; color: #303632; border: 1px solid #E4DEC9; border-radius: 16px; overflow: hidden; box-shadow: 0 24px 60px rgba(20, 26, 22, 0.32); font-family: 'Figtree', 'DM Sans', sans-serif;">
      <div style="display: flex; align-items: center; justify-content: space-between; padding: 14px 22px; background: #506B5B; border-bottom: 3px solid #E1B1BA;">
        <h5 style="margin: 0; color: #FFFFFF; font-family: 'Marcellus', Georgia, serif; font-size: 20px; font-weight: 400; display: flex; align-items: center; gap: 10px;">
          <i class="fas fa-exclamation-triangle" style="color: #E1B1BA; font-size: 17px;" aria-hidden="true"></i>
          <span>Package Restriction Violation</span>
        </h5>
        <button type="button" class="pkg-modal-close" aria-label="Close"
          style="width: 32px; height: 32px; border: 0; border-radius: 50%; background: rgba(255, 255, 255, 0.16); color: #FFFFFF; font-size: 20px; line-height: 1; display: inline-flex; align-items: center; justify-content: center; cursor: pointer;">&times;</button>
      </div>
      <div style="padding: 20px 24px; background: #FAF7F0;">
        <div style="background: #E3EAE4; color: #1F4A37; border: 1px solid rgba(80, 107, 91, 0.35); border-left: 4px solid #506B5B; border-radius: 8px; padding: 12px 14px; font-size: 14px; line-height: 1.5; display: flex; align-items: flex-start; gap: 10px; margin-bottom: 14px;">
          <i class="fas fa-info-circle" style="color: #506B5B; margin-top: 3px;" aria-hidden="true"></i>
          <span>You cannot add these items to your cart because they exceed the package restrictions.</span>
        </div>
        <div id="pkg-restriction-message" style="background: #FFFFFF; border: 1px solid #E4DEC9; border-radius: 10px; padding: 14px 16px; color: #303632; font-size: 14px; line-height: 1.55;"></div>
      </div>
      <div style="display: flex; justify-content: flex-end; padding: 14px 22px; background: #FFFFFF; border-top: 1px solid #ECE7DC;">
        <button type="button" class="btn pkg-modal-close" style="background: #506B5B; color: #FFFFFF; border: none; border-radius: 8px; padding: 9px 22px; font-size: 14px; font-weight: 600;">
          Close
        </button>
      </div>
    </div>
  </div>
  <div id="dypToast" class="dyp-toast hidden" role="status" aria-live="polite">
    <span id="dypToastMessage">Items added to cart successfully!</span>
    <button id="dypToastClose" type="button" class="dyp-toast-close" aria-label="Close">&times;</button>
  </div>
</div>
@endsection

@section('scripts')
<script>
  window.DYP_QUALITY_CONFIG = @json($qualityConfig ?? config('print_quality'));
  window.DYP_DB_CATALOG = @json($dbCatalog ?? null);
  window.DYP_SESSION_IMAGES = @json($sessionImages ?? []);
  window.DYP_CURRENT_CART_ITEMS = @json($currentCartItems ?? []);
  window.DYP_CSRF_TOKEN = @json(csrf_token());
</script>
<script type="module" src="{{ asset('assets/design-your-prints/js/app.js') }}?v={{ filemtime(public_path('assets/design-your-prints/js/app.js')) }}"></script>
<script>
  (function () {
    var initV3DypDropdowns = function () {
      var enhanceSelect = function (selectEl, extraClass) {
        if (!selectEl || selectEl.dataset.v3Enhanced === '1') return;
        selectEl.dataset.v3Enhanced = '1';

        var wrapper = document.createElement('div');
        wrapper.className = 'v3-custom-select' + (extraClass ? ' ' + extraClass : '');

        var trigger = document.createElement('button');
        trigger.type = 'button';
        trigger.className = 'v3-custom-select-trigger';

        var label = document.createElement('span');
        var icon = document.createElement('i');
        icon.className = 'fa-solid fa-chevron-down';
        trigger.appendChild(label);
        trigger.appendChild(icon);

        var menu = document.createElement('div');
        menu.className = 'v3-custom-select-menu';

        var rebuildOptions = function () {
          menu.innerHTML = '';
          var selectedOpt = selectEl.options[selectEl.selectedIndex];
          label.textContent = selectedOpt ? selectedOpt.textContent.trim() : '';

          Array.prototype.forEach.call(selectEl.options, function (opt) {
            var item = document.createElement('div');
            item.className = 'v3-custom-select-option' + (opt.value === selectEl.value ? ' is-selected' : '');
            item.textContent = opt.textContent.trim();
            item.addEventListener('click', function (e) {
              e.stopPropagation();
              wrapper.classList.remove('is-open');
              if (selectEl.value !== opt.value) {
                selectEl.value = opt.value;
                selectEl.dispatchEvent(new Event('change', { bubbles: true }));
              }
              rebuildOptions();
            });
            menu.appendChild(item);
          });
        };

        rebuildOptions();
        selectEl.classList.add('v3-native-select-hidden');
        selectEl.parentNode.insertBefore(wrapper, selectEl);
        wrapper.appendChild(trigger);
        wrapper.appendChild(menu);

        trigger.addEventListener('click', function (e) {
          e.stopPropagation();
          var wasOpen = wrapper.classList.contains('is-open');
          document.querySelectorAll('.v3-custom-select.is-open').forEach(function (el) {
            el.classList.remove('is-open');
          });
          if (!wasOpen) {
            rebuildOptions();
            wrapper.classList.add('is-open');
          }
        });

        selectEl.addEventListener('change', rebuildOptions);

        if (window.MutationObserver) {
          new MutationObserver(rebuildOptions).observe(selectEl, {
            childList: true,
            subtree: true,
            attributes: true
          });
        }
      };

      enhanceSelect(document.getElementById('shopShippingCountrySelect'), 'v3-custom-select--country');
      enhanceSelect(document.getElementById('categorySelect'), 'v3-custom-select--category');
      enhanceSelect(document.getElementById('weddingPackageSelect'), '');

      document.addEventListener('click', function () {
        document.querySelectorAll('.v3-custom-select.is-open').forEach(function (el) {
          el.classList.remove('is-open');
        });
      });
    };

    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', initV3DypDropdowns);
    } else {
      initV3DypDropdowns();
    }
  })();
</script>
@endsection
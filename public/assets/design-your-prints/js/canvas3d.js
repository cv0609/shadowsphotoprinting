/**
 * canvas3d.js
 * Lightweight interactive CSS 3D Canvas preview (zero external 3D libraries).
 * Supports full 360-degree horizontal rotation, realistic wooden stretcher
 * backside, and all four 38 mm edge styles:
 * - gallery_wrap: outer edge of the photo wraps onto the 38 mm sides
 * - mirror_edge:  edge pixels mirror outward onto the 38 mm sides
 * - white_edge:   solid white 38 mm sides
 * - black_edge:   solid black 38 mm sides
 */

export class Canvas3DPreview {
  constructor({ sceneEl, boxEl, faces, onZoomChange }) {
    this.sceneEl = sceneEl;
    this.boxEl = boxEl;
    this.faces = faces; // { front, back, top, bottom, left, right } (all <canvas> elements)
    this.onZoomChange = onZoomChange || null;

    this.rotX = -12;
    this.rotY = -24;
    this.zoom = 1.0;
    this.minZoom = 0.6;
    this.maxZoom = 2.2;
    this.dragging = false;
    this.lastX = 0;
    this.lastY = 0;

    this._bindEvents();
    this._applyTransform();
  }

  _bindEvents() {
    this.sceneEl.addEventListener('pointerdown', (e) => {
      this.dragging = true;
      this.lastX = e.clientX;
      this.lastY = e.clientY;
      this.sceneEl.setPointerCapture(e.pointerId);
    });

    this.sceneEl.addEventListener('pointermove', (e) => {
      if (!this.dragging) return;
      const dx = e.clientX - this.lastX;
      const dy = e.clientY - this.lastY;
      this.lastX = e.clientX;
      this.lastY = e.clientY;

      // Full 360-degree horizontal rotation (unclamped) + smooth vertical tilt
      this.rotY = this.rotY + dx * 0.55;
      this.rotX = Math.max(-85, Math.min(85, this.rotX - dy * 0.45));
      this._applyTransform();
    });

    const stop = (e) => {
      if (!this.dragging) return;
      this.dragging = false;
      if (e.pointerId !== undefined && this.sceneEl.hasPointerCapture(e.pointerId)) {
        this.sceneEl.releasePointerCapture(e.pointerId);
      }
    };

    this.sceneEl.addEventListener('pointerup', stop);
    this.sceneEl.addEventListener('pointercancel', stop);

    // Mouse wheel camera zoom (does not affect print dimensions or PPI)
    this.sceneEl.addEventListener('wheel', (e) => {
      e.preventDefault();
      const delta = e.deltaY < 0 ? 0.12 : -0.12;
      this.setZoom(this.zoom + delta);
    }, { passive: false });
  }

  setZoom(nextZoom) {
    this.zoom = Math.max(this.minZoom, Math.min(this.maxZoom, Math.round(nextZoom * 100) / 100));
    if (this.lastItem && this.lastPrintDims) {
      this._layoutAndPaint();
    } else {
      this._applyTransform();
    }
    this.onZoomChange?.(this.zoom);
  }

  zoomIn() {
    this.setZoom(this.zoom + 0.2);
  }

  zoomOut() {
    this.setZoom(this.zoom - 0.2);
  }

  resetAngle() {
    this.rotX = -12;
    this.rotY = -24;
    this.zoom = 1.0;
    if (this.lastItem && this.lastPrintDims) {
      this._layoutAndPaint();
    } else {
      this._applyTransform();
    }
    this.onZoomChange?.(this.zoom);
  }

  _applyTransform() {
    // Geometry size is already scaled by this.zoom, so no scale3d() compositor blur occurs
    this.boxEl.style.transform = `rotateX(${this.rotX}deg) rotateY(${this.rotY}deg)`;
  }

  /**
   * Render the active canvas item onto all 6 faces of the 3D box.
   *
   * @param {object} item
   * @param {{ widthIn: number, heightIn: number }} printDims
   * @param {{ showHangingHardware?: boolean }} [options]
   */
  render(item, printDims, options = {}) {
    if (!item || !item.imgElement) return;
    this.lastItem = item;
    this.lastPrintDims = printDims;
    this.lastOptions = options;
    this._layoutAndPaint();
  }

  _layoutAndPaint() {
    const item = this.lastItem;
    const printDims = this.lastPrintDims;
    const options = this.lastOptions || {};
    if (!item || !item.imgElement) return;

    const aspect = printDims.widthIn / printDims.heightIn;
    const availW = Math.max(220, (this.sceneEl.clientWidth || 520) - 100);
    const maxW = Math.min(400, availW);
    const maxH = window.innerWidth <= 600 ? 220 : 310;
    let baseW, baseH;
    if (maxW / maxH > aspect) {
      baseH = maxH;
      baseW = Math.round(maxH * aspect);
    } else {
      baseW = maxW;
      baseH = Math.round(maxW / aspect);
    }

    // Apply camera zoom directly to 3D geometry so the browser renders crisp native pixels (even integers prevent subpixel 3D seams)
    let w = Math.round(baseW * this.zoom);
    let h = Math.round(baseH * this.zoom);
    const baseDepth = Math.max(24, Math.min(44, Math.round((1.496 / printDims.widthIn) * baseW)));
    let depth = Math.round(baseDepth * this.zoom);
    if (w % 2 !== 0) w += 1;
    if (h % 2 !== 0) h += 1;
    if (depth % 2 !== 0) depth += 1;
    const halfD = depth / 2;

    this.boxEl.style.width = `${w}px`;
    this.boxEl.style.height = `${h}px`;
    this._applyTransform();

    const { front, back, top, bottom, left, right } = this.faces;
    front.parentElement.style.width = `${w}px`;
    front.parentElement.style.height = `${h}px`;
    front.parentElement.style.transform = `translateZ(${halfD}px)`;

    back.parentElement.style.width = `${w}px`;
    back.parentElement.style.height = `${h}px`;
    back.parentElement.style.transform = `rotateY(180deg) translateZ(${halfD}px)`;

    top.parentElement.style.width = `${w}px`;
    top.parentElement.style.height = `${depth}px`;
    top.parentElement.style.top = `${(h - depth) / 2}px`;
    top.parentElement.style.transform = `rotateX(90deg) translateZ(${h / 2}px)`;

    bottom.parentElement.style.width = `${w}px`;
    bottom.parentElement.style.height = `${depth}px`;
    bottom.parentElement.style.top = `${(h - depth) / 2}px`;
    bottom.parentElement.style.transform = `rotateX(-90deg) translateZ(${h / 2}px)`;

    left.parentElement.style.width = `${depth}px`;
    left.parentElement.style.height = `${h}px`;
    left.parentElement.style.left = `${(w - depth) / 2}px`;
    left.parentElement.style.transform = `rotateY(-90deg) translateZ(${w / 2}px)`;

    right.parentElement.style.width = `${depth}px`;
    right.parentElement.style.height = `${h}px`;
    right.parentElement.style.left = `${(w - depth) / 2}px`;
    right.parentElement.style.transform = `rotateY(90deg) translateZ(${w / 2}px)`;

    // Front face uses the actual original uploaded image directly via <img> (no canvas downscaling)
    const directSrc = item.hiResObjectUrl || item.objectUrl;
    if (front.tagName === 'IMG') {
      if (front.src !== directSrc) {
        front.src = directSrc;
      }
    }

    // High-DPI texture for the 4 side edges & backside fold rim
    const texScale = 2;
    const texW = w * texScale;
    const texH = h * texScale;
    const texDepth = depth * texScale;
    const sourceImg = item.hiResImgElement || item.imgElement;

    const off = document.createElement('canvas');
    off.width = texW;
    off.height = texH;
    const octx = off.getContext('2d');
    octx.imageSmoothingEnabled = true;
    octx.imageSmoothingQuality = 'high';
    octx.fillStyle = '#ffffff';
    octx.fillRect(0, 0, texW, texH);

    const imgW = sourceImg.naturalWidth || sourceImg.width || texW;
    const imgH = sourceImg.naturalHeight || sourceImg.height || texH;
    const imgRatio = imgW / imgH;
    const boxRatio = texW / texH;

    let drawW = texW;
    let drawH = texH;
    let drawX = 0;
    let drawY = 0;

    if (Math.abs(imgRatio - boxRatio) / boxRatio > 0.01) {
      if (imgRatio > boxRatio) {
        drawW = texW;
        drawH = texW / imgRatio;
        drawY = (texH - drawH) / 2;
      } else {
        drawH = texH;
        drawW = texH * imgRatio;
        drawX = (texW - drawW) / 2;
      }
    }

    octx.drawImage(sourceImg, 0, 0, imgW, imgH, drawX, drawY, drawW, drawH);

    // Four 38 mm sides
    const style = item.canvasEdge || 'gallery_wrap';
    this._paintEdge(top, texW, texDepth, off, 'top', style, texDepth);
    this._paintEdge(bottom, texW, texDepth, off, 'bottom', style, texDepth);
    this._paintEdge(left, texDepth, texH, off, 'left', style, texDepth);
    this._paintEdge(right, texDepth, texH, off, 'right', style, texDepth);

    // Realistic stretched canvas backside
    this._paintBack(back, texW, texH, off, style, options.showHangingHardware !== false);
  }

  _paintEdge(canvas, cw, ch, frontCanvas, side, style, depth) {
    canvas.width = cw;
    canvas.height = ch;
    const ctx = canvas.getContext('2d');
    ctx.imageSmoothingEnabled = true;
    ctx.imageSmoothingQuality = 'high';

    if (style === 'white_edge') {
      ctx.fillStyle = '#ffffff';
      ctx.fillRect(0, 0, cw, ch);
      return;
    }

    if (style === 'black_edge') {
      ctx.fillStyle = '#18181b';
      ctx.fillRect(0, 0, cw, ch);
      return;
    }

    const fw = frontCanvas.width;
    const fh = frontCanvas.height;
    const strip = Math.min(Math.max(16, Math.round(depth)), Math.floor(Math.min(fw, fh) / 2));

    ctx.save();
    if (style === 'mirror_edge') {
      if (side === 'top') {
        ctx.translate(0, ch);
        ctx.scale(1, -1);
        ctx.drawImage(frontCanvas, 0, 0, fw, strip, 0, 0, cw, ch);
      } else if (side === 'bottom') {
        ctx.translate(0, ch);
        ctx.scale(1, -1);
        ctx.drawImage(frontCanvas, 0, fh - strip, fw, strip, 0, 0, cw, ch);
      } else if (side === 'left') {
        ctx.translate(cw, 0);
        ctx.scale(-1, 1);
        ctx.drawImage(frontCanvas, 0, 0, strip, fh, 0, 0, cw, ch);
      } else if (side === 'right') {
        ctx.translate(cw, 0);
        ctx.scale(-1, 1);
        ctx.drawImage(frontCanvas, fw - strip, 0, strip, fh, 0, 0, cw, ch);
      }
    } else {
      // gallery_wrap: wrap outer edge seamlessly onto 38 mm sides
      if (side === 'top') {
        ctx.drawImage(frontCanvas, 0, 0, fw, strip, 0, 0, cw, ch);
      } else if (side === 'bottom') {
        ctx.drawImage(frontCanvas, 0, fh - strip, fw, strip, 0, 0, cw, ch);
      } else if (side === 'left') {
        ctx.drawImage(frontCanvas, 0, 0, strip, fh, 0, 0, cw, ch);
      } else if (side === 'right') {
        ctx.drawImage(frontCanvas, fw - strip, 0, strip, fh, 0, 0, cw, ch);
      }
    }
    ctx.restore();
  }

  _paintBack(canvas, w, h, frontCanvas, style, showHangingHardware) {
    canvas.width = w;
    canvas.height = h;
    const ctx = canvas.getContext('2d');

    const barThick = Math.max(18, Math.round(Math.min(w, h) * 0.12));
    const foldMargin = Math.max(9, Math.round(barThick * 0.55));

    // 1. Recessed raw woven canvas backing inside the stretcher frame
    ctx.fillStyle = '#e7dfd0';
    ctx.fillRect(0, 0, w, h);

    // Subtle linen/canvas weave texture across the backing
    ctx.strokeStyle = 'rgba(130, 118, 96, 0.08)';
    ctx.lineWidth = 1;
    for (let x = 0; x < w; x += 4) {
      ctx.beginPath();
      ctx.moveTo(x, 0);
      ctx.lineTo(x, h);
      ctx.stroke();
    }
    for (let y = 0; y < h; y += 4) {
      ctx.beginPath();
      ctx.moveTo(0, y);
      ctx.lineTo(w, y);
      ctx.stroke();
    }

    // Inner depth shadow cast by the wooden stretcher bars onto the recessed canvas
    const innerLeft = barThick;
    const innerTop = barThick;
    const innerW = w - barThick * 2;
    const innerH = h - barThick * 2;
    const shadowGrad = ctx.createLinearGradient(innerLeft, innerTop, innerLeft, innerTop + 10);
    shadowGrad.addColorStop(0, 'rgba(0, 0, 0, 0.22)');
    shadowGrad.addColorStop(1, 'rgba(0, 0, 0, 0)');
    ctx.fillStyle = shadowGrad;
    ctx.fillRect(innerLeft, innerTop, innerW, 10);

    // 2. Pine wood stretcher frame bars (4 mitered bars around perimeter)
    const woodGrad = ctx.createLinearGradient(0, 0, w, h);
    woodGrad.addColorStop(0, '#dfc090');
    woodGrad.addColorStop(0.5, '#cfa972');
    woodGrad.addColorStop(1, '#c39a62');
    ctx.fillStyle = woodGrad;

    // Top, Bottom, Left, Right wooden bars
    ctx.fillRect(0, 0, w, barThick);
    ctx.fillRect(0, h - barThick, w, barThick);
    ctx.fillRect(0, 0, barThick, h);
    ctx.fillRect(w - barThick, 0, barThick, h);

    // Subtle wood grain lines on stretcher bars
    ctx.strokeStyle = 'rgba(120, 78, 30, 0.14)';
    ctx.lineWidth = 1;
    for (let i = 4; i < barThick - 2; i += 4) {
      ctx.beginPath();
      ctx.moveTo(i, i);
      ctx.lineTo(w - i, i);
      ctx.moveTo(i, h - i);
      ctx.lineTo(w - i, h - i);
      ctx.moveTo(i, i);
      ctx.lineTo(i, h - i);
      ctx.moveTo(w - i, i);
      ctx.lineTo(w - i, h - i);
      ctx.stroke();
    }

    // 45-degree mitered corner joints & inner frame shadow edge
    ctx.strokeStyle = 'rgba(92, 58, 22, 0.45)';
    ctx.lineWidth = 1.2;
    ctx.strokeRect(barThick, barThick, innerW, innerH);
    const corners = [
      [0, 0, barThick, barThick],
      [w, 0, w - barThick, barThick],
      [0, h, barThick, h - barThick],
      [w, h, w - barThick, h - barThick]
    ];
    for (const [x1, y1, x2, y2] of corners) {
      ctx.beginPath();
      ctx.moveTo(x1, y1);
      ctx.lineTo(x2, y2);
      ctx.stroke();
    }

    // 3. Stretched canvas fabric folded onto the outer rim of the wood frame
    if (style === 'white_edge') {
      ctx.fillStyle = '#f8fafc';
      ctx.fillRect(0, 0, w, foldMargin);
      ctx.fillRect(0, h - foldMargin, w, foldMargin);
      ctx.fillRect(0, 0, foldMargin, h);
      ctx.fillRect(w - foldMargin, 0, foldMargin, h);
    } else if (style === 'black_edge') {
      ctx.fillStyle = '#18181b';
      ctx.fillRect(0, 0, w, foldMargin);
      ctx.fillRect(0, h - foldMargin, w, foldMargin);
      ctx.fillRect(0, 0, foldMargin, h);
      ctx.fillRect(w - foldMargin, 0, foldMargin, h);
    } else {
      // gallery_wrap / mirror_edge: real outer edge pixels folded onto the back rim
      const fw = frontCanvas.width;
      const fh = frontCanvas.height;
      const strip = Math.min(14, Math.floor(Math.min(fw, fh) / 4));
      ctx.drawImage(frontCanvas, 0, 0, fw, strip, 0, 0, w, foldMargin);
      ctx.drawImage(frontCanvas, 0, fh - strip, fw, strip, 0, h - foldMargin, w, foldMargin);
      ctx.drawImage(frontCanvas, 0, 0, strip, fh, 0, 0, foldMargin, h);
      ctx.drawImage(frontCanvas, fw - strip, 0, strip, fh, w - foldMargin, 0, foldMargin, h);
    }

    // Folded fabric edge seam & hospital-corner diagonal folds
    ctx.strokeStyle = 'rgba(0, 0, 0, 0.25)';
    ctx.lineWidth = 1;
    ctx.strokeRect(foldMargin, foldMargin, w - foldMargin * 2, h - foldMargin * 2);

    // 4. Metallic staples securing canvas fabric onto the wooden stretcher bars
    const stapleYTop = Math.round(foldMargin + Math.max(4, barThick * 0.14));
    const stapleYBot = Math.round(h - foldMargin - Math.max(4, barThick * 0.14));
    const stapleXLeft = Math.round(foldMargin + Math.max(4, barThick * 0.14));
    const stapleXRight = Math.round(w - foldMargin - Math.max(4, barThick * 0.14));
    const step = Math.max(24, Math.round(Math.min(w, h) * 0.09));
    const stapleScale = Math.max(1, Math.round(w / 240));

    ctx.fillStyle = '#94a3b8';
    ctx.strokeStyle = '#334155';
    ctx.lineWidth = 0.7;

    for (let x = barThick + 12; x <= w - barThick - 12; x += step) {
      this._drawStaple(ctx, x, stapleYTop, true, stapleScale);
      this._drawStaple(ctx, x, stapleYBot, true, stapleScale);
    }
    for (let y = barThick + 12; y <= h - barThick - 12; y += step) {
      this._drawStaple(ctx, stapleXLeft, y, false, stapleScale);
      this._drawStaple(ctx, stapleXRight, y, false, stapleScale);
    }

    // 5. Realistic hanging hardware (D-rings + braided wire)
    if (showHangingHardware) {
      const hangerY = Math.round(h * 0.34);
      const leftRingX = barThick - Math.round(barThick * 0.28);
      const rightRingX = w - barThick + Math.round(barThick * 0.28);

      // Hanging wire sagging slightly in the middle
      ctx.strokeStyle = '#64748b';
      ctx.lineWidth = Math.max(1.5, stapleScale * 1.2);
      ctx.beginPath();
      ctx.moveTo(leftRingX, hangerY);
      ctx.quadraticCurveTo(w / 2, hangerY + Math.round(h * 0.08), rightRingX, hangerY);
      ctx.stroke();

      // Left & right metal D-ring brackets screwed into stretcher bars
      this._drawDRing(ctx, leftRingX, hangerY, stapleScale);
      this._drawDRing(ctx, rightRingX, hangerY, stapleScale);
    }
  }

  _drawStaple(ctx, x, y, horizontal, scale = 1) {
    ctx.beginPath();
    if (horizontal) {
      ctx.rect(x - 3 * scale, y - 1 * scale, 6 * scale, 2 * scale);
    } else {
      ctx.rect(x - 1 * scale, y - 3 * scale, 2 * scale, 6 * scale);
    }
    ctx.fill();
    ctx.stroke();
  }

  _drawDRing(ctx, x, y, scale = 1) {
    ctx.fillStyle = '#cbd5e1';
    ctx.strokeStyle = '#334155';
    ctx.lineWidth = Math.max(1, scale * 0.8);
    ctx.beginPath();
    ctx.roundRect
      ? ctx.roundRect(x - 4 * scale, y - 5 * scale, 8 * scale, 10 * scale, 2 * scale)
      : ctx.rect(x - 4 * scale, y - 5 * scale, 8 * scale, 10 * scale);
    ctx.fill();
    ctx.stroke();

    // Screw head
    ctx.fillStyle = '#475569';
    ctx.beginPath();
    ctx.arc(x, y, 1.5 * scale, 0, Math.PI * 2);
    ctx.fill();
  }
}

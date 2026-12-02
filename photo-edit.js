/* Picture editor: all editing happens in the browser; "Save" sends the finished picture to photo_save.php */
(function () {
  const $ = s => document.querySelector(s), root = $('#pe'); if (!root) return;
  const BASE = ($('meta[name=base]') || {}).content || '', CSRF = ($('meta[name=csrf]') || {}).content || '';
  const view = $('#view'), vctx = view.getContext('2d'), out = $('#out'), octx = out.getContext('2d'), crop = $('#crop'), stage = $('#stage'), msg = $('#msg');
  const st = { rot: 0, flip: false, b: 0, c: 0, s: 0, bw: false, ratio: 'free', zoom: 100, cx: .5, cy: .5 };
  let img = new Image(), base = null, W = 0, H = 0, rect = { x: 0, y: 0, w: 1, h: 1 };
  const ext = root.dataset.ext, mime = ext === 'png' ? 'image/png' : ext === 'webp' ? 'image/webp' : 'image/jpeg';
  const say = (t, bad) => { msg.textContent = t; msg.style.color = bad ? '#b00020' : ''; };

  // Draw the source rotated/flipped onto a canvas (max 2000px)
  function oriented() {
    const sw = img.naturalWidth, sh = img.naturalHeight, k = Math.min(1, 2000 / Math.max(sw, sh)), r = st.rot % 180 !== 0;
    const c = document.createElement('canvas'); c.width = Math.round((r ? sh : sw) * k); c.height = Math.round((r ? sw : sh) * k);
    const x = c.getContext('2d'); x.translate(c.width / 2, c.height / 2); x.rotate(st.rot * Math.PI / 180); if (st.flip) x.scale(-1, 1);
    x.drawImage(img, -sw * k / 2, -sh * k / 2, sw * k, sh * k); return c;
  }
  function filters(ctx) { // brightness / contrast / saturation / b&w through the canvas filter
    const b = 100 + st.b * 1.2, c = 100 + st.c * 1.2, s = st.bw ? 0 : 100 + st.s;
    return `brightness(${b}%) contrast(${c}%) saturate(${s}%)`;
  }
  const hasF = 'filter' in CanvasRenderingContext2D.prototype;
  // draw with adjustments; older browsers (e.g. Safari) without canvas filters get the same result via pixel maths
  function paint(ctx, ...a) {
    const w = ctx.canvas.width, h = ctx.canvas.height;
    if (hasF) { ctx.filter = filters(); ctx.drawImage(...a); ctx.filter = 'none'; return; }
    ctx.drawImage(...a); const im = ctx.getImageData(0, 0, w, h), d = im.data, b = (100 + st.b * 1.2) / 100, c = (100 + st.c * 1.2) / 100, s = st.bw ? 0 : (100 + st.s) / 100;
    for (let i = 0; i < d.length; i += 4) { let r = d[i] * b, g = d[i + 1] * b, bl = d[i + 2] * b; r = (r - 128) * c + 128; g = (g - 128) * c + 128; bl = (bl - 128) * c + 128;
      const l = .2126 * r + .7152 * g + .0722 * bl; d[i] = l + (r - l) * s; d[i + 1] = l + (g - l) * s; d[i + 2] = l + (bl - l) * s; }
    ctx.putImageData(im, 0, 0);
  }
  function layout() {
    base = oriented(); W = base.width; H = base.height;
    const maxw = Math.min(stage.parentElement.clientWidth - 4, 760), k = Math.min(1, maxw / W);
    view.width = Math.round(W * k); view.height = Math.round(H * k); drawView(); setRect(); 
  }
  function drawView() { paint(vctx, base, 0, 0, view.width, view.height); }
  function setRect() {
    const vw = view.width, vh = view.height; let ar = st.ratio === 'free' ? vw / vh : parseFloat(st.ratio);
    let w = vw, h = w / ar; if (h > vh) { h = vh; w = h * ar; }
    w /= st.zoom / 100; h /= st.zoom / 100;
    let x = st.cx * vw - w / 2, y = st.cy * vh - h / 2; x = Math.max(0, Math.min(vw - w, x)); y = Math.max(0, Math.min(vh - h, y));
    st.cx = (x + w / 2) / vw; st.cy = (y + h / 2) / vh; rect = { x, y, w, h };
    Object.assign(crop.style, { left: x + 'px', top: y + 'px', width: w + 'px', height: h + 'px' }); result();
  }
  function result() {
    const k = W / view.width, sx = rect.x * k, sy = rect.y * k, sw = rect.w * k, sh = rect.h * k, f = Math.min(1, 900 / sw);
    out.width = Math.max(1, Math.round(sw * f)); out.height = Math.max(1, Math.round(sh * f));
    paint(octx, base, sx, sy, sw, sh, 0, 0, out.width, out.height);
    $('#size').textContent = 'Final size: ' + Math.round(sw) + ' × ' + Math.round(sh) + ' pixels';
  }
  // Dragging the crop frame (mouse, finger, pen)
  let drag = null;
  crop.addEventListener('pointerdown', e => { drag = { x: e.clientX, y: e.clientY, l: rect.x, t: rect.y }; crop.setPointerCapture(e.pointerId); e.preventDefault(); });
  crop.addEventListener('pointermove', e => { if (!drag) return; const sc = view.width / view.getBoundingClientRect().width;
    st.cx = (drag.l + (e.clientX - drag.x) * sc + rect.w / 2) / view.width; st.cy = (drag.t + (e.clientY - drag.y) * sc + rect.h / 2) / view.height; setRect(); });
  ['pointerup', 'pointercancel'].forEach(t => crop.addEventListener(t, () => drag = null));
  crop.addEventListener('keydown', e => { const d = { ArrowLeft: [-.02, 0], ArrowRight: [.02, 0], ArrowUp: [0, -.02], ArrowDown: [0, .02] }[e.key]; if (d) { st.cx += d[0]; st.cy += d[1]; setRect(); e.preventDefault(); } });

  const bind = (id, key, lab, redraw) => { const el = $('#' + id); el.addEventListener('input', () => { st[key] = key === 'bw' ? el.checked : +el.value; if (lab) $('#' + lab).textContent = el.value; drawView(); result(); }); };
  bind('b', 'b', 'bv'); bind('c', 'c', 'cv'); bind('s', 's', 'sv'); $('#bw').addEventListener('change', e => { st.bw = e.target.checked; drawView(); result(); });
  $('#z').addEventListener('input', e => { st.zoom = +e.target.value; $('#zv').textContent = e.target.value; setRect(); });
  $('#ratio').addEventListener('change', e => { st.ratio = e.target.value; setRect(); });
  const turn = f => { f(); st.cx = st.cy = .5; layout(); };
  $('#rl').onclick = () => turn(() => st.rot = (st.rot + 270) % 360); $('#rr').onclick = () => turn(() => st.rot = (st.rot + 90) % 360); $('#fl').onclick = () => turn(() => st.flip = !st.flip);
  function sync() { [['b', 'bv'], ['c', 'cv'], ['s', 'sv']].forEach(([i, l]) => { $('#' + i).value = st[i]; $('#' + l).textContent = st[i]; }); $('#bw').checked = st.bw; $('#z').value = st.zoom; $('#zv').textContent = st.zoom; $('#ratio').value = st.ratio; }
  $('#reset').onclick = () => { Object.assign(st, { rot: 0, flip: false, b: 0, c: 0, s: 0, bw: false, ratio: 'free', zoom: 100, cx: .5, cy: .5 }); sync(); layout(); say(''); };
  // Auto-improve: measure the average brightness and lift dark pictures
  $('#auto').onclick = () => {
    const t = document.createElement('canvas'); t.width = 64; t.height = Math.max(1, Math.round(64 * H / W)); const x = t.getContext('2d'); x.drawImage(base, 0, 0, t.width, t.height);
    const d = x.getImageData(0, 0, t.width, t.height).data; let sum = 0; for (let i = 0; i < d.length; i += 4) sum += .2126 * d[i] + .7152 * d[i + 1] + .0722 * d[i + 2];
    const avg = sum / (d.length / 4), target = 125; st.b = Math.max(-12, Math.min(50, Math.round((target - avg) / 2.2))); st.c = 8; st.s = 12; st.bw = false; sync(); drawView(); result();
    say('Average brightness was ' + Math.round(avg / 2.55) + '%. Brightness set to ' + st.b + '. Adjust it if you like, then press Save.');
  };
  function post(fd) {
    fd.append('id', root.dataset.id); $('#save').disabled = true;
    return fetch(BASE + '/admin/photo_save.php', { method: 'POST', body: fd, headers: { 'X-CSRF': CSRF }, credentials: 'same-origin' })
      .then(r => r.json().catch(() => ({ ok: false, error: 'The server sent an unexpected answer.' })))
      .then(j => { if (j.ok) location.href = j.redirect || root.dataset.gallery; else { say(j.error || 'Could not save.', true); $('#save').disabled = false; } })
      .catch(() => { say('Could not reach the server. Check your connection and try again.', true); $('#save').disabled = false; });
  }
  $('#save').onclick = () => {
    say('Saving…'); const k = W / view.width, sw = rect.w * k, f = Math.min(1, 2000 / sw), c = document.createElement('canvas');
    c.width = Math.max(1, Math.round(sw * f)); c.height = Math.max(1, Math.round(rect.h * k * f));
    const x = c.getContext('2d'); paint(x, base, rect.x * k, rect.y * k, sw, rect.h * k, 0, 0, c.width, c.height);
    c.toBlob(b => { if (!b) return say('Your browser could not make the picture.', true); const fd = new FormData(); fd.append('file', b, 'edit.' + ext); post(fd); }, mime, .93);
  };
  const rb = $('#restore'); if (rb) rb.onclick = () => { if (confirm('Bring back the original picture everywhere it is used?')) { const fd = new FormData(); fd.append('do', 'restore'); post(fd); } };
  img.onload = layout; img.onerror = () => say('The picture could not be loaded.', true); img.src = root.dataset.src;
  window.addEventListener('resize', () => { if (base) layout(); });
})();

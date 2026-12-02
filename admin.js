// YMEP admin: picture picker, rich-text editor, small helpers (no libraries)
(function () {
  const $ = (s, r = document) => r.querySelector(s), $$ = (s, r = document) => [...r.querySelectorAll(s)];
  const BASE = ($('meta[name=base]') || {}).content || '', CSRF = ($('meta[name=csrf]') || {}).content || '';
  const esc = s => String(s).replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

  /* ---------- mobile menu, confirm, live filter, flash ---------- */
  const burger = $('.burger'); if (burger) burger.addEventListener('click', () => $('.side').classList.toggle('open'));
  $$('form[data-confirm]').forEach(f => f.addEventListener('submit', e => { if (!confirm(f.dataset.confirm)) e.preventDefault(); }));
  const live = $('#live'); if (live) live.addEventListener('input', () => $$('#tbl tbody tr').forEach(r => r.style.display = r.textContent.toLowerCase().includes(live.value.toLowerCase()) ? '' : 'none'));
  $$('.flash.ok').forEach(f => setTimeout(() => { f.style.transition = 'opacity .6s'; f.style.opacity = 0; setTimeout(() => f.remove(), 700); }, 7000));

  /* ---------- warn before leaving an edited form ---------- */
  $$('form[data-dirty]').forEach(f => {
    let dirty = false; f.addEventListener('input', () => dirty = true); f.addEventListener('change', () => dirty = true); f.addEventListener('submit', () => dirty = false);
    window.addEventListener('beforeunload', e => { if (dirty) { e.preventDefault(); e.returnValue = ''; } });
    f._setDirty = () => dirty = true;
  });

  /* ---------- shrink big phone photos in the browser before uploading (faster, saves data) ---------- */
  async function shrink(file) {
    try {
      if (!/^image\/(jpeg|png)$/.test(file.type) || file.size < 900 * 1024) return file;
      const bmp = await createImageBitmap(file, { imageOrientation: 'from-image' });
      const sc = Math.min(1, 2000 / bmp.width), w = Math.round(bmp.width * sc), h = Math.round(bmp.height * sc);
      const cv = document.createElement('canvas'); cv.width = w; cv.height = h; cv.getContext('2d').drawImage(bmp, 0, 0, w, h); if (bmp.close) bmp.close();
      const type = file.type === 'image/png' ? 'image/png' : 'image/jpeg';
      const blob = await new Promise(r => cv.toBlob(r, type, 0.92));
      if (!blob || blob.size >= file.size) return file;
      return new File([blob], file.name.replace(/\.\w+$/, type === 'image/png' ? '.png' : '.jpg'), { type });
    } catch (e) { return file; }
  }
  $$('input[data-shrink]').forEach(inp => {
    const form = inp.closest('form'); if (!form) return; let done = false;
    form.addEventListener('submit', async ev => {
      if (done) return; ev.preventDefault();
      const btn = $('button[type=submit]', form); if (btn) { btn.disabled = true; btn.textContent = 'Preparing pictures…'; }
      try { const dt = new DataTransfer(); for (const f of [...inp.files]) dt.items.add(await shrink(f)); inp.files = dt.files; } catch (e) {}
      done = true; form.submit();
    });
  });

  /* ---------- picture picker (modal) ---------- */
  let modal, onPick, busy = false;
  function build() {
    modal = document.createElement('div'); modal.className = 'modal';
    modal.innerHTML = '<div class="mbox" role="dialog" aria-label="Choose a picture"><div class="mhead"><b>Choose a picture</b><button type="button" class="abtn sm" data-x>Close</button></div><div class="mbody">' +
      '<label class="drop">&#128247; Click here to upload a new picture from your computer or phone<input type="file" accept="image/*"></label><div class="pmsg" aria-live="polite"></div>' +
      '<h3 style="margin:18px 0 0">Or pick one you already uploaded</h3><div class="pgrid"></div></div></div>';
    document.body.appendChild(modal);
    modal.addEventListener('click', e => { if (e.target === modal || e.target.hasAttribute('data-x')) close(); });
    document.addEventListener('keydown', e => { if (e.key === 'Escape') close(); });
    $('input[type=file]', modal).addEventListener('change', e => upload([...e.target.files]).then(() => e.target.value = ''));
  }
  function close() { if (modal) modal.classList.remove('open'); }
  function msg(t, err) { const m = $('.pmsg', modal); m.textContent = t || ''; m.className = 'pmsg' + (err ? ' err' : ''); }
  async function loadList() {
    const g = $('.pgrid', modal); g.innerHTML = '';
    try {
      const r = await fetch(BASE + '/admin/upload.php?list=1', { credentials: 'same-origin' }); const j = await r.json();
      if (!j.files.length) { g.innerHTML = '<p class="meta">No pictures yet. Upload your first one above.</p>'; return; }
      j.files.forEach(f => { const b = document.createElement('button'); b.type = 'button'; b.title = f.name; b.innerHTML = '<img loading="lazy" alt="' + esc(f.name) + '" src="' + BASE + '/' + esc(f.thumb) + '">'; b.addEventListener('click', () => pick(f)); g.appendChild(b); });
    } catch (e) { g.innerHTML = '<p class="pmsg err">Could not load your pictures.</p>'; }
  }
  function pick(f) { close(); if (onPick) onPick(f); }
  async function upload(files) {
    if (!files.length || busy) return; busy = true; msg('Uploading… please wait');
    files = await Promise.all(files.map(shrink));
    const fd = new FormData(); files.forEach(f => fd.append('file[]', f));
    try {
      const r = await fetch(BASE + '/admin/upload.php', { method: 'POST', body: fd, headers: { 'X-CSRF': CSRF }, credentials: 'same-origin' });
      const j = await r.json(); busy = false;
      const ok = (j.files || []).filter(x => x.ok), bad = (j.files || []).filter(x => !x.ok);
      if (j.error) { msg(j.error, true); return; }
      if (bad.length) msg(bad[0].error, true); else msg('Uploaded ✔');
      if (ok.length) { if (ok.length === 1 && bad.length === 0) pick(ok[0]); else loadList(); }
    } catch (e) { busy = false; msg('Upload failed. Check your internet and try again.', true); }
  }
  window.openPicker = function (cb) { if (!modal) build(); onPick = cb; msg(''); modal.classList.add('open'); loadList(); };

  /* ---------- picture fields ---------- */
  $$('.imgfield').forEach(box => {
    const input = $('input[type=hidden]', box), prev = $('.imgfield-preview', box), rm = $('[data-clear]', box);
    const show = (thumb) => { prev.innerHTML = thumb ? '<img alt="" src="' + BASE + '/' + esc(thumb) + '">' : 'No picture'; rm.style.display = thumb ? '' : 'none'; };
    $('[data-pick]', box).addEventListener('click', () => openPicker(f => { input.value = f.file; show(f.thumb); input.dispatchEvent(new Event('change', { bubbles: true })); }));
    rm.addEventListener('click', () => { input.value = ''; show(''); input.dispatchEvent(new Event('change', { bubbles: true })); });
  });

  /* ---------- rich text editor ---------- */
  $$('.rte').forEach(box => {
    const area = $('.rte-area', box), ta = $('textarea', box), form = box.closest('form'); let saved = null;
    try { document.execCommand('defaultParagraphSeparator', false, 'p'); } catch (e) {}
    const ex = (c, v) => { area.focus(); document.execCommand(c, false, v || null); if (form && form._setDirty) form._setDirty(); };
    const keep = () => { const s = getSelection(); if (s.rangeCount && area.contains(s.anchorNode)) saved = s.getRangeAt(0).cloneRange(); };
    area.addEventListener('keyup', keep); area.addEventListener('mouseup', keep); area.addEventListener('blur', keep);
    const act = {
      bold: () => ex('bold'), italic: () => ex('italic'), h2: () => ex('formatBlock', 'h2'), h3: () => ex('formatBlock', 'h3'), p: () => ex('formatBlock', 'p'),
      ul: () => ex('insertUnorderedList'), ol: () => ex('insertOrderedList'), quote: () => ex('formatBlock', 'blockquote'),
      link: () => { keep(); const u = prompt('Type or paste the web address, for example https://www.example.com'); if (u) { restore(); ex('createLink', /^(https?:|mailto:|tel:|\/)/i.test(u) ? u : 'https://' + u); } },
      unlink: () => ex('unlink'), clear: () => { ex('removeFormat'); ex('formatBlock', 'p'); }, undo: () => ex('undo'), redo: () => ex('redo'),
      image: () => { keep(); openPicker(f => { restore(); ex('insertImage', BASE + '/uploads/' + f.file); const im = $$('img', area).find(i => i.src.endsWith(f.file)); if (im) im.alt = f.name || ''; }); }
    };
    function restore() { area.focus(); if (saved) { const s = getSelection(); s.removeAllRanges(); s.addRange(saved); } }
    $$('[data-cmd]', box).forEach(b => { b.addEventListener('mousedown', e => e.preventDefault()); b.addEventListener('click', () => act[b.dataset.cmd] && act[b.dataset.cmd]()); });
    area.addEventListener('paste', e => {          // paste as clean text so Word / web formatting cannot break the page
      e.preventDefault(); const t = (e.clipboardData || window.clipboardData).getData('text/plain');
      const html = t.split(/\n{2,}/).map(p => '<p>' + esc(p.trim()).replace(/\n/g, '<br>') + '</p>').join('');
      document.execCommand('insertHTML', false, html);
    });
    area.addEventListener('input', () => { if (form && form._setDirty) form._setDirty(); });
    if (form) form.addEventListener('submit', () => { ta.value = area.innerHTML; });
  });
})();

// YMEP customisation layer (JS): mobile menu, scroll reveal, counters, back-to-top, form helpers, admin search
document.addEventListener('DOMContentLoaded', () => {
  const burger = document.querySelector('.burger'), nav = document.getElementById('nav');
  if (burger) burger.addEventListener('click', () => { const o = nav.classList.toggle('open'); burger.setAttribute('aria-expanded', o); });
  const io = new IntersectionObserver(es => es.forEach(x => { if (x.isIntersecting) { x.target.classList.add('in'); io.unobserve(x.target); } }), { threshold: .12 });
  document.querySelectorAll('.card,.reveal,.stat').forEach(el => { el.classList.add('reveal'); io.observe(el); });
  document.querySelectorAll('[data-count]').forEach(el => {
    const end = parseFloat(el.dataset.count), dec = el.dataset.count.includes('.') ? 1 : 0; let n = 0;
    const t = setInterval(() => { n += end / 50; if (n >= end) { n = end; clearInterval(t); } el.textContent = n.toFixed(dec) + (el.dataset.suffix || ''); }, 30);
  });
  const top = document.getElementById('totop');
  window.addEventListener('scroll', () => top.style.display = scrollY > 400 ? 'block' : 'none');
  top.addEventListener('click', () => scrollTo({ top: 0 }));
  document.querySelectorAll('form[data-validate]').forEach(f => f.addEventListener('submit', ev => {
    const p = f.querySelector('input[name=phone]');
    if (p && p.value && !/^[+0-9 ]{9,15}$/.test(p.value)) { ev.preventDefault(); alert('Please enter a valid phone number.'); p.focus(); }
  }));
  document.querySelectorAll('form[data-confirm]').forEach(f => f.addEventListener('submit', ev => { if (!confirm(f.dataset.confirm)) ev.preventDefault(); }));
  const s = document.getElementById('live');
  if (s) s.addEventListener('input', () => document.querySelectorAll('#tbl tbody tr').forEach(r => r.style.display = r.textContent.toLowerCase().includes(s.value.toLowerCase()) ? '' : 'none'));
});

// Gallery lightbox: click a picture to see it large (arrow keys + Esc work)
document.addEventListener('DOMContentLoaded', () => {
  const links = [...document.querySelectorAll('.gal a')]; if (!links.length) return;
  const lb = document.createElement('div'); lb.className = 'lb'; lb.setAttribute('role', 'dialog'); lb.innerHTML = '<button class="x" aria-label="Close">&times;</button><button class="pv" aria-label="Previous">&lsaquo;</button><img alt=""><p></p><button class="nx" aria-label="Next">&rsaquo;</button>';
  document.body.appendChild(lb); let i = 0;
  const show = n => { i = (n + links.length) % links.length; lb.querySelector('img').src = links[i].href; lb.querySelector('img').alt = links[i].querySelector('img')?.alt || ''; lb.querySelector('p').textContent = links[i].dataset.cap || ''; lb.classList.add('open'); };
  links.forEach((a, n) => a.addEventListener('click', e => { e.preventDefault(); show(n); }));
  lb.querySelector('.x').onclick = () => lb.classList.remove('open'); lb.querySelector('.pv').onclick = () => show(i - 1); lb.querySelector('.nx').onclick = () => show(i + 1);
  lb.addEventListener('click', e => { if (e.target === lb) lb.classList.remove('open'); });
  document.addEventListener('keydown', e => { if (!lb.classList.contains('open')) return; if (e.key === 'Escape') lb.classList.remove('open'); if (e.key === 'ArrowLeft') show(i - 1); if (e.key === 'ArrowRight') show(i + 1); });
});

// Home page slider: auto-plays, pauses on hover, arrows + dots + swipe
document.addEventListener('DOMContentLoaded', () => {
  const root = document.querySelector('.slider'); if (!root) return;
  const slides = [...root.querySelectorAll('.slide')], dots = [...root.querySelectorAll('.sl-dots button')]; if (slides.length < 2) return;
  let i = 0, timer = null;
  const go = n => { i = (n + slides.length) % slides.length; slides.forEach((s, k) => { s.classList.toggle('on', k === i); s.setAttribute('aria-hidden', k !== i); }); dots.forEach((d, k) => d.classList.toggle('on', k === i)); };
  const play = () => { stop(); if (!matchMedia('(prefers-reduced-motion: reduce)').matches) timer = setInterval(() => go(i + 1), 6000); };
  const stop = () => { if (timer) clearInterval(timer); timer = null; };
  root.querySelector('.sl-prev').addEventListener('click', () => { go(i - 1); play(); });
  root.querySelector('.sl-next').addEventListener('click', () => { go(i + 1); play(); });
  dots.forEach((d, k) => d.addEventListener('click', () => { go(k); play(); }));
  root.addEventListener('mouseenter', stop); root.addEventListener('mouseleave', play); root.addEventListener('focusin', stop); root.addEventListener('focusout', play);
  let x0 = null; root.addEventListener('touchstart', e => { x0 = e.touches[0].clientX; stop(); }, { passive: true });
  root.addEventListener('touchend', e => { if (x0 !== null) { const dx = e.changedTouches[0].clientX - x0; if (Math.abs(dx) > 40) go(i + (dx < 0 ? 1 : -1)); } x0 = null; play(); });
  go(0); play();
});

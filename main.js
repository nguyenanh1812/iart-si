(() => {
  const nav = document.querySelector('.nav');
  const toggle = document.querySelector('.nav__toggle');
  toggle?.addEventListener('click', () => {
    const open = nav.classList.toggle('open');
    toggle.setAttribute('aria-expanded', open);
  });
  document.querySelectorAll('.nav__links a').forEach(a =>
    a.addEventListener('click', () => nav.classList.remove('open')));
  const onScroll = () => nav.classList.toggle('scrolled', scrollY > 10);
  addEventListener('scroll', onScroll, { passive: true }); onScroll();

  // Reveal khi cuộn
  let pending = [...document.querySelectorAll('.reveal')];
  pending.forEach((e, i) => { e.style.transitionDelay = (i % 5) * 80 + 'ms'; });
  const check = () => {
    const vh = innerHeight;
    pending = pending.filter(e => {
      const r = e.getBoundingClientRect();
      if (r.top < vh - 40 || r.bottom <= 0) { e.classList.add('in'); return false; }
      return true;
    });
  };
  let raf = 0;
  const onS = () => { if (!raf) raf = requestAnimationFrame(() => { raf = 0; check(); }); };
  addEventListener('scroll', onS, { passive: true });
  addEventListener('resize', onS);
  addEventListener('load', check);
  check();

  // Trường hạt ánh sáng (biophoton) trôi nhẹ ở hero
  const cv = document.querySelector('.hero__field');
  if (!cv || matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  const ctx = cv.getContext('2d');
  let w, h, dpr, pts = [];
  const size = () => {
    dpr = Math.min(devicePixelRatio || 1, 2);
    w = cv.clientWidth; h = cv.clientHeight;
    cv.width = w * dpr; cv.height = h * dpr; ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
    const n = Math.round(Math.min(70, w * h / 18000));
    pts = Array.from({ length: n }, () => ({
      x: Math.random() * w, y: Math.random() * h,
      r: Math.random() * 2.2 + .6, v: Math.random() * .25 + .08,
      p: Math.random() * Math.PI * 2, g: Math.random() < .6
    }));
  };
  const tick = t => {
    ctx.clearRect(0, 0, w, h);
    for (const p of pts) {
      p.y -= p.v; p.x += Math.sin(t / 2400 + p.p) * .15;
      if (p.y < -10) { p.y = h + 10; p.x = Math.random() * w; }
      const a = .35 + .35 * Math.sin(t / 900 + p.p);
      ctx.beginPath(); ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
      ctx.fillStyle = p.g ? `rgba(224,168,60,${a})` : `rgba(90,168,96,${a * .8})`;
      ctx.shadowBlur = 8; ctx.shadowColor = p.g ? 'rgba(242,194,91,.8)' : 'rgba(90,168,96,.6)';
      ctx.fill();
    }
    requestAnimationFrame(tick);
  };
  size(); addEventListener('resize', size); requestAnimationFrame(tick);
})();

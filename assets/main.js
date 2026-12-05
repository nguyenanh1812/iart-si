(function () {
  var hdr = document.querySelector('.hdr');
  var burger = document.querySelector('.burger');
  var mnav = document.getElementById('mnav');

  // Header đổi nền khi cuộn
  function onScroll() {
    if (hdr) hdr.classList.toggle('is-scrolled', window.scrollY > 24);
  }

  // Menu điện thoại
  function setMenu(open) {
    if (!burger || !mnav) return;
    burger.setAttribute('aria-expanded', open ? 'true' : 'false');
    burger.setAttribute('aria-label', open ? 'Đóng menu' : 'Mở menu');
    mnav.hidden = !open;
    document.body.classList.toggle('menu-open', open);
  }
  if (burger && mnav) {
    burger.addEventListener('click', function () { setMenu(mnav.hidden); });
    mnav.addEventListener('click', function (e) { if (e.target.closest('a')) setMenu(false); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') setMenu(false); });
    window.addEventListener('resize', function () { if (window.innerWidth > 1080) setMenu(false); });
  }

  // Hiện dần khi cuộn tới
  var items = [].slice.call(document.querySelectorAll('.reveal'));
  function reveal() {
    var h = window.innerHeight;
    items = items.filter(function (el) {
      var r = el.getBoundingClientRect();
      if (r.top < h * 0.92 && r.bottom > 0) {
        var sibs = el.parentElement ? [].slice.call(el.parentElement.children).filter(function (c) { return c.classList.contains('reveal'); }) : [];
        var idx = Math.max(0, sibs.indexOf(el));
        el.style.transitionDelay = Math.min(idx, 5) * 70 + 'ms';
        el.classList.add('in');
        return false;
      }
      return true;
    });
  }

  var ticking = false;
  window.addEventListener('scroll', function () {
    if (ticking) return;
    ticking = true;
    requestAnimationFrame(function () { onScroll(); reveal(); ticking = false; });
  }, { passive: true });
  window.addEventListener('resize', reveal);
  window.addEventListener('load', reveal);
  onScroll();
  reveal();

  // Hết thời gian chờ thì hiện hết, phòng khi trình duyệt không cuộn
  setTimeout(function () { items.forEach(function (el) { if (el.getBoundingClientRect().top < window.innerHeight) el.classList.add('in'); }); }, 1500);
})();

// ARGON: chọn một chữ cái để mở
(function () {
  var items = [].slice.call(document.querySelectorAll('.argon__item'));
  function open(el) {
    items.forEach(function (b) {
      var on = b === el;
      b.classList.toggle('is-on', on);
      b.setAttribute('aria-expanded', on ? 'true' : 'false');
    });
  }
  items.forEach(function (b) {
    b.addEventListener('click', function () { open(b); });
    b.addEventListener('mouseenter', function () { if (window.matchMedia('(hover: hover) and (min-width: 1081px)').matches) open(b); });
  });
})();

// Sóng ánh sáng ở hero
(function () {
  var cv = document.querySelector('.hero__waves');
  if (!cv || !cv.getContext) return;
  var ctx = cv.getContext('2d');
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var w, h, dpr, t = 0, visible = true;
  var lines = [
    { c: 'rgba(217,165,55,', a: .55, amp: 46, k: 1.6, sp: .5, y: .62 },
    { c: 'rgba(46,107,69,', a: .30, amp: 60, k: 1.1, sp: .35, y: .66 },
    { c: 'rgba(217,165,55,', a: .28, amp: 32, k: 2.3, sp: .7, y: .7 },
    { c: 'rgba(111,175,91,', a: .30, amp: 74, k: .8, sp: .25, y: .74 },
    { c: 'rgba(46,107,69,', a: .16, amp: 40, k: 1.9, sp: .45, y: .58 }
  ];
  function size() {
    dpr = Math.min(window.devicePixelRatio || 1, 2);
    w = cv.clientWidth; h = cv.clientHeight;
    cv.width = w * dpr; cv.height = h * dpr;
    ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
  }
  function draw() {
    ctx.clearRect(0, 0, w, h);
    lines.forEach(function (l, i) {
      var g = ctx.createLinearGradient(0, 0, w, 0);
      g.addColorStop(0, l.c + '0)');
      g.addColorStop(.35, l.c + l.a + ')');
      g.addColorStop(1, l.c + (l.a * .4) + ')');
      ctx.strokeStyle = g;
      ctx.lineWidth = i === 0 ? 1.4 : 1;
      ctx.beginPath();
      for (var x = 0; x <= w; x += 6) {
        var p = x / w;
        var env = Math.sin(p * Math.PI);
        var y = h * l.y + Math.sin(p * Math.PI * 2 * l.k + t * l.sp + i) * l.amp * env
          + Math.sin(p * Math.PI * 5 + t * l.sp * 1.7) * 6 * env;
        x === 0 ? ctx.moveTo(x, y) : ctx.lineTo(x, y);
      }
      ctx.stroke();
    });
  }
  function loop() {
    if (visible) { t += .012; draw(); }
    if (!reduce) requestAnimationFrame(loop);
  }
  size(); draw();
  window.addEventListener('resize', function () { size(); draw(); });
  if ('IntersectionObserver' in window) {
    new IntersectionObserver(function (e) { visible = e[0].isIntersecting; }).observe(cv);
  }
  if (!reduce) requestAnimationFrame(loop);
})();

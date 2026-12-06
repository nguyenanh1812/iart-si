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
    window.addEventListener('resize', function () { if (!burger.offsetWidth) setMenu(false); });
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

// Bấm "Gửi đề xuất" ở một hướng hợp tác thì chọn sẵn chủ đề đó trong form
document.addEventListener('click', function (e) {
  var a = e.target.closest('[data-topic]');
  if (!a) return;
  var r = document.querySelector('input[name="topic"][value="' + a.getAttribute('data-topic') + '"]');
  if (r) r.checked = true;
});

// Banner trượt (giao diện cổng thông tin): bấm mũi tên hoặc chấm, không tự chạy
(function () {
  var hero = document.querySelector('.hero');
  if (!hero) return;
  var slides = [].slice.call(hero.querySelectorAll('.hero__slide'));
  var dots = [].slice.call(hero.querySelectorAll('.hero__dots button'));
  if (slides.length < 2) return;
  var cur = 0;
  function go(i) {
    cur = (i + slides.length) % slides.length;
    slides.forEach(function (s, n) {
      var on = n === cur;
      s.classList.toggle('is-on', on);
      s.setAttribute('aria-hidden', on ? 'false' : 'true');
      s.querySelectorAll('a').forEach(function (a) { a.tabIndex = on ? 0 : -1; });
    });
    dots.forEach(function (d, n) { d.classList.toggle('is-on', n === cur); });
  }
  hero.querySelector('.hero__nav--prev').addEventListener('click', function () { go(cur - 1); });
  hero.querySelector('.hero__nav--next').addEventListener('click', function () { go(cur + 1); });
  dots.forEach(function (d, n) { d.addEventListener('click', function () { go(n); }); });
  var x0 = null;
  hero.addEventListener('touchstart', function (e) { x0 = e.touches[0].clientX; }, { passive: true });
  hero.addEventListener('touchend', function (e) {
    if (x0 === null) return;
    var dx = e.changedTouches[0].clientX - x0;
    if (Math.abs(dx) > 50) go(cur + (dx < 0 ? 1 : -1));
    x0 = null;
  });
})();

</main>

<footer class="ftr">
  <div class="wrap">
    <div class="ftr__top">
      <div class="ftr__brand">
        <svg class="ftr__emblem" viewBox="0 0 120 120" aria-hidden="true"><use href="#emblem"/></svg>
        <div>
          <p class="ftr__word">IART-SI</p>
          <p class="ftr__tag">Viện Công nghệ xanh Argon</p>
        </div>
      </div>
      <div class="ftr__cols">
        <div>
          <h4>Viện</h4>
          <a href="<?= e(url('/')) ?>#ve-vien">Về Viện</a>
          <a href="<?= e(url('/')) ?>#nghien-cuu">Lĩnh vực nghiên cứu</a>
          <a href="<?= e(url('/')) ?>#tinh-than">Tinh thần Viện</a>
          <a href="<?= e(url('tin-tuc/')) ?>">Tin tức</a>
        </div>
        <div>
          <h4>Hệ sinh thái</h4>
          <a href="https://phucbinhholding.com" target="_blank" rel="noopener">Phúc Bình Holding <svg class="ic"><use href="#i-arrow-ne"/></svg></a>
          <span>Plant Based — R&amp;D, sản xuất</span>
          <span>Phúc Việt — Cộng đồng</span>
        </div>
        <div>
          <h4>Liên hệ</h4>
          <a href="<?= e(url('/')) ?>#hop-tac">Kết nối hợp tác</a>
          <span>Địa chỉ: đang cập nhật</span>
          <span>Email: đang cập nhật</span>
        </div>
      </div>
    </div>
    <div class="ftr__bot">
      <span>© <?= date('Y') ?> IART-SI</span>
      <span class="mono">Ar · 18 · 39.948</span>
      <a href="#top" class="totop">Lên đầu trang <svg class="ic"><use href="#i-arrow"/></svg></a>
    </div>
  </div>
</footer>

<script src="<?= e(asset('assets/main.js')) ?>"></script>
</body>
</html>

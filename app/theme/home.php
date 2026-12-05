<!-- HERO -->
<section class="hero">
  <canvas class="hero__waves" aria-hidden="true"></canvas>
  <div class="wrap hero__grid">
    <div class="hero__copy">
      <p class="mono hero__over reveal"><span class="pulse"></span>IART-SI · Viện Công nghệ xanh Argon</p>
      <h1 class="hero__title reveal">Nơi khoa học<br>đỉnh cao hòa cùng<br><em>nhịp thở</em> của tự nhiên.</h1>
      <p class="hero__lead reveal">Một nguồn năng lượng sống dịu lành, chuẩn xác và tiên phong. Viện dùng công nghệ ánh sáng và năng lượng để đánh thức sức mạnh của vi chất thực vật.</p>
      <div class="hero__cta reveal">
        <a href="#nghien-cuu" class="btn">Lĩnh vực nghiên cứu <svg class="ic"><use href="#i-arrow"/></svg></a>
        <a href="#hop-tac" class="btn btn--line">Kết nối hợp tác</a>
      </div>
    </div>
    <div class="hero__art reveal" aria-hidden="true">
      <div class="orbit o1"><i></i></div>
      <div class="orbit o2"><i></i></div>
      <div class="orbit o3"><i></i></div>
      <div class="glow"></div>
      <svg class="hero__emblem"><use href="#emblem"/></svg>
      <div class="element">
        <span class="element__no">18</span>
        <span class="element__sym">Ar</span>
        <span class="element__name">Argon</span>
        <span class="element__mass">39.948</span>
      </div>
    </div>
  </div>
  <div class="wrap hero__foot">
    <span>Tiên phong</span><i></i><span>Chân thành</span><i></i><span>Cân bằng</span><i></i><span>An lành</span>
  </div>
</section>

<!-- VỀ VIỆN -->
<section class="sec" id="ve-vien">
  <div class="wrap about">
    <p class="label reveal"><span class="mono">01</span>Về Viện</p>
    <div>
      <p class="about__lead reveal">Viện là người nắm giữ <em>mật mã năng lượng</em> của tự nhiên: dùng trí tuệ đỉnh cao để khai phá khoa học, dùng trái tim nhân văn để chữa lành con người, và dùng tinh thần rộng mở để lan tỏa sắc xanh cho thế giới.</p>
      <div class="about__cols">
        <p class="reveal">Chúng tôi không chạy theo những trào lưu bề nổi, cũng không phô trương. Khi giải quyết một vấn đề, chúng tôi không nhìn ở phần ngọn hay triệu chứng bên ngoài, mà tìm về tận bản chất cốt lõi: <strong>tần số, sóng và sự cân bằng năng lượng.</strong></p>
        <p class="reveal">Sự sóng đôi giữa <span class="hl-g">xanh thực vật</span> và <span class="hl-y">vàng ánh sáng sinh học</span> chính là bản chất công việc của Viện — vừa giàu giá trị tri thức, vừa tràn ngập hơi thở tự nhiên.</p>
      </div>
      <ul class="arche">
        <li class="reveal"><span class="mono">I</span><b>Nhà Bác Học</b><small>Chiều sâu tri thức</small></li>
        <li class="reveal"><span class="mono">II</span><b>Kẻ Tiên Phong</b><small>Tư duy đột phá</small></li>
        <li class="reveal"><span class="mono">III</span><b>Người Chữa Lành</b><small>Trái tim nhân văn</small></li>
      </ul>
    </div>
  </div>
</section>

<!-- ARGON -->
<section class="sec sec--soft" id="argon">
  <div class="wrap">
    <header class="sec__head sec__head--split">
      <div>
        <p class="label reveal"><span class="mono">02</span>Ý nghĩa tên gọi</p>
        <h2 class="reveal">Năm chữ cái,<br><em>năm hướng đi.</em></h2>
      </div>
      <p class="sec__sub reveal">Mỗi chữ cái trong tên ARGON là một hướng đi của Viện.</p>
    </header>
    <div class="argon reveal" role="list">
      <?php
      $letters = [
        ['A', 'Agriculture', 'Nông nghiệp', 'Agriculture — nông nghiệp.'],
        ['R', 'Research · Renewable', 'Nghiên cứu · Tái tạo', 'Research — nghiên cứu, hoặc Renewable — tái tạo.'],
        ['G', 'Green', 'Xanh', 'Green — xanh, thân thiện với môi trường.'],
        ['O', 'Organic · Organization', 'Hữu cơ · Tổ chức', 'Organic — hữu cơ, hoặc Organization — tổ chức.'],
        ['N', 'Network · Natural · Net zero', 'Mạng lưới · Tự nhiên', 'Network — mạng lưới, Natural — tự nhiên, Net zero — phát thải ròng bằng 0.'],
      ];
      foreach ($letters as $n => [$l, $en, $vi, $d]): ?>
      <button class="argon__item<?= $n === 0 ? ' is-on' : '' ?>" type="button" role="listitem" aria-expanded="<?= $n === 0 ? 'true' : 'false' ?>">
        <span class="argon__l"><?= $l ?></span>
        <span class="argon__tag mono" aria-hidden="true"><?= e(explode(' · ', $en)[0]) ?></span>
        <span class="argon__txt">
          <span class="mono"><?= e($en) ?></span>
          <b><?= e($vi) ?></b>
        </span>
      </button>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- NGHIÊN CỨU -->
<section class="sec sec--dark" id="nghien-cuu">
  <div class="wrap">
    <header class="sec__head sec__head--split">
      <div>
        <p class="label reveal"><span class="mono">03</span>Lĩnh vực nghiên cứu</p>
        <h2 class="reveal">Ánh sáng đánh thức<br><em>sức mạnh thực vật.</em></h2>
      </div>
      <p class="sec__sub reveal">Dùng công nghệ ánh sáng và năng lượng để đánh thức sức mạnh của vi chất thực vật, rồi chuyển giao vào đời sống.</p>
    </header>
    <ol class="rlist">
      <?php
      $research = [
        ['i-photon', 'Công nghệ Quang Sinh', 'Biophoton', 'Nghiên cứu hạt ánh sáng sinh học (biophoton) — nguồn năng lượng kích hoạt sinh khí của vi chất thực vật.'],
        ['i-sprout', 'Vi chất thực vật', 'Phytonutrients', 'Nhựa sống của vi chất thực vật — sự tươi mới, tự nhiên và định hướng phát triển bền vững.'],
        ['i-wave', 'Học thuyết năng lượng', 'Energy & frequency', 'Tìm về bản chất cốt lõi của vấn đề: tần số, sóng và sự cân bằng năng lượng.'],
        ['i-teach', 'Đào tạo & chuyển giao', 'Training & transfer', 'Tìm ra giải pháp, đóng gói công nghệ, rồi kiên nhẫn hướng dẫn và chuyển giao cho người dùng.'],
      ];
      foreach ($research as $n => [$ic, $t, $en, $d]): ?>
      <li class="reveal">
        <span class="rlist__no mono"><?= sprintf('%02d', $n + 1) ?></span>
        <h3><?= e($t) ?><small class="mono"><?= e($en) ?></small></h3>
        <p><?= e($d) ?></p>
        <svg class="rlist__ic"><use href="#<?= $ic ?>"/></svg>
      </li>
      <?php endforeach; ?>
    </ol>
  </div>
</section>

<!-- TRÍCH DẪN -->
<section class="quote">
  <div class="wrap quote__in">
    <svg class="quote__emblem reveal" aria-hidden="true"><use href="#emblem"/></svg>
    <blockquote class="reveal">Ánh nắng vàng ấm áp chiếu qua <em>mầm cây xanh mướt mắt</em> trên nền bạch kim tinh khôi.</blockquote>
    <p class="reveal">Hình ảnh định danh của Viện — vừa giàu giá trị tri thức khoa học, vừa tràn ngập hơi thở tự nhiên và tình yêu thương con người.</p>
  </div>
</section>

<!-- TINH THẦN -->
<section class="sec" id="tinh-than">
  <div class="wrap">
    <header class="sec__head sec__head--split">
      <div>
        <p class="label reveal"><span class="mono">04</span>Tinh thần Viện</p>
        <h2 class="reveal">Nhà Tiên Phong<br><em>Điềm Tĩnh.</em></h2>
      </div>
      <p class="sec__sub reveal">Sự sâu sắc trầm lắng của một hiền triết, kết hợp tinh thần khai phá đầy bản lĩnh của một nhà cách mạng công nghệ.</p>
    </header>
    <div class="traits">
      <?php
      $traits = [
        ['i-compass', 'Deep & Wise', 'Sâu sắc, điềm tĩnh, thông tuệ', 'Quan sát thế giới và quy luật tự nhiên, lắng nghe nhiều hơn nói, nhưng mỗi lời đều đắt giá và mang tính dẫn dắt.'],
        ['i-photon', 'Bold & Visionary', 'Tiên phong, táo bạo, dám dẫn đường', 'Dấn thân vào những vùng đất khoa học mới, kiên định với con đường đúng đắn, không thỏa hiệp với sự hời hợt.'],
        ['i-heart', 'Empathetic & Caring', 'Chân thành, ấm áp, vì con người', 'Mục đích không phải quyền lực hay danh tiếng, mà là nâng đỡ chất lượng sống của cộng đồng và môi trường.'],
        ['i-balance', 'Grounded & Elegant', 'Mộc mạc, tự nhiên nhưng tinh tế', 'Yêu sự nguyên bản, đề cao bền vững và tối giản, nhưng chỉn chu, chuẩn xác trong từng quy trình.'],
      ];
      foreach ($traits as [$ic, $en, $t, $d]): ?>
      <article class="trait reveal">
        <svg class="trait__ic"><use href="#<?= $ic ?>"/></svg>
        <p class="mono"><?= e($en) ?></p>
        <h3><?= e($t) ?></h3>
        <p class="trait__d"><?= e($d) ?></p>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- HỆ SINH THÁI -->
<section class="sec sec--soft eco-sec">
  <div class="wrap">
    <header class="sec__head sec__head--split">
      <div>
        <p class="label reveal"><span class="mono">05</span>Hệ sinh thái</p>
        <h2 class="reveal">Từ phòng nghiên cứu<br><em>đến cộng đồng khỏe mạnh.</em></h2>
      </div>
      <p class="sec__sub reveal">IART-SI giữ vai trò Triết lý dinh dưỡng trong hệ sinh thái Phúc Bình: nghiên cứu nền tảng để đối tác sản xuất chuyển hóa thành sản phẩm, rồi lan tỏa tới cộng đồng.</p>
    </header>
    <ol class="flow">
      <li class="flow__node is-here reveal">
        <span class="flow__badge mono">Bạn đang ở đây</span>
        <svg class="flow__ic"><use href="#i-flask"/></svg>
        <b>Triết lý dinh dưỡng</b><span>Viện nghiên cứu IART-SI</span>
      </li>
      <li class="flow__node reveal">
        <svg class="flow__ic"><use href="#i-sprout"/></svg>
        <b>R&amp;D — Sản xuất</b><span>Công ty CP Dinh dưỡng Y học Plant Based</span>
      </li>
      <li class="flow__node reveal">
        <svg class="flow__ic"><use href="#i-people"/></svg>
        <b>Cộng đồng khỏe mạnh</b><span>Công ty Phúc Việt</span>
      </li>
    </ol>
    <p class="eco-link reveal"><a class="more" href="https://phucbinhholding.com" target="_blank" rel="noopener">Thăm Phúc Bình Holding <svg class="ic"><use href="#i-arrow-ne"/></svg></a></p>
  </div>
</section>

<!-- TIN TỨC -->
<?php if ($latest): ?>
<section class="sec" id="tin-tuc">
  <div class="wrap">
    <header class="sec__head sec__head--row">
      <div>
        <p class="label reveal"><span class="mono">06</span>Tin tức</p>
        <h2 class="reveal">Hoạt động <em>mới nhất.</em></h2>
      </div>
      <a class="more reveal" href="<?= e(url('tin-tuc/')) ?>">Xem tất cả bài viết <svg class="ic"><use href="#i-arrow"/></svg></a>
    </header>
    <div class="posts">
      <?php foreach ($latest as $p) require ROOT . '/app/theme/post-card.php'; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- HỢP TÁC -->
<section class="contact" id="hop-tac">
  <div class="wrap contact__grid">
    <div class="contact__copy">
      <p class="label label--light reveal"><span class="mono">07</span>Hợp tác · Partnership</p>
      <h2 class="reveal">Cùng lan tỏa<br><em>sắc xanh.</em></h2>
      <p class="reveal">Viện chào đón đối tác và nhà đầu tư quốc tế, cơ quan quản lý, giới khoa học và doanh nghiệp cùng chung tầm nhìn phát triển bền vững.</p>
      <p class="contact__en reveal">We welcome international partners, investors and researchers who share our vision of sustainable, nature-aligned science.</p>
      <ul class="clist reveal">
        <li><svg class="ic"><use href="#i-pin"/></svg><span><small>Địa chỉ / Address</small>Đang cập nhật</span></li>
        <li><svg class="ic"><use href="#i-mail"/></svg><span><small>Email</small>Đang cập nhật</span></li>
        <li><svg class="ic"><use href="#i-phone"/></svg><span><small>Điện thoại / Phone</small>Đang cập nhật</span></li>
      </ul>
    </div>
    <form class="form reveal" method="post" action="<?= e(url('lien-he.php')) ?>">
      <?= csrf_field() ?>
      <p class="form__title">Gửi lời nhắn <span>/ Send a message</span></p>
      <?php if ($sent): ?><p class="form-alert ok"><svg class="ic"><use href="#i-check"/></svg>Cảm ơn quý vị! Viện đã nhận được lời nhắn và sẽ phản hồi sớm. / Thank you, we will be in touch.</p><?php endif; ?>
      <?php if ($err): ?><p class="form-alert err"><?= e($err) ?></p><?php endif; ?>
      <label class="hp" aria-hidden="true">Website<input name="website" tabindex="-1" autocomplete="off"></label>
      <div class="form__row">
        <label class="field"><input required name="name" autocomplete="name" placeholder=" "><span>Họ và tên / Name</span></label>
        <label class="field"><input name="org" autocomplete="organization" placeholder=" "><span>Tổ chức / Organization</span></label>
      </div>
      <label class="field"><input required type="email" name="email" autocomplete="email" placeholder=" "><span>Email</span></label>
      <fieldset class="chips">
        <legend>Chủ đề / Topic</legend>
        <?php foreach (['Hợp tác nghiên cứu', 'Đầu tư', 'Chuyển giao công nghệ', 'Khác'] as $n => $t): ?>
          <label><input type="radio" name="topic" value="<?= e($t) ?>" <?= $n === 0 ? 'checked' : '' ?>><span><?= e($t) ?></span></label>
        <?php endforeach; ?>
      </fieldset>
      <label class="field"><textarea name="message" rows="4" placeholder=" "></textarea><span>Nội dung / Message</span></label>
      <button class="btn btn--gold btn--full" type="submit">Gửi / Send <svg class="ic"><use href="#i-arrow"/></svg></button>
    </form>
  </div>
</section>

<?php
/** Tiêu đề mục kiểu nhãn bo tròn giữa hai đường kẻ */
function sec_title(string $title, string $sub = ''): void {
    echo '<header class="stitle reveal"><h2><span>' . e($title) . '</span></h2>';
    if ($sub !== '') echo '<p>' . e($sub) . '</p>';
    echo '</header>';
}
$research = [
    ['i-photon', 'Công nghệ Quang Sinh', 'Biophoton', 'Nghiên cứu hạt ánh sáng sinh học (biophoton) — nguồn năng lượng kích hoạt sinh khí của vi chất thực vật.'],
    ['i-sprout', 'Vi chất thực vật', 'Phytonutrients', 'Nhựa sống của vi chất thực vật — sự tươi mới, tự nhiên và định hướng phát triển bền vững.'],
    ['i-wave', 'Học thuyết năng lượng', 'Energy & frequency', 'Tìm về bản chất cốt lõi của vấn đề: tần số, sóng và sự cân bằng năng lượng.'],
    ['i-teach', 'Đào tạo & chuyển giao', 'Training & transfer', 'Tìm ra giải pháp, đóng gói công nghệ, rồi kiên nhẫn hướng dẫn và chuyển giao cho người dùng.'],
];
?>
<!-- BANNER + DANH MỤC -->
<section class="top">
  <div class="wrap top__grid">
    <aside class="cats" aria-label="Lĩnh vực nghiên cứu">
      <p class="cats__head"><svg class="ic"><use href="#i-book"/></svg>Lĩnh vực nghiên cứu</p>
      <ul>
        <?php foreach ($research as [$ic, $t]): ?>
          <li><a href="#nghien-cuu"><svg class="ic"><use href="#<?= $ic ?>"/></svg><?= e($t) ?></a></li>
        <?php endforeach; ?>
        <li><a href="#hop-tac"><svg class="ic"><use href="#i-globe"/></svg>Hợp tác quốc tế</a></li>
      </ul>
    </aside>
    <div class="banner">
      <div class="banner__body">
        <p class="banner__kicker">Viện Công nghệ xanh Argon · IART-SI</p>
        <h1>Nơi khoa học đỉnh cao<br>hòa cùng <em>nhịp thở của tự nhiên</em></h1>
        <p class="banner__lead">Một nguồn năng lượng sống dịu lành, chuẩn xác và tiên phong. Viện dùng công nghệ ánh sáng và năng lượng để đánh thức sức mạnh của vi chất thực vật.</p>
        <div class="banner__cta">
          <a class="btn btn--gold" href="#nghien-cuu">Xem lĩnh vực nghiên cứu</a>
          <a class="btn btn--ghost" href="#hop-tac">Liên hệ hợp tác</a>
        </div>
      </div>
      <svg class="banner__emblem" aria-hidden="true"><use href="#emblem"/></svg>
      <p class="banner__strip">Ánh nắng vàng · Mầm cây xanh · Nền bạch kim tinh khôi</p>
    </div>
  </div>
</section>

<!-- CAM KẾT -->
<section class="promise">
  <div class="wrap promise__grid">
    <?php foreach ([
      ['i-compass', 'Tiên phong', 'Dấn thân vào những vùng đất khoa học mới, không thỏa hiệp với sự hời hợt.'],
      ['i-heart', 'Chân thành', 'Mục đích là nâng đỡ chất lượng sống của cộng đồng và môi trường.'],
      ['i-balance', 'Cân bằng', 'Tìm về bản chất: tần số, sóng và sự cân bằng năng lượng.'],
      ['i-lotus', 'An lành', 'Dịu lành, chữa lành, gần gũi với tự nhiên và con người.'],
    ] as [$ic, $t, $d]): ?>
    <article class="promise__item reveal">
      <span class="promise__ic"><svg class="ic"><use href="#<?= $ic ?>"/></svg></span>
      <h3><?= e($t) ?></h3>
      <p><?= e($d) ?></p>
    </article>
    <?php endforeach; ?>
  </div>
</section>

<!-- VỀ VIỆN -->
<section class="sec" id="ve-vien">
  <div class="wrap">
    <?php sec_title('Về Viện', 'Nhà Tiên Phong Điềm Tĩnh'); ?>
    <div class="about">
      <div class="about__text reveal">
        <p class="about__lead">Viện là người nắm giữ <strong>mật mã năng lượng của tự nhiên</strong>: dùng trí tuệ đỉnh cao để khai phá khoa học, dùng trái tim nhân văn để chữa lành con người, và dùng tinh thần rộng mở để lan tỏa sắc xanh cho thế giới.</p>
        <p>Chúng tôi không chạy theo những trào lưu bề nổi, cũng không phô trương. Khi giải quyết một vấn đề, chúng tôi không nhìn ở phần ngọn hay triệu chứng bên ngoài, mà tìm về tận bản chất cốt lõi: tần số, sóng và sự cân bằng năng lượng.</p>
        <p>Sự sóng đôi giữa <span class="hl-g">xanh thực vật</span> và <span class="hl-y">vàng ánh sáng sinh học</span> chính là bản chất công việc của Viện.</p>
      </div>
      <div class="about__box reveal">
        <svg class="about__emblem" aria-hidden="true"><use href="#emblem"/></svg>
        <p class="about__box-title">Ba con người trong một</p>
        <ul>
          <li><svg class="ic"><use href="#i-book"/></svg><span><b>Nhà Bác Học</b>Chiều sâu tri thức</span></li>
          <li><svg class="ic"><use href="#i-compass"/></svg><span><b>Kẻ Tiên Phong</b>Tư duy đột phá</span></li>
          <li><svg class="ic"><use href="#i-heart"/></svg><span><b>Người Chữa Lành</b>Trái tim nhân văn</span></li>
        </ul>
      </div>
    </div>

    <div class="argon" id="argon">
      <p class="argon__head reveal">Ý nghĩa tên gọi <b>ARGON</b></p>
      <div class="argon__grid">
        <?php foreach ([
          ['A', 'Agriculture', 'Nông nghiệp'],
          ['R', 'Research · Renewable', 'Nghiên cứu · Tái tạo'],
          ['G', 'Green', 'Xanh, thân thiện môi trường'],
          ['O', 'Organic · Organization', 'Hữu cơ · Tổ chức'],
          ['N', 'Network · Natural · Net zero', 'Mạng lưới · Tự nhiên · Phát thải ròng bằng 0'],
        ] as [$l, $en, $vi]): ?>
        <div class="argon__item reveal">
          <span class="argon__l"><?= $l ?></span>
          <b><?= e($vi) ?></b>
          <small><?= e($en) ?></small>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<!-- LĨNH VỰC NGHIÊN CỨU -->
<section class="sec sec--soft" id="nghien-cuu">
  <div class="wrap">
    <?php sec_title('Lĩnh vực nghiên cứu', 'Ánh sáng đánh thức sức mạnh thực vật'); ?>
    <div class="cards cards--4">
      <?php foreach ($research as [$ic, $t, $en, $d]): ?>
      <article class="card reveal">
        <span class="card__ic"><svg class="ic"><use href="#<?= $ic ?>"/></svg></span>
        <h3><?= e($t) ?></h3>
        <p class="card__en"><?= e($en) ?></p>
        <p><?= e($d) ?></p>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- TRÍCH DẪN -->
<section class="quote">
  <div class="wrap quote__in reveal">
    <svg class="quote__emblem" aria-hidden="true"><use href="#emblem"/></svg>
    <blockquote>“Ánh nắng vàng ấm áp chiếu qua mầm cây xanh mướt mắt trên nền bạch kim tinh khôi.”</blockquote>
    <p>Vừa giàu giá trị tri thức khoa học, vừa tràn ngập hơi thở tự nhiên và tình yêu thương con người.</p>
  </div>
</section>

<!-- TINH THẦN VIỆN -->
<section class="sec" id="tinh-than">
  <div class="wrap">
    <?php sec_title('Tinh thần Viện', 'Triết gia – Nhà khoa học hiện đại'); ?>
    <div class="cards cards--4">
      <?php foreach ([
        ['i-compass', 'Sâu sắc, điềm tĩnh, thông tuệ', 'Deep & Wise', 'Quan sát thế giới và quy luật tự nhiên, lắng nghe nhiều hơn nói, nhưng mỗi lời đều đắt giá và mang tính dẫn dắt.'],
        ['i-photon', 'Tiên phong, táo bạo, dám dẫn đường', 'Bold & Visionary', 'Dấn thân vào những vùng đất khoa học mới, kiên định với con đường đúng đắn, không thỏa hiệp với sự hời hợt.'],
        ['i-heart', 'Chân thành, ấm áp, vì con người', 'Empathetic & Caring', 'Mục đích không phải quyền lực hay danh tiếng, mà là nâng đỡ chất lượng sống của cộng đồng và môi trường.'],
        ['i-balance', 'Mộc mạc, tự nhiên nhưng tinh tế', 'Grounded & Elegant', 'Yêu sự nguyên bản, đề cao bền vững và tối giản, nhưng chỉn chu, chuẩn xác trong từng quy trình.'],
      ] as [$ic, $t, $en, $d]): ?>
      <article class="card card--line reveal">
        <span class="card__ic"><svg class="ic"><use href="#<?= $ic ?>"/></svg></span>
        <h3><?= e($t) ?></h3>
        <p class="card__en"><?= e($en) ?></p>
        <p><?= e($d) ?></p>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- HỆ SINH THÁI -->
<section class="sec sec--soft" id="he-sinh-thai">
  <div class="wrap">
    <?php sec_title('Hệ sinh thái', 'Từ phòng nghiên cứu đến cộng đồng khỏe mạnh'); ?>
    <ol class="flow">
      <li class="flow__item is-here reveal">
        <span class="flow__no">1</span>
        <h3>Triết lý dinh dưỡng</h3>
        <p>Viện nghiên cứu IART-SI</p>
        <span class="flow__badge">Viện đang ở đây</span>
      </li>
      <li class="flow__item reveal">
        <span class="flow__no">2</span>
        <h3>R&amp;D — Sản xuất</h3>
        <p>Công ty CP Dinh dưỡng Y học Plant Based</p>
      </li>
      <li class="flow__item reveal">
        <span class="flow__no">3</span>
        <h3>Cộng đồng khỏe mạnh</h3>
        <p>Công ty Phúc Việt</p>
      </li>
    </ol>
    <p class="center reveal"><a class="btn btn--line" href="https://phucbinhholding.com" target="_blank" rel="noopener">Xem website Phúc Bình Holding</a></p>
  </div>
</section>

<!-- TIN TỨC -->
<?php if ($latest): ?>
<section class="sec" id="tin-tuc">
  <div class="wrap">
    <?php sec_title('Tin tức', 'Hoạt động mới nhất của Viện'); ?>
    <div class="posts">
      <?php foreach ($latest as $p) require ROOT . '/app/theme/post-card.php'; ?>
    </div>
    <p class="center"><a class="btn btn--line" href="<?= e(url('tin-tuc/')) ?>">Xem tất cả tin tức</a></p>
  </div>
</section>
<?php endif; ?>

<!-- HỢP TÁC -->
<section class="sec sec--green" id="hop-tac">
  <div class="wrap">
    <?php sec_title('Hợp tác · Partnership', 'Cùng lan tỏa sắc xanh'); ?>
    <div class="contact">
      <div class="contact__copy reveal">
        <p>Viện chào đón đối tác và nhà đầu tư quốc tế, cơ quan quản lý, giới khoa học và doanh nghiệp cùng chung tầm nhìn phát triển bền vững.</p>
        <p class="contact__en">We welcome international partners, investors and researchers who share our vision of sustainable, nature-aligned science.</p>
        <ul class="clist">
          <li><svg class="ic"><use href="#i-pin"/></svg><span><small>Địa chỉ / Address</small>Đang cập nhật</span></li>
          <li><svg class="ic"><use href="#i-phone"/></svg><span><small>Điện thoại / Phone</small>Đang cập nhật</span></li>
          <li><svg class="ic"><use href="#i-mail"/></svg><span><small>Email</small>Đang cập nhật</span></li>
        </ul>
      </div>
      <form class="form reveal" method="post" action="<?= e(url('lien-he.php')) ?>">
        <?= csrf_field() ?>
        <p class="form__title">Gửi lời nhắn cho Viện</p>
        <?php if ($sent): ?><p class="form-alert ok"><svg class="ic"><use href="#i-check"/></svg>Cảm ơn quý vị! Viện đã nhận được lời nhắn và sẽ phản hồi sớm. / Thank you, we will be in touch.</p><?php endif; ?>
        <?php if ($err): ?><p class="form-alert err"><?= e($err) ?></p><?php endif; ?>
        <label class="hp" aria-hidden="true">Website<input name="website" tabindex="-1" autocomplete="off"></label>
        <div class="form__row">
          <label class="field"><span>Họ và tên / Name *</span><input required name="name" autocomplete="name"></label>
          <label class="field"><span>Tổ chức / Organization</span><input name="org" autocomplete="organization"></label>
        </div>
        <label class="field"><span>Email *</span><input required type="email" name="email" autocomplete="email"></label>
        <fieldset class="chips">
          <legend>Chủ đề / Topic</legend>
          <?php foreach (['Hợp tác nghiên cứu', 'Đầu tư', 'Chuyển giao công nghệ', 'Khác'] as $n => $t): ?>
            <label><input type="radio" name="topic" value="<?= e($t) ?>" <?= $n === 0 ? 'checked' : '' ?>><span><?= e($t) ?></span></label>
          <?php endforeach; ?>
        </fieldset>
        <label class="field"><span>Nội dung / Message</span><textarea name="message" rows="4"></textarea></label>
        <button class="btn btn--full" type="submit">Gửi lời nhắn / Send</button>
      </form>
    </div>
  </div>
</section>

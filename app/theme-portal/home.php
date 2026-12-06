<?php
/** Đầu khung: biểu tượng + tiêu đề in hoa + "Xem tất cả" */
function panel_head(string $icon, string $title, string $href = '', string $id = ''): void {
    echo '<header class="panel__head"><span class="panel__ic"><svg class="ic"><use href="#' . $icon . '"/></svg></span><h2' . ($id ? ' id="' . $id . '"' : '') . '>' . e($title) . '</h2>';
    if ($href !== '') echo '<a class="panel__more" href="' . e($href) . '">Xem tất cả <span aria-hidden="true">›</span></a>';
    echo '</header>';
}
function cover(array $p): string {
    return $p['cover']
        ? '<img src="' . e(media($p['cover'])) . '" alt="" loading="lazy">'
        : '<span class="ph" aria-hidden="true"><svg><use href="#emblem"/></svg></span>';
}

$news    = posts_by_cat('Thông báo', 4, true);
$first   = $news ? array_shift($news) : null;
$notices = posts_by_cat('Thông báo', 4);
$home    = url('/');
$slides = [
    ['Viện Công nghệ xanh Argon', 'Khoa học đỉnh cao', 'Hòa cùng tự nhiên',
     'Nghiên cứu ánh sáng sinh học và vi chất thực vật, đưa sức mạnh của tự nhiên vào chăm sóc sức khỏe con người.',
     'Khám phá ngay', '#gioi-thieu', 'emblem'],
    ['Từ phòng nghiên cứu đến cộng đồng', 'Nâng đỡ sức khỏe', 'Mỗi gia đình Việt',
     'Kết quả nghiên cứu của Viện được chuyển giao qua hệ sinh thái Phúc Bình để đến với cộng đồng.',
     'Xem hệ sinh thái', '#he-sinh-thai', 'i-sprout'],
];
?>
<!-- BANNER -->
<section class="hero" aria-roledescription="carousel" aria-label="Giới thiệu nổi bật">
  <div class="hero__track">
    <?php foreach ($slides as $n => [$kick, $t1, $t2, $lead, $btn, $href, $art]): ?>
    <article class="hero__slide<?= $n === 0 ? ' is-on' : '' ?>" aria-roledescription="slide" aria-label="<?= $n + 1 ?> / <?= count($slides) ?>"<?= $n ? ' aria-hidden="true"' : '' ?>>
      <div class="hero__art" aria-hidden="true">
        <span class="hero__ring hero__ring--1"></span><span class="hero__ring hero__ring--2"></span>
        <?php if ($art === 'emblem'): ?><svg class="hero__emblem"><use href="#emblem"/></svg>
        <?php else: ?><span class="hero__icon"><svg class="ic"><use href="#<?= $art ?>"/></svg></span><?php endif; ?>
      </div>
      <div class="wrap hero__in">
        <div class="hero__txt">
          <p class="hero__kicker"><?= e($kick) ?></p>
          <?= $n === 0 ? '<h1>' : '<h2 class="hero__h">' ?><?= e($t1) ?><span> – <?= e($t2) ?></span><?= $n === 0 ? '</h1>' : '</h2>' ?>
          <p class="hero__lead"><?= e($lead) ?></p>
          <a class="hero__btn" href="<?= e($home . $href) ?>"<?= $n ? ' tabindex="-1"' : '' ?>><?= e($btn) ?><svg class="ic"><use href="#i-arrow"/></svg></a>
        </div>
      </div>
    </article>
    <?php endforeach; ?>
  </div>
  <button class="hero__nav hero__nav--prev" type="button" aria-label="Ảnh trước"><svg class="ic"><use href="#i-arrow"/></svg></button>
  <button class="hero__nav hero__nav--next" type="button" aria-label="Ảnh sau"><svg class="ic"><use href="#i-arrow"/></svg></button>
  <div class="hero__dots">
    <?php foreach ($slides as $n => $s): ?><button type="button" class="<?= $n === 0 ? 'is-on' : '' ?>" aria-label="Xem ảnh <?= $n + 1 ?>"></button><?php endforeach; ?>
  </div>
</section>

<!-- LỐI TẮT -->
<nav class="quick" aria-label="Lối tắt">
  <div class="wrap">
    <ul class="quick__bar">
      <?php foreach ([
        ['i-book', 'Giới thiệu', 'Về Viện IART-SI', '#gioi-thieu', 'g'],
        ['i-flask', 'Nghiên cứu', 'Lĩnh vực chủ lực', '#nghien-cuu', 'y'],
        ['i-frame', 'Tin tức', 'Hoạt động mới', 'tin-tuc/', 'g'],
        ['i-teach', 'Đào tạo', 'Chuyển giao công nghệ', '#nghien-cuu', 't'],
        ['i-leaf', 'Hệ sinh thái', 'Đơn vị liên kết', '#he-sinh-thai', 'y'],
        ['i-network', 'Hợp tác', 'Gửi lời nhắn', '#hop-tac', 'g'],
      ] as [$ic, $t, $s, $href, $c]): ?>
      <li><a href="<?= e($href[0] === '#' ? $home . $href : url($href)) ?>">
        <svg class="ic quick__ic quick__ic--<?= $c ?>"><use href="#<?= $ic ?>"/></svg>
        <span><b><?= e($t) ?></b><small><?= e($s) ?></small></span>
      </a></li>
      <?php endforeach; ?>
    </ul>
  </div>
</nav>

<!-- TIN TỨC · THÔNG BÁO · LĨNH VỰC -->
<section class="board" id="tin-tuc" aria-label="Tin tức và thông báo">
  <div class="wrap board__grid">
    <div class="panel panel--news">
      <?php panel_head('i-frame', 'Tin tức & hoạt động nổi bật', url('tin-tuc/')); ?>
      <?php if ($first): ?>
        <div class="news2<?= $news ? '' : ' news2--solo' ?>">
          <article class="news2__main">
            <a class="news2__img" href="<?= e(post_url($first)) ?>" tabindex="-1">
              <?= cover($first) ?>
              <?php if ($first['category']): ?><span class="news2__tag"><?= e($first['category']) ?></span><?php endif; ?>
            </a>
            <h3><a href="<?= e(post_url($first)) ?>"><?= e($first['title']) ?></a></h3>
            <p class="news2__date"><svg class="ic"><use href="#i-sun"/></svg><?= fmt_date($first['published_at']) ?></p>
          </article>
          <?php if ($news): ?>
          <ul class="news2__list">
            <?php foreach ($news as $p): ?>
            <li>
              <a class="news2__thumb" href="<?= e(post_url($p)) ?>" tabindex="-1"><?= cover($p) ?></a>
              <div>
                <?php if ($p['category']): ?><p class="news2__cat"><?= e($p['category']) ?></p><?php endif; ?>
                <h3><a href="<?= e(post_url($p)) ?>"><?= e($p['title']) ?></a></h3>
                <p class="news2__date"><svg class="ic"><use href="#i-sun"/></svg><?= fmt_date($p['published_at']) ?></p>
              </div>
            </li>
            <?php endforeach; ?>
          </ul>
          <?php endif; ?>
        </div>
      <?php else: ?>
        <div class="pempty">
          <span class="pempty__art" aria-hidden="true"><svg><use href="#emblem"/></svg></span>
          <p><b>Tin tức của Viện sẽ hiện ở đây</b>Hoạt động, hội thảo và kết quả nghiên cứu mới nhất của Viện.</p>
        </div>
      <?php endif; ?>
    </div>

    <div class="panel">
      <?php panel_head('i-sun', 'Thông báo mới', $notices ? url('tin-tuc/') : ''); ?>
      <?php if ($notices): ?>
        <ul class="notes">
          <?php foreach ($notices as $p): ?>
          <li>
            <svg class="ic"><use href="#i-sun"/></svg>
            <div><a href="<?= e(post_url($p)) ?>"><?= e($p['title']) ?></a><small><?= fmt_date($p['published_at']) ?></small></div>
          </li>
          <?php endforeach; ?>
        </ul>
      <?php else: ?>
        <p class="pnote">Hiện chưa có thông báo mới. Lịch hội thảo, khóa đào tạo và lời mời hợp tác của Viện sẽ được đăng tại đây.</p>
      <?php endif; ?>
    </div>

    <div class="panel">
      <?php panel_head('i-flask', 'Lĩnh vực nghiên cứu', '', 'nghien-cuu'); ?>
      <ul class="fields">
        <?php foreach ([
          ['i-photon', 'Công nghệ Quang Sinh', 'Hạt ánh sáng sinh học (biophoton)'],
          ['i-sprout', 'Vi chất thực vật', 'Nhựa sống của thực vật'],
          ['i-wave', 'Học thuyết năng lượng', 'Tần số, sóng và sự cân bằng'],
          ['i-teach', 'Đào tạo & chuyển giao', 'Đóng gói và hướng dẫn công nghệ'],
        ] as [$ic, $t, $s]): ?>
        <li>
          <svg class="ic"><use href="#<?= $ic ?>"/></svg>
          <span><b><?= e($t) ?></b><small><?= e($s) ?></small></span>
        </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
</section>

<!-- BA KHỐI NỔI BẬT -->
<section class="promo" aria-label="Hướng hợp tác">
  <div class="wrap promo__grid">
    <?php foreach ([
      ['g', 'Hợp tác nghiên cứu', 'Cùng Viện thực hiện đề tài khoa học xanh', 'Gửi đề xuất', 'i-network', 'Hợp tác nghiên cứu'],
      ['t', 'Chuyển giao công nghệ', 'Nhận giải pháp kèm hướng dẫn triển khai', 'Tìm hiểu', 'i-teach', 'Chuyển giao công nghệ'],
      ['y', 'Đầu tư phát triển', 'Đồng hành cùng công nghệ xanh, bền vững', 'Liên hệ ngay', 'i-leaf', 'Đầu tư'],
    ] as [$c, $t, $d, $btn, $ic, $topic]): ?>
    <a class="promo__card promo__card--<?= $c ?>" href="<?= e($home) ?>#hop-tac" data-topic="<?= e($topic) ?>">
      <span class="promo__txt">
        <b><?= e($t) ?></b>
        <span><?= e($d) ?></span>
        <span class="promo__btn"><?= e($btn) ?><svg class="ic"><use href="#i-arrow"/></svg></span>
      </span>
      <span class="promo__art" aria-hidden="true"><svg class="ic"><use href="#<?= $ic ?>"/></svg></span>
    </a>
    <?php endforeach; ?>
  </div>
</section>

<!-- GIỚI THIỆU -->
<section class="psec" id="gioi-thieu">
  <div class="wrap">
    <div class="panel panel--wide">
      <?php panel_head('i-book', 'Giới thiệu Viện'); ?>
      <div class="intro">
        <figure class="intro__img" aria-hidden="true"><svg><use href="#emblem"/></svg><figcaption><b>IART-SI</b>Viện Công nghệ xanh Argon</figcaption></figure>
        <div class="intro__text">
          <p class="intro__lead">Viện là người nắm giữ <b>mật mã năng lượng của tự nhiên</b>: dùng trí tuệ để khai phá khoa học, dùng trái tim nhân văn để chữa lành con người, và dùng tinh thần rộng mở để lan tỏa sắc xanh.</p>
          <p>Chúng tôi không chạy theo trào lưu bề nổi. Khi giải quyết một vấn đề, Viện không nhìn ở phần ngọn hay triệu chứng bên ngoài, mà tìm về bản chất cốt lõi: tần số, sóng và sự cân bằng năng lượng.</p>
          <ul class="three">
            <li><svg class="ic"><use href="#i-book"/></svg><span><b>Nhà Bác Học</b>Chiều sâu tri thức</span></li>
            <li><svg class="ic"><use href="#i-compass"/></svg><span><b>Kẻ Tiên Phong</b>Tư duy đột phá</span></li>
            <li><svg class="ic"><use href="#i-heart"/></svg><span><b>Người Chữa Lành</b>Trái tim nhân văn</span></li>
          </ul>
        </div>
      </div>
      <div class="acro">
        <p class="acro__head">Ý nghĩa tên gọi <b>ARGON</b></p>
        <ul class="acro__row">
          <?php foreach ([
            ['A', 'Nông nghiệp', 'Agriculture'],
            ['R', 'Nghiên cứu · Tái tạo', 'Research · Renewable'],
            ['G', 'Xanh, thân thiện môi trường', 'Green'],
            ['O', 'Hữu cơ · Tổ chức', 'Organic · Organization'],
            ['N', 'Mạng lưới · Tự nhiên · Net zero', 'Network · Natural · Net zero'],
          ] as [$l, $vi, $en]): ?>
          <li><span class="acro__l"><?= $l ?></span><b><?= e($vi) ?></b><small><?= e($en) ?></small></li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>
  </div>
</section>

<!-- GIÁ TRỊ + HỆ SINH THÁI -->
<section class="psec">
  <div class="wrap duo2">
    <div class="panel">
      <?php panel_head('i-heart', 'Giá trị của Viện'); ?>
      <ul class="fields fields--values">
        <?php foreach ([
          ['i-compass', 'Tiên phong', 'Dấn thân vào những vùng đất khoa học mới, không thỏa hiệp với sự hời hợt.'],
          ['i-heart', 'Chân thành', 'Mục đích là nâng đỡ chất lượng sống của cộng đồng và môi trường.'],
          ['i-balance', 'Cân bằng', 'Tìm về bản chất: tần số, sóng và sự cân bằng năng lượng.'],
          ['i-lotus', 'An lành', 'Dịu lành, gần gũi với tự nhiên và con người.'],
        ] as [$ic, $t, $d]): ?>
        <li><svg class="ic"><use href="#<?= $ic ?>"/></svg><span><b><?= e($t) ?></b><small><?= e($d) ?></small></span></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <div class="panel" id="he-sinh-thai">
      <?php panel_head('i-leaf', 'Hệ sinh thái'); ?>
      <ol class="steps">
        <li class="is-here"><span class="steps__no">1</span><span><b>Triết lý dinh dưỡng</b>Viện nghiên cứu IART-SI<em>Viện đang ở đây</em></span></li>
        <li><span class="steps__no">2</span><span><b>R&amp;D — Sản xuất</b>Công ty CP Dinh dưỡng Y học Plant Based</span></li>
        <li><span class="steps__no">3</span><span><b>Cộng đồng khỏe mạnh</b>Công ty Phúc Việt</span></li>
      </ol>
      <a class="btn btn--line steps__btn" href="https://phucbinhholding.com" target="_blank" rel="noopener">Website Phúc Bình Holding<svg class="ic"><use href="#i-arrow"/></svg></a>
    </div>
  </div>
</section>

<!-- LIÊN HỆ HỢP TÁC -->
<section class="psec psec--last" id="hop-tac">
  <div class="wrap">
    <div class="panel panel--wide">
      <?php panel_head('i-network', 'Liên hệ hợp tác'); ?>
      <div class="contact">
        <div class="contact__copy">
          <p>Viện chào đón đối tác và nhà đầu tư quốc tế, cơ quan quản lý, giới khoa học và doanh nghiệp cùng chung tầm nhìn phát triển bền vững.</p>
          <p class="contact__en">We welcome international partners, investors and researchers who share our vision of sustainable, nature-aligned science.</p>
          <ul class="clist">
            <li><svg class="ic"><use href="#i-pin"/></svg><span><small>Địa chỉ / Address</small>Đang cập nhật</span></li>
            <li><svg class="ic"><use href="#i-phone"/></svg><span><small>Điện thoại / Phone</small>Đang cập nhật</span></li>
            <li><svg class="ic"><use href="#i-mail"/></svg><span><small>Email</small>Đang cập nhật</span></li>
          </ul>
        </div>
        <form class="form" method="post" action="<?= e(url('lien-he.php')) ?>">
          <?= csrf_field() ?>
          <p class="form__title">Gửi lời nhắn cho Viện</p>
          <?php if ($sent): ?><p class="form-alert ok"><svg class="ic"><use href="#i-check"/></svg>Viện đã nhận được lời nhắn và sẽ phản hồi qua email của quý vị.</p><?php endif; ?>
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
          <button class="btn btn--full" type="submit">Gửi lời nhắn<svg class="ic"><use href="#i-arrow"/></svg></button>
        </form>
      </div>
    </div>
  </div>
</section>

<?php
$desc  = $page['description'] ?? cfg('description');
$ogimg = !empty($page['image']) ? media($page['image']) : (cfg('og_image') ? url(cfg('og_image')) : '');
if ($ogimg && !preg_match('#^https?://#', $ogimg) && isset($_SERVER['HTTP_HOST'])) {
    $ogimg = ((!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://') . $_SERVER['HTTP_HOST'] . $ogimg;
}
$isHome = !empty($isHome);
$home = url('/');
$nav = [
    'gioi-thieu'   => 'Giới thiệu',
    'nghien-cuu'   => 'Nghiên cứu',
    'he-sinh-thai' => 'Hệ sinh thái',
];
$newsOn = !empty($navActive) && $navActive === 'news';
?><!doctype html>
<html lang="vi">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e(!empty($page['title']) ? $page['title'] . ' — ' . cfg('site_name') : cfg('site_name') . ' — ' . cfg('tagline')) ?></title>
<meta name="description" content="<?= e($desc) ?>">
<meta name="theme-color" content="#0B6B3A">
<meta property="og:type" content="<?= isset($post) ? 'article' : 'website' ?>">
<meta property="og:title" content="<?= e($page['title'] ?? cfg('site_name') . ' — ' . cfg('tagline')) ?>">
<meta property="og:description" content="<?= e($desc) ?>">
<?php if ($ogimg): ?><meta property="og:image" content="<?= e($ogimg) ?>"><?php endif; ?>
<link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='7' fill='%231F5A3A'/%3E%3Ccircle cx='16' cy='12' r='4.2' fill='%23E2B04A'/%3E%3Cpath d='M16 26v-9M16 21c-3.6 0-5.6-2.2-5.6-5.6 3.6 0 5.6 2 5.6 5.6zM16 19.5c0-3.3 2-5.3 5.6-5.3 0 3.3-2 5.3-5.6 5.3z' fill='%2387C06F'/%3E%3C/svg%3E">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@600;700&family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= e(asset('assets/styles.css')) ?>">
<link rel="stylesheet" href="<?= e(asset('assets/portal.css')) ?>">
<script>document.documentElement.classList.add('js')</script>
</head>
<body class="portal <?= $isHome ? 'is-home' : 'is-inner' ?>">
<?php require theme('icons.php'); ?>
<svg width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false">
  <defs>
    <radialGradient id="sunG" cx=".4" cy=".35" r=".7"><stop offset="0" stop-color="#FBE3A0"/><stop offset=".6" stop-color="#E7B54E"/><stop offset="1" stop-color="#C8902B"/></radialGradient>
    <linearGradient id="leafG" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#9FD083"/><stop offset="1" stop-color="#2E6B45"/></linearGradient>
    <symbol id="emblem" viewBox="0 0 120 120">
      <circle cx="60" cy="60" r="57" fill="none" stroke="currentColor" stroke-opacity=".3" stroke-width="1"/>
      <circle cx="60" cy="60" r="47" fill="none" stroke="#D9A537" stroke-opacity=".7" stroke-width="1" stroke-dasharray="1.5 4"/>
      <circle cx="60" cy="43" r="14" fill="url(#sunG)"/>
      <path d="M60 97V62" stroke="#2E6B45" stroke-width="2.6" stroke-linecap="round"/>
      <path d="M60 76c-13.5 0-21.5-8.5-21.5-21.5 13.5 0 21.5 8 21.5 21.5z" fill="url(#leafG)"/>
      <path d="M60 70c0-12.5 7.8-20.5 21.5-20.5 0 12.5-7.8 20.5-21.5 20.5z" fill="url(#leafG)"/>
      <path d="M30 97c10-5 20-5 30 0s20 5 30 0" fill="none" stroke="#D9A537" stroke-width="1.8" stroke-linecap="round"/>
    </symbol>
  </defs>
</svg>
<a class="skip" href="#main">Bỏ qua menu</a>

<div class="ptop">
  <div class="wrap ptop__in">
    <p><svg class="ic"><use href="#i-sun"/></svg>Chào mừng quý vị đến với Cổng thông tin Viện Công nghệ xanh Argon (IART-SI)</p>
    <nav class="ptop__links" aria-label="Liên kết nhanh">
      <a href="<?= e(url('tin-tuc/')) ?>"><svg class="ic"><use href="#i-book"/></svg>Tin tức</a>
      <a href="<?= e($home) ?>#hop-tac"><svg class="ic"><use href="#i-mail"/></svg>Liên hệ</a>
      <span><svg class="ic"><use href="#i-globe"/></svg>Tiếng Việt · English</span>
    </nav>
  </div>
</div>

<header class="phdr" id="top">
  <div class="wrap phdr__in">
    <a class="plogo" href="<?= e($home) ?>" aria-label="IART-SI — Viện Công nghệ xanh Argon — Trang chủ">
      <svg class="plogo__mark" aria-hidden="true"><use href="#emblem"/></svg>
      <span class="plogo__txt"><small>Viện nghiên cứu IART-SI</small><b>Viện Công nghệ xanh Argon</b></span>
    </a>
    <nav class="pnav" aria-label="Menu chính">
      <a href="<?= e($home) ?>" class="<?= $isHome ? 'is-on' : '' ?>">Trang chủ</a>
      <?php foreach ($nav as $id => $label): ?>
        <a href="<?= e($home) ?>#<?= $id ?>"><?= $label ?></a>
      <?php endforeach; ?>
      <a href="<?= e(url('tin-tuc/')) ?>" class="<?= $newsOn ? 'is-on' : '' ?>">Tin tức</a>
    </nav>
    <a class="btn pcta" href="<?= e($home) ?>#hop-tac"><svg class="ic"><use href="#i-network"/></svg>Liên hệ hợp tác</a>
    <button class="burger" aria-label="Mở menu" aria-expanded="false" aria-controls="mnav"><span></span><span></span><span></span></button>
  </div>
</header>

<div class="mnav" id="mnav" hidden>
  <nav>
    <a href="<?= e($home) ?>">Trang chủ</a>
    <?php foreach ($nav as $id => $label): ?>
      <a href="<?= e($home) ?>#<?= $id ?>"><?= $label ?></a>
    <?php endforeach; ?>
    <a href="<?= e(url('tin-tuc/')) ?>">Tin tức</a>
    <a href="<?= e($home) ?>#hop-tac">Liên hệ hợp tác</a>
  </nav>
</div>

<main id="main">

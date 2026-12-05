<?php
$desc  = $page['description'] ?? cfg('description');
$ogimg = !empty($page['image']) ? media($page['image']) : (cfg('og_image') ? url(cfg('og_image')) : '');
if ($ogimg && !preg_match('#^https?://#', $ogimg) && isset($_SERVER['HTTP_HOST'])) {
    $ogimg = ((!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://') . $_SERVER['HTTP_HOST'] . $ogimg;
}
$isHome = !empty($isHome);
$nav = [
    've-vien'    => 'Về Viện',
    'argon'      => 'ARGON',
    'nghien-cuu' => 'Nghiên cứu',
    'tinh-than'  => 'Tinh thần',
];
?><!doctype html>
<html lang="vi">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e(!empty($page['title']) ? $page['title'] . ' — ' . cfg('site_name') : cfg('site_name') . ' — ' . cfg('tagline')) ?></title>
<meta name="description" content="<?= e($desc) ?>">
<meta name="theme-color" content="#F6F5F0">
<meta property="og:type" content="<?= isset($post) ? 'article' : 'website' ?>">
<meta property="og:title" content="<?= e($page['title'] ?? cfg('site_name') . ' — ' . cfg('tagline')) ?>">
<meta property="og:description" content="<?= e($desc) ?>">
<?php if ($ogimg): ?><meta property="og:image" content="<?= e($ogimg) ?>"><?php endif; ?>
<link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='7' fill='%2314281D'/%3E%3Ccircle cx='16' cy='12' r='4.2' fill='%23E2B04A'/%3E%3Cpath d='M16 26v-9M16 21c-3.6 0-5.6-2.2-5.6-5.6 3.6 0 5.6 2 5.6 5.6zM16 19.5c0-3.3 2-5.3 5.6-5.3 0 3.3-2 5.3-5.6 5.3z' fill='%2387C06F'/%3E%3C/svg%3E">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;1,300;1,400;1,500&family=Be+Vietnam+Pro:wght@300;400;500;600&family=IBM+Plex+Mono:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= e(asset('assets/styles.css')) ?>">
<script>document.documentElement.classList.add('js')</script>
</head>
<body class="<?= $isHome ? 'is-home' : 'is-inner' ?>">
<?php require __DIR__ . '/icons.php'; ?>
<svg width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false">
  <defs>
    <radialGradient id="sunG" cx=".4" cy=".35" r=".7"><stop offset="0" stop-color="#FBE3A0"/><stop offset=".6" stop-color="#E7B54E"/><stop offset="1" stop-color="#C8902B"/></radialGradient>
    <linearGradient id="leafG" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#9FD083"/><stop offset="1" stop-color="#2E6B45"/></linearGradient>
    <symbol id="emblem" viewBox="0 0 120 120">
      <circle cx="60" cy="60" r="57" fill="none" stroke="currentColor" stroke-opacity=".25" stroke-width=".8"/>
      <circle cx="60" cy="60" r="47" fill="none" stroke="#D9A537" stroke-opacity=".6" stroke-width=".8" stroke-dasharray="1.5 4"/>
      <circle cx="60" cy="43" r="14" fill="url(#sunG)"/>
      <path d="M60 97V62" stroke="#2E6B45" stroke-width="2.6" stroke-linecap="round"/>
      <path d="M60 76c-13.5 0-21.5-8.5-21.5-21.5 13.5 0 21.5 8 21.5 21.5z" fill="url(#leafG)"/>
      <path d="M60 70c0-12.5 7.8-20.5 21.5-20.5 0 12.5-7.8 20.5-21.5 20.5z" fill="url(#leafG)"/>
      <path d="M30 97c10-5 20-5 30 0s20 5 30 0" fill="none" stroke="#D9A537" stroke-width="1.8" stroke-linecap="round"/>
    </symbol>
  </defs>
</svg>
<a class="skip" href="#main">Bỏ qua menu</a>

<header class="hdr" id="top">
  <div class="wrap hdr__in">
    <a class="logo" href="<?= e(url('/')) ?>" aria-label="IART-SI — Viện Công nghệ xanh Argon — Trang chủ">
      <span class="logo__el" aria-hidden="true"><small>18</small><b>Ar</b></span>
      <span class="logo__txt"><b>IART-SI</b><small>Viện Công nghệ xanh Argon</small></span>
    </a>
    <nav class="hdr__nav" aria-label="Menu chính">
      <?php foreach ($nav as $id => $label): ?>
        <a href="<?= e(url('/')) ?>#<?= $id ?>"><?= $label ?></a>
      <?php endforeach; ?>
      <a href="<?= e(url('tin-tuc/')) ?>" class="<?= !empty($navActive) && $navActive === 'news' ? 'is-on' : '' ?>">Tin tức</a>
    </nav>
    <a class="btn btn--sm hdr__cta" href="<?= e(url('/')) ?>#hop-tac">Hợp tác<svg class="ic"><use href="#i-arrow"/></svg></a>
    <button class="burger" aria-label="Mở menu" aria-expanded="false" aria-controls="mnav"><span></span><span></span></button>
  </div>
</header>

<div class="mnav" id="mnav" hidden>
  <nav>
    <?php $i = 1; foreach ($nav as $id => $label): ?>
      <a href="<?= e(url('/')) ?>#<?= $id ?>"><small>0<?= $i++ ?></small><?= $label ?></a>
    <?php endforeach; ?>
    <a href="<?= e(url('tin-tuc/')) ?>"><small>0<?= $i++ ?></small>Tin tức</a>
    <a href="<?= e(url('/')) ?>#hop-tac"><small>0<?= $i ?></small>Hợp tác</a>
  </nav>
  <p>Viện Công nghệ xanh Argon</p>
</div>

<main id="main">

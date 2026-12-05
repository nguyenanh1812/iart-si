<!doctype html>
<html lang="vi">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e(isset($page['title']) && $page['title'] ? $page['title'] . ' — ' . cfg('site_name') : cfg('site_name') . ' — ' . cfg('tagline')) ?></title>
<?php $desc = $page['description'] ?? cfg('description'); $ogimg = !empty($page['image']) ? media($page['image']) : url(cfg('og_image', '')); ?>
<meta name="description" content="<?= e($desc) ?>">
<meta property="og:type" content="<?= isset($post) ? 'article' : 'website' ?>">
<meta property="og:title" content="<?= e($page['title'] ?? cfg('site_name')) ?>">
<meta property="og:description" content="<?= e($desc) ?>">
<?php if ($ogimg && $ogimg !== url('')): ?><meta property="og:image" content="<?= e((isset($_SERVER['HTTP_HOST']) && !preg_match('#^https?://#', $ogimg) ? (empty($_SERVER['HTTPS']) ? 'http://' : 'https://') . $_SERVER['HTTP_HOST'] : '') . $ogimg) ?>"><?php endif; ?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@300;400;500;600&family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= e(asset('assets/styles.css')) ?>">
<script>document.documentElement.classList.add('js')</script>
</head>
<body>

<header class="nav" id="top">
  <div class="wrap nav__in">
    <a class="brand" href="<?= e(url('/')) ?>" aria-label="IART-SI — Viện Công nghệ xanh Argon">
      <svg class="emblem emblem--sm" viewBox="0 0 120 120" aria-hidden="true"><use href="#emblem"/></svg>
      <span><b>IART-SI</b><small>Viện Công nghệ xanh Argon</small></span>
    </a>
    <button class="nav__toggle" aria-label="Mở menu" aria-expanded="false"><span></span><span></span></button>
    <nav class="nav__links">
      <a href="<?= e(url('/')) ?>#ve-vien">Về Viện</a>
      <a href="<?= e(url('/')) ?>#argon">ARGON</a>
      <a href="<?= e(url('/')) ?>#nghien-cuu">Nghiên cứu</a>
      <a href="<?= e(url('/')) ?>#tinh-cach">Tinh thần</a>
      <a href="<?= e(url('tin-tuc/')) ?>">Tin tức</a>
      <a href="<?= e(url('/')) ?>#hop-tac" class="btn btn--sm">Hợp tác</a>
    </nav>
  </div>
</header>

<!-- Emblem dùng chung -->
<svg width="0" height="0" style="position:absolute" aria-hidden="true">
  <defs>
    <radialGradient id="sunG" cx="50%" cy="45%" r="55%">
      <stop offset="0" stop-color="#fff4cf"/><stop offset=".55" stop-color="#f2c25b"/><stop offset="1" stop-color="#d9962a"/>
    </radialGradient>
    <linearGradient id="leafG" x1="0" y1="1" x2="1" y2="0">
      <stop offset="0" stop-color="#2f7d45"/><stop offset="1" stop-color="#7cc26b"/>
    </linearGradient>
    <symbol id="emblem" viewBox="0 0 120 120">
      <circle cx="60" cy="60" r="56" fill="none" stroke="#3f8f55" stroke-opacity=".35" stroke-width="1"/>
      <circle cx="60" cy="60" r="46" fill="none" stroke="#e0a83c" stroke-opacity=".5" stroke-width="1" stroke-dasharray="2 4"/>
      <circle cx="60" cy="44" r="15" fill="url(#sunG)"/>
      <path d="M60 98V62" stroke="#2f7d45" stroke-width="3" stroke-linecap="round"/>
      <path d="M60 76c-14 0-22-9-22-22 14 0 22 8 22 22z" fill="url(#leafG)"/>
      <path d="M60 70c0-13 8-21 22-21 0 13-8 21-22 21z" fill="url(#leafG)"/>
      <path d="M30 98c10-5 20-5 30 0s20 5 30 0" fill="none" stroke="#e0a83c" stroke-width="2" stroke-linecap="round"/>
    </symbol>
  </defs>
</svg>

<main>

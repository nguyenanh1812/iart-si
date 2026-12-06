<?php
require __DIR__ . '/app/bootstrap.php';
$isHome = true;
$page = ['title' => null, 'description' => cfg('description')];
$latest = published_posts(3);
$sent = flash('contact_ok');
$err  = flash('contact_err');
require theme('header.php');
require theme('home.php');
require theme('footer.php');

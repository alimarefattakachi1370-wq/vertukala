<?php require_once __DIR__.'/db.php';$n=array_sum($_SESSION['cart']??[]);?>
<!doctype html><html lang="fa" dir="rtl"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?=e($title??S('site_name'))?></title>
<link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;700&display=swap" rel="stylesheet">
<link rel="icon" href="/assets/logo.png"><link rel="stylesheet" href="/assets/style.css"><link rel="stylesheet" href="/assets/theme3d.css?v=<?=@filemtime(__DIR__."/../assets/theme3d.css")?>"></head><body>
<div class="top"><div class="w"><a class="logo" href="/"><img src="/assets/logo.png" alt=""><span><b><?=e(S('site_name'))?></b><small><?=e(S('slogan'))?></small></span></a>
<form class="search" action="/"><input name="q" placeholder="جستجوی محصول..." value="<?=e($_GET['q']??'')?>"><button>🔍</button></form>
<a class="cartb" href="/cart.php">🛒 سبد خرید <span><?=$n?></span></a></div></div>
<nav class="nav"><div class="w"><a href="/">صفحه اصلی</a><a href="/#products">محصولات</a><a href="tel:<?=e(S('phone'))?>">تماس: <?=e(S('phone'))?></a></div></nav>

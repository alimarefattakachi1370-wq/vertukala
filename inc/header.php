<?php require_once __DIR__.'/db.php';$n=array_sum($_SESSION['cart']??[]);?>
<!doctype html><html lang="fa" dir="rtl"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<?php $T=isset($title)?$title.' | '.S('site_name'):S('site_name').' — '.S('slogan');$d=mb_substr($desc??(S('slogan').' — '.S('site_name').' | خرید آنلاین با بهترین قیمت'),0,160);$cn=SITE_URL.($canon??parse_url($_SERVER['REQUEST_URI']??'/',PHP_URL_PATH));$og=$ogimg??SITE_URL.'/assets/logo.png';?>
<title><?=e($T)?></title><meta name="description" content="<?=e($d)?>"><link rel="canonical" href="<?=e($cn)?>">
<?php if(!empty($noindex))echo '<meta name="robots" content="noindex,follow">';?>
<meta property="og:type" content="website"><meta property="og:locale" content="fa_IR"><meta property="og:site_name" content="<?=e(S('site_name'))?>"><meta property="og:title" content="<?=e($T)?>"><meta property="og:description" content="<?=e($d)?>"><meta property="og:url" content="<?=e($cn)?>"><meta property="og:image" content="<?=e($og)?>"><meta name="twitter:card" content="summary_large_image"><meta name="theme-color" content="#e53935">
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<?php $ld=$jsonld??['@context'=>'https://schema.org','@graph'=>[['@type'=>'Organization','name'=>S('site_name'),'url'=>SITE_URL,'logo'=>SITE_URL.'/assets/logo.png'],['@type'=>'WebSite','name'=>S('site_name'),'url'=>SITE_URL,'inLanguage'=>'fa-IR','potentialAction'=>['@type'=>'SearchAction','target'=>SITE_URL.'/?q={q}','query-input'=>'required name=q']]]];echo '<script type="application/ld+json">'.json_encode($ld,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_HEX_TAG).'</script>';?>
<link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;700&display=swap" rel="stylesheet">
<link rel="icon" href="/assets/logo.png"><link rel="stylesheet" href="/assets/style.css"><link rel="stylesheet" href="/assets/theme3d.css?v=<?=@filemtime(__DIR__."/../assets/theme3d.css")?>"></head><body>
<div class="top"><div class="w"><a class="logo" href="/"><img src="/assets/logo.png" alt=""><span><b><?=e(S('site_name'))?></b><small><?=e(S('slogan'))?></small></span></a>
<form class="search" action="/"><input name="q" placeholder="جستجوی محصول..." value="<?=e($_GET['q']??'')?>"><button>🔍</button></form>
<a class="cartb" href="/cart.php">🛒 سبد خرید <span><?=$n?></span></a></div></div>
<nav class="nav"><div class="w"><a href="/">صفحه اصلی</a><a href="/#products">محصولات</a><a href="tel:<?=e(S('phone'))?>">تماس: <?=e(S('phone'))?></a></div></nav>

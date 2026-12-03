<?php require 'inc/db.php';
$s=$db->prepare("SELECT * FROM products WHERE id=?");$s->execute([(int)($_GET['id']??0)]);$p=$s->fetch();
if(!$p){http_response_code(404);die('محصول یافت نشد');}
if(strpos($_SERVER['REQUEST_URI'],'product.php')!==false){header('Location: '.purl($p),true,301);exit;}
$title=$p['title'];$desc=mb_substr(strip_tags($p['descr']?:$p['title']),0,160);$canon=purl($p);$ogimg=$p['image']?SITE_URL.'/uploads/'.rawurlencode($p['image']):SITE_URL.'/assets/logo.png';
$jsonld=['@context'=>'https://schema.org','@type'=>'Product','name'=>$p['title'],'description'=>mb_substr(strip_tags($p['descr']?:$p['title']),0,300),'image'=>[$ogimg],'offers'=>['@type'=>'Offer','priceCurrency'=>'IRR','price'=>(string)($p['price']*10),'availability'=>'https://schema.org/InStock','url'=>SITE_URL.purl($p)]];
require 'inc/header.php';?>
<div class="w pd"><img src="<?=img($p['image'])?>" alt="<?=e($p['title'])?>" width="420" height="420"><div><h1><?=e($p['title'])?></h1>
<?php if($p['old_price']>$p['price']):?><s><?=money($p['old_price'])?></s><?php endif;?><h2><?=money($p['price'])?></h2>
<p><?=nl2br(e($p['descr']))?></p>
<form method="post" action="/cart.php"><?=csrf()?><input type="hidden" name="add" value="<?=$p['id']?>"><button class="btn">افزودن به سبد خرید</button></form></div></div>
<?php require 'inc/footer.php';

<?php require 'inc/db.php';
$s=$db->prepare("SELECT * FROM products WHERE id=?");$s->execute([(int)($_GET['id']??0)]);$p=$s->fetch();
if(!$p){http_response_code(404);die('محصول یافت نشد');}
if(strpos($_SERVER['REQUEST_URI'],'product.php')!==false){header('Location: '.purl($p),true,301);exit;}
$title=$p['title'];$desc=mb_substr(strip_tags($p['descr']?:$p['title']),0,160);$canon=purl($p);$ogimg=$p['image']?SITE_URL.'/uploads/'.rawurlencode($p['image']):SITE_URL.'/assets/logo.png';
$jsonld=['@context'=>'https://schema.org','@type'=>'Product','name'=>$p['title'],'description'=>mb_substr(strip_tags($p['descr']?:$p['title']),0,300),'image'=>[$ogimg],'offers'=>['@type'=>'Offer','priceCurrency'=>'IRR','price'=>(string)($p['price']*10),'availability'=>'https://schema.org/InStock','url'=>SITE_URL.purl($p)]];
require 'inc/header.php';
$c=$db->prepare("SELECT * FROM categories WHERE id=?");$c->execute([$p['cat']]);$cat=$c->fetch();
$r=$db->prepare("SELECT * FROM products WHERE cat=? AND id<>? ORDER BY id DESC LIMIT 4");$r->execute([$p['cat'],$p['id']]);$rel=$r->fetchAll();
$has=$p['old_price']>$p['price'];$off=$has?round(100-$p['price']*100/$p['old_price']):0;?>
<div class="w">
<div class="crumb"><a href="/">🏠 خانه</a> ‹ <?php if($cat):?><a href="/?cat=<?=$cat['id']?>#products"><?=e($cat['icon'].' '.$cat['name'])?></a> ‹ <?php endif;?><span><?=e($p['title'])?></span></div>
<div class="pdx">
 <div class="pimg"><img src="<?=img($p['image'])?>" alt="<?=e($p['title'])?>" width="520" height="520"><?php if($off)echo '<em>٪'.$off.' تخفیف</em>';?></div>
 <div class="pinfo">
  <?php if($cat)echo '<span class="tag">'.e($cat['icon'].' '.$cat['name']).'</span>';?>
  <h1><?=e($p['title'])?></h1>
  <div class="pricebox">
   <div class="plabel"><span class="pi">💰</span><div><small>قیمت محصول</small><b><?=money($p['price'])?></b></div></div>
   <?php if($has):?><div class="oldp"><s><?=money($p['old_price'])?></s><span class="save">🏷️ <?=money($p['old_price']-$p['price'])?> صرفه‌جویی</span></div><?php endif;?>
  </div>
  <div class="trust"><span>🚚 ارسال سریع</span><span>✅ ضمانت اصالت</span><span>↩️ بازگشت کالا</span><span>💳 پرداخت امن</span></div>
  <form method="post" action="/cart.php"><?=csrf()?><input type="hidden" name="add" value="<?=$p['id']?>"><button class="b3 add big">🛒 افزودن به سبد خرید</button></form>
  <a class="b3 inf big" href="/#products">← ادامه خرید</a>
 </div>
</div>
<div class="dbox"><h2><span>📝</span> توضیحات محصول</h2><div class="dtxt"><?=$p['descr']?nl2br(e($p['descr'])):'برای این محصول هنوز توضیحاتی ثبت نشده است.'?></div></div>
<?php if($rel):?><h2 class="ttl">محصولات مشابه</h2><div class="grid"><?php foreach($rel as $x)card($x);?></div><?php endif;?>
</div>
<?php require 'inc/footer.php';

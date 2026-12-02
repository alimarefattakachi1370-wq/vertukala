<?php require 'inc/header.php';
$cats=$db->query("SELECT * FROM categories")->fetchAll();
$w=[];$a=[];
if(!empty($_GET['cat'])){$w[]='cat=?';$a[]=(int)$_GET['cat'];}
if(!empty($_GET['q'])){$w[]='title LIKE ?';$a[]='%'.$_GET['q'].'%';}
$s=$db->prepare("SELECT * FROM products".($w?' WHERE '.implode(' AND ',$w):'')." ORDER BY id DESC");$s->execute($a);$ps=$s->fetchAll();?>
<div class="w"><div class="circles"><?php foreach($cats as $c):?><a href="/?cat=<?=$c['id']?>"><i><?=e($c['icon'])?></i><?=e($c['name'])?></a><?php endforeach;?></div></div>
<section class="hero"><div class="w"><div><h1><?=e(S('hero_title'))?></h1><p><?=e(S('hero_text'))?></p><a class="btn" href="#products">مشاهده محصولات</a></div><div class="orb">🎮</div></div></section>
<div class="w feats"><span>🚚 ارسال سریع</span><span>🎧 پشتیبانی</span><span>✅ ضمانت اصالت</span><span>💳 پرداخت امن</span><span>↩️ بازگشت کالا</span></div>
<div class="w" id="products"><h2 class="ttl">محصولات</h2>
<div class="grid"><?php foreach($ps as $p):?>
<a class="card" href="/product.php?id=<?=$p['id']?>"><img src="<?=img($p['image'])?>" alt=""><h3><?=e($p['title'])?></h3>
<?php if($p['old_price']>$p['price']):?><s><?=money($p['old_price'])?></s><em>٪<?=round(100-$p['price']*100/$p['old_price'])?></em><?php endif;?><b><?=money($p['price'])?></b></a>
<?php endforeach; if(!$ps)echo '<p>محصولی یافت نشد. از پنل مدیریت محصول اضافه کنید.</p>';?></div></div>
<?php require 'inc/footer.php';

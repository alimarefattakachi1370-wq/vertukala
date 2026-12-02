<?php require 'inc/db.php';
$s=$db->prepare("SELECT * FROM products WHERE id=?");$s->execute([(int)($_GET['id']??0)]);$p=$s->fetch();
if(!$p){http_response_code(404);die('محصول یافت نشد');}
$title=$p['title'];require 'inc/header.php';?>
<div class="w pd"><img src="<?=img($p['image'])?>" alt=""><div><h1><?=e($p['title'])?></h1>
<?php if($p['old_price']>$p['price']):?><s><?=money($p['old_price'])?></s><?php endif;?><h2><?=money($p['price'])?></h2>
<p><?=nl2br(e($p['descr']))?></p>
<form method="post" action="/cart.php"><?=csrf()?><input type="hidden" name="add" value="<?=$p['id']?>"><button class="btn">افزودن به سبد خرید</button></form></div></div>
<?php require 'inc/footer.php';

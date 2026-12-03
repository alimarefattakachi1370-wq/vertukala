<?php require 'inc/db.php';
$c=&$_SESSION['cart'];$c=$c??[];$msg='';
if($_POST){chk();
 if(isset($_POST['add'])){$id=(int)$_POST['add'];$c[$id]=min(10,($c[$id]??0)+1);header('Location: /cart.php');exit;}
 if(isset($_POST['del'])){unset($c[(int)$_POST['del']]);header('Location: /cart.php');exit;}
 if(isset($_POST['name'])&&$c&&empty($_POST['website'])&&time()-($_SESSION['lo']??0)>30&&preg_match('/^09[0-9]{9}$/',$_POST['phone']??'')){
  $items=[];$t=0;
  foreach($c as $id=>$q){$r=$db->prepare("SELECT * FROM products WHERE id=?");$r->execute([$id]);if($p=$r->fetch()){$items[]=['id'=>$id,'title'=>$p['title'],'qty'=>$q,'price'=>$p['price'],'sup'=>$p['supplier_url']];$t+=$p['price']*$q;}}
  $db->prepare("INSERT INTO orders(name,phone,address,items,total,created) VALUES(?,?,?,?,?,?)")->execute([mb_substr(trim($_POST['name']),0,100),mb_substr(trim($_POST['phone']),0,20),mb_substr(trim($_POST['address']),0,500),json_encode($items,JSON_UNESCAPED_UNICODE),$t,date('Y-m-d H:i')]);
  $id=$db->lastInsertId();$c=[];$_SESSION['lo']=time();$msg="سفارش شما با شماره $id ثبت شد. به‌زودی با شما تماس می‌گیریم.";}
}
$title='سبد خرید';$noindex=true;require 'inc/header.php';$t=0;?>
<div class="w"><h2 class="ttl">سبد خرید</h2>
<?php if($msg)echo '<div class="ok">'.e($msg).'</div>';
if(!$c&&!$msg)echo '<p>سبد خرید خالی است.</p>';
if($c):?><table class="tb"><?php foreach($c as $id=>$q){$r=$db->prepare("SELECT * FROM products WHERE id=?");$r->execute([$id]);$p=$r->fetch();if(!$p)continue;$t+=$p['price']*$q;?>
<tr><td><?=e($p['title'])?></td><td>× <?=$q?></td><td><?=money($p['price']*$q)?></td><td><form method="post"><?=csrf()?><button name="del" value="<?=$id?>">حذف</button></form></td></tr><?php }?></table>
<h3>جمع کل: <?=money($t)?></h3>
<form method="post" class="frm"><?=csrf()?><input name="website" tabindex="-1" autocomplete="off" aria-hidden="true" style="position:absolute;left:-9999px"><input name="name" placeholder="نام و نام خانوادگی" required><input name="phone" placeholder="شماره موبایل" required pattern="09[0-9]{9}"><textarea name="address" placeholder="آدرس کامل" required></textarea><button class="btn">ثبت سفارش</button></form>
<?php endif;?></div><?php require 'inc/footer.php';

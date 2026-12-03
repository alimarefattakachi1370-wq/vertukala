<?php require '../inc/db.php';
$a=$_GET['a']??'orders';if(!in_array($a,['orders','products','cats','settings','logout']))$a='orders';$err='';
if($a=='logout'){session_destroy();header('Location: ./');exit;}
if(!isset($_SESSION['adm'])){
 if($_POST){if(login_blocked()){$err='تلاش‌های ناموفق زیاد بود. ۱۵ دقیقه دیگر دوباره امتحان کنید.';include __DIR__.'/login_view.php';exit;}$r=$db->prepare("SELECT * FROM admins WHERE u=?");$r->execute([$_POST['u']??'']);$r=$r->fetch();
  if($r&&password_verify($_POST['p']??'',$r['p'])){login_ok();session_regenerate_id(true);$_SESSION['adm']=1;header('Location: ./');exit;}login_fail();$err='نام کاربری یا رمز اشتباه است';}
 include __DIR__.'/login_view.php';exit;}
if(default_pw()&&$a!='settings'&&$a!='logout'){header('Location: ?a=settings');exit;}
function up(){if(!empty($_FILES['img']['name'])&&$_FILES['img']['error']==0){$x=strtolower(pathinfo($_FILES['img']['name'],PATHINFO_EXTENSION));if(in_array($x,['jpg','jpeg','png','webp','gif'])&&img_ok($_FILES['img']['tmp_name'])){$n=bin2hex(random_bytes(8)).".$x";move_uploaded_file($_FILES['img']['tmp_name'],__DIR__."/../uploads/$n");return $n;}}return null;}
if($_POST){chk();$P=$_POST;
 if($a=='products'){
  if(isset($P['del']))$db->prepare("DELETE FROM products WHERE id=?")->execute([$P['del']]);
  else{$i=up();$v=[$P['title'],(int)$P['price'],(int)$P['old_price'],(int)$P['cat'],$P['descr'],$P['supplier_url'],(int)$P['supplier_price']];
   if(!empty($P['id'])){$db->prepare("UPDATE products SET title=?,price=?,old_price=?,cat=?,descr=?,supplier_url=?,supplier_price=? WHERE id=?")->execute([...$v,$P['id']]);if($i)$db->prepare("UPDATE products SET image=? WHERE id=?")->execute([$i,$P['id']]);}
   else $db->prepare("INSERT INTO products(title,price,old_price,cat,descr,supplier_url,supplier_price,image) VALUES(?,?,?,?,?,?,?,?)")->execute([...$v,$i]);}}
 if($a=='cats'){if(isset($P['del']))$db->prepare("DELETE FROM categories WHERE id=?")->execute([$P['del']]);else $db->prepare("INSERT INTO categories(name,icon) VALUES(?,?)")->execute([$P['name'],$P['icon']]);}
 if($a=='orders'){if(isset($P['del']))$db->prepare("DELETE FROM orders WHERE id=?")->execute([$P['del']]);else $db->prepare("UPDATE orders SET status=? WHERE id=?")->execute([$P['status'],$P['id']]);}
 if($a=='settings'){foreach(['site_name','slogan','hero_title','hero_text','phone'] as $k)$db->prepare("REPLACE INTO settings VALUES(?,?)")->execute([$k,$P[$k]]);
  if(strlen($P['np']??'')>=10&&$P['np']!=='admin123')$db->prepare("UPDATE admins SET p=? WHERE id=1")->execute([password_hash($P['np'],PASSWORD_DEFAULT)]);}
 header("Location: ?a=$a");exit;}
$cats=$db->query("SELECT * FROM categories")->fetchAll();?>
<!doctype html><html lang="fa" dir="rtl"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>پنل مدیریت</title><link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;700&display=swap" rel="stylesheet"><link rel="stylesheet" href="/assets/style.css"><link rel="stylesheet" href="/assets/admin.css?v=1796248938"></head><body class="adm-body">
<nav class="nav adm"><div class="w"><?php foreach(['orders'=>'📦 سفارش‌ها','products'=>'🛍️ محصولات','cats'=>'🗂️ دسته‌ها','settings'=>'⚙️ تنظیمات'] as $k=>$l)echo "<a href='?a=$k'".($a==$k?" class=on":'').">$l</a>";?><a href="payment.php">💳 درگاه پرداخت</a><a href="banners.php">🖼️ بنرها</a><a href="stories.php">استوری‌ها</a><a href="/" target="_blank">مشاهده سایت</a><a href="?a=logout">خروج</a></div></nav>
<div class="w" style="padding:20px 14px">
<?php if($a=="orders")include __DIR__."/stats.php";?>
<?php if($a=='orders'):$os=$db->query("SELECT * FROM orders ORDER BY id DESC")->fetchAll();?>
<?php foreach($os as $o):?><div class="box"><b>#<?=$o['id']?></b> <?=pay_badge($o)?> <?=e($o['name'])?> — <?=e($o['phone'])?> — <?=money($o['total'])?> — <small><?=e($o['created'])?></small><p><?=e($o['address'])?></p>
<ul><?php foreach(json_decode($o['items'],true) as $i):?><li><?=e($i['title'])?> × <?=$i['qty']?> <?php if($i['sup'])echo '<a target=_blank rel="noopener noreferrer" href="'.e(safe_url($i['sup'])).'">لینک تأمین‌کننده</a>';?></li><?php endforeach;?></ul>
<form method="post" class="row"><?=csrf()?><input type="hidden" name="id" value="<?=$o['id']?>"><select name="status"><?php foreach(['در انتظار پرداخت','پرداخت شده','جدید','در حال تأمین','ارسال شد','تحویل شد','لغو'] as $s)echo "<option".($s==$o['status']?' selected':'').">$s</option>";?></select><button>ثبت وضعیت</button><button name="del" value="<?=$o['id']?>" onclick="return confirm('حذف؟')">حذف</button></form></div><?php endforeach;?>
<?php elseif($a=='products'):$e=$db->prepare("SELECT * FROM products WHERE id=?");$e->execute([(int)($_GET['e']??0)]);$e=$e->fetch()?:[];?>
<h2><?=$e?'ویرایش':'افزودن'?> محصول</h2><form method="post" enctype="multipart/form-data" class="frm box"><?=csrf()?><input type="hidden" name="id" value="<?=e($e['id']??'')?>">
<input name="title" placeholder="عنوان" required value="<?=e($e['title']??'')?>"><input name="price" type="number" placeholder="قیمت فروش (تومان)" required value="<?=e($e['price']??'')?>"><input name="old_price" type="number" placeholder="قیمت قبل از تخفیف" value="<?=e($e['old_price']??'')?>">
<select name="cat"><?php foreach($cats as $c)echo "<option value={$c['id']}".(($e['cat']??0)==$c['id']?' selected':'').">".e($c['name'])."</option>";?></select>
<textarea name="descr" placeholder="توضیحات"><?=e($e['descr']??'')?></textarea><input name="supplier_url" placeholder="لینک محصول نزد تأمین‌کننده" value="<?=e($e['supplier_url']??'')?>"><input name="supplier_price" type="number" placeholder="قیمت خرید از تأمین‌کننده" value="<?=e($e['supplier_price']??'')?>"><input type="file" name="img" accept="image/*"><button class="btn">ذخیره</button></form>
<table class="tb"><?php foreach($db->query("SELECT * FROM products ORDER BY id DESC") as $p):?><tr><td><img src="<?=img($p['image'])?>" width="40"></td><td><?=e($p['title'])?></td><td><?=money($p['price'])?></td><td>سود: <?=money($p['price']-$p['supplier_price'])?></td><td><a href="?a=products&e=<?=$p['id']?>">ویرایش</a></td><td><form method="post"><?=csrf()?><button name="del" value="<?=$p['id']?>" onclick="return confirm('حذف؟')">حذف</button></form></td></tr><?php endforeach;?></table>
<?php elseif($a=='cats'):?><h2>دسته‌بندی‌ها</h2><form method="post" class="row box"><?=csrf()?><input name="icon" placeholder="ایموجی" size="4"><input name="name" placeholder="نام دسته" required><button>افزودن</button></form>
<table class="tb"><?php foreach($cats as $c):?><tr><td><?=e($c['icon'].' '.$c['name'])?></td><td><form method="post"><?=csrf()?><button name="del" value="<?=$c['id']?>">حذف</button></form></td></tr><?php endforeach;?></table>
<?php else:?><h2>تنظیمات</h2><?php if(default_pw())echo '<div class="box" style="color:#c62828;font-weight:700">⚠️ رمز پیش‌فرض هنوز فعال است. همین حالا یک رمز جدید (حداقل ۱۰ کاراکتر) بگذارید؛ تا آن موقع بقیه بخش‌ها قفل است.</div>';?><form method="post" class="frm box"><?=csrf()?><?php foreach(['site_name'=>'نام سایت','slogan'=>'شعار','hero_title'=>'عنوان بنر','hero_text'=>'متن بنر','phone'=>'تلفن'] as $k=>$l)echo "<label>$l<input name='$k' value='".e(S($k))."'></label>";?><label>رمز جدید مدیر (حداقل ۱۰ کاراکتر، اختیاری)<input name="np" type="password"></label><button class="btn">ذخیره</button></form><?php endif;?></div></body></html>

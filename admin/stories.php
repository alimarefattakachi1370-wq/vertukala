<?php require '../inc/db.php';
if(!isset($_SESSION['adm'])||default_pw()){header('Location: ./');exit;}
if($_POST){chk();
 if(isset($_POST['del']))$db->prepare("DELETE FROM stories WHERE id=?")->execute([$_POST['del']]);
 else{$i=null;if(!empty($_FILES['img']['name'])&&$_FILES['img']['error']==0){$x=strtolower(pathinfo($_FILES['img']['name'],PATHINFO_EXTENSION));if(in_array($x,['jpg','jpeg','png','webp','gif'])&&img_ok($_FILES['img']['tmp_name'])){$i=bin2hex(random_bytes(8)).".$x";move_uploaded_file($_FILES['img']['tmp_name'],__DIR__."/../uploads/$i");}}
  $db->prepare("INSERT INTO stories(title,icon,text,image) VALUES(?,?,?,?)")->execute([$_POST['title'],$_POST['icon'],$_POST['text'],$i]);}
 header('Location: stories.php');exit;}?>
<!doctype html><html lang="fa" dir="rtl"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>استوری‌ها</title><link rel="stylesheet" href="/assets/style.css"><link rel="stylesheet" href="/assets/admin.css?v=1796248938"></head><body class="adm-body">
<nav class="nav adm"><div class="w"><a href="./">بازگشت به پنل</a><a href="payment.php">💳 درگاه پرداخت</a><a href="banners.php">🖼️ بنرها</a><a href="/" target="_blank">مشاهده سایت</a></div></nav>
<div class="w" style="padding:20px 14px"><h2>استوری‌ها</h2>
<form method="post" enctype="multipart/form-data" class="frm box"><?=csrf()?><input name="title" placeholder="عنوان (زیر دایره)" required><input name="icon" placeholder="ایموجی (اگر عکس ندارید)" value="🔥"><textarea name="text" placeholder="متن استوری"></textarea><input type="file" name="img" accept="image/*"><button class="btn">افزودن استوری</button></form>
<table class="tb"><?php foreach($db->query("SELECT * FROM stories ORDER BY id DESC") as $s):?><tr><td><?=e($s['icon'].' '.$s['title'])?></td><td><?=e($s['text'])?></td><td><form method="post"><?=csrf()?><button name="del" value="<?=$s['id']?>">حذف</button></form></td></tr><?php endforeach;?></table></div></body></html>

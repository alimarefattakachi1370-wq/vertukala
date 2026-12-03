<?php require '../inc/db.php';
if(!isset($_SESSION['adm'])||default_pw()){header('Location: ./');exit;}
if($_POST){chk();
 if(isset($_POST['del']))$db->prepare("DELETE FROM banners WHERE id=?")->execute([$_POST['del']]);
 elseif(isset($_POST['sort'])){foreach($_POST['sort'] as $id=>$v)$db->prepare("UPDATE banners SET sort_no=? WHERE id=?")->execute([(int)$v,(int)$id]);}
 else{$i=null;if(!empty($_FILES['img']['name'])&&$_FILES['img']['error']==0){$x=strtolower(pathinfo($_FILES['img']['name'],PATHINFO_EXTENSION));if(in_array($x,['jpg','jpeg','png','webp','gif'])&&img_ok($_FILES['img']['tmp_name'])){$i=bin2hex(random_bytes(8)).".$x";move_uploaded_file($_FILES['img']['tmp_name'],__DIR__."/../uploads/$i");}}
  $db->prepare("INSERT INTO banners(title,subtitle,image,link,sort_no) VALUES(?,?,?,?,?)")->execute([$_POST['title'],$_POST['subtitle'],$i,$_POST['link'],(int)$_POST['sort_new']]);}
 header('Location: banners.php');exit;}
$bs=$db->query("SELECT * FROM banners ORDER BY sort_no,id")->fetchAll();?>
<!doctype html><html lang="fa" dir="rtl"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>بنرها</title><link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;700&display=swap" rel="stylesheet"><link rel="stylesheet" href="/assets/style.css"><link rel="stylesheet" href="/assets/admin.css"></head><body class="adm-body">
<nav class="nav adm"><div class="w"><a href="./">↩ بازگشت به پنل</a><a href="stories.php">استوری‌ها</a><a href="/" target="_blank">مشاهده سایت</a></div></nav>
<div class="w" style="padding:20px 14px"><h2>🖼️ بنرهای اسلایدر</h2>
<form method="post" enctype="multipart/form-data" class="frm box"><?=csrf()?>
<label>عنوان بنر<input name="title" required></label><label>متن زیر عنوان<input name="subtitle"></label><label>لینک (مثلاً /#products)<input name="link" value="/#products"></label><label>ترتیب نمایش (عدد کوچک‌تر اول)<input name="sort_new" type="number" value="<?=count($bs)?>"></label>
<label>عکس بنر (پیشنهاد: ۱۲۰۰×۴۵۰)<input type="file" name="img" accept="image/*"></label><button class="btn">افزودن بنر</button></form>
<form method="post"><?=csrf()?><table class="tb"><?php foreach($bs as $b):?><tr><td><img src="<?=img($b['image'])?>" width="90"></td><td><?=e($b['title'])?><br><small><?=e($b['subtitle'])?></small></td><td><input name="sort[<?=$b['id']?>]" type="number" value="<?=$b['sort_no']?>" style="width:70px"></td><td><button name="del" value="<?=$b['id']?>" onclick="return confirm('حذف شود؟')">حذف</button></td></tr><?php endforeach;?></table>
<?php if($bs):?><button class="btn">ذخیره ترتیب‌ها</button><?php endif;?></form></div></body></html>

<?php require '../inc/db.php';require '../inc/zarinpal.php';
if(!isset($_SESSION['adm'])||default_pw()){header('Location: ./');exit;}
$ok_re='/^[0-9a-fA-F]{8}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{12}$/';
if($_POST){chk();$m=trim($_POST['merchant']??'');$cur=S('zp_merchant');$msg='';
 if($m!==''){if(preg_match($ok_re,$m)){$db->prepare("REPLACE INTO settings VALUES('zp_merchant',?)")->execute([$m]);$cur=$m;}else $msg='❌ کد پذیرنده باید دقیقاً ۳۶ کاراکتر (فرمت xxxxxxxx-xxxx-xxxx-xxxx-xxxxxxxxxxxx) باشد.';}
 if($msg===''){
  $en=!empty($_POST['enabled'])?'1':'0';
  if($en==='1'&&$cur==='')$msg='❌ برای فعال‌سازی ابتدا کد پذیرنده را وارد کنید.';
  else{$db->prepare("REPLACE INTO settings VALUES('zp_enabled',?)")->execute([$en]);$db->prepare("REPLACE INTO settings VALUES('zp_cod',?)")->execute([!empty($_POST['cod'])?'1':'0']);$msg='✅ تنظیمات ذخیره شد.';}
 }
 if($msg[0]==='✅'&&isset($_POST['test'])){
  $r=zp_call('request',['merchant_id'=>$cur,'amount'=>10000,'callback_url'=>SITE_URL.'/pay_callback.php','description'=>'تست اتصال']);
  $msg=$r['ok']?'✅ اتصال به زرین‌پال موفق بود و کد پذیرنده پذیرفته شد.':'❌ تست ناموفق: '.$r['msg'];
 }
 $_SESSION['flash']=$msg;header('Location: payment.php');exit;}
$flash=$_SESSION['flash']??'';unset($_SESSION['flash']);$cur=S('zp_merchant');$mask=$cur?'••••••••-••••-••••-••••-••••••••'.substr($cur,-4):'';?>
<!doctype html><html lang="fa" dir="rtl"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>درگاه پرداخت</title><link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;700&display=swap" rel="stylesheet"><link rel="stylesheet" href="/assets/style.css"><link rel="stylesheet" href="/assets/admin.css"></head><body class="adm-body">
<nav class="nav adm"><div class="w"><a href="./">↩ بازگشت به پنل</a><a href="payment.php" class="on">💳 درگاه پرداخت</a><a href="banners.php">🖼️ بنرها</a><a href="stories.php">استوری‌ها</a><a href="/" target="_blank">مشاهده سایت</a></div></nav>
<div class="w" style="padding:20px 14px"><h2>💳 درگاه پرداخت زرین‌پال</h2>
<?php if($flash)echo '<div class="box" style="font-weight:700">'.e($flash).'</div>';?>
<form method="post" class="frm box"><?=csrf()?>
<label>کد پذیرنده (Merchant ID) — ۳۶ کاراکتری از پنل زرین‌پال<input name="merchant" dir="ltr" autocomplete="off" placeholder="<?=e($mask?:'xxxxxxxx-xxxx-xxxx-xxxx-xxxxxxxxxxxx')?>"></label>
<small>اگر قبلاً کد را ذخیره کرده‌اید، برای حفظ آن این فیلد را خالی بگذارید.</small>
<label class="chk"><input type="checkbox" name="enabled" value="1" <?=S('zp_enabled')==='1'?'checked':''?>> ✅ پرداخت آنلاین با زرین‌پال فعال باشد</label>
<label class="chk"><input type="checkbox" name="cod" value="1" <?=S('zp_cod')==='1'?'checked':''?>> 📞 مشتری بتواند بدون پرداخت آنلاین هم سفارش ثبت کند</label>
<button class="btn">ذخیره تنظیمات</button><button class="btn" name="test" value="1" style="background:linear-gradient(180deg,#6b78b3,#38437a);box-shadow:0 4px 0 #232a52">ذخیره و تست اتصال</button></form>
<div class="box"><b>راهنما</b><p>آدرس بازگشت از درگاه: <span dir="ltr"><?=e(SITE_URL)?>/pay_callback.php</span></p><p>قیمت‌های فروشگاه به تومان است و هنگام ارسال به زرین‌پال ×۱۰ و به ریال تبدیل می‌شود.</p></div></div></body></html>

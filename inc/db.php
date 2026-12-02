<?php
session_start();
if(!is_dir(__DIR__.'/../data'))mkdir(__DIR__.'/../data',0755,true);
$db=new PDO('sqlite:'.__DIR__.'/../data/shop.db');
$db->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
$db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE,PDO::FETCH_ASSOC);
$db->exec("CREATE TABLE IF NOT EXISTS categories(id INTEGER PRIMARY KEY,name TEXT,icon TEXT);
CREATE TABLE IF NOT EXISTS products(id INTEGER PRIMARY KEY,title TEXT,price INT,old_price INT DEFAULT 0,image TEXT,cat INT,descr TEXT,supplier_url TEXT,supplier_price INT DEFAULT 0);
CREATE TABLE IF NOT EXISTS orders(id INTEGER PRIMARY KEY,name TEXT,phone TEXT,address TEXT,items TEXT,total INT,status TEXT DEFAULT 'جدید',created TEXT);
CREATE TABLE IF NOT EXISTS admins(id INTEGER PRIMARY KEY,u TEXT,p TEXT);
CREATE TABLE IF NOT EXISTS settings(k TEXT PRIMARY KEY,v TEXT);");
if(!$db->query("SELECT COUNT(*) c FROM admins")->fetch()['c']){
 $db->prepare("INSERT INTO admins(u,p) VALUES('admin',?)")->execute([password_hash('admin123',PASSWORD_DEFAULT)]);
 foreach(['📱 موبایل','💻 لپ‌تاپ','🎧 هدفون','⌚ ساعت','🏠 لوازم خانگی','🎁 کارت هدیه'] as $c){$p=explode(' ',$c,2);$db->prepare("INSERT INTO categories(name,icon) VALUES(?,?)")->execute([$p[1],$p[0]]);}
 foreach(['site_name'=>'ورتوکالا','slogan'=>'خرید آسان، ارسال سریع','hero_title'=>'جشنواره ویژه ورتوکالا','hero_text'=>'بهترین قیمت‌ها فقط اینجا','phone'=>'021-00000000'] as $k=>$v)$db->prepare("INSERT INTO settings VALUES(?,?)")->execute([$k,$v]);
}
function e($s){return htmlspecialchars((string)$s,ENT_QUOTES,'UTF-8');}
function money($n){return number_format((int)$n).' تومان';}
function S($k){global $db;$r=$db->prepare("SELECT v FROM settings WHERE k=?");$r->execute([$k]);return $r->fetchColumn()?:'';}
function tok(){return $_SESSION['t']??($_SESSION['t']=bin2hex(random_bytes(16)));}
function csrf(){return '<input type="hidden" name="t" value="'.tok().'">';}
function chk(){if(!hash_equals(tok(),$_POST['t']??''))die('درخواست نامعتبر');}
function img($p){return $p?'/uploads/'.e($p):'data:image/svg+xml,'.rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" width="300" height="300"><rect fill="#eee" width="300" height="300"/></svg>');}

$db->exec("CREATE TABLE IF NOT EXISTS stories(id INTEGER PRIMARY KEY,title TEXT,icon TEXT,text TEXT,image TEXT)");
if(!S('seeded')){
 $cid=array_column($db->query("SELECT id FROM categories ORDER BY id")->fetchAll(),'id');
 $ps=[['گوشی هوشمند مدل X۱۰','📱',12500000,14000000,0,'#e3f2fd'],['لپ‌تاپ ۱۵ اینچ ایسوس','💻',38900000,42000000,1,'#ede7f6'],['هدفون بی‌سیم نویزکنسل','🎧',2450000,2900000,2,'#fce4ec'],['ساعت هوشمند اسپرت','⌚',3300000,0,3,'#e8f5e9'],['جاروبرقی رباتیک','🏠',9800000,11500000,4,'#fff3e0'],['کارت هدیه ۵۰۰ هزارتومانی','🎁',500000,0,5,'#ffebee'],['پاوربانک ۲۰۰۰۰ میلی‌آمپر','🔋',890000,1050000,0,'#f1f8e9'],['اسپیکر بلوتوثی ضدآب','🔊',1350000,1600000,2,'#e0f7fa']];
 foreach($ps as $k=>$p){$f="seed$k.svg";file_put_contents(__DIR__."/../uploads/$f",'<svg xmlns="http://www.w3.org/2000/svg" width="400" height="400"><rect width="400" height="400" fill="'.$p[5].'"/><text x="200" y="260" font-size="170" text-anchor="middle">'.$p[1].'</text></svg>');
  $db->prepare("INSERT INTO products(title,price,old_price,cat,descr,supplier_url,supplier_price,image) VALUES(?,?,?,?,?,?,?,?)")->execute([$p[0],$p[2],$p[3],$cid[$p[4]]??1,'این یک محصول تستی است. توضیحات کامل محصول اینجا نمایش داده می‌شود.','https://example.com/supplier',(int)($p[2]*0.8),$f]);}
 foreach([['تخفیف ویژه','🔥','تا ۳۰٪ تخفیف روی محصولات منتخب این هفته'],['تازه‌ها','✨','جدیدترین محصولات به فروشگاه اضافه شد'],['ارسال رایگان','🚚','خرید بالای ۲ میلیون تومان، ارسال رایگان'],['ضمانت اصالت','✅','همه کالاها اورجینال و دارای ضمانت هستند'],['کارت هدیه','🎁','کارت هدیه برای عزیزانتان بخرید']] as $s)
  $db->prepare("INSERT INTO stories(title,icon,text) VALUES(?,?,?)")->execute($s);
 $db->prepare("INSERT INTO settings VALUES('seeded','1')")->execute();
}

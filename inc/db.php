<?php
ini_set('display_errors','0');ini_set('session.use_strict_mode','1');
if(!defined('SITE_URL'))define('SITE_URL','https://vertukala.ir');
$https=!empty($_SERVER['HTTPS'])&&$_SERVER['HTTPS']!=='off';
session_set_cookie_params(['lifetime'=>0,'path'=>'/','secure'=>$https,'httponly'=>true,'samesite'=>'Lax']);
header_remove('X-Powered-By');header('X-Frame-Options: DENY');header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
header("Content-Security-Policy: default-src 'self'; img-src 'self' data:; style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; font-src https://fonts.gstatic.com; script-src 'self' 'unsafe-inline'; frame-ancestors 'none'; base-uri 'self'; form-action 'self' https://payment.zarinpal.com");
if($https)header('Strict-Transport-Security: max-age=15552000; includeSubDomains');
session_start();
$cf=__DIR__.'/../config.php';
if(is_file($cf))require $cf;
$my=defined('DB_NAME');
try{
 if($my)$db=new PDO('mysql:host='.(defined('DB_HOST')?DB_HOST:'localhost').';dbname='.DB_NAME.';charset=utf8mb4',DB_USER,DB_PASS);
 else{if(!is_dir(__DIR__.'/../data'))mkdir(__DIR__.'/../data',0755,true);$db=new PDO('sqlite:'.__DIR__.'/../data/shop.db');}
}catch(PDOException $e){http_response_code(500);die('خطا در اتصال به دیتابیس. تنظیمات config.php را بررسی کنید.');}
$db->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
$db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE,PDO::FETCH_ASSOC);
$AI=$my?'INT AUTO_INCREMENT PRIMARY KEY':'INTEGER PRIMARY KEY';
$X=$my?' ENGINE=InnoDB DEFAULT CHARSET=utf8mb4':'';
foreach([
"CREATE TABLE IF NOT EXISTS categories(id $AI,name VARCHAR(120),icon VARCHAR(20))",
"CREATE TABLE IF NOT EXISTS products(id $AI,title VARCHAR(255),price BIGINT,old_price BIGINT DEFAULT 0,image VARCHAR(100),cat INT,descr TEXT,supplier_url VARCHAR(500),supplier_price BIGINT DEFAULT 0)",
"CREATE TABLE IF NOT EXISTS orders(id $AI,name VARCHAR(120),phone VARCHAR(20),address TEXT,items TEXT,total BIGINT,status VARCHAR(40) DEFAULT 'جدید',created VARCHAR(20))",
"CREATE TABLE IF NOT EXISTS admins(id $AI,u VARCHAR(60),p VARCHAR(255))",
"CREATE TABLE IF NOT EXISTS settings(k VARCHAR(64) PRIMARY KEY,v TEXT)",
"CREATE TABLE IF NOT EXISTS stories(id $AI,title VARCHAR(120),icon VARCHAR(20),text TEXT,image VARCHAR(100))"
] as $q)$db->exec($q.$X);
function e($s){return htmlspecialchars((string)$s,ENT_QUOTES,'UTF-8');}
function money($n){return number_format((int)$n).' تومان';}
function S($k){global $db;$r=$db->prepare("SELECT v FROM settings WHERE k=?");$r->execute([$k]);return $r->fetchColumn()?:'';}
function tok(){return $_SESSION['t']??($_SESSION['t']=bin2hex(random_bytes(16)));}
function csrf(){return '<input type="hidden" name="t" value="'.tok().'">';}
function chk(){if(!hash_equals(tok(),$_POST['t']??''))die('درخواست نامعتبر');}
function img($p){return $p?'/uploads/'.e($p):'data:image/svg+xml,'.rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" width="300" height="300"><rect fill="#eee" width="300" height="300"/></svg>');}
if(!$db->query("SELECT COUNT(*) c FROM admins")->fetch()['c']){
 $db->prepare("INSERT INTO admins(u,p) VALUES('admin',?)")->execute([password_hash('admin123',PASSWORD_DEFAULT)]);
 foreach(['📱 موبایل','💻 لپ‌تاپ','🎧 هدفون','⌚ ساعت','🏠 لوازم خانگی','🎁 کارت هدیه'] as $c){$p=explode(' ',$c,2);$db->prepare("INSERT INTO categories(name,icon) VALUES(?,?)")->execute([$p[1],$p[0]]);}
 foreach(['site_name'=>'ورتوکالا','slogan'=>'خرید آسان، ارسال سریع','hero_title'=>'جشنواره ویژه ورتوکالا','hero_text'=>'بهترین قیمت‌ها فقط اینجا','phone'=>'021-00000000'] as $k=>$v)$db->prepare("INSERT INTO settings VALUES(?,?)")->execute([$k,$v]);
}
if(!S('seeded')){
 @mkdir(__DIR__.'/../uploads',0755,true);
 $cid=array_column($db->query("SELECT id FROM categories ORDER BY id")->fetchAll(),'id');
 $ps=[['گوشی هوشمند مدل X۱۰','📱',12500000,14000000,0,'#e3f2fd'],['لپ‌تاپ ۱۵ اینچ ایسوس','💻',38900000,42000000,1,'#ede7f6'],['هدفون بی‌سیم نویزکنسل','🎧',2450000,2900000,2,'#fce4ec'],['ساعت هوشمند اسپرت','⌚',3300000,0,3,'#e8f5e9'],['جاروبرقی رباتیک','🏠',9800000,11500000,4,'#fff3e0'],['کارت هدیه ۵۰۰ هزارتومانی','🎁',500000,0,5,'#ffebee'],['پاوربانک ۲۰۰۰۰ میلی‌آمپر','🔋',890000,1050000,0,'#f1f8e9'],['اسپیکر بلوتوثی ضدآب','🔊',1350000,1600000,2,'#e0f7fa']];
 foreach($ps as $k=>$p){$f="seed$k.svg";file_put_contents(__DIR__."/../uploads/$f",'<svg xmlns="http://www.w3.org/2000/svg" width="400" height="400"><rect width="400" height="400" fill="'.$p[5].'"/><text x="200" y="260" font-size="170" text-anchor="middle">'.$p[1].'</text></svg>');
  $db->prepare("INSERT INTO products(title,price,old_price,cat,descr,supplier_url,supplier_price,image) VALUES(?,?,?,?,?,?,?,?)")->execute([$p[0],$p[2],$p[3],$cid[$p[4]]??1,'این یک محصول تستی است. توضیحات کامل محصول اینجا نمایش داده می‌شود.','https://example.com/supplier',(int)($p[2]*0.8),$f]);}
 foreach([['تخفیف ویژه','🔥','تا ۳۰٪ تخفیف روی محصولات منتخب این هفته'],['تازه‌ها','✨','جدیدترین محصولات به فروشگاه اضافه شد'],['ارسال رایگان','🚚','خرید بالای ۲ میلیون تومان، ارسال رایگان'],['ضمانت اصالت','✅','همه کالاها اورجینال و دارای ضمانت هستند'],['کارت هدیه','🎁','کارت هدیه برای عزیزانتان بخرید']] as $s)
  $db->prepare("INSERT INTO stories(title,icon,text) VALUES(?,?,?)")->execute($s);
 $db->prepare("INSERT INTO settings VALUES('seeded','1')")->execute();
}

$db->exec("CREATE TABLE IF NOT EXISTS banners(id $AI,title VARCHAR(160),subtitle VARCHAR(255),image VARCHAR(100),link VARCHAR(500),sort_no INT DEFAULT 0)".$X);
if(!S('banners_seeded')){
 @mkdir(__DIR__.'/../uploads',0755,true);
 $bs=[['جشنواره ویژه ورتوکالا','تا ۳۰٪ تخفیف روی محصولات منتخب','🎮','#ff6a61','#c62828'],['ارسال سریع به سراسر کشور','خرید امن و مطمئن با ضمانت اصالت','🚚','#5b8cff','#2f3fd1'],['تازه‌ترین گجت‌ها','جدیدترین محصولات را زودتر از همه ببینید','🎧','#2fd19a','#0f7a5c']];
 foreach($bs as $i=>$b){$f="banner$i.svg";
  file_put_contents(__DIR__."/../uploads/$f",'<svg xmlns="http://www.w3.org/2000/svg" width="1200" height="450" viewBox="0 0 1200 450"><defs><linearGradient id="g" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="'.$b[3].'"/><stop offset="1" stop-color="'.$b[4].'"/></linearGradient></defs><rect width="1200" height="450" fill="url(#g)"/><circle cx="260" cy="120" r="230" fill="#fff" opacity=".1"/><circle cx="110" cy="430" r="170" fill="#fff" opacity=".1"/><text x="260" y="300" font-size="240" text-anchor="middle">'.$b[2].'</text></svg>');
  $db->prepare("INSERT INTO banners(title,subtitle,image,link,sort_no) VALUES(?,?,?,?,?)")->execute([$b[0],$b[1],$f,'/#products',$i]);}
 $db->prepare("INSERT INTO settings VALUES('banners_seeded','1')")->execute();
}

$db->exec("CREATE TABLE IF NOT EXISTS login_log(id $AI,ip VARCHAR(45),t INT)".$X);
function login_blocked(){global $db;$db->prepare("DELETE FROM login_log WHERE t<?")->execute([time()-86400]);$r=$db->prepare("SELECT COUNT(*) FROM login_log WHERE ip=? AND t>?");$r->execute([$_SERVER['REMOTE_ADDR']??'',time()-900]);return $r->fetchColumn()>=5;}
function login_fail(){global $db;$db->prepare("INSERT INTO login_log(ip,t) VALUES(?,?)")->execute([$_SERVER['REMOTE_ADDR']??'',time()]);usleep(600000);}
function login_ok(){global $db;$db->prepare("DELETE FROM login_log WHERE ip=?")->execute([$_SERVER['REMOTE_ADDR']??'']);}
function default_pw(){global $db;$h=$db->query("SELECT p FROM admins WHERE id=1")->fetchColumn();return $h&&password_verify('admin123',$h);}
function safe_url($u){$u=trim((string)$u);return preg_match('~^(https?://|/(?!/)|#)~i',$u)?$u:'#';}
function img_ok($t){return is_uploaded_file($t)&&filesize($t)<=3145728&&@getimagesize($t)!==false;}
function slug($s){return mb_substr(trim(preg_replace('/[^\p{L}\p{N}]+/u','-',$s),'-'),0,60);}
function purl($p){return '/product/'.$p['id'].'-'.rawurlencode(slug($p['title']));}

function card($p){
 $has=$p['old_price']>$p['price'];$u=e(purl($p));
 echo '<div class="card"><a class="cimg" href="'.$u.'"><img src="'.img($p['image']).'" alt="'.e($p['title']).'" loading="lazy" width="400" height="400">'.($has?'<em>٪'.round(100-$p['price']*100/$p['old_price']).'</em>':'').'</a>'
 .'<a class="ct" href="'.$u.'"><h3>'.e($p['title']).'</h3></a>'
 .'<div class="pr">'.($has?'<s>'.money($p['old_price']).'</s>':'').'<b>'.money($p['price']).'</b></div>'
 .'<div class="acts"><form method="post" action="/cart.php">'.csrf().'<input type="hidden" name="add" value="'.(int)$p['id'].'"><button class="b3 add">🛒 افزودن به سبد</button></form>'
 .'<a class="b3 inf" href="'.$u.'">ℹ️ توضیحات</a></div></div>';
}

if(!S('pay_cols')){foreach(["pay_status VARCHAR(20) DEFAULT 'cod'","authority VARCHAR(64)","ref_id VARCHAR(40)","paid_at VARCHAR(20)"] as $col){try{$db->exec("ALTER TABLE orders ADD COLUMN $col");}catch(Exception $e){}}$db->prepare("REPLACE INTO settings VALUES('pay_cols','1')")->execute();}
function pay_badge($o){$s=$o['pay_status']??'cod';$m=['paid'=>['💳 پرداخت‌شده','pb-ok'],'pending'=>['⏳ در انتظار پرداخت','pb-wait'],'failed'=>['❌ پرداخت ناموفق','pb-bad'],'cod'=>['📞 بدون پرداخت آنلاین','pb-cod']];$x=$m[$s]??$m['cod'];return '<span class="pbadge '.$x[1].'">'.$x[0].(($s==='paid'&&!empty($o['ref_id']))?' · '.e($o['ref_id']):'').'</span>';}

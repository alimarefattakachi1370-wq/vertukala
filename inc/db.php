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

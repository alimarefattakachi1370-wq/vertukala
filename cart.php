<?php require 'inc/db.php';
$c=&$_SESSION['cart'];$c=$c??[];$err='';$done=0;
$zpOn=S('zp_enabled')==='1'&&S('zp_merchant')!=='';$codOk=!$zpOn||S('zp_cod')==='1';
if($_POST){chk();
 $go=function(){header('Location: /cart.php');exit;};
 if(isset($_POST['add'])){$id=(int)$_POST['add'];$c[$id]=min(10,($c[$id]??0)+1);$go();}
 if(isset($_POST['dec'])){$id=(int)$_POST['dec'];if(isset($c[$id])&&--$c[$id]<1)unset($c[$id]);$go();}
 if(isset($_POST['del'])){unset($c[(int)$_POST['del']]);$go();}
 if(isset($_POST['name'])&&$c){
  $ph=strtr(trim($_POST['phone']??''),['۰'=>'0','۱'=>'1','۲'=>'2','۳'=>'3','۴'=>'4','۵'=>'5','۶'=>'6','۷'=>'7','۸'=>'8','۹'=>'9','٠'=>'0','١'=>'1','٢'=>'2','٣'=>'3','٤'=>'4','٥'=>'5','٦'=>'6','٧'=>'7','٨'=>'8','٩'=>'9']);
  $nm=mb_substr(trim($_POST['name']),0,100);$ad=mb_substr(trim($_POST['address']??''),0,500);
  if(!empty($_POST['website']))$go();
  elseif($nm===''||$ad==='')$err='نام و آدرس را کامل وارد کنید.';
  elseif(!preg_match('/^09[0-9]{9}$/',$ph))$err='شماره موبایل معتبر نیست (مثال: 09123456789).';
  elseif(time()-($_SESSION['lo']??0)<30)$err='لطفاً چند ثانیه صبر کنید و دوباره تلاش کنید.';
  else{
   $items=[];$t=0;
   foreach($c as $id=>$q){$r=$db->prepare("SELECT * FROM products WHERE id=?");$r->execute([$id]);if($p=$r->fetch()){$items[]=['id'=>$id,'title'=>$p['title'],'qty'=>$q,'price'=>$p['price'],'sup'=>$p['supplier_url']];$t+=$p['price']*$q;}}
   $pay=(($_POST['pay']??'')==='online'&&$zpOn)?'online':'cod';
   if($pay==='cod'&&!$codOk){$err='روش پرداخت معتبر نیست.';}
   else{
    $db->prepare("INSERT INTO orders(name,phone,address,items,total,created,status,pay_status) VALUES(?,?,?,?,?,?,?,?)")->execute([$nm,$ph,$ad,json_encode($items,JSON_UNESCAPED_UNICODE),$t,date('Y-m-d H:i'),$pay==='online'?'در انتظار پرداخت':'جدید',$pay==='online'?'pending':'cod']);
    $oid=$db->lastInsertId();$_SESSION['lo']=time();
    if($pay==='online'){
     require_once __DIR__.'/inc/zarinpal.php';
     $res=zp_call('request',['merchant_id'=>S('zp_merchant'),'amount'=>$t*10,'callback_url'=>SITE_URL.'/pay_callback.php','description'=>'سفارش شماره '.$oid.' - '.S('site_name'),'metadata'=>['mobile'=>$ph]]);
     if($res['ok']){$au=$res['data']['authority'];$db->prepare("UPDATE orders SET authority=? WHERE id=?")->execute([$au,$oid]);header('Location: https://payment.zarinpal.com/pg/StartPay/'.rawurlencode($au));exit;}
     error_log('zarinpal request: '.$res['msg']);
     $db->prepare("UPDATE orders SET pay_status='failed',status='لغو' WHERE id=?")->execute([$oid]);$_SESSION['lo']=0;
     $err='اتصال به درگاه پرداخت برقرار نشد. لطفاً دوباره تلاش کنید.';
    }else{$done=$oid;$c=[];}
   }
  }
 }
}
$rows=[];$t=0;$n=0;
foreach($c as $id=>$q){$r=$db->prepare("SELECT * FROM products WHERE id=?");$r->execute([$id]);$p=$r->fetch();if(!$p){unset($c[$id]);continue;}$rows[]=[$p,$q];$t+=$p['price']*$q;$n+=$q;}
$title='سبد خرید';$noindex=true;require 'inc/header.php';?>
<div class="w">
<div class="crumb"><a href="/">🏠 خانه</a> ‹ <span>🛒 سبد خرید</span></div>
<?php if($done):?>
<div class="cempty"><div class="bigi">✅</div><h2>سفارش شما ثبت شد!</h2><p>شماره سفارش: <b><?=e($done)?></b><br>به‌زودی برای هماهنگی با شما تماس می‌گیریم.</p><a class="b3 add big" href="/">← بازگشت به فروشگاه</a></div>
<?php elseif(!$rows):?>
<div class="cempty"><div class="bigi">🛒</div><h2>سبد خرید شما خالی است</h2><p>محصولات مورد علاقه‌تان را به سبد اضافه کنید.</p><a class="b3 add big" href="/#products">🛍️ مشاهده محصولات</a></div>
<?php else:?>
<div class="cartx">
 <div class="clist">
 <?php foreach($rows as [$p,$q]):?>
  <div class="citem">
   <a href="<?=e(purl($p))?>"><img src="<?=img($p['image'])?>" alt="<?=e($p['title'])?>" width="92" height="92"></a>
   <div class="cmain"><a href="<?=e(purl($p))?>"><h3><?=e($p['title'])?></h3></a><div class="cunit">قیمت واحد: <?=money($p['price'])?></div></div>
   <div class="crow">
    <div class="qty">
     <form method="post"><?=csrf()?><button name="dec" value="<?=$p['id']?>" aria-label="کم کردن">−</button></form>
     <b><?=$q?></b>
     <form method="post"><?=csrf()?><button name="add" value="<?=$p['id']?>" aria-label="زیاد کردن">+</button></form>
    </div>
    <div class="cline"><?=money($p['price']*$q)?></div>
    <form method="post" class="rm"><?=csrf()?><button name="del" value="<?=$p['id']?>">🗑️ حذف</button></form>
   </div>
  </div>
 <?php endforeach;?>
 </div>
 <aside class="sumbox">
  <h2><span>🧾</span> خلاصه سفارش</h2>
  <div class="sbody">
   <div class="srow"><span>🛍️ تعداد کالا</span><b><?=$n?></b></div>
   <div class="srow"><span>🚚 هزینه ارسال</span><b>هنگام تماس</b></div>
   <div class="stotal"><span class="pi">💰</span><div><small>مبلغ قابل پرداخت</small><b><?=money($t)?></b></div></div>
   <?php if($err)echo '<div class="cerr">⚠️ '.e($err).'</div>';?>
   <form method="post" class="cform"><?=csrf()?>
    <input class="hp" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">
    <div class="ci"><span>👤</span><input name="name" placeholder="نام و نام خانوادگی" required value="<?=e($_POST['name']??'')?>"></div>
    <div class="ci"><span>📱</span><input name="phone" placeholder="شماره موبایل (09...)" inputmode="numeric" required value="<?=e($_POST['phone']??'')?>"></div>
    <div class="ci"><span>📍</span><textarea name="address" placeholder="آدرس کامل" required><?=e($_POST['address']??'')?></textarea></div>
    <div class="paym"><?php if($zpOn):?><label><input type="radio" name="pay" value="online" checked><span>💳 پرداخت آنلاین (زرین‌پال)</span></label><?php endif;?><?php if($codOk):?><label><input type="radio" name="pay" value="cod"<?=$zpOn?'':' checked'?>><span>📞 ثبت سفارش و پرداخت هنگام هماهنگی</span></label><?php endif;?></div>
    <button class="b3 add big">✅ ثبت سفارش و ادامه</button>
   </form>
  </div>
 </aside>
</div>
<?php endif;?>
</div>
<?php require 'inc/footer.php';

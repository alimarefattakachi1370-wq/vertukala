<?php require 'inc/db.php';require 'inc/zarinpal.php';
$au=(string)($_GET['Authority']??'');$st=(string)($_GET['Status']??'');$state='bad';$ref='';$oid=0;
if(preg_match('/^[A-Za-z0-9]{20,60}$/',$au)){
 $r=$db->prepare("SELECT * FROM orders WHERE authority=?");$r->execute([$au]);$o=$r->fetch();
 if($o){$oid=$o['id'];
  if($o['pay_status']==='paid'){$state='ok';$ref=$o['ref_id'];}
  elseif($o['pay_status']==='pending'){
   if($st!=='OK'){$db->prepare("UPDATE orders SET pay_status='failed',status='لغو' WHERE id=? AND pay_status='pending'")->execute([$oid]);$state='cancel';}
   else{
    $v=zp_call('verify',['merchant_id'=>S('zp_merchant'),'amount'=>(int)$o['total']*10,'authority'=>$au]);
    if($v['ok']){$ref=(string)($v['data']['ref_id']??'');
     $db->prepare("UPDATE orders SET pay_status='paid',status='پرداخت شده',ref_id=?,paid_at=? WHERE id=? AND pay_status='pending'")->execute([$ref,date('Y-m-d H:i'),$oid]);
     $_SESSION['cart']=[];$state='ok';}
    else{error_log('zarinpal verify: '.$v['msg']);$state='unverified';}
   }
  }else $state='cancel';
 }
}
$title='نتیجه پرداخت';$noindex=true;require 'inc/header.php';?>
<div class="w"><div class="cempty">
<?php if($state==='ok'):?><div class="bigi">✅</div><h2>پرداخت با موفقیت انجام شد</h2><p>شماره سفارش: <b><?=e($oid)?></b><?php if($ref)echo '<br>شماره پیگیری بانکی: <b>'.e($ref).'</b>';?><br>به‌زودی سفارش شما پردازش می‌شود.</p>
<?php elseif($state==='cancel'):?><div class="bigi">❌</div><h2>پرداخت انجام نشد</h2><p>پرداخت لغو شد یا ناموفق بود. مبلغی از حساب شما کسر نشده است (در صورت کسر، تا ۷۲ ساعت برگشت می‌خورد).</p>
<?php elseif($state==='unverified'):?><div class="bigi">⏳</div><h2>پرداخت هنوز تأیید نشد</h2><p>اگر مبلغ از حساب شما کسر شده است، با شماره سفارش <b><?=e($oid)?></b> با ما تماس بگیرید.</p>
<?php else:?><div class="bigi">⚠️</div><h2>درخواست نامعتبر است</h2><?php endif;?>
<a class="b3 add big" href="/">← بازگشت به فروشگاه</a></div></div>
<?php require 'inc/footer.php';

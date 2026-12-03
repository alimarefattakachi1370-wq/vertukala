<?php
$o=$db->query("SELECT COUNT(*) c,COALESCE(SUM(CASE WHEN status NOT IN ('لغو','در انتظار پرداخت') THEN total END),0) s,COALESCE(SUM(CASE WHEN status='جدید' THEN 1 END),0) n FROM orders")->fetch();
$pc=$db->query("SELECT COUNT(*) FROM products")->fetchColumn();
$sup=[];foreach($db->query("SELECT id,supplier_price FROM products") as $r)$sup[$r['id']]=$r['supplier_price'];
$profit=0;$days=[];for($k=6;$k>=0;$k--)$days[date('Y-m-d',strtotime("-$k day"))]=0;
foreach($db->query("SELECT items,status,created FROM orders") as $r){$d=substr($r['created'],0,10);if(isset($days[$d]))$days[$d]++;if(in_array($r['status'],['لغو','در انتظار پرداخت']))continue;foreach(json_decode($r['items'],true)?:[] as $it)$profit+=($it['price']-($sup[$it['id']]??0))*$it['qty'];}
$mx=max(1,max($days));?>
<div class="stats">
<div class="stat s1"><i>📦</i><b><?=number_format($o['c'])?></b><span>کل سفارش‌ها (<?=(int)$o['n']?> جدید)</span></div>
<div class="stat s2"><i>💰</i><b><?=money($o['s'])?></b><span>جمع فروش</span></div>
<div class="stat s3"><i>📈</i><b><?=money($profit)?></b><span>سود تخمینی</span></div>
<div class="stat s4"><i>🛍️</i><b><?=number_format($pc)?></b><span>تعداد محصولات</span></div>
</div>
<div class="box"><b>سفارش‌های ۷ روز اخیر</b><div class="chart"><?php foreach($days as $d=>$c):?><div><em style="height:<?=max(6,round($c/$mx*110))?>px"><?=$c?:''?></em><?=date('m/d',strtotime($d))?></div><?php endforeach;?></div></div>
<h2 style="margin-top:24px">سفارش‌ها</h2>
<script>document.querySelectorAll('.stat').forEach(c=>{c.addEventListener('pointermove',e=>{const r=c.getBoundingClientRect(),x=(e.clientX-r.left)/r.width-.5,y=(e.clientY-r.top)/r.height-.5;c.style.transform='perspective(700px) rotateY('+x*14+'deg) rotateX('+(-y*14)+'deg) translateZ(6px)'});c.addEventListener('pointerleave',()=>{c.style.transform=''})})</script>

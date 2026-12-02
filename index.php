<?php require 'inc/header.php';
$cats=$db->query("SELECT * FROM categories")->fetchAll();
$stories=$db->query("SELECT * FROM stories ORDER BY id DESC")->fetchAll();
$w=[];$a=[];
if(!empty($_GET['cat'])){$w[]='cat=?';$a[]=(int)$_GET['cat'];}
if(!empty($_GET['q'])){$w[]='title LIKE ?';$a[]='%'.$_GET['q'].'%';}
$s=$db->prepare("SELECT * FROM products".($w?' WHERE '.implode(' AND ',$w):'')." ORDER BY id DESC");$s->execute($a);$ps=$s->fetchAll();?>
<div class="w"><div class="circles"><?php foreach($stories as $k=>$c):?><a href="#" onclick="show(<?=$k?>);return false"><i><?php if($c['image'])echo '<img src="/uploads/'.e($c['image']).'">';else echo e($c['icon']);?></i><?=e($c['title'])?></a><?php endforeach;?></div></div>
<section class="hero"><div class="w"><div><h1><?=e(S('hero_title'))?></h1><p><?=e(S('hero_text'))?></p><a class="btn" href="#products">مشاهده محصولات</a></div><div class="orb">🎮</div></div></section>
<div class="w feats"><span>🚚 ارسال سریع</span><span>🎧 پشتیبانی</span><span>✅ ضمانت اصالت</span><span>💳 پرداخت امن</span><span>↩️ بازگشت کالا</span></div>
<div class="w" id="products"><h2 class="ttl">محصولات</h2>
<div class="chips"><a href="/">همه</a><?php foreach($cats as $c):?><a href="/?cat=<?=$c['id']?>#products"><?=e($c['icon'].' '.$c['name'])?></a><?php endforeach;?></div>
<div class="grid"><?php foreach($ps as $p):?>
<a class="card" href="/product.php?id=<?=$p['id']?>"><img src="<?=img($p['image'])?>" alt=""><h3><?=e($p['title'])?></h3>
<?php if($p['old_price']>$p['price']):?><s><?=money($p['old_price'])?></s><em>٪<?=round(100-$p['price']*100/$p['old_price'])?></em><?php endif;?><b><?=money($p['price'])?></b></a>
<?php endforeach; if(!$ps)echo '<p>محصولی یافت نشد.</p>';?></div></div>
<div id="sv" hidden><div class="bar"><i id="pb"></i></div><button id="sx" onclick="cl()">✕</button><div id="sc" onclick="show(i+1)"></div></div>
<script>
const S=<?=json_encode($stories,JSON_UNESCAPED_UNICODE)?>;let i=0,t;
function cl(){clearTimeout(t);document.getElementById('sv').hidden=true}
function show(k){clearTimeout(t);if(k>=S.length||k<0)return cl();i=k;const s=S[k],c=document.getElementById('sc'),v=document.getElementById('sv');
c.replaceChildren();let m;if(s.image){m=document.createElement('img');m.src='/uploads/'+s.image}else{m=document.createElement('div');m.className='em';m.textContent=s.icon}
const h=document.createElement('h3');h.textContent=s.title;const p=document.createElement('p');p.textContent=s.text;c.append(m,h,p);
v.hidden=false;const b=document.getElementById('pb');b.style.animation='none';b.offsetWidth;b.style.animation='fill 5s linear';t=setTimeout(()=>show(k+1),5000)}
</script>
<?php require 'inc/footer.php';

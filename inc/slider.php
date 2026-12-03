<?php $bn=$db->query("SELECT * FROM banners ORDER BY sort_no,id")->fetchAll(); if($bn):?>
<div class="w"><div class="slider" id="sl"><div class="track">
<?php foreach($bn as $b):?><a class="slide" href="<?=e(safe_url($b['link']))?>" style="background-image:url('<?=img($b['image'])?>')"><div class="cap"><h2><?=e($b['title'])?></h2><p><?=e($b['subtitle'])?></p><span class="btn">مشاهده</span></div></a><?php endforeach;?>
</div><button class="ar pv" aria-label="قبلی">‹</button><button class="ar nx" aria-label="بعدی">›</button><div class="dots"></div></div></div>
<script>(function(){const s=document.getElementById('sl'),t=s.querySelector('.track'),n=t.children.length,d=s.querySelector('.dots');let i=0,tm,x0=null;
for(let k=0;k<n;k++){const o=document.createElement('i');o.onclick=()=>go(k);d.append(o)}
function go(k){i=(k+n)%n;t.style.transform='translateX('+(-i*100)+'%)';[...d.children].forEach((o,j)=>o.classList.toggle('on',j==i));clearInterval(tm);tm=setInterval(()=>go(i+1),5000)}
s.querySelector('.pv').onclick=()=>go(i-1);s.querySelector('.nx').onclick=()=>go(i+1);
s.addEventListener('touchstart',e=>{x0=e.touches[0].clientX},{passive:true});
s.addEventListener('touchend',e=>{if(x0===null)return;const dx=e.changedTouches[0].clientX-x0;x0=null;if(Math.abs(dx)>40)go(i+(dx<0?1:-1))});
go(0)})();</script>
<?php endif;?>

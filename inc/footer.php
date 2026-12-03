<footer><div class="w">© <?=date('Y')?> <?=e(S('site_name'))?> — vertukala.ir</div></footer>
<script>document.querySelectorAll('.card').forEach(c=>{c.addEventListener('pointermove',e=>{if(e.pointerType!=='mouse')return;const r=c.getBoundingClientRect(),x=(e.clientX-r.left)/r.width-.5,y=(e.clientY-r.top)/r.height-.5;c.style.transform='perspective(800px) rotateY('+x*12+'deg) rotateX('+(-y*12)+'deg) translateZ(6px)'});c.addEventListener('pointerleave',()=>{c.style.transform=''})})</script>
</body></html>

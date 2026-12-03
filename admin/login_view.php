<!doctype html><html lang="fa" dir="rtl"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover"><title>ورود مدیریت</title>
<link rel="icon" href="/assets/logo.png"><link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/assets/login.css?v=<?=@filemtime(__DIR__.'/../assets/login.css')?>"></head>
<body class="lgx"><div class="stage"><i class="orb o1"></i><i class="orb o2"></i><i class="orb o3"></i><i class="orb o4"></i><div class="floor"></div></div>
<main class="page"><form method="post" class="lcard" id="lc">
<img class="lg" src="/assets/logo.png" alt="" onerror="this.style.display='none'">
<h1>ورود به پنل مدیریت</h1><p>برای ادامه وارد حساب خود شوید</p>
<?php if(!empty($err))echo '<div class="err">'.htmlspecialchars($err,ENT_QUOTES,'UTF-8').'</div>';?>
<div class="fld"><span>👤</span><input name="u" placeholder="نام کاربری" autocomplete="username" required></div>
<div class="fld"><span>🔒</span><input name="p" type="password" placeholder="رمز عبور" autocomplete="current-password" required></div>
<button class="go">ورود</button><a class="back" href="/">← بازگشت به فروشگاه</a></form></main>
<script>const c=document.getElementById('lc');addEventListener('pointermove',e=>{if(e.pointerType!=='mouse')return;const x=e.clientX/innerWidth-.5,y=e.clientY/innerHeight-.5;c.style.transform='rotateY('+x*12+'deg) rotateX('+(-y*12)+'deg)'});addEventListener('pointerleave',()=>{c.style.transform=''})</script>
</body></html>

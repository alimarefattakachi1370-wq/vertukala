<?php
function zp_call($path,$data){
 if(!function_exists('curl_init'))return ['ok'=>false,'msg'=>'افزونه curl روی هاست فعال نیست'];
 $ch=curl_init('https://payment.zarinpal.com/pg/v4/payment/'.$path.'.json');
 curl_setopt_array($ch,[CURLOPT_POST=>1,CURLOPT_POSTFIELDS=>json_encode($data,JSON_UNESCAPED_UNICODE),CURLOPT_RETURNTRANSFER=>1,CURLOPT_TIMEOUT=>25,CURLOPT_HTTPHEADER=>['Content-Type: application/json','Accept: application/json'],CURLOPT_USERAGENT=>'Vertukala/1.0',CURLOPT_SSL_VERIFYPEER=>true]);
 $r=curl_exec($ch);$e=curl_error($ch);curl_close($ch);
 if($r===false)return ['ok'=>false,'msg'=>'خطای اتصال: '.$e];
 $j=json_decode($r,true);
 if(isset($j['data']['code'])&&in_array((int)$j['data']['code'],[100,101],true))return ['ok'=>true,'data'=>$j['data']];
 $er=$j['errors']??[];
 return ['ok'=>false,'msg'=>'کد خطا '.($er['code']??'؟').' — '.($er['message']??'پاسخ نامعتبر')];
}

<?php
$cf=__DIR__.'/config.php';if(is_file($cf))require $cf;
if($_SERVER['REQUEST_METHOD']!=='POST'||!defined('DEPLOY_KEY')||strlen(DEPLOY_KEY)<16||!hash_equals(DEPLOY_KEY,$_POST['key']??'')){sleep(2);http_response_code(403);die('forbidden');}
$off=array_map('trim',explode(',',ini_get('disable_functions')));
if(!function_exists('shell_exec')||in_array('shell_exec',$off))die('shell_exec is disabled on this host');
$d=escapeshellarg(__DIR__);
echo shell_exec("cd $d && git fetch origin main 2>&1 && git reset --hard origin/main 2>&1");

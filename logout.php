<?php
require __DIR__.'/config/common.php';
if(!is_post()){http_response_code(405);exit('Use the sign out button.');}check_csrf();$_SESSION=[];$p=session_get_cookie_params();setcookie(session_name(),'',time()-42000,$p['path'],$p['domain'],$p['secure'],$p['httponly']);session_destroy();redirect('index.php');

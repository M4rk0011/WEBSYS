<?php
require __DIR__.'/config/common.php';require_login();$record=report_record(get('id'));$name=get('photo');
if(!preg_match('/\A[a-f0-9]{32}\.(jpg|png|webp)\z/D',$name)||!in_array($name,photos($record),true)||!is_file(evidence_dir().'/'.$name)){http_response_code(404);exit('Photo not found.');}
$mime=['jpg'=>'image/jpeg','png'=>'image/png','webp'=>'image/webp'][pathinfo($name,PATHINFO_EXTENSION)];session_write_close();header("Content-Security-Policy: default-src 'none'; sandbox");header('Content-Type: '.$mime);header('Content-Length: '.filesize(evidence_dir().'/'.$name));readfile(evidence_dir().'/'.$name);

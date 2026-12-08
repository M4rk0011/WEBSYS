<?php
require __DIR__.'/config/common.php';require_login();require_once __DIR__.'/config/directory.php';$place=directory_find('places',get('id'));$name=$place['photo_name']??'';
if(!$place||!canSeePlace($place)||!validPhotoName($name)||!is_file(placePhotoDir().'/'.$name)){http_response_code(404);exit('Photo not found.');}
session_write_close();header("Content-Security-Policy: default-src 'none'; sandbox");header('Content-Type: '.['jpg'=>'image/jpeg','png'=>'image/png','webp'=>'image/webp'][pathinfo($name,PATHINFO_EXTENSION)]);header('Content-Length: '.filesize(placePhotoDir().'/'.$name));readfile(placePhotoDir().'/'.$name);

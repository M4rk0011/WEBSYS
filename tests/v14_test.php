<?php
if(PHP_SAPI!=='cli'){http_response_code(403);exit;}
require __DIR__.'/../config/households.php';
function valid_date($v){if(!preg_match('/^\d{4}-\d{2}-\d{2}$/D',$v))return false;$d=DateTime::createFromFormat('!Y-m-d',$v);return $d&&$d->format('Y-m-d')===$v;}
function test($ok,$label){if(!$ok){fwrite(STDERR,"FAIL: $label\n");exit(1);}echo "PASS: $label\n";}
[$groups,$unassigned]=group_households([['household_no'=>' HH-01 '],['household_no'=>'hh-01'],['household_no'=>'HH-02'],['household_no'=>''],['household_no'=>'001'],['household_no'=>'1']]);
test(count($groups)===4,'Distinct household groups, including leading zeroes');
test(count($groups['hh-01']['members'])===2,'Whitespace and case normalized');
test($unassigned===1,'Blank household is not inferred');
test(resident_age('2000-12-09','2026-12-08')===25,'Age before birthday');
test(resident_age('2000-12-08','2026-12-08')===26,'Age on birthday');
test(resident_age('2027-01-01','2026-12-08')===null,'Future birthdate rejected');
test(resident_age('2000-02-30','2026-12-08')===null,'Invalid birthdate rejected');
test(resident_age('','2026-12-08')===null,'Unknown age stays unknown');
$upgrade=file_get_contents(__DIR__.'/../upgrade_v14.sql');
test(stripos($upgrade,'DROP TABLE')===false && stripos($upgrade,'INSERT INTO inhabitants')===false,'Upgrade does not delete or insert demo inhabitants');

<?php
if(PHP_SAPI!=='cli'){http_response_code(403);exit;}
// CLI-only: run php tests/import_test.php. No real resident data or database needed.
if (PHP_SAPI !== 'cli') { http_response_code(403); exit; }
require __DIR__.'/../config/directory.php';
require __DIR__.'/../config/resident_import.php';
// Identical date validation from config/common.php, without its database bootstrap.
function valid_date($v) { if(!preg_match('/^\d{4}-\d{2}-\d{2}$/D',$v))return false; $d=DateTime::createFromFormat('!Y-m-d',$v); return $d && $d->format('Y-m-d')===$v; }
function check($ok,$label) { if(!$ok) { fwrite(STDERR,"FAIL: $label\n"); exit(1); } echo "PASS: $label\n"; }
function parseFixture($content,$existing=[]) { $p=tempnam(sys_get_temp_dir(),'rbi'); file_put_contents($p,$content); try { return readResidentCsv($p,$existing); } finally { unlink($p); } }
$csv="\xEF\xBB\xBFFirst Name,Surname,Address,Date of Birth,Contact Number,Property,Registered Voter,Extra\nAda,Demo,Test street,1990-02-10,09123456789,Apartment,Yes,x\n ada ,DEMO,Other street,1990-02-10,,house,No,x\nAda,Demo,Test street,1991-02-10,,house,No,x\nMissing,,Test street,,,,,x\nBad,Date,Test street,2026-02-30,,,,x\nExisting,Person,Test street,1980-01-01,,,,x\nBad,Flag,Test street,1990-01-01,,house,maybe,x\n";
$r=parseFixture($csv,['existing|person'=>['1980-01-01']]);
check(array_column($r['items'],'status')===['ready','duplicate','ready','invalid','invalid','duplicate','invalid'],'BOM, aliases, row validation, existing and within-file duplicates');
check($r['unknown']===['extra'],'Unknown column reported');
check($r['items'][0]['record']['phone']==='09123456789','Phone leading zero retained');
check($r['items'][0]['record']['occupancy_type']==='tenant' && $r['items'][0]['record']['registered_voter']===1,'Property and flag normalized');
check(array_diff(DIRECTORIES['residents'][1],array_keys($r['items'][0]['record']))===[],'Every database field provided');
$r=parseFixture("first_name;last_name;address\nMary;Example;\"A, B\"\n");
check($r['items'][0]['record']['address']==='A, B','Semicolon separator and quoted address');
$r=parseFixture("first_name\tlast_name\taddress\nA\tB\tC\n"); check($r['items'][0]['status']==='ready','Tab separator');
$r=parseFixture("first_name,last_name,address\nA,B,C\n",['a|b'=>['1990-01-01']]); check($r['items'][0]['status']==='duplicate','Missing DOB conservatively flagged');
$r=parseFixture("first_name,last_name,address\nA,B\n"); check($r['items'][0]['status']==='invalid','Wrong column count');
try { parseFixture("name,address\nX,Y\n"); check(false,'Missing required heading'); } catch(RuntimeException $e) { check(true,'Missing required heading rejected'); }
try { parseFixture("first_name,last_name,address,First Name\nX,Y,Z,W\n"); check(false,'Duplicate heading'); } catch(RuntimeException $e) { check(true,'Duplicate heading rejected'); }
try { parseFixture("first_name,last_name,address\n".str_repeat("X,Y,Z\n",1001)); check(false,'Row cap'); } catch(RuntimeException $e) { check(true,'1,000 row cap enforced'); }
$r=parseFixture("first_name,last_name,address,birth_date,out_of_school\nYoung,Example,Street,".(date('Y')-10)."-01-01,yes\n"); check($r['items'][0]['record']['out_of_school_child']===1,'Out-of-school classification');
$r=parseFixture("first_name,last_name,address\n\"<script>alert(1)</script>\",Example,Street\n"); check($r['items'][0]['record']['first_name']==='<script>alert(1)</script>','Untrusted text is preserved as data; page output uses e()');
check(in_array('first_name',$r['matched'],true) && in_array('address',$r['matched'],true),'Detected columns returned for preview');
echo "All CSV parser tests passed. Live MySQL integration is not covered by these tests.\n";

<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/boundary.php';
date_default_timezone_set('Asia/Manila');
ini_set('session.use_strict_mode', '1');
session_set_cookie_params(['httponly'=>true,'secure'=>!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off','samesite'=>'Lax']);
session_start();
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
const RESIDENT_STARTER_PASSWORD = '1';
const STATUSES = ['pending'=>'Pending','in_progress'=>'In Progress','resolved'=>'Resolved'];
const CATEGORIES = ['sanitation'=>'Sanitation & waste','roads'=>'Roads & drainage','lighting'=>'Street lighting','noise'=>'Noise disturbance','safety'=>'Public safety','health'=>'Health & welfare','service'=>'Government service','other'=>'Other'];
const PRIORITIES = ['low'=>'Low','medium'=>'Medium','high'=>'High','critical'=>'Critical'];
const ROLES = ['admin'=>'Administrator','resident'=>'Community Resident'];
function e($value): string { return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function post($key): string { return is_string($_POST[$key] ?? null) ? trim($_POST[$key]) : ''; }
function get($key): string { return is_string($_GET[$key] ?? null) ? trim($_GET[$key]) : ''; }
function text_value($key, $max, $required=true): string {
    $value=post($key); if (($required && $value==='') || strlen($value)>$max) throw new RuntimeException('Please enter a valid '.str_replace('_',' ',$key).'.'); return $value;
}
function password_value($key): string { return is_string($_POST[$key] ?? null) ? $_POST[$key] : ''; }
function query($sql, $params=[]){ global $db; $stmt=mysqli_prepare($db,$sql); mysqli_stmt_execute($stmt,$params ?: null); return $stmt; }
function rows($sql,$params=[]): array { $stmt=query($sql,$params); $result=mysqli_stmt_get_result($stmt); $rows=mysqli_fetch_all($result,MYSQLI_ASSOC); mysqli_stmt_close($stmt); return $rows; }
function one($sql,$params=[]): ?array { return rows($sql,$params)[0] ?? null; }
function run($sql,$params=[]): void { $stmt=query($sql,$params); mysqli_stmt_close($stmt); }
function redirect($path): never { header('Location: '.$path); exit; }
function go($path,$message=''): never { if($message!=='') $_SESSION['flash']=$message; redirect($path); }
function csrf_field(): string { return '<input type="hidden" name="csrf" value="'.e($_SESSION['csrf']).'">'; }
function check_csrf(): void { if(!hash_equals($_SESSION['csrf'],post('csrf'))) { http_response_code(403); exit('Invalid form token. Reload the page.'); } }
function is_post(): bool { return $_SERVER['REQUEST_METHOD']==='POST'; }
function isAdmin(): bool { global $currentUser; return ($currentUser['role'] ?? '')==='admin'; }
function temporary_password(): string { return RESIDENT_STARTER_PASSWORD; }
function role(): string { global $currentUser; return $currentUser['role'] ?? ''; }
function require_login($required=''): void { global $currentUser; if(!$currentUser) redirect('index.php'); if($required!=='' && role()!==$required){http_response_code(403);exit('Access denied.');} }
function status_label($status): string { return STATUSES[$status] ?? ($status==='false_report'?'Closed (legacy)':(string)$status); }
function badge($status): void { $class=['pending'=>'pending','in_progress'=>'under_investigation','resolved'=>'resolved','false_report'=>'rejected'][$status] ?? ''; echo '<span class="badge '.e($class).'">'.e(status_label($status)).'</span>'; }
function fmtdate($date): string { return $date ? date('M j, Y g:i A',strtotime($date)) : '—'; }
function url($page,$params=[]): string { return $page.'.php'.($params?'?'.http_build_query($params):''); }
function ref($id): string { return 'BGL-'.str_pad((string)$id,6,'0',STR_PAD_LEFT); }
function evidence_dir(): string { return getenv('BARANGAY_STORAGE_DIR') ?: dirname(__DIR__).'/storage'; }
function photoUrl($id,$photo): string { return url('photo',['id'=>$id,'photo'=>$photo]); }
function photos($record): array { return array_values(array_filter(explode(',', $record['photos'] ?? ''))); }
function valid_date($v): bool { if(!preg_match('/^\d{4}-\d{2}-\d{2}$/D',$v))return false; $d=DateTime::createFromFormat('!Y-m-d',$v); return $d && $d->format('Y-m-d')===$v; }
function report_filters(): array { $f=[]; foreach(['q','status','category','from','to'] as $k) $f[$k]=get($k); $f['q']=substr($f['q'],0,500); if($f['status']!==''&&!isset(STATUSES[$f['status']])) $f['status']=''; if($f['category']!==''&&!isset(CATEGORIES[$f['category']]))$f['category']=''; foreach(['from','to'] as $k) if(!valid_date($f[$k]))$f[$k]=''; return $f; }
function reports($filters=[], $id=null): array {
    global $currentUser; $where=['1=1']; $params=[];
    if(!isAdmin()){ $where[]='c.resident_id=?'; $params[]=$currentUser['id']; }
    if($id!==null){$where[]='c.id=?';$params[]=$id;}
    foreach(['status','category'] as $k) if(!empty($filters[$k])){$where[]='c.'.$k.'=?';$params[]=$filters[$k];}
    if(!empty($filters['q'])){$term='%'.$filters['q'].'%';$where[]="(c.title LIKE ? OR CONCAT('BGL-',LPAD(c.id,6,'0')) LIKE ?".(isAdmin()?" OR u.full_name LIKE ? OR u.username LIKE ?":"").")";$params[]=$term;$params[]=$term;if(isAdmin()){$params[]=$term;$params[]=$term;}}
    if(!empty($filters['from'])){$where[]='c.created_at>=?';$params[]=$filters['from'].' 00:00:00';}
    if(!empty($filters['to'])){$where[]='c.created_at < DATE_ADD(?, INTERVAL 1 DAY)';$params[]=$filters['to'];}
    return rows('SELECT c.*,u.full_name,u.contact_number,u.registered_address,f.rating AS feedback_rating,f.service_rating AS feedback_service_rating,f.comment AS feedback_comment,f.created_at AS feedback_at,t.first_response_at,t.last_resolution_at FROM complaints c JOIN users u ON u.id=c.resident_id LEFT JOIN complaint_feedback f ON f.complaint_id=c.id LEFT JOIN (SELECT complaint_id,MIN(CASE WHEN first_response=1 THEN occurred_at END) AS first_response_at,MAX(CASE WHEN status=\'resolved\' AND previous_status<>\'resolved\' THEN occurred_at END) AS last_resolution_at FROM complaint_actions GROUP BY complaint_id) t ON t.complaint_id=c.id WHERE '.implode(' AND ',$where).' ORDER BY c.created_at DESC,c.id DESC',$params);
}
function report_record($id): array { require_login(); $r=ctype_digit((string)$id)?(reports([], $id)[0]??null):null; if(!$r){http_response_code(404);exit('Complaint not found.');} return $r; }
function stats(): array { global $currentUser; $where=isAdmin()?'':' WHERE resident_id=?'; $p=isAdmin()?[]:[$currentUser['id']]; return one("SELECT COUNT(*) total, COALESCE(SUM(status='pending'),0) pending, COALESCE(SUM(status='resolved'),0) resolved, COALESCE(SUM(status='in_progress'),0) in_progress, COALESCE(SUM(status='pending' OR status='in_progress'),0) unresolved, COALESCE(SUM(status='false_report'),0) legacy_closed FROM complaints".$where,$p); }
function announcements($published=true): array { return rows('SELECT * FROM announcements'.($published?' WHERE published=1':'').' ORDER BY created_at DESC,id DESC'); }
function announcementVersion($a): string { return hash('sha256', $a['title'].'|'.$a['body'].'|'.$a['type']); }
function nextAnnouncement($user): ?array { if(!$user)return null; foreach(announcements() as $a) if(($_SESSION['dismissed'][$a['id']]??'')!==announcementVersion($a))return $a; return null; }
$currentUser=isset($_SESSION['user_id'])?one('SELECT id,username,full_name,contact_number,registered_address,role,password_hash FROM users WHERE id=?',[$_SESSION['user_id']]):null;
if($currentUser && (!isset(ROLES[$currentUser['role']]) || !hash_equals(hash('sha256',$currentUser['password_hash']),$_SESSION['auth_stamp']??''))){
    $_SESSION=[];$currentUser=null;session_regenerate_id(true);$_SESSION['csrf']=bin2hex(random_bytes(32));
}
if(!$currentUser) unset($_SESSION['user_id']); else unset($currentUser['password_hash']);
$mustChangePassword = $currentUser && (!empty($_SESSION['must_change_password']) || one('SELECT user_id FROM temporary_credentials WHERE user_id=?',[$currentUser['id']])!==null);
if ($mustChangePassword && !in_array(basename($_SERVER['SCRIPT_NAME']), ['profile.php', 'logout.php'], true)) {
    redirect('profile.php');
}
$flash=$_SESSION['flash']??''; unset($_SESSION['flash']); $error=''; $authPage=false;
if(is_post() && post('action')==='dismiss-announcement') {require_login();check_csrf();$_SESSION['dismissed'][post('id')]=post('version');redirect(basename($_SERVER['SCRIPT_NAME']));}

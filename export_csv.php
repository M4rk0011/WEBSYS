<?php
require __DIR__.'/config/common.php';require_login('admin');$items=reports(report_filters());
header('Content-Type: text/csv; charset=UTF-8');header('Content-Disposition: attachment; filename="barangay-reports-'.date('Y-m-d').'.csv"');
$out=fopen('php://output','w');fwrite($out,"\xEF\xBB\xBF");
function csv_safe($value): string { $value=(string)$value;return preg_match('/^[\x00-\x20]*[=+@-]|^[\t\r\n]/',$value)?"'".$value:$value; }
fputcsv($out,['Report ID','Resident Name','Contact Number','Category','Readable Address','Status','Date Submitted'],',','"','');
foreach($items as $r)fputcsv($out,array_map('csv_safe',[ref($r['id']),$r['full_name'],$r['contact_number'],CATEGORIES[$r['category']],$r['address'],status_label($r['status']),$r['created_at']]),',','"','');fclose($out);

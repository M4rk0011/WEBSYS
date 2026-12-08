<?php
// Group existing RBI numbers; blank household numbers are not inferred from names.
function group_households($residents): array {
    $groups=[];$unassigned=0;
    foreach($residents as $r){
        $number=trim($r['household_no']);
        if($number===''){$unassigned++;continue;}
        $key=strtolower($number);
        if(!isset($groups[$key]))$groups[$key]=['number'=>$number,'members'=>[]];
        $groups[$key]['members'][]=$r;
    }
    ksort($groups,SORT_NATURAL|SORT_FLAG_CASE);
    return [$groups,$unassigned];
}
function resident_age($birth,$today=null): ?int {
    $today=$today??date('Y-m-d');
    if(!valid_date($birth)||$birth>$today)return null;
    return (new DateTimeImmutable($birth))->diff(new DateTimeImmutable($today))->y;
}

<?php
// Metrics are derived from actual recorded actions, never from the last edit time.
function elapsed_seconds($start,$end): ?int {
    if(!$start || !$end)return null;
    $a=strtotime($start);$b=strtotime($end);
    return $a!==false && $b!==false && $b >= $a ? $b-$a : null;
}
function resolution_seconds(array $r): ?int {
    return $r['status']==='resolved'?elapsed_seconds($r['created_at'],$r['last_resolution_at']):null;
}
function duration_label($seconds): string {
    if($seconds===null)return 'Not recorded';
    $minutes=(int)floor($seconds/60);
    if($minutes===0)return 'Under 1 min';
    $days=intdiv($minutes,1440);$hours=intdiv($minutes%1440,60);$mins=$minutes%60;
    return trim(($days?$days.'d ':'').($hours?$hours.'h ':'').($mins?$mins.'m':''));
}
function service_metrics(array $items): array {
    $counts=array_fill_keys(['pending','in_progress','resolved'],0);
    $legacy=0;$responses=[];$resolutions=[];$ratings=[];$services=[];
    foreach($items as $r){
        if(isset($counts[$r['status']]))$counts[$r['status']]++;else {$legacy++;continue;}
        $response=elapsed_seconds($r['created_at'],$r['first_response_at']);
        if($response!==null)$responses[]=$response;
        $resolution=resolution_seconds($r);
        if($resolution!==null)$resolutions[]=$resolution;
        if($r['feedback_at']!==null){$ratings[]=(int)$r['feedback_rating'];$services[]=(int)$r['feedback_service_rating'];}
    }
    $total=count($items);$valid=$total-$legacy;
    return ['total'=>$total,'counts'=>$counts,'unresolved'=>$counts['pending']+$counts['in_progress'], 'valid'=>$valid,'legacy_closed'=>$legacy,
        'resolution_rate'=>$valid?100*$counts['resolved']/$valid:null,
        'average_response'=>$responses?array_sum($responses)/count($responses):null,'response_count'=>count($responses),
        'average_resolution'=>$resolutions?array_sum($resolutions)/count($resolutions):null,'resolution_count'=>count($resolutions),
        'average_rating'=>$ratings?array_sum($ratings)/count($ratings):null,'average_service'=>$services?array_sum($services)/count($services):null,'rated_count'=>count($ratings)];
}

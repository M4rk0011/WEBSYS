<div class="grid cards">
<section class="card"><span>Unresolved complaints</span><strong class="metric"><?= $metrics['unresolved'] ?></strong><small>Pending + In Progress</small></section>
<section class="card"><span>Resolution rate</span><strong class="metric"><?= $metrics['resolution_rate']===null?'—':e(number_format($metrics['resolution_rate'],1).'%') ?></strong><small><?= $metrics['counts']['resolved'] ?> of <?= $metrics['valid'] ?> active-workflow reports</small></section>
<section class="card"><span>Average response time</span><strong class="metric"><?= e(duration_label($metrics['average_response'])) ?></strong><small><?= $metrics['response_count'] ?> with recorded first response</small></section>
<section class="card"><span>Average resolution time</span><strong class="metric"><?= e(duration_label($metrics['average_resolution'])) ?></strong><small><?= $metrics['resolution_count'] ?> of <?= $metrics['counts']['resolved'] ?> resolved with recorded completion</small></section>
</div>
<p class="muted">Response time is measured from submission to the first recorded admin action. Resolution time is measured from submission to the latest recorded transition into Resolved, for currently resolved reports. Older actions without recorded timestamps are excluded from time averages. Older closed records from the previous workflow are kept for history and excluded from the resolution rate.</p>

<?php if($metrics['legacy_closed']): ?><p class="muted"><?= $metrics['legacy_closed'] ?> older closed record(s) included in the total but excluded from active-workflow statistics.</p><?php endif; ?>

<?php
require __DIR__.'/config/common.php';require_login();$page='complaints';$pageTitle=isAdmin()?'Complaint list':'My submitted complaints';$filters=report_filters();$items=reports($filters);require __DIR__.'/partials/header.php';
?>
<section class="card"><p class="muted">Use this page to find complaints quickly. Pending means the complaint was received but no action has been recorded yet. In Progress means barangay action is ongoing. Resolved means the concern was completed.</p><?php require __DIR__.'/partials/filters.php'; ?></section>
<section class="card"><div class="section-title"><h2><?= e($pageTitle) ?></h2><span class="badge"><?= count($items) ?> report(s)</span></div><?php require __DIR__.'/partials/complaint-table.php'; ?></section>
<?php require __DIR__.'/partials/footer.php'; ?>

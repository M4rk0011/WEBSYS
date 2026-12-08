<?php
require __DIR__.'/config/common.php';
require_login('admin');
$record = report_record(get('id'));
$documentTitle = 'Concern record · '.ref($record['id']);
$returnUrl = url('details', ['id' => $record['id']]);
$fields = [
    'Reporting resident' => $record['full_name'],
    'Contact number' => $record['contact_number'],
    'Date received' => fmtdate($record['created_at']),
    'Status' => status_label($record['status']),
    'Category' => CATEGORIES[$record['category']] ?? $record['category'],
    'Priority' => PRIORITIES[$record['severity']] ?? $record['severity'],
    'Reported location' => $record['address'],
];
require __DIR__.'/partials/print-header.php';
?>
<dl><?php foreach ($fields as $label => $value): ?>
    <div><dt><?= e($label) ?></dt><dd><?= e($value ?: '—') ?></dd></div>
<?php endforeach; ?></dl>
<h2><?= e($record['title']) ?></h2>
<p><?= nl2br(e($record['description'])) ?></p>
<h2>Latest action taken</h2>
<p><?= nl2br(e($record['verification_note'] ?: 'No action note recorded.')) ?></p>
</main></body></html>

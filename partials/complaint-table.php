<?php if (!$items): ?>
<p class="empty">No complaints match this view.</p>
<?php else: ?>
<div class="table-wrap"><table class="concern-list">
<thead><tr><th>Reference / concern</th><?php if (isAdmin()): ?><th>Resident</th><?php endif; ?>
<th>Priority</th><th>Status</th><th>Readable address</th><th>Date submitted</th><th>Action</th></tr></thead>
<tbody>
<?php foreach ($items as $complaint):
    $detailUrl = url('details', ['id' => $complaint['id']]); ?>
<tr>
    <td><a href="<?= e($detailUrl) ?>"><?= e(ref($complaint['id'])) ?></a><br><strong><?= e($complaint['title']) ?></strong></td>
    <?php if (isAdmin()): ?><td data-label="Resident"><?= e($complaint['full_name']) ?></td><?php endif; ?>
    <td data-label="Priority"><?= e(PRIORITIES[$complaint['severity']]) ?></td>
    <td data-label="Status"><?php badge($complaint['status']); ?>
        <?php if ($complaint['feedback_at'] !== null): ?><br><small>Feedback submitted</small>
        <?php elseif (!isAdmin() && $complaint['status'] === 'resolved'): ?><br><a href="<?= e($detailUrl) ?>#resolution-feedback">Rate resolution</a><?php endif; ?>
    </td>
    <td data-label="Address"><?= e($complaint['address']) ?></td>
    <td data-label="Submitted"><?= e(fmtdate($complaint['created_at'])) ?></td>
    <td><div class="concern-actions">
        <a class="button" href="<?= e($detailUrl) ?>"><?= isAdmin() ? 'Manage' : 'View details' ?></a>
        <?php if (isAdmin()): ?>
        <a class="button" href="<?= e(url('print_concern', ['id' => $complaint['id']])) ?>">Print concern</a>
        <?php endif; ?>
    </div></td>
</tr>
<?php endforeach; ?>
</tbody></table></div>
<?php endif; ?>

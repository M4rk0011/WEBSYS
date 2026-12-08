<form method="get" class="filters">
<label><?= isAdmin()?'Search resident, concern or reference':'Search title or reference' ?><input type="text" name="q" value="<?= e($filters['q']) ?>" maxlength="500" placeholder="Type a name, concern, or reference number"></label>
<label>Status<select name="status"><option value="">All statuses</option><?php foreach(STATUSES as $key=>$label): ?><option value="<?= e($key) ?>" <?= $filters['status']===$key?'selected':'' ?>><?= e($label) ?></option><?php endforeach; ?></select></label>
<label>Category<select name="category"><option value="">All categories</option><?php foreach(CATEGORIES as $key=>$label): ?><option value="<?= e($key) ?>" <?= $filters['category']===$key?'selected':'' ?>><?= e($label) ?></option><?php endforeach; ?></select></label>
<label>Submitted from<input type="date" name="from" value="<?= e($filters['from']) ?>"></label>
<label>Submitted through<input type="date" name="to" value="<?= e($filters['to']) ?>"></label>
<button class="primary">Search / apply filters</button><a class="button" href="<?= e($page) ?>.php">Clear</a>
<?php if(isAdmin() && $page==='reports'): ?><a class="button" href="<?= e(url('print_report',$filters)) ?>">Open printable report</a><a class="button" href="<?= e(url('export_csv',$filters)) ?>">Download CSV</a><?php endif; ?>
</form>

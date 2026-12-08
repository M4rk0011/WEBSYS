<?php if ($matchingCount > 0): ?>
<nav class="pagination" aria-label="Result pages">
    <span>Showing <?= ($listPage-1)*$pageSize+1 ?>–<?= min($listPage*$pageSize,$matchingCount) ?> of <?= number_format($matchingCount) ?></span>
    <div class="page-links">
        <?php if ($listPage > 1): ?><a class="button" href="<?= e(url($paginationUrl,$paginationParams+['p'=>1])) ?>">First</a><a class="button" href="<?= e(url($paginationUrl,$paginationParams+['p'=>$listPage-1])) ?>">Previous</a><?php endif; ?>
        <span aria-current="page">Page <?= $listPage ?> of <?= $pageCount ?></span>
        <?php if ($listPage < $pageCount): ?><a class="button" href="<?= e(url($paginationUrl,$paginationParams+['p'=>$listPage+1])) ?>">Next</a><a class="button" href="<?= e(url($paginationUrl,$paginationParams+['p'=>$pageCount])) ?>">Last</a><?php endif; ?>
    </div>
</nav>
<?php endif; ?>

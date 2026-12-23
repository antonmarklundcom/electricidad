<?php
/** A comparison table: $infoTable = ['head' => string[], 'rows' => string[][], 'note'? => string]. */
declare(strict_types=1);
?>
<div class="table-scroll mt-4" tabindex="0" role="region" aria-label="<?= e($infoTableLabel ?? '') ?>">
  <table class="compare-table<?= count($infoTable['head']) < 4 ? ' compare-table--narrow' : '' ?>">
    <thead><tr><?php foreach ($infoTable['head'] as $infoCell): ?><th scope="col"><?= e($infoCell) ?></th><?php endforeach; ?></tr></thead>
    <tbody>
      <?php foreach ($infoTable['rows'] as $infoRow): ?>
        <tr><?php foreach ($infoRow as $infoIndex => $infoCell): ?><?php if ($infoIndex === 0): ?><th scope="row"><?= e($infoCell) ?></th><?php else: ?><td><?= e($infoCell) ?></td><?php endif; ?><?php endforeach; ?></tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php if (!empty($infoTable['note'])): ?><p class="note"><?= e($infoTable['note']) ?></p><?php endif; ?>
<?php unset($infoTable, $infoTableLabel, $infoCell, $infoRow, $infoIndex); ?>

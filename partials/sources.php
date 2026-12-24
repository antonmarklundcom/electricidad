<?php
/** Source list under a guide or article: $sourceList = [['label' => ..., 'url' => ...], ...]. */
declare(strict_types=1);
?>
<?php if (!empty($sourceList)): ?>
  <div class="prose">
    <h2>Fuentes</h2>
    <ul>
      <?php foreach ($sourceList as $sourceItem): ?>
        <li><a href="<?= e($sourceItem['url']) ?>" rel="noopener"><?= e($sourceItem['label']) ?></a></li>
      <?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>
<?php unset($sourceList, $sourceItem); ?>

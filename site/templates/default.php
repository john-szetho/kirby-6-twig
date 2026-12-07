<?php
$backUrl = $page->parent() ? $page->parent()->url() : $site->url();
?>
<?php snippet('_Head'); ?>

<body>
  <div class="site">
    <a href="<?= $backUrl ?>">← Back</a>
    <?= $site->title() ?>
    <?= $page->main_blocks()->toBlocks() ?>
  </div>
</body>
<?php snippet('_Scripts') ?>
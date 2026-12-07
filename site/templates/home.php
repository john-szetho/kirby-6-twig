<?php snippet('_Head'); ?>

<body>
  <div class="site">
    <?php snippet('Header') ?>
    <div class="main-blocks">
      <?= $page->main_blocks()->toBlocks() ?>
    </div>
  </div>
</body>

<?php snippet('_Scripts') ?>
<?php $backUrl = $page->parent() ? $page->parent()->url() : $site->url(); ?>

<header>
  <div class="site-title">
    <div>
      <a href="<?= $site->url() ?>"><?= $site->title() ?></a>
    </div>
    <?php if ($page != "home") : ?>
      <div class="back">
        <a href="<?= $backUrl ?>">← Back</a>
      </div>
    <?php endif ?>
  </div>
  <nav>
    <?php foreach ($site->children()->listed() as $menuPage): ?>
      <a href="<?= $menuPage->url() ?>" class="<?= $menuPage->isActive() ? 'active' : '' ?>"><?= $menuPage->title()->html() ?></a>
    <?php endforeach ?>
  </nav>
</header>
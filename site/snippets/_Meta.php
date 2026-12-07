<meta charset="UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $site->title() ?></title>
<link rel="icon" type="image/png" href="<?= $site->url() ?>/dist/assets/img/favicon.png?v=0.0">
<meta name="title" content="<?php if ($page->meta_title()->isNotEmpty()) : ?><?= $page->meta_title() ?><?php else : ?><?= $site->title() ?><?php endif ?>" />
<meta name="description" content="<?php if ($page->meta_description()->isNotEmpty()) : ?><?= $page->meta_description() ?><?php else : ?><?= $site->meta_description() ?><?php endif ?>" />

<meta property="og:type" content="website" />
<meta property="og:url" content="<?= $page->url() ?>" />
<meta property="og:title" content="<?php if ($page->meta_title()->isNotEmpty()) : ?><?= $page->meta_title() ?><?php else : ?><?= $site->title() ?><?php endif ?>" />
<meta property="og:description" content="<?php if ($page->meta_description()->isNotEmpty()) : ?><?= $page->meta_description() ?><?php else : ?><?= $site->meta_description() ?><?php endif ?>" />
<meta property="og:image" content="<?php if ($page->meta_img()->isNotEmpty()) : ?><?= $page->meta_img()->toFile()->url() ?><?php else : ?><?= $site->meta_img()->toFile()->url() ?><?php endif ?>" />

<meta property="twitter:card" content="summary_large_image" />
<meta property="twitter:url" content="<?= $page->url() ?>" />
<meta property="twitter:title" content="<?php if ($page->meta_title()->isNotEmpty()) : ?><?= $page->meta_title() ?><?php else : ?><?= $site->title() ?><?php endif ?>" />
<meta property="twitter:description" content="<?php if ($page->meta_description()->isNotEmpty()) : ?><?= $page->meta_description() ?><?php else : ?><?= $site->meta_description() ?><?php endif ?>" />
<meta property="twitter:image" content="<?php if ($page->meta_img()->isNotEmpty()) : ?><?= $page->meta_img()->toFile()->url() ?><?php else : ?><?= $site->meta_img()->toFile()->url() ?><?php endif ?>" />
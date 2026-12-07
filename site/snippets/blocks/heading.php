<?php
$level = $block->level()->or('h2');
$textAlign = $block->text_align();
$alignment = $textAlign != 'left' ? 'class="' . $textAlign . '"' : '';
?>

<<?= $level ?> <?= $alignment ?>><?= $block->text() ?></<?= $level ?>>
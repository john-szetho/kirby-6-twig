<?php snippet('_Head'); ?>

<?php
$textAlign = $block->text_align();
$textSize = $block->text_size();
$alignment = $textAlign != 'left' ? $textAlign : '';
$size = $textSize != 'normal' ? $textSize : '';
$attr = trim($alignment . ' ' . $size);
?>
<p <?= $attr ? 'class="' . $attr . '"' : '' ?>>
  <?= $block->text()->inline() ?>
</p>
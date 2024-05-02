<?php
$class = $class ?? '';
$type = $type ?? 'link';
$color = $color ?? 'slate';
$applyClass = ($type == 'link') ? "font-medium text-$color-600 dark:text-$color-500 hover:underline" : "px-3 py-2 text-xs font-medium text-center text-white bg-$color-700 rounded-lg hover:bg-$color-800 focus:ring-4 focus:outline-none focus:ring-$color-300 dark:bg-$color-600 dark:hover:bg-$color-700 dark:focus:ring-$color-800 $class";
?>
<a href="<?= $href ?? '#' ?>" class="<?= $applyClass ?>">
    <?= $content ?? 'Click Me' ?>
</a>
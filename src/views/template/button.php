<?php 
$color = $color ?? 'slate';
$class = $class ?? '';
$attributes = [
    'type' => $type ?? 'button',
    'class' => "px-3 py-2 text-xs font-medium text-center text-white bg-$color-700 rounded-lg hover:bg-$color-800 focus:ring-4 focus:outline-none focus:ring-$color-300 dark:bg-$color-600 dark:hover:bg-$color-700 dark:focus:ring-$color-800 " . $class,
];
?>
<button 
    type="<?= $attributes['type'] ?>" 
    <?= isset($name) ? "name='$name'" : '' ?>
    <?= isset($value) ? "value='$value'" : '' ?>
    <?= isset($form) ? "form='$form'" : '' ?>
    class="<?= $attributes['class'] ?>">
    <?= $content ?? 'Click Me' ?>
</button>
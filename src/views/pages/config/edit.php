<!DOCTYPE html>
<html lang="en">
<?php template('head') ?>
<body>
    <?php template('nav') ?>
    <div class="mx-auto max-w-6xl">
        <h1 class="block font-bold">Edit Config</h1>
        <form action="/configs/<?=$config?->id?>/update" method="POST">
            <div class="mb-4">
                <label for="field_key" 
                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Key</label>
                <?php template('input', ['name' => 'key', 'id' => 'field_key', 'value' => $config?->field_key]); ?>
            </div>
            <div class="mb-4">
                <label for="field_value" 
                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Value</label>
                <?php template('input', ['name' => 'value', 'id' => 'field_value', 'value' => $config?->field_value]); ?>
            </div>
            <?php template('button', ['content' => 'Simpan', 'type' => 'submit']); ?>
        </form>
    </div>
</body>
</html>
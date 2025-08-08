<!DOCTYPE html>
<html lang="en">
<?php template('head') ?>
<body>
    <?php template('nav') ?>
    <div class="mx-auto max-w-6xl">
        <h1 class="block font-bold">Tambah Config</h1>
        <form action="/configs/store" method="POST">
            <div class="mb-4">
                <label for="nama" 
                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Key</label>
                <?php template('input', ['name' => 'key', 'id' => 'nama']); ?>
            </div>
            <div class="mb-4">
                <label for="username" 
                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Value</label>
                <?php template('input', ['name' => 'value', 'id' => 'username']); ?>
            </div>
            <?php template('button', ['content' => 'Simpan', 'type' => 'submit']); ?>
        </form>
    </div>
</body>
</html>
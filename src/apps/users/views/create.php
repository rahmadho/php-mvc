<!DOCTYPE html>
<html lang="en">
<?php view(template('head')) ?>
<body>
    <?php view(template('nav')); ?>
    <div class="mx-auto max-w-6xl">
        <h1 class="block font-bold">Tambah User</h1>
        <form action="/users/store" method="POST">
            <div class="mb-4">
                <label for="nama" 
                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Nama</label>
                <?php view(template('input'), ['name' => 'nama', 'id' => 'nama']); ?>
            </div>
            <div class="mb-4">
                <label for="username" 
                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Username</label>
                <?php view(template('input'), ['name' => 'username', 'id' => 'username']); ?>
            </div>
            <div class="mb-4">
                <label for="password" 
                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">password</label>
                <?php view(template('input'), ['type' => 'password', 'name' => 'password', 'id' => 'password']); ?>
            </div>
            <?php view(template('button'), ['content' => 'Simpan', 'type' => 'submit']); ?>
        </form>
    </div>
</body>
</html>
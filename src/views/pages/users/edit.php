<!DOCTYPE html>
<html lang="en">
<?php template('head') ?>
<body>
    <?php template('nav') ?>
    <div class="mx-auto max-w-6xl">
        <h1 class="block font-bold">Edit User</h1>
        <div>ID: <?=$user?->id?></div>
        <form action="/users/<?=$user?->id?>/update" method="POST">
            <div class="mb-4">
                <?php template('label', ['for' => 'nama', 'content' => 'Nama']); ?>
                <?php template('input', ['name' => 'nama', 'id' => 'nama', 'value' => $user?->nama]); ?>
            </div>
            <div class="mb-4">
                <?php template('label', ['for' => 'password', 'content' => 'Password']); ?>
                <?php template('input', ['type' => 'password', 'name' => 'password', 'id' => 'password']); ?>
            </div>
            <?php template('button', ['content' => 'Simpan', 'type' => 'submit']); ?>
        </form>
    </div>
</body>
</html>
<!DOCTYPE html>
<html lang="en">
<?php view(template('head')) ?>
<body>
    <?php view(template('nav')); ?>
    <div class="mx-auto max-w-6xl">
        <h1 class="block font-bold">Edit User</h1>
        <div>ID: <?=$user?->id?></div>
        <form action="/users/<?=$user?->id?>/update" method="POST">
            <div class="mb-4">
                <?php view(template('label'), ['for' => 'nama', 'content' => 'Nama']); ?>
                <?php view(template('input'), ['name' => 'nama', 'id' => 'nama', 'value' => $user?->nama]); ?>
            </div>
            <div class="mb-4">
                <?php view(template('label'), ['for' => 'password', 'content' => 'Password']); ?>
                <?php view(template('input'), ['type' => 'password', 'name' => 'password', 'id' => 'password']); ?>
            </div>
            <?php view(template('button'), ['content' => 'Simpan', 'type' => 'submit']); ?>
        </form>
    </div>
</body>
</html>
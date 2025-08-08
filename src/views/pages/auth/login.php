<!DOCTYPE html>
<html lang="en">
<?php template('head') ?>
<body>
    <div class="mx-auto max-w-sm">
        <h1 class="text-2xl text-center">Login</h1>
        <form action="" method="POST">
            <div class="mb-4">
                <label for="username" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Username</label>
                <?php template('input', ['name' => 'username', 'id' => 'username']); ?>
            </div>
            <div class="mb-4">
                <label for="password" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Password</label>
                <?php template('input', ['type' => 'password', 'name' => 'password', 'id' => 'password']); ?>
            </div>

            <?php template('button', ['content' => 'Sign In', 'type' => 'submit', 'color' => null, 'class' => 'w-full']); ?>
        </form>
        <?php if ($flash = flash('info')): ?>
            <?php template('alert', ['content' => $flash, 'color' => 'blue']) ?>
        <?php endif ?>
        <?php if ($flash = flash('error')): ?>
            <?php template('alert', ['content' => $flash, 'color' => 'red']) ?>
        <?php endif ?>
    </div>
</body>
</html>
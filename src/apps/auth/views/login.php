<!DOCTYPE html>
<html lang="en">
<?php view(template('head'), ['title' => 'Login']); ?>
<body>
    <div class="mx-auto max-w-sm">
        <h1 class="text-2xl text-center">Login</h1>
        <form action="/auth/signin" method="POST">
            <div class="mb-4">
                <label for="username" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Username</label>
                <?php view(template('input'), ['name' => 'username', 'id' => 'username']); ?>
            </div>
            <div class="mb-4">
                <label for="password" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Password</label>
                <?php view(template('input'), ['name' => 'password', 'type' => 'password', 'id' => 'password']); ?>
            </div>

            <?php view(template('button'), ['content' => 'Sign In', 'type' => 'submit', 'color' => null, 'class' => 'w-full']); ?>
        </form>
    </div>
</body>
</html>
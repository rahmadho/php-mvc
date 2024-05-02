<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <?= loadCss('css/style.css') ?>
</head>
<body>
    <?php view(template('nav')); ?>
    <div class="mx-auto max-w-6xl">
        <h1 class="block font-bold">Profil User</h1>
        <?php if ($flash = flash('info')): ?>
            <?php view(template('alert'), ['content' => $flash, 'color' => 'red']); ?>
        <?php endif ?>
        <div class="block">
            <div class="font-medium text-sm">Username</div>
            <p class="font-thin"><?= $user?->username ?></p>
            <div class="font-medium text-sm">Nama</div>
            <p class="font-thin"><?= $user?->nama ?></p>
        </div>
    </div>
</body>
</html>
<!DOCTYPE html>
<html lang="en">
<?php view(template('head')) ?>
<body>
    <?php view(template('nav')); ?>
    <div class="mx-auto max-w-6xl">
        <h1 class="block font-bold">Data User</h1>
        <?php if ($flash = flash('info')): ?>
            <?php view(template('alert'), ['content' => $flash, 'color' => 'blue']); ?>
        <?php endif ?>
        <?php if ($flash = flash('error')): ?>
            <?php view(template('alert'), ['content' => $flash, 'color' => 'red']); ?>
        <?php endif ?>
        <?php view(template('link'), ['href' => '/users/create', 'content' => 'Tambah', 'type' => 'button']); ?>
        <table>
            <thead>
                <th>No</th>
                <th>Nama</th>
                <th>Username</th>
                <th>#</th>
            </thead>
            <tbody>
                <?php 
                foreach ($data as $index => $item) {
                    $no = $index +=1;
                    echo "<tr>";
                        echo "<td class=\"px-1 py-2\">{$no}</td>";
                        echo "<td class=\"px-1 py-2\">{$item->nama}</td>";
                        echo "<td class=\"px-1 py-2\">{$item->username}</td>";
                        echo "<td class=\"px-1 py-2\">";
                            view(template('link'), ['href' => "/users/{$item->id}/edit", 'content' => 'Edit', 'type' => 'link']);
                            view(template('link'), ['href' => "/users/{$item->id}/delete", 'content' => 'Hapus', 'type' => 'button', 'color' => 'red']);
                        echo "</td>";
                    echo "</tr>";
                }
                ?>
            </tbody>
        </table>
</body>
</html>
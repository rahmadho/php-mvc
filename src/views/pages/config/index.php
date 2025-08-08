<!DOCTYPE html>
<html lang="en">
<?php template('head') ?>
<body>
    <?php template('nav') ?>
    <div class="mx-auto max-w-6xl">
        <h1 class="block font-bold">Data Config</h1>
        <?php if ($flash = flash('info')): ?>
            <?php template('alert', ['content' => $flash, 'color' => 'blue']) ?>
        <?php endif ?>
        <?php if ($flash = flash('error')): ?>
            <?php template('alert', ['content' => $flash, 'color' => 'red']) ?>
        <?php endif ?>
        <?php template('link', ['href' => '/configs/create', 'content' => 'Tambah', 'type' => 'button']) ?>
        <table>
            <thead>
                <th>No</th>
                <th>Key</th>
                <th>Value</th>
                <th>#</th>
            </thead>
            <tbody>
                <?php 
                foreach ($data as $index => $item) {
                    $no = $index +=1;
                    echo "<tr>";
                        echo "<td class=\"px-1 py-2\">{$no}</td>";
                        echo "<td class=\"px-1 py-2\">{$item->field_key}</td>";
                        echo "<td class=\"px-1 py-2\">{$item->field_value}</td>";
                        echo "<td class=\"px-1 py-2\">";
                            template('link', ['href' => "/configs/{$item->id}/edit", 'content' => 'Edit', 'type' => 'link']);
                            template('link', ['href' => "/configs/{$item->id}/delete", 'content' => 'Hapus', 'type' => 'button', 'color' => 'red']);
                        echo "</td>";
                    echo "</tr>";
                }
                ?>
            </tbody>
        </table>
</body>
</html>
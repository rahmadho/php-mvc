<!DOCTYPE html>
<html lang="en">
<?php view(template('head')) ?>
<body>
    <?php view(template('nav')); ?>
    <div class="mx-auto max-w-6xl">
        
    <div class="my-8"></div>
        
        <?php view(__DIR__."/comparison.php", ['comparison' => $comparison]); ?>

        <div class="my-8"></div>

        <h1 class="mb-3 block font-bold">Normalisasi</h1>
        <div class="relative overflow-x-auto">
            <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                    <tr>
                        <th class="px-6 py-3">Kriteria</th>
                        <?php foreach($comparison->comparison_matrix as $item): ?>
                            <th class="px-6 py-3"><?= $item->name ?></th>
                        <?php endforeach ?>
                        <th class="px-6 py-3 bg-gray-500 text-white">Bobot Sintesa</th>
                        <th class="px-6 py-3 bg-gray-500 text-white">Bobot Prioritas</th>
                        <th class="px-6 py-3 bg-gray-500 text-white">Ukuran Konsistensi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $rows = [];
                    foreach($comparison->comparison_matrix as $i => $item): 
                    ?>
                        <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                            <td class="px-6 py-4 font-medium bg-gray-50 text-gray-900 whitespace-nowrap dark:text-white">
                                <?= $item->name ?>
                            </td>
                            <?php foreach($item->compare as $index => $value): ?>
                                <td class="px-6 py-4"><?= $comparison->normalize_matrix[$i][$index] ?></td>
                            <?php endforeach ?>
                            <td class="px-6 py-4"><?= $comparison->normalize_sintesa_weight[$i] ?></td>
                            <td class="px-6 py-4"><?= $comparison->normalize_weight[$i] ?></td>
                            <td class="px-6 py-4"><?= $comparison->cm[$i] ?></td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>

        <div class="my-8"></div>

        <h1 class="mb-3 block font-bold">Nilai Eigen Maksimum</h1>
        <?= $comparison->lamda_max ?>

        <div class="my-8"></div>

        <h1 class="mb-4 block font-bold">Index Konsistensi</h1>
        <?= $comparison->ci ?>

        <div class="my-8"></div>

        <h1 class="mb-4 block font-bold">Rasio Konsistensi</h1>
        <?= $comparison->cr ?> (<?= $comparison->consist ? 'Konsisten' : 'Tidak Konsisten' ?>)

        <div class="my-8"></div>
        <?php 
            view(__DIR__."/data-alternatif.php", [
                'kriteria' => $kriteria,
                'alternatif' => $alternatif,
                'matrix' => $data_alternatif->matrix
            ]); 
        ?>
        <?php foreach($kriteria as $c): ?>
            <div class="my-8"></div>
            <?php 
                view(__DIR__."/matrix-alternatif.php", [
                    'kriteria' => $c,
                    'alternatif' => $alternatif,
                    'matrix' => $matrix_alternatif
                ]); 
            ?>
        <?php endforeach ?>
    </div>
</body>
</html>
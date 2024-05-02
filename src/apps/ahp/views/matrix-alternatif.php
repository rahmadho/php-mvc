<h1 class="mb-3 block font-bold"><?= $kriteria->name ?></h1>
<div class="relative overflow-x-auto">
    <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
            <tr>
                <th class="px-6 py-3 uppercase"><?= $kriteria->name ?></th>
                <?php foreach($alternatif as $item): ?>
                    <th class="px-6 py-3"><?= $item->name ?></th>
                <?php endforeach ?>
            </tr>
        </thead>
        <tbody>
            <?php 
            $total = [];
            foreach($alternatif as $item): 
            ?>
                <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                    <td class="px-6 py-4 font-medium bg-gray-50 text-gray-900 whitespace-nowrap dark:text-white">
                        <?= $item->name ?>
                    </td>
                    <?php 
                    foreach($alternatif as $a): 
                        $total[$a->id][$item->id] = $matrix[$kriteria->id][$item->id][$a->id];
                    ?>
                        <td class="px-6 py-4"><?= $matrix[$kriteria->id][$item->id][$a->id] ?> </td>
                    <?php endforeach ?>
                </tr>
            <?php endforeach ?>
            
            <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                <td class="px-6 py-4 font-bold bg-gray-50">Total</td>
                <?php foreach($total as $val): ?>
                    <td class="px-6 py-4 font-semibold">
                        <?= array_sum($val) ?>
                    </td>
                <?php endforeach ?>
            </tr>
        </tbody>
    </table>
    
    <div class="my-3"></div>

    <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
        <thead class="text-xs text-gray-700 uppercase bg-gray-400 dark:bg-gray-700 dark:text-gray-400">
            <tr>
                <th class="px-6 py-3 uppercase">Normalisasi <?= $kriteria->name ?></th>
                <?php foreach($alternatif as $item): ?>
                    <th class="px-6 py-3"><?= $item->name ?></th>
                <?php endforeach ?>
                <th class="px-6 py-3">Eigen Vector</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            foreach($alternatif as $item): 
                $eigenVector = 0;
            ?>
                <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                    <td class="px-6 py-4 font-medium bg-gray-400 text-gray-900 whitespace-nowrap dark:text-white">
                        <?= $item->name ?>
                    </td>
                    <?php 
                    foreach($alternatif as $a): 
                        $normal = $matrix[$kriteria->id][$item->id][$a->id] / array_sum($total[$a->id]);
                        $eigenVector += $normal;
                    ?>
                        <td class="px-6 py-4">
                            <?= $normal ?> 
                        </td>
                    <?php endforeach ?>
                    <td class="px-6 py-4">
                        <?= $eigenVector / count($alternatif) ?> 
                    </td>
                </tr>
            <?php endforeach ?>
            <tr class="px-6 py-4 font-medium bg-gray-400 text-gray-900 whitespace-nowrap dark:text-white">
                <td class="px-6 py-4">Bobot</td>
                <?php
                $c1 = 0;
                $normal = 0;
                foreach($alternatif as $a): 
                    $normal = min($matrix[$kriteria->id][$a->id]);
                    // $normal = $matrix[$kriteria->id][$item->id][$a->id] / array_sum($total[$a->id]);
                    // $eigenVector += $normal;
                ?>
                    <td class="px-6 py-4">
                        <?= $normal ?> 
                    </td>
                <?php endforeach ?>
            </tr>
        </tbody>
    </table>
</div>

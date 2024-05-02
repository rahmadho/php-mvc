<h1 class="mb-3 block font-bold">Perbandingan Kriteria Berpasangan</h1>
<div class="relative overflow-x-auto">
    <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
            <tr>
                <th class="px-6 py-3">Kriteria</th>
                <?php foreach($comparison->comparison_matrix as $item): ?>
                    <th class="px-6 py-3"><?= $item->name ?></th>
                <?php endforeach ?>
            </tr>
        </thead>
        <tbody>
            <?php foreach($comparison->comparison_matrix as $item): ?>
                <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                    <td class="px-6 py-4 font-medium bg-gray-50 text-gray-900 whitespace-nowrap dark:text-white">
                        <?= $item->name ?>
                    </td>
                    <?php foreach($item->compare as $c): ?>
                        <td class="px-6 py-4"><?= $c ?> </td>
                    <?php endforeach ?>
                </tr>
            <?php endforeach ?>
            <?php $total = 0 ?>
            <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                <td class="px-6 py-4 font-bold bg-gray-50">Total</td>
                <?php foreach($comparison->comparison_matrix as $index => $item): ?>
                    <td class="px-6 py-4 font-semibold">
                        <?= $comparison->comparison_sum_y[$index] ?>
                    </td>
                <?php endforeach ?>
            </tr>
        </tbody>
    </table>
</div>
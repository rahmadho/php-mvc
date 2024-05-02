<!DOCTYPE html>
<html lang="en">
<?php view(template('head'), ['title' => 'Nilai Perbandingan Kriteria']) ?>
<body>
    <?php view(template('nav')); ?>
    <div class="mx-auto max-w-6xl">
        <div class="flex justify-between items-center">
            <h1 class="mt-4 mb-3 block font-bold">Perbandingan Kriteria Berpasangan</h1>
            <div class="flex gap-2">
                <?php view(template('button'), [
                    'type' => 'submit', 
                    'name' => 'action', 
                    'value' => 'ahp_perbandingan_kriteria', 
                    'color' => 'gray', 
                    'content' => 'Cek Penilaian', 
                    'form' => 'compare'
                ]); ?>
                <?php view(template('button'), ['type' => 'submit', 'name' => 'action', 'value' => 'simpan', 'color' => 'blue', 'content' => 'Simpan']); ?>
            </div>
        </div>
        <form id="compare" action="" method="POST">
            <div class="relative overflow-x-auto">
                <table id="compareable" class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                        <tr>
                            <th class="px-6 py-3">Kriteria</th>
                            <?php foreach($criteria as $item): ?>
                                <th class="px-6 py-3"><?= $item->name ?></th>
                            <?php endforeach ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $isian = [];
                        foreach($criteria as $item): 
                        ?>
                            <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                    <?= $item->name ?>
                                </td>
                                <?php foreach($criteria as $c): ?>
                                    <td class="px-6 py-4 <?= (($c->id == $item->id || isset($isian[$item->id][$c->id]))) ? 'bg-gray-50':'' ?>">
                                        <?php 
                                        if (!isset($isian[$item->id][$c->id])): 
                                            $readonly = ($c->id == $item->id) ? 'disabled' : '';
                                        ?>
                                            <select id="<?= $item->id.'-'.$c->id ?>" name="criteria[<?=$item->id?>][<?=$c->id?>]" class="block w-full p-2 text-gray-900 border border-gray-300 rounded-lg bg-gray-50 text-xs focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" oninvalid="this.setCustomValidity('Isian ini tidak boleh kosong!')" oninput="this.setCustomValidity('')" required <?= $readonly ?> >
                                                <option value="">-</option>
                                                <?php foreach ($comparations as $opt) {
                                                    $text = str_replace(["Kriteria i", "Kriteria j"], [$item->name, $c->name], $opt->text);
                                                    $selected = (($c->id === $item->id) && ($opt->bobot === 1)) ? 'selected' : '';
                                                    echo "<option {$selected} value=\"$opt->bobot\">$text</option>";
                                                } ?>
                                            </select>
                                        <?php $isian[$c->id][$item->id] = 1; endif ?>
                                    </td>
                                <?php endforeach ?>
                            </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </div>
        </form>
    </div>
    <!-- <script>
    document.addEventListener('DOMContentLoaded', function() {
    //   const tableInputs = document.querySelectorAll('table#compareable input[type="number"]');
      const tableInputs = document.querySelectorAll('table#compareable select');
      tableInputs.forEach(input => {
        input.addEventListener('change', function() {
          const value = parseFloat(this.value);
          const parts = this.id.split('-'); // Pisahkan ID berdasarkan "-"
          const partnerId = `${parts[1]}-${parts[0]}`; // Ganti urutan ID baru
          const partnerInput = document.getElementById(partnerId);
          if (partnerInput) {
            console.log(value, (1 / value).toFixed(8));
            if (Number.isInteger(value) && value != 1) {
                partnerInput.value = (1 / value).toFixed(8);
            } else {
                partnerInput.value = 1 / value;
            }
          }
        });
      });
    });
    </script> -->
</body>
</html>
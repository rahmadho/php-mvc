<!DOCTYPE html>
<html lang="en">
<?php view(template('head'), ['title' => 'Set Kriteria']) ?>
<body>
    <?php view(template('nav')); ?>
    <div class="mx-auto max-w-6xl">
        <div class="flex justify-between items-center">
            <h1 class="mt-4 mb-3 block font-bold">Perbandingan Kriteria Berpasangan</h1>
            <div class="flex gap-2">
                <?php 
                view(template('button'), [
                    'type' => 'submit',
                    'name' => 'action',
                    'value' => 'ahp_kriteria',
                    'color' => 'gray',
                    'content' => 'Perbandingan Berpasangan',
                    'form' => 'compare'
                ]);
                ?>
            </div>
        </div>
        <form id="compare" action="" method="POST">
            <div class="relative overflow-x-auto">
                <div>
                    <label for="">Berapa Jumlah Kriteria</label>
                    <?php 
                    view(template('input'), [
                        'type' => 'number',
                        'name' => 'jumlah_kriteria',
                        'id' => 'jml-kriteria'
                    ]);
                    ?>
                </div>
            </div>
        </form>
    </div>
</body>
</html>
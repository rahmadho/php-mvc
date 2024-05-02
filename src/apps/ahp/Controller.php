<?php
namespace Rahmadho\Projects\Apps\Ahp;

use Rahmadho\Projects\Utils\Database;

class Controller
{
    public $db;

    /**
    // cost => nilai yang semakin kecil semakin baik
    // benefit => nilai yang semakin besar semakin baik

    // Nilai skala perbandingan berpasangan
    // 1	Oi dan Oj sama penting
    // 3	Oi sedikt lebih penting daripada Oj
    // 5	Oi kuat tingkat kepentingannya daripada Oj
    // 7	Oi sangat kuat tingkat kepentingannya daripada Oj
    // 9	Oi mutlak lebih penting daripada Oj
    // 2,4,6,8	Nilai-nilai antara dua nilai pertimbangan yang berdekatan
    // Kebalikan	Jika aktivitas i mendapat satu angka dibandingkan dengan aktivitas j, maka j memiliki nilai kebalikannya dibandingkan dengan i

    // Langkah-langkah penentuan bobot kriteria dan validitas :
    // 1	Matriks perbandingan berpasangan (pairwaise comparison) dalam desimal
    // 2	Eigen Value
    // 3	Bobot Prioritas
    // 4	Jumlah Total
    // 5	Bagi setiap kolom dengan jumlah total
    // 6	Bobot Sintesa
    // 7	Eigen Maks (X)
    // 8	λ maks(lamda maks)
    // 9	CI (konsistensi Index)
    // 10	CR (konsistensi Ratio)
    */
    public $criteria;

    public $alternative;

    public $pairwise_comparison;

    private $dataKriteriaAlternatif;

    function __construct()
    {
        $this->db = new Database('localhost', 'projects');
        $this->db->connect();

        $this->criteria = [
            (object) ['id' => 1, 'name' => 'Harga', 'type' => 'cost'],
            (object) ['id' => 2, 'name' => 'Kualitas', 'type' => 'benefit'],
            (object) ['id' => 3, 'name' => 'Fitur', 'type' => 'benefit'],
            (object) ['id' => 4, 'name' => 'Populer', 'type' => 'benefit'],
            (object) ['id' => 5, 'name' => 'Purna Jual', 'type' => 'benefit'],
            (object) ['id' => 6, 'name' => 'Keawetan', 'type' => 'benefit'],
        ];
        $this->alternative = [
            (object) ['id' => 1, 'name' => 'Iphone 15 Pro'],
            (object) ['id' => 2, 'name' => 'Xiami Redmi GT 24 Ultra'],
            (object) ['id' => 3, 'name' => 'Samsung Galaxy S23'],
            (object) ['id' => 4, 'name' => 'Huawei Pura X']
        ];
        $this->pairwise_comparison = [
            (object) ['id_criteria_1' => 1, 'id_criteria_2' => 2, 'value' => 5],
            (object) ['id_criteria_1' => 1, 'id_criteria_2' => 3, 'value' => 5],
            (object) ['id_criteria_1' => 1, 'id_criteria_2' => 4, 'value' => 5],
            (object) ['id_criteria_1' => 1, 'id_criteria_2' => 5, 'value' => 3],
            (object) ['id_criteria_1' => 1, 'id_criteria_2' => 6, 'value' => 3],
            (object) ['id_criteria_1' => 2, 'id_criteria_2' => 3, 'value' => 1],
            (object) ['id_criteria_1' => 2, 'id_criteria_2' => 4, 'value' => 1],
            (object) ['id_criteria_1' => 2, 'id_criteria_2' => 5, 'value' => 1 / 3],
            (object) ['id_criteria_1' => 2, 'id_criteria_2' => 6, 'value' => 1 / 3],
            (object) ['id_criteria_1' => 3, 'id_criteria_2' => 4, 'value' => 1],
            (object) ['id_criteria_1' => 3, 'id_criteria_2' => 5, 'value' => 1 / 3],
            (object) ['id_criteria_1' => 3, 'id_criteria_2' => 6, 'value' => 1 / 3],
            (object) ['id_criteria_1' => 4, 'id_criteria_2' => 5, 'value' => 1 / 3],
            (object) ['id_criteria_1' => 4, 'id_criteria_2' => 6, 'value' => 1 / 3],
            (object) ['id_criteria_1' => 5, 'id_criteria_2' => 6, 'value' => 1],
        ];
        $this->dataKriteriaAlternatif = [
            1 => [1 => 3500, 2 => 4500, 3 => 4000, 4 => 4000],
            2 => [1 => 70, 2 => 90, 3 => 80, 4 => 70],
            3 => [1 => 10, 2 => 10, 3 => 9, 4 => 8],
            4 => [1 => 80, 2 => 60, 3 => 90, 4 => 50],
            5 => [1 => 3000, 2 => 2500, 3 => 2000, 4 => 1500],
            6 => [1 => 36, 2 => 48, 3 => 48, 4 => 60],
        ];
    }
    function __destruct()
    {
        $this->db->disconnect();
    }

    function getDataAlternatif()
    {
        $data = [];
        $vc = $this->dataKriteriaAlternatif;
        foreach ($this->alternative as $alt) {
            foreach ($this->criteria as $c) {
                $data[$alt->id][$c->id] = $vc[$c->id][$alt->id];
            }
        }
        return $data;
    }

    function getMatrixAlternatif()
    {
        $matrix = [];
        $vc = $this->dataKriteriaAlternatif;
        foreach ($this->criteria as $c) {
            foreach ($this->alternative as $a) {
                foreach ($this->alternative as $b) {
                    $matrix[$c->id][$a->id][$b->id] = ($c->type == 'benefit')
                        ? $vc[$c->id][$a->id] / $vc[$c->id][$b->id]
                        : $vc[$c->id][$b->id] / $vc[$c->id][$a->id];
                }
            }
        }
        return $matrix;
    }

    // step 1 (membuat matrix perbandingan kriteria)
    function perbandinganKriteria() {
        $x_matrix = [];
        foreach($this->criteria as $c1) {
            foreach($this->criteria as $c2) {
                $value = findPairwiseComparisonValue($c1->id, $c2->id, $this->pairwise_comparison);
                $x_matrix[$c1->id][$c2->id] = $value;
            }
        }
        return $x_matrix;
    }
    // step 2 (menghitung jumlah dari perbandingan kriteria)
    function jumlahPerbandingan($matriks) {
        $sumY = [];
        foreach ($matriks as $indexBaris => $baris) {
            foreach ($baris as $indexKolom => $nilai) {
                $sumY[$indexKolom][$indexBaris] = $nilai;
            }
        }
        return array_map('array_sum', $sumY);
    }
    // step 3 (normalisasi matrix)
    function normalisasiMatriks($matriks = [], $sumY = null)
    {
        $normalisasi = [];
        $sumY = ($sumY) ?? $this->jumlahPerbandingan($matriks);
        foreach ($matriks as $indexBaris => $baris) {
            foreach ($baris as $indexKolom => $nilai) {
                $normalisasi[$indexBaris][$indexKolom] = $matriks[$indexBaris][$indexKolom] / $sumY[$indexKolom];
            }
        }
        return $normalisasi;
    }
    // step 4 (menghitung nilai prioritas / eigen vector), ini menggunakan metode agregasi sederhana (tidak disarankan)
    function eigenVector($matrix) {
        return array_map(function($item) { 
            return array_sum($item) / count($item); 
        }, $matrix);
    }
    // step 5 (menghitung cosistency measure)
    function consistencyMeasure($matrix, $prioritas = null) {
        $nilaiBaris = [];
        $prioritas = ($prioritas) ?? $this->eigenVector($matrix);
        foreach ($matrix as $indexBaris => $baris) {
            foreach ($baris as $indexKolom => $nilai) {
                $nilaiBaris[$indexBaris][$indexKolom] = $prioritas[$indexKolom]*$nilai;
            }
        }
        return array_map("array_sum", $nilaiBaris);
    }
    // step 5 (lamda max (jumlah ratio/n kriteria))
    function lamdaMax($matrix = [], $cm = null, $prioritas = null) {
        $cm = ($cm) ?? $this->eigenVector($matrix);
        $prioritas = ($prioritas) ?? $this->eigenVector($matrix);
        $jumlahRatio = 0;
        // prioritas = hasil penjumlahan dari cm/prioritas
        foreach ($cm as $index => $val) {
            $jumlahRatio += ($val / $prioritas[$index]);
        }
        return $jumlahRatio/count($cm);
    }

    // step 5 (menentukan nilai IR) berdasarkan banyaknya kriteria
    function ir($index = null) {
        $ir = [ 1 => 0, 2 => 0, 3 => 0.58, 4 => 0.9, 5 => 1.12, 6 => 1.24, 7 => 1.32, 8 => 1.41, 9 => 1.46, 10 => 1.49, 11 => 1.51, 12 => 1.48, 13 => 1.56, 14 => 1.57, 15 => 1.59, 16 => 1.605, 17 => 1.61, 18 => 1.615, 19 => 1.62, 20 => 1.625, ];
        return $index ? $ir[$index] : $ir;
    }

    // (lamdaMax - n kriteria) / (n Kriteria - 1)
    function ci($lambdaMax, $jumlahKriteria) {
        return ($lambdaMax - $jumlahKriteria) / ($jumlahKriteria - 1);
    }
    // cr = ci/ir
    function cr($ci, $ir) {
        return $ci / $ir;
    }

}

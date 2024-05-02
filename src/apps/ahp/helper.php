<?php 
/**
 * Mengambil value dari perbandingan kriteria 
 */
if (!function_exists('findPairwiseComparisonValue')) {
    function findPairwiseComparisonValue($criteria1Id, $criteria2Id, $data = []) {
        
        if ($criteria1Id == $criteria2Id) return 1;

        $cek = collect($data)->where('id_criteria_1', $criteria1Id)->where('id_criteria_2', $criteria2Id)->first();
        if ($cek) return $cek->value;
        $cek = collect($data)->where('id_criteria_1', $criteria2Id)->where('id_criteria_2', $criteria1Id)->first();
        if ($cek) return (1 / $cek->value);
        return 0; // Handle cases where both values are missing or 0
    }
}

if (!function_exists('makeMatrix')) {
    function makeMatrix($criteria = [], $data = []) {
        $ir = [
            1 => 0,
            2 => 0,
            3 => 0.58,
            4 => 0.9,
            5 => 1.12,
            6 => 1.24,
            7 => 1.32,
            8 => 1.41,
            9 => 1.46,
            10 => 1.49,
            11 => 1.51,
            12 => 1.48,
            13 => 1.56,
            14 => 1.57,
            15 => 1.59,
            16 => 1.605,
            17 => 1.61,
            18 => 1.615,
            19 => 1.62,
            20 => 1.625,
        ];
        $count_criteria = count($criteria);
        $x_matrix = [];
        $y_matrix = [];
        foreach($criteria as $c1) {
            $x_matrix[$c1->id] = $c1;
            foreach($criteria as $c2) {
                $value = findPairwiseComparisonValue($c1->id, $c2->id, $data);
                $x_matrix[$c1->id]->compare[$c2->id] = $value;
                $y_matrix[$c2->id][$c1->id] = $value;
            }
        }
        $y_matrix_sum = array_map(function($item) {
            return array_sum($item);
        }, $y_matrix);

        $normal_matrix = [];
        foreach ($x_matrix as $ix => $vx) {
            foreach ($vx->compare as $iy => $vy) {
                $normal_matrix[$ix][$iy] = $vy / $y_matrix_sum[$iy];
            }
        }
        $bobot_sintesa = array_map(function($item) {
            return array_sum($item);
        }, $normal_matrix);
        // eigen vector yang dinormalkan
        $bobot_matrix = array_map(function($item) use ($count_criteria) {
            return array_sum($item) / $count_criteria;
        }, $normal_matrix);
        
        $cm = [];
        $eigen_max = [];
        foreach ($x_matrix as $ix => $vx) {
            $cm[$ix] = 0;
            foreach ($vx->compare as $iy => $vy) {
                $cm[$ix] += ($vy * $bobot_matrix[$iy]);
            }
            $eigen_max[$ix] = $cm[$ix]/$bobot_matrix[$ix];
        }

        return (object) [
            'comparison_matrix' => $x_matrix,
            'comparison_sum_y' => $y_matrix_sum,
            'normalize_matrix' => $normal_matrix,
            'normalize_sintesa_weight' => $bobot_sintesa,
            'normalize_weight' => $bobot_matrix,
            'cm' => $cm, // consistency measure
            'eigen_max' => $eigen_max,
            'lamda_max' => $lamda_max = array_sum($eigen_max) / $count_criteria,
            'ci' => $ci = ($lamda_max-$count_criteria)/($count_criteria-1),
            'cr' => $cr = $ci / $ir[$count_criteria],
            'consist' => ($cr < 0.10)
        ];
    }
}

if (!function_exists('pre')) {
    function pre($data) {
        echo "<pre>";
        print_r($data);
        echo "</pre>";
    }
}

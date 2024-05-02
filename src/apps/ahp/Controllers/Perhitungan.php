<?php 
namespace Rahmadho\Projects\Apps\Ahp\Controllers;
use Rahmadho\Projects\Apps\Ahp\Controller;
final class Perhitungan extends Controller
{
    private $comparable;
    private $json;
    function __construct() {
        
        parent::__construct();

        $this->comparable = [
            (object) ["bobot" => 1, "text" => "Kriteria i dan Kriteria j sama penting (1)"],
            (object) ["bobot" => 3, "text" => "Kriteria i sedikt lebih penting daripada Kriteria j (3)"],
            (object) ["bobot" => 5, "text" => "Kriteria i kuat tingkat kepentingannya daripada Kriteria j (5)"],
            (object) ["bobot" => 7, "text" => "Kriteria i sangat kuat tingkat kepentingannya daripada Kriteria j (7)"],
            (object) ["bobot" => 9, "text" => "Kriteria i mutlak lebih penting daripada Kriteria j (9)"],
            (object) ["bobot" => 2, "text" => "Kriteria i nilai berdekatan dengan Kriteria j (2)"],
            (object) ["bobot" => number_format(1/3, 8), "text" => "Kriteria j sedikt lebih penting daripada Kriteria i (1/3)"],
            (object) ["bobot" => number_format(1/5, 8), "text" => "Kriteria j kuat tingkat kepentingannya daripada Kriteria i (1/5)"],
            (object) ["bobot" => number_format(1/7, 8), "text" => "Kriteria j sangat kuat tingkat kepentingannya daripada Kriteria i (1/7)"],
            (object) ["bobot" => number_format(1/9, 8), "text" => "Kriteria j mutlak lebih penting daripada Kriteria i (1/9)"],
            (object) ["bobot" => number_format(1/2, 8), "text" => "Kriteria j menilai berdekatan dengan Kriteria i (1/2)"],
        ];
    }
    function test() {
        return view(__DIR__."/../views/test.php");
        // $comparison = $this->perbandinganKriteria();
        // $normal = $this->normalisasiMatriks($comparison);
        // $prioritas = $this->eigenVector($normal);
        // $cm = $this->consistencyMeasure($comparison, $prioritas);
        // $lamdaMax = $this->lamdaMax($cm, $prioritas);
        // $ci = $this->ci($lamdaMax, count($cm));
        // pre($this->cr($ci, $this->ir(count($cm))));
    }
    function perbandinganBerpasanganView() {
        if (get('action') == 'restart') {
            session_remove('ahp_run');
            session_remove('ahp_kriteria');
        }

        // jika sesi kriteria sudah di set        
        if (session('ahp_kriteria')) {
            // jika nilai perbandingan sudah di set
            if (session('ahp_run')) {
                pre($_SESSION);
            } else {
                return view(__DIR__."/../views/criteria/comparison.php", [
                    'criteria' => session('ahp_kriteria'),
                    'comparations' => $this->comparable
                ]);
            }
        } else {
            return view(__DIR__."/../views/run/set-kriteria.php");
        }
    }
    function perbandinganBerpasanganSubmit() {
        // pre($_POST);
        // return;

        // set sesi ahp_kriteria
        if (post('action') == 'ahp_kriteria') {
            $ahp_kriteria = [];
            for ($i=1; $i <= post('jumlah_kriteria'); $i++) { 
                $ahp_kriteria[$i] = (object) ['id' => $i, 'name' => 'K'.$i, 'type' => 'benefit'];
            }
            session_set('ahp_kriteria', $ahp_kriteria);

        // set sesi ahp_perbandingan_kriteria
        } else if (post('action') == 'ahp_perbandingan_kriteria') {
            $data = [];
            foreach ($_POST['criteria'] as $indexBaris => $baris) {
                $data[$indexBaris][$indexBaris] = 1;
                foreach ($baris as $indexKolom => $value) {
                    $data[$indexBaris][$indexKolom] = $value;
                    $data[$indexKolom][$indexBaris] = 1/$value;
                }
            }
            $data[max(array_keys($data))][max(array_keys($data))] = 1;

            // foreach ($data as $indexBaris => $baris) {
            //     foreach ($baris as $indexKolom => $value) {
            //         $total[$indexKolom][$indexBaris] = $value;
            //     }
            // }
            // $data['total'] = array_map('array_sum', $total);
            
            // session_set('ahp_perbandingan_kriteria', $data);
            $normalisasi = $this->normalisasiMatriks($data);
            $jumlah_kriteria = count($normalisasi[array_keys($normalisasi)[0]]);

            $bobot_prioritas = $this->eigenVector($normalisasi);
            $cm = $this->consistencyMeasure($normalisasi, $bobot_prioritas);
            $lamdaMax = $this->lamdaMax($normalisasi, $cm, $bobot_prioritas);
            $ir = $this->ir(count($normalisasi[array_keys($normalisasi)[0]]));
            $ci = $this->ci($lamdaMax, $jumlah_kriteria);
            $cr = $this->cr($ci, $ir);
            session_set('ahp_run', [
                'perbandingan_kriteria' => $data,
                'perbandingan_kriteria_total' => $this->jumlahPerbandingan($data),
                'normalisasi_kriteria' => $normalisasi,
                'eigen_vector' => $bobot_prioritas,
                'consistency_measure' => $cm,
                'lamda_max' => $lamdaMax,
                'ir' => $ir,
                'ci' => $ci,
                'cr' => $cr
            ]);
        }
        return redirect(url('ahp/criteria/comparison'));
    }
    function penilaianPerbandinganKriteria() {
        $compoarison = [];
        foreach ($_POST['criteria'] as $i => $vi) {
            array_push($compoarison, (object) ['id_criteria_1' => $i, 'id_criteria_2' => $i, 'value' => 1]);
            foreach ($vi as $j => $bobot) {
                array_push($compoarison, (object) ['id_criteria_1' => $i, 'id_criteria_2' => $j, 'value' => $bobot]);
            }
        }
        $this->pairwise_comparison = $compoarison;
        return $this->run();
    }
    function run() {
        $data = makeMatrix($this->criteria, $this->pairwise_comparison);
        // pre($this->getMatrixAlternatif());
        return view(__DIR__."/../views/test.php");
        return view(__DIR__."/../views/normalization.php", [
            'alternatif' => $this->alternative,
            'kriteria' => $this->criteria,
            'comparison' => $data,
            'data_alternatif' => $this->getDataAlternatif(),
            'matrix_alternatif' => $this->getMatrixAlternatif()
        ]);
    }
}

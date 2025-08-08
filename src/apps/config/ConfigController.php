<?php 
namespace Rahmadho\Projects\Apps\Config;

use Rahmadho\Projects\Utils\DB;

final class ConfigController
{
    function index() {
        $data = DB::table("configs")->get();
        return view("config/index", ['data' => $data]);
    }
    function create() {
        return view("config/create");
    }
    function store() {
        $statement = DB::table("configs")->insert([
            "field_key" => post('key'),
            "field_value" => post('value'),
        ]);
        if ($statement) {
            flash('info', 'Berhasil menyimpan data');
            return redirect(url('configs/index'));
        } else {
            flash('error', 'Gagal menyimpan data');
            return redirect(url('configs/create'));
        }
    }
    function edit($id) {
        $data = DB::table("configs")->where("id", $id)->first();
        return view("config/edit", ['config' => $data]);
    }
    function update($id) {
        $statement = DB::table("configs")->where("id", $id)->update([
            "field_key" => post('key'),
            "field_value" => post('value'),
        ]);
        if ($statement) {
            flash('info', 'Berhasil mengupdate data');
            return redirect(url('configs/index'));
        } else {
            flash('error', 'Tidak ada perubahan data');
            return redirect(url('configs/index'));
        }
    }
    function delete($id) {
        $statement = DB::table("configs")->where("id", $id)->delete();
        if ($statement) {
            flash('info', 'Berhasil menghapus data');
            return redirect(url('configs/index'));
        } else {
            flash('error', 'Gagal menghapus data');
            return redirect(url('configs/index'));
        }
    }
}

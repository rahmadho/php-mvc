<?php 
namespace Rahmadho\Projects\Apps\Users;

use Rahmadho\Projects\Utils\DB;

final class UserController
{
    function index() {
        $data = DB::table("users")->get();
        return view("users/index", ['data' => $data]);
    }
    function create() {
        return view("users/create");
    }
    function store() {
        $statement = DB::table("users")->insert([
            "nama" => $_POST['nama'],
            "username" => $_POST['username'],
            "password" => $_POST['password'],
        ]);
        if ($statement) {
            flash('info', 'Berhasil menyimpan data');
            return redirect(url('users/index'));
        } else {
            flash('error', 'Gagal menyimpan data');
            return redirect(url('users/create'));
        }
    }
    function edit($id) {
        $data = DB::table("users")->where("id", $id)->firstOrFail();
        return view("users/edit", ['user' => $data]);
    }
    function update($id) {
        $data = [
            "nama" => post('nama')
        ];
        if (post('password')) {
            $data['password'] = post('password');
        }
        try {
            $statement = DB::table("users")->where("id", $id)->update($data);
            if ($statement) {
                flash('info', 'Berhasil mengupdate data');
                return redirect(url('users/index'));
            } else {
                flash('error', 'Tidak ada perubahan data');
                return redirect(url('users/index'));
            }
        } catch (\Throwable $th) {
            flash('error', 'Terjadi kesalahan! '.$th->getMessage());
            return redirect(url('users/index'));
        }
    }
    function delete($id) {
        $statement = DB::table("users")->where("id", $id)->delete();
        if ($statement) {
            flash('info', 'Berhasil menghapus data');
            return redirect(url('users/index'));
        } else {
            flash('error', 'Gagal menghapus data');
            return redirect(url('users/index'));
        }
    }
}

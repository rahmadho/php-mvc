<?php 
namespace Rahmadho\Projects\Apps\Users;
use Rahmadho\Projects\Utils\Database;

final class Controller
{
    private $db;
    function __construct() {
        $this->db = new Database('localhost', 'projects');
        $this->db->connect();
    }
    function __destruct() {
        $this->db->disconnect();
    }
    function index() {
        $data = $this->db->get("SELECT * FROM users");
        return view(__DIR__."/views/index.php", ['data' => $data]);
    }
    function create() {
        return view(__DIR__."/views/create.php");
    }
    function store() {
        $statement = $this->db->query("INSERT INTO users SET nama=:nama, username=:username, password=:password", [
            ":nama" => $_POST['nama'],
            ":username" => $_POST['username'],
            ":password" => $_POST['password'],
        ]);
        if ($statement->rowCount()) {
            flash('info', 'Berhasil menyimpan data');
            return redirect(url('users/index'));
        } else {
            flash('error', 'Gagal menyimpan data');
            return redirect(url('users/create'));
        }
    }
    function edit($id) {
        $data = $this->db->first("SELECT * FROM users WHERE id=:id", [
            ":id" => $id
        ]);
        return view(__DIR__."/views/edit.php", ['user' => $data]);
    }
    function update($id) {
        $statement = $this->db->query("UPDATE users SET nama=:nama, password=:password WHERE id=:id", [
            ":nama" => $_POST['nama'],
            ":password" => $_POST['password'],
            ":id" => $id
        ]);
        if ($statement->rowCount()) {
            flash('info', 'Berhasil mengupdate data');
            return redirect(url('users/index'));
        } else {
            flash('error', 'Tidak ada perubahan data');
            return redirect(url('users/index'));
        }
    }
    function delete($id) {
        $statement = $this->db->query("DELETE FROM users WHERE id=:id", [
            ":id" => $id
        ]);
        if ($statement) {
            flash('info', 'Berhasil menghapus data');
            return redirect(url('users/index'));
        } else {
            flash('error', 'Gagal menghapus data');
            return redirect(url('users/index'));
        }
    }
}

<?php 
namespace Rahmadho\Projects\Apps\Auth;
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
    function login() {
        return view(__DIR__."/views/login.php");
    }
    function logout() {
        destroy('auth');
        return redirect(url('auth/login'));
    }
    function signin() {
        $user = $this->db->first("SELECT * FROM users WHERE username=:username AND password=:password", [
            ":username" => $_POST['username'],
            ":password" => $_POST['password'],
        ]);
        if ($user) {
            session('auth', $user);
            flash('info', 'Login berhasil');
            return redirect(url('/profile'));
        } else {
            flash('error', 'Login gagal');
            return redirect(url('/auth/login'));
        }
    }
    function profile() {
        return view(__DIR__."/views/profile.php", ['user' => auth()]);
    }
}

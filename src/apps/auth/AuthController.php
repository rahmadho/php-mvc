<?php 
namespace Rahmadho\Projects\Apps\Auth;

use Rahmadho\Projects\Utils\DB;
final class AuthController  extends \Rahmadho\Projects\Apps\Controller
{
    function login() {
        return view("/auth/login");
    }
    function logout() {
        destroy('auth');
        return redirect(url('auth/login'));
    }
    function signin() {
        try {
            $user = DB::query("SELECT * FROM users WHERE username=:username AND password=:password", [
                ":username" => post('username'),
                ":password" => post('password'),
            ])->fetch();

            if ($user) {
                session('auth', $user);
                flash('info', 'Login berhasil');
                return redirect(url('/auth/profile'));
            } else {
                flash('error', 'Login gagal');
                return redirect(url('/auth/login'));
            }
        } catch (\Throwable $th) {
            flash('error', 'Login gagal! '.$th->getMessage());
            return redirect(url('/auth/login'));
        }
    }
    function profile() {
        return view("/auth/profile", ['user' => auth()]);
    }
}

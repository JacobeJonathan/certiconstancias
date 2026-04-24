<?php
class Auth {
    public static function login($email, $pass) {
        $u = DB::one("SELECT * FROM usuarios WHERE email=? AND activo=1", [$email]);
        if ($u && password_verify($pass, $u['password'])) {
            $_SESSION['uid']    = $u['id'];
            $_SESSION['unombre']= $u['nombre'];
            return true;
        }
        return false;
    }
    public static function logout()  { session_destroy(); }
    public static function check()   { return !empty($_SESSION['uid']); }
    public static function require() {
        if (!self::check()) { header('Location:'.APP_URL.'/login'); exit; }
    }
    public static function user() {
        return ['id'=>$_SESSION['uid']??0,'nombre'=>$_SESSION['unombre']??''];
    }
}

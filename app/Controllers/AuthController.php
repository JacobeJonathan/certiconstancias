<?php
class AuthController {
    public function showLogin() {
        if (Auth::check()) { header('Location:'.APP_URL.'/admin'); exit; }
        $titulo = 'Ingresar';
        include BASE_PATH.'/app/Views/login.php';
    }
    public function login() {
        $email = trim($_POST['email']??'');
        $pass  = $_POST['password']??'';
        if (Auth::login($email, $pass)) {
            header('Location:'.APP_URL.'/admin'); exit;
        }
        $error = 'Correo o contraseña incorrectos';
        $titulo = 'Ingresar';
        include BASE_PATH.'/app/Views/login.php';
    }
    public function logout() {
        Auth::logout();
        header('Location:'.APP_URL.'/login'); exit;
    }
}

<?php
class FirmanteController {
    public function index() {
        Auth::require();
        $firmantes = Firmante::all();
        $titulo = 'Firmantes';
        include BASE_PATH.'/app/Views/admin/firmantes.php';
    }
    public function nuevo() {
        Auth::require();
        $titulo = 'Nuevo Firmante';
        include BASE_PATH.'/app/Views/admin/firmante_form.php';
    }
    public function guardar() {
        Auth::require();
        $firma = $this->subirFirma();
        Firmante::save($_POST, $firma);
        $_SESSION['ok'] = 'Firmante registrado.';
        header('Location:'.APP_URL.'/admin/firmantes'); exit;
    }
    public function editar($id) {
        Auth::require();
        $firmante = Firmante::find($id);
        $titulo = 'Editar Firmante';
        include BASE_PATH.'/app/Views/admin/firmante_form.php';
    }
    public function actualizar($id) {
        Auth::require();
        $firma = $this->subirFirma();
        Firmante::update($id, $_POST, $firma);
        $_SESSION['ok'] = 'Firmante actualizado.';
        header('Location:'.APP_URL.'/admin/firmantes'); exit;
    }
    public function eliminar($id) {
        Auth::require();
        Firmante::delete($id);
        $_SESSION['ok'] = 'Firmante eliminado.';
        header('Location:'.APP_URL.'/admin/firmantes'); exit;
    }
    private function subirFirma() {
        if (!isset($_FILES['firma']) || $_FILES['firma']['error'] !== UPLOAD_ERR_OK) return null;
        $f   = $_FILES['firma'];
        $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
        if (!in_array($ext,['jpg','jpeg','png','webp'])) return null;
        if (!@getimagesize($f['tmp_name'])) return null;
        $name = 'firma_'.uniqid().'.'.$ext;
        move_uploaded_file($f['tmp_name'], FIRMA_PATH.$name);
        return $name;
    }
}

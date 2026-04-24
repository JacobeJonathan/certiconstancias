<?php
class PlantillaController {
    public function index() {
        Auth::require();
        $plantillas = Plantilla::all();
        $titulo = 'Plantillas';
        include BASE_PATH.'/app/Views/admin/plantillas.php';
    }
    public function nuevo() {
        Auth::require();
        $titulo = 'Nueva Plantilla';
        include BASE_PATH.'/app/Views/admin/plantilla_form.php';
    }
    public function guardar() {
        Auth::require();
        $fondo = $this->subirFondo();
        Plantilla::save($_POST, $fondo);
        $_SESSION['ok'] = 'Plantilla creada.';
        header('Location:'.APP_URL.'/admin/plantillas'); exit;
    }
    public function editar($id) {
        Auth::require();
        $plantilla = Plantilla::find($id);
        $titulo = 'Editar Plantilla';
        include BASE_PATH.'/app/Views/admin/plantilla_form.php';
    }
    public function actualizar($id) {
        Auth::require();
        $fondo = $this->subirFondo();
        Plantilla::update($id, $_POST, $fondo);
        $_SESSION['ok'] = 'Plantilla actualizada.';
        header('Location:'.APP_URL.'/admin/plantillas'); exit;
    }
    public function eliminar($id) {
        Auth::require();
        Plantilla::delete($id);
        $_SESSION['ok'] = 'Plantilla eliminada.';
        header('Location:'.APP_URL.'/admin/plantillas'); exit;
    }
    private function subirFondo() {
        if (!isset($_FILES['fondo']) || $_FILES['fondo']['error'] !== UPLOAD_ERR_OK) return null;
        $f   = $_FILES['fondo'];
        $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
        if (!in_array($ext,['jpg','jpeg','png','webp'])) return null;
        if (!@getimagesize($f['tmp_name'])) return null;
        $name = 'fondo_'.uniqid().'.'.$ext;
        move_uploaded_file($f['tmp_name'], FONDO_PATH.$name);
        return $name;
    }
}

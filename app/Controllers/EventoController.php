<?php
class EventoController {
    public function index() {
        Auth::require();
        $eventos = Evento::all();
        $titulo  = 'Eventos';
        include BASE_PATH.'/app/Views/admin/eventos.php';
    }
    public function nuevo() {
        Auth::require();
        $plantillas = Plantilla::all();
        $firmantes  = Firmante::activos();
        $titulo = 'Nuevo Evento';
        include BASE_PATH.'/app/Views/admin/evento_form.php';
    }
    public function guardar() {
        Auth::require();
        if (empty(trim($_POST['nombre']??''))) {
            $_SESSION['error'] = 'El nombre del evento es obligatorio.';
            header('Location:'.APP_URL.'/admin/evento/nuevo'); exit;
        }
        $id = Evento::save($_POST, Auth::user()['id']);
        $_SESSION['ok'] = 'Evento creado. Ahora agrega participantes.';
        header('Location:'.APP_URL.'/admin/evento/'.$id.'/participantes'); exit;
    }
    public function editar($id) {
        Auth::require();
        $evento     = Evento::find($id);
        $plantillas = Plantilla::all();
        $firmantes  = Firmante::activos();
        $titulo = 'Editar Evento';
        include BASE_PATH.'/app/Views/admin/evento_form.php';
    }
    public function actualizar($id) {
        Auth::require();
        Evento::update($id, $_POST);
        $_SESSION['ok'] = 'Evento actualizado.';
        header('Location:'.APP_URL.'/admin'); exit;
    }
}

<?php
class ValidacionController {
    public function form() {
        $titulo = 'Verificar Constancia';
        include BASE_PATH.'/app/Views/publico/validar_form.php';
    }
    public function buscar() {
        $c = strtoupper(preg_replace('/[^A-Z0-9]/', '', strtoupper($_POST['codigo']??'')));
        header('Location:'.APP_URL.'/validar/'.urlencode($c)); exit;
    }
    public function ver($codigo) {
        $codigo = strtoupper(preg_replace('/[^A-Z0-9]/', '', strtoupper($codigo)));
        $p = Participante::porCodigo($codigo);
        if ($p) {
            $cert = Certificado::find($p['id']);
            Certificado::logValidacion($p['id'], $codigo, $_SERVER['REMOTE_ADDR']??'');
        }
        $titulo = 'Resultado de Verificación';
        include BASE_PATH.'/app/Views/publico/validar_resultado.php';
    }
    public function verCert($codigo) {
        $codigo = strtoupper(preg_replace('/[^A-Z0-9]/', '', strtoupper($codigo)));
        $p = Participante::porCodigo($codigo);
        if (!$p || empty($p['cert_path']) || !file_exists(CERT_PATH.$p['cert_path'])) {
            http_response_code(404); die('Certificado no encontrado.');
        }
        header('Content-Type: text/html; charset=UTF-8');
        readfile(CERT_PATH.$p['cert_path']); exit;
    }
}

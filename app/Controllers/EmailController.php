<?php
class EmailController {
    public function enviarUno($pid) {
        Auth::require();
        $p = Participante::find($pid);
        if (empty($p['email'])) { $_SESSION['error']='Sin email registrado.'; header('Location:'.APP_URL.'/admin/evento/'.$p['evento_id'].'/participantes'); exit; }
        $cert = Certificado::find($pid);
        if (!$cert) { $_SESSION['error']='Primero genera el certificado.'; header('Location:'.APP_URL.'/admin/evento/'.$p['evento_id'].'/participantes'); exit; }
        $evento = Evento::find($p['evento_id']);
        if ($this->enviar($p,$evento)) { Certificado::marcarEnviado($pid); $_SESSION['ok']='Correo enviado a '.$p['email']; }
        else { $_SESSION['error']='Error al enviar. Revisa config/app.php (SMTP).'; }
        header('Location:'.APP_URL.'/admin/evento/'.$p['evento_id'].'/participantes'); exit;
    }
    public function enviarTodos($eid) {
        Auth::require();
        $evento = Evento::find($eid);
        $lista  = Participante::porEvento($eid);
        $ok=0; $fail=0;
        foreach ($lista as $p) {
            if (!$p['email']) continue;
            $cert=Certificado::find($p['id']);
            if (!$cert) continue;
            if ($this->enviar($p,$evento)) { Certificado::marcarEnviado($p['id']); $ok++; } else $fail++;
        }
        $_SESSION['ok'] = "Enviados: <b>$ok</b>".($fail?" | Fallidos: $fail":'');
        header('Location:'.APP_URL.'/admin/evento/'.$eid.'/participantes'); exit;
    }
    private function enviar($p, $evento) {
        $nombre = $p['nombres'].' '.$p['apellidos'];
        $url    = APP_URL.'/validar/'.$p['codigo_unico'];
        $asunto = 'Tu constancia — '.$evento['nombre'];
        $body   = "<html><body style='font-family:Arial,sans-serif;max-width:580px;margin:0 auto'>
        <div style='background:#1a3a5c;padding:18px;border-radius:8px 8px 0 0;text-align:center'>
          <h2 style='color:#fff;margin:0'>Constancia de Participación</h2></div>
        <div style='background:#f9f9f9;padding:28px;border:1px solid #ddd;border-top:none'>
          <p>Estimado/a <b>".htmlspecialchars($nombre)."</b>,</p>
          <p>Adjuntamos su constancia de participación en:</p>
          <div style='background:#fff;border-left:4px solid #c9a84c;padding:14px;margin:18px 0'>
            <b style='font-size:15px'>".htmlspecialchars($evento['nombre'])."</b>
          </div>
          <p style='text-align:center'>
            <a href='$url' style='background:#1a3a5c;color:#fff;padding:11px 24px;border-radius:5px;text-decoration:none'>
              Ver mi Constancia</a></p>
          <hr style='border:none;border-top:1px solid #eee;margin:18px 0'>
          <p style='font-size:11px;color:#aaa'>Código: <b>".htmlspecialchars($p['codigo_unico'])."</b><br>
          Verificar en: <a href='$url'>$url</a></p>
        </div></body></html>";
        $h  = "MIME-Version: 1.0\r\nContent-type: text/html; charset=UTF-8\r\n";
        $h .= "From: ".MAIL_FROM_NAME." <".MAIL_FROM.">\r\n";
        return mail($p['email'], '=?UTF-8?B?'.base64_encode($asunto).'?=', $body, $h);
    }
}

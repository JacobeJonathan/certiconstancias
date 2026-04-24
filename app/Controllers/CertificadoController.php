<?php
class CertificadoController {

    public function generarTodos($eid) {
        Auth::require();
        $evento      = Evento::find($eid);
        $participantes = Participante::porEvento($eid);
        $n = 0;
        foreach ($participantes as $p) { $this->generar($p, $evento); $n++; }
        $_SESSION['ok'] = "Se generaron <b>$n</b> certificados.";
        header('Location:'.APP_URL.'/admin/evento/'.$eid.'/participantes'); exit;
    }

    public function generarUno($pid) {
        Auth::require();
        $p      = Participante::find($pid);
        $evento = Evento::find($p['evento_id']);
        $this->generar($p, $evento);
        $_SESSION['ok'] = 'Certificado generado para '.htmlspecialchars($p['nombres'].' '.$p['apellidos']);
        header('Location:'.APP_URL.'/admin/evento/'.$p['evento_id'].'/participantes'); exit;
    }

    public function descargar($pid) {
        Auth::require();
        $p    = Participante::find($pid);
        $cert = Certificado::find($pid);
        if (!$cert || !file_exists(CERT_PATH.$cert['archivo_path'])) {
            $_SESSION['error'] = 'El certificado aún no ha sido generado. Presiona 🎓 Generar primero.';
            header('Location:'.APP_URL.'/admin/evento/'.$p['evento_id'].'/participantes'); exit;
        }
        $nombreArchivo = 'Constancia_'.strtoupper($p['apellidos'].'_'.$p['nombres']).'.html';
        $nombreArchivo = preg_replace('/[^A-Za-z0-9_\-.]/', '_', $nombreArchivo);
        header('Content-Type: text/html; charset=UTF-8');
        header('Content-Disposition: attachment; filename="'.$nombreArchivo.'"');
        header('Content-Length: '.filesize(CERT_PATH.$cert['archivo_path']));
        readfile(CERT_PATH.$cert['archivo_path']); exit;
    }

    private function generar($p, $evento) {
        $nombre = strtoupper($p['apellidos'].', '.$p['nombres']);
        $filename = 'CERT_'.$p['codigo_unico'].'.html';

        // Fondo — embeber como base64 para evitar rutas rotas en local
        $fondoStyle = "background:linear-gradient(135deg,#1a3a5c 0%,#2d6a9f 60%,#1a3a5c 100%);";
        $tieneFondo = false;
        if (!empty($evento['fondo_path'])) {
            $fondoFile = FONDO_PATH.$evento['fondo_path'];
            if (file_exists($fondoFile)) {
                $fondoMime = mime_content_type($fondoFile) ?: 'image/png';
                $fondoB64  = base64_encode(file_get_contents($fondoFile));
                $fondoData = "data:$fondoMime;base64,$fondoB64";
                $fondoStyle = "background:url('$fondoData') center/cover no-repeat;";
                $tieneFondo = true;
            }
        }

        // Firma — embeber como base64 para que siempre se muestre
        $firmaTag = '';
        if (!empty($evento['firma_path'])) {
            $firmaFile = FIRMA_PATH.$evento['firma_path'];
            if (file_exists($firmaFile)) {
                $firmaMime = mime_content_type($firmaFile) ?: 'image/png';
                $firmaB64  = base64_encode(file_get_contents($firmaFile));
                $firmaData = "data:$firmaMime;base64,$firmaB64";
                $firmaTag  = "<img src=\"$firmaData\" alt=\"Firma\">";
            }
        }

        // Fechas
        $fecha = '';
        if (!empty($evento['fecha_inicio'])) {
            $fecha = date('d/m/Y', strtotime($evento['fecha_inicio']));
            if (!empty($evento['fecha_fin']) && $evento['fecha_fin'] !== $evento['fecha_inicio'])
                $fecha .= ' al '.date('d/m/Y', strtotime($evento['fecha_fin']));
        }

        // Logos desde carpeta public/Logos/ — embebidos en base64
        $logoMimp = ''; $logoGob = '';
        $logoMimpFile = BASE_PATH.'/public/Logos/logo-MIMP.png';
        $logoGobFile  = BASE_PATH.'/public/Logos/gobierno-del-peru-logo-png_seeklogo-473691.png';
        if (file_exists($logoMimpFile)) {
            $mime = mime_content_type($logoMimpFile) ?: 'image/png';
            $logoMimp = 'data:'.$mime.';base64,'.base64_encode(file_get_contents($logoMimpFile));
        }
        if (file_exists($logoGobFile)) {
            $mime = mime_content_type($logoGobFile) ?: 'image/png';
            $logoGob = 'data:'.$mime.';base64,'.base64_encode(file_get_contents($logoGobFile));
        }

        ob_start(); ?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Constancia — <?=htmlspecialchars($nombre)?></title>
<style>
@page{margin:0;size:A4 landscape}
*{box-sizing:border-box;margin:0;padding:0}
html,body{width:100%;min-height:100vh;margin:0;padding:0}
body{font-family:'Arial',sans-serif;
     background:linear-gradient(160deg,#2c5282 0%,#1a365d 100%);
     display:flex;align-items:center;justify-content:center;
     min-height:100vh;padding:24px}

/* ── Hoja A4 landscape ── */
.page{
  width:297mm;height:210mm;
  background:#fff;
  display:flex;position:relative;overflow:hidden;
  box-shadow:0 8px 40px rgba(0,0,0,.35);
}

/* ── Decoración izquierda roja ── */
.deco{
  width:38mm;height:100%;flex-shrink:0;
  position:relative;overflow:hidden;
  background:#c0000c;
}
/* curva blanca grande */
.deco::before{
  content:'';position:absolute;
  top:-10%;right:-55px;
  width:140px;height:120%;
  background:#fff;
  border-radius:50% 0 0 50%;
}
/* segunda curva más pequeña para el efecto ondulado */
.deco::after{
  content:'';position:absolute;
  top:10%;right:-78px;
  width:120px;height:90%;
  background:rgba(255,255,255,.18);
  border-radius:50% 0 0 50%;
}
/* línea fina decorativa */
.deco-stripe{
  position:absolute;top:0;right:0;
  width:4px;height:100%;
  background:rgba(255,255,255,.25);
}

/* ── Zona de contenido ── */
.content{
  flex:1;display:flex;flex-direction:column;
  padding:11px 24px 10px 16px;
  position:relative;
}

/* ── Barra de logos ── */
.logos{
  display:flex;justify-content:space-between;align-items:center;
  padding-bottom:9px;margin-bottom:4px;
  border-bottom:1px solid #ddd;
}
.logo-mimp{height:40px;width:auto}
.logo-gob{height:44px;width:auto;background:#fff;padding:3px 6px;border-radius:4px}

/* ── Cuerpo central ── */
.cuerpo{
  flex:1;display:flex;flex-direction:column;
  align-items:center;justify-content:center;
  text-align:center;
  gap:0;
  padding:4px 20px 0;
}
.lbl-constancia{
  font-size:70px;font-weight:900;
  color:#666;letter-spacing:5px;
  text-transform:uppercase;
  margin-bottom:2px;
  line-height:1;
}
.lbl-otorgada{
  font-size:12px;color:#888;
  margin-bottom:6px;
}
.nombre-participante{
  font-size:30px;font-weight:900;
  color:#111;letter-spacing:.3px;
  line-height:1.15;
  margin-bottom:8px;
}
.lbl-por{font-size:11px;color:#777;margin-bottom:3px}
.evento-nombre{
  font-size:13px;font-weight:700;color:#111;
  margin-bottom:6px;line-height:1.3;
}
.detalles{
  font-size:11px;color:#888;line-height:1.7;
}

/* ── Firma ── */
.firma-zona{
  display:flex;flex-direction:column;
  align-items:center;
  margin-top:4px;
}
.firma-img-wrap{
  height:46px;
  display:flex;align-items:flex-end;justify-content:flex-start;
  margin-bottom:3px;
}
.firma-img-wrap img{max-height:44px;max-width:170px;object-fit:contain}
.firma-linea{border-top:1.5px solid #444;width:200px;margin:0 auto 3px}
.firma-nombre{font-size:10px;font-weight:700;color:#222}
.firma-cargo{font-size:9px;color:#666;line-height:1.5;text-align:center}

/* ── Código verificación ── */
.qr-zona{
  position:absolute;
  right:20px;bottom:10px;
  text-align:right;
  font-size:7.5px;color:#ccc;
  line-height:1.5;
}
.qr-cod{
  font-family:'Courier New',monospace;
  letter-spacing:2px;color:#bbb;font-size:8.5px;
}

@media print{
  html,body{width:297mm;height:210mm;padding:0;min-height:auto;
            background:#fff!important;overflow:hidden}
  .page{box-shadow:none;width:297mm;height:210mm}
  *{-webkit-print-color-adjust:exact!important;print-color-adjust:exact!important}
}
</style>
</head>
<body>
<div class="page">

  <!-- Decoración roja izquierda -->
  <div class="deco"><div class="deco-stripe"></div></div>

  <!-- Contenido -->
  <div class="content">

    <!-- Logos -->
    <div class="logos">
      <?php if($logoMimp): ?>
        <img class="logo-mimp" src="<?=$logoMimp?>" alt="MIMP">
      <?php else: ?>
        <div style="font-size:11px;font-weight:700;color:#c0000c">MIMP — Ministerio de la Mujer<br>y Poblaciones Vulnerables</div>
      <?php endif?>
      <?php if($logoGob): ?>
        <img class="logo-gob" src="<?=$logoGob?>" alt="Gobierno del Perú">
      <?php else: ?>
        <div style="font-size:11px;color:#555;text-align:right">Gobierno del Perú</div>
      <?php endif?>
    </div>

    <!-- Cuerpo -->
    <div class="cuerpo">
      <div class="lbl-constancia">Constancia</div>
      <div class="lbl-otorgada">Otorgada a:</div>
      <div class="nombre-participante"><?=htmlspecialchars($p['nombres'].' '.$p['apellidos'])?></div>
      <div class="lbl-por">Por haber participado en:</div>
      <div class="evento-nombre"><?=htmlspecialchars($evento['nombre'])?></div>
      <div class="detalles">
        <?php
          $lineas = [];
          if (!empty($evento['lugar']) && $fecha)
            $lineas[] = htmlspecialchars($evento['lugar']).' &ndash; '.$fecha;
          elseif (!empty($evento['lugar']))
            $lineas[] = htmlspecialchars($evento['lugar']);
          elseif ($fecha)
            $lineas[] = $fecha;
          if (!empty($evento['horas']) && $evento['horas'] > 0)
            $lineas[] = 'con una duración de <b>'.number_format($evento['horas'],1).' horas académicas.</b>';
          echo implode('<br>', $lineas);
        ?>
      </div>
    </div>

    <!-- Firma -->
    <div class="firma-zona">
      <?php if($firmaTag): ?>
      <div class="firma-img-wrap"><?=$firmaTag?></div>
      <?php endif?>
      <div class="firma-linea"></div>
      <div class="firma-nombre"><?=htmlspecialchars($evento['firmante_nombre']??'Firma Autorizada')?></div>
      <div class="firma-cargo">
        <?=htmlspecialchars($evento['firmante_cargo']??'')?>
        <?php if(!empty($evento['firmante_institucion'])): ?>
        <br><?=htmlspecialchars($evento['firmante_institucion'])?>
        <?php endif?>
      </div>
    </div>

    <!-- Código QR -->
    <div class="qr-zona">
      Código de verificación:<br>
      <span class="qr-cod"><?=htmlspecialchars($p['codigo_unico'])?></span><br>
      <span style="font-size:7px"><?=APP_URL?>/validar/<?=htmlspecialchars($p['codigo_unico'])?></span>
    </div>

  </div>
</div>
</body></html>
<?php
        $html = ob_get_clean();
        if (!is_dir(CERT_PATH)) mkdir(CERT_PATH, 0755, true);
        file_put_contents(CERT_PATH.$filename, $html);
        Certificado::guardar($p['id'], $filename);
        return $filename;
    }
}

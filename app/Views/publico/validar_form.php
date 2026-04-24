<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Verificar Constancia — <?=APP_NAME?></title>
<link rel="stylesheet" href="<?=APP_URL?>/public/css/app.css">
</head>
<body class="pub-bg">
<div class="pub-wrap">
  <div class="pub-header">
    <div class="pub-logo">🎓</div>
    <h1><?=APP_NAME?></h1>
    <p>Sistema de Verificación de Constancias</p>
  </div>
  <div class="pub-card">
    <h2>Verifica tu constancia</h2>
    <p style="color:#666;font-size:13px;margin-bottom:20px">
      Ingresa el código único que aparece en tu constancia para verificar su autenticidad.
    </p>
    <form method="POST" action="<?=APP_URL?>/validar/buscar">
      <div class="fg">
        <label>Código de verificación</label>
        <input type="text" name="codigo" required autofocus
               placeholder="Ej: A3F7B2C1D9"
               style="text-transform:uppercase;letter-spacing:3px;font-family:monospace;font-size:20px;text-align:center"
               maxlength="20">
      </div>
      <button type="submit" class="btn btn-primary w100" style="margin-top:8px;padding:12px">
        🔍 Verificar Constancia
      </button>
    </form>
  </div>
  <p style="text-align:center;margin-top:16px;font-size:12px;color:rgba(255,255,255,.6)">
    Sistema oficial de verificación — <?=APP_NAME?>
  </p>
</div>
</body></html>

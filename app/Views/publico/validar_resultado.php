<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Verificación — <?=APP_NAME?></title>
<link rel="stylesheet" href="<?=APP_URL?>/public/css/app.css">
</head>
<body class="pub-bg">
<div class="pub-wrap">
  <div class="pub-header">
    <div class="pub-logo">🎓</div>
    <h1><?=APP_NAME?></h1>
  </div>

  <?php if(empty($p)): ?>
  <!-- No encontrado -->
  <div class="pub-card" style="border-top:4px solid #c0392b">
    <div style="font-size:52px;text-align:center;margin-bottom:12px">❌</div>
    <h2 style="text-align:center;color:#c0392b">Constancia no encontrada</h2>
    <p style="text-align:center;color:#666;margin:12px 0 20px;font-size:13px">
      El código <code style="background:#f5f5f5;padding:2px 8px;border-radius:4px;letter-spacing:2px">
      <?=htmlspecialchars($codigo)?></code> no corresponde a ninguna constancia registrada.
    </p>
    <a href="<?=APP_URL?>/validar" class="btn btn-outline w100">← Intentar con otro código</a>
  </div>

  <?php else: ?>
  <!-- Encontrado -->
  <div class="pub-card" style="border-top:4px solid #1e7e34">
    <div style="font-size:52px;text-align:center;margin-bottom:8px">✅</div>
    <h2 style="text-align:center;color:#1e7e34;margin-bottom:16px">Constancia Válida</h2>

    <div class="verif-table">
      <div class="vrow"><span>Participante</span>
        <b><?=htmlspecialchars(strtoupper($p['apellidos'].', '.$p['nombres']))?></b></div>
      <?php if($p['dni']): ?>
      <div class="vrow"><span>DNI</span><b><?=htmlspecialchars($p['dni'])?></b></div>
      <?php endif?>
      <?php if($p['cargo']||$p['institucion']): ?>
      <div class="vrow"><span>Cargo / Institución</span>
        <b><?=htmlspecialchars(trim(($p['cargo']??'').($p['cargo']&&$p['institucion']?' / ':'').($p['institucion']??'')))?></b></div>
      <?php endif?>
      <div class="vrow"><span>Evento</span><b><?=htmlspecialchars($p['evento_nombre'])?></b></div>
      <?php if(!empty($p['fecha_inicio'])): ?>
      <div class="vrow"><span>Fecha</span><b>
        <?=date('d/m/Y',strtotime($p['fecha_inicio']))?>
        <?php if(!empty($p['fecha_fin'])&&$p['fecha_fin']!=$p['fecha_inicio']): ?>
          al <?=date('d/m/Y',strtotime($p['fecha_fin']))?>
        <?php endif?>
      </b></div>
      <?php endif?>
      <?php if(!empty($p['horas'])&&$p['horas']>0): ?>
      <div class="vrow"><span>Duración</span><b><?=$p['horas']?> horas académicas</b></div>
      <?php endif?>
      <?php if(!empty($p['firmante_nombre'])): ?>
      <div class="vrow"><span>Firmante</span>
        <b><?=htmlspecialchars($p['firmante_nombre'])?> — <?=htmlspecialchars($p['firmante_cargo']??'')?></b></div>
      <?php endif?>
      <div class="vrow"><span>Código</span>
        <code style="letter-spacing:2px;font-size:13px"><?=htmlspecialchars($p['codigo_unico'])?></code></div>
      <?php if(!empty($p['generado_en'])): ?>
      <div class="vrow"><span>Emitido</span><b><?=date('d/m/Y H:i',strtotime($p['generado_en']))?></b></div>
      <?php endif?>
    </div>

    <?php if(!empty($p['cert_path'])): ?>
    <a href="<?=APP_URL?>/ver/<?=urlencode($p['codigo_unico'])?>" target="_blank"
       class="btn btn-primary w100" style="margin-top:18px;padding:12px;font-size:14px">
      📄 Ver / Imprimir Constancia
    </a>
    <?php endif?>
  </div>
  <?php endif?>

  <div style="text-align:center;margin-top:14px">
    <a href="<?=APP_URL?>/validar" style="color:rgba(255,255,255,.7);font-size:13px">
      ← Verificar otro código
    </a>
  </div>
</div>
</body></html>

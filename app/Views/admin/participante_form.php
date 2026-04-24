<?php ob_start();
$edit   = isset($p);
$action = $edit
    ? APP_URL.'/admin/participante/'.$p['id'].'/actualizar'
    : APP_URL.'/admin/evento/'.$evento['id'].'/participante/guardar';
?>
<div class="ph">
  <div><h1><?=$titulo?></h1>
    <p class="ph-sub"><?=htmlspecialchars($evento['nombre'])?></p></div>
  <a href="<?=APP_URL?>/admin/evento/<?=$evento['id']?>/participantes" class="btn btn-outline">← Volver</a>
</div>
<div class="fcard" style="max-width:640px">
<form method="POST" action="<?=$action?>">
  <div class="fg-grid">
    <div class="fg"><label>Nombres *</label>
      <input type="text" name="nombres" required autofocus
             placeholder="Ej: María Claudia"
             value="<?=htmlspecialchars($p['nombres']??'')?>"></div>
    <div class="fg"><label>Apellidos *</label>
      <input type="text" name="apellidos" required
             placeholder="Ej: Quispe Mamani"
             value="<?=htmlspecialchars($p['apellidos']??'')?>"></div>
    <div class="fg"><label>DNI / Documento</label>
      <input type="text" name="dni" placeholder="45678901"
             value="<?=htmlspecialchars($p['dni']??'')?>"></div>
    <div class="fg"><label>Correo electrónico</label>
      <input type="email" name="email" placeholder="correo@ejemplo.com"
             value="<?=htmlspecialchars($p['email']??'')?>"></div>
    <div class="fg"><label>Cargo</label>
      <input type="text" name="cargo" placeholder="Ej: Especialista"
             value="<?=htmlspecialchars($p['cargo']??'')?>"></div>
    <div class="fg"><label>Institución</label>
      <input type="text" name="institucion" placeholder="Ej: MIMP"
             value="<?=htmlspecialchars($p['institucion']??'')?>"></div>
  </div>
  <?php if($edit): ?>
  <div class="info-b">
    <b>Código único:</b> <code><?=htmlspecialchars($p['codigo_unico'])?></code>
    &nbsp;·&nbsp; <b>Estado:</b> <span class="badge <?=$p['estado']?>"><?=ucfirst($p['estado'])?></span>
  </div>
  <?php endif?>
  <div class="factions">
    <a href="<?=APP_URL?>/admin/evento/<?=$evento['id']?>/participantes" class="btn btn-outline">Cancelar</a>
    <button type="submit" class="btn btn-primary"><?=$edit?'Guardar cambios':'Agregar participante'?></button>
  </div>
</form>
</div>
<?php $content=ob_get_clean(); include BASE_PATH.'/app/Views/layouts/admin.php'; ?>

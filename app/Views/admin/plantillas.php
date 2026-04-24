<?php ob_start(); ?>
<div class="ph">
  <div><h1>Plantillas de Certificado</h1>
    <p class="ph-sub">Sube imágenes A4 horizontal como fondo de tus constancias</p></div>
  <a href="<?=APP_URL?>/admin/plantilla/nuevo" class="btn btn-primary">+ Nueva Plantilla</a>
</div>

<?php if(empty($plantillas)): ?>
<div class="empty"><div class="empty-ico">🖼️</div><h3>No hay plantillas</h3>
  <p>Crea tu primera plantilla subiendo una imagen de fondo.</p>
  <a href="<?=APP_URL?>/admin/plantilla/nuevo" class="btn btn-primary">Nueva Plantilla</a></div>
<?php else: ?>
<div class="pl-grid">
  <?php foreach($plantillas as $pl): ?>
  <div class="pl-card">
    <div class="pl-prev">
      <?php if($pl['fondo_path']): ?>
        <img src="<?=APP_URL?>/public/uploads/fondos/<?=htmlspecialchars($pl['fondo_path'])?>" alt="Fondo">
      <?php else: ?>
        <div class="pl-noimg">📄<br><small>Sin imagen</small></div>
      <?php endif?>
    </div>
    <div class="pl-info">
      <div class="fw"><?=htmlspecialchars($pl['nombre'])?></div>
      <?php if($pl['descripcion']): ?>
      <div class="sm" style="color:#888;margin-top:3px"><?=htmlspecialchars($pl['descripcion'])?></div>
      <?php endif?>
      <div class="abtn" style="margin-top:10px">
        <a href="<?=APP_URL?>/admin/plantilla/<?=$pl['id']?>/editar" class="btn btn-sm btn-outline">✏️ Editar</a>
        <a href="<?=APP_URL?>/admin/plantilla/<?=$pl['id']?>/eliminar" class="btn btn-sm btn-danger"
           onclick="return confirm('¿Eliminar esta plantilla?')">🗑️</a>
      </div>
    </div>
  </div>
  <?php endforeach?>
</div>
<?php endif?>
<div class="back-link"><a href="<?=APP_URL?>/admin">← Volver al panel</a></div>
<?php $content=ob_get_clean(); include BASE_PATH.'/app/Views/layouts/admin.php'; ?>

<?php ob_start(); ?>
<div class="ph">
  <div><h1>Firmantes</h1>
    <p class="ph-sub">Directores o responsables que firman las constancias</p></div>
  <a href="<?=APP_URL?>/admin/firmante/nuevo" class="btn btn-primary">+ Nuevo Firmante</a>
</div>

<?php if(empty($firmantes)): ?>
<div class="empty"><div class="empty-ico">✍️</div><h3>No hay firmantes</h3>
  <p>Agrega al director o responsable que firmará las constancias.</p>
  <a href="<?=APP_URL?>/admin/firmante/nuevo" class="btn btn-primary">Agregar Firmante</a></div>
<?php else: ?>
<div class="card-table">
<table class="tbl">
  <thead><tr><th>Firma</th><th>Nombre completo</th><th>Cargo</th><th>Institución</th><th>Estado</th><th>Acciones</th></tr></thead>
  <tbody>
  <?php foreach($firmantes as $f): ?>
  <tr>
    <td style="width:130px">
      <?php if($f['firma_path']): ?>
        <img src="<?=APP_URL?>/public/uploads/firmas/<?=htmlspecialchars($f['firma_path'])?>"
             style="max-width:120px;max-height:52px;object-fit:contain;background:#f8f8f8;
                    padding:4px;border-radius:4px;border:1px solid #eee">
      <?php else: ?>
        <div style="width:120px;height:52px;background:#f0f0f0;border-radius:4px;
                    display:flex;align-items:center;justify-content:center;font-size:11px;color:#bbb">Sin firma</div>
      <?php endif?>
    </td>
    <td><div class="fw"><?=htmlspecialchars($f['nombre'])?></div></td>
    <td class="sm"><?=htmlspecialchars($f['cargo'])?></td>
    <td class="sm"><small><?=htmlspecialchars($f['institucion']??'—')?></small></td>
    <td><span class="badge <?=$f['activo']?'env':'pend'?>"><?=$f['activo']?'Activo':'Inactivo'?></span></td>
    <td>
      <div class="abtn">
        <a href="<?=APP_URL?>/admin/firmante/<?=$f['id']?>/editar" class="btn btn-sm btn-outline">✏️ Editar</a>
        <a href="<?=APP_URL?>/admin/firmante/<?=$f['id']?>/eliminar" class="btn btn-sm btn-danger"
           onclick="return confirm('¿Eliminar este firmante?')">🗑️</a>
      </div>
    </td>
  </tr>
  <?php endforeach?>
  </tbody>
</table>
</div>
<?php endif?>
<div class="back-link"><a href="<?=APP_URL?>/admin">← Volver</a></div>
<?php $content=ob_get_clean(); include BASE_PATH.'/app/Views/layouts/admin.php'; ?>

<?php ob_start(); ?>
<div class="ph">
  <div><h1>Eventos</h1><p class="ph-sub">Administra eventos y genera constancias</p></div>
  <a href="<?=APP_URL?>/admin/evento/nuevo" class="btn btn-primary">+ Nuevo Evento</a>
</div>
<?php if(empty($eventos)): ?>
<div class="empty"><div class="empty-ico">📋</div><h3>No hay eventos</h3>
  <p>Crea tu primer evento para comenzar.</p>
  <a href="<?=APP_URL?>/admin/evento/nuevo" class="btn btn-primary">Crear Evento</a></div>
<?php else: ?>
<div class="card-table">
<table class="tbl">
  <thead><tr><th>Evento</th><th>Fechas</th><th>Lugar</th><th>Firmante</th><th>Plantilla</th><th>Acciones</th></tr></thead>
  <tbody>
  <?php foreach($eventos as $e): $s=Evento::stats($e['id']); ?>
  <tr>
    <td>
      <div class="fw"><?=htmlspecialchars($e['nombre'])?></div>
      <div class="badges">
        <span class="badge pend"><?=$s['pendientes']?> pendientes</span>
        <span class="badge gen"><?=$s['generados']?> generados</span>
        <span class="badge env"><?=$s['enviados']?> enviados</span>
      </div>
    </td>
    <td class="sm"><?=!empty($e['fecha_inicio'])?date('d/m/Y',strtotime($e['fecha_inicio'])):'—'?></td>
    <td class="sm"><?=htmlspecialchars($e['lugar']??'—')?></td>
    <td class="sm">
      <?php if(!empty($e['firma_path'])): ?>
        <img src="<?=APP_URL?>/public/uploads/firmas/<?=htmlspecialchars($e['firma_path'])?>"
             style="max-height:30px;max-width:90px;object-fit:contain;vertical-align:middle"> <br>
      <?php endif?>
      <small><?=htmlspecialchars($e['firmante_nombre']??'—')?></small>
    </td>
    <td class="sm">
      <?php if(!empty($e['fondo_path'])): ?>
        <img src="<?=APP_URL?>/public/uploads/fondos/<?=htmlspecialchars($e['fondo_path'])?>"
             style="max-height:30px;max-width:60px;object-fit:cover;border-radius:3px;vertical-align:middle"> 
      <?php endif?>
      <small><?=htmlspecialchars($e['plantilla_nombre']??'—')?></small>
    </td>
    <td>
      <div class="abtn">
        <a href="<?=APP_URL?>/admin/evento/<?=$e['id']?>/participantes" class="btn btn-primary btn-sm">👥 Participantes</a>
        <a href="<?=APP_URL?>/admin/evento/<?=$e['id']?>/editar" class="btn btn-outline btn-sm">✏️ Editar</a>
      </div>
    </td>
  </tr>
  <?php endforeach?>
  </tbody>
</table>
</div>
<?php endif?>
<?php $content=ob_get_clean(); include BASE_PATH.'/app/Views/layouts/admin.php'; ?>

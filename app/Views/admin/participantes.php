<?php ob_start(); ?>
<div class="ph" style="flex-wrap:wrap;gap:10px">
  <div>
    <a href="<?=APP_URL?>/admin" style="font-size:12px;color:#888">← Eventos</a>
    <h1 style="margin-top:2px"><?=htmlspecialchars($evento['nombre'])?></h1>
    <div class="stat-row">
      <span class="sp">Total: <b><?=$stats['total']?></b></span>
      <span class="sp pend">⏳ <?=$stats['pendientes']?> pendientes</span>
      <span class="sp gen">✅ <?=$stats['generados']?> generados</span>
      <span class="sp env">📧 <?=$stats['enviados']?> enviados</span>
    </div>
  </div>
  <div class="abtn" style="flex-wrap:wrap">
    <a href="<?=APP_URL?>/admin/evento/<?=$evento['id']?>/participante/nuevo" class="btn btn-primary">+ Agregar Participante</a>
    <a href="<?=APP_URL?>/admin/evento/<?=$evento['id']?>/subir-excel" class="btn btn-outline">📤 Subir Excel</a>
    <a href="<?=APP_URL?>/admin/evento/<?=$evento['id']?>/generar-todos" class="btn btn-primary"
       onclick="return confirm('¿Generar certificados para todos los participantes?')">🎓 Generar Todos</a>
    <span class="btn btn-disabled" title="Envío por correo no habilitado aún — se integrará con Zimbra">📧 Enviar Todos</span>
  </div>
</div>

<form method="GET" class="search-f">
  <input type="text" name="q" placeholder="Buscar por nombre, apellido, DNI o email..." value="<?=htmlspecialchars($q)?>">
  <button type="submit" class="btn btn-outline">🔍 Buscar</button>
  <?php if($q): ?><a href="<?=APP_URL?>/admin/evento/<?=$evento['id']?>/participantes" class="btn btn-outline">✕</a><?php endif?>
</form>

<?php if(empty($participantes)): ?>
<div class="empty">
  <div class="empty-ico">👥</div>
  <h3><?=$q?'Sin resultados para "'.$q.'"':'No hay participantes aún'?></h3>
  <?php if(!$q): ?>
  <p>Agrega uno a uno o sube un Excel con la lista completa.</p>
  <div class="abtn" style="justify-content:center;margin-top:12px">
    <a href="<?=APP_URL?>/admin/evento/<?=$evento['id']?>/participante/nuevo" class="btn btn-primary">+ Agregar Participante</a>
    <a href="<?=APP_URL?>/admin/evento/<?=$evento['id']?>/subir-excel" class="btn btn-outline">📤 Subir Excel</a>
  </div>
  <?php endif?>
</div>
<?php else: ?>
<div class="card-table">
<table class="tbl">
  <thead><tr>
    <th>N°</th><th>Apellidos y Nombres</th><th>DNI</th><th>Email</th>
    <th>Cargo / Institución</th><th>Código</th><th>Estado</th><th>Acciones</th>
  </tr></thead>
  <tbody>
  <?php foreach($participantes as $i=>$p): ?>
  <tr>
    <td class="sm text-c"><?=$i+1?></td>
    <td><div class="fw"><?=htmlspecialchars($p['apellidos'].', '.$p['nombres'])?></div></td>
    <td class="sm"><?=htmlspecialchars($p['dni'])?></td>
    <td class="sm"><small><?=htmlspecialchars($p['email'])?></small></td>
    <td class="sm"><small><?=htmlspecialchars(trim(($p['cargo']??'').($p['cargo']&&$p['institucion']?' / ':'').($p['institucion']??'')))?></small></td>
    <td><code class="cod"><?=htmlspecialchars($p['codigo_unico'])?></code></td>
    <td><span class="badge <?=$p['estado']?>"><?=ucfirst($p['estado'])?></span></td>
    <td>
      <div class="abtn">
        <a href="<?=APP_URL?>/admin/participante/<?=$p['id']?>/editar"
           class="btn btn-sm btn-outline" title="Editar datos">✏️ Editar</a>
        <a href="<?=APP_URL?>/admin/participante/<?=$p['id']?>/generar"
           class="btn btn-sm btn-primary" title="Generar certificado">🎓 Generar</a>
        <?php if(!empty($p['cert_path'])): ?>
        <a href="<?=APP_URL?>/ver/<?=urlencode($p['codigo_unico'])?>"
           class="btn btn-sm btn-outline" title="Ver constancia" target="_blank">👁️ Ver</a>
        <a href="<?=APP_URL?>/admin/participante/<?=$p['id']?>/descargar"
           class="btn btn-sm btn-outline" title="Descargar constancia">⬇️ Descargar</a>
        <?php endif?>
        <span class="btn btn-sm btn-disabled" title="Envío por correo no habilitado aún">📧</span>
        <a href="<?=APP_URL?>/admin/participante/<?=$p['id']?>/eliminar"
           class="btn btn-sm btn-danger" title="Eliminar participante"
           onclick="return confirm('¿Eliminar a <?=htmlspecialchars(addslashes($p['nombres'].' '.$p['apellidos']))?>')">🗑️</a>
      </div>
    </td>
  </tr>
  <?php endforeach?>
  </tbody>
</table>
</div>
<p style="margin-top:10px;font-size:12px;color:#999"><?=count($participantes)?> participante(s) encontrado(s)</p>
<?php endif?>
<?php $content=ob_get_clean(); include BASE_PATH.'/app/Views/layouts/admin.php'; ?>

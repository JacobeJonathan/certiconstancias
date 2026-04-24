<?php ob_start();
$edit   = isset($evento);
$action = $edit ? APP_URL.'/admin/evento/'.$evento['id'].'/actualizar' : APP_URL.'/admin/evento/guardar';
?>
<div class="ph">
  <div><h1><?=$titulo?></h1></div>
  <a href="<?=APP_URL?>/admin" class="btn btn-outline">← Volver</a>
</div>
<div class="fcard">
<form method="POST" action="<?=$action?>">
  <div class="fg-grid">
    <div class="fg span2"><label>Nombre del evento *</label>
      <input type="text" name="nombre" required placeholder="Ej: Taller de Gestión Pública 2025"
             value="<?=htmlspecialchars($evento['nombre']??'')?>"></div>
    <div class="fg span2"><label>Descripción</label>
      <textarea name="descripcion" rows="2"><?=htmlspecialchars($evento['descripcion']??'')?></textarea></div>
    <div class="fg"><label>Fecha inicio</label>
      <input type="date" name="fecha_inicio" value="<?=$evento['fecha_inicio']??''?>"></div>
    <div class="fg"><label>Fecha fin</label>
      <input type="date" name="fecha_fin" value="<?=$evento['fecha_fin']??''?>"></div>
    <div class="fg"><label>Lugar</label>
      <input type="text" name="lugar" placeholder="Lima, Perú" value="<?=htmlspecialchars($evento['lugar']??'')?>"></div>
    <div class="fg"><label>Horas académicas</label>
      <input type="number" name="horas" min="0" step="0.5" value="<?=$evento['horas']??0?>"></div>

    <div class="fg">
      <label>Plantilla de certificado *
        <a href="<?=APP_URL?>/admin/plantilla/nuevo" target="_blank" style="font-size:11px;margin-left:6px">+ Nueva</a>
      </label>
      <select name="plantilla_id" required>
        <option value="">— Seleccionar —</option>
        <?php foreach($plantillas as $pl): ?>
        <option value="<?=$pl['id']?>" <?=($evento['plantilla_id']??'')==$pl['id']?'selected':''?>>
          <?=htmlspecialchars($pl['nombre'])?>
        </option><?php endforeach?>
      </select>
    </div>

    <div class="fg">
      <label>Firmante (director/responsable)
        <a href="<?=APP_URL?>/admin/firmante/nuevo" target="_blank" style="font-size:11px;margin-left:6px">+ Nuevo</a>
      </label>
      <select name="firmante_id" id="sel-firmante">
        <option value="">— Sin firmante —</option>
        <?php foreach($firmantes as $f): ?>
        <option value="<?=$f['id']?>"
          data-nombre="<?=htmlspecialchars($f['nombre'])?>"
          data-cargo="<?=htmlspecialchars($f['cargo'])?>"
          data-img="<?=$f['firma_path']?APP_URL.'/public/uploads/firmas/'.htmlspecialchars($f['firma_path']):''?>"
          <?=($evento['firmante_id']??'')==$f['id']?'selected':''?>>
          <?=htmlspecialchars($f['nombre'])?> — <?=htmlspecialchars($f['cargo'])?>
        </option><?php endforeach?>
      </select>
    </div>

    <div class="fg span2" id="firma-prev" style="display:none">
      <div style="display:flex;align-items:center;gap:14px;background:#f0f4f8;border:1px solid #c5d4e8;border-radius:6px;padding:12px 16px">
        <img id="firma-prev-img" src="" style="max-height:50px;max-width:160px;object-fit:contain">
        <div><div id="firma-prev-nombre" style="font-weight:600;font-size:13px"></div>
             <div id="firma-prev-cargo"  style="font-size:11px;color:#666"></div></div>
      </div>
    </div>
  </div>

  <div class="factions">
    <a href="<?=APP_URL?>/admin" class="btn btn-outline">Cancelar</a>
    <button type="submit" class="btn btn-primary"><?=$edit?'Guardar cambios':'Crear evento →'?></button>
  </div>
</form>
</div>
<script>
const sel=document.getElementById('sel-firmante');
const prev=document.getElementById('firma-prev');
function updPrev(){
  const o=sel.options[sel.selectedIndex];
  const img=o.dataset.img;
  if(sel.value&&img){
    document.getElementById('firma-prev-img').src=img;
    document.getElementById('firma-prev-nombre').textContent=o.dataset.nombre;
    document.getElementById('firma-prev-cargo').textContent=o.dataset.cargo;
    prev.style.display='block';
  } else prev.style.display='none';
}
sel.addEventListener('change',updPrev); updPrev();
</script>
<?php $content=ob_get_clean(); include BASE_PATH.'/app/Views/layouts/admin.php'; ?>

<?php ob_start();
$edit   = isset($firmante);
$action = $edit ? APP_URL.'/admin/firmante/'.$firmante['id'].'/actualizar' : APP_URL.'/admin/firmante/guardar';
?>
<div class="ph">
  <div><h1><?=$titulo?></h1></div>
  <a href="<?=APP_URL?>/admin/firmantes" class="btn btn-outline">← Volver</a>
</div>
<div class="fcard" style="max-width:680px">
<form method="POST" action="<?=$action?>" enctype="multipart/form-data">
  <div class="fg-grid">
    <div class="fg span2">
      <label>Nombre completo *</label>
      <input type="text" name="nombre" required placeholder="Ej: Mg. Rosa Elena Huanca Quispe"
             value="<?=htmlspecialchars($firmante['nombre']??'')?>">
    </div>
    <div class="fg">
      <label>Cargo *</label>
      <input type="text" name="cargo" required placeholder="Ej: Directora General"
             value="<?=htmlspecialchars($firmante['cargo']??'')?>">
    </div>
    <div class="fg">
      <label>Institución</label>
      <input type="text" name="institucion" placeholder="Ej: MIMP"
             value="<?=htmlspecialchars($firmante['institucion']??'')?>">
    </div>
    <?php if($edit): ?>
    <div class="fg">
      <label>Estado</label>
      <select name="activo">
        <option value="1" <?=($firmante['activo']??1)?'selected':''?>>Activo</option>
        <option value="0" <?=!($firmante['activo']??1)?'selected':''?>>Inactivo</option>
      </select>
    </div>
    <?php endif?>
  </div>

  <div class="fg" style="margin-top:20px">
    <label>Imagen de la firma</label>
    <div style="display:flex;gap:20px;align-items:flex-start;flex-wrap:wrap">
      <div class="upload-zone" id="dz-firma" style="flex:1;min-width:260px;min-height:130px">
        <input type="file" name="firma" id="fi-firma" accept=".jpg,.jpeg,.png,.webp">
        <?php if($edit && !empty($firmante['firma_path'])): ?>
          <img src="<?=APP_URL?>/public/uploads/firmas/<?=htmlspecialchars($firmante['firma_path'])?>"
               id="firma-preview" style="max-height:80px;max-width:220px;object-fit:contain;margin-bottom:6px">
          <div style="font-size:11px;color:#999">Firma actual — sube una nueva para reemplazar</div>
        <?php else: ?>
          <img id="firma-preview" style="max-height:80px;max-width:220px;object-fit:contain;display:none;margin-bottom:6px">
          <div class="up-ico" style="font-size:28px">✍️</div>
          <div class="up-txt">Arrastra o <label for="fi-firma" class="up-link">selecciona la firma</label></div>
          <div class="up-hint">JPG · PNG con fondo transparente ideal · máx 2 MB</div>
        <?php endif?>
        <div id="firma-name" class="up-sel" style="display:none"></div>
      </div>
      <div style="background:#f0f4f8;border:1px solid #c5d4e8;border-radius:8px;padding:16px;min-width:200px;font-size:12px">
        <h4 style="color:#1a3a5c;margin-bottom:8px">💡 Consejos</h4>
        <ul style="padding-left:16px;line-height:1.9;color:#555">
          <li>Firma sobre papel blanco con pluma negra</li>
          <li>Escanea o fotografía en alta calidad</li>
          <li>Elimina el fondo con <b>remove.bg</b> (gratis)</li>
          <li>Guarda como <b>PNG transparente</b></li>
          <li>Tamaño ideal: ~400 × 150 px</li>
        </ul>
      </div>
    </div>
  </div>

  <div class="factions">
    <a href="<?=APP_URL?>/admin/firmantes" class="btn btn-outline">Cancelar</a>
    <button type="submit" class="btn btn-primary"><?=$edit?'Guardar cambios':'Registrar firmante'?></button>
  </div>
</form>
</div>
<script>
const fi=document.getElementById('fi-firma'), fn=document.getElementById('firma-name'),
      prev=document.getElementById('firma-preview'), dz=document.getElementById('dz-firma');
fi.addEventListener('change',()=>{
  if(fi.files[0]){
    fn.textContent='✅ '+fi.files[0].name; fn.style.display='block';
    const r=new FileReader(); r.onload=e=>{prev.src=e.target.result;prev.style.display='block';}; r.readAsDataURL(fi.files[0]);
  }
});
dz.addEventListener('dragover',e=>{e.preventDefault();dz.classList.add('dz-on')});
dz.addEventListener('dragleave',()=>dz.classList.remove('dz-on'));
dz.addEventListener('drop',e=>{e.preventDefault();dz.classList.remove('dz-on');fi.files=e.dataTransfer.files;fi.dispatchEvent(new Event('change'))});
</script>
<?php $content=ob_get_clean(); include BASE_PATH.'/app/Views/layouts/admin.php'; ?>

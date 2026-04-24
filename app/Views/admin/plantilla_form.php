<?php ob_start();
$edit   = isset($plantilla);
$action = $edit ? APP_URL.'/admin/plantilla/'.$plantilla['id'].'/actualizar' : APP_URL.'/admin/plantilla/guardar';
?>
<div class="ph">
  <div><h1><?=$titulo?></h1></div>
  <a href="<?=APP_URL?>/admin/plantillas" class="btn btn-outline">← Volver</a>
</div>
<div class="fcard" style="max-width:660px">
<form method="POST" action="<?=$action?>" enctype="multipart/form-data">
  <div class="fg" style="margin-bottom:14px">
    <label>Nombre de la plantilla *</label>
    <input type="text" name="nombre" required placeholder="Ej: Constancia Azul 2025"
           value="<?=htmlspecialchars($plantilla['nombre']??'')?>">
  </div>
  <div class="fg" style="margin-bottom:20px">
    <label>Descripción</label>
    <input type="text" name="descripcion" placeholder="Ej: Fondo con logo institucional"
           value="<?=htmlspecialchars($plantilla['descripcion']??'')?>">
  </div>
  <div class="fg">
    <label>Imagen de fondo
      <span style="font-weight:400;color:#888;font-size:11px">— A4 horizontal recomendado: 3508 × 2480 px (300 dpi)</span>
    </label>
    <div class="upload-zone" id="dz-fondo">
      <input type="file" name="fondo" id="fi-fondo" accept=".jpg,.jpeg,.png,.webp">
      <?php if($edit && !empty($plantilla['fondo_path'])): ?>
        <img src="<?=APP_URL?>/public/uploads/fondos/<?=htmlspecialchars($plantilla['fondo_path'])?>"
             id="fondo-preview" style="max-width:100%;max-height:140px;border-radius:5px;margin-bottom:8px">
        <div style="font-size:11px;color:#999">Imagen actual — sube una nueva para reemplazar</div>
      <?php else: ?>
        <img id="fondo-preview" style="max-width:100%;max-height:140px;border-radius:5px;display:none;margin-bottom:8px">
        <div class="up-ico">🖼️</div>
        <div class="up-txt">Arrastra la imagen o <label for="fi-fondo" class="up-link">selecciona archivo</label></div>
        <div class="up-hint">JPG · PNG · WEBP</div>
      <?php endif?>
      <div id="fondo-name" class="up-sel" style="display:none"></div>
    </div>
    <p style="font-size:12px;color:#888;margin-top:8px">
      💡 Diseña tu constancia en <b>Canva</b>, Word o PowerPoint → exporta como PNG/JPG en tamaño A4 landscape → sube aquí.
      El sistema coloca los textos encima automáticamente.
    </p>
  </div>
  <div class="factions">
    <a href="<?=APP_URL?>/admin/plantillas" class="btn btn-outline">Cancelar</a>
    <button type="submit" class="btn btn-primary"><?=$edit?'Guardar cambios':'Crear plantilla'?></button>
  </div>
</form>
</div>
<script>
const fi=document.getElementById('fi-fondo'), fn=document.getElementById('fondo-name'), prev=document.getElementById('fondo-preview'), dz=document.getElementById('dz-fondo');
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

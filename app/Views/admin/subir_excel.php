<?php ob_start(); ?>
<div class="ph">
  <div><h1>Subir Excel de Participantes</h1>
    <p class="ph-sub"><?=htmlspecialchars($evento['nombre'])?></p></div>
  <a href="<?=APP_URL?>/admin/evento/<?=$evento['id']?>/participantes" class="btn btn-outline">← Volver</a>
</div>

<div class="fcard" style="max-width:680px">
  <div class="info-b" style="margin-bottom:20px">
    <h3 style="margin-bottom:10px">📋 Formato del archivo</h3>
    <p style="margin-bottom:10px">El archivo debe tener estas columnas <b>en este orden exacto</b>
       (la primera fila es encabezado y se omite automáticamente):</p>
    <table class="tbl tbl-sm">
      <thead><tr><th>Col A</th><th>Col B</th><th>Col C</th><th>Col D</th><th>Col E</th><th>Col F</th></tr></thead>
      <tbody><tr>
        <td><b>Nombres *</b></td><td><b>Apellidos *</b></td>
        <td>DNI</td><td>Email</td><td>Cargo</td><td>Institución</td>
      </tr></tbody>
    </table>
    <p style="margin-top:10px;font-size:12px;color:#888">
      * Obligatorios. Formatos: <b>.xlsx</b> · <b>.xls</b> · <b>.csv</b><br>
      Después de subir el archivo podrás revisar y editar cada fila antes de guardar.
    </p>
    <a href="<?=APP_URL?>/public/plantilla_participantes.csv" download class="btn btn-outline btn-sm" style="margin-top:10px">
      ⬇️ Descargar plantilla CSV de ejemplo
    </a>
  </div>

  <form method="POST" action="<?=APP_URL?>/admin/evento/<?=$evento['id']?>/procesar-excel" enctype="multipart/form-data">
    <div class="upload-zone" id="dz">
      <input type="file" name="excel" id="fi" accept=".xlsx,.xls,.csv" required>
      <div class="up-ico">📂</div>
      <div class="up-txt">Arrastra el archivo aquí o
        <label for="fi" class="up-link">haz clic para seleccionar</label></div>
      <div class="up-hint">.xlsx · .xls · .csv — máximo 10 MB</div>
      <div id="fname" class="up-sel" style="display:none"></div>
    </div>
    <div class="factions">
      <a href="<?=APP_URL?>/admin/evento/<?=$evento['id']?>/participantes" class="btn btn-outline">Cancelar</a>
      <button type="submit" class="btn btn-primary">📤 Continuar →</button>
    </div>
  </form>
</div>

<script>
const fi=document.getElementById('fi'), fn=document.getElementById('fname'), dz=document.getElementById('dz');
fi.addEventListener('change',()=>{ if(fi.files[0]){fn.textContent='✅ '+fi.files[0].name;fn.style.display='block';}});
dz.addEventListener('dragover',e=>{e.preventDefault();dz.classList.add('dz-on')});
dz.addEventListener('dragleave',()=>dz.classList.remove('dz-on'));
dz.addEventListener('drop',e=>{e.preventDefault();dz.classList.remove('dz-on');fi.files=e.dataTransfer.files;fi.dispatchEvent(new Event('change'))});
</script>
<?php $content=ob_get_clean(); include BASE_PATH.'/app/Views/layouts/admin.php'; ?>

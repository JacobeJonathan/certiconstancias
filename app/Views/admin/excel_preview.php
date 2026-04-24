<?php ob_start(); ?>
<div class="ph">
  <div>
    <a href="<?=APP_URL?>/admin/evento/<?=$evento['id']?>/subir-excel" style="font-size:12px;color:#888">← Subir otro archivo</a>
    <h1 style="margin-top:2px">Revisar y editar participantes</h1>
    <p class="ph-sub"><?=htmlspecialchars($evento['nombre'])?> — <b><?=count($filas)?></b> filas encontradas</p>
  </div>
</div>

<div style="background:#fff3cd;border:1px solid #ffc107;border-radius:6px;padding:12px 16px;margin-bottom:16px;font-size:13px">
  ⚠️ <b>Revisa la información antes de guardar.</b>
  Puedes editar cualquier celda directamente. Marca la casilla "Omitir" en las filas que no quieras importar.
  Al confirmar, los participantes se guardarán en la base de datos.
</div>

<form method="POST" action="<?=APP_URL?>/admin/evento/<?=$evento['id']?>/importar-excel">
  <div class="card-table" style="overflow-x:auto">
  <table class="tbl tbl-edit">
    <thead>
      <tr>
        <th style="width:36px">N°</th>
        <th>Nombres *</th>
        <th>Apellidos *</th>
        <th>DNI</th>
        <th>Email</th>
        <th>Cargo</th>
        <th>Institución</th>
        <th style="width:60px;text-align:center">Omitir</th>
      </tr>
    </thead>
    <tbody>
    <?php foreach($filas as $i=>$fila): ?>
    <tr id="row-<?=$i?>" class="erow">
      <td class="text-c sm"><?=$i+1?></td>
      <td><input type="text" name="nombres[]"     class="cell-inp" required
                 value="<?=htmlspecialchars($fila[0]??'')?>"></td>
      <td><input type="text" name="apellidos[]"   class="cell-inp" required
                 value="<?=htmlspecialchars($fila[1]??'')?>"></td>
      <td><input type="text" name="dni[]"         class="cell-inp"
                 value="<?=htmlspecialchars($fila[2]??'')?>"></td>
      <td><input type="email" name="email[]"      class="cell-inp"
                 value="<?=htmlspecialchars($fila[3]??'')?>"></td>
      <td><input type="text" name="cargo[]"       class="cell-inp"
                 value="<?=htmlspecialchars($fila[4]??'')?>"></td>
      <td><input type="text" name="institucion[]" class="cell-inp"
                 value="<?=htmlspecialchars($fila[5]??'')?>"></td>
      <td style="text-align:center">
        <input type="checkbox" name="eliminar[]" value="<?=$i?>"
               class="omit-cb" title="Marcar para omitir esta fila"
               onchange="toggleRow(this,<?=$i?>)">
      </td>
    </tr>
    <?php endforeach?>
    </tbody>
  </table>
  </div>

  <div class="factions" style="margin-top:16px">
    <a href="<?=APP_URL?>/admin/evento/<?=$evento['id']?>/subir-excel" class="btn btn-outline">← Subir otro archivo</a>
    <button type="submit" class="btn btn-primary btn-lg"
            onclick="return confirm('¿Confirmar importación de los participantes seleccionados?')">
      ✅ Confirmar e Importar <?=count($filas)?> participante(s)
    </button>
  </div>
</form>

<style>
.tbl-edit td { padding:4px 6px; }
.cell-inp { width:100%; border:1px solid #ddd; border-radius:4px; padding:5px 7px;
            font-size:13px; font-family:inherit; transition:border-color .15s; }
.cell-inp:focus { outline:none; border-color:#2d6a9f; box-shadow:0 0 0 2px rgba(45,106,159,.1); }
.erow.omitted td { opacity:.4; }
.erow.omitted .cell-inp { background:#f5f5f5; }
.omit-cb { width:16px; height:16px; cursor:pointer; accent-color:#c0392b; }
</style>
<script>
function toggleRow(cb, i) {
  const row = document.getElementById('row-'+i);
  if (cb.checked) {
    row.classList.add('omitted');
    row.querySelectorAll('input[type=text],input[type=email]').forEach(inp=>inp.removeAttribute('required'));
  } else {
    row.classList.remove('omitted');
  }
}
</script>
<?php $content=ob_get_clean(); include BASE_PATH.'/app/Views/layouts/admin.php'; ?>

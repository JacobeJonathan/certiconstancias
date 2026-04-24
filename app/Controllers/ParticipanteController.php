<?php
class ParticipanteController {

    // ── Lista principal ────────────────────────────────────────
    public function lista($eid) {
        Auth::require();
        $evento       = Evento::find($eid);
        $q            = trim($_GET['q']??'');
        $participantes= Participante::porEvento($eid, $q);
        $stats        = Evento::stats($eid);
        $titulo       = 'Participantes';
        include BASE_PATH.'/app/Views/admin/participantes.php';
    }

    // ── Agregar uno individualmente ────────────────────────────
    public function nuevo($eid) {
        Auth::require();
        $evento = Evento::find($eid);
        $titulo = 'Agregar Participante';
        include BASE_PATH.'/app/Views/admin/participante_form.php';
    }

    public function guardar($eid) {
        Auth::require();
        $nombres   = trim($_POST['nombres']??'');
        $apellidos = trim($_POST['apellidos']??'');
        if (!$nombres || !$apellidos) {
            $_SESSION['error'] = 'Nombres y apellidos son obligatorios.';
            header('Location:'.APP_URL.'/admin/evento/'.$eid.'/participante/nuevo'); exit;
        }
        Participante::save(array_merge($_POST, ['evento_id'=>$eid]));
        $_SESSION['ok'] = 'Participante agregado correctamente.';
        header('Location:'.APP_URL.'/admin/evento/'.$eid.'/participantes'); exit;
    }

    // ── Subir Excel ────────────────────────────────────────────
    public function subirExcel($eid) {
        Auth::require();
        $evento = Evento::find($eid);
        $titulo = 'Subir Excel';
        include BASE_PATH.'/app/Views/admin/subir_excel.php';
    }

    public function procesarExcel($eid) {
        Auth::require();
        if (!isset($_FILES['excel']) || $_FILES['excel']['error'] !== UPLOAD_ERR_OK) {
            $_SESSION['error'] = 'No se recibió el archivo o hubo un error al subir.';
            header('Location:'.APP_URL.'/admin/evento/'.$eid.'/subir-excel'); exit;
        }
        $file = $_FILES['excel'];
        $ext  = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, ['xlsx','xls','csv'])) {
            $_SESSION['error'] = 'Solo se aceptan archivos .xlsx, .xls o .csv';
            header('Location:'.APP_URL.'/admin/evento/'.$eid.'/subir-excel'); exit;
        }
        $dest = UPLOAD_PATH.uniqid('excel_').'.'.$ext;
        if (!move_uploaded_file($file['tmp_name'], $dest)) {
            $_SESSION['error'] = 'No se pudo mover el archivo. Verifica permisos de la carpeta public/uploads/excel/';
            header('Location:'.APP_URL.'/admin/evento/'.$eid.'/subir-excel'); exit;
        }
        $filas = $ext === 'csv' ? $this->leerCSV($dest) : $this->leerXLSX($dest);
        @unlink($dest);

        if (empty($filas)) {
            $_SESSION['error'] = 'El archivo está vacío o no tiene el formato correcto.';
            header('Location:'.APP_URL.'/admin/evento/'.$eid.'/subir-excel'); exit;
        }

        // Guardar en sesión para mostrar grilla de previsualización
        $_SESSION['excel_preview'] = ['eid'=>$eid, 'filas'=>$filas];
        header('Location:'.APP_URL.'/admin/evento/'.$eid.'/preview-excel'); exit;
    }

    public function previewExcel($eid) {
        Auth::require();
        if (empty($_SESSION['excel_preview']) || $_SESSION['excel_preview']['eid'] != $eid) {
            header('Location:'.APP_URL.'/admin/evento/'.$eid.'/subir-excel'); exit;
        }
        $evento = Evento::find($eid);
        $filas  = $_SESSION['excel_preview']['filas'];
        $titulo = 'Previsualizar Excel';
        include BASE_PATH.'/app/Views/admin/excel_preview.php';
    }

    public function importarExcel($eid) {
        Auth::require();
        // Recibir filas editadas desde el formulario
        $nombres     = $_POST['nombres']     ?? [];
        $apellidos   = $_POST['apellidos']   ?? [];
        $dnis        = $_POST['dni']         ?? [];
        $emails      = $_POST['email']       ?? [];
        $cargos      = $_POST['cargo']       ?? [];
        $instituciones = $_POST['institucion'] ?? [];
        $eliminar    = $_POST['eliminar']    ?? [];  // indices a omitir

        $importados = 0;
        $omitidos   = 0;
        for ($i = 0; $i < count($nombres); $i++) {
            if (in_array($i, $eliminar)) { $omitidos++; continue; }
            $n = trim($nombres[$i]);
            $a = trim($apellidos[$i]);
            if (!$n || !$a) { $omitidos++; continue; }
            Participante::save([
                'evento_id'   => $eid,
                'nombres'     => $n,
                'apellidos'   => $a,
                'dni'         => trim($dnis[$i]??''),
                'email'       => trim($emails[$i]??''),
                'cargo'       => trim($cargos[$i]??''),
                'institucion' => trim($instituciones[$i]??''),
            ]);
            $importados++;
        }
        unset($_SESSION['excel_preview']);
        $_SESSION['ok'] = "Se importaron <b>$importados</b> participantes.".($omitidos?" ($omitidos omitidos)":'');
        header('Location:'.APP_URL.'/admin/evento/'.$eid.'/participantes'); exit;
    }

    // ── Editar ─────────────────────────────────────────────────
    public function editar($id) {
        Auth::require();
        $p      = Participante::find($id);
        $evento = Evento::find($p['evento_id']);
        $titulo = 'Editar Participante';
        include BASE_PATH.'/app/Views/admin/participante_form.php';
    }

    public function actualizar($id) {
        Auth::require();
        $p = Participante::find($id);
        Participante::update($id, $_POST);
        $_SESSION['ok'] = 'Participante actualizado.';
        header('Location:'.APP_URL.'/admin/evento/'.$p['evento_id'].'/participantes'); exit;
    }

    // ── Eliminar ───────────────────────────────────────────────
    public function eliminar($id) {
        Auth::require();
        $p = Participante::find($id);
        Participante::delete($id);
        $_SESSION['ok'] = 'Participante eliminado.';
        header('Location:'.APP_URL.'/admin/evento/'.$p['evento_id'].'/participantes'); exit;
    }

    // ── Parsers ────────────────────────────────────────────────
    private function leerCSV($path) {
        $filas = []; $f = fopen($path,'r');
        $enc  = ['UTF-8','Windows-1252','ISO-8859-1'];
        $head = fgetcsv($f); // saltar encabezado
        while ($row = fgetcsv($f)) {
            if (!array_filter($row)) continue;
            $filas[] = array_map(fn($v)=>$this->limpiar($v), $row);
        }
        fclose($f); return $filas;
    }

    private function leerXLSX($path) {
        $filas = [];
        $zip = new ZipArchive();
        if ($zip->open($path) !== true) return $filas;

        // Strings compartidos
        $strings = [];
        $sharedXml = $zip->getFromName('xl/sharedStrings.xml');
        if ($sharedXml) {
            if (preg_match_all('/<t(?:\s[^>]*)?>([^<]*)<\/t>/s', $sharedXml, $m))
                $strings = array_map(fn($s)=>html_entity_decode($s, ENT_XML1,'UTF-8'), $m[1]);
        }

        // Hoja 1
        $sheetXml = $zip->getFromName('xl/worksheets/sheet1.xml');
        $zip->close();
        if (!$sheetXml) return $filas;

        preg_match_all('/<row[^>]*>(.*?)<\/row>/s', $sheetXml, $rows);
        $primera = true;
        foreach ($rows[1] as $rowXml) {
            if ($primera) { $primera = false; continue; } // saltar encabezado
            preg_match_all('/<c\s([^>]*)>(.*?)<\/c>/s', $rowXml, $cells, PREG_SET_ORDER);
            $fila = [];
            foreach ($cells as $cell) {
                $attrs = $cell[1]; $inner = $cell[2];
                preg_match('/<v>(.*?)<\/v>/s', $inner, $vm);
                $val = $vm[1] ?? '';
                if (strpos($attrs,'t="s"') !== false) {
                    $val = $strings[(int)$val] ?? '';
                } elseif (strpos($attrs,'t="inlineStr"') !== false) {
                    preg_match('/<t>(.*?)<\/t>/s', $inner, $tm);
                    $val = $tm[1] ?? '';
                }
                $fila[] = $this->limpiar($val);
            }
            if (array_filter($fila)) $filas[] = $fila;
        }
        return $filas;
    }

    private function limpiar($s) {
        $s = trim($s);
        if (!mb_check_encoding($s, 'UTF-8'))
            $s = mb_convert_encoding($s, 'UTF-8', 'Windows-1252');
        return $s;
    }
}

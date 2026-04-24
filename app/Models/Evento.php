<?php
class Evento {
    public static function all() {
        return DB::all("SELECT e.*,
            p.nombre AS plantilla_nombre, p.fondo_path,
            f.nombre AS firmante_nombre, f.cargo AS firmante_cargo,
            f.firma_path
            FROM eventos e
            LEFT JOIN plantillas p ON p.id=e.plantilla_id
            LEFT JOIN firmantes  f ON f.id=e.firmante_id
            ORDER BY e.creado_en DESC");
    }

    public static function find($id) {
        return DB::one("SELECT e.*,
            p.nombre AS plantilla_nombre, p.fondo_path,
            f.nombre AS firmante_nombre, f.cargo AS firmante_cargo,
            f.institucion AS firmante_institucion, f.firma_path
            FROM eventos e
            LEFT JOIN plantillas p ON p.id=e.plantilla_id
            LEFT JOIN firmantes  f ON f.id=e.firmante_id
            WHERE e.id=?", [$id]);
    }

    public static function save($d, $uid) {
        DB::run("INSERT INTO eventos(nombre,descripcion,fecha_inicio,fecha_fin,lugar,horas,plantilla_id,firmante_id,creado_por)
                 VALUES(?,?,?,?,?,?,?,?,?)",
            [$d['nombre'], $d['descripcion']??'',
             $d['fecha_inicio']??null, $d['fecha_fin']??null,
             $d['lugar']??'', $d['horas']??0,
             $d['plantilla_id']??null, $d['firmante_id']??null, $uid]);
        return DB::lastId();
    }

    public static function update($id, $d) {
        DB::run("UPDATE eventos SET nombre=?,descripcion=?,fecha_inicio=?,fecha_fin=?,lugar=?,horas=?,plantilla_id=?,firmante_id=? WHERE id=?",
            [$d['nombre'], $d['descripcion']??'',
             $d['fecha_inicio']??null, $d['fecha_fin']??null,
             $d['lugar']??'', $d['horas']??0,
             $d['plantilla_id']??null, $d['firmante_id']??null, $id]);
    }

    public static function stats($id) {
        return DB::one("SELECT
            COUNT(*) AS total,
            SUM(estado='pendiente') AS pendientes,
            SUM(estado='generado')  AS generados,
            SUM(estado='enviado')   AS enviados
            FROM participantes WHERE evento_id=?", [$id]);
    }
}

<?php
// ── Modelo Plantilla ──────────────────────────────────────────
class Plantilla {
    public static function all()     { return DB::all("SELECT * FROM plantillas ORDER BY nombre"); }
    public static function find($id) { return DB::one("SELECT * FROM plantillas WHERE id=?",[$id]); }

    public static function save($d, $fondo=null) {
        if ($fondo) {
            DB::run("INSERT INTO plantillas(nombre,descripcion,fondo_path)VALUES(?,?,?)",
                [$d['nombre'],$d['descripcion']??'',$fondo]);
        } else {
            DB::run("INSERT INTO plantillas(nombre,descripcion)VALUES(?,?)",
                [$d['nombre'],$d['descripcion']??'']);
        }
        return DB::lastId();
    }

    public static function update($id, $d, $fondo=null) {
        if ($fondo) {
            DB::run("UPDATE plantillas SET nombre=?,descripcion=?,fondo_path=? WHERE id=?",
                [$d['nombre'],$d['descripcion']??'',$fondo,$id]);
        } else {
            DB::run("UPDATE plantillas SET nombre=?,descripcion=? WHERE id=?",
                [$d['nombre'],$d['descripcion']??'',$id]);
        }
    }

    public static function delete($id) {
        $p = self::find($id);
        if ($p && $p['fondo_path'] && file_exists(FONDO_PATH.$p['fondo_path']))
            @unlink(FONDO_PATH.$p['fondo_path']);
        DB::run("DELETE FROM plantillas WHERE id=?",[$id]);
    }
}

<?php
class Firmante {
    public static function all()     { return DB::all("SELECT * FROM firmantes ORDER BY activo DESC,nombre"); }
    public static function activos() { return DB::all("SELECT * FROM firmantes WHERE activo=1 ORDER BY nombre"); }
    public static function find($id) { return DB::one("SELECT * FROM firmantes WHERE id=?",[$id]); }

    public static function save($d, $firma=null) {
        DB::run("INSERT INTO firmantes(nombre,cargo,institucion,firma_path,activo)VALUES(?,?,?,?,1)",
            [$d['nombre'],$d['cargo'],$d['institucion']??'',$firma]);
        return DB::lastId();
    }

    public static function update($id, $d, $firma=null) {
        if ($firma) {
            // borrar firma anterior
            $old = self::find($id);
            if ($old && $old['firma_path'] && file_exists(FIRMA_PATH.$old['firma_path']))
                @unlink(FIRMA_PATH.$old['firma_path']);
            DB::run("UPDATE firmantes SET nombre=?,cargo=?,institucion=?,firma_path=?,activo=? WHERE id=?",
                [$d['nombre'],$d['cargo'],$d['institucion']??'',$firma,(int)($d['activo']??1),$id]);
        } else {
            DB::run("UPDATE firmantes SET nombre=?,cargo=?,institucion=?,activo=? WHERE id=?",
                [$d['nombre'],$d['cargo'],$d['institucion']??'',(int)($d['activo']??1),$id]);
        }
    }

    public static function delete($id) {
        $f = self::find($id);
        if ($f && $f['firma_path'] && file_exists(FIRMA_PATH.$f['firma_path']))
            @unlink(FIRMA_PATH.$f['firma_path']);
        DB::run("DELETE FROM firmantes WHERE id=?",[$id]);
    }
}

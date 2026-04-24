<?php
class Certificado {
    public static function find($pid) {
        return DB::one("SELECT * FROM certificados WHERE participante_id=?", [$pid]);
    }

    public static function guardar($pid, $path) {
        $ex = self::find($pid);
        if ($ex) {
            DB::run("UPDATE certificados SET archivo_path=?,generado_en=NOW() WHERE participante_id=?", [$path,$pid]);
        } else {
            DB::run("INSERT INTO certificados(participante_id,archivo_path) VALUES(?,?)", [$pid,$path]);
        }
        Participante::setEstado($pid, 'generado');
    }

    public static function marcarEnviado($pid) {
        DB::run("UPDATE certificados SET enviado_en=NOW() WHERE participante_id=?", [$pid]);
        Participante::setEstado($pid, 'enviado');
    }

    public static function logValidacion($pid, $codigo, $ip) {
        DB::run("INSERT INTO log_validaciones(participante_id,codigo,ip) VALUES(?,?,?)", [$pid,$codigo,$ip]);
    }
}

<?php
class Participante {
    public static function porEvento($eid, $q='') {
        $sql = "SELECT p.*, c.archivo_path AS cert_path, c.generado_en, c.enviado_en
                FROM participantes p
                LEFT JOIN certificados c ON c.participante_id=p.id
                WHERE p.evento_id=?";
        $params = [$eid];
        if ($q) {
            $sql .= " AND (p.nombres LIKE ? OR p.apellidos LIKE ? OR p.dni LIKE ? OR p.email LIKE ?)";
            $params = array_merge($params, ["%$q%","%$q%","%$q%","%$q%"]);
        }
        $sql .= " ORDER BY p.apellidos, p.nombres";
        return DB::all($sql, $params);
    }

    public static function find($id) {
        return DB::one("SELECT * FROM participantes WHERE id=?", [$id]);
    }

    public static function porCodigo($codigo) {
        return DB::one("SELECT p.*, e.nombre AS evento_nombre, e.fecha_inicio, e.fecha_fin,
            e.lugar, e.horas, f.nombre AS firmante_nombre, f.cargo AS firmante_cargo,
            f.institucion AS firmante_institucion, f.firma_path,
            c.archivo_path AS cert_path, c.generado_en
            FROM participantes p
            JOIN eventos e ON e.id=p.evento_id
            LEFT JOIN firmantes f ON f.id=e.firmante_id
            LEFT JOIN certificados c ON c.participante_id=p.id
            WHERE p.codigo_unico=?", [$codigo]);
    }

    public static function save($d) {
        $codigo = self::generarCodigo();
        DB::run("INSERT INTO participantes(evento_id,nombres,apellidos,dni,email,cargo,institucion,codigo_unico)
                 VALUES(?,?,?,?,?,?,?,?)",
            [$d['evento_id'], trim($d['nombres']), trim($d['apellidos']),
             trim($d['dni']??''), trim($d['email']??''),
             trim($d['cargo']??''), trim($d['institucion']??''), $codigo]);
        return DB::lastId();
    }

    public static function update($id, $d) {
        DB::run("UPDATE participantes SET nombres=?,apellidos=?,dni=?,email=?,cargo=?,institucion=? WHERE id=?",
            [trim($d['nombres']), trim($d['apellidos']),
             trim($d['dni']??''), trim($d['email']??''),
             trim($d['cargo']??''), trim($d['institucion']??''), $id]);
    }

    public static function delete($id) {
        DB::run("DELETE FROM participantes WHERE id=?", [$id]);
    }

    public static function setEstado($id, $estado) {
        DB::run("UPDATE participantes SET estado=? WHERE id=?", [$estado, $id]);
    }

    private static function generarCodigo() {
        do {
            $c = strtoupper(substr(bin2hex(random_bytes(8)), 0, 10));
            $ex = DB::one("SELECT id FROM participantes WHERE codigo_unico=?", [$c]);
        } while ($ex);
        return $c;
    }
}

<?php
class DB {
    private static $pdo = null;

    public static function connect() {
        if (!self::$pdo) {
            $dsn = "mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=".DB_CHARSET;
            try {
                self::$pdo = new PDO($dsn, DB_USER, DB_PASS, [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]);
            } catch (PDOException $e) {
                die('<div style="font-family:sans-serif;padding:30px;background:#fff3f3;border:2px solid #e00;border-radius:8px;max-width:600px;margin:40px auto">
                    <h2 style="color:#c00">&#9888; Error de conexión</h2>
                    <p><b>Mensaje:</b> '.htmlspecialchars($e->getMessage()).'</p>
                    <hr style="margin:16px 0">
                    <p>Verifica en <code>config/database.php</code>:</p>
                    <ul style="margin-top:8px;line-height:2">
                      <li>MySQL está activo en WAMP/XAMPP</li>
                      <li>La base de datos <b>certificados_db</b> existe (importa el SQL)</li>
                      <li>Usuario: <b>root</b> / Contraseña: <b>vacía</b></li>
                    </ul></div>');
            }
        }
        return self::$pdo;
    }

    public static function run($sql, $p = []) {
        $st = self::connect()->prepare($sql);
        $st->execute($p);
        return $st;
    }

    public static function all($sql, $p = [])  { return self::run($sql,$p)->fetchAll(); }
    public static function one($sql, $p = [])  { return self::run($sql,$p)->fetch(); }
    public static function lastId()            { return self::connect()->lastInsertId(); }
}

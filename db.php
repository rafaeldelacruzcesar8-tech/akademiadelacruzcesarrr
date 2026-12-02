<?php
// Conexion a MySQL: usa las variables de Railway; si no existen, usa XAMPP local.
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

function conectar() {
    $host = getenv('MYSQLHOST')     ?: 'localhost';
    $user = getenv('MYSQLUSER')     ?: 'root';
    $pass = getenv('MYSQLPASSWORD') ?: '';
    $db   = getenv('MYSQLDATABASE') ?: 'academia';
    $port = (int)(getenv('MYSQLPORT') ?: 3306);
    $con = new mysqli($host, $user, $pass, $db, $port);
    $con->set_charset('utf8mb4');
    return $con;
}

function preparar_tablas($con) {
    $con->query("CREATE TABLE IF NOT EXISTS Daos (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nombres VARCHAR(150) NOT NULL,
        direction VARCHAR(200),
        correo VARCHAR(150),
        comentarios TEXT,
        fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    $con->query("CREATE TABLE IF NOT EXISTS usuarios (
        id INT AUTO_INCREMENT PRIMARY KEY,
        usuario VARCHAR(60) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL
    )");
    // Usuario inicial (cambialo con las variables ADMIN_USER y ADMIN_PASS en Railway)
    $u = getenv('ADMIN_USER') ?: 'admin';
    $p = getenv('ADMIN_PASS') ?: 'admin123';
    $st = $con->prepare("SELECT id FROM usuarios WHERE usuario=?");
    $st->bind_param('s', $u); $st->execute();
    if (!$st->get_result()->fetch_assoc()) {
        $h = password_hash($p, PASSWORD_DEFAULT);
        $in = $con->prepare("INSERT INTO usuarios (usuario, password) VALUES (?,?)");
        $in->bind_param('ss', $u, $h); $in->execute();
    }
}

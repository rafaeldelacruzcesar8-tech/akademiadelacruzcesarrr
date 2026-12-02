<?php
require 'db.php';
header('Content-Type: text/html; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.html'); exit; }

try {
    $con = conectar();
    preparar_tablas($con);
    $st = $con->prepare("INSERT INTO Daos (nombres, direction, correo, comentarios) VALUES (?,?,?,?)");
    $st->bind_param('ssss',
        $_POST['nombres'], $_POST['direction'], $_POST['correo'], $_POST['comentarios']);
    $st->execute();
    $msg = 'Datos enviados correctamente';
} catch (Throwable $e) {
    error_log($e->getMessage());
    $msg = 'Problemas al Enviar';
}
echo "<script>alert(" . json_encode($msg) . ");window.location.href='index.html';</script>";

<?php
session_start();
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: login.html'); exit; }

try {
    $con = conectar();
    preparar_tablas($con);
    $st = $con->prepare("SELECT password FROM usuarios WHERE usuario=?");
    $st->bind_param('s', $_POST['usuario']);
    $st->execute();
    $fila = $st->get_result()->fetch_assoc();
    if ($fila && password_verify($_POST['password'], $fila['password'])) {
        $_SESSION['usuario'] = $_POST['usuario'];
        header('Location: pagina.php'); exit;
    }
    $msg = 'Usuario o contraseña incorrectos';
} catch (Throwable $e) {
    error_log($e->getMessage());
    $msg = 'Problemas al conectar';
}
echo "<script>alert(" . json_encode($msg) . ");window.location.href='login.html';</script>";

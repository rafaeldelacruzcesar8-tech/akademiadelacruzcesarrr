<?php
session_start();
if (empty($_SESSION['usuario'])) { header('Location: login.html'); exit; }
require 'db.php';
$con = conectar(); preparar_tablas($con);
$r = $con->query("SELECT * FROM Daos ORDER BY id DESC");
?><!doctype html>
<html lang="es"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Panel</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="container my-4">
<h2>Bienvenido, <?= htmlspecialchars($_SESSION['usuario']) ?></h2>
<p><a href="index.html">Inicio</a> | <a href="logout.php">Cerrar sesión</a></p>
<h4>Mensajes recibidos</h4>
<table class="table table-striped"><tr><th>ID</th><th>Nombres</th><th>Dirección</th><th>Correo</th><th>Comentarios</th><th>Fecha</th></tr>
<?php while ($f = $r->fetch_assoc()): ?>
<tr><?php foreach ($f as $v) echo '<td>'.htmlspecialchars((string)$v).'</td>'; ?></tr>
<?php endwhile; ?></table></body></html>

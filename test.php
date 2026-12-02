<?php
mysqli_report(MYSQLI_REPORT_OFF);
echo '<h3>Variables que empiezan con MYSQL</h3>';
foreach ($_SERVER + getenv() as $k => $v) {
    if (stripos($k, 'MYSQL') !== false) {
        echo htmlspecialchars($k) . ' = ' . ($k === 'MYSQLPASSWORD' ? '(definida)' : htmlspecialchars((string)$v)) . '<br>';
    }
}
echo '<h3>Valores que usa el codigo</h3>';
foreach (['MYSQLHOST','MYSQLPORT','MYSQLUSER','MYSQLDATABASE'] as $k) {
    echo $k . ' = ' . (getenv($k) ?: '(VACIA)') . '<br>';
}
echo 'MYSQLPASSWORD = ' . (getenv('MYSQLPASSWORD') ? '(definida)' : '(VACIA)') . '<br><br>';
$c = @new mysqli(getenv('MYSQLHOST'), getenv('MYSQLUSER'), getenv('MYSQLPASSWORD'), getenv('MYSQLDATABASE'), (int)getenv('MYSQLPORT'));
echo $c->connect_error ? 'ERROR: ' . $c->connect_error : 'CONEXION OK';

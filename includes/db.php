<?php
function getDbConnection(): mysqli
{
    $host = getenv('DB_HOST') ?: '127.0.0.1';
    $port = (int) (getenv('DB_PORT') ?: 3306);
    $db   = getenv('DB_NAME') ?: 'coastal_conservation';
    $user = getenv('DB_USER') ?: 'root';
    $pass = getenv('DB_PASS') ?: '';
    $sslCa = getenv('DB_SSL_CA') ?: '';

    $mysqli = mysqli_init();
    if (!$mysqli) {
        die('Database initialization failed.');
    }

    if ($sslCa !== '') {
        $caPath = sys_get_temp_dir() . '/aiven-ca.pem';
        if (str_contains($sslCa, 'BEGIN CERTIFICATE')) {
            file_put_contents($caPath, $sslCa);
        } else {
            $caPath = $sslCa;
        }
        $mysqli->ssl_set(null, null, $caPath, null, null);
    }

    $connected = @$mysqli->real_connect($host, $user, $pass, $db, $port, null, $sslCa !== '' ? MYSQLI_CLIENT_SSL : 0);
    if (!$connected) {
        error_log('MySQL connection error: ' . $mysqli->connect_error);
        die('Unable to connect to the database right now.');
    }

    $mysqli->set_charset('utf8mb4');
    return $mysqli;
}
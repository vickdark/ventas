<?php
require_once __DIR__ . '/../vendor/autoload.php';

use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->load();

define('SERVIDOR', $_ENV['DB_HOST']);
define('USUARIO', $_ENV['DB_USER']);
define('PASSWORD', $_ENV['DB_PASSWORD']);
define('BD', $_ENV['DB_NAME']);

$servidor = "mysql:dbname=" . BD . ";host=" . SERVIDOR;

try {
    $pdo = new PDO($servidor, USUARIO, PASSWORD, array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
    //echo "La conexión a la base de datos fue con exito";
} catch (PDOException $e) {
    //print_r($e);
    echo "Error al conectar a la base de datos";
}

$URL = $_ENV['APP_URL'];

date_default_timezone_set($_ENV['APP_TIMEZONE']);
$fechaHora = date('Y-m-d H:i:s');

function formatearFecha($fecha) {
    if (!$fecha || $fecha == '0000-00-00 00:00:00' || $fecha == '0000-00-00') return "N/A";
    return date('d/m/Y h:i A', strtotime($fecha));
}

function moneda($valor) {
    return number_format((float)$valor, 0, ',', '.');
}

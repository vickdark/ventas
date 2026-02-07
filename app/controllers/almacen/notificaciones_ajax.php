<?php
include('../../config.php');

$sql_stock_bajo = "SELECT * FROM tb_almacen WHERE stock <= stock_minimo ORDER BY stock ASC";
$query_stock_bajo = $pdo->prepare($sql_stock_bajo);
$query_stock_bajo->execute();
$notificaciones_stock = $query_stock_bajo->fetchAll(PDO::FETCH_ASSOC);

$contador_notificaciones = count($notificaciones_stock);

$response = [
    'contador' => $contador_notificaciones,
    'notificaciones' => $notificaciones_stock,
    'url_base' => $URL
];

header('Content-Type: application/json');
echo json_encode($response);

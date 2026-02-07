<?php
include('../../config.php');

$term = $_GET['term'];

$sql = "SELECT id_cliente, nombre_cliente, nit_ci_cliente FROM tb_clientes WHERE nombre_cliente LIKE :term OR nit_ci_cliente LIKE :term LIMIT 10";
$query = $pdo->prepare($sql);
$searchTerm = "%".$term."%";
$query->bindParam(':term', $searchTerm);
$query->execute();
$clientes = $query->fetchAll(PDO::FETCH_ASSOC);

$resultado = [];
foreach($clientes as $cliente){
    $resultado[] = [
        'id' => $cliente['id_cliente'],
        'label' => $cliente['nombre_cliente'] . " (" . $cliente['nit_ci_cliente'] . ")",
        'value' => $cliente['nombre_cliente']
    ];
}

echo json_encode($resultado);

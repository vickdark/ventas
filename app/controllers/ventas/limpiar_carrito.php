<?php

include('../../config.php');

$nro_venta = $_POST['nro_venta'];

$sentencia = $pdo->prepare("DELETE FROM tb_carrito WHERE nro_venta = :nro_venta");
$sentencia->bindParam('nro_venta', $nro_venta);

if($sentencia->execute()){
    echo "success";
}else{
    echo "error";
}

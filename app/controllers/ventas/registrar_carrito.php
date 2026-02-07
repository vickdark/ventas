<?php

include('../../config.php');

$nro_venta = $_POST['nro_venta'];
$id_producto = $_POST['id_producto'];
$cantidad = $_POST['cantidad'];

// Revisar si el producto ya existe en el carrito para esta venta
$sql_check = "SELECT id_carrito, cantidad FROM tb_carrito WHERE nro_venta = :nro_venta AND id_producto = :id_producto";
$query_check = $pdo->prepare($sql_check);
$query_check->bindParam('nro_venta', $nro_venta);
$query_check->bindParam('id_producto', $id_producto);
$query_check->execute();
$resultado = $query_check->fetch(PDO::FETCH_ASSOC);

if($resultado){
    // Si ya existe, actualizar cantidad
    $id_carrito = $resultado['id_carrito'];
    $nueva_cantidad = $resultado['cantidad'] + $cantidad;
    
    $sentencia = $pdo->prepare("UPDATE tb_carrito SET cantidad = :cantidad, fyh_actualizacion = :fyh_actualizacion WHERE id_carrito = :id_carrito");
    $sentencia->bindParam('cantidad', $nueva_cantidad);
    $sentencia->bindParam('fyh_actualizacion', $fechaHora);
    $sentencia->bindParam('id_carrito', $id_carrito);
} else {
    // Si no existe, insertar nuevo
    $sentencia = $pdo->prepare("INSERT INTO tb_carrito 
           (nro_venta, id_producto, cantidad, fyh_creacion, fyh_actualizacion) 
    VALUES (:nro_venta, :id_producto, :cantidad, :fyh_creacion, :fyh_actualizacion)");
    $sentencia->bindParam('nro_venta', $nro_venta);
    $sentencia->bindParam('id_producto', $id_producto);
    $sentencia->bindParam('cantidad', $cantidad);
    $sentencia->bindParam('fyh_creacion', $fechaHora);
    $sentencia->bindParam('fyh_actualizacion', $fechaHora);
}

if($sentencia->execute()){
    echo "success";
}else{
    echo "error";
}

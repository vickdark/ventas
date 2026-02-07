<?php

include('../../config.php');

$nro_venta = $_POST['nro_venta'];
$id_cliente = $_POST['id_cliente'];
$total_pagado = $_POST['total_pagado'];

$tipo_pago = $_POST['tipo_pago'];

$estado_pago = ($tipo_pago == "CONTADO" || $tipo_pago == "TRANSFERENCIA") ? "PAGADO" : "PENDIENTE";
$fecha_pago_credito = ($tipo_pago == "CONTADO" || $tipo_pago == "TRANSFERENCIA") ? $fechaHora : null;

$pdo->beginTransaction();

try {
    // 1. Registrar la venta
    $sentencia = $pdo->prepare("INSERT INTO tb_ventas 
           (nro_venta, id_cliente, total_pagado, tipo_pago, estado_pago, fecha_pago_credito, fyh_creacion, fyh_actualizacion) 
    VALUES (:nro_venta, :id_cliente, :total_pagado, :tipo_pago, :estado_pago, :fecha_pago_credito, :fyh_creacion, :fyh_actualizacion)");

    $sentencia->bindParam('nro_venta', $nro_venta);
    $sentencia->bindParam('id_cliente', $id_cliente);
    $sentencia->bindParam('total_pagado', $total_pagado);
    $sentencia->bindParam('tipo_pago', $tipo_pago);
    $sentencia->bindParam('estado_pago', $estado_pago);
    $sentencia->bindParam('fecha_pago_credito', $fecha_pago_credito);
    $sentencia->bindParam('fyh_creacion', $fechaHora);
    $sentencia->bindParam('fyh_actualizacion', $fechaHora);
    $sentencia->execute();

    // 2. Actualizar stock de productos en el carrito
    $sql_carrito = "SELECT * FROM tb_carrito WHERE nro_venta = '$nro_venta'";
    $query_carrito = $pdo->prepare($sql_carrito);
    $query_carrito->execute();
    $carrito_datos = $query_carrito->fetchAll(PDO::FETCH_ASSOC);

    foreach ($carrito_datos as $carrito_dato) {
        $id_producto = $carrito_dato['id_producto'];
        $cantidad_vendida = $carrito_dato['cantidad'];

        // Obtener stock actual
        $sql_stock = "SELECT stock FROM tb_almacen WHERE id_producto = '$id_producto'";
        $query_stock = $pdo->prepare($sql_stock);
        $query_stock->execute();
        $producto = $query_stock->fetch(PDO::FETCH_ASSOC);
        $stock_actual = $producto['stock'];

        $nuevo_stock = $stock_actual - $cantidad_vendida;

        // Actualizar stock
        $sentencia_stock = $pdo->prepare("UPDATE tb_almacen SET stock = :stock WHERE id_producto = :id_producto");
        $sentencia_stock->bindParam('stock', $nuevo_stock);
        $sentencia_stock->bindParam('id_producto', $id_producto);
        $sentencia_stock->execute();
    }

    $pdo->commit();
    echo "success";

} catch (Exception $e) {
    $pdo->rollBack();
    echo "error: " . $e->getMessage();
}

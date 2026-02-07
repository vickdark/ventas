<?php
include('../../config.php');
include('../../../layout/sesion.php');

$id_cliente = $_POST['id_cliente'];
$monto = $_POST['monto'];

if (empty($monto) || $monto <= 0) {
    echo "error_monto";
    exit;
}

$pdo->beginTransaction();

try {
    // 1. Registrar el abono
    $sentencia = $pdo->prepare("INSERT INTO tb_abonos (id_cliente, monto, fyh_creacion, fyh_actualizacion) 
                                VALUES (:id_cliente, :monto, :fyh_creacion, :fyh_actualizacion)");
    $sentencia->bindParam(':id_cliente', $id_cliente);
    $sentencia->bindParam(':monto', $monto);
    $sentencia->bindParam(':fyh_creacion', $fechaHora);
    $sentencia->bindParam(':fyh_actualizacion', $fechaHora);
    $sentencia->execute();

    // 2. Obtener el total acumulado de abonos del cliente
    $sql_total_abonos = "SELECT SUM(CAST(monto AS DECIMAL(10,2))) as total FROM tb_abonos WHERE id_cliente = '$id_cliente'";
    $query_total_abonos = $pdo->prepare($sql_total_abonos);
    $query_total_abonos->execute();
    $dato_abonos = $query_total_abonos->fetch(PDO::FETCH_ASSOC);
    $S_a = round(floatval($dato_abonos['total'] ?? 0), 2);

    // 3. Obtener todas las ventas a CREDITO del cliente (ordenadas por fecha)
    $sql_ventas = "SELECT id_venta, total_pagado, estado_pago FROM tb_ventas 
                   WHERE id_cliente = '$id_cliente' AND tipo_pago = 'CREDITO' 
                   ORDER BY fyh_creacion ASC";
    $query_ventas = $pdo->prepare($sql_ventas);
    $query_ventas->execute();
    $ventas = $query_ventas->fetchAll(PDO::FETCH_ASSOC);

    $running_sum = 0;
    foreach ($ventas as $venta) {
        $v_total = round(floatval($venta['total_pagado']), 2);
        $running_sum = round($running_sum + $v_total, 2);

        if ($S_a >= $running_sum) {
            // Si el total abonado cubre esta venta, marcarla como PAGADA
            if ($venta['estado_pago'] == 'PENDIENTE') {
                $sentencia_pago = $pdo->prepare("UPDATE tb_ventas SET 
                    estado_pago = 'PAGADO', 
                    fecha_pago_credito = :fecha_pago,
                    fyh_actualizacion = :fyh_actualizacion 
                    WHERE id_venta = :id_venta");
                $sentencia_pago->bindParam(':fecha_pago', $fechaHora);
                $sentencia_pago->bindParam(':fyh_actualizacion', $fechaHora);
                $sentencia_pago->bindParam(':id_venta', $venta['id_venta']);
                $sentencia_pago->execute();
            }
        } else {
            // Si ya no cubre más ventas, salir del bucle
            // Opcional: Podríamos marcarla como PENDIENTE si ya estaba pagada? 
            // No, porque manual payments also count.
            // But wait, if S_a < running_sum, it means THIS sale is not fully covered by ABONOS.
            // If it was manual payment, it's fine. 
            // But let's stick to the user's logic: once abonos cover the total, update.
        }
    }

    $pdo->commit();
    echo "success";

} catch (Exception $e) {
    $pdo->rollBack();
    echo "error: " . $e->getMessage();
}

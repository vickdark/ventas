<?php
include('../../config.php');
include('../../../layout/sesion.php');

$id_cliente = $_POST['id_cliente'];
$estado_pago = "PAGADO";
$fecha_pago_credito = $fechaHora;

$pdo->beginTransaction();

try {
    // 1. Obtener todas las ventas pendientes de crédito
    $sql_pendientes = "SELECT id_venta, total_pagado FROM tb_ventas 
                       WHERE id_cliente = '$id_cliente' AND tipo_pago = 'CREDITO' AND estado_pago = 'PENDIENTE'
                       ORDER BY fyh_creacion ASC";
    $query_p = $pdo->prepare($sql_pendientes);
    $query_p->execute();
    $lista_pendientes = $query_p->fetchAll(PDO::FETCH_ASSOC);

    // 2. Obtener el pote general de abonos (id_venta is NULL)
    $sql_pot = "SELECT SUM(monto) as total FROM tb_abonos WHERE id_cliente = '$id_cliente' AND id_venta IS NULL";
    $query_pot = $pdo->prepare($sql_pot);
    $query_pot->execute();
    $res_pot = $query_pot->fetch(PDO::FETCH_ASSOC);
    $pot_general = floatval($res_pot['total'] ?? 0);

    // 3. Obtener lo ya abonado a estas ventas específicas (por si hubo abonos parciales antes - aunque ahora no hay parciales directos, mantenemos limpieza)
    // Actually, in the current system, every abono is either General or full Ticket.
    
    foreach($lista_pendientes as $vp) {
        $id_v = $vp['id_venta'];
        $monto_v = floatval($vp['total_pagado']);

        // Calcular cuánto le falta a esta venta considerando el pote general
        $abono_aplicable_del_pote = 0;
        if($pot_general > 0) {
            if($pot_general >= $monto_v) {
                $abono_aplicable_del_pote = $monto_v;
                $pot_general -= $monto_v;
            } else {
                $abono_aplicable_del_pote = $pot_general;
                $pot_general = 0;
            }
        }

        $monto_faltante = $monto_v - $abono_aplicable_del_pote;

        // Si falta dinero, creamos un abono específico para cerrar la venta
        if($monto_faltante > 0) {
            $sentencia_abono = $pdo->prepare("INSERT INTO tb_abonos (id_cliente, id_venta, monto, fyh_creacion, fyh_actualizacion) 
                                              VALUES (:id_cliente, :id_venta, :monto, :fyh, :fyh)");
            $sentencia_abono->bindParam(':id_cliente', $id_cliente);
            $sentencia_abono->bindParam(':id_venta', $id_v);
            $sentencia_abono->bindParam(':monto', $monto_faltante);
            $sentencia_abono->bindParam(':fyh', $fechaHora);
            $sentencia_abono->execute();
        }

        // Marcar venta como PAGADA
        $sentencia_upd = $pdo->prepare("UPDATE tb_ventas SET 
            estado_pago = 'PAGADO',
            fecha_pago_credito = :fecha_pago,
            fyh_actualizacion = :fyh_upd
            WHERE id_venta = :id_venta");
        $sentencia_upd->bindParam(':fecha_pago', $fechaHora);
        $sentencia_upd->bindParam(':fyh_upd', $fechaHora);
        $sentencia_upd->bindParam(':id_venta', $id_v);
        $sentencia_upd->execute();
    }


    $pdo->commit();
    echo "success";

} catch (Exception $e) {
    $pdo->rollBack();
    echo "error";
}

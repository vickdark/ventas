<?php
include('../../config.php');
include('../../../layout/sesion.php');

$id_venta = $_POST['id_venta'];
$monto_abono_manual = $_POST['monto_abono'];

$estado_pago = "PAGADO";
$fecha_pago_credito = $fechaHora;

$pdo->beginTransaction();

try {
    // 1. Obtener datos de la venta
    $sql_v = "SELECT id_cliente FROM tb_ventas WHERE id_venta = '$id_venta'";
    $query_v = $pdo->prepare($sql_v);
    $query_v->execute();
    $venta = $query_v->fetch(PDO::FETCH_ASSOC);
    $id_cliente = $venta['id_cliente'];

    // 2. Registrar el abono SOLO por el monto que faltaba cobrar de esa venta
    if($monto_abono_manual > 0) {
        $sentencia_abono = $pdo->prepare("INSERT INTO tb_abonos (id_cliente, id_venta, monto, fyh_creacion, fyh_actualizacion) 
                                          VALUES (:id_cliente, :id_venta, :monto, :fyh, :fyh)");
        $sentencia_abono->bindParam(':id_cliente', $id_cliente);
        $sentencia_abono->bindParam(':id_venta', $id_venta);
        $sentencia_abono->bindParam(':monto', $monto_abono_manual);
        $sentencia_abono->bindParam(':fyh', $fechaHora);
        $sentencia_abono->execute();
    }

    // 3. Marcar la venta como pagada
    $sentencia = $pdo->prepare("UPDATE tb_ventas SET 
        estado_pago = :estado_pago,
        fecha_pago_credito = :fecha_pago_credito,
        fyh_actualizacion = :fyh_actualizacion
        WHERE id_venta = :id_venta");

    $sentencia->bindParam(':estado_pago', $estado_pago);
    $sentencia->bindParam(':fecha_pago_credito', $fecha_pago_credito);
    $sentencia->bindParam(':fyh_actualizacion', $fechaHora);
    $sentencia->bindParam(':id_venta', $id_venta);
    $sentencia->execute();

    $pdo->commit();
    echo "success";

} catch (Exception $e) {
    $pdo->rollBack();
    echo "error";
}

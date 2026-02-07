<?php
include('../../config.php');
include('../../../layout/sesion.php');

$id_arqueo = $_POST['id_arqueo'];
$fecha_cierre = $_POST['fecha_cierre'];
$monto_final = $_POST['monto_final'];
$cant_ventas = $_POST['cant_ventas'];
$total_ventas = $_POST['total_ventas'];
$observaciones = $_POST['observaciones'];
$estatus = "CERRADO";

$sentencia = $pdo->prepare("UPDATE tb_arqueo_caja SET 
    fecha_cierre = :fecha_cierre,
    monto_final = :monto_final,
    cant_ventas = :cant_ventas,
    total_ventas = :total_ventas,
    observaciones = :observaciones,
    estatus = :estatus,
    fyh_actualizacion = :fyh_actualizacion
    WHERE id_arqueo = :id_arqueo");

$sentencia->bindParam(':fecha_cierre', $fecha_cierre);
$sentencia->bindParam(':monto_final', $monto_final);
$sentencia->bindParam(':cant_ventas', $cant_ventas);
$sentencia->bindParam(':total_ventas', $total_ventas);
$sentencia->bindParam(':observaciones', $observaciones);
$sentencia->bindParam(':estatus', $estatus);
$sentencia->bindParam(':fyh_actualizacion', $fechaHora);
$sentencia->bindParam(':id_arqueo', $id_arqueo);

if($sentencia->execute()){
    $_SESSION['mensaje'] = "Se cerró la caja correctamente";
    $_SESSION['icono'] = "success";
    header('Location: '.$URL.'/caja/index.php');
}else{
    $_SESSION['mensaje'] = "Error al cerrar la caja";
    $_SESSION['icono'] = "error";
    header('Location: '.$URL.'/caja/index.php');
}

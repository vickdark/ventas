<?php
include('../../config.php');

$fecha_apertura = $_POST['fecha_apertura']; // Usually date('Y-m-d H:i:s') from the form or server side
$monto_inicial = $_POST['monto_inicial'];
$observaciones = $_POST['observaciones'];

// Get configured closing time
$sql_config = "SELECT hora_cierre_caja FROM tb_configuraciones WHERE id_configuracion = 1";
$query_config = $pdo->prepare($sql_config);
$query_config->execute();
$config = $query_config->fetch(PDO::FETCH_ASSOC);

$hora_cierre_programado = $config['hora_cierre_caja'] ?: null;

include('../../../layout/sesion.php');
$id_usuario = $id_usuario_sesion;
$estatus = "ABIERTO";

// Check if there is already an open session for this user? Or globally?
// Usually one cash register implies one session open at a time, but multiple users?
// Let's assume one session open per user or generally just one if it's a small system.
// For now, I'll just insert. The view should handle the check or we can check here.
// But let's check here to be safe.

// 1. Verificar si hay caja ABIERTA (ya existente)
$sentencia_verif = $pdo->prepare("SELECT * FROM tb_arqueo_caja WHERE estatus = 'ABIERTO'");
$sentencia_verif->execute();
if($sentencia_verif->rowCount() > 0){
    $_SESSION['mensaje'] = "Ya existe una caja abierta";
    $_SESSION['icono'] = "error";
    header('Location: '.$URL.'/caja/index.php');
    exit;
}

// 2. Verificar que no se haya abierto caja HOY (aunque esté cerrada ya)
// Se permite una sola apertura al día.
$fecha_hoy = date('Y-m-d');
$sentencia_dia = $pdo->prepare("SELECT * FROM tb_arqueo_caja WHERE DATE(fecha_apertura) = :fecha_hoy");
$sentencia_dia->bindParam(':fecha_hoy', $fecha_hoy);
$sentencia_dia->execute();
if($sentencia_dia->rowCount() > 0){
    $_SESSION['mensaje'] = "Ya se ha realizado una apertura de caja el día de hoy. Solo se permite una por día.";
    $_SESSION['icono'] = "error";
    header('Location: '.$URL.'/caja/index.php');
    exit;
}

$sentencia = $pdo->prepare("INSERT INTO tb_arqueo_caja 
       (fecha_apertura, monto_inicial, hora_cierre_programado, observaciones, id_usuario, estatus, fyh_creacion, fyh_actualizacion) 
VALUES (:fecha_apertura, :monto_inicial, :hora_cierre_programado, :observaciones, :id_usuario, :estatus, :fyh_creacion, :fyh_actualizacion)");

$sentencia->bindParam(':fecha_apertura', $fecha_apertura);
$sentencia->bindParam(':monto_inicial', $monto_inicial);
$sentencia->bindParam(':hora_cierre_programado', $hora_cierre_programado);
$sentencia->bindParam(':observaciones', $observaciones);
$sentencia->bindParam(':id_usuario', $id_usuario);
$sentencia->bindParam(':estatus', $estatus);
$sentencia->bindParam(':fyh_creacion', $fechaHora);
$sentencia->bindParam(':fyh_actualizacion', $fechaHora);

if($sentencia->execute()){
    $_SESSION['mensaje'] = "Se aperturó la caja correctamente";
    $_SESSION['icono'] = "success";
    header('Location: '.$URL.'/caja/index.php');
}else{
    $_SESSION['mensaje'] = "Error al aperturar la caja";
    $_SESSION['icono'] = "error";
    header('Location: '.$URL.'/caja/create.php');
}

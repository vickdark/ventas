<?php
include('../../config.php');
include('../../../layout/sesion.php');

$hora_cierre_caja = $_POST['hora_cierre_caja'];

$id_configuracion = 1;

$sentencia = $pdo->prepare("UPDATE tb_configuraciones SET 
    hora_cierre_caja = :hora_cierre_caja,
    fyh_actualizacion = :fyh_actualizacion
    WHERE id_configuracion = :id_configuracion");

$sentencia->bindParam(':hora_cierre_caja', $hora_cierre_caja);
$sentencia->bindParam(':fyh_actualizacion', $fechaHora);
$sentencia->bindParam(':id_configuracion', $id_configuracion);

if($sentencia->execute()){
    // Update any currently open session to reflect the new time
    $sentencia_update_abiertos = $pdo->prepare("UPDATE tb_arqueo_caja SET hora_cierre_programado = :hora_cierre_caja WHERE estatus = 'ABIERTO'");
    $sentencia_update_abiertos->bindParam(':hora_cierre_caja', $hora_cierre_caja);
    $sentencia_update_abiertos->execute();

    // Verify if it needs to be closed immediately based on new time
    // We include dynamic verification logic
    require('verificar_cierre_automatico.php');

    // Check if the session was closed by the script
    $sentencia_check_cierre = $pdo->prepare("SELECT * FROM tb_arqueo_caja WHERE estatus = 'ABIERTO'");
    $sentencia_check_cierre->execute();
    if($sentencia_check_cierre->rowCount() == 0){
        $_SESSION['mensaje'] = "Configuración guardada y Caja cerrada automáticamente (la hora ya había pasado).";
        $_SESSION['icono'] = "info";
    } else {
        $_SESSION['mensaje'] = "Hora de cierre guardada correctamente";
        $_SESSION['icono'] = "success";
    }
    header('Location: '.$URL.'/caja/index.php');
}else{
    $_SESSION['mensaje'] = "Error al actualizar la configuración";
    $_SESSION['icono'] = "error";
    header('Location: '.$URL.'/caja/index.php');
}

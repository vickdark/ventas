<?php
include('../../config.php');
include('../../../layout/sesion.php');

$id_arqueo = $_GET['id'];

$sentencia = $pdo->prepare("DELETE FROM tb_arqueo_caja WHERE id_arqueo=:id_arqueo");
$sentencia->bindParam(':id_arqueo', $id_arqueo);

if($sentencia->execute()){
    $_SESSION['mensaje'] = "Se eliminó el arqueo correctamente";
    $_SESSION['icono'] = "success";
    header('Location: '.$URL.'/caja/index.php');
}else{
    $_SESSION['mensaje'] = "Error al eliminar el arqueo";
    $_SESSION['icono'] = "error";
    header('Location: '.$URL.'/caja/index.php');
}

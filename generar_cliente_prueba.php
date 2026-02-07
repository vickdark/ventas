<?php

include('app/config.php');

$nombre_cliente = "Cliente General";
$nit_ci_cliente = "00000000";
$celular_cliente = "00000000";
$email_cliente = "cliente@correo.com";

$sentencia = $pdo->prepare("INSERT INTO tb_clientes 
       (nombre_cliente, nit_ci_cliente, celular_cliente, email_cliente, fyh_creacion) 
VALUES (:nombre_cliente, :nit_ci_cliente, :celular_cliente, :email_cliente, :fyh_creacion)");

$sentencia->bindParam('nombre_cliente', $nombre_cliente);
$sentencia->bindParam('nit_ci_cliente', $nit_ci_cliente);
$sentencia->bindParam('celular_cliente', $celular_cliente);
$sentencia->bindParam('email_cliente', $email_cliente);
$sentencia->bindParam('fyh_creacion', $fechaHora);

if($sentencia->execute()){
    echo "Cliente de prueba creado con éxito.";
}else{
    echo "Error al crear el cliente de prueba.";
}

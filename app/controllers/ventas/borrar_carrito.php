<?php

include('../../config.php');

$id_carrito = $_POST['id_carrito'];

$sentencia = $pdo->prepare("DELETE FROM tb_carrito WHERE id_carrito = :id_carrito");

$sentencia->bindParam('id_carrito', $id_carrito);

if($sentencia->execute()){
    echo "success";
}else{
    echo "error";
}

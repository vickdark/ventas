<?php

include('app/config.php');

$nombres = "Usuario Administrador";
$email = "admin@admin.com";
$password_user = "12345678";
$id_rol = 1; // 1 es el id para ADMINISTRADOR según el SQL

$password_encriptada = password_hash($password_user, PASSWORD_DEFAULT);

$sentencia = $pdo->prepare("INSERT INTO tb_usuarios 
       (nombres, email, password_user, token, id_rol, fyh_creacion) 
VALUES (:nombres, :email, :password_user, :token, :id_rol, :fyh_creacion)");

$sentencia->bindParam('nombres', $nombres);
$sentencia->bindParam('email', $email);
$sentencia->bindParam('password_user', $password_encriptada);
$sentencia->bindParam('token', $token);
$token = "";
$sentencia->bindParam('id_rol', $id_rol);
$sentencia->bindParam('fyh_creacion', $fechaHora);

if($sentencia->execute()){
    echo "Usuario administrador creado con éxito.<br>";
    echo "Email: " . $email . "<br>";
    echo "Password: " . $password_user . "<br>";
}else{
    echo "Error al crear el usuario administrador.";
}

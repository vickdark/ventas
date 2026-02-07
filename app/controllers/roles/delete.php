<?php
include('../../config.php');

$id_rol = $_GET['id'];

try {
    $pdo->beginTransaction();

    // 1. Verificar si hay usuarios asociados (en tb_usuarios)
    $sql_check = "SELECT COUNT(*) FROM tb_usuarios WHERE id_rol = :id_rol";
    $query_check = $pdo->prepare($sql_check);
    $query_check->bindParam('id_rol', $id_rol);
    $query_check->execute();
    $count = $query_check->fetchColumn();

    if ($count > 0) {
        throw new Exception("No se puede eliminar un rol que tiene $count usuarios asignados.");
    }

    // 2. Eliminar permisos asociados (en tb_rol_permisos)
    $sentencia_permisos = $pdo->prepare("DELETE FROM tb_rol_permisos WHERE rol_id = :id_rol");
    $sentencia_permisos->bindParam('id_rol', $id_rol);
    $sentencia_permisos->execute();

    // 3. Eliminar el rol (en tb_roles)
    $sentencia_rol = $pdo->prepare("DELETE FROM tb_roles WHERE id_rol = :id_rol");
    $sentencia_rol->bindParam('id_rol', $id_rol);
    $sentencia_rol->execute();

    $pdo->commit();

    session_start();
    $_SESSION['mensaje'] = "Se eliminó el rol correctamente";
    $_SESSION['icono'] = "success";
    header('Location: ' . $URL . '/roles/index.php');

} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    session_start();
    $_SESSION['mensaje'] = "Error: " . $e->getMessage();
    $_SESSION['icono'] = "error";
    header('Location: ' . $URL . '/roles/index.php');
}

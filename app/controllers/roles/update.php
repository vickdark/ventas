<?php
include('../../config.php');

$id_rol = $_POST['id_rol'];
$rol = $_POST['rol'];
$permisos = isset($_POST['permisos']) ? $_POST['permisos'] : []; // Array de IDs de permisos

try {
    $pdo->beginTransaction();

    // 1. Actualizar datos del rol
    $sentencia = $pdo->prepare("UPDATE tb_roles SET rol=:rol, fyh_actualizacion=:fyh_actualizacion WHERE id_rol=:id_rol");
    $sentencia->bindParam('rol', $rol);
    $sentencia->bindParam('fyh_actualizacion', $fechaHora);
    $sentencia->bindParam('id_rol', $id_rol);
    $sentencia->execute();

    // 2. Eliminar permisos anteriores
    $sentencia_delete = $pdo->prepare("DELETE FROM tb_rol_permisos WHERE rol_id=:id_rol");
    $sentencia_delete->bindParam('id_rol', $id_rol);
    $sentencia_delete->execute();

    // 3. Insertar nuevos permisos
    if (!empty($permisos)) {
        $sentencia_insert = $pdo->prepare("INSERT INTO tb_rol_permisos (rol_id, permiso_id) VALUES (:rol_id, :permiso_id)");
        foreach ($permisos as $permiso_id) {
            $sentencia_insert->bindParam('rol_id', $id_rol);
            $sentencia_insert->bindParam('permiso_id', $permiso_id);
            $sentencia_insert->execute();
        }
    }

    $pdo->commit();

    session_start();
    $_SESSION['mensaje'] = "Se actualizó el rol y sus permisos correctamente";
    $_SESSION['icono'] = "success";
    header('Location: ' . $URL . '/roles/index.php');

} catch (PDOException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    session_start();
    $_SESSION['mensaje'] = "Error al actualizar la base de datos: " . $e->getMessage();
    $_SESSION['icono'] = "error";
    header('Location: ' . $URL . '/roles/update.php?id=' . $id_rol);
}

<?php
$id_rol_get = $_GET['id'];
$sql_roles = "SELECT * FROM tb_roles WHERE id_rol = '$id_rol_get'";
$query_roles = $pdo->prepare($sql_roles);
$query_roles->execute();
$roles_datos = $query_roles->fetchAll(PDO::FETCH_ASSOC);

foreach ($roles_datos as $roles_dato) {
    $nombre_rol = $roles_dato['rol'];
}

// Obtener permisos asignados al rol
$sql_permisos_rol = "SELECT permiso_id FROM tb_rol_permisos WHERE rol_id = '$id_rol_get'";
$query_permisos_rol = $pdo->prepare($sql_permisos_rol);
$query_permisos_rol->execute();
$permisos_asignados = $query_permisos_rol->fetchAll(PDO::FETCH_COLUMN);

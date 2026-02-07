<?php
$sql_roles = "SELECT r.id_rol, r.rol, 
              COUNT(rp.permiso_id) as total_permisos 
              FROM tb_roles r 
              LEFT JOIN tb_rol_permisos rp ON r.id_rol = rp.rol_id 
              GROUP BY r.id_rol";
$query_roles = $pdo->prepare($sql_roles);
$query_roles->execute();
$roles_datos = $query_roles->fetchAll(PDO::FETCH_ASSOC);
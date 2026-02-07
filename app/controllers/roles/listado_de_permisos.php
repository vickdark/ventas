<?php
$sql_permisos = "SELECT * FROM tb_permisos ORDER BY categoria ASC, nombre ASC";
$query_permisos = $pdo->prepare($sql_permisos);
$query_permisos->execute();
$permisos_datos = $query_permisos->fetchAll(PDO::FETCH_ASSOC);

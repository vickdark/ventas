<?php
$sql_arqueo = "SELECT arq.*, us.nombres as nombre_usuario, us.email 
              FROM tb_arqueo_caja as arq 
              INNER JOIN tb_usuarios as us ON arq.id_usuario = us.id_usuario";
$query_arqueo = $pdo->prepare($sql_arqueo);
$query_arqueo->execute();
$arqueo_datos = $query_arqueo->fetchAll(PDO::FETCH_ASSOC);

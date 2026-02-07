<?php
$sql_cxc = "SELECT c.id_cliente, c.nombre_cliente, c.celular_cliente as celular, 
            SUM(v.total_pagado) as total_deuda,
            COUNT(v.id_venta) as cant_deudas
            FROM tb_ventas as v 
            INNER JOIN tb_clientes as c ON v.id_cliente = c.id_cliente 
            WHERE v.estado_pago = 'PENDIENTE' 
            GROUP BY c.id_cliente";

$query_cxc = $pdo->prepare($sql_cxc);
$query_cxc->execute();
$cxc_datos = $query_cxc->fetchAll(PDO::FETCH_ASSOC);

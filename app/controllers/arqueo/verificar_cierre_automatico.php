<?php
// Verify automatic closing of cash registers
// This script is intended to be included in a place that runs frequently (e.g., layout/parte1.php)

// We assume $pdo is available from config.php (included before this)

if (isset($pdo)) {
    // We need to fetch FRESH data because we just updated the database in configurar_cierre.php
    // If we included this file, $pdo is already there, but we need to re-query.
    
    // Check if the current time is past the programmed closing time
    // AND if the box is currently open.
    
    $hora_actual = date('H:i:s');
    $fecha_actual = date('Y-m-d');
    
    // Select open sessions that:
    // 1. Were opened on a past day (should have been closed already)
    // 2. Were opened today and the current time is past the programmed closing time
    
    $sql_check = "SELECT * FROM tb_arqueo_caja 
                  WHERE estatus = 'ABIERTO' 
                  AND (
                      DATE(fecha_apertura) < '$fecha_actual' 
                      OR (DATE(fecha_apertura) = '$fecha_actual' AND hora_cierre_programado IS NOT NULL AND '$hora_actual' >= hora_cierre_programado)
                  )";
                  
    $query_check = $pdo->prepare($sql_check);
    $query_check->execute();
    $arqueos_por_cerrar = $query_check->fetchAll(PDO::FETCH_ASSOC);

    foreach ($arqueos_por_cerrar as $arqueo) {
        $id_arqueo_cerrar = $arqueo['id_arqueo'];
        $fecha_inicio = $arqueo['fecha_apertura'];
        $fecha_cierre = date('Y-m-d H:i:s');
        
        // Use the programmed closing time of the day it was supposed to close if it's older?
        // Or just use current time as closing time. Let's use current for actual closure.
        
        // Calculate sales for this session
        // Use CAST because total_pagado is varchar(255)
        $sql_ventas = "SELECT count(*) as total_cant, SUM(CAST(total_pagado AS DECIMAL(10,2))) as total_monto 
                       FROM tb_ventas 
                       WHERE fyh_creacion BETWEEN '$fecha_inicio' AND '$fecha_cierre'";
        $query_ventas = $pdo->prepare($sql_ventas);
        $query_ventas->execute();
        $datos_ventas = $query_ventas->fetch(PDO::FETCH_ASSOC);

        $cant_ventas = $datos_ventas['total_cant'] ?? 0;
        $total_ventas = $datos_ventas['total_monto'] ?? 0;
        $monto_inicial = $arqueo['monto_inicial'];
        $monto_final = floatval($monto_inicial) + floatval($total_ventas);
        $observaciones = "Cierre Automático Programado (Exec: " . $fecha_cierre . ")";
        $estatus_nuevo = "CERRADO";

        // Update the arqueo to closed
        $sentencia_cierre = $pdo->prepare("UPDATE tb_arqueo_caja SET 
            fecha_cierre = :fecha_cierre,
            monto_final = :monto_final,
            cant_ventas = :cant_ventas,
            total_ventas = :total_ventas,
            observaciones = :observaciones,
            estatus = :estatus,
            fyh_actualizacion = :fyh_actualizacion
            WHERE id_arqueo = :id_arqueo");

        $sentencia_cierre->bindParam(':fecha_cierre', $fecha_cierre);
        $sentencia_cierre->bindParam(':monto_final', $monto_final);
        $sentencia_cierre->bindParam(':cant_ventas', $cant_ventas);
        $sentencia_cierre->bindParam(':total_ventas', $total_ventas);
        $sentencia_cierre->bindParam(':observaciones', $observaciones);
        $sentencia_cierre->bindParam(':estatus', $estatus_nuevo);
        $sentencia_cierre->bindParam(':fyh_actualizacion', $fecha_cierre);
        $sentencia_cierre->bindParam(':id_arqueo', $id_arqueo_cerrar);
        
        $sentencia_cierre->execute();
    }
}
?>

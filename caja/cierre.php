<?php
include ('../app/config.php');
include ('../layout/sesion.php');
include ('../layout/parte1.php');

$sql_arqueo_abierto = "SELECT * FROM tb_arqueo_caja WHERE estatus = 'ABIERTO'";
$query_arqueo_abierto = $pdo->prepare($sql_arqueo_abierto);
$query_arqueo_abierto->execute();
$arqueo_abierto = $query_arqueo_abierto->fetch(PDO::FETCH_ASSOC);

if(!$arqueo_abierto){
    header('Location: index.php');
    exit;
}

$id_arqueo = $arqueo_abierto['id_arqueo'];
$fecha_inicio = $arqueo_abierto['fecha_apertura'];
$fecha_fin = date('Y-m-d H:i:s');

// Calculate sales
$sql_ventas = "SELECT count(*) as total_cant, SUM(CAST(total_pagado AS DECIMAL(10,2))) as total_monto FROM tb_ventas WHERE fyh_creacion BETWEEN '$fecha_inicio' AND '$fecha_fin'";
$query_ventas = $pdo->prepare($sql_ventas);
$query_ventas->execute();
$datos_ventas = $query_ventas->fetch(PDO::FETCH_ASSOC);

// Calculate abonos (payments to credit debt)
$sql_abonos_sesion = "SELECT SUM(monto) as total_abonos FROM tb_abonos WHERE fyh_creacion BETWEEN '$fecha_inicio' AND '$fecha_fin'";
$query_abonos_sesion = $pdo->prepare($sql_abonos_sesion);
$query_abonos_sesion->execute();
$datos_abonos = $query_abonos_sesion->fetch(PDO::FETCH_ASSOC);

$cant_ventas = $datos_ventas['total_cant'] ?? 0;
$total_monto_ventas = $datos_ventas['total_monto'] ?? 0;
$total_abonos = $datos_abonos['total_abonos'] ?? 0;

$total_ventas = floatval($total_monto_ventas) + floatval($total_abonos);
$monto_inicial = $arqueo_abierto['monto_inicial'];
$monto_final = floatval($monto_inicial) + floatval($total_ventas);

?>
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-12">
                    <h1 class="m-0">Cierre de Caja</h1>
                </div>
            </div>
        </div>
    </div>

    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                     <div class="card card-danger">
                         <div class="card-header">
                             <h3 class="card-title">Datos de Cierre</h3>
                         </div>
                         <div class="card-body">
                            <form action="../app/controllers/arqueo/cierre.php" method="post">
                                <input type="hidden" name="id_arqueo" value="<?php echo $id_arqueo; ?>">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Fecha de Apertura</label>
                                            <input type="text" class="form-control" value="<?php echo formatearFecha($fecha_inicio); ?>" disabled>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Monto Inicial</label>
                                            <input type="text" class="form-control" value="<?php echo moneda($monto_inicial); ?>" disabled>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Fecha de Cierre</label>
                                            <input type="datetime-local" name="fecha_cierre" class="form-control" value="<?php echo date('Y-m-d\TH:i'); ?>" readonly>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                   <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Cantidad de Ventas</label>
                                            <input type="number" name="cant_ventas" class="form-control" value="<?php echo $cant_ventas; ?>" readonly>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Total Ventas</label>
                                            <input type="text" class="form-control" value="<?php echo moneda($total_ventas); ?>" readonly>
                                            <input type="hidden" name="total_ventas" value="<?php echo $total_ventas; ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Monto Final (Inicial + Ventas)</label>
                                            <input type="text" class="form-control" value="<?php echo moneda($monto_final); ?>" readonly>
                                            <input type="hidden" name="monto_final" value="<?php echo $monto_final; ?>">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Observaciones</label>
                                            <input type="text" name="observaciones" class="form-control">
                                        </div>
                                    </div>
                                </div>
                                <hr>
                                <div class="form-group">
                                    <button type="submit" class="btn btn-danger">Cerrar Caja</button>
                                    <a href="index.php" class="btn btn-secondary">Cancelar</a>
                                </div>
                            </form>
                         </div>
                     </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include ('../layout/mensajes.php'); ?>
<?php include ('../layout/parte2.php'); ?>

<?php
include ('../app/config.php');
include ('../layout/sesion.php');

include ('../layout/parte1.php');

$id_venta = $_GET['id'];

// Consultar datos de la venta
$sql_venta = "SELECT v.*, c.nombre_cliente, c.nit_ci_cliente, c.celular_cliente, c.email_cliente, c.nit_ci_cliente
              FROM tb_ventas as v 
              INNER JOIN tb_clientes as c ON v.id_cliente = c.id_cliente 
              WHERE v.id_venta = '$id_venta'";
$query_venta = $pdo->prepare($sql_venta);
$query_venta->execute();
$venta = $query_venta->fetch(PDO::FETCH_ASSOC);

$nro_venta = $venta['nro_venta'];

// Consultar detalles de los productos
$sql_detalle = "SELECT car.cantidad, car.id_producto, alm.nombre, alm.precio_venta, alm.codigo 
                FROM tb_carrito as car 
                INNER JOIN tb_almacen as alm ON car.id_producto = alm.id_producto 
                WHERE car.nro_venta = '$nro_venta'";
$query_detalle = $pdo->prepare($sql_detalle);
$query_detalle->execute();
$detalles = $query_detalle->fetchAll(PDO::FETCH_ASSOC);

?>

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-12">
                    <h1 class="m-0">Detalle de la Venta Nro: <?php echo $nro_venta; ?></h1>
                </div>
            </div>
        </div>
    </div>

    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <!-- Información General de la Venta -->
                <div class="col-md-4">
                    <div class="card card-outline card-primary shadow-sm">
                        <div class="card-header">
                            <h3 class="card-title font-weight-bold"><i class="fas fa-info-circle"></i> Información de Venta</h3>
                        </div>
                        <div class="card-body">
                            <div class="form-group">
                                <label>Cliente</label>
                                <p class="form-control-static"><?php echo $venta['nombre_cliente']; ?></p>
                            </div>
                            <div class="form-group">
                                <label>NIT/CI Cliente</label>
                                <p class="form-control-static"><?php echo $venta['nit_ci_cliente']; ?></p>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group border-bottom pb-2">
                                        <label>Fecha y Hora de Venta</label>
                                        <p class="form-control-static m-0"><?php echo formatearFecha($venta['fyh_creacion']); ?></p>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Método de Pago</label>
                                <p class="form-control-static"><span class="badge badge-info"><?php echo $venta['tipo_pago']; ?></span></p>
                            </div>
                            <div class="form-group">
                                <label>Estado</label>
                                <p class="form-control-static">
                                    <?php if($venta['estado_pago'] == 'PENDIENTE'){ ?>
                                        <span class="badge badge-danger">PENDIENTE</span>
                                    <?php } else { ?>
                                        <span class="badge badge-success">PAGADO</span>
                                    <?php } ?>
                                </p>
                            </div>
                            <hr>
                            <div class="text-center p-3 bg-light border-radius-10">
                                <label class="text-muted small text-uppercase">Total Pagado</label>
                                <h2 class="font-weight-bold text-success">$ <?php echo number_format($venta['total_pagado'], 2); ?></h2>
                            </div>
                        </div>
                        <div class="card-footer">
                            <a href="index.php" class="btn btn-secondary btn-block">Volver al Listado</a>
                            <a href="factura.php?nro_venta=<?php echo $venta['nro_venta']; ?>&id_cliente=<?php echo $venta['id_cliente']; ?>" target="_blank" class="btn btn-primary btn-block">
                                <i class="fas fa-print"></i> Imprimir Comprobante
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Detalles de Productos -->
                <div class="col-md-8">
                    <div class="card card-outline card-success shadow-sm">
                        <div class="card-header">
                            <h3 class="card-title font-weight-bold"><i class="fas fa-shopping-basket"></i> Productos Vendidos</h3>
                        </div>
                        <div class="card-body p-0">
                            <table class="table table-striped table-hover mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="text-center">#</th>
                                        <th>Producto</th>
                                        <th class="text-center">Cantidad</th>
                                        <th class="text-right">Precio Unitario</th>
                                        <th class="text-right">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $n = 0;
                                    $total_calculado = 0;
                                    foreach ($detalles as $detalle) { 
                                        $subtotal = $detalle['cantidad'] * $detalle['precio_venta'];
                                        $total_calculado += $subtotal;
                                        $n++;
                                        ?>
                                        <tr>
                                            <td class="text-center"><?php echo $n; ?></td>
                                            <td>
                                                <span class="font-weight-bold"><?php echo $detalle['nombre']; ?></span><br>
                                                <small class="text-muted">Cód: <?php echo $detalle['codigo']; ?></small>
                                            </td>
                                            <td class="text-center"><?php echo $detalle['cantidad']; ?></td>
                                            <td class="text-right">$ <?php echo number_format($detalle['precio_venta'], 2); ?></td>
                                            <td class="text-right font-weight-bold">$ <?php echo number_format($subtotal, 2); ?></td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                                <tfoot>
                                    <tr class="bg-light">
                                        <th colspan="4" class="text-right">TOTAL</th>
                                        <th class="text-right text-success" style="font-size: 1.2rem;">$ <?php echo number_format($total_calculado, 2); ?></th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include ('../layout/parte2.php'); ?>

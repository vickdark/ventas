<?php
include ('../app/config.php');
include ('../layout/sesion.php');

include ('../layout/parte1.php');

include ('../app/controllers/almacen/listado_de_productos.php');
include ('../app/controllers/proveedores/listado_de_proveedores.php');
include ('../app/controllers/compras/cargar_compra.php');

?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-12">
                    <h1 class="m-0">Detalle de la Compra Nro: <?php echo $nro_compra; ?></h1>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->


    <!-- Main content -->
    <div class="content">
        <div class="container-fluid">

            <div class="row">
                <div class="col-md-9">
                    <div class="card card-outline card-primary shadow-sm">
                        <div class="card-header">
                            <h3 class="card-title font-weight-bold"><i class="fas fa-shopping-cart"></i> Información de la Compra</h3>
                            <div class="card-tools">
                                <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i>
                                </button>
                            </div>
                        </div>

                        <div class="card-body">
                            <!-- Datos del Producto -->
                            <div class="row bg-light p-2 mb-3 rounded">
                                <div class="col-md-9">
                                    <h5 class="text-primary font-weight-bold border-bottom pb-2">Información del Producto</h5>
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Código:</label>
                                                <p class="form-control-static"><?= $codigo; ?></p>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Categoría:</label>
                                                <p class="form-control-static"><span class="badge badge-secondary"><?= $nombre_categoria; ?></span></p>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Nombre:</label>
                                                <p class="form-control-static font-weight-bold"><?= $nombre_producto; ?></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label>Descripción:</label>
                                        <p class="form-control-static small"><?= $descripcion; ?></p>
                                    </div>
                                </div>
                                <div class="col-md-3 text-center border-left">
                                    <label class="small text-muted d-block">Imagen</label>
                                    <img src="<?php echo $URL."/almacen/img_productos/".$imagen;?>" class="img-fluid img-thumbnail" style="max-height: 120px;" alt="">
                                </div>
                            </div>

                            <!-- Datos del Proveedor -->
                            <div class="row p-2 mb-3">
                                <div class="col-md-12">
                                    <h5 class="text-success font-weight-bold border-bottom pb-2">Información del Proveedor</h5>
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Proveedor:</label>
                                                <p class="form-control-static font-weight-bold"><?= $nombre_proveedor_tabla; ?></p>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Empresa:</label>
                                                <p class="form-control-static"><?= $empresa_proveedor; ?></p>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Contacto:</label>
                                                <p class="form-control-static">
                                                    <i class="fab fa-whatsapp text-success"></i> <?= $celular_proveedor; ?><br>
                                                    <i class="fas fa-phone-alt text-primary small"></i> <?= $telefono_proveedor; ?>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Email:</label>
                                                <p class="form-control-static small text-primary"><?= $email_proveedor; ?></p>
                                            </div>
                                        </div>
                                        <div class="col-md-8">
                                            <div class="form-group">
                                                <label>Dirección:</label>
                                                <p class="form-control-static small"><?= $direccion_proveedor; ?></p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card card-outline card-info shadow-sm">
                        <div class="card-header">
                            <h3 class="card-title font-weight-bold"><i class="fas fa-receipt"></i> Totales</h3>
                        </div>
                        <div class="card-body">
                            <div class="form-group text-center bg-light border-radius-10 p-2">
                                <label class="text-muted small text-uppercase">Precio de Compra</label>
                                <h3 class="font-weight-bold text-primary">$ <?php echo number_format($precio_compra, 2); ?></h3>
                            </div>
                            <div class="form-group text-center bg-light border-radius-10 p-2">
                                <label class="text-muted small text-uppercase">Cantidad</label>
                                <h3 class="font-weight-bold text-dark"><?= $cantidad; ?></h3>
                            </div>
                            <hr>
                            <div class="form-group">
                                <label class="small">Fecha Compra:</label>
                                <p class="form-control-static border-bottom"><?php echo formatearFecha($fecha_compra); ?></p>
                            </div>
                            <div class="form-group">
                                <label class="small">Comprobante:</label>
                                <p class="form-control-static border-bottom font-weight-bold"><?= $comprobante; ?></p>
                            </div>
                            <div class="form-group">
                                <label class="small">Registrado por:</label>
                                <p class="form-control-static small text-muted"><?php echo $nombres_usuario; ?></p>
                            </div>
                        </div>
                        <div class="card-footer">
                            <a href="index.php" class="btn btn-secondary btn-block">Volver al Listado</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- /.content-wrapper -->

<?php include ('../layout/mensajes.php'); ?>
<?php include ('../layout/parte2.php'); ?>







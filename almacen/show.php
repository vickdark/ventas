<?php
include ('../app/config.php');
include ('../layout/sesion.php');

include ('../layout/parte1.php');

include ('../app/controllers/almacen/cargar_producto.php');



?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-12">
                    <h1 class="m-0">Detalle del Producto: <?php echo $nombre;?></h1>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->


    <!-- Main content -->
    <div class="content">
        <div class="container-fluid">

            <div class="row">
                <div class="col-md-12">
                    <div class="card card-outline card-info shadow-sm">
                        <div class="card-header">
                            <h3 class="card-title font-weight-bold"><i class="fas fa-box-open"></i> Información del Producto</h3>
                            <div class="card-tools">
                                <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i>
                                </button>
                            </div>
                        </div>

                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-9">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Código:</label>
                                                <p class="form-control-static border-bottom pb-2"><?php echo $codigo; ?></p>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Categoría:</label>
                                                <p class="form-control-static border-bottom pb-2">
                                                    <span class="badge badge-secondary p-2"><?php echo $nombre_categoria; ?></span>
                                                </p>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Nombre del producto:</label>
                                                <p class="form-control-static border-bottom pb-2 font-weight-bold text-primary"><?php echo $nombre;?></p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Registrado por:</label>
                                                <p class="form-control-static border-bottom pb-2 small"><?php echo $email; ?></p>
                                            </div>
                                        </div>
                                        <div class="col-md-8">
                                            <div class="form-group">
                                                <label>Descripción del producto:</label>
                                                <p class="form-control-static border-bottom pb-2"><?php echo $descripcion;?></p>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="row text-center mt-3">
                                        <div class="col-md-2">
                                            <div class="card bg-warning shadow-none">
                                                <div class="card-body p-2">
                                                    <label class="mb-0 small">Stock</label>
                                                    <h4 class="font-weight-bold mb-0 text-dark"><?php echo $stock;?></h4>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label class="small text-muted">Stock mínimo</label>
                                                <p class="form-control-static border-bottom"><?php echo $stock_minimo;?></p>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label class="small text-muted">Stock máximo</label>
                                                <p class="form-control-static border-bottom"><?php echo $stock_maximo;?></p>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label class="small text-muted">Precio compra</label>
                                                <p class="form-control-static border-bottom text-primary font-weight-bold">$ <?php echo number_format($precio_compra, 2);?></p>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label class="small text-muted">Precio venta</label>
                                                <p class="form-control-static border-bottom text-success font-weight-bold">$ <?php echo number_format($precio_venta, 2);?></p>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="row mt-2">
                                        <div class="col-md-4 border-left">
                                            <label class="small text-muted">Fecha de ingreso</label>
                                            <p class="form-control-static"><?php echo formatearFecha($fecha_ingreso);?></p>
                                        </div>
                                    </div>

                                </div>
                                <div class="col-md-3">
                                    <div class="card shadow-none">
                                        <div class="card-body text-center">
                                            <label>Imagen del Producto</label>
                                            <div class="position-relative">
                                                <img src="<?php echo $URL."/almacen/img_productos/".$imagen;?>" class="img-fluid img-thumbnail shadow-sm mt-2" alt="">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card-footer text-right">
                            <a href="index.php" class="btn btn-secondary px-5">Volver al Listado</a>
                        </div>

                    </div>
                </div>
            </div>

            <!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content -->
</div>
<!-- /.content-wrapper -->

<?php include ('../layout/mensajes.php'); ?>
<?php include ('../layout/parte2.php'); ?>

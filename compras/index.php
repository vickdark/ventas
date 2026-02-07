<?php
include ('../app/config.php');
include ('../layout/sesion.php');

include ('../layout/parte1.php');


include ('../app/controllers/compras/listado_de_compras.php');


?>


<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-12">
                    <h1 class="m-0"><b>Registro de Compras</b> <i class="fas fa-cart-plus text-primary"></i></h1>
                </div>
            </div>
        </div>
    </div>

    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-outline card-primary shadow-lg" style="border-radius: 10px;">
                        <div class="card-header">
                            <h3 class="card-title">Compras Realizadas</h3>
                            <div class="card-tools">
                                <a href="create.php" class="btn btn-primary"><i class="fas fa-plus"></i> Registrar Nueva Compra</a>
                                <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
                            </div>
                        </div>

                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="example1" class="table table-bordered table-striped table-hover text-center align-middle">
                                    <thead class="bg-primary">
                                    <tr>
                                        <th class="text-center font-weight-bold">#</th>
                                        <th>Nro Compra</th>
                                        <th>Producto</th>
                                        <th>Fecha / Hora</th>
                                        <th>Proveedor</th>
                                        <th>Comprobante</th>
                                        <th>Usuario</th>
                                        <th class="text-right">P. Unitario</th>
                                        <th class="text-center">Cant.</th>
                                        <th class="text-center">Acciones</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php
                                    $contador = 0;
                                    foreach ($compras_datos as $compras_dato){
                                        $id_compra = $compras_dato['id_compra']; ?>
                                        <tr>
                                            <td><?php echo $contador = $contador + 1;?></td>
                                            <td><span class="badge badge-outline-secondary p-2">CMP-<?php echo $compras_dato['nro_compra'];?></span></td>
                                            <td class="text-left">
                                                <div class="d-flex align-items-center">
                                                    <i class="fas fa-box-open mr-2 text-primary"></i>
                                                    <a href="#" class="font-weight-bold text-dark" data-toggle="modal"
                                                       data-target="#modal-producto<?php echo $id_compra;?>">
                                                        <?php echo $compras_dato['nombre_producto'];?>
                                                    </a>
                                                </div>
                                                <!-- modal para visualizar datos de los productos -->
                                                <div class="modal fade" id="modal-producto<?php echo $id_compra;?>">
                                                    <div class="modal-dialog modal-lg">
                                                        <div class="modal-content shadow-lg" style="border-radius: 15px;">
                                                            <div class="modal-header bg-primary text-white">
                                                                <h4 class="modal-title"><i class="fas fa-info-circle"></i> Detalles del Producto</h4>
                                                                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                                                    <span aria-hidden="true">&times;</span>
                                                                </button>
                                                            </div>
                                                            <div class="modal-body text-left">
                                                                <div class="row">
                                                                    <div class="col-md-12">
                                                                        <div class="row">
                                                                            <div class="col-md-4">
                                                                                <label>Código</label>
                                                                                <p class="form-control bg-light"><?php echo $compras_dato['codigo'];?></p>
                                                                            </div>
                                                                            <div class="col-md-8">
                                                                                <label>Nombre</label>
                                                                                <p class="form-control bg-light"><?php echo $compras_dato['nombre'];?></p>
                                                                            </div>
                                                                        </div>
                                                                        <div class="row">
                                                                            <div class="col-md-12">
                                                                                <label>Descripción</label>
                                                                                <p class="form-control bg-light"><?php echo $compras_dato['descripcion'];?></p>
                                                                            </div>
                                                                        </div>
                                                                        <div class="row">
                                                                            <div class="col-md-4">
                                                                                <label>Stock Actual</label>
                                                                                <p class="form-control bg-gradient-info text-center font-weight-bold"><?php echo $compras_dato['stock'];?></p>
                                                                            </div>
                                                                            <div class="col-md-4">
                                                                                <label>Precio Venta</label>
                                                                                <p class="form-control bg-gradient-success text-center font-weight-bold">$ <?php echo $compras_dato['precio_venta_producto'];?></p>
                                                                            </div>
                                                                            <div class="col-md-4">
                                                                                <label>Categoría</label>
                                                                                <p class="form-control bg-light text-center small text-uppercase"><?php echo $compras_dato['nombre_categoria'];?></p>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="small"><?php echo formatearFecha($compras_dato['fecha_compra']);?></td>
                                            <td>
                                                <button type="button" class="btn btn-outline-info btn-sm btn-block" data-toggle="modal"
                                                        data-target="#modal-proveedor<?php echo $id_compra;?>">
                                                    <i class="fas fa-truck"></i> <?php echo $compras_dato['nombre_proveedor'];?>
                                                </button>
                                                <!-- modal para visualizar datos de los proveedor -->
                                                <div class="modal fade" id="modal-proveedor<?php echo $id_compra;?>">
                                                    <div class="modal-dialog">
                                                        <div class="modal-content shadow-lg" style="border-radius: 15px;">
                                                            <div class="modal-header bg-info text-white">
                                                                <h4 class="modal-title"><i class="fas fa-id-card"></i> Información del Proveedor</h4>
                                                                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                                                    <span aria-hidden="true">&times;</span>
                                                                </button>
                                                            </div>
                                                            <div class="modal-body text-left">
                                                                <div class="list-group">
                                                                    <div class="list-group-item"><b>Empresa:</b> <?php echo $compras_dato['empresa'];?></div>
                                                                    <div class="list-group-item"><b>Encargado:</b> <?php echo $compras_dato['nombre_proveedor'];?></div>
                                                                    <div class="list-group-item">
                                                                        <b>WhatsApp:</b> 
                                                                        <a href="https://wa.me/591<?php echo $compras_dato['celular_proveedor'];?>" target="_blank" class="badge badge-success px-3 py-2">
                                                                            <i class="fab fa-whatsapp"></i> <?php echo $compras_dato['celular_proveedor'];?>
                                                                        </a>
                                                                    </div>
                                                                    <div class="list-group-item"><b>Email:</b> <span class="small"><?php echo $compras_dato['email_proveedor'];?></span></div>
                                                                    <div class="list-group-item small"><b>Dirección:</b> <?php echo $compras_dato['direccion_proveedor'];?></div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td><span class="badge badge-outline-secondary"><?php echo $compras_dato['comprobante'];?></span></td>
                                            <td class="small"><?php echo $compras_dato['nombres_usuario'];?></td>
                                            <td class="font-weight-bold text-primary">$ <?php echo number_format($compras_dato['precio_compra'], 2, ',', '.');?></td>
                                            <td><span class="badge badge-dark p-2"><?php echo $compras_dato['cantidad'];?></span></td>
                                            <td>
                                                <div class="btn-group shadow-sm">
                                                    <a href="show.php?id=<?php echo $id_compra; ?>" class="btn btn-info btn-sm" title="Ver detalle"><i class="fa fa-eye"></i></a>
                                                    <a href="update.php?id=<?php echo $id_compra; ?>" class="btn btn-success btn-sm" title="Editar"><i class="fa fa-pencil-alt"></i></a>
                                                    <a href="delete.php?id=<?php echo $id_compra; ?>" class="btn btn-danger btn-sm" title="Borrar"><i class="fa fa-trash"></i></a>
                                                </div>
                                            </td>
                                        </tr>
                                        <?php
                                    }
                                    ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include ('../layout/mensajes.php'); ?>
<?php include ('../layout/parte2.php'); ?>

<script>
    $(function () {
        $("#example1").DataTable({
            "pageLength": 10,
            "language": {
                "emptyTable": "No hay información",
                "info": "Mostrando _START_ a _END_ de _TOTAL_ Compras",
                "infoEmpty": "Mostrando 0 a 0 de 0 Compras",
                "infoFiltered": "(Filtrado de _MAX_ total Compras)",
                "infoPostFix": "",
                "thousands": ",",
                "lengthMenu": "Mostrar _MENU_ Compras",
                "loadingRecords": "Cargando...",
                "processing": "Procesando...",
                "search": "Buscador:",
                "zeroRecords": "Sin resultados encontrados",
                "paginate": {
                    "first": "Primero",
                    "last": "Ultimo",
                    "next": "Siguiente",
                    "previous": "Anterior"
                }
            },
            "responsive": true, "lengthChange": true, "autoWidth": false,
            buttons: [
                {
                    extend: 'collection',
                    text: '<i class="fas fa-file-export"></i> Reportes',
                    className: 'btn btn-default btn-sm',
                    buttons: [
                        { extend: 'copy', text: '<i class="fas fa-copy"></i> Copiar' },
                        { extend: 'pdf', text: '<i class="fas fa-file-pdf"></i> PDF' },
                        { extend: 'csv', text: '<i class="fas fa-file-csv"></i> CSV' },
                        { extend: 'excel', text: '<i class="fas fa-file-excel"></i> Excel' },
                        { extend: 'print', text: '<i class="fas fa-print"></i> Imprimir' }
                    ]
                },
                {
                    extend: 'colvis',
                    text: '<i class="fas fa-eye"></i> Columnas',
                    className: 'btn btn-default btn-sm'
                }
            ],
        }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
    });
</script>

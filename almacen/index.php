<?php
include ('../app/config.php');
include ('../layout/sesion.php');

include ('../layout/parte1.php');


include ('../app/controllers/almacen/listado_de_productos.php');


?>


<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-12">
                    <h1 class="m-0"><b>Inventario de Productos</b> <i class="fas fa-boxes text-primary"></i></h1>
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
                            <h3 class="card-title">Productos Registrados</h3>
                            <div class="card-tools">
                                <a href="create.php" class="btn btn-primary"><i class="fas fa-plus"></i> Agregar Nuevo Producto</a>
                                <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
                            </div>
                        </div>

                        <div class="card-body">
                           <div class="table-responsive">
                               <table id="example1" class="table table-bordered table-striped table-hover text-center align-middle">
                                   <thead class="bg-primary text-white">
                                   <tr>
                                       <th>Nro</th>
                                       <th>Código</th>
                                       <th>Categoría</th>

                                       <th>Nombre</th>
                                       <th>Descripción</th>
                                       <th>Stock</th>
                                       <th>P. Compra</th>
                                       <th>P. Venta</th>
                                       <th>Fecha</th>
                                       <th>Usuario</th>
                                       <th>Acciones</th>
                                   </tr>
                                   </thead>
                                   <tbody>
                                   <?php
                                   $contador = 0;
                                   foreach ($productos_datos as $productos_dato){
                                       $id_producto = $productos_dato['id_producto']; ?>
                                       <tr>
                                           <td><?php echo $contador = $contador + 1; ?></td>
                                           <td><span class="badge badge-secondary"><?php echo $productos_dato['codigo'];?></span></td>
                                           <td><?php echo $productos_dato['categoria'];?></td>

                                           <td class="text-left font-weight-bold"><?php echo $productos_dato['nombre'];?></td>
                                           <td class="small text-muted"><?php echo $productos_dato['descripcion'];?></td>
                                           <?php
                                           $stock_actual = $productos_dato['stock'];
                                           $stock_maximo = $productos_dato['stock_maximo'];
                                           $stock_minimo = $productos_dato['stock_minimo'];
                                           if($stock_actual <= $stock_minimo){ ?>
                                               <td><span class="badge badge-danger p-2" title="Stock por debajo del mínimo" style="font-size: 1rem;"><?php echo $productos_dato['stock'];?></span></td>
                                           <?php
                                           }
                                           else if($stock_actual >= $stock_maximo){ ?>
                                               <td><span class="badge badge-success p-2" title="Stock máximo alcanzado" style="font-size: 1rem;"><?php echo $productos_dato['stock'];?></span></td>
                                           <?php
                                           }else{ ?>
                                               <td><span class="badge badge-info p-2" style="font-size: 1rem;"><?php echo $productos_dato['stock'];?></span></td>
                                           <?php
                                           }
                                           ?>
                                           <td class="text-secondary">$ <?php echo number_format($productos_dato['precio_compra'], 2, ',', '.');?></td>
                                           <td class="font-weight-bold text-success">$ <?php echo number_format($productos_dato['precio_venta'], 2, ',', '.');?></td>
                                           <td class="small"><?php echo formatearFecha($productos_dato['fecha_ingreso']);?></td>
                                           <td class="small"><?php echo $productos_dato['email'];?></td>
                                           <td>
                                               <div class="btn-group shadow-sm">
                                                   <a href="show.php?id=<?php echo $id_producto; ?>" class="btn btn-info btn-sm" title="Ver detalle"><i class="fa fa-eye"></i></a>
                                                   <a href="update.php?id=<?php echo $id_producto; ?>" class="btn btn-success btn-sm" title="Editar"><i class="fa fa-pencil-alt"></i></a>
                                                   <a href="delete.php?id=<?php echo $id_producto; ?>" class="btn btn-danger btn-sm" title="Borrar"><i class="fa fa-trash"></i></a>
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
                "info": "Mostrando _START_ a _END_ de _TOTAL_ Productos",
                "infoEmpty": "Mostrando 0 a 0 de 0 Productos",
                "infoFiltered": "(Filtrado de _MAX_ total Productos)",
                "infoPostFix": "",
                "thousands": ",",
                "lengthMenu": "Mostrar _MENU_ Productos",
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


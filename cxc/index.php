<?php
include ('../app/config.php');
include ('../layout/sesion.php');

include ('../layout/parte1.php');

include ('../app/controllers/cxc/listado_deudores.php');
?>

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-12">
                    <h1 class="m-0"><b>Cuentas por Cobrar</b> <i class="fas fa-hand-holding-usd text-primary"></i></h1>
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
                            <h3 class="card-title">Clientes con Deudas Pendientes</h3>
                            <div class="card-tools">
                                <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
                            </div>
                        </div>

                        <div class="card-body">
                           <div class="table-responsive">
                               <table id="example1" class="table table-bordered table-striped table-hover text-center align-middle">
                                   <thead class="bg-primary text-white">
                                   <tr>
                                       <th>Nro</th>
                                       <th>Cliente</th>
                                       <th>Celular</th>
                                       <th>Cant. Ventas Pendientes</th>
                                       <th>Total Deuda</th>
                                       <th>Acciones</th>
                                   </tr>
                                   </thead>
                                   <tbody>
                                   <?php
                                   $contador = 0;
                                   foreach ($cxc_datos as $cxc_dato){
                                       $id_cliente = $cxc_dato['id_cliente']; ?>
                                       <tr>
                                           <td><?php echo $contador = $contador + 1; ?></td>
                                           <td class="text-left font-weight-bold"><?php echo $cxc_dato['nombre_cliente'];?></td>
                                           <td><?php echo $cxc_dato['celular'];?></td>
                                           <td><span class="badge badge-info"><?php echo $cxc_dato['cant_deudas'];?></span></td>
                                           <td class="font-weight-bold text-danger">$ <?php echo number_format($cxc_dato['total_deuda'], 2, ',', '.');?></td>
                                           <td>
                                               <div class="btn-group shadow-sm">
                                                   <a href="deudas.php?id=<?php echo $id_cliente; ?>" class="btn btn-primary btn-sm" title="Ver Deudas"><i class="fas fa-list-alt"></i> Ver Detalles</a>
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
                "emptyTable": "No hay deudas pendientes",
                "info": "Mostrando _START_ a _END_ de _TOTAL_ Clientes",
                "infoEmpty": "Mostrando 0 a 0 de 0 Clientes",
                "infoFiltered": "(Filtrado de _MAX_ total Clientes)",
                "infoPostFix": "",
                "thousands": ",",
                "lengthMenu": "Mostrar _MENU_ Clientes",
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
                        { extend: 'print', text: '<i class="fas fa-print"></i> Imprimir' }
                    ]
                }
            ],
        }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
    });
</script>

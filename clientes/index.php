<?php
include ('../app/config.php');
include ('../layout/sesion.php');

include ('../layout/parte1.php');

include ('../app/controllers/clientes/listado_de_clientes.php');

?>


<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-12">
                    <h1 class="m-0"><b>Gestión de Clientes</b> <i class="fas fa-user-friends text-primary"></i></h1>
                </div>
            </div>
        </div>
    </div>

    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-11">
                    <div class="card card-outline card-primary shadow-lg" style="border-radius: 10px;">
                        <div class="card-header">
                            <h3 class="card-title">Clientes Registrados</h3>
                            <div class="card-tools">
                                <a href="create.php" class="btn btn-primary"><i class="fas fa-plus"></i> Nuevo Cliente</a>
                                <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
                            </div>
                        </div>

                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="example1" class="table table-bordered table-striped table-hover text-center align-middle">
                                    <thead class="bg-primary text-white">
                                    <tr>
                                        <th width="50px">Nro</th>
                                        <th>NOMBRE DEL CLIENTE</th>
                                        <th>NIT/CI</th>
                                        <th>CELULAR</th>
                                        <th>EMAIL</th>
                                        <th width="150px">ACCIONES</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php
                                    $contador = 0;
                                    foreach ($clientes_datos as $clientes_dato){
                                        $id_cliente = $clientes_dato['id_cliente']; ?>
                                        <tr>
                                            <td><?php echo $contador = $contador + 1;?></td>
                                            <td class="text-left font-weight-bold"><?php echo $clientes_dato['nombre_cliente'];?></td>
                                            <td><span class="badge badge-light shadow-sm"><?php echo $clientes_dato['nit_ci_cliente'];?></span></td>
                                            <td>
                                                <a href="tel:<?php echo $clientes_dato['celular_cliente'];?>" class="text-dark">
                                                    <i class="fas fa-phone-alt text-success mr-1"></i> <?php echo $clientes_dato['celular_cliente'];?>
                                                </a>
                                            </td>
                                            <td class="small"><?php echo $clientes_dato['email_cliente'];?></td>
                                            <td>
                                                <div class="btn-group shadow-sm">
                                                    <a href="update.php?id=<?php echo $id_cliente; ?>" class="btn btn-success btn-sm" title="Editar"><i class="fa fa-pencil-alt"></i></a>
                                                    <a href="delete.php?id=<?php echo $id_cliente; ?>" class="btn btn-danger btn-sm" title="Eliminar"><i class="fa fa-trash"></i></a>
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
                        { extend: 'csv', text: '<i class="fas fa-file-csv"></i> CSV' },
                        { extend: 'excel', text: '<i class="fas fa-file-excel"></i> Excel' },
                        { extend: 'print', text: '<i class="fas fa-print"></i> Imprimir' }
                    ]
                }
            ],
        }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
    });
</script>

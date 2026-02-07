<?php
include ('../app/config.php');
include ('../layout/sesion.php');

include ('../layout/parte1.php');


include ('../app/controllers/usuarios/listado_de_usuarios.php');


?>


<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-12">
                    <h1 class="m-0"><b>Gestión de Usuarios</b> <i class="fas fa-user-shield text-primary"></i></h1>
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
                            <h3 class="card-title">Usuarios Registrados</h3>
                            <div class="card-tools">
                                <a href="create.php" class="btn btn-primary"><i class="fas fa-user-plus"></i> Registrar Usuario</a>
                                <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
                            </div>
                        </div>

                        <div class="card-body">
                           <div class="table-responsive">
                               <table id="example1" class="table table-bordered table-striped table-hover text-center">
                                   <thead class="bg-primary">
                                   <tr>
                                       <th>Nro</th>
                                       <th>NOMBRES</th>
                                       <th>CORREO ELECTRÓNICO</th>
                                       <th>ROL ASIGNADO</th>
                                       <th>ACCIONES</th>
                                   </tr>
                                   </thead>
                                   <tbody>
                                   <?php
                                   $contador = 0;
                                   foreach ($usuarios_datos as $usuarios_dato){
                                       $id_usuario = $usuarios_dato['id_usuario']; ?>
                                       <tr>
                                           <td><?php echo $contador = $contador + 1;?></td>
                                           <td class="text-left font-weight-bold"><?php echo $usuarios_dato['nombres'];?></td>
                                           <td><?php echo $usuarios_dato['email'];?></td>
                                           <td><span class="badge badge-primary p-2"><?php echo $usuarios_dato['rol'];?></span></td>
                                           <td>
                                               <div class="btn-group shadow-sm">
                                                   <a href="show.php?id=<?php echo $id_usuario; ?>" class="btn btn-info btn-sm" title="Ver detalle"><i class="fa fa-eye"></i></a>
                                                   <a href="update.php?id=<?php echo $id_usuario; ?>" class="btn btn-success btn-sm" title="Editar"><i class="fa fa-pencil-alt"></i></a>
                                                   <a href="delete.php?id=<?php echo $id_usuario; ?>" class="btn btn-danger btn-sm" title="Borrar"><i class="fa fa-trash"></i></a>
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
                "info": "Mostrando _START_ a _END_ de _TOTAL_ Usuarios",
                "infoEmpty": "Mostrando 0 a 0 de 0 Usuarios",
                "infoFiltered": "(Filtrado de _MAX_ total Usuarios)",
                "infoPostFix": "",
                "thousands": ",",
                "lengthMenu": "Mostrar _MENU_ Usuarios",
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
                    text: '<i class="fas fa-file-export"></i> Descargar Reportes',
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
                    text: '<i class="fas fa-eye"></i> Visibilidad',
                    className: 'btn btn-default btn-sm'
                }
            ],
        }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
    });
</script>
</script>

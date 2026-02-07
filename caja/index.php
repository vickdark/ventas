<?php
include ('../app/config.php');
include ('../layout/sesion.php');
include ('../layout/parte1.php');
include ('../app/controllers/arqueo/listado_de_arqueos.php');

$arqueo_abierto = null;
foreach($arqueo_datos as $arqueo){
    if($arqueo['estatus'] == 'ABIERTO'){
        $arqueo_abierto = $arqueo;
        break;
    }
}
?>

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-12">
                    <h1 class="m-0"><b>Arqueo de Caja</b> <i class="fas fa-cash-register text-primary"></i></h1>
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
                            <h3 class="card-title">Arqueos Registrados</h3>
                            <div class="card-tools">
                                <?php if($arqueo_abierto == null){ ?>
                                <a href="create.php" class="btn btn-primary"><i class="fas fa-plus"></i> Abrir Caja</a>
                                <?php } else { ?>
                                <a href="cierre.php" class="btn btn-danger"><i class="fas fa-lock"></i> Cerrar Caja</a>
                                <?php } ?>
                                <button type="button" class="btn btn-secondary" data-toggle="modal" data-target="#modal-configuracion">
                                    <i class="fas fa-cog"></i> Configurar Cierre
                                </button>
                                <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
                            </div>
                        </div>

                        <div class="card-body">
                           <!-- Reminder Card -->
                           <?php
                           $sql_config = "SELECT hora_cierre_caja FROM tb_configuraciones WHERE id_configuracion = 1";
                           $query_config = $pdo->prepare($sql_config);
                           $query_config->execute();
                           $config = $query_config->fetch(PDO::FETCH_ASSOC);
                           $hora_cierre_global = $config['hora_cierre_caja'];
                           
                           if($hora_cierre_global) {
                               $hora_formateada = date('h:i A', strtotime($hora_cierre_global));
                           ?>
                           <div class="alert alert-info">
                               <h5><i class="icon fas fa-clock"></i> Recordatorio</h5>
                               La caja está configurada para cerrarse automáticamente todos los días a las: <b><?php echo $hora_formateada; ?></b>
                           </div>
                           <?php } ?>
                           
                           <div class="table-responsive">
                               <table id="example1" class="table table-bordered table-striped table-hover text-center align-middle">
                                   <thead class="bg-primary text-white">
                                   <tr>
                                       <th>Nro</th>
                                       <th>F. Apertura</th>
                                       <th>F. Cierre</th>
                                       <th>Monto Inicial</th>
                                       <th>Monto Final</th>
                                       <th>Cant. Ventas</th>
                                       <th>Total Ventas</th>
                                       <th>Usuario</th>
                                       <th>Estatus</th>
                                       <th>Acciones</th>
                                   </tr>
                                   </thead>
                                   <tbody>
                                   <?php
                                   $contador = 0;
                                   foreach ($arqueo_datos as $arqueo_dato){
                                       $id_arqueo = $arqueo_dato['id_arqueo']; ?>
                                       <tr>
                                           <td><?php echo $contador = $contador + 1; ?></td>
                                           <td><?php echo formatearFecha($arqueo_dato['fecha_apertura']);?></td>
                                           <td><?php echo formatearFecha($arqueo_dato['fecha_cierre']);?></td>
                                           <td><?php echo moneda($arqueo_dato['monto_inicial']);?></td>
                                           <td><?php echo moneda($arqueo_dato['monto_final']);?></td>
                                           <td><?php echo $arqueo_dato['cant_ventas'];?></td>
                                           <td><?php echo moneda($arqueo_dato['total_ventas']);?></td>
                                           <td><?php echo $arqueo_dato['email'];?></td>
                                           <td>
                                               <?php if($arqueo_dato['estatus'] == 'ABIERTO'){ ?>
                                                   <span class="badge badge-success">ABIERTO</span>
                                               <?php }else{ ?>
                                                   <span class="badge badge-danger">CERRADO</span>
                                               <?php } ?>
                                           </td>
                                           <td>
                                               <div class="btn-group shadow-sm">
                                                   <a href="../app/controllers/arqueo/delete.php?id=<?php echo $id_arqueo; ?>" class="btn btn-danger btn-sm" title="Borrar"><i class="fa fa-trash"></i></a>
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


<!-- Modal Configuración -->
<div class="modal fade" id="modal-configuracion">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-secondary">
                <h4 class="modal-title">Configurar Hora de Cierre Automático</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="../app/controllers/arqueo/configurar_cierre.php" method="post">
                <div class="modal-body">
                    <div class="form-group">
                        <label>Hora de Cierre Diario</label>
                        <input type="time" name="hora_cierre_caja" class="form-control" value="<?php echo $hora_cierre_global; ?>" required>
                        <small class="text-muted">La caja se cerrará automáticamente a esta hora todos los días.</small>
                    </div>
                </div>
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar Configuración</button>
                </div>
            </form>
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
                "info": "Mostrando _START_ a _END_ de _TOTAL_ Arqueos",
                "infoEmpty": "Mostrando 0 a 0 de 0 Arqueos",
                "infoFiltered": "(Filtrado de _MAX_ total Arqueos)",
                "infoPostFix": "",
                "thousands": ",",
                "lengthMenu": "Mostrar _MENU_ Arqueos",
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

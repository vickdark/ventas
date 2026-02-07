<?php
include ('../app/config.php');
include ('../layout/sesion.php');

include ('../layout/parte1.php');


include ('../app/controllers/proveedores/listado_de_proveedores.php');


?>


<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-12">
                    <h1 class="m-0"><b>Gestión de Proveedores</b> <i class="fas fa-truck-loading text-primary"></i></h1>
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
                            <h3 class="card-title">Proveedores Registrados</h3>
                            <div class="card-tools">
                                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal-create">
                                    <i class="fa fa-plus"></i> Nuevo Proveedor
                                </button>
                                <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
                            </div>
                        </div>

                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="example1" class="table table-bordered table-striped table-hover text-center align-middle">
                                    <thead class="bg-primary text-white">
                                    <tr>
                                        <th>Nro</th>
                                        <th>Proveedor</th>
                                        <th>Celular</th>
                                        <th>Empresa</th>
                                        <th>Email</th>
                                        <th>Dirección</th>
                                        <th>Acciones</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php
                                    $contador = 0;
                                    foreach ($proveedores_datos as $proveedores_dato){
                                        $id_proveedor = $proveedores_dato['id_proveedor'];
                                        $nombre_proveedor = $proveedores_dato['nombre_proveedor']; ?>
                                        <tr>
                                            <td><?php echo $contador = $contador + 1;?></td>
                                            <td class="text-left font-weight-bold"><?php echo $nombre_proveedor;?></td>
                                            <td>
                                                <a href="https://wa.me/591<?php echo $proveedores_dato['celular'];?>" target="_blank" class="btn btn-outline-success btn-sm px-3 shadow-sm" title="Contactar por WhatsApp">
                                                    <i class="fab fa-whatsapp"></i> <?php echo $proveedores_dato['celular'];?>
                                                </a>
                                            </td>
                                            <td class="text-uppercase small"><?php echo $proveedores_dato['empresa'];?></td>
                                            <td class="small"><?php echo $proveedores_dato['email'];?></td>
                                            <td class="small text-left"><?php echo $proveedores_dato['direccion'];?></td>
                                            <td>
                                                <div class="btn-group shadow-sm">
                                                    <button type="button" class="btn btn-success btn-sm" data-toggle="modal"
                                                            data-target="#modal-update<?php echo $id_proveedor;?>" title="Editar">
                                                        <i class="fa fa-pencil-alt"></i>
                                                    </button>
                                                    <button type="button" class="btn btn-danger btn-sm" data-toggle="modal"
                                                            data-target="#modal-delete<?php echo $id_proveedor;?>" title="Eliminar">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </div>

                                                <!-- modal para actualizar proveedor -->
                                                <div class="modal fade" id="modal-update<?php echo $id_proveedor;?>">
                                                    <div class="modal-dialog">
                                                        <div class="modal-content shadow-lg" style="border-radius: 15px;">
                                                            <div class="modal-header bg-success text-white">
                                                                <h4 class="modal-title"><i class="fas fa-edit"></i> Actualizar Proveedor</h4>
                                                                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                                                    <span aria-hidden="true">&times;</span>
                                                                </button>
                                                            </div>
                                                            <div class="modal-body text-left">
                                                                <div class="row">
                                                                    <div class="col-md-6">
                                                                        <div class="form-group">
                                                                            <label>Proveedor <b>*</b></label>
                                                                            <input type="text" id="nombre_proveedor<?php echo $id_proveedor;?>" value="<?php echo $nombre_proveedor;?>" class="form-control">
                                                                            <small class="text-danger" style="display: none" id="lbl_nombre<?php echo $id_proveedor;?>">* Requerido</small>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="form-group">
                                                                            <label>Celular <b>*</b></label>
                                                                            <input type="number" id="celular<?php echo $id_proveedor;?>" value="<?php echo $proveedores_dato['celular'];?>" class="form-control">
                                                                            <small class="text-danger" style="display: none" id="lbl_celular<?php echo $id_proveedor;?>">* Requerido</small>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-md-6">
                                                                        <div class="form-group">
                                                                            <label>Teléfono</label>
                                                                            <input type="number" id="telefono<?php echo $id_proveedor;?>" value="<?php echo $proveedores_dato['telefono'];?>" class="form-control">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="form-group">
                                                                            <label>Empresa <b>*</b></label>
                                                                            <input type="text" id="empresa<?php echo $id_proveedor;?>" value="<?php echo $proveedores_dato['empresa'];?>" class="form-control">
                                                                            <small class="text-danger" style="display: none" id="lbl_empresa<?php echo $id_proveedor;?>">* Requerido</small>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-md-12">
                                                                        <div class="form-group">
                                                                            <label>Email</label>
                                                                            <input type="email" id="email<?php echo $id_proveedor;?>" value="<?php echo $proveedores_dato['email'];?>" class="form-control">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-12">
                                                                        <div class="form-group">
                                                                            <label>Dirección <b>*</b></label>
                                                                            <textarea id="direccion<?php echo $id_proveedor;?>" rows="2" class="form-control"><?php echo $proveedores_dato['direccion'];?></textarea>
                                                                            <small class="text-danger" style="display: none" id="lbl_direccion<?php echo $id_proveedor;?>">* Requerido</small>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer justify-content-between">
                                                                <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                                                                <button type="button" class="btn btn-success px-4" id="btn_update<?php echo $id_proveedor;?>">Actualizar <i class="fas fa-check"></i></button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <script>
                                                    $('#btn_update<?php echo $id_proveedor;?>').click(function () {
                                                        var id_proveedor = '<?php echo $id_proveedor;?>';
                                                        var nombre_proveedor = $('#nombre_proveedor<?php echo $id_proveedor;?>').val();
                                                        var celular = $('#celular<?php echo $id_proveedor;?>').val();
                                                        var telefono = $('#telefono<?php echo $id_proveedor;?>').val();
                                                        var empresa = $('#empresa<?php echo $id_proveedor;?>').val();
                                                        var email = $('#email<?php echo $id_proveedor;?>').val();
                                                        var direccion = $('#direccion<?php echo $id_proveedor;?>').val();

                                                        if(nombre_proveedor == ""){
                                                            $('#nombre_proveedor<?php echo $id_proveedor;?>').focus();
                                                        } else if(celular == ""){
                                                            $('#celular<?php echo $id_proveedor;?>').focus();
                                                        } else if(empresa == ""){
                                                            $('#empresa<?php echo $id_proveedor;?>').focus();
                                                        } else if(direccion == ""){
                                                            $('#direccion<?php echo $id_proveedor;?>').focus();
                                                        } else {
                                                            var url = "../app/controllers/proveedores/update.php";
                                                            $.get(url,{id_proveedor:id_proveedor,nombre_proveedor:nombre_proveedor,celular:celular,telefono:telefono,empresa:empresa,email:email,direccion:direccion},function (datos) {
                                                                $('#respuesta').html(datos);
                                                            });
                                                        }
                                                    });
                                                </script>

                                                <!-- modal para borrar proveedor -->
                                                <div class="modal fade" id="modal-delete<?php echo $id_proveedor;?>">
                                                    <div class="modal-dialog">
                                                        <div class="modal-content shadow-lg" style="border-radius: 15px;">
                                                            <div class="modal-header bg-danger text-white">
                                                                <h4 class="modal-title"><i class="fas fa-exclamation-triangle"></i> Eliminar Proveedor</h4>
                                                                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                                                    <span aria-hidden="true">&times;</span>
                                                                </button>
                                                            </div>
                                                            <div class="modal-body text-left">
                                                                <div class="alert alert-warning">
                                                                    <h5><i class="icon fas fa-info"></i> Atención</h5>
                                                                    ¿Está seguro que desea eliminar al proveedor <b><?php echo $nombre_proveedor; ?></b> de la empresa <b><?php echo $proveedores_dato['empresa']; ?></b>? Esta acción no se puede deshacer.
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer justify-content-between">
                                                                <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                                                                <button type="button" class="btn btn-danger px-4" id="btn_delete<?php echo $id_proveedor;?>">Eliminar Permanentemente <i class="fas fa-trash-alt"></i></button>
                                                            </div>
                                                            <div id="respuesta_delete<?php echo $id_proveedor;?>"></div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <script>
                                                    $('#btn_delete<?php echo $id_proveedor;?>').click(function () {
                                                        var id_proveedor = '<?php echo $id_proveedor;?>';
                                                        var url2 = "../app/controllers/proveedores/delete.php";
                                                        $.get(url2,{id_proveedor:id_proveedor},function (datos) {
                                                            $('#respuesta_delete<?php echo $id_proveedor;?>').html(datos);
                                                        });
                                                    });
                                                </script>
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

<!-- modal para registrar proveedores -->
<div class="modal fade" id="modal-create">
    <div class="modal-dialog modal-lg">
        <div class="modal-content shadow-lg" style="border-radius: 15px;">
            <div class="modal-header bg-primary text-white">
                <h4 class="modal-title"><i class="fas fa-plus-circle"></i> Registro de Nuevo Proveedor</h4>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body text-left">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Nombre del Proveedor <b>*</b></label>
                            <input type="text" id="nombre_proveedor" class="form-control" placeholder="Ej: Juan Pérez">
                            <small class="text-danger" style="display: none" id="lbl_nombre">* Requerido</small>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Celular <b>*</b></label>
                            <input type="number" id="celular" class="form-control" placeholder="70000000">
                            <small class="text-danger" style="display: none" id="lbl_celular">* Requerido</small>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Teléfono</label>
                            <input type="number" id="telefono" class="form-control" placeholder="4000000">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Empresa <b>*</b></label>
                            <input type="text" id="empresa" class="form-control" placeholder="Nombre comercial">
                            <small class="text-danger" style="display: none" id="lbl_empresa">* Requerido</small>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" id="email" class="form-control" placeholder="proveedor@empresa.com">
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <label>Dirección <b>*</b></label>
                            <textarea id="direccion" rows="2" class="form-control" placeholder="Ubicación física"></textarea>
                            <small class="text-danger" style="display: none" id="lbl_direccion">* Requerido</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer justify-content-between">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary px-4" id="btn_create">Guardar Proveedor <i class="fas fa-save"></i></button>
            </div>
            <div id="respuesta"></div>
        </div>
    </div>
</div>

<?php include ('../layout/mensajes.php'); ?>
<?php include ('../layout/parte2.php'); ?>

<script>
    $('#btn_create').click(function () {
        var nombre_proveedor = $('#nombre_proveedor').val();
        var celular = $('#celular').val();
        var telefono = $('#telefono').val();
        var empresa = $('#empresa').val();
        var email = $('#email').val();
        var direccion = $('#direccion').val();

        if(nombre_proveedor == ""){
            $('#nombre_proveedor').focus();
            $('#lbl_nombre').css('display','block');
        } else if(celular == ""){
            $('#celular').focus();
            $('#lbl_celular').css('display','block');
        } else if(empresa == ""){
            $('#empresa').focus();
            $('#lbl_empresa').css('display','block');
        } else if(direccion == ""){
            $('#direccion').focus();
            $('#lbl_direccion').css('display','block');
        } else {
            var url = "../app/controllers/proveedores/create.php";
            $.get(url,{nombre_proveedor:nombre_proveedor,celular:celular,telefono:telefono,empresa:empresa,email:email,direccion:direccion},function (datos) {
                $('#respuesta').html(datos);
            });
        }
    });

    $(function () {
        $("#example1").DataTable({
            "pageLength": 10,
            "language": {
                "emptyTable": "No hay información",
                "info": "Mostrando _START_ a _END_ de _TOTAL_ Proveedores",
                "infoEmpty": "Mostrando 0 a 0 de 0 Proveedores",
                "infoFiltered": "(Filtrado de _MAX_ total Proveedores)",
                "infoPostFix": "",
                "thousands": ",",
                "lengthMenu": "Mostrar _MENU_ Proveedores",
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









<?php
include ('../app/config.php');
include ('../layout/sesion.php');

include ('../layout/parte1.php');


include ('../app/controllers/categorias/listado_de_categoria.php');


?>


<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-12">
                    <h1 class="m-0"><b>Gestión de Categorías</b> <i class="fas fa-tags text-primary"></i></h1>
                </div>
            </div>
        </div>
    </div>

    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-7">
                    <div class="card card-outline card-primary shadow-lg" style="border-radius: 10px;">
                        <div class="card-header">
                            <h3 class="card-title">Categorías Registradas</h3>
                            <div class="card-tools">
                                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal-create">
                                   <i class="fa fa-plus"></i> Nueva Categoría
                                </button>
                                <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
                            </div>
                        </div>

                        <div class="card-body">
                           <div class="table-responsive">
                               <table id="example1" class="table table-bordered table-striped table-hover text-center align-middle">
                                   <thead class="bg-primary text-white">
                                   <tr>
                                       <th width="50px">Nro</th>
                                       <th>NOMBRE DE LA CATEGORÍA</th>
                                       <th width="150px">ACCIONES</th>
                                   </tr>
                                   </thead>
                                   <tbody>
                                   <?php
                                   $contador = 0;
                                   foreach ($categorias_datos as $categorias_dato){
                                       $id_categoria = $categorias_dato['id_categoria'];
                                       $nombre_categoria = $categorias_dato['nombre_categoria']; ?>
                                       <tr>
                                           <td><?php echo $contador = $contador + 1;?></td>
                                           <td class="text-left font-weight-bold"><?php echo $nombre_categoria;?></td>
                                           <td>
                                               <div class="btn-group shadow-sm">
                                                   <button type="button" class="btn btn-success btn-sm" data-toggle="modal"
                                                           data-target="#modal-update<?php echo $id_categoria;?>" title="Editar">
                                                       <i class="fa fa-pencil-alt"></i> Editar
                                                   </button>
                                               </div>

                                               <!-- modal para actualizar categorias -->
                                               <div class="modal fade" id="modal-update<?php echo $id_categoria;?>">
                                                   <div class="modal-dialog">
                                                       <div class="modal-content shadow-lg" style="border-radius: 15px;">
                                                           <div class="modal-header bg-success text-white">
                                                               <h4 class="modal-title"><i class="fas fa-edit"></i> Actualizar Categoría</h4>
                                                               <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                                                   <span aria-hidden="true">&times;</span>
                                                               </button>
                                                           </div>
                                                           <div class="modal-body text-left">
                                                               <div class="form-group">
                                                                   <label>Nombre de la categoría</label>
                                                                   <input type="text" id="nombre_categoria<?php echo $id_categoria;?>" value="<?php echo $nombre_categoria; ?>" class="form-control" placeholder="Ej: Electrónicos">
                                                                   <small class="text-danger" style="display: none" id="lbl_update<?php echo $id_categoria;?>">* Este campo es requerido</small>
                                                               </div>
                                                           </div>
                                                           <div class="modal-footer justify-content-between">
                                                               <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                                                               <button type="button" class="btn btn-success px-4" id="btn_update<?php echo $id_categoria;?>">Actualizar <i class="fas fa-check"></i></button>
                                                           </div>
                                                       </div>
                                                   </div>
                                               </div>

                                               <script>
                                                   $('#btn_update<?php echo $id_categoria;?>').click(function () {
                                                       var nombre_categoria = $('#nombre_categoria<?php echo $id_categoria;?>').val();
                                                       var id_categoria = '<?php echo $id_categoria;?>';
                                                       if(nombre_categoria == ""){
                                                           $('#nombre_categoria<?php echo $id_categoria;?>').focus();
                                                           $('#lbl_update<?php echo $id_categoria;?>').css('display','block');
                                                       } else {
                                                           var url = "../app/controllers/categorias/update_de_categorias.php";
                                                           $.get(url,{nombre_categoria:nombre_categoria,id_categoria:id_categoria},function (datos) {
                                                               $('#respuesta_update<?php echo $id_categoria;?>').html(datos);
                                                           });
                                                       }
                                                   });
                                               </script>
                                               <div id="respuesta_update<?php echo $id_categoria;?>"></div>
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

<!-- modal para registrar categorias -->
<div class="modal fade" id="modal-create">
    <div class="modal-dialog">
        <div class="modal-content shadow-lg" style="border-radius: 15px;">
            <div class="modal-header bg-primary text-white">
                <h4 class="modal-title"><i class="fas fa-plus-circle"></i> Nueva Categoría</h4>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body text-left">
                <div class="form-group">
                    <label>Nombre de la categoría <b>*</b></label>
                    <input type="text" id="nombre_categoria" class="form-control" placeholder="Nombre descriptivo">
                    <small class="text-danger" style="display: none" id="lbl_create">* Este campo es requerido</small>
                </div>
            </div>
            <div class="modal-footer justify-content-between">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary px-4" id="btn_create">Guardar <i class="fas fa-save"></i></button>
            </div>
        </div>
    </div>
</div>

<?php include ('../layout/mensajes.php'); ?>
<?php include ('../layout/parte2.php'); ?>

<script>
    $('#btn_create').click(function () {
        var nombre_categoria = $('#nombre_categoria').val();
        if(nombre_categoria == ""){
            $('#nombre_categoria').focus();
            $('#lbl_create').css('display','block');
        } else {
            var url = "../app/controllers/categorias/registro_de_categorias.php";
            $.get(url,{nombre_categoria:nombre_categoria},function (datos) {
                $('#respuesta').html(datos);
            });
        }
    });
</script>
<div id="respuesta"></div>

<script>
    $(function () {
        $("#example1").DataTable({
            "pageLength": 10,
            "language": {
                "emptyTable": "No hay información",
                "info": "Mostrando _START_ a _END_ de _TOTAL_ Categorías",
                "infoEmpty": "Mostrando 0 a 0 de 0 Categorías",
                "infoFiltered": "(Filtrado de _MAX_ total Categorías)",
                "infoPostFix": "",
                "thousands": ",",
                "lengthMenu": "Mostrar _MENU_ Categorías",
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








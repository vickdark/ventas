<?php
include ('../app/config.php');
include ('../layout/sesion.php');

include ('../layout/parte1.php');

include ('../app/controllers/ventas/listado_de_ventas.php');
include ('../app/controllers/arqueo/listado_de_arqueos.php');

// Validar si la caja está abierta
$caja_abierta = false;
foreach ($arqueo_datos as $arqueo_dato) {
    if ($arqueo_dato['estatus'] == 'ABIERTO') {
        $caja_abierta = true;
        break;
    }
}

// Calcular totales por tipo de pago (solo PAGADO para créditos)
$sql_contado = "SELECT SUM(total_pagado) as total FROM tb_ventas WHERE tipo_pago = 'CONTADO'";
$query_contado = $pdo->prepare($sql_contado);
$query_contado->execute();
$total_contado = $query_contado->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

$sql_transferencia = "SELECT SUM(total_pagado) as total FROM tb_ventas WHERE tipo_pago = 'TRANSFERENCIA'";
$query_transferencia = $pdo->prepare($sql_transferencia);
$query_transferencia->execute();
$total_transferencia = $query_transferencia->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

$sql_credito = "SELECT SUM(total_pagado) as total FROM tb_ventas WHERE tipo_pago = 'CREDITO' AND estado_pago = 'PAGADO'";
$query_credito = $pdo->prepare($sql_credito);
$query_credito->execute();
$total_credito = $query_credito->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
?>


<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-12">
                    <h1 class="m-0"><b>Ventas Realizadas</b> <i class="fas fa-shopping-basket text-primary"></i></h1>
                </div>
            </div>
        </div>
    </div>

    <div class="content">
        <div class="container-fluid">
            <!-- Cards de Totales por Tipo de Pago -->
            <div class="row mb-3">
                <div class="col-lg-4 col-md-6">
                    <div class="small-box bg-success shadow-sm">
                        <div class="inner">
                            <h3>$ <?php echo number_format($total_contado, 2); ?></h3>
                            <p>Total Ventas CONTADO</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-money-bill-wave"></i>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="small-box bg-info shadow-sm">
                        <div class="inner">
                            <h3>$ <?php echo number_format($total_transferencia, 2); ?></h3>
                            <p>Total Ventas TRANSFERENCIA</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-exchange-alt"></i>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="small-box bg-warning shadow-sm">
                        <div class="inner">
                            <h3>$ <?php echo number_format($total_credito, 2); ?></h3>
                            <p>Total Ventas CRÉDITO (Pagadas)</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-credit-card"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="card card-outline card-primary shadow-lg" style="border-radius: 10px;">
                        <div class="card-header">
                            <h3 class="card-title">Historial de Ventas</h3>
                            <div class="card-tools">
                                <?php if($caja_abierta){ ?>
                                    <a href="create.php" class="btn btn-primary"><i class="fas fa-plus"></i> Realizar Nueva Venta</a>
                                <?php } else { ?>
                                    <a href="<?php echo $URL; ?>/caja/index.php" class="btn btn-secondary" title="Debe abrir la caja primero"><i class="fas fa-lock"></i> Realizar Nueva Venta (Caja Cerrada)</a>
                                <?php } ?>
                                <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
                            </div>
                        </div>

                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="example1" class="table table-hover table-striped table-bordered text-center">
                                    <thead class="bg-primary text-white">
                                    <tr>
                                        <th>Nro</th>
                                        <th>Nro de Venta</th>
                                        <th>Cliente</th>
                                        <th>Tipo Pago</th>
                                        <th>Estado</th>
                                        <th>Total Pagado</th>
                                        <th>Acciones</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php
                                    $contador = 0;
                                    foreach ($ventas_datos as $ventas_dato){
                                        $id_venta = $ventas_dato['id_venta']; ?>
                                        <tr>
                                            <td><?php echo $contador = $contador + 1;?></td>
                                            <td><span class="badge badge-secondary"><?php echo $ventas_dato['nro_venta'];?></span></td>
                                            <td class="text-left font-weight-bold"><?php echo $ventas_dato['nombre_cliente'];?></td>
                                            <td><?php echo $ventas_dato['tipo_pago'];?></td>
                                            <td>
                                                <?php if($ventas_dato['estado_pago'] == 'PENDIENTE') { ?>
                                                    <span class="badge badge-danger">PENDIENTE</span>
                                                <?php } else { ?>
                                                    <span class="badge badge-success">PAGADO</span>
                                                <?php } ?>
                                            </td>
                                            <td class="font-weight-bold text-success">
                                                $ <?php echo number_format($ventas_dato['total_pagado'], 2, ',', '.');?>
                                            </td>
                                            <td>
                                                <div class="btn-group shadow-sm">
                                                    <?php if($ventas_dato['estado_pago'] == 'PENDIENTE') { ?>
                                                        <button class="btn btn-success btn-sm btn-pagar-credito" data-id="<?php echo $id_venta; ?>" title="Registrar Pago"><i class="fas fa-money-bill-wave"></i></button>
                                                    <?php } ?>
                                                    <a href="show.php?id=<?php echo $id_venta; ?>" class="btn btn-info btn-sm" title="Ver detalle"><i class="fa fa-eye"></i></a>
                                                    <a href="factura.php?nro_venta=<?php echo $ventas_dato['nro_venta']; ?>&id_cliente=<?php echo $ventas_dato['id_cliente']; ?>" class="btn btn-primary btn-sm" target="_blank" title="Imprimir Comprobante"><i class="fa fa-print"></i></a>
                                                    <a href="delete.php?id=<?php echo $id_venta; ?>" class="btn btn-danger btn-sm" title="Eliminar"><i class="fa fa-trash"></i></a>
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
                "info": "Mostrando _START_ a _END_ de _TOTAL_ Ventas",
                "infoEmpty": "Mostrando 0 a 0 de 0 Ventas",
                "infoFiltered": "(Filtrado de _MAX_ total Ventas)",
                "infoPostFix": "",
                "thousands": ",",
                "lengthMenu": "Mostrar _MENU_ Ventas",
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
                    text: '<i class="fas fa-file-export"></i> Exportar',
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
                    text: '<i class="fas fa-columns"></i> Visibilidad',
                    className: 'btn btn-default btn-sm'
                }
            ],
        }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');

        // Registrar Pago de Crédito
        $(document).on('click', '.btn-pagar-credito', function() {
            var id_venta = $(this).data('id');
            Swal.fire({
                title: '¿Confirmar cobro?',
                text: "Se registrará que la venta ha sido pagada hoy.",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Sí, registrar pago'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.post('../app/controllers/ventas/actualizar_pago.php', {
                        id_venta: id_venta
                    }, function(response) {
                        if(response == "success") {
                            Swal.fire(
                                'Registrado!',
                                'El pago ha sido registrado.',
                                'success'
                            ).then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire(
                                'Error!',
                                'Hubo un problema al registrar el pago: ' + response,
                                'error'
                            );
                        }
                    });
                }
            })
        });
    });
</script>

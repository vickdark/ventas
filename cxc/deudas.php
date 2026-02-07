<?php
include ('../app/config.php');
include ('../layout/sesion.php');
include ('../layout/parte1.php');

$id_cliente = $_GET['id'];

// Get client info
$sql_cliente = "SELECT * FROM tb_clientes WHERE id_cliente = '$id_cliente'";
$query_cliente = $pdo->prepare($sql_cliente);
$query_cliente->execute();
$cliente = $query_cliente->fetch(PDO::FETCH_ASSOC);

// Get pending debts
$sql_deudas = "SELECT * FROM tb_ventas WHERE id_cliente = '$id_cliente' AND estado_pago = 'PENDIENTE'";
$query_deudas = $pdo->prepare($sql_deudas);
$query_deudas->execute();
$ventas_pendientes = $query_deudas->fetchAll(PDO::FETCH_ASSOC);

// Get abonos
$sql_abonos = "SELECT * FROM tb_abonos WHERE id_cliente = '$id_cliente' ORDER BY fyh_creacion DESC";
$query_abonos = $pdo->prepare($sql_abonos);
$query_abonos->execute();
$abonos_datos = $query_abonos->fetchAll(PDO::FETCH_ASSOC);

// Sumar abonos usando SQL para máxima precisión
$sql_suma_abonos = "SELECT SUM(CAST(monto AS DECIMAL(10,2))) as total FROM tb_abonos WHERE id_cliente = '$id_cliente'";
$query_suma = $pdo->prepare($sql_suma_abonos);
$query_suma->execute();
$dato_suma = $query_suma->fetch(PDO::FETCH_ASSOC);
$total_abonado = round(floatval($dato_suma['total'] ?? 0), 2);

// --- NUEVO ALGORITMO DE SALDOS (Basado en Abonos Vinculados) ---

// 1. Obtener el Pote General (Abonos sin vinculación a venta)
$sql_pot_gen = "SELECT SUM(CAST(monto AS DECIMAL(10,2))) as total FROM tb_abonos WHERE id_cliente = '$id_cliente' AND id_venta IS NULL";
$query_pot = $pdo->prepare($sql_pot_gen);
$query_pot->execute();
$res_pot = $query_pot->fetch(PDO::FETCH_ASSOC);
$pot_general = round(floatval($res_pot['total'] ?? 0), 2);

// 2. Obtener todas las ventas PENDIENTES de crédito
$sql_pend = "SELECT id_venta, total_pagado, nro_venta, fyh_creacion FROM tb_ventas 
             WHERE id_cliente = '$id_cliente' AND tipo_pago = 'CREDITO' AND estado_pago = 'PENDIENTE' 
             ORDER BY fyh_creacion ASC";
$query_pend = $pdo->prepare($sql_pend);
$query_pend->execute();
$ventas_pendientes_data = $query_pend->fetchAll(PDO::FETCH_ASSOC);

$ventas_con_detalle = [];
$total_saldo_global = 0;

foreach ($ventas_pendientes_data as $v) {
    $id_v = $v['id_venta'];
    $monto_v = round(floatval($v['total_pagado']), 2);

    // 3. Buscar abonos ya vinculados a esta venta específica (si existen parciales)
    $sql_ab_esp = "SELECT SUM(CAST(monto AS DECIMAL(10,2))) as total FROM tb_abonos WHERE id_venta = '$id_v'";
    $query_ab_esp = $pdo->prepare($sql_ab_esp);
    $query_ab_esp->execute();
    $res_ab_esp = $query_ab_esp->fetch(PDO::FETCH_ASSOC);
    $abono_especifico = round(floatval($res_ab_esp['total'] ?? 0), 2);

    $residual_necesario = round($monto_v - $abono_especifico, 2);
    $abono_del_pote = 0;

    if ($pot_general > 0 && $residual_necesario > 0) {
        if ($pot_general >= $residual_necesario) {
            $abono_del_pote = $residual_necesario;
            $pot_general = round($pot_general - $residual_necesario, 2);
        } else {
            $abono_del_pote = $pot_general;
            $pot_general = 0;
        }
    }

    $abono_total_aplicado = round($abono_especifico + $abono_del_pote, 2);
    $saldo_final_v = round($monto_v - $abono_total_aplicado, 2);

    $v['monto_v'] = $monto_v;
    $v['abono_aplicado'] = $abono_total_aplicado;
    $v['saldo_pendiente'] = $saldo_final_v;
    
    $ventas_con_detalle[] = $v;
    $total_saldo_global = round($total_saldo_global + $saldo_final_v, 2);
}
?>
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-12">
                    <h1 class="m-0">Detalle de Deudas: <b><?php echo $cliente['nombre_cliente']; ?></b></h1>
                    <a href="index.php" class="btn btn-secondary mt-2"><i class="fas fa-arrow-left"></i> Volver</a>
                </div>
            </div>
        </div>
    </div>

    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <!-- Resumen de Deuda -->
                <div class="col-md-4">
                    <div class="small-box bg-info shadow-sm">
                        <div class="inner">
                            <h3>$ <?php echo number_format($total_saldo_global, 2); ?></h3>
                            <p>Saldo Pendiente Real</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-wallet"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="small-box bg-success shadow-sm">
                        <div class="inner">
                            <h3>$ <?php echo number_format($total_abonado, 2); ?></h3>
                            <p>Total Abonado</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-hand-holding-usd"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                   <button class="btn btn-primary btn-block btn-lg shadow-sm" data-toggle="modal" data-target="#modal-registrar-abono">
                       <i class="fas fa-plus"></i> Registrar Nuevo Abono
                   </button>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="card card-outline card-danger">
                         <div class="card-header">
                             <h3 class="card-title">Listado de Ventas por Cobrar</h3>
                             <div class="card-tools">
                                 <button class="btn btn-success" id="btn_pagar_todo">
                                     <i class="fas fa-money-check-alt"></i> Pagar Todo
                                 </button>
                             </div>
                         </div>
                         <div class="card-body">
                             <table class="table table-bordered table-striped" id="tabla_deudas">
                                 <thead>
                                     <tr>
                                         <th>Nro Venta</th>
                                         <th>Fecha Venta</th>
                                         <th>Monto Original</th>
                                         <th>Abono Aplicado</th>
                                         <th>Saldo Pendiente</th>
                                         <th>Acción</th>
                                     </tr>
                                 </thead>
                                 <tbody>
                                     <?php 
                                     foreach($ventas_con_detalle as $v) {
                                         $monto_v = $v['monto_v'];
                                         $abono_consumido_por_esta_venta = $v['abono_aplicado'];
                                         $saldo_v = $v['saldo_pendiente'];
                                     ?>
                                     <tr>
                                         <td><?php echo $v['nro_venta']; ?></td>
                                         <td><?php echo formatearFecha($v['fyh_creacion']); ?></td>
                                         <td class="text-right">$ <?php echo number_format($monto_v, 2); ?></td>
                                         <td class="text-right text-success">$ - <?php echo number_format($abono_consumido_por_esta_venta, 2); ?></td>
                                         <td class="text-right font-weight-bold text-danger">$ <?php echo number_format($saldo_v, 2); ?></td>
                                         <td class="text-center">
                                             <button class="btn btn-sm btn-info btn-ver-detalle" data-nro="<?php echo $v['nro_venta']; ?>" title="Ver Detalle Venta">
                                                 <i class="fas fa-eye"></i>
                                             </button>
                                             <button class="btn btn-sm btn-success btn-pagar-individual" 
                                                     data-id="<?php echo $v['id_venta']; ?>" 
                                                     data-saldo="<?php echo $saldo_v; ?>">
                                                 <i class="fas fa-check"></i> Liquidar
                                             </button>
                                         </td>
                                     </tr>
                                     <?php } ?>
                                 </tbody>
                                 <tfoot>
                                     <tr>
                                         <th colspan="4" class="text-right">Total Deuda Acumulada:</th>
                                         <th class="text-right text-danger" style="background-color: #fce4e4;">$ <?php echo number_format($total_saldo_global, 2); ?></th>
                                         <th></th>
                                     </tr>
                                 </tfoot>
                             </table>
                         </div>
                    </div>

                    <!-- Listado de Abonos -->
                    <div class="card card-outline card-success shadow-lg" style="border-radius: 10px;">
                        <div class="card-header">
                            <h3 class="card-title">Historial de Abonos</h3>
                        </div>
                        <div class="card-body">
                            <table class="table table-sm table-striped">
                                <thead>
                                    <tr>
                                        <th>Fecha</th>
                                        <th>Monto</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($abonos_datos as $abono) { ?>
                                    <tr>
                                        <td><?php echo formatearFecha($abono['fyh_creacion']); ?></td>
                                        <td class="text-success font-weight-bold">$ <?php echo number_format($abono['monto'], 2); ?></td>
                                    </tr>
                                    <?php } ?>
                                    <?php if(empty($abonos_datos)) echo "<tr><td colspan='2' class='text-center'>No hay abonos registrados</td></tr>"; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- Modal Registrar Abono -->
<div class="modal fade" id="modal-registrar-abono">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h4 class="modal-title">Registrar Nuevo Abono</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label>Monto del Abono</label>
                    <input type="number" id="monto_abono" class="form-control" step="any" placeholder="Ingrese el monto...">
                </div>
            </div>
            <div class="modal-footer justify-content-between">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" id="btn_guardar_abono">Guardar Abono</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Detalle Venta -->
<div class="modal fade" id="modal-detalle-venta">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-info">
                <h4 class="modal-title">Detalle de la Venta Nro: <span id="nro_venta_modal"></span></h4>
                <button type="button" class="close" data-dismiss="true" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" id="contenido_detalle_venta">
                <!-- Cargado via AJAX -->
            </div>
            <div class="modal-footer justify-content-end">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<?php include ('../layout/parte2.php'); ?>

<script>
    $(function() {
        // Pagar Todo
        $('#btn_pagar_todo').click(function() {
            var id_cliente = '<?php echo $id_cliente; ?>';
            Swal.fire({
                title: '¿Pagar toda la deuda?',
                text: "Se marcarán todas las ventas pendientes como PAGADAS.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Sí, cobrar todo'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.post('../app/controllers/cxc/pagar_todo.php', {
                        id_cliente: id_cliente
                    }, function(response) {
                        if(response == "success") {
                            Swal.fire('¡Pagado!', 'La deuda ha sido saldada.', 'success').then(() => {
                                window.location.href = "index.php";
                            });
                        } else {
                            Swal.fire('Error', 'No se pudo procesar el pago.', 'error');
                        }
                    });
                }
            })
        });

        // Pagar Individual
        $('.btn-pagar-individual').click(function() {
            var id_venta = $(this).data('id');
            var saldo_cuota = $(this).data('saldo');
            
            Swal.fire({
                title: '¿Confirmar cobro?',
                text: "Se aplicará un abono de $" + saldo_cuota + " para liquidar esta venta.",
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Sí, cobrar'
            }).then((result) => {
                if(result.isConfirmed) {
                    $.post('../app/controllers/ventas/actualizar_pago.php', {
                        id_venta: id_venta,
                        monto_abono: saldo_cuota
                    }, function(response) {
                        if(response == "success") {
                            location.reload();
                        } else {
                            Swal.fire('Error', 'Error al actualizar', 'error');
                        }
                    });
                }
            });
        });

        // Guardar Abono
        $('#btn_guardar_abono').click(function() {
            var id_cliente = '<?php echo $id_cliente; ?>';
            var monto = $('#monto_abono').val();

            if(monto == "" || monto <= 0) {
                Swal.fire('Error', 'Debe ingresar un monto válido', 'error');
                return;
            }

            $.post('../app/controllers/cxc/registrar_abono.php', {
                id_cliente: id_cliente,
                monto: monto
            }, function(response) {
                if(response == "success") {
                    Swal.fire('¡Abono registrado!', 'El pago parcial se aplicó correctamente.', 'success').then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire('Error', 'No se pudo registrar el abono: ' + response, 'error');
                }
            });
        });

        // Ver Detalle Individual
        $('.btn-ver-detalle').click(function() {
            var nro_venta = $(this).data('nro');
            $('#nro_venta_modal').text(nro_venta);
            
            $.get('../app/controllers/ventas/detalle_venta_modal.php', {nro_venta: nro_venta}, function(data) {
                $('#contenido_detalle_venta').html(data);
                $('#modal-detalle-venta').modal('show');
            });
        });
    });
</script>

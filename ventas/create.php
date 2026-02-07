<?php
include ('../app/config.php');
include ('../layout/sesion.php');
include ('../app/controllers/arqueo/listado_de_arqueos.php');

// Validar si la caja está abierta (DEBE SER ANTES DE CUALQUIER SALIDA HTML)
$caja_abierta = false;
foreach ($arqueo_datos as $arqueo_dato) {
    if ($arqueo_dato['estatus'] == 'ABIERTO') {
        $caja_abierta = true;
        break;
    }
}

if (!$caja_abierta) {
    $_SESSION['mensaje'] = "Debe abrir la caja para realizar una venta.";
    $_SESSION['icono'] = "error";
    ?>
    <script>
        window.location.href = "<?php echo $URL; ?>/ventas/index.php";
    </script>
    <?php
    exit();
}

include ('../app/controllers/almacen/listado_de_productos.php');
include ('../app/controllers/clientes/listado_de_clientes.php');

include ('../layout/parte1.php'); ?>

<!-- Select2 -->
<link rel="stylesheet" href="<?php echo $URL;?>/public/templeates/AdminLTE-3.2.0/plugins/select2/css/select2.min.css">
<link rel="stylesheet" href="<?php echo $URL;?>/public/templeates/AdminLTE-3.2.0/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css">
<script src="<?php echo $URL;?>/public/templeates/AdminLTE-3.2.0/plugins/select2/js/select2.full.min.js"></script>

<style>
    /* AdminLTE Consistent Enhancements */
    .sticky-sidebar {
        position: sticky;
        top: 0;
        z-index: 10;
    }
    
    .total-amount-box {
        padding: 15px;
        border-radius: 5px;
        text-align: center;
    }

    @keyframes totalPop {
        0% { transform: scale(1); }
        50% { transform: scale(1.05); }
        100% { transform: scale(1); }
    }
    .total-pop { animation: totalPop 0.3s ease-out; }

    #respuesta_carrito::-webkit-scrollbar { width: 5px; }
    #respuesta_carrito::-webkit-scrollbar-thumb { background: #ccc; border-radius: 5px; }

    /* Tabla de productos optimizada */
    #tabla_productos {
        font-size: 0.9rem;
    }

    #tabla_productos thead th {
        position: sticky;
        top: 0;
        z-index: 10;
        background: #f8f9fa !important;
        border-bottom: 2px solid #dee2e6;
    }

    #tabla_productos tbody tr:hover {
        background-color: #f8f9fa;
        cursor: pointer;
    }

    #tabla_productos .btn-plus {
        min-width: 60px;
    }

    /* Animación de feedback para filas */
    @keyframes flashSuccess {
        0% { background-color: transparent; }
        50% { background-color: #d4edda; }
        100% { background-color: transparent; }
    }
    .flash-success {
        animation: flashSuccess 0.5s ease;
    }

    @media (max-width: 768px) {
        .hide-mobile { display: none; }
        .sticky-sidebar { position: relative; top: 0; }
    }
</style>

<?php
// Obtener el último número de venta
$nro_venta_contador = 0;
$sql_ventas = "SELECT * FROM tb_ventas";
$query_ventas = $pdo->prepare($sql_ventas);
$query_ventas->execute();
$ventas_datos = $query_ventas->fetchAll(PDO::FETCH_ASSOC);
foreach ($ventas_datos as $ventas_dato) {
    $nro_venta_contador = $nro_venta_contador + 1;
}
$nro_venta = $nro_venta_contador + 1;

?>

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-12">
                    <h1 class="m-0">Realizar una nueva venta (Nro: <?php echo $nro_venta; ?>)</h1>
                </div>
            </div>
        </div>
    </div>

    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <!-- COLUMNA IZQUIERDA: BÚSQUEDA DE PRODUCTOS -->
                <div class="col-lg-7">
                    <div class="card card-outline card-primary shadow-sm mb-4">
                        <div class="card-header">
                            <h3 class="card-title font-weight-bold"><i class="fas fa-box"></i> Listado de Productos</h3>
                        </div>
                        <div class="card-body p-2">
                            <!-- Buscador Rápido -->
                            <div class="input-group mb-2">
                                <input type="text" id="search_product" class="form-control" placeholder="Buscar producto (nombre, código)..." autofocus>
                                <div class="input-group-append">
                                    <span class="input-group-text bg-primary">
                                        <i class="fas fa-search text-white"></i>
                                    </span>
                                </div>
                            </div>

                            <!-- Tabla Optimizada para Ventas Rápidas -->
                            <div style="max-height: 550px; overflow-y: auto;">
                                <table class="table table-sm table-hover mb-0" id="tabla_productos">
                                    <thead class="bg-light sticky-top">
                                        <tr>
                                            <th width="35%">Producto</th>
                                            <th width="15%" class="text-center">Stock</th>
                                            <th width="20%" class="text-right">Precio</th>
                                            <th width="30%" class="text-center">Acción</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($productos_datos as $productos_dato) {
                                            $id_producto = $productos_dato['id_producto'];
                                            $stock = $productos_dato['stock'];
                                            $color = $stock > 10 ? 'success' : ($stock > 5 ? 'warning' : 'danger');
                                        ?>
                                            <tr class="producto-item" 
                                                data-nombre="<?php echo strtolower($productos_dato['nombre']); ?>" 
                                                data-codigo="<?php echo strtolower($productos_dato['codigo']); ?>">
                                                <td>
                                                    <strong><?php echo $productos_dato['nombre']; ?></strong>
                                                    <br><small class="text-muted"><?php echo $productos_dato['codigo']; ?></small>
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge badge-<?php echo $color; ?> badge-pill">
                                                        <?php echo $stock; ?>
                                                    </span>
                                                </td>
                                                <td class="text-right">
                                                    <strong class="text-primary" style="font-size: 1.1rem;">
                                                        $<?php echo number_format($productos_dato['precio_venta'], 0); ?>
                                                    </strong>
                                                </td>
                                                <td class="text-center">
                                                    <div class="btn-group btn-group-sm">
                                                        <button type="button" class="btn btn-danger btn-minus" data-id="<?php echo $id_producto; ?>">
                                                            <i class="fas fa-minus"></i>
                                                        </button>
                                                        <button type="button" class="btn btn-success btn-plus px-3" data-id="<?php echo $id_producto; ?>">
                                                            <i class="fas fa-plus"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- COLUMNA DERECHA: CARRITO Y FINALIZACIÓN -->
                <div class="col-lg-5">
                    <div class="sticky-sidebar">
                        
                        <!-- 1. Datos de Venta -->
                        <div class="card card-outline card-warning shadow-sm mb-3">
                            <div class="card-header pb-2">
                                <h3 class="card-title font-weight-bold"><i class="fas fa-user-tag"></i> Datos de la Venta</h3>
                                <div class="card-tools">
                                    <button id="btn_limpiar_carrito" class="btn btn-tool text-danger" title="Vaciar Carrito">
                                        <i class="fas fa-trash-alt"></i> Vaciar
                                    </button>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-12 mb-3">
                                        <label>Cliente</label>
                                        <select id="id_cliente" class="form-control select2" style="width: 100%;">
                                            <option value="">Buscar cliente...</option>
                                            <?php foreach ($clientes_datos as $clientes_dato) { ?>
                                                <option value="<?php echo $clientes_dato['id_cliente']; ?>">
                                                    <?php echo $clientes_dato['nombre_cliente'] . " (" . $clientes_dato['nit_ci_cliente'] . ")"; ?>
                                                </option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                    <div class="col-md-12">
                                        <label>Método de Pago</label>
                                        <div class="btn-group btn-group-toggle btn-block btn-group-sm" data-toggle="buttons">
                                            <label class="btn btn-outline-success active">
                                                <input type="radio" name="tipo_pago_radio" value="CONTADO" checked> CONTADO
                                            </label>
                                            <label class="btn btn-outline-info">
                                                <input type="radio" name="tipo_pago_radio" value="TRANSFERENCIA"> TRANSFERENCIA
                                            </label>
                                            <label class="btn btn-outline-warning">
                                                <input type="radio" name="tipo_pago_radio" value="CREDITO"> CRÉDITO
                                            </label>
                                        </div>
                                        <input type="hidden" id="tipo_pago" value="CONTADO">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- 2. Detalle del Carrito -->
                        <div class="card card-outline card-success shadow-sm mb-3">
                            <div class="card-header pb-2">
                                <h3 class="card-title font-weight-bold"><i class="fas fa-shopping-cart"></i> Carrito</h3>
                            </div>
                            <div class="card-body p-0">
                                <div id="wrapper_carrito" style="max-height: 250px; overflow-y: auto;">
                                    <div id="respuesta_carrito">
                                        <table class="table table-hover table-sm mb-0">
                                            <thead class="bg-light">
                                                <tr>
                                                    <th class="pl-2">Producto</th>
                                                    <th class="text-center">Cant</th>
                                                    <th class="text-right">Total</th>
                                                    <th class="text-center"></th>
                                                </tr>
                                            </thead>
                                            <tbody id="tabla_carrito">
                                                <!-- Cargado con JS -->
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer p-2 bg-white">
                                <div class="small-box bg-success mb-2 total-pop">
                                    <div class="inner p-2">
                                        <h4 class="mb-0 font-weight-bold">$ <span id="lbl_total">0.00</span></h4>
                                        <p class="mb-0 small">Total Neto a Pagar</p>
                                    </div>
                                    <div class="icon">
                                        <i class="fas fa-money-bill-wave"></i>
                                    </div>
                                    <input type="hidden" id="total_pagar" value="0">
                                </div>

                                <button id="btn_finalizar_venta" class="btn btn-success btn-block btn-lg shadow-sm font-weight-bold">
                                    <i class="fas fa-check-circle"></i> FINALIZAR VENTA
                                </button>
                            </div>
                        </div>
                    </div> <!-- /.sticky-sidebar -->
                </div> <!-- /.col-lg-5 -->
            </div> <!-- /.row -->
        </div> <!-- /.container-fluid -->
    </div> <!-- /.content -->
</div> <!-- /.content-wrapper -->

<?php include ('../layout/parte2.php'); ?>

<script>
    $(function () {
        // Búsqueda en tiempo real de productos
        $('#search_product').on('keyup', function(e) {
            var searchTerm = $(this).val().toLowerCase();
            var visibleItems = 0;
            var firstItem = null;
            
            $('.producto-item').each(function() {
                var nombre = $(this).data('nombre');
                var codigo = $(this).data('codigo');
                
                if (nombre.includes(searchTerm) || codigo.includes(searchTerm)) {
                    $(this).show();
                    if(visibleItems === 0) firstItem = $(this);
                    visibleItems++;
                } else {
                    $(this).hide();
                }
            });

            // Si presiona ENTER y hay un solo resultado, agregarlo de una vez
            if(e.key === 'Enter' && visibleItems > 0 && searchTerm !== "") {
                firstItem.find('.btn-plus').click();
                $(this).val("").trigger('keyup'); // Limpiar y resetear búsqueda
            }

            // ESC para limpiar búsqueda
            if(e.key === 'Escape') {
                $(this).val("").trigger('keyup');
            }
        });

        // Inicializar Select2
        $('.select2').select2({
            theme: 'bootstrap4',
            placeholder: 'Buscar cliente...'
        });

        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true
        });

        // Eventos Plus/Minus - Agregar/Quitar automáticamente del carrito
        $(document).on('click', '.btn-plus', function() {
            var id = $(this).data('id');
            var nro_venta = '<?php echo $nro_venta; ?>';
            var cantidad = 1; // Siempre agregar de 1 en 1

            // Feedback visual inmediato
            var row = $(this).closest('tr');
            row.addClass('flash-success');
            setTimeout(function() { row.removeClass('flash-success'); }, 500);

            $.post('../app/controllers/ventas/registrar_carrito.php', {
                id_producto: id,
                nro_venta: nro_venta,
                cantidad: cantidad
            }, function(response) {
                if(response == "success") {
                    cargarCarrito();
                    Toast.fire({
                        icon: 'success',
                        title: 'Agregado +1',
                        timer: 800 // Aún más rápido
                    });
                    $('#search_product').focus(); 
                } else {
                    Swal.fire('Error', 'Error al agregar: ' + response, 'error');
                }
            });
        });

        $(document).on('click', '.btn-minus', function() {
            var id = $(this).data('id');
            var nro_venta = '<?php echo $nro_venta; ?>';
            
            // Verificar si el producto está en el carrito
            $.post('../app/controllers/ventas/disminuir_carrito.php', {
                id_producto: id,
                nro_venta: nro_venta
            }, function(response) {
                if(response == "success") {
                    cargarCarrito();
                    Toast.fire({
                        icon: 'info',
                        title: 'Cantidad reducida (-1)'
                    });
                } else if(response == "removed") {
                    cargarCarrito();
                    Toast.fire({
                        icon: 'warning',
                        title: 'Producto eliminado del carrito'
                    });
                } else {
                    Toast.fire({
                        icon: 'error',
                        title: 'No hay productos para quitar'
                    });
                }
            });
        });

        // Cambio de método de pago (Radio buttons)
        $('input[name="tipo_pago_radio"]').change(function() {
            $('#tipo_pago').val($(this).val());
        });

        // Función para cargar el carrito
        function cargarCarrito() {
            var nro_venta = '<?php echo $nro_venta; ?>';
            $.get('../app/controllers/ventas/cargar_carrito.php', {nro_venta: nro_venta}, function(data) {
                $('#tabla_carrito').html(data);
                actualizarTotal();
            });
        }

        function actualizarTotal() {
            var total = 0;
            $('.subtotal_fila').each(function() {
                total += parseFloat($(this).text());
            });
            $('#total_pagar').val(total);
            const formatted = total.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            const label = $('#lbl_total');
            
            if(label.text() !== formatted) {
                label.text(formatted).parent().addClass('total-pop');
                setTimeout(() => label.parent().removeClass('total-pop'), 400);
            }
        }

        // Limpiar Carrito
        $('#btn_limpiar_carrito').click(function() {
            Swal.fire({
                title: '¿Vaciar el carrito?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Sí, vaciar'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.post('../app/controllers/ventas/limpiar_carrito.php', {nro_venta: '<?php echo $nro_venta; ?>'}, function() {
                        cargarCarrito();
                    });
                }
            });
        });

        // Shortcuts
        $(document).keydown(function(e) {
            // Alt + F o Ctrl + Enter para finalizar
            if ((e.altKey && e.key === 'f') || (e.ctrlKey && e.key === 'Enter')) { 
                e.preventDefault();
                $('#btn_finalizar_venta').click();
            }
            if (e.key === 'F2') { // F2 para enfocar buscador
                e.preventDefault();
                $('#search_product').focus();
            }
            if (e.key === 'F4') { // F4 para enfocar cliente
                e.preventDefault();
                $('#id_cliente').select2('open');
            }
        });

        cargarCarrito();

        // Eliminar del carrito
        $(document).on('click', '.btn-borrar-item', function() {
            var id_carrito = $(this).data('id');
            $.post('../app/controllers/ventas/borrar_carrito.php', {id_carrito: id_carrito}, function(response) {
                if(response == "success") {
                    cargarCarrito();
                }
            });
        });

        // Finalizar Venta
        // Finalizar Venta
        $('#btn_finalizar_venta').click(function() {
            var nro_venta = '<?php echo $nro_venta; ?>';
            var id_cliente = $('#id_cliente').val();
            var total_pagado = $('#total_pagar').val();
            var tipo_pago = $('#tipo_pago').val();

            if(id_cliente == "") {
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'Debe seleccionar un cliente',
                });
                return;
            }

            if(total_pagado == "0") {
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'El carrito está vacío',
                });
                return;
            }

            Swal.fire({
                title: '¿Realizar venta?',
                text: "Se procesará la venta por monto de $" + total_pagado,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Sí, finalizar venta'
            }).then((result) => {
                if (result.isConfirmed) {
                    var btn = $('#btn_finalizar_venta');
                    btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> PROCESANDO...');
                    
                    $.post('../app/controllers/ventas/registro_de_ventas.php', {
                        nro_venta: nro_venta,
                        id_cliente: id_cliente,
                        total_pagado: total_pagado,
                        tipo_pago: tipo_pago
                    }, function(response) {
                        if(response == "success") {
                            Swal.fire({
                                title: 'Venta realizada!',
                                text: 'Se generará el comprobante.',
                                icon: 'success',
                                timer: 2000,
                                showConfirmButton: false
                            }).then(() => {
                                var url_factura = 'factura.php?nro_venta='+nro_venta+'&id_cliente='+id_cliente;
                                window.open(url_factura, '_blank');
                                location.href = "index.php";
                            });
                        } else {
                            btn.prop('disabled', false).html('<i class="fas fa-check-circle mr-2"></i> Procesar Venta');
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'Error al finalizar venta: ' + response,
                            });
                        }
                    });
                }
            });
        });

        // Autofocus search
        setTimeout(function() {
            $('input[type="search"]').focus();
        }, 500);
    });
</script>

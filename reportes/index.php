<?php
include('../app/config.php');
include('../layout/sesion.php');
include('../layout/parte1.php');

// Consultas para los Reportes
// 1. TOP PRODUCTOS MÁS VENDIDOS
$sql_top_productos = "SELECT al.nombre, SUM(car.cantidad) as total_vendido 
                       FROM tb_carrito car 
                       INNER JOIN tb_almacen al ON car.id_producto = al.id_producto 
                       GROUP BY car.id_producto 
                       ORDER BY total_vendido DESC LIMIT 5";
$query_top_productos = $pdo->prepare($sql_top_productos);
$query_top_productos->execute();
$top_productos = $query_top_productos->fetchAll(PDO::FETCH_ASSOC);

// 2. VENTAS SEMANALES (Últimos 7 días)
$sql_ventas_semana = "SELECT DATE(fyh_creacion) as fecha, SUM(total_pagado) as total 
                       FROM tb_ventas 
                       WHERE fyh_creacion >= DATE_SUB(NOW(), INTERVAL 7 DAY) 
                       GROUP BY DATE(fyh_creacion) 
                       ORDER BY fecha ASC";
$query_ventas_semana = $pdo->prepare($sql_ventas_semana);
$query_ventas_semana->execute();
$ventas_semana = $query_ventas_semana->fetchAll(PDO::FETCH_ASSOC);

// 3. COMPARATIVA MONTO INICIAL VS FINAL (Caja)
$sql_caja = "SELECT fecha_apertura, monto_inicial, monto_final 
             FROM tb_arqueo_caja 
             ORDER BY id_arqueo DESC LIMIT 10";
$query_caja = $pdo->prepare($sql_caja);
$query_caja->execute();
$datos_caja = $query_caja->fetchAll(PDO::FETCH_ASSOC);

// 4. CATEGORÍAS CON MÁS PRODUCTOS
$sql_cat_productos = "SELECT cat.nombre_categoria, COUNT(al.id_producto) as total 
                       FROM tb_categorias cat 
                       LEFT JOIN tb_almacen al ON cat.id_categoria = al.id_categoria 
                       GROUP BY cat.id_categoria";
$query_cat_productos = $pdo->prepare($sql_cat_productos);
$query_cat_productos->execute();
$cat_productos = $query_cat_productos->fetchAll(PDO::FETCH_ASSOC);

// 5. INGRESOS DIARIOS, MENSUALES Y ANUALES
$sql_diario = "SELECT SUM(total_pagado) as total FROM tb_ventas WHERE DATE(fyh_creacion) = CURDATE()";
$query_diario = $pdo->prepare($sql_diario);
$query_diario->execute();
$ingreso_diario = $query_diario->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

$sql_mensual = "SELECT SUM(total_pagado) as total FROM tb_ventas WHERE MONTH(fyh_creacion) = MONTH(CURDATE()) AND YEAR(fyh_creacion) = YEAR(CURDATE())";
$query_mensual = $pdo->prepare($sql_mensual);
$query_mensual->execute();
$ingreso_mensual = $query_mensual->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

$sql_anual = "SELECT SUM(total_pagado) as total FROM tb_ventas WHERE YEAR(fyh_creacion) = YEAR(CURDATE())";
$query_anual = $pdo->prepare($sql_anual);
$query_anual->execute();
$ingreso_anual = $query_anual->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

// 6. DEUDAS / CRÉDITOS PENDIENTES
// Suma de todas las ventas tipo CRÉDITO que NO están pagadas aún
$sql_total_creditos = "SELECT SUM(CAST(total_pagado AS DECIMAL(10,2))) as total 
                       FROM tb_ventas 
                       WHERE tipo_pago = 'CREDITO' AND estado_pago != 'PAGADO'";
$query_total_creditos = $pdo->prepare($sql_total_creditos);
$query_total_creditos->execute();
$total_creditos = $query_total_creditos->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

// Suma de los abonos que pertenecen a esas ventas pendientes
$sql_total_abonos = "SELECT SUM(monto) as total 
                     FROM tb_abonos 
                     WHERE id_venta IN (SELECT id_venta FROM tb_ventas WHERE tipo_pago = 'CREDITO' AND estado_pago != 'PAGADO')";
$query_total_abonos = $pdo->prepare($sql_total_abonos);
$query_total_abonos->execute();
$total_abonos = $query_total_abonos->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

$deuda_total_clientes = $total_creditos - $total_abonos;

// Cantidad de facturas a crédito pendientes de pago total
$sql_count_creditos = "SELECT COUNT(*) as total FROM tb_ventas WHERE tipo_pago = 'CREDITO' AND estado_pago != 'PAGADO'";
$query_count_creditos = $pdo->prepare($sql_count_creditos);
$query_count_creditos->execute();
$cantidad_creditos_pendientes = $query_count_creditos->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

// 7. BALANCE MENSUAL (INGRESOS VS EGRESOS) - Año Actual
$sql_balance_mensual = "
    SELECT 
        meses.mes,
        COALESCE(ventas.total_ventas, 0) as ingresos,
        COALESCE(compras.total_compras, 0) as egresos
    FROM (
        SELECT 1 AS mes UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION 
        SELECT 5 UNION SELECT 6 UNION SELECT 7 UNION SELECT 8 UNION 
        SELECT 9 UNION SELECT 10 UNION SELECT 11 UNION SELECT 12
    ) AS meses
    LEFT JOIN (
        SELECT MONTH(fyh_creacion) as mes, SUM(total_pagado) as total_ventas 
        FROM tb_ventas WHERE YEAR(fyh_creacion) = YEAR(CURDATE()) GROUP BY MONTH(fyh_creacion)
    ) AS ventas ON meses.mes = ventas.mes
    LEFT JOIN (
        SELECT MONTH(fecha_compra) as mes, SUM(CAST(precio_compra AS DECIMAL(10,2)) * cantidad) as total_compras 
        FROM tb_compras WHERE YEAR(fecha_compra) = YEAR(CURDATE()) GROUP BY MONTH(fecha_compra)
    ) AS compras ON meses.mes = compras.mes
    ORDER BY meses.mes ASC";
$query_balance = $pdo->prepare($sql_balance_mensual);
$query_balance->execute();
$balance_mensual = $query_balance->fetchAll(PDO::FETCH_ASSOC);

// 8. DISTRIBUCIÓN POR MÉTODOS DE PAGO (Ventas)
$sql_metodos = "SELECT tipo_pago, COUNT(*) as cantidad, SUM(CAST(total_pagado AS DECIMAL(10,2))) as total 
                FROM tb_ventas 
                GROUP BY tipo_pago";
$query_metodos = $pdo->prepare($sql_metodos);
$query_metodos->execute();
$metodos_pago = $query_metodos->fetchAll(PDO::FETCH_ASSOC);


// 9. VALOR TOTAL DEL INVENTARIO (Inversión en Almacén)
$sql_valor_inv = "SELECT SUM(CAST(precio_compra AS DECIMAL(10,2)) * stock) as inversion FROM tb_almacen";
$query_valor_inv = $pdo->prepare($sql_valor_inv);
$query_valor_inv->execute();
$valor_inversion = $query_valor_inv->fetch(PDO::FETCH_ASSOC)['inversion'] ?? 0;



?>

<div class="content-wrapper bg-light">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-3 align-items-center">
                <div class="col-sm-6">
                    <h1 class="m-0 font-weight-bold"><i class="fas fa-chart-pie text-primary mr-2"></i>Reportes Estadísticos</h1>
                    <p class="text-muted small">Visualización periódica del rendimiento del negocio.</p>
                </div>
                <div class="col-sm-6 text-right">
                    <div class="btn-group">
                        <button type="button" class="btn btn-success shadow-sm rounded-pill px-4" id="exportExcel">
                            <i class="fas fa-file-excel mr-2"></i> Exportar a Excel
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="content pb-2">
        <div class="container-fluid">
            <!-- Tarjetas de Ingresos -->
            <div class="row mb-4">
                <div class="col-lg-4 col-md-6 mb-3">
                    <div class="card bg-gradient-success border-0 shadow-sm" style="border-radius: 15px;">
                        <div class="card-body p-4 text-white">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="text-uppercase small font-weight-bold mb-1 opacity-75">Ingresos de Hoy</p>
                                    <h2 class="font-weight-bold mb-0">$ <?php echo number_format($ingreso_diario, 2); ?></h2>
                                </div>
                                <div class="bg-white-20 p-3 rounded-circle" style="background: rgba(255,255,255,0.2);">
                                    <i class="fas fa-calendar-day fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-3">
                    <div class="card bg-gradient-primary border-0 shadow-sm" style="border-radius: 15px;">
                        <div class="card-body p-4 text-white">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="text-uppercase small font-weight-bold mb-1 opacity-75">Ingresos del Mes</p>
                                    <h2 class="font-weight-bold mb-0">$ <?php echo number_format($ingreso_mensual, 2); ?></h2>
                                </div>
                                <div class="bg-white-20 p-3 rounded-circle" style="background: rgba(255,255,255,0.2);">
                                    <i class="fas fa-calendar-alt fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-12 mb-3">
                    <div class="card bg-gradient-navy border-0 shadow-sm" style="border-radius: 15px;">
                        <div class="card-body p-4 text-white">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="text-uppercase small font-weight-bold mb-1 opacity-75">Ingresos del Año</p>
                                    <h2 class="font-weight-bold mb-0">$ <?php echo number_format($ingreso_anual, 2); ?></h2>
                                </div>
                                <div class="bg-white-20 p-3 rounded-circle" style="background: rgba(255,255,255,0.2);">
                                    <i class="fas fa-chart-line fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tarjetas de Deudas y Créditos -->
            <div class="row mb-4">
                <div class="col-lg-6 col-md-6 mb-3">
                    <div class="card bg-gradient-danger border-0 shadow-sm" style="border-radius: 15px;">
                        <div class="card-body p-4 text-white">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="text-uppercase small font-weight-bold mb-1 opacity-75">Cartera por Cobrar (Deuda Total)</p>
                                    <h2 class="font-weight-bold mb-0">$ <?php echo number_format($deuda_total_clientes, 2); ?></h2>
                                </div>
                                <div class="bg-white-20 p-3 rounded-circle" style="background: rgba(255,255,255,0.2);">
                                    <i class="fas fa-hand-holding-usd fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 mb-3">
                    <div class="card bg-gradient-orange border-0 shadow-sm" style="border-radius: 15px; background: linear-gradient(135deg, #f97316 0%, #fb923c 100%) !important;">
                        <div class="card-body p-4 text-white">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="text-uppercase small font-weight-bold mb-1 opacity-75">Facturas a Crédito Pendientes</p>
                                    <h2 class="font-weight-bold mb-0"><?php echo $cantidad_creditos_pendientes; ?> <small class="font-weight-normal" style="font-size: 1rem;">Documentos</small></h2>
                                </div>
                                <div class="bg-white-20 p-3 rounded-circle" style="background: rgba(255,255,255,0.2);">
                                    <i class="fas fa-file-invoice-dollar fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Seccion Contable: Inversion y Metodos -->
            <div class="row mb-4">
                <div class="col-lg-12">
                    <div class="card border-0 shadow-sm" style="border-radius: 15px; background: linear-gradient(135deg, #64748b 0%, #475569 100%);">
                        <div class="card-body p-4 text-white">
                            <div class="row align-items-center">
                                <div class="col-md-9">
                                    <p class="text-uppercase small font-weight-bold mb-1 opacity-75">Inversión Total en Almacén (Costo de Inventario)</p>
                                    <h2 class="font-weight-bold mb-0 text-white">$ <?php echo number_format($valor_inversion, 2); ?></h2>
                                    <small class="opacity-75">Basado en precio de compra * stock actual de todos los productos.</small>
                                </div>
                                <div class="col-md-3 text-right opacity-50">
                                    <i class="fas fa-warehouse fa-4x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Gráfico New: Balance Mensual (Ingresos vs Egresos) -->
                <div class="col-md-8 mb-4">
                    <div class="card border-0 shadow-sm h-100" style="border-radius: 20px;">
                        <div class="card-header bg-transparent border-0 pt-4 px-4">
                            <h5 class="card-title font-weight-bold text-dark"><i class="fas fa-balance-scale text-primary mr-2"></i>Balance Financiero Anual (Ingresos vs Compras)</h5>
                        </div>
                        <div class="card-body px-4 pb-4">
                            <canvas id="balanceChart" style="min-height: 300px; height: 300px; max-height: 300px; max-width: 100%;"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Gráfico New: Métodos de Pago -->
                <div class="col-md-4 mb-4">
                    <div class="card border-0 shadow-sm h-100" style="border-radius: 20px;">
                        <div class="card-header bg-transparent border-0 pt-4 px-4">
                            <h5 class="card-title font-weight-bold text-dark"><i class="fas fa-wallet text-warning mr-2"></i>Métodos de Pago</h5>
                        </div>
                        <div class="card-body px-4 pb-4">
                            <canvas id="metodosChart" style="min-height: 300px; height: 300px; max-height: 300px; max-width: 100%;"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Gráfico 1: Ventas Semanales -->
                <div class="col-md-6 mb-4">
                    <div class="card border-0 shadow-sm h-100" style="border-radius: 20px;">
                        <div class="card-header bg-transparent border-0 pt-4 px-4">
                            <h5 class="card-title font-weight-bold text-dark"><i class="fas fa-money-bill-wave text-success mr-2"></i>Ingresos Semanales</h5>
                        </div>
                        <div class="card-body px-4 pb-4">
                            <canvas id="ventasChart" style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Gráfico 2: Top Productos -->
                <div class="col-md-6 mb-4">
                    <div class="card border-0 shadow-sm h-100" style="border-radius: 20px;">
                        <div class="card-header bg-transparent border-0 pt-4 px-4">
                            <h5 class="card-title font-weight-bold text-dark"><i class="fas fa-star text-warning mr-2"></i>Top 5 Productos Más Vendidos</h5>
                        </div>
                        <div class="card-body px-4 pb-4">
                            <canvas id="productosChart" style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Gráfico 3: Arqueo de Caja (Monto Inicial vs Final) -->
                <div class="col-md-6 mb-4">
                    <div class="card border-0 shadow-sm h-100" style="border-radius: 20px;">
                        <div class="card-header bg-transparent border-0 pt-4 px-4">
                            <h5 class="card-title font-weight-bold text-dark"><i class="fas fa-cash-register text-info mr-2"></i>Desempeño de Caja (Últimos 10 Arqueos)</h5>
                        </div>
                        <div class="card-body px-4 pb-4">
                            <canvas id="cajaChart" style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Gráfico 4: Distribución por Categorías -->
                <div class="col-md-6 mb-4">
                    <div class="card border-0 shadow-sm h-100" style="border-radius: 20px;">
                        <div class="card-header bg-transparent border-0 pt-4 px-4">
                            <h5 class="card-title font-weight-bold text-dark"><i class="fas fa-tags text-indigo mr-2"></i>Stock por Categoría</h5>
                        </div>
                        <div class="card-body px-4 pb-4">
                            <canvas id="categoriaChart" style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- JS para Chart.js y Exportacion -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>

<script>
    // 1. DATA PREP - VENTAS SEMANALES
    const labelsVentas = <?php echo json_encode(array_column($ventas_semana, 'fecha')); ?>;
    const dataVentas = <?php echo json_encode(array_column($ventas_semana, 'total')); ?>;

    new Chart(document.getElementById('ventasChart'), {
        type: 'line',
        data: {
            labels: labelsVentas,
            datasets: [{
                label: 'Ingresos ($)',
                data: dataVentas,
                borderColor: '#28a745',
                backgroundColor: 'rgba(40, 167, 69, 0.1)',
                fill: true,
                tension: 0.4,
                pointRadius: 5,
                pointBackgroundColor: '#28a745'
            }]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });

    // 2. DATA PREP - TOP PRODUCTOS
    const labelsProd = <?php echo json_encode(array_column($top_productos, 'nombre')); ?>;
    const dataProd = <?php echo json_encode(array_column($top_productos, 'total_vendido')); ?>;

    new Chart(document.getElementById('productosChart'), {
        type: 'bar',
        data: {
            labels: labelsProd,
            datasets: [{
                label: 'Unidades Vendidas',
                data: dataProd,
                backgroundColor: ['#6366f1', '#a855f7', '#ec4899', '#f43f5e', '#f97316'],
                borderRadius: 8
            }]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });

    // 3. DATA PREP - CAJA
    const labelsCaja = <?php echo json_encode(array_map(function($f){ return date('d/m', strtotime($f['fecha_apertura'])); }, $datos_caja)); ?>;
    const dataInicial = <?php echo json_encode(array_column($datos_caja, 'monto_inicial')); ?>;
    const dataFinal = <?php echo json_encode(array_column($datos_caja, 'monto_final')); ?>;

    new Chart(document.getElementById('cajaChart'), {
        type: 'bar',
        data: {
            labels: labelsCaja,
            datasets: [
                { label: 'M. Inicial', data: dataInicial, backgroundColor: '#cbd5e1' },
                { label: 'M. Final', data: dataFinal, backgroundColor: '#3b82f6' }
            ]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });

    // 4. DATA PREP - CATEGORIAS
    const labelsCat = <?php echo json_encode(array_column($cat_productos, 'nombre_categoria')); ?>;
    const dataCat = <?php echo json_encode(array_column($cat_productos, 'total')); ?>;

    new Chart(document.getElementById('categoriaChart'), {
        type: 'doughnut',
        data: {
            labels: labelsCat,
            datasets: [{
                data: dataCat,
                backgroundColor: ['#3b82f6', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6', '#06b6d4']
            }]
        },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'right' } } }
    });

    // 5. BALANCE MENSUAL (INGRESOS VS EGRESOS)
    const labelsBalance = ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'];
    const dataIngresos = <?php echo json_encode(array_column($balance_mensual, 'ingresos')); ?>;
    const dataEgresos = <?php echo json_encode(array_column($balance_mensual, 'egresos')); ?>;

    new Chart(document.getElementById('balanceChart'), {
        type: 'bar',
        data: {
            labels: labelsBalance,
            datasets: [
                { label: 'Ingresos ($)', data: dataIngresos, backgroundColor: '#3b82f6', borderRadius: 5 },
                { label: 'Egresos (Compras) ($)', data: dataEgresos, backgroundColor: '#f43f5e', borderRadius: 5 }
            ]
        },
        options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true } } }
    });

    // 6. MÉTODOS DE PAGO
    const labelsMetodos = <?php echo json_encode(array_column($metodos_pago, 'tipo_pago')); ?>;
    const dataMetodos = <?php echo json_encode(array_column($metodos_pago, 'total')); ?>;

    new Chart(document.getElementById('metodosChart'), {
        type: 'doughnut',
        data: {
            labels: labelsMetodos,
            datasets: [{
                data: dataMetodos,
                backgroundColor: ['#10b981', '#3b82f6', '#f59e0b'] // Verde (CONTADO), Azul (TRANSFERENCIA), Naranja (CREDITO)
            }]
        },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } } }
    });

    // EXPORTAR A EXCEL
    document.getElementById('exportExcel').addEventListener('click', function() {
        let data = [
            ["REPORTE RESUMEN DEL SISTEMA"],
            ["Generado el:", new Date().toLocaleString()],
            [],
            ["RESUMEN FINANCIERO"],
            ["Concepto", "Monto"],
            ["Ingresos de Hoy", "$ <?php echo number_format($ingreso_diario, 2); ?>"],
            ["Ingresos del Mes", "$ <?php echo number_format($ingreso_mensual, 2); ?>"],
            ["Ingresos del Año", "$ <?php echo number_format($ingreso_anual, 2); ?>"],
            ["Cartera por Cobrar", "$ <?php echo number_format($deuda_total_clientes, 2); ?>"],
            ["Créditos Pendientes", "<?php echo $cantidad_creditos_pendientes; ?>"],
            ["Inversión Total en Almacén", "$ <?php echo number_format($valor_inversion, 2); ?>"],
            [],
            ["TOP PRODUCTOS"],
            ["Nombre", "Total Vendido"]
        ];

        // Agregar Top Productos
        const topProd = <?php echo json_encode(array_map(function($p){ return [$p['nombre'], $p['total_vendido']]; }, $top_productos)); ?>;
        topProd.forEach(row => data.push(row));

        data.push([]);
        data.push(["VENTAS SEMANALES"]);
        data.push(["Fecha", "Monto Total"]);

        // Agregar Ventas Semanales
        const ventasSem = <?php echo json_encode(array_map(function($v){ return [$v['fecha'], $v['total']]; }, $ventas_semana)); ?>;
        ventasSem.forEach(row => data.push(row));

        const ws = XLSX.utils.aoa_to_sheet(data);

        const wb = XLSX.utils.book_new();
        XLSX.utils.book_append_sheet(wb, ws, "Reportes");
        XLSX.writeFile(wb, "Reporte_Ventas_Caja.xlsx");
    });
</script>

<?php include('../layout/parte2.php'); ?>

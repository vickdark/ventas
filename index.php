<?php
include ('app/config.php');
include ('layout/sesion.php');

include ('layout/parte1.php');
include ('app/controllers/usuarios/listado_de_usuarios.php');
include ('app/controllers/roles/listado_de_roles.php');
include ('app/controllers/categorias/listado_de_categoria.php');
include ('app/controllers/almacen/listado_de_productos.php');
include ('app/controllers/proveedores/listado_de_proveedores.php');
include ('app/controllers/ventas/listado_de_ventas.php');
include ('app/controllers/clientes/listado_de_clientes.php');
include ('app/controllers/arqueo/listado_de_arqueos.php');
?>

<style>
    .kpi-card {
        border-radius: 24px;
        border: none;
        transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        position: relative;
        overflow: hidden;
        z-index: 1;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    
    .kpi-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.12) !important;
    }

    /* Gradients for KPI Cards */
    .kpi-usuarios { background: linear-gradient(135deg, #6366f1 0%, #4338ca 100%) !important; color: white !important; }
    .kpi-productos { background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%) !important; color: white !important; }
    .kpi-ventas { background: linear-gradient(135deg, #10b981 0%, #047857 100%) !important; color: white !important; }
    .kpi-caja { background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%) !important; color: white !important; }
    .kpi-clientes { background: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%) !important; color: white !important; }
    .kpi-proveedores { background: linear-gradient(135deg, #475569 0%, #1e293b 100%) !important; color: white !important; }
    .kpi-cxc { background: linear-gradient(135deg, #818cf8 0%, #4f46e5 100%) !important; color: white !important; }
    .kpi-roles { background: linear-gradient(135deg, #2dd4bf 0%, #0d9488 100%) !important; color: white !important; }

    .kpi-card .inner {
        padding: 2rem !important;
        position: relative;
        z-index: 2;
    }
    .kpi-card .icon {
        position: absolute;
        right: 20px;
        top: 40px;
        font-size: 5rem;
        opacity: 0.12;
        transition: all 0.4s ease;
        z-index: 1;
    }
    .kpi-card:hover .icon {
        transform: scale(1.15) rotate(-5deg);
        opacity: 0.22;
    }
    .kpi-card .small-box-footer {
        background: rgba(255,255,255,0.1) !important;
        border-top: 1px solid rgba(255,255,255,0.1);
        padding: 12px 0;
        text-transform: uppercase;
        font-size: 0.7rem;
        letter-spacing: 1.5px;
        font-weight: 800;
        color: rgba(255,255,255,0.9) !important;
        transition: all 0.3s ease;
    }
    .kpi-card:hover .small-box-footer {
        background: rgba(255,255,255,0.2) !important;
        color: #fff !important;
    }
    
    .welcome-banner {
        background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
        border-radius: 30px;
        position: relative;
        overflow: hidden;
        border: 1px solid rgba(255,255,255,0.1);
    }
    .welcome-banner::after {
        content: '';
        position: absolute;
        top: -100px;
        right: -100px;
        width: 300px;
        height: 300px;
        background: radial-gradient(circle, rgba(67, 97, 238, 0.15) 0%, transparent 70%);
        border-radius: 50%;
    }
    .glass-effect {
        background: rgba(255, 255, 255, 0.05);
        backdrop-filter: blur(8px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 14px;
        padding: 8px 18px;
        font-size: 0.9rem;
        font-weight: 500;
    }
</style>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper bg-light">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-4">
                <div class="col-sm-12">
                    <div class="welcome-banner p-5 shadow-lg border-0">
                        <div class="row align-items-center">
                            <div class="col-md-8 text-white">
                                <h1 class="display-4 font-weight-bold mb-2">¡Hola, <?php echo explode(' ', trim($nombres_sesion))[0]; ?>! 👋</h1>
                                <p class="lead mb-4 opacity-75">Bienvenido al panel central de <b>SISTEMA VENTAS</b>. Aquí tienes el resumen de hoy.</p>
                                <div class="d-flex flex-wrap align-items-center">
                                    <div class="glass-effect mr-3 mb-2">
                                        <i class="fas fa-user-shield mr-2"></i> <?php echo $rol_sesion; ?>
                                    </div>
                                    <div class="glass-effect mr-3 mb-2" id="current-date">
                                        <i class="far fa-calendar-alt mr-2"></i> Cargando...
                                    </div>
                                    <div class="glass-effect mb-2" id="current-time">
                                        <i class="far fa-clock mr-2"></i> Cargando...
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 text-right d-none d-md-block">
                                <img src="<?php echo $URL;?>/public/images/logo.png" alt="Logo" class="img-fluid" style="max-height: 160px; filter: drop-shadow(0 10px 20px rgba(0,0,0,0.4));">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main content -->
    <div class="content pb-5">
        <div class="container-fluid">
            <div class="row">
                <!-- Usuarios KPI -->
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="small-box kpi-card kpi-usuarios h-100">
                        <div class="inner">
                            <h3><?php echo count($usuarios_datos); ?></h3>
                            <p class="font-weight-bold mb-0">Usuarios</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-users-cog"></i>
                        </div>
                        <a href="<?php echo $URL;?>/usuarios" class="small-box-footer">
                            Gestionar Personal <i class="fas fa-arrow-circle-right ml-1"></i>
                        </a>
                    </div>
                </div>

                <!-- Almacen KPI -->
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="small-box kpi-card kpi-productos h-100">
                        <div class="inner">
                            <h3><?php echo count($productos_datos); ?></h3>
                            <p class="font-weight-bold mb-0">Productos</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-boxes"></i>
                        </div>
                        <a href="<?php echo $URL;?>/almacen" class="small-box-footer">
                            Ver Inventario <i class="fas fa-arrow-circle-right ml-1"></i>
                        </a>
                    </div>
                </div>

                <!-- Ventas KPI -->
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="small-box kpi-card kpi-ventas h-100">
                        <div class="inner">
                            <h3><?php echo count($ventas_datos); ?></h3>
                            <p class="font-weight-bold mb-0">Ventas Hoy</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                        <a href="<?php echo $URL;?>/ventas" class="small-box-footer">
                            Historial Ventas <i class="fas fa-arrow-circle-right ml-1"></i>
                        </a>
                    </div>
                </div>

                <!-- Caja KPI -->
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="small-box kpi-card kpi-caja h-100">
                        <div class="inner">
                            <h3><?php echo count($arqueo_datos); ?></h3>
                            <p class="font-weight-bold mb-0">Cierres de Caja</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-cash-register"></i>
                        </div>
                        <a href="<?php echo $URL;?>/caja/index.php" class="small-box-footer">
                            Control de Caja <i class="fas fa-arrow-circle-right ml-1"></i>
                        </a>
                    </div>
                </div>

                <!-- Clientes KPI -->
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="small-box kpi-card kpi-clientes h-100">
                        <div class="inner">
                            <h3><?php echo count($clientes_datos); ?></h3>
                            <p class="font-weight-bold mb-0">Clientes</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-user-tag"></i>
                        </div>
                        <a href="<?php echo $URL;?>/clientes" class="small-box-footer">
                            Fidelización <i class="fas fa-arrow-circle-right ml-1"></i>
                        </a>
                    </div>
                </div>

                <!-- Proveedores KPI -->
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="small-box kpi-card kpi-proveedores h-100">
                        <div class="inner">
                            <h3><?php echo count($proveedores_datos); ?></h3>
                            <p class="font-weight-bold mb-0">Proveedores</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-truck-loading"></i>
                        </div>
                        <a href="<?php echo $URL;?>/proveedores" class="small-box-footer">
                            Directorio <i class="fas fa-arrow-circle-right ml-1"></i>
                        </a>
                    </div>
                </div>

                <!-- CxC KPI -->
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="small-box kpi-card kpi-cxc h-100">
                        <div class="inner">
                            <h3>$</h3>
                            <p class="font-weight-bold mb-0">Cuentas x Cobrar</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-hand-holding-usd"></i>
                        </div>
                        <a href="<?php echo $URL;?>/cxc/index.php" class="small-box-footer">
                            Cartera <i class="fas fa-arrow-circle-right ml-1"></i>
                        </a>
                    </div>
                </div>

                <!-- Roles KPI -->
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="small-box kpi-card kpi-roles h-100">
                        <div class="inner">
                            <h3><?php echo count($roles_datos); ?></h3>
                            <p class="font-weight-bold mb-0">Perfiles de Acceso</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <a href="<?php echo $URL;?>/roles" class="small-box-footer">
                            Configuración <i class="fas fa-arrow-circle-right ml-1"></i>
                        </a>
                    </div>
                </div>
            </div>
            <!-- /.row -->

            <div class="row mt-2">
                <div class="col-md-12">
                    <div class="card border-0 shadow-sm" style="border-radius: 20px;">
                        <div class="card-body p-4">
                            <div class="row align-items-center">
                                <div class="col-md-1 text-center">
                                    <div class="bg-primary-soft p-3 rounded-circle text-primary" style="background: rgba(59, 130, 246, 0.1);">
                                        <i class="fas fa-lightbulb fa-2x"></i>
                                    </div>
                                </div>
                                <div class="col-md-11">
                                    <h5 class="font-weight-bold mb-1">Tip del día</h5>
                                    <p class="text-muted mb-0 small">Recuerda realizar el arqueo de caja diariamente antes de cerrar el sistema para mantener tus cuentas claras y evitar descuadres al día siguiente.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content -->
</div>
<!-- /.content-wrapper -->

<script>
    function updateDateTime() {
        const now = new Date();
        const optionsDate = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
        const optionsTime = { hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: true };
        
        document.getElementById('current-date').innerHTML = '<i class="far fa-calendar-alt mr-2 text-primary"></i> ' + now.toLocaleDateString('es-ES', optionsDate);
        document.getElementById('current-time').innerHTML = '<i class="far fa-clock mr-2 text-primary"></i> ' + now.toLocaleTimeString('es-ES', optionsTime);
    }
    
    updateDateTime();
    setInterval(updateDateTime, 1000);
</script>

<?php include ('layout/parte2.php'); ?>










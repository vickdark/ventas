<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistema de ventas</title>

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="<?php echo $URL;?>/public/templeates/AdminLTE-3.2.0/plugins/fontawesome-free/css/all.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="<?php echo $URL;?>/public/templeates/AdminLTE-3.2.0/dist/css/adminlte.min.css">

    <!-- Libreria Sweetallert2-->
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- DataTables -->
    <link rel="stylesheet" href="<?php echo $URL;?>/public/templeates/AdminLTE-3.2.0/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="<?php echo $URL;?>/public/templeates/AdminLTE-3.2.0/plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
    <link rel="stylesheet" href="<?php echo $URL;?>/public/templeates/AdminLTE-3.2.0/plugins/datatables-buttons/css/buttons.bootstrap4.min.css">

    <!-- jQuery -->
    <script src="<?php echo $URL;?>/public/templeates/AdminLTE-3.2.0/plugins/jquery/jquery.min.js"></script>

    <style>
        :root {
            --primary-modern: #4361ee;
            --success-modern: #2ec4b6;
            --warning-modern: #ff9f1c;
            --danger-modern: #e71d36;
            --info-modern: #219ebc;
            --indigo-modern: #7209b7;
            --teal-modern: #06d6a0;
            --dark-modern: #1e293b;
            --light-modern: #f8f9fa;
            --secondary-modern: #64748b;
        }

        .bg-primary { background-color: var(--primary-modern) !important; }
        .bg-success { background-color: var(--success-modern) !important; }
        .bg-warning { background-color: var(--warning-modern) !important; }
        .bg-danger { background-color: var(--danger-modern) !important; }
        .bg-info { background-color: var(--info-modern) !important; }
        .bg-indigo { background-color: var(--indigo-modern) !important; }
        .bg-teal { background-color: var(--teal-modern) !important; }
        .bg-dark { background-color: var(--dark-modern) !important; }

        .card {
            border-radius: 15px;
            border: none;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            transition: all 0.3s ease;
        }

        .nav-pills .nav-link.active, .nav-pills .show > .nav-link {
            background-color: var(--primary-modern);
        }

        .content-wrapper {
            background-color: #f1f5f9 !important; /* Slate 100 */
        }

        /* Navbar del mismo color que el sidebar (Dark Slate) */
        .main-header {
            background-color: #343a40 !important; /* Color original AdminLTE Sidebar para uniformidad */
            border-bottom: 1px solid rgba(255,255,255,0.1) !important;
        }

        .main-header .nav-link, .main-header .navbar-nav b {
            color: rgba(255,255,255,0.8) !important;
        }

        .main-header .nav-link:hover {
            color: #fff !important;
        }
    </style>
</head>
<body class="hold-transition sidebar-mini">

<div class="wrapper">

    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <!-- Left navbar links -->
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
            </li>
            <li class="nav-item d-none d-sm-inline-block">
                <a href="<?php echo $URL;?>" class="nav-link">
                    <img src="<?php echo $URL;?>/public/images/logo.png" alt="" width="25px">
                    <b>SISTEMA DE VENTAS</b>
                </a>
            </li>
        </ul>

        <!-- Right navbar links -->
        <ul class="navbar-nav ml-auto">
            <!-- Notifications Dropdown Menu -->
            <li class="nav-item dropdown" id="notificacion_stock_area">
                <a class="nav-link" data-toggle="dropdown" href="#">
                    <i class="far fa-bell"></i>
                    <span id="badge_notificacion" class="badge badge-danger navbar-badge" style="display: none;">0</span>
                </a>
                <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right shadow-lg border-0" style="border-radius: 12px; overflow: hidden;">
                    <span class="dropdown-header font-weight-bold bg-light" style="font-size: 0.9rem;">
                        <i class="fas fa-exclamation-triangle text-warning mr-2"></i> 
                        <span id="titulo_notificacion">0 Notificaciones de Stock</span>
                    </span>
                    <div class="dropdown-divider"></div>
                    
                    <div id="lista_notificaciones" style="max-height: 300px; overflow-y: auto;">
                        <!-- Las notificaciones se cargarán aquí vía AJAX -->
                        <div class="p-4 text-center">
                            <div class="spinner-border spinner-border-sm text-primary" role="status"></div>
                            <p class="text-muted mb-0 small mt-2">Cargando...</p>
                        </div>
                    </div>
                    
                    <div class="dropdown-divider"></div>
                    <a href="<?php echo $URL; ?>/almacen/index.php" class="dropdown-item dropdown-footer font-weight-bold text-primary py-3">
                        Ver todo el inventario <i class="fas fa-chevron-right ml-1"></i>
                    </a>
                </div>
            </li>

            <script>
                // Variable global para rastrear el último conteo de notificaciones
                var ultimoContadorNotificaciones = 0;

                // Configuración de SweetAlert2 Toast
                const Toast = Swal.mixin({
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 5000,
                    timerProgressBar: true,
                    didOpen: (toast) => {
                        toast.addEventListener('mouseenter', Swal.stopTimer)
                        toast.addEventListener('mouseleave', Swal.resumeTimer)
                    }
                });

                function cargarNotificacionesStock() {
                    $.ajax({
                        url: '<?php echo $URL; ?>/app/controllers/almacen/notificaciones_ajax.php',
                        type: 'GET',
                        dataType: 'json',
                        success: function(response) {
                            var contador = response.contador;
                            var notificaciones = response.notificaciones;
                            var url_base = response.url_base;

                            // Si el contador aumentó, mostramos un Toast elegante
                            if (contador > ultimoContadorNotificaciones) {
                                Toast.fire({
                                    icon: 'warning',
                                    title: '¡Alerta de Inventario!',
                                    text: 'Hay ' + contador + ' productos con stock crítico.'
                                });
                            }
                            ultimoContadorNotificaciones = contador;

                            // Actualizar el badge
                            if (contador > 0) {
                                $('#badge_notificacion').text(contador).show();
                                $('#titulo_notificacion').text(contador + ' Notificaciones de Stock');
                            } else {
                                $('#badge_notificacion').hide();
                                $('#titulo_notificacion').text('Sin notificaciones');
                            }

                            // Limpiar y cargar la lista
                            var listaHtml = '';
                            if (contador > 0) {
                                $.each(notificaciones, function(i, item) {
                                    listaHtml += '<a href="' + url_base + '/almacen/update.php?id=' + item.id_producto + '" class="dropdown-item p-3">';
                                    listaHtml += '    <div class="media align-items-center">';
                                    listaHtml += '        <div class="bg-danger-soft p-2 rounded mr-3" style="background: rgba(220, 53, 69, 0.1);">';
                                    listaHtml += '            <i class="fas fa-box text-danger"></i>';
                                    listaHtml += '        </div>';
                                    listaHtml += '        <div class="media-body">';
                                    listaHtml += '            <h3 class="dropdown-item-title font-weight-bold" style="font-size: 0.85rem;">' + item.nombre + '</h3>';
                                    listaHtml += '            <p class="text-sm text-muted mb-0">Stock crítico: <span class="badge badge-danger">' + item.stock + '</span></p>';
                                    listaHtml += '        </div>';
                                    listaHtml += '    </div>';
                                    listaHtml += '</a>';
                                    listaHtml += '<div class="dropdown-divider"></div>';
                                });
                            } else {
                                listaHtml = '<div class="p-4 text-center">';
                                listaHtml += '    <i class="fas fa-check-circle text-success fa-2x mb-2"></i>';
                                listaHtml += '    <p class="text-muted mb-0 small">Todo el stock está al día</p>';
                                listaHtml += '</div>';
                            }
                            $('#lista_notificaciones').html(listaHtml);
                        },
                        error: function() {
                            console.error('Error al cargar notificaciones de stock');
                        }
                    });
                }

                // Cargar al iniciar y cada 30 segundos
                $(document).ready(function() {
                    cargarNotificacionesStock();
                    setInterval(cargarNotificacionesStock, 30000); 
                });
            </script>

            <li class="nav-item dropdown user-menu">
                <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">
                    <img src="<?php echo $URL;?>/public/templeates/AdminLTE-3.2.0/dist/img/user2-160x160.jpg" class="user-image img-circle elevation-2" alt="User Image">
                    <span class="d-none d-md-inline"><?php echo $nombres_sesion;?></span>
                </a>
                <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                    <!-- User image -->
                    <li class="user-header bg-primary">
                        <img src="<?php echo $URL;?>/public/templeates/AdminLTE-3.2.0/dist/img/user2-160x160.jpg" class="img-circle elevation-2" alt="User Image">
                        <p>
                            <?php echo $nombres_sesion;?>
                            <small><?php echo $rol_sesion;?></small>
                        </p>
                    </li>
                    <!-- Menu Footer-->
                    <li class="user-footer">
                        <a href="#" onclick="confirmarCerrarSesion(event)" class="btn btn-default btn-flat float-right">Cerrar Sesión</a>
                    </li>
                </ul>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-widget="fullscreen" href="#" role="button">
                    <i class="fas fa-expand-arrows-alt"></i>
                </a>
            </li>
        </ul>
    </nav>
    <!-- /.navbar -->

    <!-- Main Sidebar Container -->
    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <!-- Brand Logo -->
        <a href="<?php echo $URL;?>" class="brand-link" style="text-align: center; padding: 15px 0;">
            <img src="<?php echo $URL;?>/public/images/logo.png" alt="Logo" class="brand-image img-circle elevation-3" style="opacity: .8; float: none; margin-left: 0; max-height: 45px;">
            <br>
            <span class="brand-text font-weight-bold" style="font-size: 1.1rem; display: block; margin-top: 10px;">SISTEMA VENTAS</span>
        </a>
        <div class="sidebar">
            <nav class="mt-2 text-sm">
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                    <?php
                    $rol_id = $_SESSION['rol_id'] ?? 0;
                    $permisos_usuario = $_SESSION['permisos'] ?? [];

                    // Función para normalizar rutas y verificar permisos coincidiendo con la BD
                    function tienePermiso($url_completa, $permisos) {
                        global $URL;
                        if (empty($url_completa) || $url_completa === '#') return false;
                        
                        // 1. Obtener los paths limpios
                        $path_base = parse_url($URL, PHP_URL_PATH); // Ej: /ventas
                        $path_base = rtrim($path_base ?? '', '/');
                        
                        $path_item = parse_url($url_completa, PHP_URL_PATH); // Ej: /ventas/usuarios/index.php
                        
                        // 2. Extraer la ruta relativa (Ej: /usuarios/index.php)
                        $ruta_relativa = $path_item;
                        if (!empty($path_base) && strpos($path_item, $path_base) === 0) {
                            $ruta_relativa = substr($path_item, strlen($path_base));
                        }
                        
                        // Normalizar formato (/módulo/archivo.php)
                        $ruta_relativa = '/' . ltrim($ruta_relativa, '/');

                        // 3. Verificación exacta contra $_SESSION['permisos']
                        return in_array($ruta_relativa, $permisos);
                    }

                    // Variable global para rastrear URLs ya mostradas y evitar duplicados
                    $GLOBALS['urls_mostradas'] = [];

                    // Función mejorada para generar items del menú con validación de permisos y control de duplicados
                    function menuItemDynamic($url, $icon, $title, $permisos, $children = [])
                    {
                        global $urls_mostradas;
                        if (!isset($urls_mostradas)) $urls_mostradas = [];

                        $hasChildren = !empty($children);
                        
                        if ($hasChildren) {
                            $childrenFiltered = [];
                            foreach ($children as $child) {
                                // Validar permiso Y que la URL no se haya mostrado ya
                                if (tienePermiso($child['url'], $permisos)) {
                                    if ($child['url'] !== '#' && in_array($child['url'], $urls_mostradas)) {
                                        continue;
                                    }
                                    $childrenFiltered[] = $child;
                                    if ($child['url'] !== '#') $urls_mostradas[] = $child['url'];
                                }
                            }
                            
                            if (empty($childrenFiltered)) return '';
                            
                            $output = '<li class="nav-item has-treeview">';
                            $output .= '<a href="#" class="nav-link">';
                            $output .= '<i class="nav-icon fas fa-' . $icon . '"></i>';
                            $output .= '<p>' . $title . ' <i class="right fas fa-angle-left"></i></p>';
                            $output .= '</a>';
                            $output .= '<ul class="nav nav-treeview">';
                            foreach ($childrenFiltered as $child) {
                                $output .= '<li class="nav-item">';
                                $output .= '<a href="' . $child['url'] . '" class="nav-link">';
                                $output .= '<i class="far fa-circle nav-icon"></i>';
                                $output .= '<p>' . $child['title'] . '</p>';
                                $output .= '</a></li>';
                            }
                            $output .= '</ul></li>';
                            return $output;
                        } else {
                            if ($url !== '#' && in_array($url, $urls_mostradas)) return '';

                            if (tienePermiso($url, $permisos)) {
                                if ($url !== '#') $urls_mostradas[] = $url;
                                $output = '<li class="nav-item">';
                                $output .= '<a href="' . $url . '" class="nav-link">';
                                $output .= '<i class="nav-icon fas fa-' . $icon . '"></i>';
                                $output .= '<p>' . $title . '</p>';
                                $output .= '</a></li>';
                                return $output;
                            }
                        }
                        return '';
                    }

                    // 1. Dashboard
                    echo menuItemDynamic($URL . "/index.php", "th", "Dashboard (Inicio)", $permisos_usuario);

                    // 2. Usuarios
                    echo menuItemDynamic("#", "users", "Usuarios", $permisos_usuario, [
                        ["url" => $URL . "/usuarios/index.php", "title" => "Listado de usuarios"],
                        ["url" => $URL . "/usuarios/create.php", "title" => "Creación de usuario"]
                    ]);

                    // 3. Roles
                    echo menuItemDynamic("#", "address-card", "Roles", $permisos_usuario, [
                        ["url" => $URL . "/roles/index.php", "title" => "Listado de roles"],
                        ["url" => $URL . "/roles/create.php", "title" => "Creación de rol"]
                    ]);

                    // 4. Categorías
                    echo menuItemDynamic("#", "tags", "Categorías", $permisos_usuario, [
                        ["url" => $URL . "/categorias/index.php", "title" => "Listado de categorías"]
                    ]);

                    // 5. Almacen
                    echo menuItemDynamic("#", "list", "Almacen", $permisos_usuario, [
                        ["url" => $URL . "/almacen/index.php", "title" => "Listado de productos"],
                        ["url" => $URL . "/almacen/create.php", "title" => "Creación de productos"]
                    ]);

                    // 6. Compras
                    echo menuItemDynamic("#", "cart-plus", "Compras", $permisos_usuario, [
                        ["url" => $URL . "/compras/index.php", "title" => "Listado de compras"],
                        ["url" => $URL . "/compras/create.php", "title" => "Creación de compra"]
                    ]);

                    // 7. Proveedores
                    echo menuItemDynamic("#", "truck", "Proveedores", $permisos_usuario, [
                        ["url" => $URL . "/proveedores/index.php", "title" => "Listado de proveedores"]
                    ]);

                    // 8. Ventas
                    echo menuItemDynamic("#", "shopping-basket", "Ventas", $permisos_usuario, [
                        ["url" => $URL . "/ventas/index.php", "title" => "Listado de ventas"],
                        ["url" => $URL . "/ventas/create.php", "title" => "Realizar venta"]
                    ]);

                    // 9. Clientes
                    echo menuItemDynamic("#", "user-friends", "Clientes", $permisos_usuario, [
                        ["url" => $URL . "/clientes/index.php", "title" => "Listado de clientes"]
                    ]);

                    // 10. Caja
                    echo menuItemDynamic("#", "box", "Caja", $permisos_usuario, [
                        ["url" => $URL . "/caja/index.php", "title" => "Arqueo de caja"]
                    ]);

                    // 11. Reportes
                    echo menuItemDynamic($URL . "/reportes/index.php", "chart-bar", "Reportes Estadísticos", $permisos_usuario);

                    // 12. CxC
                    echo menuItemDynamic($URL . "/cxc/index.php", "hand-holding-usd", "Cuentas x Cobrar", $permisos_usuario);

                    // 12. Cerrar Sesión
                    echo '<li class="nav-item">
                        <a href="#" onclick="confirmarCerrarSesion(event)" class="nav-link" style="background-color: #ca0a0b">
                            <i class="nav-icon fas fa-door-closed"></i>
                            <p>Cerrar Sesión</p>
                        </a>
                    </li>';
                    ?>
                </ul>
            </nav>
            <!-- /.sidebar-menu -->
        </div>
        <!-- /.sidebar -->
    </aside>

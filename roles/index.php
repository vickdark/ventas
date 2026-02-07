<?php
include('../app/config.php');
include('../layout/sesion.php');
include('../layout/parte1.php');
include('../app/controllers/roles/listado_de_roles.php');
?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-4 align-items-center">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark fw-bold">
                        <i class="fas fa-shield-alt text-primary mr-2"></i>Gestión de Roles
                    </h1>
                    <p class="text-muted small mb-0">Administre los niveles de acceso y permisos del sistema</p>
                </div>
                <div class="col-sm-6 text-right">
                    <a href="create.php" class="btn btn-primary btn-sm shadow-sm px-3 rounded-pill mr-2">
                        <i class="fas fa-plus mr-1"></i> Nuevo Rol
                    </a>
                    <a href="../app/controllers/roles/sincronizar_permisos.php" class="btn btn-dark btn-sm shadow-sm px-3 rounded-pill" title="Escanear nuevas páginas">
                        <i class="fas fa-sync-alt mr-1"></i> Sincronizar Rutas
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <?php
                if (empty($roles_datos)) {
                    echo '<div class="col-12"><div class="alert alert-light border shadow-sm">No hay roles registrados en el sistema.</div></div>';
                }
                
                // Paleta de colores profesionales para los roles
                $accent_colors = [
                    '#007bff', // Blue
                    '#2ecc71', // Green
                    '#9b59b6', // Purple
                    '#f39c12', // Orange
                    '#e74c3c', // Red
                    '#1abc9c', // Teal
                    '#34495e'  // Navy
                ];
                
                foreach ($roles_datos as $index => $roles_dato) {
                    $id_rol = $roles_dato['id_rol'];
                    $current_accent = $accent_colors[$index % count($accent_colors)];
                ?>
                <div class="col-12 col-sm-6 col-md-4 col-lg-3 d-flex align-items-stretch mb-4">
                    <div class="card role-card w-100 shadow-sm border-0 transition-all" style="--card-accent: <?php echo $current_accent; ?>">
                        <div class="card-body d-flex flex-column p-4">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div class="role-icon-container">
                                    <i class="fas fa-user-shield"></i>
                                </div>
                            </div>
                            
                            <h5 class="font-weight-bold text-dark mb-2">
                                <?php echo $roles_dato['rol']; ?>
                            </h5>
                            
                            <div class="mb-3">
                                <span class="text-xs font-weight-bold text-uppercase text-muted">Permisos Asignados</span>
                                <div class="h6 mb-0 font-weight-bold text-gray-800">
                                    <i class="fas fa-key mr-1 small" style="color: <?php echo $current_accent; ?>"></i>
                                    <?php echo $roles_dato['total_permisos']; ?> en total
                                </div>
                            </div>
                            
                            <p class="text-muted small mb-4 flex-fill line-clamp">
                                Perfil de acceso para <?php echo $roles_dato['rol']; ?>. Este rol permite un control granular sobre las funciones del sistema.
                            </p>
                            
                            <div class="pt-3 border-top mt-auto d-flex justify-content-between align-items-center">
                                <a href="update.php?id=<?php echo $id_rol; ?>" class="btn btn-outline-role btn-sm flex-fill rounded-pill font-weight-bold py-2 mr-2">
                                    <i class="fas fa-edit mr-1"></i> Editar Rol
                                </a>
                                <?php if ($id_rol > 1): // Evitar eliminar el super admin ?>
                                <button onclick="confirmarEliminar('<?php echo $id_rol; ?>', '<?php echo $roles_dato['rol']; ?>')" class="btn btn-outline-danger btn-sm rounded-circle shadow-sm" style="width: 35px; height: 35px;" title="Eliminar Rol">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php } ?>
            </div>
        </div>
    </div>
</div>

<style>
    :root {
        --role-primary: #2c3e50;
        --role-secondary: #f8f9fa;
        --role-default-accent: #3498db;
    }

    .role-card {
        border-radius: 12px;
        background: #ffffff;
        border: 1px solid rgba(0,0,0,0.05) !important;
        /* La variable --card-accent se define inline en el PHP */
    }

    .role-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.08) !important;
        border-color: var(--card-accent, var(--role-default-accent)) !important;
    }

    .role-icon-container {
        width: 45px;
        height: 45px;
        background: #eef2f7;
        color: var(--card-accent, var(--role-default-accent));
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        font-size: 1.2rem;
        transition: all 0.3s ease;
    }

    .role-card:hover .role-icon-container {
        background: var(--card-accent, var(--role-default-accent));
        color: #ffffff;
    }

    .btn-outline-role {
        border-color: #dee2e6;
        color: #495057;
    }

    .btn-outline-role:hover {
        background: var(--card-accent, var(--role-default-accent));
        border-color: var(--card-accent, var(--role-default-accent));
        color: #ffffff;
    }

    .line-clamp {
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;  
        overflow: hidden;
    }

    .transition-all {
        transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
    }
    
    .fw-bold { font-weight: 700 !important; }
</style>

<script src="datatables.js"></script>

<script>
    function confirmarEliminar(id, nombre) {
        Swal.fire({
            title: '¿Eliminar el rol "' + nombre + '"?',
            text: "Esta acción no se puede deshacer. Asegúrese de que no existan usuarios asignados a este rol.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#e74c3c',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Sí, eliminar',
            cancelButtonText: 'Cancelar',
            borderRadius: '15px',
            allowOutsideClick: false,
            allowEscapeKey: false
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = "../app/controllers/roles/delete.php?id=" + id;
            }
        })
    }
</script>

<?php include('../layout/mensajes.php'); ?>
<?php include('../layout/parte2.php'); ?>

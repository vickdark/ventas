<?php
include('../app/config.php');
include('../layout/sesion.php');
include('../layout/parte1.php');
include('../app/controllers/roles/update_roles.php'); // Carga datos del rol y $permisos_asignados
include('../app/controllers/roles/listado_de_permisos.php'); // Carga $permisos_datos

// Agrupar permisos por categoria
$permisos_agrupados = [];
foreach ($permisos_datos as $permiso) {
    $categoria_final = $permiso['categoria'] ?? 'General';
    $permisos_agrupados[$categoria_final][] = $permiso;
}
ksort($permisos_agrupados);
?>

<!-- Content Wrapper -->
<div class="content-wrapper">
    <!-- Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark"><i class="fas fa-shield-alt text-primary mr-2"></i>Configurar Permisos</h1>
                </div>
                <div class="col-sm-6 text-right">
                    <a href="index.php" class="btn btn-default btn-sm"><i class="fas fa-arrow-left"></i> Volver al listado</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="content">
        <div class="container-fluid">
            <form action="../app/controllers/roles/update.php" method="post" id="formRoles">
                <input type="hidden" name="id_rol" value="<?php echo $id_rol_get; ?>">
                
                <div class="row mb-3">
                    <div class="col-md-12">
                        <div class="card shadow-sm border-0">
                            <div class="card-body py-3">
                                <div class="row align-items-center">
                                    <div class="col-md-5">
                                        <div class="form-group mb-0">
                                            <label class="small font-weight-bold text-muted mb-1">Nombre del Rol</label>
                                            <input type="text" name="rol" value="<?php echo $nombre_rol; ?>" class="form-control form-control-sm border-0 bg-light" style="font-weight: 700; font-size: 1.1rem;" required>
                                        </div>
                                    </div>
                                    <div class="col-md-7">
                                        <!-- No hay campo descripción en la tabla tb_roles -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="card shadow-sm border-0">
                            <!-- Barra de Herramientas FLOTANTE (Sticky) -->
                            <div class="card-header bg-white border-bottom pt-3 pb-3 sticky-top shadow-sm" style="top: 0; z-index: 999;">
                                <div class="row align-items-center">
                                    
                                    <!-- Info Rol y Botón Guardar -->
                                    <div class="col-md-4 d-flex align-items-center mb-2 mb-md-0">
                                        <div class="mr-3">
                                            <span class="icon-circle bg-primary d-inline-flex align-items-center justify-content-center rounded-circle" style="width: 40px; height: 40px;">
                                                <i class="fas fa-user-tag text-white"></i>
                                            </span>
                                        </div>
                                        <div>
                                            <h5 class="m-0 font-weight-bold text-dark d-flex align-items-center">
                                                <?php echo $nombre_rol; ?>
                                                <span class="badge badge-pill badge-primary ml-2 shadow-sm" style="font-size: 0.8rem;" id="badgeContador">
                                                    <span id="countSelectedHeader">0</span> Permisos
                                                </span>
                                            </h5>
                                            <small class="text-muted">Editando permisos</small>
                                        </div>
                                    </div>

                                    <!-- Buscador -->
                                    <div class="col-md-4 mb-2 mb-md-0">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text bg-light border-right-0"><i class="fas fa-search text-muted"></i></span>
                                            </div>
                                            <input type="text" id="filtroPermisos" class="form-control border-left-0 bg-light" placeholder="Buscar módulo, permiso o ruta...">
                                        </div>
                                    </div>

                                    <div class="col-md-4 text-md-right d-flex align-items-center justify-content-end">
                                        <div class="custom-control custom-switch mr-4">
                                            <input type="checkbox" class="custom-control-input" id="checkAll">
                                            <label class="custom-control-label font-weight-bold text-dark" for="checkAll" style="cursor: pointer;">Habilitar Todo</label>
                                        </div>
                                        <button type="submit" form="formRoles" class="btn btn-primary font-weight-bold shadow-sm px-4">
                                            <i class="fas fa-save mr-2"></i> Guardar
                                        </button>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="card-body bg-light p-4">
                                <div id="permisosContainer">
                                    
                                    <?php foreach ($permisos_agrupados as $nombre_modulo => $items): ?>
                                        <div class="card card-outline card-secondary mb-3 shadow-sm modulo-block border-0">
                                            <div class="card-header border-bottom bg-white py-2" style="cursor: pointer;" data-card-widget="collapse">
                                                <h3 class="card-title font-weight-bold text-dark w-100 d-flex justify-content-between align-items-center m-0" style="font-size: 1.1rem;">
                                                    <span>
                                                        <i class="fas fa-folder mr-2 text-secondary opacity-50"></i>
                                                        <?php echo $nombre_modulo; ?>
                                                    </span>
                                                    <div class="d-flex align-items-center">
                                                        <span class="badge badge-light border mr-2"><?php echo count($items); ?> permisos</span>
                                                        <i class="fas fa-minus text-muted ml-2"></i>
                                                    </div>
                                                </h3>
                                            </div>
                                            <div class="card-body pt-3 pb-1">
                                                <div class="row">
                                                    <?php foreach ($items as $permiso): 
                                                         $checked = in_array($permiso['ID'], $permisos_asignados) ? 'checked' : '';
                                                    ?>
                                                        <div class="col-md-6 col-lg-3 mb-3 permiso-item" data-nombre="<?php echo strtolower($permiso['nombre'] . ' ' . $nombre_modulo); ?>">
                                                            <div class="custom-control custom-switch pl-5 py-2 rounded bg-white border h-100 d-flex flex-column justify-content-center">
                                                                <input type="checkbox" class="custom-control-input checkbox-permiso" 
                                                                       id="permiso_<?php echo $permiso['ID']; ?>" 
                                                                       name="permisos[]" 
                                                                       value="<?php echo $permiso['ID']; ?>" 
                                                                       <?php echo $checked; ?>>
                                                                <label class="custom-control-label w-100" for="permiso_<?php echo $permiso['ID']; ?>" style="cursor: pointer;">
                                                                    <span class="d-block font-weight-bold text-dark" style="line-height: 1.2;"><?php echo $permiso['nombre']; ?></span>
                                                                    <span class="d-block text-muted small text-monospace mt-1 text-truncate" title="<?php echo $permiso['url']; ?>" style="font-size: 0.7rem; opacity: 0.8;"><?php echo $permiso['url']; ?></span>
                                                                </label>
                                                            </div>
                                                        </div>
                                                    <?php endforeach; ?>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>

                                </div>
                                <div id="noResults" class="text-center py-5 d-none">
                                    <i class="fas fa-search fa-3x text-muted mb-3 opacity-50"></i>
                                    <p class="text-muted">No se encontraron resultados.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include('../layout/mensajes.php'); ?>
<?php include('../layout/parte2.php'); ?>

<style>
/* Mejoras visuales personalizadas */
.custom-switch .custom-control-label::before {
    height: 1.5rem;
    width: 2.75rem;
    border-radius: 1rem;
}
.custom-switch .custom-control-label::after {
    width: calc(1.5rem - 4px);
    height: calc(1.5rem - 4px);
    border-radius: 50%;
}
.custom-switch .custom-control-input:checked ~ .custom-control-label::after {
    transform: translateX(1.25rem);
}
.custom-control-label {
    padding-top: 2px;
    padding-left: 10px;
}
.card-header .form-control:focus {
    box-shadow: none;
    border-color: #dee2e6;
}
</style>

<script>
    $(document).ready(function() {
        // Actualizar contador inicial
        updateCount();

        // Funcionalidad "Marcar Todos"
        $("#checkAll").click(function() {
            var isChecked = $(this).prop('checked');
            // Solo afectar a los visibles si hay filtro
            $(".checkbox-permiso:visible").prop('checked', isChecked);
            updateCount();
        });

        // Actualizar contador al cambiar individualmente
        $(document).on('change', '.checkbox-permiso', function() {
            updateCount();
            
            // Si desmarca uno, desmarcar "Todos"
            if (!$(this).prop('checked')) {
                $("#checkAll").prop('checked', false);
            }
        });

        // Buscador en tiempo real
        $("#filtroPermisos").on("keyup", function() {
            var value = $(this).val().toLowerCase();
            var visibleGroups = 0;

            $(".categoria-bloque").each(function() {
                var group = $(this);
                var hasVisibleItems = false;

                group.find(".permiso-item").each(function() {
                    var item = $(this);
                    var text = item.data("nombre");
                    
                    if (text.indexOf(value) > -1) {
                        item.show();
                        hasVisibleItems = true;
                    } else {
                        item.hide();
                    }
                });

                if (hasVisibleItems) {
                    group.show();
                    visibleGroups++;
                } else {
                    group.hide();
                }
            });

            if (visibleGroups === 0) {
                $("#noResults").removeClass('d-none');
            } else {
                $("#noResults").addClass('d-none');
            }
        });

        function updateCount() {
            var count = $('.checkbox-permiso:checked').length;
            $('#countSelected').text(count);
        }
    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Referencias elementos
        const checkboxes = document.querySelectorAll('.checkbox-permiso');
        const countHeader = document.getElementById('countSelectedHeader');
        const checkAll = document.getElementById('checkAll');
        const filtroInput = document.getElementById('filtroPermisos');
        
        // Función actualizar contador
        function updateCounter() {
            const checked = document.querySelectorAll('.checkbox-permiso:checked').length;
            if(countHeader) countHeader.innerText = checked;
        }

        // Event Listeners
        checkboxes.forEach(chk => {
            chk.addEventListener('change', updateCounter);
        });

        // "Habilitar Todo" toggle logic
        if(checkAll) {
            checkAll.addEventListener('change', function() {
                const isChecked = this.checked;
                // Solo modificar los visibles si hay filtro, o todos si no
                const items = document.querySelectorAll('.permiso-item:not(.d-none) .checkbox-permiso');
                items.forEach(chk => {
                    chk.checked = isChecked;
                });
                updateCounter();
            });
        }

        // Filtro de búsqueda
        if(filtroInput) {
            filtroInput.addEventListener('keyup', function() {
                const value = this.value.toLowerCase();
                const modulos = document.querySelectorAll('.modulo-block'); // Bloques grandes
                const items = document.querySelectorAll('.permiso-item'); // Items individuales
                let foundTotal = 0;

                // 1. Filtrar items individuales
                items.forEach(item => {
                    const texto = item.getAttribute('data-nombre');
                    if (texto.indexOf(value) > -1) {
                        item.classList.remove('d-none');
                        item.classList.add('d-block');
                    } else {
                        item.classList.remove('d-block');
                        item.classList.add('d-none');
                    }
                });

                // 2. Ocultar módulos vacíos y expandir si hay búsqueda
                modulos.forEach(mod => {
                    const visibleItems = mod.querySelectorAll('.permiso-item:not(.d-none)');
                    if (visibleItems.length > 0) {
                        mod.classList.remove('d-none');
                        foundTotal++;
                        
                        // Si hay una búsqueda activa, expandir el módulo para mostrar resultados
                        if (value.length > 0) {
                            $(mod).CardWidget('expand');
                        }
                    } else {
                        mod.classList.add('d-none');
                    }
                });

                // 3. Mensaje No Results
                const noRes = document.getElementById('noResults');
                if(foundTotal === 0) {
                    noRes.classList.remove('d-none');
                } else {
                    noRes.classList.add('d-none');
                }
            });
        }

        // Inicializar
        updateCounter();
    });
</script>

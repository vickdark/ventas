<?php
include('../app/config.php');
include('../layout/sesion.php');
include('../layout/parte1.php');
?>

<!-- Content Wrapper -->
<div class="content-wrapper">
    <!-- Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark"><i class="fas fa-plus-circle text-primary mr-2"></i>Crear Nuevo Rol</h1>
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
            <div class="row">
                <div class="col-md-6">
                    <div class="card card-outline card-primary shadow-sm border-0">
                        <div class="card-header">
                            <h3 class="card-title font-weight-bold">Datos del Rol</h3>
                        </div>
                        <div class="card-body">
                            <form action="../app/controllers/roles/create.php" method="post">
                                <div class="form-group">
                                    <label for="rol">Nombre del Rol <span class="text-danger">*</span></label>
                                    <input type="text" name="rol" class="form-control" placeholder="Ej: AUDITOR, GERENTE, etc." required autofocus>
                                </div>
                                <hr>
                                <div class="row">
                                    <div class="col-md-12">
                                        <a href="index.php" class="btn btn-secondary">Cancelar</a>
                                        <button type="submit" class="btn btn-primary shadow-sm float-right">
                                            <i class="fas fa-save mr-2"></i> Guardar Rol
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="alert alert-info border-0 shadow-sm">
                        <h5><i class="icon fas fa-info"></i> Información</h5>
                        <p>Después de crear el rol, podrá gestionar sus permisos específicos desde la lista de roles haciendo clic en <b>"Gestionar Permisos"</b>.</p>
                        <ul>
                            <li>Use nombres claros y descriptivos.</li>
                            <li>La descripción ayuda a otros administradores a entender el propósito del rol.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include('../layout/mensajes.php'); ?>
<?php include('../layout/parte2.php'); ?>

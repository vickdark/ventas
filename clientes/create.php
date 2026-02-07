<?php
include ('../app/config.php');
include ('../layout/sesion.php');

include ('../layout/parte1.php');

?>

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-12">
                    <h1 class="m-0">Registro de un nuevo cliente</h1>
                </div>
            </div>
        </div>
    </div>

    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-6">
                    <div class="card card-primary">
                        <div class="card-header">
                            <h3 class="card-title">Llene los datos</h3>
                            <div class="card-tools">
                                <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
                            </div>
                        </div>

                        <div class="card-body">
                            <form action="../app/controllers/clientes/create.php" method="post">
                                <div class="form-group">
                                    <label for="">Nombre del cliente</label>
                                    <input type="text" name="nombre_cliente" class="form-control" required>
                                </div>
                                <div class="form-group">
                                    <label for="">NIT/CI</label>
                                    <input type="text" name="nit_ci_cliente" class="form-control" required>
                                </div>
                                <div class="form-group">
                                    <label for="">Celular</label>
                                    <input type="text" name="celular_cliente" class="form-control">
                                </div>
                                <div class="form-group">
                                    <label for="">Email</label>
                                    <input type="email" name="email_cliente" class="form-control">
                                </div>
                                <hr>
                                <div class="form-group">
                                    <a href="index.php" class="btn btn-secondary">Cancelar</a>
                                    <button type="submit" class="btn btn-primary">Guardar</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include ('../layout/parte2.php'); ?>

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
                    <h1 class="m-0">Apertura de Caja</h1>
                </div>
            </div>
        </div>
    </div>

    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                     <div class="card card-primary">
                         <div class="card-header">
                             <h3 class="card-title">Datos de Apertura</h3>
                         </div>
                         <div class="card-body">
                            <form action="../app/controllers/arqueo/create.php" method="post">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Fecha de Apertura</label>
                                            <input type="datetime-local" name="fecha_apertura" class="form-control" value="<?php echo date('Y-m-d\TH:i'); ?>" readonly>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Monto Inicial</label>
                                            <input type="text" id="monto_inicial_v" class="form-control" required>
                                            <input type="hidden" name="monto_inicial" id="monto_inicial">
                                        </div>
                                    </div>

                                    <script>
                                        document.getElementById('monto_inicial_v').addEventListener('input', function(e) {
                                            let value = e.target.value.replace(/\./g, '').replace(/\D/g, '');
                                            e.target.value = value.replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                                            document.getElementById('monto_inicial').value = value;
                                        });
                                    </script>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Observaciones</label>
                                            <input type="text" name="observaciones" class="form-control">
                                        </div>
                                    </div>
                                </div>
                                <hr>
                                <div class="form-group">
                                    <button type="submit" class="btn btn-primary">Abrir Caja</button>
                                    <a href="index.php" class="btn btn-secondary">Cancelar</a>
                                </div>
                            </form>
                         </div>
                     </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include ('../layout/mensajes.php'); ?>
<?php include ('../layout/parte2.php'); ?>

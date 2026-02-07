<?php
include('app/config.php');

// Esta es una página pública para validar ventas mediante QR
$nro_venta = $_GET['nro'] ?? '';

if (empty($nro_venta)) {
    die("Error: No se proporcionó un número de venta válido.");
}

// Consultar datos básicos de la venta (sin requerir sesión)
$sql_venta = "SELECT v.*, c.nombre_cliente, c.nit_ci_cliente 
              FROM tb_ventas as v 
              INNER JOIN tb_clientes as c ON v.id_cliente = c.id_cliente 
              WHERE v.nro_venta = :nro_venta";
$query_venta = $pdo->prepare($sql_venta);
$query_venta->execute(['nro_venta' => $nro_venta]);
$venta = $query_venta->fetch(PDO::FETCH_ASSOC);

if (!$venta) {
    die("Error: Comprobante no encontrado.");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Validación de Comprobante</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body { background: #f4f6f9; display: flex; align-items: center; justify-content: center; min-height: 100vh; }
        .valid-card { max-width: 500px; width: 100%; border-radius: 20px; border: none; overflow: hidden; }
        .success-header { background: #28a745; color: white; padding: 30px; text-align: center; }
        .status-badge { font-size: 1.2rem; padding: 10px 20px; border-radius: 50px; }
    </style>
</head>
<body>

<div class="card shadow-lg valid-card">
    <div class="success-header">
        <i class="fas fa-check-circle fa-4x mb-3 text-white"></i>
        <h3>Venta Validada</h3>
        <p class="mb-0 text-white">Este es un comprobante auténtico generado por nuestro sistema.</p>
    </div>
    <div class="card-body">
        <div class="text-center mb-4">
            <span class="badge badge-success status-badge">
                <i class="fas fa-lock"></i> DOCUMENTO ORIGINAL
            </span>
        </div>
        
        <table class="table table-borderless">
            <tr>
                <td class="text-muted">Nro. de Venta:</td>
                <td class="font-weight-bold">#<?php echo $venta['nro_venta']; ?></td>
            </tr>
            <tr>
                <td class="text-muted">Fecha y Hora:</td>
                <td class="font-weight-bold"><?php echo formatearFecha($venta['fyh_creacion']); ?></td>
            </tr>
            <tr>
                <td class="text-muted">Cliente:</td>
                <td class="font-weight-bold"><?php echo $venta['nombre_cliente']; ?></td>
            </tr>
            <tr>
                <td class="text-muted">NIT / CI:</td>
                <td class="font-weight-bold"><?php echo $venta['nit_ci_cliente']; ?></td>
            </tr>
            <tr>
                <td class="text-muted border-top">Monto Total:</td>
                <td class="font-weight-bold border-top h4 text-primary">$ <?php echo number_format($venta['total_pagado'], 2); ?></td>
            </tr>
            <tr>
                <td class="text-muted">Método de Pago:</td>
                <td class="font-weight-bold"><?php echo $venta['tipo_pago']; ?></td>
            </tr>
        </table>
        
        <hr>
        <div class="text-center">
            <p class="text-muted small mb-0">© <?php echo date('Y'); ?> Sistema de Ventas Original</p>
            <p class="text-muted extra-small">Validación electrónica segura.</p>
        </div>
    </div>
</div>

</body>
</html>

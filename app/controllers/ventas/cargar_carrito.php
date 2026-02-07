<?php

include('../../config.php');

$nro_venta = $_GET['nro_venta'];

$sql_carrito = "SELECT *, prod.nombre as nombre_producto, prod.precio_venta as precio_venta 
                FROM tb_carrito as carr INNER JOIN tb_almacen as prod ON carr.id_producto = prod.id_producto 
                WHERE nro_venta = '$nro_venta'";
$query_carrito = $pdo->prepare($sql_carrito);
$query_carrito->execute();
$carrito_datos = $query_carrito->fetchAll(PDO::FETCH_ASSOC);

foreach ($carrito_datos as $carrito_dato) {
    $id_carrito = $carrito_dato['id_carrito'];
    $subtotal = $carrito_dato['cantidad'] * $carrito_dato['precio_venta'];
    ?>
    <tr>
        <td>
            <small class="font-weight-bold"><?php echo $carrito_dato['nombre_producto']; ?></small><br>
            <small class="text-muted">$<?php echo number_format($carrito_dato['precio_venta'], 2); ?></small>
        </td>
        <td class="text-center"><?php echo $carrito_dato['cantidad']; ?></td>
        <td class="text-right font-weight-bold subtotal_fila"><?php echo number_format($subtotal, 2, '.', ''); ?></td>
        <td class="text-center">
            <button class="btn btn-outline-danger btn-xs btn-borrar-item" data-id="<?php echo $id_carrito; ?>">
                <i class="fas fa-times"></i>
            </button>
        </td>
    </tr>
    <?php
}
if(empty($carrito_datos)){
    echo "<tr><td colspan='4' class='text-center p-3 text-muted'>No hay productos</td></tr>";
}

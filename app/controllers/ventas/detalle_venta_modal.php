<?php
include('../../config.php');

$nro_venta = $_GET['nro_venta'];

$sql_carrito = "SELECT car.cantidad, car.id_producto, car.fyh_creacion, alm.nombre, alm.precio_venta, alm.codigo, alm.descripcion 
                FROM tb_carrito as car 
                INNER JOIN tb_almacen as alm ON car.id_producto = alm.id_producto 
                WHERE car.nro_venta = '$nro_venta'";
$query_carrito = $pdo->prepare($sql_carrito);
$query_carrito->execute();
$carrito_datos = $query_carrito->fetchAll(PDO::FETCH_ASSOC);

if($carrito_datos){
?>
    <table class="table table-sm table-striped table-bordered">
        <thead>
            <tr class="bg-primary text-white">
                <th>Producto</th>
                <th>Código</th>
                <th>Precio</th>
                <th>Cantidad</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $total = 0;
            foreach($carrito_datos as $item){
                $subtotal = $item['cantidad'] * $item['precio_venta'];
                $total += $subtotal;
            ?>
            <tr>
                <td><?php echo $item['nombre']; ?></td>
                <td><?php echo $item['codigo']; ?></td>
                <td>$ <?php echo number_format($item['precio_venta'], 2); ?></td>
                <td class="text-center"><?php echo $item['cantidad']; ?></td>
                <td class="text-right">$ <?php echo number_format($subtotal, 2); ?></td>
            </tr>
            <?php } ?>
        </tbody>
        <tfoot>
            <tr>
                <th colspan="4" class="text-right">Total:</th>
                <th class="text-right">$ <?php echo number_format($total, 2); ?></th>
            </tr>
        </tfoot>
    </table>
<?php
} else {
    echo "No se encontraron detalles para esta venta.";
}
?>

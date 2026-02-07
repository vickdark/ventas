<?php

include('../../config.php');

$id_producto = $_POST['id_producto'];
$nro_venta = $_POST['nro_venta'];

try {
    // Verificar si el producto existe en el carrito
    $sql_check = "SELECT * FROM tb_carrito WHERE nro_venta = :nro_venta AND id_producto = :id_producto";
    $query_check = $pdo->prepare($sql_check);
    $query_check->bindParam(':nro_venta', $nro_venta);
    $query_check->bindParam(':id_producto', $id_producto);
    $query_check->execute();
    $carrito_item = $query_check->fetch(PDO::FETCH_ASSOC);

    if ($carrito_item) {
        $cantidad_actual = $carrito_item['cantidad'];
        $id_carrito = $carrito_item['id_carrito'];

        if ($cantidad_actual > 1) {
            // Reducir la cantidad en 1
            $nueva_cantidad = $cantidad_actual - 1;
            $sql_update = "UPDATE tb_carrito SET cantidad = :cantidad WHERE id_carrito = :id_carrito";
            $query_update = $pdo->prepare($sql_update);
            $query_update->bindParam(':cantidad', $nueva_cantidad);
            $query_update->bindParam(':id_carrito', $id_carrito);
            $query_update->execute();
            echo "success";
        } else {
            // Si la cantidad es 1, eliminar el producto del carrito
            $sql_delete = "DELETE FROM tb_carrito WHERE id_carrito = :id_carrito";
            $query_delete = $pdo->prepare($sql_delete);
            $query_delete->bindParam(':id_carrito', $id_carrito);
            $query_delete->execute();
            echo "removed";
        }
    } else {
        echo "not_found";
    }
} catch (Exception $e) {
    echo "error: " . $e->getMessage();
}

<?php

include('app/config.php');

// 1. Obtener una categoría válida
$sql_cat = "SELECT id_categoria FROM tb_categorias LIMIT 1";
$query_cat = $pdo->prepare($sql_cat);
$query_cat->execute();
$categoria = $query_cat->fetch(PDO::FETCH_ASSOC);

if (!$categoria) {
    die("Error: No hay categorías registradas en la base de datos.");
}
$id_categoria = $categoria['id_categoria'];

// 2. Obtener un usuario válido
$sql_user = "SELECT id_usuario FROM tb_usuarios LIMIT 1";
$query_user = $pdo->prepare($sql_user);
$query_user->execute();
$usuario = $query_user->fetch(PDO::FETCH_ASSOC);

if (!$usuario) {
    die("Error: No hay usuarios registrados en la base de datos.");
}
$id_usuario = $usuario['id_usuario'];

// 3. Datos del producto de prueba (con STOCK BAJO para disparar notificación)
$nombre = "Producto de Prueba STOCK BAJO " . rand(100, 999);
$codigo = "P-" . rand(10000, 99999);
$descripcion = "Producto generado automáticamente para probar notificaciones AJAX.";
$stock = 2; // Menor al mínimo
$stock_minimo = 5;
$stock_maximo = 20;
$precio_compra = 100;
$precio_venta = 150;
$fecha_ingreso = date('Y-m-d');
$imagen = "";

$sentencia = $pdo->prepare("INSERT INTO tb_almacen 
       (codigo, nombre, descripcion, stock, stock_minimo, stock_maximo, precio_compra, precio_venta, fecha_ingreso, imagen, id_usuario, id_categoria, fyh_creacion) 
VALUES (:codigo, :nombre, :descripcion, :stock, :stock_minimo, :stock_maximo, :precio_compra, :precio_venta, :fecha_ingreso, :imagen, :id_usuario, :id_categoria, :fyh_creacion)");

$sentencia->bindParam('codigo', $codigo);
$sentencia->bindParam('nombre', $nombre);
$sentencia->bindParam('descripcion', $descripcion);
$sentencia->bindParam('stock', $stock);
$sentencia->bindParam('stock_minimo', $stock_minimo);
$sentencia->bindParam('stock_maximo', $stock_maximo);
$sentencia->bindParam('precio_compra', $precio_compra);
$sentencia->bindParam('precio_venta', $precio_venta);
$sentencia->bindParam('fecha_ingreso', $fecha_ingreso);
$sentencia->bindParam('imagen', $imagen);
$sentencia->bindParam('id_usuario', $id_usuario);
$sentencia->bindParam('id_categoria', $id_categoria);
$sentencia->bindParam('fyh_creacion', $fechaHora);

if($sentencia->execute()){
    echo "<h1>✅ Registro de Prueba Exitoso</h1>";
    echo "<p>Se ha creado el producto: <b>$nombre</b> con stock de <b>$stock</b> (Mínimo: $stock_minimo).</p>";
    echo "<p><b>Instrucciones:</b> Quédate en el Dashboard o cualquier página. En máximo 30 segundos debería aparecer el <b>Toast de SweetAlert2</b> y actualizarse el badge de la campana.</p>";
}else{
    echo "Error al crear el producto de prueba.";
}

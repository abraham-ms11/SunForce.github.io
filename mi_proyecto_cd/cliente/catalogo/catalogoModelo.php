<?php
session_start();
require_once('../../tools/mypathdb.php');
 
if (!isset($_SESSION['cliente_id'])) {
    die(json_encode(["error" => "session"]));
}
$usuario_id = (int)$_SESSION['cliente_id'];
 
if (!isset($_GET['option'])) die(json_encode(["error" => "4"]));
$option = $_GET['option'];
 
// ==============================
// CONFIRMAR PEDIDO
// ==============================
if ($option == "confirmarPedido") {
    $input = json_decode(file_get_contents('php://input'), true);
    $items = $input['items'] ?? [];
 
    if (empty($items)) {
        die(json_encode(["error" => "1", "mensaje" => "Carrito vacío"]));
    }
 
    $total = 0;
    $validados = [];
 
    foreach ($items as $item) {
        $id      = (int)$item['id'];
        $tipo    = $item['tipo'];
        $cantidad = (int)$item['cantidad'];
        $tabla   = ($tipo == 'cd') ? 'cds' : (($tipo == 'vinilo') ? 'vinilos' : 'instrumentos');
 
        $stmt = mysqli_prepare($conn, "SELECT nombre, precio, cantidad_disponible FROM `$tabla` WHERE id=? AND status=1 LIMIT 1");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        $res  = mysqli_stmt_get_result($stmt);
        $prod = mysqli_fetch_assoc($res);
 
        if (!$prod) {
            die(json_encode(["error" => "2", "mensaje" => "Producto no encontrado"]));
        }
        if ($prod['cantidad_disponible'] < $cantidad) {
            die(json_encode(["error" => "3", "mensaje" => "Sin stock suficiente para: " . $prod['nombre']]));
        }
 
        $total += $prod['precio'] * $cantidad;
        $validados[] = [
            'id'      => $id,
            'tipo'    => $tipo,
            'tabla'   => $tabla,
            'nombre'  => $prod['nombre'],
            'precio'  => $prod['precio'],
            'cantidad'=> $cantidad
        ];
    }
 
    // Crear pedido
    $stmt = mysqli_prepare($conn, "INSERT INTO pedidos (usuario_id, total, status, fecha) VALUES (?, ?, 1, NOW())");
    mysqli_stmt_bind_param($stmt, "id", $usuario_id, $total);
    mysqli_stmt_execute($stmt);
    $pedido_id = mysqli_insert_id($conn);
 
    // Insertar detalle y descontar stock
    foreach ($validados as $item) {
        $stmt = mysqli_prepare($conn, "INSERT INTO pedido_detalle (pedido_id, producto_id, tipo, nombre, precio, cantidad) VALUES (?,?,?,?,?,?)");
        mysqli_stmt_bind_param($stmt, "iissdi", $pedido_id, $item['id'], $item['tipo'], $item['nombre'], $item['precio'], $item['cantidad']);
        mysqli_stmt_execute($stmt);
 
        $stmt = mysqli_prepare($conn, "UPDATE `{$item['tabla']}` SET cantidad_disponible = cantidad_disponible - ? WHERE id=?");
        mysqli_stmt_bind_param($stmt, "ii", $item['cantidad'], $item['id']);
        mysqli_stmt_execute($stmt);
    }
 
    mysqli_close($conn);
    die(json_encode(["exito" => "1", "pedido_id" => $pedido_id]));
}
?>
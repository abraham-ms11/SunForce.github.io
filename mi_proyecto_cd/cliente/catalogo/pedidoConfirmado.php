<?php
session_start();
if (!isset($_SESSION['cliente_id'])) {
    header("Location: ../login/index.php"); exit();
}
require_once('../../tools/mypathdb.php');
 
$pedido_id  = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$usuario_id = (int)$_SESSION['cliente_id'];
 
$stmt = mysqli_prepare($conn, "SELECT * FROM pedidos WHERE id=? AND usuario_id=? LIMIT 1");
mysqli_stmt_bind_param($stmt, "ii", $pedido_id, $usuario_id);
mysqli_stmt_execute($stmt);
$res    = mysqli_stmt_get_result($stmt);
$pedido = mysqli_fetch_assoc($res);
if (!$pedido) { echo "Pedido no encontrado."; exit(); }
 
$stmt2   = mysqli_prepare($conn, "SELECT * FROM pedido_detalle WHERE pedido_id=?");
mysqli_stmt_bind_param($stmt2, "i", $pedido_id);
mysqli_stmt_execute($stmt2);
$detalle = mysqli_stmt_get_result($stmt2);
mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pedido Confirmado</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style> body { background:#f4f6f9; } </style>
</head>
<body>
<div class="container py-5" style="max-width:600px">
    <div class="card border-0 shadow-sm text-center p-4">
        <i class="bi bi-check-circle-fill text-success mb-3" style="font-size:4rem"></i>
        <h3 class="fw-bold">¡Pedido confirmado!</h3>
        <p class="text-muted">Gracias <strong><?php echo htmlspecialchars($_SESSION['cliente_nombre']); ?></strong>, tu pedido <strong>#<?php echo $pedido_id; ?></strong> fue registrado.</p>
 
        <table class="table text-start mt-3">
            <thead><tr><th>Producto</th><th>Cant.</th><th>Subtotal</th></tr></thead>
            <tbody>
            <?php while($d = mysqli_fetch_assoc($detalle)) { ?>
                <tr>
                    <td>
                        <?php echo htmlspecialchars($d['nombre']); ?>
                        <small class="text-muted text-capitalize">(<?php echo $d['tipo']; ?>)</small>
                    </td>
                    <td><?php echo $d['cantidad']; ?></td>
                    <td>$<?php echo number_format($d['precio'] * $d['cantidad'], 2); ?></td>
                </tr>
            <?php } ?>
            </tbody>
            <tfoot>
                <tr class="fw-bold">
                    <td colspan="2">Total</td>
                    <td>$<?php echo number_format($pedido['total'], 2); ?></td>
                </tr>
            </tfoot>
        </table>
 
        <a href="index.php" class="btn btn-dark mt-2">
            <i class="bi bi-shop me-2"></i>Seguir comprando
        </a>
    </div>
</div>
</body>
</html>
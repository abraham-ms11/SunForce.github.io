<?php
require_once('../../tools/mypathdb.php');
 
if (!isset($_GET['option'])) {
    die(json_encode(["error" => "4", "detalle" => "Falta option"]));
}
$option = $_GET['option'];
 
// ==============================
// INCLUIR
// ==============================
if ($option == "incluir") {
    $nombre      = trim($_POST['nombre']);
    $artista     = trim($_POST['artista']);
    $descripcion = trim($_POST['descripcion']);
    $cantidad    = (int)$_POST['cantidad_disponible'];
    $precio      = floatval($_POST['precio']);
    $status      = (int)$_POST['status'];
 
    if (!preg_match('/^[a-zA-ZñÑáéíóúü0-9 \-]+$/', $nombre)) {
        die(json_encode(["error" => "3"]));
    }
    if (empty($nombre) || empty($artista) || empty($descripcion) || $cantidad < 0 || $precio < 0) {
        die(json_encode(["error" => "2"]));
    }
 
    $nombreImagen = "";
    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] == 0) {
        $dir = "../../img/";
        if (!is_dir($dir)) mkdir($dir, 0777, true);
        $nombreImagen = time() . "_" . basename($_FILES['imagen']['name']);
        move_uploaded_file($_FILES['imagen']['tmp_name'], $dir . $nombreImagen);
    }
 
    $stmt = mysqli_prepare($conn, "SELECT id FROM vinilos WHERE nombre = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt, "s", $nombre);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    if ($res && mysqli_num_rows($res) > 0) die(json_encode(["error" => "1"]));
 
    $sql  = "INSERT INTO `vinilos` (`nombre`, `artista`, `descripcion`, `fecha`, `cantidad_disponible`, `precio`, `imagen`, `status`)
             VALUES (?, ?, ?, CURDATE(), ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sssidsi", $nombre, $artista, $descripcion, $cantidad, $precio, $nombreImagen, $status);
 
    if (mysqli_stmt_execute($stmt)) {
        mysqli_close($conn); die(json_encode(["exito" => "1"]));
    } else {
        $d = mysqli_error($conn); mysqli_close($conn);
        die(json_encode(["error" => "5", "detalle" => $d]));
    }
}
 
// ==============================
// MODIFICAR CONSULTAR
// ==============================
if ($option == "modificarConsultar") {
    $clave = intval($_GET['id']);
    $stmt  = mysqli_prepare($conn, "SELECT * FROM vinilos WHERE id = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt, "i", $clave);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    if (!$res || mysqli_num_rows($res) == 0) die(json_encode(["error" => "2"]));
    $data = mysqli_fetch_assoc($res);
    mysqli_close($conn);
    die(json_encode([
        "exito"               => "1",
        "id"                  => $data['id'],
        "nombre"              => $data['nombre'],
        "artista"             => $data['artista'],
        "descripcion"         => $data['descripcion'],
        "cantidad_disponible" => $data['cantidad_disponible'],
        "precio"              => $data['precio'],
        "fecha"               => $data['fecha'],
        "imagen"              => $data['imagen'],
        "status"              => $data['status']
    ]));
}
 
// ==============================
// MODIFICAR
// ==============================
if ($option == "modificar") {
    $clave       = intval($_POST['id']);
    $nombre      = trim($_POST['nombre']);
    $artista     = trim($_POST['artista']);
    $descripcion = trim($_POST['descripcion']);
    $cantidad    = intval($_POST['cantidad_disponible']);
    $precio      = floatval($_POST['precio']);
    $status      = intval($_POST['status']);
 
    if (empty($nombre) || empty($artista) || empty($descripcion)) {
        die(json_encode(["error" => "3", "mensaje" => "Campos vacíos"]));
    }
 
    // Obtener imagen actual de la BD
    $stmt = mysqli_prepare($conn, "SELECT imagen FROM vinilos WHERE id = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt, "i", $clave);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    if (!$res || mysqli_num_rows($res) == 0) die(json_encode(["error" => "2", "mensaje" => "Vinilo no encontrado"]));
    $actual       = mysqli_fetch_assoc($res);
    $nombreImagen = $actual['imagen'];
 
    // Solo reemplazar imagen si se sube una nueva
    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] == 0) {
        $dir = "../../img/";
        if (!is_dir($dir)) mkdir($dir, 0777, true);
        if ($nombreImagen != "" && file_exists($dir . $nombreImagen)) unlink($dir . $nombreImagen);
        $nombreImagen = time() . "_" . basename($_FILES['imagen']['name']);
        move_uploaded_file($_FILES['imagen']['tmp_name'], $dir . $nombreImagen);
    } else {
        // Conservar imagen anterior desde campo hidden
        $nombreImagen = isset($_POST['imagenActualHidden']) && $_POST['imagenActualHidden'] != ""
            ? $_POST['imagenActualHidden']
            : $actual['imagen'];
    }
 
    $sql  = "UPDATE vinilos SET nombre=?, artista=?, descripcion=?, cantidad_disponible=?, precio=?, status=?, imagen=? WHERE id=?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sssidisi", $nombre, $artista, $descripcion, $cantidad, $precio, $status, $nombreImagen, $clave);
 
    if (mysqli_stmt_execute($stmt)) {
        mysqli_close($conn); die(json_encode(["exito" => "1"]));
    } else {
        $msg = mysqli_error($conn); mysqli_close($conn);
        die(json_encode(["error" => "4", "mensaje" => $msg]));
    }
}
 
// ==============================
// ELIMINAR (borrado físico)
// ==============================
if ($option == "eliminar") {
    $clave = intval($_GET['id']);
 
    $stmt = mysqli_prepare($conn, "SELECT imagen FROM vinilos WHERE id = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt, "i", $clave);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    if (!$res || mysqli_num_rows($res) == 0) die(json_encode(["error" => "1"]));
    $data = mysqli_fetch_assoc($res);
 
    if (!empty($data['imagen'])) {
        $ruta = "../../img/" . $data['imagen'];
        if (file_exists($ruta)) unlink($ruta);
    }
 
    $stmt = mysqli_prepare($conn, "DELETE FROM vinilos WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $clave);
 
    if (mysqli_stmt_execute($stmt)) {
        mysqli_close($conn); die(json_encode(["exito" => "1"]));
    } else {
        mysqli_close($conn); die(json_encode(["error" => "4"]));
    }
}
?>
 
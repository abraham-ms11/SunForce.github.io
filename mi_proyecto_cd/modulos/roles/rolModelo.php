<?php
require_once('../../tools/mypathdb.php');
 
$option = $_GET['option'] ?? '';
 
// ==============================
// INCLUIR
// ==============================
if ($option == "incluir") {
 
    $nombre      = trim($_POST['nombre'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');
    $accesos     = trim($_POST['accesos'] ?? '');
    $status      = intval($_POST['status'] ?? 1);
 
    // Validar campos vacíos
    if (empty($nombre) || empty($descripcion) || empty($accesos)) {
        die(json_encode(["error" => "2"]));
    }
 
    // Validar nombre (solo letras, espacios y tildes)
    if (!preg_match('/^[a-zA-ZñÑáéíóúüÁÉÍÓÚÜ ]+$/', $nombre)) {
        die(json_encode(["error" => "3"]));
    }
 
    // Verificar si ya existe
    $stmt = mysqli_prepare($conn, "SELECT id FROM roles WHERE nombre = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt, "s", $nombre);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    if (mysqli_num_rows($res) > 0) {
        die(json_encode(["error" => "1"]));
    }
 
    $stmt = mysqli_prepare($conn,
        "INSERT INTO roles (nombre, descripcion, accesos, fecha, status)
         VALUES (?, ?, ?, NOW(), ?)"
    );
    mysqli_stmt_bind_param($stmt, "sssi", $nombre, $descripcion, $accesos, $status);
 
    if (mysqli_stmt_execute($stmt)) {
        mysqli_close($conn);
        die(json_encode(["exito" => "1"]));
    } else {
        mysqli_close($conn);
        die(json_encode(["error" => "4"]));
    }
}
 
// ==============================
// CONSULTAR
// ==============================
if ($option == "consultar") {
 
    $clave = intval($_GET['id'] ?? 0);
 
    $stmt = mysqli_prepare($conn, "SELECT * FROM roles WHERE id = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt, "i", $clave);
    mysqli_stmt_execute($stmt);
    $res  = mysqli_stmt_get_result($stmt);
    $data = mysqli_fetch_assoc($res);
 
    if (!$data) {
        die(json_encode(["error" => "2"]));
    }
 
    if ((int)$data['status'] == 2) {
        die(json_encode(["error" => "1"]));
    }
 
    mysqli_close($conn);
    die(json_encode([
        "exito"       => "1",
        "id"          => $data['id'],
        "nombre"      => $data['nombre'],
        "descripcion" => $data['descripcion'],
        "accesos"     => $data['accesos'],
        "fecha"       => $data['fecha'],
        "status"      => $data['status']
    ]));
}
 
// ==============================
// MODIFICAR CONSULTAR (llenar modal)
// ==============================
if ($option == "modificarConsultar") {
 
    $clave = intval($_GET['id'] ?? 0);
 
    $stmt = mysqli_prepare($conn, "SELECT * FROM roles WHERE id = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt, "i", $clave);
    mysqli_stmt_execute($stmt);
    $res  = mysqli_stmt_get_result($stmt);
    $data = mysqli_fetch_assoc($res);
 
    if (!$data) {
        die(json_encode(["error" => "2"]));
    }
 
    mysqli_close($conn);
    die(json_encode([
        "exito"       => "1",
        "id"          => $data['id'],
        "nombre"      => $data['nombre'],
        "descripcion" => $data['descripcion'],
        "accesos"     => $data['accesos'],
        "fecha"       => $data['fecha'],
        "status"      => $data['status']
    ]));
}
 
// ==============================
// MODIFICAR
// ==============================
if ($option == "modificar") {
 
    $clave       = intval($_POST['id'] ?? 0);
    $nombre      = trim($_POST['nombre'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');
    $accesos     = trim($_POST['accesos'] ?? '');
    $status      = intval($_POST['status'] ?? 1);
 
    if (empty($nombre) || empty($descripcion) || empty($accesos)) {
        die(json_encode(["error" => "3", "mensaje" => "Campos vacíos"]));
    }
 
    // Verificar que exista
    $stmt = mysqli_prepare($conn, "SELECT id FROM roles WHERE id = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt, "i", $clave);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    if (mysqli_num_rows($res) == 0) {
        die(json_encode(["error" => "2", "mensaje" => "Rol no encontrado"]));
    }
 
    $stmt = mysqli_prepare($conn,
        "UPDATE roles SET nombre = ?, descripcion = ?, accesos = ?, status = ? WHERE id = ?"
    );
    mysqli_stmt_bind_param($stmt, "sssii", $nombre, $descripcion, $accesos, $status, $clave);
 
    if (mysqli_stmt_execute($stmt)) {
        mysqli_close($conn);
        die(json_encode(["exito" => "1"]));
    } else {
        $err = mysqli_error($conn);
        mysqli_close($conn);
        die(json_encode(["error" => "4", "mensaje" => $err]));
    }
}
 
// ==============================
// ELIMINAR
// ==============================
if ($option == "eliminar") {
 
    $clave = intval($_GET['id'] ?? 0);
 
    $stmt = mysqli_prepare($conn, "SELECT id FROM roles WHERE id = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt, "i", $clave);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    if (mysqli_num_rows($res) == 0) {
        die(json_encode(["error" => "1", "mensaje" => "Rol no encontrado"]));
    }
 
    $stmt = mysqli_prepare($conn, "DELETE FROM roles WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $clave);
 
    if (mysqli_stmt_execute($stmt)) {
        mysqli_close($conn);
        die(json_encode(["exito" => "1"]));
    } else {
        $err = mysqli_error($conn);
        mysqli_close($conn);
        die(json_encode(["error" => "4", "mensaje" => $err]));
    }
}
?>
<?php
error_reporting(0);
ini_set('display_errors', 0);
if (session_status() === PHP_SESSION_NONE) session_start();
require_once('../../tools/mypathdb.php');
 
$option = $_GET['option'] ?? '';
 
// ==============================
// LOGIN
// ==============================
if ($option == "buscar") {
 
    $email    = trim($_POST['loginEmail'] ?? '');
    $password = trim($_POST['loginPassword'] ?? '');
 
    if (empty($email) || empty($password)) {
        echo json_encode(["error" => 2]);
        exit();
    }
 
    $stmt = mysqli_prepare($conn,
        "SELECT u.id, u.nombre, u.email, u.password, u.rolid, r.nombre AS rol, r.accesos
         FROM usuarios u
         INNER JOIN roles r ON u.rolid = r.id
         WHERE u.email = ?
         AND u.status = 1
         LIMIT 1"
    );
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);
 
    if (mysqli_num_rows($resultado) == 0) {
        echo json_encode(["error" => 1]);
        exit();
    }
 
    $usuario = mysqli_fetch_assoc($resultado);
 
    if (!password_verify($password, $usuario['password'])) {
        echo json_encode(["error" => 1]);
        exit();
    }
 
    // Destruir sesión anterior primero
    session_unset();
    session_destroy();
    session_start();
 
    // Sesión unificada
    $_SESSION['idusuario']      = $usuario['id'];
    $_SESSION['nombre']         = $usuario['nombre'];
    $_SESSION['rol']            = $usuario['rol'];
    $_SESSION['rolid']          = (int)$usuario['rolid'];
    $_SESSION['cliente_id']     = $usuario['id'];
    $_SESSION['cliente_nombre'] = $usuario['nombre'];
    $_SESSION['cliente_email']  = $usuario['email'];
 
    $accesos = explode(",", $usuario['accesos']);
    $accesos = array_map(fn($a) => trim(strtolower($a)), $accesos);
    $_SESSION['accesos'] = $accesos;
 
    // Redirección por rolid
    $redirect = ((int)$usuario['rolid'] === 5)
        ? '/mi_proyecto_cd/cliente/catalogo/index.php'
        : '/mi_proyecto_cd/modulos/home/';
 
    // Guardar sesión antes de responder
    session_write_close();
 
    mysqli_close($conn);
 
    echo json_encode([
        "exito"    => 1,
        "nombre"   => $usuario['nombre'],
        "rol"      => $usuario['rol'],
        "redirect" => $redirect
    ]);
}
 
// ==============================
// REGISTRAR (solo clientes)
// ==============================
if ($option == "registrar") {
 
    $nombre    = trim($_POST['nombre'] ?? '');
    $direccion = trim($_POST['direccion'] ?? '');
    $email     = trim($_POST['email'] ?? '');
    $password  = password_hash(trim($_POST['password'] ?? ''), PASSWORD_DEFAULT);
    $rolid     = 5;
    $status    = 1;
 
    if (empty($nombre) || empty($direccion) || empty($email)) {
        echo json_encode(["error" => 2]);
        exit();
    }
 
    $stmt = mysqli_prepare($conn, "SELECT id FROM usuarios WHERE email = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    if (mysqli_num_rows($res) > 0) {
        echo json_encode(["error" => 1]);
        exit();
    }
 
    $stmt = mysqli_prepare($conn,
        "INSERT INTO usuarios (nombre, direccion, email, password, rolid, fecha, status)
         VALUES (?, ?, ?, ?, ?, NOW(), ?)"
    );
    mysqli_stmt_bind_param($stmt, "ssssii", $nombre, $direccion, $email, $password, $rolid, $status);
 
    if (mysqli_stmt_execute($stmt)) {
        $nuevo_id = mysqli_insert_id($conn);
 
        session_unset();
        session_destroy();
        session_start();
 
        $_SESSION['idusuario']      = $nuevo_id;
        $_SESSION['nombre']         = $nombre;
        $_SESSION['rol']            = 'Cliente';
        $_SESSION['rolid']          = 5;
        $_SESSION['cliente_id']     = $nuevo_id;
        $_SESSION['cliente_nombre'] = $nombre;
        $_SESSION['cliente_email']  = $email;
        $_SESSION['accesos']        = ['cliente'];
 
        session_write_close();
        mysqli_close($conn);
 
        echo json_encode([
            "exito"    => 1,
            "redirect" => '/mi_proyecto_cd/cliente/catalogo/index.php'
        ]);
    } else {
        $err = mysqli_error($conn);
        mysqli_close($conn);
        echo json_encode(["error" => 5, "detalle" => $err]);
    }
}
?>
<?php
ini_set('display_errors', 0);
error_reporting(0);
header('Content-Type: application/json; charset=utf-8');
require_once("../../tools/mypathdb.php");
mysqli_report(MYSQLI_REPORT_OFF);

if (!isset($_GET["option"])) {
    die(json_encode(["error" => "9"]));
}

$option = $_GET["option"];

if ($option == "listarRoles") {
    $resultado = mysqli_query($conn, "SELECT id, nombre FROM roles ORDER BY nombre ASC");
    $lista = [];
    while ($fila = mysqli_fetch_assoc($resultado)) {
        $lista[] = ["id" => $fila["id"], "nombre" => $fila["nombre"]];
    }
    mysqli_close($conn);
    die(json_encode(["exito" => "1", "roles" => $lista]));
}

if ($option == "incluir") {
    $nombre = mysqli_real_escape_string($conn, trim($_POST["nombre"]));
    $direccion = mysqli_real_escape_string($conn, trim($_POST["direccion"]));
    $email = mysqli_real_escape_string($conn, trim($_POST["email"]));
    $password = $_POST["password"];
    $rolid = intval($_POST["rolid"]);
    $status = intval($_POST["status"]);

    $validaNombre = preg_match('/^[\p{L} ]+$/u', $nombre);
    $validaDireccion = preg_match('/^[a-zA-Z0-9#.,\- ]+$/', $direccion);
    $validaEmail = filter_var($email, FILTER_VALIDATE_EMAIL);

    if (empty($nombre) || empty($direccion) || empty($email) || empty($password) || $rolid <= 0) {
        die(json_encode(["error" => "2"]));
    }

    if (!$validaNombre || !$validaDireccion || !$validaEmail) {
        die(json_encode(["error" => "3"]));
    }

    if (strlen($password) < 6) {
        die(json_encode(["error" => "4"]));
    }

    $verificar = mysqli_query($conn, "SELECT id FROM usuarios WHERE email = '$email' LIMIT 1");
    if ($verificar && mysqli_num_rows($verificar) > 0) {
        die(json_encode(["error" => "1"]));
    }

    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    $consultaId = mysqli_query($conn, "SELECT IFNULL(MAX(id), 0) + 1 AS next_id FROM usuarios");
    if (!$consultaId) {
        $errorMsg = mysqli_error($conn);
        mysqli_close($conn);
        die(json_encode(["error" => "5", "mensaje" => $errorMsg]));
    }
    $filaId = mysqli_fetch_assoc($consultaId);
    $nextId = intval($filaId["next_id"]);

    $sql = "INSERT INTO usuarios (id, nombre, direccion, email, password, rolid, fecha, status)
            VALUES ($nextId, '$nombre', '$direccion', '$email', '$passwordHash', $rolid, NOW(), $status)";

    if (mysqli_query($conn, $sql)) {
        mysqli_close($conn);
        die(json_encode(["exito" => "1"]));
    }

    $errorMsg = mysqli_error($conn);
    mysqli_close($conn);
    die(json_encode(["error" => "5", "mensaje" => $errorMsg]));
}

if ($option == "modificarConsultar") {
    $clave = intval($_GET["id"]);

    $sql = "SELECT id, nombre, direccion, email, rolid, fecha, status FROM usuarios WHERE id = $clave";
    $resultado = mysqli_query($conn, $sql);

    if (!$resultado || mysqli_num_rows($resultado) == 0) {
        die(json_encode(["error" => "2"]));
    }

    $data = mysqli_fetch_assoc($resultado);
    mysqli_close($conn);

    die(json_encode([
        "exito" => "1",
        "id" => $data["id"],
        "nombre" => $data["nombre"],
        "direccion" => $data["direccion"],
        "email" => $data["email"],
        "rolid" => $data["rolid"],
        "fecha" => $data["fecha"],
        "status" => $data["status"]
    ]));
}

if ($option == "modificar") {
    $clave = intval($_POST["id"]);
    $nombre = mysqli_real_escape_string($conn, trim($_POST["nombre"]));
    $direccion = mysqli_real_escape_string($conn, trim($_POST["direccion"]));
    $email = mysqli_real_escape_string($conn, trim($_POST["email"]));
    $password = isset($_POST["password"]) ? $_POST["password"] : "";
    $rolid = intval($_POST["rolid"]);
    $status = intval($_POST["status"]);

    $validaNombre = preg_match('/^[\p{L} ]+$/u', $nombre);
    $validaDireccion = preg_match('/^[a-zA-Z0-9#.,\- ]+$/', $direccion);
    $validaEmail = filter_var($email, FILTER_VALIDATE_EMAIL);

    if (empty($nombre) || empty($direccion) || empty($email) || $rolid <= 0) {
        die(json_encode(["error" => "3"]));
    }

    if (!$validaNombre || !$validaDireccion || !$validaEmail) {
        die(json_encode(["error" => "3"]));
    }

    $verificar = mysqli_query($conn, "SELECT id FROM usuarios WHERE id = $clave");
    if (!$verificar || mysqli_num_rows($verificar) == 0) {
        die(json_encode(["error" => "2"]));
    }

    $verEmail = mysqli_query($conn, "SELECT id FROM usuarios WHERE email = '$email' AND id <> $clave LIMIT 1");
    if ($verEmail && mysqli_num_rows($verEmail) > 0) {
        die(json_encode(["error" => "1"]));
    }

    if (!empty($password)) {
        if (strlen($password) < 6) {
            die(json_encode(["error" => "4"]));
        }

        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        $sql = "UPDATE usuarios
                SET nombre = '$nombre',
                    direccion = '$direccion',
                    email = '$email',
                    password = '$passwordHash',
                    rolid = $rolid,
                    status = $status
                WHERE id = $clave";
    } else {
        $sql = "UPDATE usuarios
                SET nombre = '$nombre',
                    direccion = '$direccion',
                    email = '$email',
                    rolid = $rolid,
                    status = $status
                WHERE id = $clave";
    }

    if (mysqli_query($conn, $sql)) {
        mysqli_close($conn);
        die(json_encode(["exito" => "1"]));
    }

    $errorMsg = mysqli_error($conn);
    mysqli_close($conn);
    die(json_encode(["error" => "5", "mensaje" => $errorMsg]));
}

if ($option == "eliminar") {
    $clave = intval($_GET["id"]);

    $verificar = mysqli_query($conn, "SELECT id FROM usuarios WHERE id = $clave");
    if (!$verificar || mysqli_num_rows($verificar) == 0) {
        die(json_encode(["error" => "1"]));
    }

    $sql = "DELETE FROM usuarios WHERE id = $clave";

    if (mysqli_query($conn, $sql)) {
        mysqli_close($conn);
        die(json_encode(["exito" => "1"]));
    }

    $errorMsg = mysqli_error($conn);
    mysqli_close($conn);
    die(json_encode(["error" => "5", "mensaje" => $errorMsg]));
}
?>

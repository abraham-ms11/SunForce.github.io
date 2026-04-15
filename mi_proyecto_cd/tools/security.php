<?php
// Iniciar sesión
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Validar sesión
if (!isset($_SESSION['idusuario'])) {
    header("Location: /mi_proyecto_cd/modulos/login/");
    exit();
}

// 🔥 VALIDAR ROL (IMPORTANTE)
$rol = $_SESSION['rol'] ?? '';

// Detectar módulo
$ruta   = $_SERVER['PHP_SELF'];
$modulo = '';

$modulos_disponibles = [
    'home', 'dashboard', 'usuarios', 'roles', 'cds',
    'vinilos', 'instrumentos', 'pedidos', 'categorias', 'cliente'
];

foreach ($modulos_disponibles as $m) {
    if (stripos($ruta, '/' . $m . '/') !== false) {
        $modulo = $m;
        break;
    }
}

// Accesos
$accesos = $_SESSION['accesos'] ?? [];

// 🔥 VALIDACIÓN CORREGIDA
if (!empty($modulo) && $modulo !== 'home') {

    // 🔹 SI ES CLIENTE → SOLO CATÁLOGO
    if ($rol === 'cliente') {

        if ($modulo !== 'cliente') {
            header("Location: /mi_proyecto_cd/cliente/catalogo/index.php");
            exit();
        }

    }

    // 🔹 SI ES ADMIN → VALIDAR ACCESOS
    if ($rol === 'admin') {

        if (!in_array(strtolower($modulo), $accesos)) {
            header("Location: /mi_proyecto_cd/modulos/home/");
            exit();
        }

    }
}
?>
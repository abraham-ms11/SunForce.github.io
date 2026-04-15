<?php
session_start();

session_unset();
session_destroy();

// 🔒 Evitar caché
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

// 🔁 Redirección
header("Location: /mi_proyecto_cd/modulos/login/");
exit();
?>
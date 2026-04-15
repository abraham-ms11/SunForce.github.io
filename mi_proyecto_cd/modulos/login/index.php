<?php
if (session_status() === PHP_SESSION_NONE) session_start();
 
// Limpiar sesión anterior siempre que se cargue el login
session_unset();
session_destroy();
session_start();
 
// Si ya hay sesión activa redirigir según rol
if (isset($_SESSION['idusuario'])) {
    $accesos = $_SESSION['accesos'] ?? [];
    if ((int)$_SESSION['rolid'] === 5) {
        header("Location: /mi_proyecto_cd/cliente/catalogo/index.php");
    } else {
        header("Location: /mi_proyecto_cd/modulos/home/");
    }
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sun Force Music - Acceso</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
    :root {
        --sfm-orange: #F5A623;
        --sfm-purple: #2D2D7B;
        --sfm-orange-dark: #D4881A;
    }

    body {
        background: linear-gradient(135deg, var(--sfm-purple) 0%, #3D3D9B 100%);
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .login-card {
        width: 100%;
        max-width: 420px;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 8px 40px rgba(0, 0, 0, 0.3);
        border: none;
    }

    .login-header {
        background: var(--sfm-purple);
        padding: 32px 24px 24px;
        text-align: center;
        border-bottom: 3px solid var(--sfm-orange);
    }

    .login-header img {
        height: 80px;
    }

    .login-header h4 {
        color: #fff;
        font-weight: 700;
        margin-top: 12px;
    }

    .login-header p {
        color: rgba(255, 255, 255, 0.6);
        font-size: .9rem;
    }

    .tab-btn {
        flex: 1;
        border: none;
        background: none;
        padding: 12px;
        font-size: .95rem;
        color: #888;
        border-bottom: 2px solid transparent;
        transition: all .2s;
    }

    .tab-btn.active {
        color: var(--sfm-purple);
        border-bottom: 2px solid var(--sfm-orange);
        font-weight: 600;
    }

    .btn-sfm {
        background: var(--sfm-orange);
        border: none;
        color: #fff;
        font-weight: 700;
        padding: 12px;
    }

    .btn-sfm:hover {
        background: var(--sfm-orange-dark);
        color: #fff;
    }

    .form-control:focus {
        border-color: var(--sfm-orange);
        box-shadow: 0 0 0 .2rem rgba(245, 166, 35, .2);
    }

    .msg-error {
        color: #dc3545;
        font-size: .88rem;
    }

    .msg-success {
        color: #198754;
        font-size: .88rem;
    }
    </style>
</head>

<body>
    <div class="login-card card mx-3">
        <div class="login-header">
            <img src="../../img/SunForceLogo.png" alt="Sun Force Music">
            <h4>Sun Force Music</h4>
            <p>Tu tienda de música favorita</p>
        </div>
        <div class="card-body p-4">
            <div class="d-flex border-bottom mb-4">
                <button class="tab-btn active" id="tabLogin" onclick="switchTab('login')">Iniciar sesión</button>
                <button class="tab-btn" id="tabRegister" onclick="switchTab('register')">Registrarse</button>
            </div>

            <!-- LOGIN -->
            <div id="formLoginDiv">
                <div id="msgLogin" class="mb-3"></div>
                <div class="mb-3">
                    <label class="form-label">Correo electrónico</label>
                    <input type="email" class="form-control" id="loginEmail" name="loginEmail"
                        placeholder="correo@ejemplo.com">
                </div>
                <div class="mb-4">
                    <label class="form-label">Contraseña</label>
                    <input type="password" class="form-control" id="loginPassword" name="loginPassword"
                        placeholder="••••••••">
                </div>
                <button class="btn btn-sfm w-100 rounded-3" onclick="Login()">
                    <i class="bi bi-box-arrow-in-right me-2"></i>Entrar
                </button>
            </div>

            <!-- REGISTRO -->
            <div id="formRegisterDiv" style="display:none">
                <div id="msgRegister" class="mb-3"></div>
                <div class="mb-3">
                    <label class="form-label">Nombre completo</label>
                    <input type="text" class="form-control" id="regNombre" placeholder="Tu nombre">
                </div>
                <div class="mb-3">
                    <label class="form-label">Dirección</label>
                    <input type="text" class="form-control" id="regDireccion" placeholder="Tu dirección">
                </div>
                <div class="mb-3">
                    <label class="form-label">Correo electrónico</label>
                    <input type="email" class="form-control" id="regEmail" placeholder="correo@ejemplo.com">
                </div>
                <div class="mb-4">
                    <label class="form-label">Contraseña</label>
                    <input type="password" class="form-control" id="regPassword" placeholder="••••••••">
                </div>
                <button class="btn btn-sfm w-100 rounded-3" onclick="Registrar()">
                    <i class="bi bi-person-plus me-2"></i>Crear cuenta
                </button>
            </div>

        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <script>
    function switchTab(tab) {
        let isLogin = tab === 'login';
        document.getElementById('formLoginDiv').style.display = isLogin ? 'block' : 'none';
        document.getElementById('formRegisterDiv').style.display = isLogin ? 'none' : 'block';
        document.getElementById('tabLogin').classList.toggle('active', isLogin);
        document.getElementById('tabRegister').classList.toggle('active', !isLogin);
    }

    function Login() {
        let email = $("#loginEmail").val().trim();
        let password = $("#loginPassword").val().trim();
        let msg = document.getElementById('msgLogin');

        if (!email || !password) {
            msg.innerHTML = '<p class="msg-error">Complete todos los campos.</p>';
            return;
        }

        $.ajax({
            url: "loginModelo.php?option=buscar",
            type: "POST",
            data: {
                loginEmail: email,
                loginPassword: password
            },
            dataType: "json",
            success: function(r) {
                if (r.error == 1) msg.innerHTML =
                    '<p class="msg-error">Usuario o contraseña incorrectos.</p>';
                if (r.error == 2) msg.innerHTML = '<p class="msg-error">Complete todos los campos.</p>';
                if (r.exito == 1) {
                    swal("Bienvenido", r.nombre, "success")
                        .then(() => {
                            window.location.href = r.redirect;
                        });
                }
            },
            error: function() {
                msg.innerHTML = '<p class="msg-error">Error de conexión.</p>';
            }
        });
    }

    function Registrar() {
        let nombre = $("#regNombre").val().trim();
        let direccion = $("#regDireccion").val().trim();
        let email = $("#regEmail").val().trim();
        let password = $("#regPassword").val().trim();
        let msg = document.getElementById('msgRegister');

        if (!nombre || !direccion || !email || !password) {
            msg.innerHTML = '<p class="msg-error">Complete todos los campos.</p>';
            return;
        }

        $.ajax({
            url: "loginModelo.php?option=registrar",
            type: "POST",
            data: {
                nombre,
                direccion,
                email,
                password
            },
            dataType: "json",
            success: function(r) {
                if (r.error == 1) msg.innerHTML = '<p class="msg-error">El correo ya está registrado.</p>';

                if (r.exito == 1) {
                    setTimeout(() => {
                        window.location.href = r.redirect;
                    }, 500);
                }

                if (r.error == 2) msg.innerHTML = '<p class="msg-error">Complete todos los campos.</p>';
                if (r.exito == 1) {
                    msg.innerHTML = '<p class="msg-success">¡Cuenta creada! Iniciando sesión...</p>';
                    setTimeout(() => window.location.href = r.redirect, 1200);
                }
            },
            error: function() {
                msg.innerHTML = '<p class="msg-error">Error de conexión.</p>';
            }
        });
    }
    </script>
</body>

</html>
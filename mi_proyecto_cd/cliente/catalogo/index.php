<?php
session_start();
if (!isset($_SESSION['cliente_id'])) {
    header("Location: ../login/index.php");
    exit();
}
require_once('../../tools/mypathdb.php');

$cds          = mysqli_query($conn, "SELECT *, 'cd' as tipo FROM cds WHERE status=1 AND cantidad_disponible>0 ORDER BY id DESC");
$vinilos      = mysqli_query($conn, "SELECT *, 'vinilo' as tipo FROM vinilos WHERE status=1 AND cantidad_disponible>0 ORDER BY id DESC");
$instrumentos = mysqli_query($conn, "SELECT *, 'instrumento' as tipo FROM instrumentos WHERE status=1 AND cantidad_disponible>0 ORDER BY id DESC");
mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sun Force Music</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
    :root {
        --sfm-orange: #F5A623;
        --sfm-purple: #2D2D7B;
        --sfm-orange-dark: #D4881A;
        --sfm-purple-light: #3D3D9B;
    }

    body {
        background: #f7f7fb;
        font-family: 'Segoe UI', sans-serif;
        margin: 0;
    }

    /* Navbar */
    .navbar-sfm {
        background: var(--sfm-purple);
        padding: 10px 20px;
    }

    .navbar-sfm img {
        height: 38px;
    }

    .btn-cart {
        background: var(--sfm-orange);
        border: none;
        color: #fff;
        font-weight: 600;
        border-radius: 8px;
    }

    .btn-cart:hover {
        background: var(--sfm-orange-dark);
        color: #fff;
    }

    .btn-logout {
        border: 1px solid rgba(255, 255, 255, .4);
        color: #fff;
        border-radius: 8px;
    }

    .btn-logout:hover {
        background: rgba(255, 255, 255, .1);
        color: #fff;
    }

    /* Banner hero */
    .hero-banner {
        background: linear-gradient(135deg, var(--sfm-purple) 0%, var(--sfm-purple-light) 50%, #5B4FC7 100%);
        padding: 50px 20px 0;
        text-align: center;
        color: #fff;
    }

    .hero-banner img {
        height: 80px;
        margin-bottom: 14px;
    }

    .hero-banner h1 {
        font-size: 2.2rem;
        font-weight: 800;
        margin: 0;
    }

    .hero-banner p {
        opacity: .75;
        margin: 6px 0 24px;
    }

    /* Tabs del banner */
    .hero-tabs {
        display: flex;
        justify-content: center;
        gap: 0;
        margin-top: 8px;
    }

    .hero-tab {
        background: rgba(255, 255, 255, .12);
        border: none;
        color: rgba(255, 255, 255, .75);
        padding: 12px 36px;
        font-size: 1rem;
        font-weight: 600;
        cursor: pointer;
        border-bottom: 3px solid transparent;
        transition: all .2s;
    }

    .hero-tab:first-child {
        border-radius: 8px 0 0 0;
    }

    .hero-tab:last-child {
        border-radius: 0 8px 0 0;
    }

    .hero-tab:hover {
        background: rgba(255, 255, 255, .2);
        color: #fff;
    }

    .hero-tab.active {
        background: rgba(255, 255, 255, .22);
        color: #fff;
        border-bottom: 3px solid var(--sfm-orange);
    }

    .hero-tab i {
        display: block;
        font-size: 1.4rem;
        margin-bottom: 4px;
    }

    /* Sección productos */
    .section-productos {
        display: none;
    }

    .section-productos.active {
        display: block;
    }

    /* Cards */
    .product-card {
        border-radius: 14px;
        border: none;
        box-shadow: 0 2px 12px rgba(45, 45, 123, .08);
        transition: transform .2s, box-shadow .2s;
        overflow: hidden;
    }

    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 24px rgba(45, 45, 123, .15);
    }




    .product-card img {
        width: 100%;
        height: 180px;
        object-fit: contain;
        background: #000;
    }

    .no-img {
        width: 100%;
        height: 180px;
        background: linear-gradient(135deg, #ede7f6, #e8eaf6);
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--sfm-purple);
        font-size: 2.5rem;
    }

    .btn-add {
        background: var(--sfm-orange);
        border: none;
        color: #fff;
        border-radius: 8px;
    }

    .btn-add:hover {
        background: var(--sfm-orange-dark);
        color: #fff;
    }

    .precio {
        color: var(--sfm-purple);
        font-weight: 700;
        font-size: 1.05rem;
    }

    /* Carrito lateral */
    #carritoPanel {
        position: fixed;
        top: 0;
        right: -390px;
        width: 380px;
        height: 100vh;
        background: #fff;
        box-shadow: -4px 0 24px rgba(45, 45, 123, .15);
        z-index: 9999;
        transition: right .3s;
        display: flex;
        flex-direction: column;
    }

    #carritoPanel.open {
        right: 0;
    }

    .cart-header {
        background: var(--sfm-purple);
        color: #fff;
        padding: 16px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .cart-header img {
        height: 28px;
    }

    #cartOverlay {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(45, 45, 123, .35);
        z-index: 9998;
    }

    #cartOverlay.open {
        display: block;
    }

    .cart-body {
        flex: 1;
        overflow-y: auto;
        padding: 16px;
    }

    .cart-footer {
        padding: 16px;
        border-top: 1px solid #eee;
    }

    .cart-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 0;
        border-bottom: 1px solid #f5f5f5;
    }

    .cart-item-name {
        font-weight: 600;
        font-size: .9rem;
        color: var(--sfm-purple);
    }

    .cart-item-price {
        color: var(--sfm-orange-dark);
        font-size: .85rem;
        font-weight: 600;
    }

    .qty-btn {
        width: 28px;
        height: 28px;
        border: 1px solid #ddd;
        background: #fff;
        border-radius: 6px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .qty-btn:hover {
        background: #f5f5f5;
    }

    .btn-confirmar {
        background: var(--sfm-orange);
        border: none;
        color: #fff;
        font-weight: 700;
        font-size: 1rem;
        padding: 12px;
        border-radius: 10px;
        width: 100%;
    }

    .btn-confirmar:hover {
        background: var(--sfm-orange-dark);
    }

    .btn-confirmar:disabled {
        background: #ccc;
        cursor: not-allowed;
    }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar-sfm d-flex justify-content-between align-items-center sticky-top">
        <img src="../../img/SunForceLogo.png" alt="Sun Force Music">
        <div class="d-flex align-items-center gap-3">
            <span class="text-white-50 small d-none d-md-inline">
                Hola, <strong class="text-white"><?php echo htmlspecialchars($_SESSION['cliente_nombre']); ?></strong>
            </span>
            <button class="btn btn-cart btn-sm position-relative" onclick="abrirCarrito()">
                <i class="bi bi-cart3 me-1"></i>Carrito
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                    id="cartCount" style="font-size:.65rem">0</span>
            </button>
            <a href="/mi_proyecto_cd/modulos/login/cerrarSesion.php" onclick="return confirm('¿Cerrar sesión?')"
                class="btn btn-logout btn-sm">
                <i class="bi bi-box-arrow-right"></i>
            </a>
        </div>
    </nav>

    <!-- Banner + Tabs -->
    <div class="hero-banner">
        <img src="../../img/SunForceLogo.png" alt="Sun Force Music">
        <h1>Sun Force Music</h1>
        <p>Encuentra tu música perfecta</p>
        <div class="hero-tabs">
            <button class="hero-tab active" onclick="switchTab('cds', this)">
                <i class="bi bi-disc"></i> CDs
            </button>
            <button class="hero-tab" onclick="switchTab('vinilos', this)">
                <i class="bi bi-vinyl"></i> Vinilos
            </button>
            <button class="hero-tab" onclick="switchTab('instrumentos', this)">
                <i class="bi bi-music-note-list"></i> Instrumentos
            </button>
        </div>
    </div>

    <!-- Overlay y panel carrito -->
    <div id="cartOverlay" onclick="cerrarCarrito()"></div>
    <div id="carritoPanel">
        <div class="cart-header">
            <div class="d-flex align-items-center gap-2">
                <img src="../../img/SunForceLogo.png" alt="">
                <span class="fw-bold">Mi carrito</span>
            </div>
            <button onclick="cerrarCarrito()"
                style="background:none;border:none;color:#fff;font-size:1.3rem;cursor:pointer">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
        <div class="cart-body" id="cartBody">
            <div style="text-align:center;padding:40px 0;color:#aaa">
                <i class="bi bi-cart-x" style="font-size:2.5rem;color:#ddd"></i>
                <p class="mt-2">Tu carrito está vacío</p>
            </div>
        </div>
        <div class="cart-footer">
            <div class="d-flex justify-content-between fw-bold mb-1" style="color:var(--sfm-purple)">
                <span>Total</span>
                <span id="cartTotal">$0.00</span>
            </div>
            <small class="text-muted d-block mb-3">Envío gratis en todos los pedidos</small>
            <button class="btn-confirmar" onclick="confirmarPedido()" id="btnConfirmar" disabled>
                <i class="bi bi-bag-check me-2"></i>Confirmar pedido
            </button>
        </div>
    </div>

    <!-- Productos -->
    <div class="container py-4">

        <!-- CDs -->
        <div class="section-productos active" id="sec-cds">
            <div class="row g-3">
                <?php while ($p = mysqli_fetch_assoc($cds)) { ?>
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="card product-card h-100">
                        <?php if (!empty($p['imagen'])) { ?>
                        <img src="../../img/<?php echo htmlspecialchars($p['imagen']); ?>" alt="">
                        <?php } else { ?>
                        <div class="no-img"><i class="bi bi-disc"></i></div>
                        <?php } ?>
                        <div class="card-body d-flex flex-column">
                            <span class="badge mb-1" style="background:var(--sfm-purple);width:fit-content">CD</span>
                            <h6 class="mb-0"><?php echo htmlspecialchars($p['nombre']); ?></h6>
                            <small class="text-muted"><?php echo htmlspecialchars($p['artista']); ?></small>
                            <div class="mt-auto pt-2 d-flex justify-content-between align-items-center">
                                <span class="precio">$<?php echo number_format($p['precio'], 2); ?></span>
                                <button class="btn btn-add btn-sm"
                                    onclick="addToCart(<?php echo $p['id']; ?>, 'cd', '<?php echo addslashes(htmlspecialchars($p['nombre'])); ?>', <?php echo $p['precio']; ?>)">
                                    <i class="bi bi-cart-plus"></i>
                                </button>
                            </div>
                            <small class="text-muted"><?php echo $p['cantidad_disponible']; ?> disponibles</small>
                        </div>
                    </div>
                </div>
                <?php } ?>
            </div>
        </div>

        <!-- Vinilos -->
        <div class="section-productos" id="sec-vinilos">
            <div class="row g-3">
                <?php while ($p = mysqli_fetch_assoc($vinilos)) { ?>
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="card product-card h-100">
                        <?php if (!empty($p['imagen'])) { ?>
                        <img src="../../img/<?php echo htmlspecialchars($p['imagen']); ?>" alt="">
                        <?php } else { ?>
                        <div class="no-img"><i class="bi bi-vinyl"></i></div>
                        <?php } ?>
                        <div class="card-body d-flex flex-column">
                            <span class="badge mb-1"
                                style="background:var(--sfm-orange);width:fit-content">Vinilo</span>
                            <h6 class="mb-0"><?php echo htmlspecialchars($p['nombre']); ?></h6>
                            <small class="text-muted"><?php echo htmlspecialchars($p['artista']); ?></small>
                            <div class="mt-auto pt-2 d-flex justify-content-between align-items-center">
                                <span class="precio">$<?php echo number_format($p['precio'], 2); ?></span>
                                <button class="btn btn-add btn-sm"
                                    onclick="addToCart(<?php echo $p['id']; ?>, 'vinilo', '<?php echo addslashes(htmlspecialchars($p['nombre'])); ?>', <?php echo $p['precio']; ?>)">
                                    <i class="bi bi-cart-plus"></i>
                                </button>
                            </div>
                            <small class="text-muted"><?php echo $p['cantidad_disponible']; ?> disponibles</small>
                        </div>
                    </div>
                </div>
                <?php } ?>
            </div>
        </div>

        <!-- Instrumentos -->
        <div class="section-productos" id="sec-instrumentos">
            <div class="row g-3 pb-5">
                <?php while ($p = mysqli_fetch_assoc($instrumentos)) { ?>
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="card product-card h-100">
                        <?php if (!empty($p['imagen'])) { ?>
                        <img src="../../img/<?php echo htmlspecialchars($p['imagen']); ?>" alt="">
                        <?php } else { ?>
                        <div class="no-img"><i class="bi bi-music-note-list"></i></div>
                        <?php } ?>
                        <div class="card-body d-flex flex-column">
                            <span class="badge text-dark mb-1"
                                style="background:#ffc107;width:fit-content"><?php echo htmlspecialchars($p['tipo']); ?></span>
                            <h6 class="mb-0"><?php echo htmlspecialchars($p['nombre']); ?></h6>
                            <small class="text-muted"><?php echo htmlspecialchars($p['descripcion']); ?></small>
                            <div class="mt-auto pt-2 d-flex justify-content-between align-items-center">
                                <span class="precio">$<?php echo number_format($p['precio'], 2); ?></span>
                                <button class="btn btn-add btn-sm"
                                    onclick="addToCart(<?php echo $p['id']; ?>, 'instrumento', '<?php echo addslashes(htmlspecialchars($p['nombre'])); ?>', <?php echo $p['precio']; ?>)">
                                    <i class="bi bi-cart-plus"></i>
                                </button>
                            </div>
                            <small class="text-muted"><?php echo $p['cantidad_disponible']; ?> disponibles</small>
                        </div>
                    </div>
                </div>
                <?php } ?>
            </div>
        </div>

    </div>

    <!-- Toast -->
    <div class="position-fixed bottom-0 end-0 p-3" style="z-index:99999">
        <div id="toast" class="toast align-items-center text-white border-0" style="background:var(--sfm-purple)">
            <div class="d-flex">
                <div class="toast-body" id="toastMsg">Producto agregado</div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <script>
    // ==============================
    // TABS
    // ==============================
    function switchTab(seccion, btn) {
        document.querySelectorAll('.section-productos').forEach(s => s.classList.remove('active'));
        document.querySelectorAll('.hero-tab').forEach(b => b.classList.remove('active'));
        document.getElementById('sec-' + seccion).classList.add('active');
        btn.classList.add('active');
    }

    // ==============================
    // CARRITO
    // ==============================
    let cart = [];

    function addToCart(id, tipo, nombre, precio) {
        let existing = cart.find(i => i.id === id && i.tipo === tipo);
        if (existing) {
            existing.cantidad++;
        } else {
            cart.push({
                id,
                tipo,
                nombre,
                precio,
                cantidad: 1
            });
        }
        renderCart();
        mostrarToast(nombre + ' agregado al carrito');
    }

    function removeFromCart(index) {
        cart.splice(index, 1);
        renderCart();
    }

    function cambiarCantidad(index, delta) {
        cart[index].cantidad += delta;
        if (cart[index].cantidad <= 0) cart.splice(index, 1);
        renderCart();
    }

    function renderCart() {
        let body = document.getElementById('cartBody');
        let total = cart.reduce((s, i) => s + i.precio * i.cantidad, 0);
        let count = cart.reduce((s, i) => s + i.cantidad, 0);

        document.getElementById('cartCount').textContent = count;
        document.getElementById('cartTotal').textContent = '$' + total.toFixed(2);
        document.getElementById('btnConfirmar').disabled = cart.length === 0;

        if (cart.length === 0) {
            body.innerHTML = `<div style="text-align:center;padding:40px 0;color:#aaa">
            <i class="bi bi-cart-x" style="font-size:2.5rem;color:#ddd"></i>
            <p class="mt-2">Tu carrito está vacío</p></div>`;
            return;
        }

        let html = '';
        cart.forEach((item, index) => {
            html += `
        <div class="cart-item">
            <div style="flex:1">
                <div class="cart-item-name">${item.nombre}</div>
                <div class="cart-item-price">$${(item.precio * item.cantidad).toFixed(2)}</div>
            </div>
            <div class="d-flex align-items-center gap-2">
                <button class="qty-btn" onclick="cambiarCantidad(${index}, -1)">−</button>
                <span style="min-width:18px;text-align:center">${item.cantidad}</span>
                <button class="qty-btn" onclick="cambiarCantidad(${index}, 1)">+</button>
                <button class="qty-btn" style="color:#dc3545" onclick="removeFromCart(${index})">
                    <i class="bi bi-trash3" style="font-size:.75rem"></i>
                </button>
            </div>
        </div>`;
        });
        body.innerHTML = html;
    }

    function abrirCarrito() {
        document.getElementById('carritoPanel').classList.add('open');
        document.getElementById('cartOverlay').classList.add('open');
    }

    function cerrarCarrito() {
        document.getElementById('carritoPanel').classList.remove('open');
        document.getElementById('cartOverlay').classList.remove('open');
    }

    function mostrarToast(msg) {
        document.getElementById('toastMsg').textContent = msg;
        new bootstrap.Toast(document.getElementById('toast')).show();
        abrirCarrito();
    }

    function confirmarPedido() {
        if (cart.length === 0) return;
        swal({
            title: "¿Confirmar pedido?",
            text: "Se procesará tu compra.",
            icon: "warning",
            buttons: ["Cancelar", "Sí, confirmar"],
        }).then(function(ok) {
            if (!ok) return;
            $.ajax({
                url: "catalogoModelo.php?option=confirmarPedido",
                type: "POST",
                data: JSON.stringify({
                    items: cart
                }),
                contentType: "application/json",
                dataType: "json",
                success: function(r) {
                    if (r.exito == 1) {
                        cart = [];
                        renderCart();
                        cerrarCarrito();
                        swal("¡Pedido confirmado!", "Tu pedido #" + r.pedido_id +
                                " fue registrado.", "success")
                            .then(() => {
                                window.location.href = "pedidoConfirmado.php?id=" + r.pedido_id;
                            });
                    } else {
                        swal("Error", r.mensaje || "No se pudo procesar el pedido.", "error");
                    }
                },
                error: function() {
                    swal("Error", "Error de conexión.", "error");
                }
            });
        });
    }
    </script>
</body>

</html>
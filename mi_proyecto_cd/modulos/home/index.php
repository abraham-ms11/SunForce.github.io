<?php
include_once"../../tools/security.php";
include_once"../../tools/header.php";
include_once"../../tools/navbar.php";
include_once"../../tools/sidebar.php";
require_once("../../tools/mypathdb.php");

$page_title = "Dashboard";

// 🔥 CONSULTA SOLO PRODUCTOS CON IMAGEN
$imagenes = mysqli_query($conn, "
    SELECT imagen, nombre, 'CD' as tipo FROM cds 
    WHERE status=1 AND imagen IS NOT NULL AND imagen != ''

    UNION

    SELECT imagen, nombre, 'Vinilo' as tipo FROM vinilos 
    WHERE status=1 AND imagen IS NOT NULL AND imagen != ''

    UNION

    SELECT imagen, nombre, 'Instrumento' as tipo FROM instrumentos 
    WHERE status=1 AND imagen IS NOT NULL AND imagen != ''
");
?>

<main class="app-main">

<div class="container-fluid">
<h3 class="mb-3">Tienda de música - <?php echo $page_title ?></h3>

<!-- 🔥 CARRUSEL RÁPIDO -->
<div id="carouselProductos" class="carousel slide"
     data-bs-ride="carousel"
     data-bs-interval="1000"
     data-bs-pause="false">

    <div class="carousel-inner">

        <?php 
        $active = true;
        if(mysqli_num_rows($imagenes) > 0):
            while($row = mysqli_fetch_assoc($imagenes)):
        ?>
            <div class="carousel-item <?php echo $active ? 'active' : ''; ?>">
                
                <!-- IMAGEN -->
                <img src="../../img/<?php echo $row['imagen']; ?>" 
                     class="d-block mx-auto"
                     style="height: 250px; object-fit: contain;">

                <!-- INFO -->
                <div class="text-center mt-2">
                    <h5><?php echo $row['nombre']; ?></h5>
                    <span class="badge bg-primary"><?php echo $row['tipo']; ?></span>
                </div>

            </div>
        <?php 
            $active = false;
            endwhile;
        else:
        ?>
            <div class="carousel-item active">
                <img src="../../img/no-image.jpg" 
                     class="d-block mx-auto"
                     style="height:250px;">
            </div>
        <?php endif; ?>

    </div>

    <!-- CONTROLES -->
    <button class="carousel-control-prev" type="button" data-bs-target="#carouselProductos" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>

    <button class="carousel-control-next" type="button" data-bs-target="#carouselProductos" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>

</div>

</div>

</main>

<?php include_once"../../tools/footer.php"; ?>
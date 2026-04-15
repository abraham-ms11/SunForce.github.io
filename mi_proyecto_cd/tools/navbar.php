<nav class="app-header navbar navbar-expand bg-body">
  <div class="container-fluid">

    <!-- Sidebar -->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
          <i class="bi bi-list"></i>
        </a>
      </li>
    </ul>

    <!-- Derecha -->
    <ul class="navbar-nav ms-auto">

      <!-- Pantalla completa -->
      <li class="nav-item">
        <a class="nav-link" href="#" data-lte-toggle="fullscreen">
          <i data-lte-icon="maximize" class="bi bi-arrows-fullscreen"></i>
          <i data-lte-icon="minimize" class="bi bi-fullscreen-exit" style="display: none"></i>
        </a>
      </li>

      <!-- Usuario -->
      <li class="nav-item dropdown user-menu">
        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
          <img src="../../img/LM_rostro.jpg" class="user-image rounded-circle shadow" alt="User Image"/>
          <span class="d-none d-md-inline"><?php echo $_SESSION['nombre']; ?></span>
        </a>

        <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
          <li class="user-header text-bg-primary">
            <img src="../../img/LM_rostro.jpg" class="rounded-circle shadow" alt="User Image"/>
            <p>
              <?php echo $_SESSION['nombre']; ?>
              <small><?php echo $_SESSION['rol']; ?></small>
            </p>
          </li>

          <li class="user-body">
            <div class="row">
              <div class="col-4 text-center"><a href="#">Followers</a></div>
              <div class="col-4 text-center"><a href="#">Sales</a></div>
              <div class="col-4 text-center"><a href="#">Friends</a></div>
            </div>
          </li>

          <li class="user-footer">
            <a href="#" class="btn btn-default btn-flat">Profile</a>
            <a href="/mi_proyecto_cd/modulos/login/cerrarSesion.php" class="btn btn-default btn-flat float-end">
              <i class="bi bi-box-arrow-right me-1"></i>Sign out
            </a>
          </li>
        </ul>
      </li>

    </ul>
  </div>
</nav>
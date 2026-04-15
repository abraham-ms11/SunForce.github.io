<?php
require_once("../../tools/mypathdb.php");
$sql = "SELECT u.*, r.nombre AS rol
        FROM usuarios u
        LEFT JOIN roles r ON u.rolid = r.id
        ORDER BY u.id DESC";
$resultado = mysqli_query($conn, $sql);
?>
<style>
.avatar-iniciales {
    width: 40px;
    height: 40px;
    background: #0d6efd;
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    font-weight: bold;
    font-size: 14px;
    flex-shrink: 0;
}
</style>

<div class="card-body">
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th style="width: 10px">#</th>
                <th>Usuario</th>
                <th>Direcci&oacute;n</th>
                <th>Rol</th>
                <th>Fecha</th>
                <th style="width: 120px">Estatus</th>
                <th style="width: 120px">Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $contador = 1;
            while ($row = mysqli_fetch_assoc($resultado)):
                $palabras = explode(" ", trim($row['nombre']));
                $iniciales = "";
                foreach ($palabras as $p) {
                    $iniciales .= strtoupper(substr($p, 0, 1));
                    if (strlen($iniciales) == 2) break;
                }
            ?>
            <tr class="align-middle">
                <td><?php echo $contador++; ?></td>
                <td>
                    <div class="d-flex align-items-center gap-2">
                        <div class="avatar-iniciales"><?php echo $iniciales; ?></div>
                        <div>
                            <strong><?php echo htmlspecialchars($row['nombre']); ?></strong><br>
                            <small class="text-muted"><?php echo htmlspecialchars($row['email']); ?></small>
                        </div>
                    </div>
                </td>
                <td><?php echo htmlspecialchars($row['direccion']); ?></td>
                <td>
                    <span class="badge text-bg-info">
                        <?php echo $row['rol'] ? htmlspecialchars($row['rol']) : 'Sin rol'; ?>
                    </span>
                </td>
                <td><?php echo $row['fecha']; ?></td>
                <td>
                    <?php if ((int)$row['status'] === 1): ?>
                        <span class="badge text-bg-success">Activo</span>
                    <?php else: ?>
                        <span class="badge text-bg-danger">Inactivo</span>
                    <?php endif; ?>
                </td>
                <td>
                    <button class="btn btn-primary btn-sm" onclick="Modificar('<?php echo $row['id']; ?>')" data-bs-toggle="modal" data-bs-target="#modalUsuarios" title="Editar">
                        <i class="bi bi-pencil-square"></i>
                    </button>
                    <button class="btn btn-danger btn-sm" onclick="Eliminar('<?php echo $row['id']; ?>')" title="Eliminar">
                        <i class="bi bi-trash3"></i>
                    </button>
                </td>
            </tr>
            <?php endwhile; ?>
</div>

<?php mysqli_close($conn); ?>

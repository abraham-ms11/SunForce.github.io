<?php
require_once('../../tools/mypathdb.php');
$sql       = "SELECT * FROM instrumentos WHERE status = 1 ORDER BY id DESC";
$resultado = mysqli_query($conn, $sql);
?>
<div class="card-body">
    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th style="width:10px">#</th>
                <th>Nombre</th>
                <th>Descripción</th>
                <th>Tipo</th>
                <th>Precio</th>
                <th>Cantidad</th>
                <th>Imagen</th>
                <th>Fecha</th>
                <th style="width:110px">Estatus</th>
                <th style="width:110px">Acciones</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $contador = 1;
        while ($row = mysqli_fetch_assoc($resultado)) { ?>
            <tr class="align-middle">
                <td><?php echo $contador++; ?></td>
                <td><?php echo htmlspecialchars($row['nombre']); ?></td>
                <td><?php echo htmlspecialchars($row['descripcion']); ?></td>
                <td>
                    <span class="badge text-bg-warning text-dark">
                        <?php echo htmlspecialchars($row['tipo']); ?>
                    </span>
                </td>
                <td><span class="badge text-bg-success">$<?php echo number_format($row['precio'], 2); ?></span></td>
                <td><span class="badge text-bg-info"><?php echo (int)$row['cantidad_disponible']; ?> uds.</span></td>
                <td>
                    <?php if (!empty($row['imagen'])) { ?>
                        <img src="../../img/<?php echo htmlspecialchars($row['imagen']); ?>"
                            width="50" height="50" style="object-fit:cover;border-radius:5px;" alt="Instrumento">
                    <?php } else { ?>
                        <span class="badge text-bg-secondary">Sin imagen</span>
                    <?php } ?>
                </td>
                <td><?php echo date('d/m/Y', strtotime($row['fecha'])); ?></td>
                <td>
                    <?php if ((int)$row['status'] == 1) { ?>
                        <span class="badge text-bg-success">Activo</span>
                    <?php } else { ?>
                        <span class="badge text-bg-danger">Inactivo</span>
                    <?php } ?>
                </td>
                <td>
                    <button class="btn btn-sm btn-info"
                        onclick="Modificar(<?php echo $row['id']; ?>)"
                        data-bs-toggle="modal" data-bs-target="#modalInstrumento" title="Editar">
                        <i class="bi bi-pencil-square"></i>
                    </button>
                    <button class="btn btn-sm btn-danger"
                        onclick="Eliminar(<?php echo $row['id']; ?>)" title="Eliminar">
                        <i class="bi bi-trash3"></i>
                    </button>
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
</div>
<?php mysqli_close($conn); ?>
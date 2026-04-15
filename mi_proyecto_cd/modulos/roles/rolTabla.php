<?php
require_once('../../tools/mypathdb.php');
$sql = "SELECT * FROM roles ORDER BY id DESC";
$resultado = mysqli_query($conn, $sql);
?>
<div class="card-body">
    <table class="table table-bordered">
        <thead>
            <tr>
                <th style="width: 10px">#</th>
                <th>Nombre</th>
                <th>Descripción</th>
                <th>Accesos</th>
                <th>Fecha</th>
                <th style="width: 120px">Estatus</th>
                <th style="width: 120px">Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $contador = 1;
            while ($row = mysqli_fetch_assoc($resultado)) { 
            ?>
            <tr class="align-middle">
                <td><?php echo $contador++; ?></td>
                <td><?php echo $row['nombre']; ?></td>
                <td><?php echo $row['descripcion']; ?></td>
                <td><?php echo $row['accesos']; ?></td>
                <td><?php echo $row['fecha']; ?></td>
                <td>
                    <?php if ((int)$row['status'] == 1) { ?>
                    <span class="badge text-bg-success">Activo</span>
                    <?php } else { ?>
                    <span class="badge text-bg-danger">Inactivo</span>
                    <?php } ?>
                </td>
                <td>
                    <button class="btn btn-sm btn-primary" onclick="Modificar(<?php echo $row['id']; ?>)"
                        data-bs-toggle="modal" data-bs-target="#modalRol" title="Editar">
                        <i class="bi bi-pencil-square"></i>
                    </button>
                    <button class="btn btn-sm btn-danger" onclick="Eliminar(<?php echo $row['id']; ?>)" title="Eliminar">
                        <i class="bi bi-trash3"></i>
                    </button>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>
<?php mysqli_close($conn); ?>

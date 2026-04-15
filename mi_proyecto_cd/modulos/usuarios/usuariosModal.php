<button class="btn btn-primary" onclick="Incluir()" data-bs-toggle="modal" data-bs-target="#modalUsuarios">
    Nuevo Usuario
</button>

<div class="modal fade" id="modalUsuarios" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header headerRegister">
                <h5 class="modal-title" id="modalTitle">Nuevo Usuario</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form class="form-horizontal" id="formUsuarios" enctype="multipart/form-data">
                    <input type="hidden" id="idUsuario" name="idUsuario" value="">

                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre</label>
                        <input type="text" class="form-control" id="nombre" name="nombre" placeholder="Nombre" required>
                    </div>

                    <div class="mb-3">
                        <label for="direccion" class="form-label">Direccion</label>
                        <input type="text" class="form-control" id="direccion" name="direccion" placeholder="Direccion" required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" placeholder="correo@dominio.com" required>
                    </div>

                    <div class="mb-3" id="passwordGroup">
                        <label for="password" class="form-label">Contrasena</label>
                        <input type="password" class="form-control" id="password" name="password" placeholder="Contrasena" autocomplete="new-password">
                        <small class="text-muted" id="passwordHelp">Minimo 6 caracteres.</small>
                    </div>

                    <div class="mb-3">
                        <label for="rolid" class="form-label">Rol</label>
                        <select class="form-control" id="rolid" name="rolid" required>
                            <option value="">Seleccione un rol</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="fecha" class="form-label">Fecha</label>
                        <input type="text" class="form-control" id="fecha" name="fecha" placeholder="<?php echo date("d-m-y"); ?>" disabled>
                    </div>

                    <div class="mb-3">
                        <label class="control-label">Estatus</label>
                        <select class="form-control" id="status" name="status">
                            <option value="1">Activo</option>
                            <option value="0">Inactivo</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary" id="btnActionForm">
                        <span id="btnText">Guardar</span>
                    </button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                </form>
            </div>
        </div>
    </div>
</div>

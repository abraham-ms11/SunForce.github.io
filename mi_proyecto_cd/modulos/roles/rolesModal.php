<!-- Button trigger modal -->
<button class="btn btn-primary" onclick="Incluir()" data-bs-toggle="modal" data-bs-target="#modalRol">
    Nuevo Rol
</button>
 
<!-- Modal -->
<div class="modal fade" id="modalRol" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header headerRegister">
                <h5 class="modal-title" id="modalTitle">Nuevo Rol</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form class="form-horizontal" id="formRol" enctype="multipart/form-data">
                    <input type="hidden" id="idRol" name="idRol" value="">
 
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre</label>
                        <input type="text" class="form-control" id="nombre" name="nombre"
                            placeholder="Nombre del rol" required />
                    </div>
 
                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción</label>
                        <textarea class="form-control" id="descripcion" name="descripcion" rows="3"
                            placeholder="Descripción del rol" required></textarea>
                    </div>
 
                    <div class="mb-3">
                        <label class="form-label fw-bold">Accesos</label>
                        <p class="text-muted small mb-2">Selecciona los módulos a los que tendrá acceso este rol.</p>
 
                        <div class="border rounded p-3">
                            <p class="text-uppercase small text-muted fw-bold mb-2">Panel de Administración</p>
 
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="intereses[]" value="Home" id="accesoHome">
                                <label class="form-check-label" for="accesoHome">Home / Dashboard</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="intereses[]" value="Categorias" id="accesoCategorias">
                                <label class="form-check-label" for="accesoCategorias">Categorías</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="intereses[]" value="Cds" id="accesoCds">
                                <label class="form-check-label" for="accesoCds">CDs</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="intereses[]" value="Vinilos" id="accesoVinilos">
                                <label class="form-check-label" for="accesoVinilos">Vinilos</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="intereses[]" value="Instrumentos" id="accesoInstrumentos">
                                <label class="form-check-label" for="accesoInstrumentos">Instrumentos</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="intereses[]" value="Pedidos" id="accesoPedidos">
                                <label class="form-check-label" for="accesoPedidos">Pedidos</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="intereses[]" value="Usuarios" id="accesoUsuarios">
                                <label class="form-check-label" for="accesoUsuarios">Usuarios</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="intereses[]" value="Roles" id="accesoRoles">
                                <label class="form-check-label" for="accesoRoles">Roles</label>
                            </div>
 
                            <hr class="my-2">
                            <p class="text-uppercase small text-muted fw-bold mb-2">Tienda / Cliente</p>
 
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="intereses[]" value="Cliente" id="accesoCliente">
                                <label class="form-check-label" for="accesoCliente">
                                    Cliente <span class="badge bg-warning text-dark ms-1">Redirige al catálogo</span>
                                </label>
                            </div>
                        </div>
                    </div>
 
                    <div class="mb-3">
                        <label for="fecha" class="form-label">Fecha</label>
                        <input type="text" class="form-control" id="fecha" name="fecha"
                            placeholder="<?php echo date('d-m-y'); ?>" disabled />
                    </div>
 
                    <div class="mb-3">
                        <label class="control-label">Estatus</label>
                        <select class="form-control" id="status" name="status">
                            <option value="1">Activo</option>
                            <option value="2">Inactivo</option>
                        </select>
                    </div>
 
                    <button type="submit" class="btn btn-primary">Guardar</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- Botón abrir modal -->
<button class="btn btn-primary" onclick="Incluir()" data-bs-toggle="modal" data-bs-target="#modalInstrumento">
    <i class="bi bi-plus-circle me-1"></i> Nuevo Instrumento
</button>
 
<!-- Modal -->
<div class="modal fade" id="modalInstrumento" tabindex="-1" aria-labelledby="modalInstrLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header headerRegister">
                <h5 class="modal-title" id="modalTitle">Nuevo Instrumento</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form class="form-horizontal" id="formInstrumento" enctype="multipart/form-data">
 
                    <input type="hidden" id="id" name="id" value="">
                    <input type="hidden" id="imagenActualHidden" name="imagenActualHidden" value="">
 
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre</label>
                        <input type="text" class="form-control" id="nombre" name="nombre"
                            placeholder="Nombre del instrumento" required />
                    </div>
                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción</label>
                        <textarea class="form-control" id="descripcion" name="descripcion" rows="3"
                            placeholder="Descripción del instrumento" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="tipo" class="form-label">Tipo de instrumento</label>
                        <select class="form-control" id="tipo" name="tipo" required>
                            <option value="Cuerda">Cuerda</option>
                            <option value="Viento">Viento</option>
                            <option value="Percusión">Percusión</option>
                            <option value="Teclado">Teclado</option>
                            <option value="Electrónico">Electrónico</option>
                            <option value="Otro">Otro</option>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="cantidad_disponible" class="form-label">Cantidad Disponible</label>
                            <input type="number" class="form-control" id="cantidad_disponible"
                                name="cantidad_disponible" placeholder="0" min="0" value="0" required />
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="precio" class="form-label">Precio ($)</label>
                            <input type="number" class="form-control" id="precio" name="precio"
                                placeholder="0.00" min="0" step="0.01" value="0.00" required />
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="fecha" class="form-label">Fecha</label>
                        <input type="text" class="form-control" id="fecha" name="fecha"
                            placeholder="<?php echo date('d-m-Y'); ?>" disabled />
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Estatus</label>
                        <select class="form-control" id="status" name="status">
                            <option value="1">Activo</option>
                            <option value="0">Inactivo</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label w-100">Imagen del Instrumento</label>
                        <div id="imagenActual" class="mb-2"></div>
                        <input type="file" class="form-control" id="inputGroupFile02"
                            name="imagen" accept="image/*" />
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
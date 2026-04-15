// ==============================
// INCLUIR
// ==============================
function Incluir() {
    let header = document.querySelector(".modal-header");
    let title = document.querySelector("#modalTitle");
    let btnAction = document.querySelector("#btnActionForm");
    let btnText = document.querySelector("#btnText");

    if (title) title.innerHTML = "Nuevo CD";
    if (header) { header.classList.remove("headerUpdate"); header.classList.add("headerRegister"); }
    if (btnAction) { btnAction.classList.remove("btn-info"); btnAction.classList.add("btn-primary"); }
    if (btnText) btnText.innerHTML = "Guardar";

    document.querySelector("#id").value = "";
    document.querySelector("#nombre").value = "";
    document.querySelector("#artista").value = "";
    document.querySelector("#descripcion").value = "";
    document.querySelector("#cantidad_disponible").value = "0";
    document.querySelector("#precio").value = "0.00";
    document.querySelector("#status").value = "1";
    document.querySelector("#inputGroupFile02").value = "";
    document.querySelector("#imagenActual").innerHTML = "";
    document.querySelector("#imagenActualHidden").value = "";

    $("#formCd").off("submit").on("submit", function (event) {
        event.preventDefault();

        let nombre = $("#nombre").val().trim();
        let artista = $("#artista").val().trim();
        let descripcion = $("#descripcion").val().trim();
        let cantidad = parseInt($("#cantidad_disponible").val());
        let precio = parseFloat($("#precio").val());

        if (nombre === "" || artista === "" || descripcion === "") {
            swal("Error", "Complete todos los campos requeridos.", "error"); return;
        }
        if (cantidad < 0) {
            swal("Error", "La cantidad no puede ser negativa.", "error"); return;
        }
        if (precio < 0) {
            swal("Error", "El precio no puede ser negativo.", "error"); return;
        }

        let formData = new FormData();
        formData.append("nombre", nombre);
        formData.append("artista", artista);
        formData.append("descripcion", descripcion);
        formData.append("cantidad_disponible", cantidad);
        formData.append("precio", precio);
        formData.append("status", $("#status").val());

        let archivo = document.querySelector("#inputGroupFile02").files[0];
        if (archivo) formData.append("imagen", archivo);

        $.ajax({
            url: "cdModelo.php?option=incluir",
            type: "POST",
            data: formData,
            contentType: false,
            processData: false,
            dataType: "json",
            success: function (r) {
                if (r.error == 1) swal("Error", "El CD ya existe.", "error");
                if (r.error == 2) swal("Error", "Complete todos los campos correctamente.", "error");
                if (r.error == 3) swal("Error", "El nombre contiene caracteres no válidos.", "error");
                if (r.error == 5) swal("Error", "Error al guardar: " + r.detalle, "error");
                if (r.exito == 1) {
                    swal("Éxito", "CD registrado correctamente.", "success").then(() => {
                        location.reload();
                    });
                }
            },
            error: function (xhr, status, error) {
                swal("Error", "Error en la conexión: " + error, "error");
            }
        });
    });
}

// ==============================
// MODIFICAR
// ==============================
function Modificar(id) {
    let header = document.querySelector(".modal-header");
    let title = document.querySelector("#modalTitle");
    let btnAction = document.querySelector("#btnActionForm");
    let btnText = document.querySelector("#btnText");

    if (title) title.innerHTML = "Editar CD";
    if (header) { header.classList.remove("headerRegister"); header.classList.add("headerUpdate"); }
    if (btnAction) { btnAction.classList.remove("btn-primary"); btnAction.classList.add("btn-info"); }
    if (btnText) btnText.innerHTML = "Actualizar";

    $.ajax({
        url: "cdModelo.php?option=modificarConsultar&id=" + id,
        type: "GET",
        dataType: "json",
        success: function (r) {
            if (r.error) { swal("Error", "No se pudo cargar el CD.", "error"); return; }

            document.querySelector("#id").value = r.id;
            document.querySelector("#nombre").value = r.nombre;
            document.querySelector("#artista").value = r.artista;
            document.querySelector("#descripcion").value = r.descripcion;
            document.querySelector("#cantidad_disponible").value = r.cantidad_disponible;
            document.querySelector("#precio").value = r.precio;
            document.querySelector("#status").value = r.status;
            document.querySelector("#inputGroupFile02").value = "";
            document.querySelector("#imagenActualHidden").value = r.imagen;

            let imgDiv = document.querySelector("#imagenActual");
            if (r.imagen && r.imagen !== "") {
                imgDiv.innerHTML = `<p class="mb-1 text-muted small">Imagen actual:</p>
                    <img src="../../img/${r.imagen}" width="70" height="70"
                         style="object-fit:cover;border-radius:6px;" alt="imagen">`;
            } else {
                imgDiv.innerHTML = "";
            }

            // Submit DENTRO del success para garantizar que imagenActualHidden ya tiene valor
            $("#formCd").off("submit").on("submit", function (event) {
                event.preventDefault();

                let nombre = $("#nombre").val().trim();
                let artista = $("#artista").val().trim();
                let descripcion = $("#descripcion").val().trim();
                let cantidad = parseInt($("#cantidad_disponible").val());
                let precio = parseFloat($("#precio").val());

                if (nombre === "" || artista === "" || descripcion === "") {
                    swal("Error", "Complete todos los campos requeridos.", "error"); return;
                }
                if (cantidad < 0) {
                    swal("Error", "La cantidad no puede ser negativa.", "error"); return;
                }
                if (precio < 0) {
                    swal("Error", "El precio no puede ser negativo.", "error"); return;
                }

                let formData = new FormData();
                formData.append("id", $("#id").val());
                formData.append("nombre", nombre);
                formData.append("artista", artista);
                formData.append("descripcion", descripcion);
                formData.append("cantidad_disponible", cantidad);
                formData.append("precio", precio);
                formData.append("status", $("#status").val());
                formData.append("imagenActualHidden", $("#imagenActualHidden").val());

                let inputArchivo = document.getElementById("inputGroupFile02");
                if (inputArchivo && inputArchivo.files.length > 0) {
                    formData.append("imagen", inputArchivo.files[0]);
                }
                $.ajax({
                    url: "cdModelo.php?option=modificar",
                    type: "POST",
                    data: formData,
                    contentType: false,
                    processData: false,
                    dataType: "json",
                    success: function (r) {
                        if (r.error) swal("Error", r.mensaje || "No se pudo actualizar.", "error");
                        if (r.exito == 1) {
                            swal("Éxito", "CD actualizado correctamente.", "success").then(() => {
                                location.reload();
                            });
                        }
                    },
                    error: function (xhr, status, error) {
                        swal("Error", "Error en la conexión: " + error, "error");
                    }
                });
            });
        },
        error: function () { swal("Error", "No se pudo conectar al servidor.", "error"); }
    });
}

// ==============================
// ELIMINAR
// ==============================
function Eliminar(id) {
    swal({
        title: "¿Eliminar CD?",
        text: "Esta acción no se puede deshacer.",
        icon: "warning",
        buttons: ["Cancelar", "Sí, eliminar"],
        dangerMode: true
    }).then(function (confirmado) {
        if (!confirmado) return;
        $.ajax({
            url: "cdModelo.php?option=eliminar&id=" + id,
            type: "GET",
            dataType: "json",
            success: function (r) {
                if (r.error) swal("Error", "No se pudo eliminar el CD.", "error");
                if (r.exito == 1) {
                    swal("Eliminado", "CD eliminado correctamente.", "success").then(() => {
                        location.reload();
                    });
                }
            },
            error: function () { swal("Error", "Error en la conexión.", "error"); }
        });
    });
}
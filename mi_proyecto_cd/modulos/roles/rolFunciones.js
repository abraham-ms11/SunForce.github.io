function Incluir() {
  let header = document.querySelector(".modal-header");
  let title = document.querySelector("#modalTitle");

  if (title) title.innerHTML = "Nuevo Rol";
  if (header) {
    header.classList.remove("headerUpdate");
    header.classList.add("headerRegister");
  }

  $("#idRol").val("");
  $("#nombre").val("");
  $("#descripcion").val("");
  $("#status").val("1");
  
  // Desmarcar todos los checkboxes
  $("input[name='intereses[]']").prop("checked", false);

  $("#formRol").off("submit").on("submit", function (event) {
    event.preventDefault();

    let nombre = $("#nombre").val().trim();
    let descripcion = $("#descripcion").val().trim();
    
    // Obtener los checkboxes seleccionados
    let accesosSeleccionados = [];
    $("input[name='intereses[]']:checked").each(function() {
      accesosSeleccionados.push($(this).val());
    });
    let accesos = accesosSeleccionados.join(", ");

    if (nombre === "" || descripcion === "") {
      swal("Error", "Complete todos los campos obligatorios.", "error");
      return;
    }
    
    if (accesosSeleccionados.length === 0) {
      swal("Error", "Debe seleccionar al menos un acceso.", "error");
      return;
    }

    let formData = new FormData();
    formData.append("nombre", nombre);
    formData.append("descripcion", descripcion);
    formData.append("accesos", accesos);
    formData.append("status", $("#status").val());

    $.ajax({
      url: "rolModelo.php?option=incluir",
      type: "POST",
      data: formData,
      contentType: false,
      processData: false,
      dataType: "json",
      success: function (respuesta) {
        if (respuesta.error == 1) {
          swal("Error", "El rol ya existe.", "error");
        } else if (respuesta.error == 2) {
          swal("Error", "Campos vacíos.", "error");
        } else if (respuesta.error == 3) {
          swal("Error", "Datos inválidos.", "error");
        } else if (respuesta.exito == 1) {
          console.log("Agregado con éxito");
          swal("Éxito", "Rol registrado correctamente.", "success").then(() => {
            location.reload();
          });
        }
      },
      error: function(xhr) {
        swal("Error", "Error de conexión.", "error");
      }
    });
  });
}

function Modificar(id) {
  let header = document.querySelector(".modal-header");
  let title = document.querySelector("#modalTitle");

  if (title) title.innerHTML = "Modificar Rol";
  if (header) {
    header.classList.remove("headerRegister");
    header.classList.add("headerUpdate");
  }

  $.ajax({
    url: "rolModelo.php?option=modificarConsultar&id=" + id,
    type: "GET",
    dataType: "json",
    success: function (data) {
      if (data.exito == 1) {
        $("#idRol").val(data.id);
        $("#nombre").val(data.nombre);
        $("#descripcion").val(data.descripcion);
        $("#status").val(data.status);
        
        // Desmarcar todos los checkboxes primero
        $("input[name='intereses[]']").prop("checked", false);
        
        // Marcar los checkboxes según los accesos guardados
        if (data.accesos) {
          let accesosArray = data.accesos.split(", ");
          accesosArray.forEach(function(acceso) {
            $("input[name='intereses[]'][value='" + acceso.trim() + "']").prop("checked", true);
          });
        }

        $("#formRol").off("submit").on("submit", function (e) {
          e.preventDefault();

          let idRol = $("#idRol").val();
          let nombre = $("#nombre").val().trim();
          let descripcion = $("#descripcion").val().trim();
          
          // Obtener los checkboxes seleccionados
          let accesosSeleccionados = [];
          $("input[name='intereses[]']:checked").each(function() {
            accesosSeleccionados.push($(this).val());
          });
          let accesos = accesosSeleccionados.join(", ");

          if (!idRol || nombre === "" || descripcion === "") {
            swal("Error", "Complete todos los campos.", "error");
            return;
          }
          
          if (accesosSeleccionados.length === 0) {
            swal("Error", "Debe seleccionar al menos un acceso.", "error");
            return;
          }

          let formData = new FormData();
          formData.append("id", idRol);
          formData.append("nombre", nombre);
          formData.append("descripcion", descripcion);
          formData.append("accesos", accesos);
          formData.append("status", $("#status").val());

          $.ajax({
            url: "rolModelo.php?option=modificar",
            type: "POST",
            data: formData,
            contentType: false,
            processData: false,
            dataType: "json",
            success: function (respuesta) {
              if (respuesta.error) {
                swal("Error", respuesta.mensaje || "Error al actualizar.", "error");
              } else if (respuesta.exito == 1) {
                console.log("Modificado con éxito");
                swal("Éxito", "Rol actualizado correctamente.", "success").then(() => {
                  location.reload();
                });
              }
            },
            error: function(xhr) {
              swal("Error", "Error de conexión.", "error");
            }
          });
        });
      } else {
        swal("Error", "Rol no encontrado.", "error");
      }
    },
    error: function(xhr) {
      swal("Error", "Error al cargar datos.", "error");
    }
  });
}

function Eliminar(id) {
  swal({
    title: "¿Está seguro?",
    text: "Este rol será eliminado PERMANENTEMENTE de la base de datos. ¡No se puede deshacer!",
    icon: "warning",
    buttons: ["Cancelar", "Sí, eliminar"],
    dangerMode: true,
  }).then((confirmed) => {
    if (confirmed) {
      $.ajax({
        url: "rolModelo.php?option=eliminar&id=" + id,
        type: "GET",
        dataType: "json",
        success: function (respuesta) {
          if (respuesta.error == 1) {
            swal("Error", "Rol no encontrado.", "error");
          } else if (respuesta.exito == 1) {
            console.log("Eliminado con éxito");
            swal("Éxito", "Rol eliminado permanentemente.", "success").then(() => {
              location.reload();
            });
          } else if (respuesta.error) {
            swal("Error", respuesta.mensaje || "Error al eliminar.", "error");
          }
        },
        error: function(xhr) {
          swal("Error", "Error de conexión: " + xhr.responseText, "error");
        }
      });
    }
  });
}

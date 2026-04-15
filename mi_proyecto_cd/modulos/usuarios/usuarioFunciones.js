function validarCorreo(correo) {
  const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  return regex.test(correo);
}

function cargarRoles(rolSeleccionado) {
  $.ajax({
    url: "usuarioModelo.php?option=listarRoles",
    type: "GET",
    dataType: "json",
    success: function (data) {
      var select = $("#rolid");
      select.empty().append('<option value="">Seleccione un rol</option>');
      if (data.exito == 1 && data.roles.length > 0) {
        $.each(data.roles, function (i, rol) {
          var selected = String(rol.id) === String(rolSeleccionado) ? ' selected' : '';
          select.append('<option value="' + rol.id + '"' + selected + '>' + rol.nombre + '</option>');
        });
      } else {
        select.append('<option value="" disabled>No hay roles disponibles</option>');
      }
    },
    error: function () {
      $("#rolid").empty().append('<option value="">Error al cargar roles</option>');
    }
  });
}

function Incluir() {
  const header = document.querySelector(".modal-header");
  const title = document.querySelector("#modalTitle");
  const btnAction = document.querySelector("#btnActionForm");
  const btnText = document.querySelector("#btnText");

  if (title) title.innerHTML = "Nuevo Usuario";
  if (header) {
    header.classList.remove("headerUpdate");
    header.classList.add("headerRegister");
  }
  if (btnAction) {
    btnAction.classList.remove("btn-info");
    btnAction.classList.add("btn-primary");
  }
  if (btnText) btnText.innerHTML = "Guardar";

  $("#idUsuario").val("");
  $("#nombre").val("");
  $("#direccion").val("");
  $("#email").val("");
  $("#password").val("").prop("required", true);
  $("#passwordHelp").text("Minimo 6 caracteres.");
  $("#status").val("1");
  cargarRoles("");

  $("#formUsuarios").off("submit").on("submit", function (event) {
    event.preventDefault();
    if (!$(this).valid()) return;

    const nombre = $("#nombre").val().trim();
    const direccion = $("#direccion").val().trim();
    const email = $("#email").val().trim();
    const password = $("#password").val();
    const rolid = $("#rolid").val();
    const status = $("#status").val();

    if (nombre === "" || direccion === "" || email === "" || password === "" || rolid === "") {
      swal("Error", "Complete todos los campos obligatorios.", "error");
      return;
    }

    if (!validarCorreo(email)) {
      swal("Error", "Ingrese un correo valido.", "error");
      return;
    }

    if (password.length < 6) {
      swal("Error", "La contrasena debe tener al menos 6 caracteres.", "error");
      return;
    }

    const formData = new FormData();
    formData.append("nombre", nombre);
    formData.append("direccion", direccion);
    formData.append("email", email);
    formData.append("password", password);
    formData.append("rolid", rolid);
    formData.append("status", status);

    $.ajax({
      url: "usuarioModelo.php?option=incluir",
      type: "POST",
      data: formData,
      contentType: false,
      processData: false,
      dataType: "json",
      success: function (respuesta) {
        if (respuesta.error == 1) {
          swal("Error", "El correo ya esta registrado.", "error");
        } else if (respuesta.error == 2) {
          swal("Error", "Campos vacios.", "error");
        } else if (respuesta.error == 3) {
          swal("Error", "Datos invalidos.", "error");
        } else if (respuesta.error == 4) {
          swal("Error", "La contrasena debe tener al menos 6 caracteres.", "error");
        } else if (respuesta.exito == 1) {
          swal("Exito", "Usuario registrado correctamente.", "success").then(() => {
            location.reload();
          });
        }
      },
      error: function (xhr) {
        swal("Error", "Error del servidor: " + (xhr.responseText ? xhr.responseText.substring(0, 300) : "sin respuesta"), "error");
      }
    });
  });
}

function Modificar(id) {
  const header = document.querySelector(".modal-header");
  const title = document.querySelector("#modalTitle");

  if (title) title.innerHTML = "Modificar Usuario";
  if (header) {
    header.classList.remove("headerRegister");
    header.classList.add("headerUpdate");
  }
  const btnText = document.querySelector("#btnText");
  if (btnText) btnText.innerHTML = "Actualizar";

  $.ajax({
    url: "usuarioModelo.php?option=modificarConsultar&id=" + id,
    type: "GET",
    dataType: "json",
    success: function (data) {
      if (data.exito == 1) {
        $("#idUsuario").val(data.id);
        $("#nombre").val(data.nombre);
        $("#direccion").val(data.direccion);
        $("#email").val(data.email);
        $("#password").val("").prop("required", false);
        $("#passwordHelp").text("Dejar vacio para conservar la contrasena actual.");
        $("#status").val(data.status);
        cargarRoles(data.rolid);

        $("#formUsuarios").off("submit").on("submit", function (e) {
          e.preventDefault();
          if (!$(this).valid()) return;

          const idUsuario = $("#idUsuario").val();
          const nombre = $("#nombre").val().trim();
          const direccion = $("#direccion").val().trim();
          const email = $("#email").val().trim();
          const password = $("#password").val();
          const rolid = $("#rolid").val();
          const status = $("#status").val();

          if (!idUsuario || nombre === "" || direccion === "" || email === "" || rolid === "") {
            swal("Error", "Complete todos los campos obligatorios.", "error");
            return;
          }

          if (!validarCorreo(email)) {
            swal("Error", "Ingrese un correo valido.", "error");
            return;
          }

          if (password !== "" && password.length < 6) {
            swal("Error", "La contrasena debe tener al menos 6 caracteres.", "error");
            return;
          }

          const formData = new FormData();
          formData.append("id", idUsuario);
          formData.append("nombre", nombre);
          formData.append("direccion", direccion);
          formData.append("email", email);
          formData.append("password", password);
          formData.append("rolid", rolid);
          formData.append("status", status);

          $.ajax({
            url: "usuarioModelo.php?option=modificar",
            type: "POST",
            data: formData,
            contentType: false,
            processData: false,
            dataType: "json",
            success: function (respuesta) {
              if (respuesta.error == 1) {
                swal("Error", "El correo ya esta registrado por otro usuario.", "error");
              } else if (respuesta.error == 2) {
                swal("Error", "Usuario no encontrado.", "error");
              } else if (respuesta.error == 3) {
                swal("Error", "Campos vacios o invalidos.", "error");
              } else if (respuesta.error == 4) {
                swal("Error", "La contrasena debe tener al menos 6 caracteres.", "error");
              } else if (respuesta.exito == 1) {
                swal("Exito", "Usuario actualizado correctamente.", "success").then(() => {
                  location.reload();
                });
              }
            },
            error: function (xhr) {
              swal("Error", "Error del servidor: " + (xhr.responseText ? xhr.responseText.substring(0, 300) : "sin respuesta"), "error");
            }
          });
        });
      } else {
        swal("Error", "Usuario no encontrado.", "error");
      }
    },
    error: function () {
      swal("Error", "Error al cargar datos del usuario.", "error");
    }
  });
}

function Eliminar(id) {
  swal({
    title: "\u00bfEst\u00e1 seguro de eliminar este registro?",
    text: "Una vez confirmado, el usuario se eliminara de forma permanente.",
    icon: "warning",
    buttons: true,
    dangerMode: true
  }).then((confirmed) => {
    if (confirmed) {
      $.ajax({
        url: "usuarioModelo.php?option=eliminar&id=" + id,
        type: "GET",
        dataType: "json",
        success: function (respuesta) {
          if (respuesta.error == 1) {
            swal("Error", "Usuario no encontrado.", "error");
          } else if (respuesta.exito == 1) {
            swal("Exito", "Usuario eliminado correctamente.", "success").then(() => {
              location.reload();
            });
          } else {
            swal("Error", "No se pudo eliminar el usuario.", "error");
          }
        },
        error: function (xhr) {
          swal("Error", "Error del servidor: " + (xhr.responseText ? xhr.responseText.substring(0, 300) : "sin respuesta"), "error");
        }
      });
    }
  });
}

$(document).ready(function () {
  $("#formUsuarios").validate();
});

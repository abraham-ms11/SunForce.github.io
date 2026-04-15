$(document).ready(function () {

    $("#formDefault").on("submit", function (e) {

        e.preventDefault();

        $.ajax({
            type: "POST",
            url: "loginModelo.php?option=buscar",
            dataType: "json",
            data: $(this).serialize(),

            success: function (respuesta) {

                if (respuesta.error == 1) {
                    swal("Error", "Usuario o contraseña incorrectos", "error");
                }

                if (respuesta.error == 2) {
                    swal("Error", "Debe completar los datos", "error");
                }

                if (respuesta.exito == 1) {
                    swal("Bienvenido", respuesta.nombre, "success")
                        .then(() => {
                            window.location.href = respuesta.redirect;
                        });
                }

            },

            error: function () {
                swal("Error", "Ocurrió un problema al iniciar sesión", "error");
            }

        });

    });

});
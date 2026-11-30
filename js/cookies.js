
"use strict";

// Esperar a que se cargue el documento.
document.addEventListener("DOMContentLoaded", function () {

    const botonTema = document.querySelector("#cambiar-tema");

    // Recuperar el tema guardado.
    const temaGuardado = obtenerCookie("tema");

    if (temaGuardado === "oscuro") {

        aplicarTema("oscuro");

    } else {

        aplicarTema("claro");

    }

    // Comprobar que existe el botón.
    if (botonTema) {

        botonTema.addEventListener("click", function () {

            const temaActual = document.body.dataset.tema;

            if (temaActual === "oscuro") {

                aplicarTema("claro");
                guardarCookie("tema", "claro", 30);

            } else {

                aplicarTema("oscuro");
                guardarCookie("tema", "oscuro", 30);

            }

        });

    }

});


// FUNCIÓN PARA GUARDAR UNA COOKIE.
function guardarCookie(nombre, valor, dias) {

    const fecha = new Date();

    fecha.setTime(
        fecha.getTime() + (dias * 24 * 60 * 60 * 1000)
    );

    const caducidad = "expires=" + fecha.toUTCString();

    document.cookie =
        nombre + "=" + encodeURIComponent(valor) +
        ";" + caducidad +
        ";path=/" +
        ";SameSite=Lax";

}


// FUNCIÓN PARA LEER UNA COOKIE.
function obtenerCookie(nombre) {

    const nombreCookie = nombre + "=";

    const cookies = document.cookie.split(";");

    for (let i = 0; i < cookies.length; i++) {

        let cookie = cookies[i].trim();

        if (cookie.indexOf(nombreCookie) === 0) {

            return decodeURIComponent(
                cookie.substring(nombreCookie.length)
            );

        }

    }

    return null;

}


// FUNCIÓN PARA APLICAR EL TEMA.
function aplicarTema(tema) {

    document.body.dataset.tema = tema;

}

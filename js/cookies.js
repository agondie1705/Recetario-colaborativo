
"use strict";

// Esperar a que el documento HTML esté completamente cargado
// antes de ejecutar la configuración del tema.
document.addEventListener("DOMContentLoaded", function () {

    // Buscar el botón que permite cambiar entre el tema claro y el oscuro.
    const botonTema = document.querySelector("#cambiar-tema");


    // Recuperar el tema guardado previamente en la cookie llamada "tema".
    const temaGuardado = obtenerCookie("tema");


    // Comprobar qué tema tiene guardado el usuario.
    if (temaGuardado === "oscuro") {

        // Si la cookie indica que el tema es oscuro, aplicarlo.
        aplicarTema("oscuro");

    } else {

        // Si no hay un tema oscuro guardado, aplicar el tema claro.
        aplicarTema("claro");

    }


    // Comprobar que el botón para cambiar el tema existe en el documento.
    if (botonTema) {

        // Añadir un evento para detectar los clics sobre el botón.
        botonTema.addEventListener("click", function () {

            // Recuperar el tema que está aplicado actualmente al documento.
            const temaActual = document.body.dataset.tema;


            // Comprobar si el tema actual es oscuro.
            if (temaActual === "oscuro") {

                // Cambiar al tema claro.
                aplicarTema("claro");

                // Guardar la preferencia del usuario en una cookie durante 30 días.
                guardarCookie("tema", "claro", 30);

            } else {

                // Cambiar al tema oscuro.
                aplicarTema("oscuro");

                // Guardar la preferencia del usuario en una cookie durante 30 días.
                guardarCookie("tema", "oscuro", 30);

            }

        });

    }

});


// Función para guardar una cookie en el navegador.
// Recibe el nombre de la cookie, su valor y el número de días que permanecerá activa.
function guardarCookie(nombre, valor, dias) {

    // Crear un objeto Date para obtener la fecha y hora actuales.
    const fecha = new Date();


    // Calcular la fecha de caducidad de la cookie.
    // Se suman los días indicados convertidos a milisegundos.
    fecha.setTime(
        fecha.getTime() + (dias * 24 * 60 * 60 * 1000)
    );


    // Convertir la fecha de caducidad al formato UTC.
    const caducidad = "expires=" + fecha.toUTCString();


    // Crear y guardar la cookie con sus propiedades.
    document.cookie =
        nombre + "=" + encodeURIComponent(valor) +
        ";" + caducidad +
        ";path=/" +
        ";SameSite=Lax";

}


// Función para recuperar el valor de una cookie.
// Recibe el nombre de la cookie que se desea consultar.
function obtenerCookie(nombre) {

    // Construir el texto que identifica el inicio de la cookie buscada.
    const nombreCookie = nombre + "=";


    // Recuperar todas las cookies disponibles en el documento.
    // Se separan por el carácter punto y coma.
    const cookies = document.cookie.split(";");


    // Recorrer todas las cookies almacenadas.
    for (let i = 0; i < cookies.length; i++) {

        // Eliminar los espacios sobrantes al principio y al final.
        let cookie = cookies[i].trim();


        // Comprobar si la cookie actual comienza con el nombre buscado.
        if (cookie.indexOf(nombreCookie) === 0) {

            // Extraer el valor de la cookie y decodificarlo.
            return decodeURIComponent(
                cookie.substring(nombreCookie.length)
            );

        }

    }


    // Si no se encuentra la cookie, devolver null.
    return null;

}


// Función para aplicar el tema visual seleccionado.
// Recibe como parámetro el tema que se desea establecer.
function aplicarTema(tema) {

    // Guardar el tema en el atributo data-tema del elemento body.
    // El CSS puede utilizar este atributo para aplicar los estilos correspondientes.
    document.body.dataset.tema = tema;

}

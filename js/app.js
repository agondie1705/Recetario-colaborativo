
"use strict";

// Configuración general de la aplicación.
const configuracionApp = {
    nombre: "Recetario colaborativo",
    maximoCaracteresDescripcion: 500,
    formatosImagen: ["image/jpeg", "image/png", "image/webp"]
};

// Esperar a que el documento HTML esté cargado.
document.addEventListener("DOMContentLoaded", function () {

    console.log("JavaScript del recetario cargado correctamente.");

    //Confirmación antes de realizar acciones importantes.
    configurarConfirmaciones();

    //Vista previa de imágenes.
    configurarVistaPreviaImagen();

    //Contador de caracteres.
    configurarContadores();

    // Sonidos.
    configurarSonidos();


});


//Confirmar acciones.
function configurarConfirmaciones() {

    const elementos = document.querySelectorAll("[data-confirmar]");

    elementos.forEach(function (elemento) {

        elemento.addEventListener("click", function (evento) {

            const mensaje = elemento.dataset.confirmar;

            const confirmado = window.confirm(mensaje);

            if (!confirmado) {
                evento.preventDefault();
            }

        });

    });

}


//Mostrar una vista previa de una imagen.
function configurarVistaPreviaImagen() {

    const camposImagen = document.querySelectorAll("[data-preview]");

    camposImagen.forEach(function (campo) {

        campo.addEventListener("change", function () {

            const archivo = campo.files[0];

            const destino = document.querySelector(
                campo.dataset.preview
            );

            if (!archivo || !destino) {
                return;
            }

            // Comprobar que el archivo es una imagen.
            if (!archivo.type.startsWith("image/")) {

                destino.textContent = "El archivo seleccionado no es una imagen.";
                return;

            }

            // Crear una dirección temporal para mostrar la imagen.
            const direccionImagen = URL.createObjectURL(archivo);

            destino.innerHTML = "";

            const imagen = document.createElement("img");

            imagen.src = direccionImagen;
            imagen.alt = "Vista previa de la imagen seleccionada";
            imagen.style.maxWidth = "200px";
            imagen.style.height = "auto";

            destino.appendChild(imagen);

        });

    });

}


//Contar caracteres.
function configurarContadores() {

    const campos = document.querySelectorAll("[data-contador]");

    campos.forEach(function (campo) {

        const destino = document.querySelector(
            campo.dataset.contador
        );

        if (!destino) {
            return;
        }

        function actualizarContador() {

            const caracteres = campo.value.length;

            destino.textContent = caracteres + " caracteres";

        }

        campo.addEventListener("input", actualizarContador);

        // Mostrar el contador desde el principio.
        actualizarContador();

    });

}

// Configurar sonidos de los botones.
function configurarSonidos() {

    // Crear el objeto de audio con la ruta del sonido.
    const sonidoClick = new Audio(
        "/Recetario-colaborativo/audio/audio_pagina.mp3"
    );

    // Escuchar los clics realizados en cualquier parte del documento.
    document.addEventListener("click", function (evento) {

        // Identificar si el elemento pulsado es un botón o un enlace con clase btn.
        const boton = evento.target.closest("button, .btn");

        // Si no es un botón o el evento ya ha sido cancelado, no hacer nada.
        if (!boton || evento.defaultPrevented) {
            return;
        }

        // Comprobar si el elemento pulsado es un enlace que cambia de página.
        if (boton.tagName === "A" && boton.href) {

            // Evitar que el navegador cambie de página inmediatamente.
            evento.preventDefault();

            // Reiniciar el sonido para que empiece desde el principio.
            sonidoClick.currentTime = 0;

            // Reproducir el sonido.
            sonidoClick.play().catch(function () {

                // Si no se puede reproducir el sonido, navegar igualmente.
                window.location.href = boton.href;

            });

            // Esperar 400 milisegundos antes de cambiar de página.
            setTimeout(function () {

                // Redirigir al usuario a la dirección del enlace.
                window.location.href = boton.href;

            }, 400);

        } else {

            // Si es un botón normal, reiniciar el sonido.
            sonidoClick.currentTime = 0;

            // Reproducir el sonido sin retrasar la acción del botón.
            sonidoClick.play().catch(function (error) {

                // Mostrar un error en la consola si falla la reproducción.
                console.error("Error al reproducir el sonido:", error);

            });

        }

    });

}
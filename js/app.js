
"use strict";

// Esperar a que el documento HTML esté completamente cargado
// antes de ejecutar las funciones de configuración.
document.addEventListener("DOMContentLoaded", function () {

    // Mostrar un mensaje en la consola para comprobar que JavaScript se ha cargado.
    console.log("JavaScript del recetario cargado correctamente.");

    // Configurar las confirmaciones antes de realizar determinadas acciones.
    configurarConfirmaciones();

    // Configurar los sonidos de los botones y enlaces.
    configurarSonidos();

});


// Función para configurar las confirmaciones antes de realizar acciones importantes.
function configurarConfirmaciones() {

    // Seleccionar todos los elementos HTML que tengan el atributo data-confirmar.
    const elementos = document.querySelectorAll("[data-confirmar]");

    // Recorrer todos los elementos seleccionados.
    elementos.forEach(function (elemento) {

        // Añadir un evento que se ejecuta cuando el usuario hace clic.
        elemento.addEventListener("click", function (evento) {

            // Recuperar el mensaje de confirmación almacenado en el atributo data-confirmar.
            const mensaje = elemento.dataset.confirmar;

            // Mostrar una ventana de confirmación al usuario.
            const confirmado = window.confirm(mensaje);

            // Si el usuario cancela la acción, evitar que se ejecute el evento.
            if (!confirmado) {
                evento.preventDefault();
            }

        });

    });

}


// Función para configurar los sonidos de los botones y enlaces.
function configurarSonidos() {

    // Crear un objeto de audio utilizando el archivo de sonido de la aplicación.
    const sonidoClick = new Audio("./audio/audio_pagina.mp3");


    // Escuchar los clics realizados en cualquier parte del documento.
    // Se utiliza un único evento para detectar los clics en botones y enlaces.
    document.addEventListener("click", function (evento) {

        // Comprobar si el elemento pulsado es un botón
        // o un enlace que tenga la clase btn.
        // closest() permite localizar también el elemento padre correspondiente.
        const boton = evento.target.closest("button, .btn");


        // Si el elemento pulsado no es un botón o enlace válido,
        // o si el evento ya ha sido cancelado, no hacer nada.
        if (!boton || evento.defaultPrevented) {
            return;
        }


        // Comprobar si el elemento pulsado es un enlace que tiene una dirección de destino.
        if (boton.tagName === "A" && boton.href) {

            // Evitar que el navegador cambie de página inmediatamente.
            evento.preventDefault();

            // Reiniciar la reproducción para que el sonido empiece desde el principio.
            sonidoClick.currentTime = 0;

            // Reproducir el sonido del clic.
            sonidoClick.play().catch(function () {

                // Si no se puede reproducir el sonido,
                // navegar igualmente a la dirección del enlace.
                window.location.href = boton.href;

            });


            // Esperar 400 milisegundos antes de cambiar de página.
            // Este tiempo permite que se escuche el sonido antes de navegar.
            setTimeout(function () {

                // Redirigir al usuario a la dirección del enlace pulsado.
                window.location.href = boton.href;

            }, 400);


        } else {

            // Si el elemento pulsado es un botón normal,
            // reiniciar el sonido para reproducirlo desde el principio.
            sonidoClick.currentTime = 0;

            // Reproducir el sonido sin retrasar la acción del botón.
            sonidoClick.play().catch(function (error) {

                // Mostrar en la consola el error si no se puede reproducir el sonido.
                console.error("Error al reproducir el sonido:", error);

            });

        }

    });

}

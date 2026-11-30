
"use strict";

// Configuración general de la aplicación.
const configuracionApp = {
    nombre: "Recetario colaborativo",
    maximoCaracteresDescripcion: 500,
    formatosImagen: ["image/jpeg", "image/png", "image/webp"]
};


// Esperar a que el documento HTML esté completamente cargado
// antes de ejecutar las funciones de configuración.
document.addEventListener("DOMContentLoaded", function () {

    // Mostrar un mensaje en la consola para comprobar que JavaScript se ha cargado.
    console.log("JavaScript del recetario cargado correctamente.");

    // Configurar las confirmaciones antes de realizar determinadas acciones.
    configurarConfirmaciones();

    // Configurar la vista previa de las imágenes seleccionadas.
    configurarVistaPreviaImagen();

    // Configurar los contadores de caracteres de los campos de texto.
    configurarContadores();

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


// Función para mostrar una vista previa de las imágenes seleccionadas.
function configurarVistaPreviaImagen() {

    // Seleccionar los campos que contienen el atributo data-preview.
    const camposImagen = document.querySelectorAll("[data-preview]");

    // Recorrer todos los campos de selección de imágenes.
    camposImagen.forEach(function (campo) {

        // Detectar cuando el usuario selecciona un archivo.
        campo.addEventListener("change", function () {

            // Recuperar el primer archivo seleccionado.
            const archivo = campo.files[0];

            // Buscar el elemento HTML donde se mostrará la vista previa.
            // El selector se obtiene del atributo data-preview.
            const destino = document.querySelector(
                campo.dataset.preview
            );

            // Si no se ha seleccionado ningún archivo o no existe el destino,
            // finalizar la ejecución de esta función.
            if (!archivo || !destino) {
                return;
            }


            // Comprobar que el archivo seleccionado es una imagen.
            if (!archivo.type.startsWith("image/")) {

                // Mostrar un mensaje si el archivo no es una imagen.
                destino.textContent = "El archivo seleccionado no es una imagen.";
                return;

            }


            // Crear una dirección URL temporal a partir del archivo seleccionado.
            // Esta dirección permite mostrar la imagen sin subirla al servidor.
            const direccionImagen = URL.createObjectURL(archivo);

            // Vaciar el contenido anterior del elemento de destino.
            destino.innerHTML = "";

            // Crear dinámicamente un elemento HTML de imagen.
            const imagen = document.createElement("img");

            // Asignar a la imagen la dirección temporal creada anteriormente.
            imagen.src = direccionImagen;

            // Añadir un texto alternativo para mejorar la accesibilidad.
            imagen.alt = "Vista previa de la imagen seleccionada";

            // Establecer un ancho máximo de 200 píxeles.
            imagen.style.maxWidth = "200px";

            // Mantener la proporción original de la imagen.
            imagen.style.height = "auto";

            // Insertar la imagen dentro del elemento de destino.
            destino.appendChild(imagen);

        });

    });

}


// Función para contar los caracteres introducidos en determinados campos.
function configurarContadores() {

    // Seleccionar los campos que contienen el atributo data-contador.
    const campos = document.querySelectorAll("[data-contador]");

    // Recorrer todos los campos seleccionados.
    campos.forEach(function (campo) {

        // Buscar el elemento HTML donde se mostrará el contador.
        // El selector se obtiene del atributo data-contador.
        const destino = document.querySelector(
            campo.dataset.contador
        );

        // Si no existe el elemento donde mostrar el contador,
        // finalizar la ejecución para este campo.
        if (!destino) {
            return;
        }


        // Función encargada de actualizar el número de caracteres.
        function actualizarContador() {

            // Obtener la longitud del texto introducido en el campo.
            const caracteres = campo.value.length;

            // Mostrar el número de caracteres en el elemento de destino.
            destino.textContent = caracteres + " caracteres";

        }


        // Actualizar el contador cada vez que el usuario modifica el contenido.
        campo.addEventListener("input", actualizarContador);

        // Mostrar el contador desde el principio,
        // teniendo en cuenta el contenido inicial del campo.
        actualizarContador();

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


"use strict";

// Configuración general de la aplicación.
const configuracionApp = {
    nombre: "Recetario colaborativo",
    maximoCaracteresDescripcion: 500,
    formatosImagen: ["image/jpeg", "image/png", "image/webp"]
};

// Obtener la ruta base del proyecto definida desde PHP.
const rutaBase = window.RUTA_BASE || "";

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

// Función para configurar los sonidos de los botones y enlaces.
function configurarSonidos() {

    // Crear un objeto de audio utilizando la ruta base del proyecto.
    const sonidoClick = new Audio(rutaBase + "/audio/audio_pagina.mp3");

    // Establecer el volumen del sonido.
    sonidoClick.volume = 0.5;
    sonidoClick.preload = "auto";

    // Cargar el archivo de audio.
    sonidoClick.load();

    // Escuchar los clics realizados en botones y enlaces.
    document.addEventListener("click", function (evento) {

        // Identificar el botón o enlace pulsado.
        const boton = evento.target.closest("button, .btn");

        // Si no se ha pulsado un botón o enlace, finalizar.
        if (!boton || evento.defaultPrevented) {
            return;
        }

        // Identificar si el botón pertenece a un formulario.
        const formulario = boton.closest("form");

        // Comprobar si se trata de un enlace.
        const esEnlace = boton.tagName === "A" && boton.href;

        // Comprobar si se trata de un botón que envía un formulario.
        const enviaFormulario = formulario &&
            (boton.type === "submit" || boton.getAttribute("type") === null);

        // Si no hay navegación ni envío de formulario,
        // reproducir el sonido sin modificar el comportamiento del botón.
        if (!esEnlace && !enviaFormulario) {

            sonidoClick.currentTime = 0;

            sonidoClick.play().catch(function (error) {
                console.error("Error al reproducir el audio:", error);
            });

            return;
        }

        // Evitar la navegación o el envío inmediato del formulario.
        evento.preventDefault();

        // Reiniciar el sonido.
        sonidoClick.currentTime = 0;

        // Reproducir el sonido antes de continuar con la acción.
        sonidoClick.play().then(function () {

            // Esperar a que termine el sonido.
            sonidoClick.addEventListener("ended", function continuar() {

                sonidoClick.removeEventListener("ended", continuar);

                // Navegar si se ha pulsado un enlace.
                if (esEnlace) {
                    window.location.href = boton.href;
                }

                // Enviar el formulario si se ha pulsado su botón de envío.
                if (enviaFormulario) {
                    formulario.requestSubmit(boton);
                }

            }, { once: true });

        }).catch(function (error) {

            // Si falla el audio, ejecutar igualmente la acción.
            console.error("Error al reproducir el audio:", error);

            if (esEnlace) {
                window.location.href = boton.href;
            }

            if (enviaFormulario) {
                formulario.requestSubmit(boton);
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

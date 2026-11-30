
"use strict";

// Esperar a que el documento HTML esté completamente cargado
// antes de configurar las validaciones de los formularios.
document.addEventListener("DOMContentLoaded", function () {

    // Seleccionar todos los formularios que tengan el atributo data-validar.
    const formularios = document.querySelectorAll(
        "form[data-validar]"
    );


    // Recorrer todos los formularios seleccionados.
    formularios.forEach(function (formulario) {

        // Añadir un evento que se ejecuta cuando se intenta enviar el formulario.
        formulario.addEventListener("submit", function (evento) {

            // Ejecutar la función principal para comprobar si el formulario es válido.
            const formularioValido = validarFormulario(formulario);


            // Si el formulario no es válido, impedir su envío.
            if (!formularioValido) {
                evento.preventDefault();
            }

        });

    });

});


// Función principal encargada de validar todos los campos de un formulario.
// Recibe el formulario que se desea comprobar.
function validarFormulario(formulario) {

    // Inicializar la variable que indica si el formulario es válido.
    let valido = true;


    // Obtener todos los campos del formulario que tengan el atributo data-campo.
    const campos = formulario.querySelectorAll("[data-campo]");


    // Recorrer todos los campos para comprobar sus valores.
    campos.forEach(function (campo) {

        // Validar individualmente el campo actual.
        const resultado = validarCampo(campo);


        // Comprobar si la validación del campo ha fallado.
        if (!resultado.valido) {

            // Indicar que el formulario completo no es válido.
            valido = false;

            // Mostrar el mensaje de error correspondiente al campo.
            mostrarError(campo, resultado.mensaje);

        } else {

            // Si el campo es válido, eliminar cualquier error anterior.
            eliminarError(campo);

        }

    });


    // Devolver el resultado final de la validación del formulario.
    return valido;

}


// Función encargada de validar un campo individual.
// Recibe el campo HTML que se desea comprobar.
function validarCampo(campo) {

    // Recuperar el valor del campo eliminando los espacios sobrantes.
    const valor = campo.value.trim();


    // Comprobar si el campo es obligatorio y está vacío.
    if (campo.hasAttribute("required") && valor === "") {

        // Devolver un resultado negativo con el mensaje correspondiente.
        return {
            valido: false,
            mensaje: "Este campo es obligatorio."
        };

    }


    // Comprobar que el contenido alcanza la longitud mínima establecida.
    if (campo.minLength > 0 && valor.length < campo.minLength) {

        // Devolver un resultado negativo indicando el mínimo de caracteres.
        return {
            valido: false,
            mensaje: "Debes introducir al menos " +
                campo.minLength + " caracteres."
        };

    }


    // Comprobar que el contenido no supera la longitud máxima permitida.
    if (campo.maxLength > 0 && valor.length > campo.maxLength) {

        // Devolver un resultado negativo indicando el máximo de caracteres.
        return {
            valido: false,
            mensaje: "No puedes superar los " +
                campo.maxLength + " caracteres."
        };

    }


    // Comprobar que los campos cuyo nombre sea "nombre"
    // contienen únicamente los caracteres permitidos.
    if (campo.name === "nombre" && valor !== "") {

        // Expresión regular que permite letras, números, espacios
        // y determinados signos de puntuación.
        const patronNombre = /^[A-Za-zÁÉÍÓÚáéíóúÜüÑñ0-9\s.,'-]+$/;


        // Comprobar si el valor cumple el patrón establecido.
        if (!patronNombre.test(valor)) {

            // Devolver un resultado negativo si contiene caracteres no permitidos.
            return {
                valido: false,
                mensaje: "El nombre contiene caracteres no permitidos."
            };

        }

    }


    // Si ninguna comprobación ha fallado, devolver que el campo es válido.
    return {
        valido: true,
        mensaje: ""
    };

}


// Función encargada de mostrar un mensaje de error debajo de un campo.
// Recibe el campo que ha fallado y el mensaje que se debe mostrar.
function mostrarError(campo, mensaje) {

    // Eliminar primero cualquier mensaje de error anterior del mismo campo.
    eliminarError(campo);


    // Crear dinámicamente un elemento HTML small para mostrar el error.
    const error = document.createElement("small");

    // Añadir una clase CSS para dar formato al mensaje de error.
    error.classList.add("mensaje-error");

    // Introducir el texto del mensaje de error.
    // textContent evita interpretar el contenido como código HTML.
    error.textContent = mensaje;


    // Añadir una clase CSS al campo para indicar visualmente que no es válido.
    campo.classList.add("campo-invalido");


    // Insertar el mensaje de error inmediatamente después del campo.
    campo.insertAdjacentElement("afterend", error);

}


// Función encargada de eliminar el mensaje de error de un campo.
// Recibe el campo del que se desea eliminar el error.
function eliminarError(campo) {

    // Quitar la clase CSS que indica que el campo contiene un error.
    campo.classList.remove("campo-invalido");


    // Obtener el siguiente elemento HTML que aparece después del campo.
    const siguiente = campo.nextElementSibling;


    // Comprobar si el siguiente elemento existe
    // y tiene la clase correspondiente a los mensajes de error.
    if (
        siguiente &&
        siguiente.classList.contains("mensaje-error")
    ) {

        // Eliminar el mensaje de error del documento.
        siguiente.remove();

    }

}

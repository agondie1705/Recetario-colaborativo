
"use strict";

// Esperar a que se cargue el HTML.
document.addEventListener("DOMContentLoaded", function () {

    const formularios = document.querySelectorAll(
        "form[data-validar]"
    );

    formularios.forEach(function (formulario) {

        formulario.addEventListener("submit", function (evento) {

            const formularioValido = validarFormulario(formulario);

            if (!formularioValido) {
                evento.preventDefault();
            }

        });

    });

});


// FUNCIÓN PRINCIPAL DE VALIDACIÓN.
function validarFormulario(formulario) {

    let valido = true;

    // Obtener todos los campos que queremos validar.
    const campos = formulario.querySelectorAll("[data-campo]");

    campos.forEach(function (campo) {

        const resultado = validarCampo(campo);

        if (!resultado.valido) {

            valido = false;

            mostrarError(campo, resultado.mensaje);

        } else {

            eliminarError(campo);

        }

    });

    return valido;

}


// VALIDAR UN CAMPO INDIVIDUAL.
function validarCampo(campo) {

    const valor = campo.value.trim();

    // Comprobar campos obligatorios.
    if (campo.hasAttribute("required") && valor === "") {

        return {
            valido: false,
            mensaje: "Este campo es obligatorio."
        };

    }

    // Comprobar longitud mínima.
    if (campo.minLength > 0 && valor.length < campo.minLength) {

        return {
            valido: false,
            mensaje: "Debes introducir al menos " +
                campo.minLength + " caracteres."
        };

    }

    // Comprobar longitud máxima.
    if (campo.maxLength > 0 && valor.length > campo.maxLength) {

        return {
            valido: false,
            mensaje: "No puedes superar los " +
                campo.maxLength + " caracteres."
        };

    }

    // Comprobar que el nombre contiene caracteres permitidos.
    if (campo.name === "nombre" && valor !== "") {

        const patronNombre = /^[A-Za-zÁÉÍÓÚáéíóúÜüÑñ0-9\s.,'-]+$/;

        if (!patronNombre.test(valor)) {

            return {
                valido: false,
                mensaje: "El nombre contiene caracteres no permitidos."
            };

        }

    }

    return {
        valido: true,
        mensaje: ""
    };

}


// MOSTRAR MENSAJE DE ERROR.
function mostrarError(campo, mensaje) {

    eliminarError(campo);

    const error = document.createElement("small");

    error.classList.add("mensaje-error");
    error.textContent = mensaje;

    campo.classList.add("campo-invalido");

    campo.insertAdjacentElement("afterend", error);

}


// ELIMINAR MENSAJE DE ERROR.
function eliminarError(campo) {

    campo.classList.remove("campo-invalido");

    const siguiente = campo.nextElementSibling;

    if (
        siguiente &&
        siguiente.classList.contains("mensaje-error")
    ) {

        siguiente.remove();

    }

}

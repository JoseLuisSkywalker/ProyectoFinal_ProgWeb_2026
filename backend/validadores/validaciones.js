/*
 * ==========================================================
 * VALIDACIONES DEL LADO DEL CLIENTE
 * ==========================================================
 */

(function () {

    "use strict";


    /*
     * ======================================================
     * EXPRESIONES REGULARES (IGUALES A ValidadorCampos.php)
     * ======================================================
     */

    const REGEX_NOMBRE = /^\p{L}+(?: \p{L}+)*$/u;

    const REGEX_CIUDAD = /^\p{L}[\p{L}. ]*$/u;

    const REGEX_CALLE = /^[\p{L}0-9 .,#\-]+$/u;

    const REGEX_TIENE_LETRA = /\p{L}/u;

    const REGEX_TELEFONO = /^[0-9]{10}$/;

    const REGEX_ENTERO = /^[0-9]+$/;


    /*
     * ======================================================
     * UTILIDADES DE FECHA Y HORA LOCALES
     * ======================================================
     */

    function dosDigitos(numero) {

        return String(numero).padStart(2, "0");

    }

    function fechaHoy() {

        const hoy = new Date();

        return hoy.getFullYear() + "-" + dosDigitos(hoy.getMonth() + 1) + "-" + dosDigitos(hoy.getDate());

    }

    function horaActual() {

        const ahora = new Date();

        return dosDigitos(ahora.getHours()) + ":" + dosDigitos(ahora.getMinutes());

    }

    function formatearFecha(fechaISO) {

        const partes = String(fechaISO).split("-");

        return partes.length === 3 ? partes[2] + "/" + partes[1] + "/" + partes[0] : fechaISO;

    }


    /*
     * ======================================================
     * NOMBRE LEGIBLE DEL CAMPO (TEXTO DE SU LABEL)
     * ======================================================
     */

    function etiquetaDe(campo) {

        if (campo.id) {

            const label = document.querySelector('label[for="' + campo.id + '"]');

            if (label) {

                return label.textContent.replace(/\(opcional\)/i, "").trim().toLowerCase();

            }

        }

        return "este campo";

    }


    /*
     * ======================================================
     * NORMALIZAR TEXTO (IGUAL QUE EL SERVIDOR)
     * ======================================================
     */

    function normalizar(campo) {

        if (campo.tagName === "INPUT" && (campo.type === "text" || campo.type === "tel")) {

            campo.value = campo.value.replace(/\s+/g, " ").trim();

        }

    }


    /*
     * ======================================================
     * OBTENER EL MENSAJE DE ERROR DE UN CAMPO
     * ======================================================
     */

    function mensajeError(campo) {

        const valor = campo.value.replace(/\s+/g, " ").trim();

        const regla = campo.dataset.regla || "";

        const validez = campo.validity;


        /* ---------- OBLIGATORIO ---------- */

        if (campo.required && valor === "") {

            return campo.tagName === "SELECT"
                ? "Seleccione una opción en " + etiquetaDe(campo) + "."
                : "El campo " + etiquetaDe(campo) + " es obligatorio.";

        }

        if (valor === "" && !validez.badInput) {

            return "";

        }


        /* ---------- VALOR QUE EL NAVEGADOR NO ENTIENDE ---------- */

        if (validez.badInput) {

            return "El valor de " + etiquetaDe(campo) + " no es válido.";

        }


        /* ---------- LONGITUD MAXIMA ---------- */

        const maximo = parseInt(campo.getAttribute("maxlength"), 10);

        if (!isNaN(maximo) && Array.from(valor).length > maximo) {

            return "No debe superar los " + maximo + " caracteres.";

        }


        /* ---------- REGLAS PROPIAS ---------- */

        switch (regla) {

            case "nombre":

                if (!REGEX_NOMBRE.test(valor)) {

                    return "Solo se permiten letras (con o sin acentos) y espacios.";

                }

                break;

            case "ciudad":

                if (!REGEX_CIUDAD.test(valor)) {

                    return "Solo se permiten letras, espacios y puntos.";

                }

                break;

            case "calle":

                if (!REGEX_CALLE.test(valor) || !REGEX_TIENE_LETRA.test(valor)) {

                    return "Debe contener letras y solo puede incluir números, espacios y . , # -";

                }

                break;

            case "telefono":

                if (!REGEX_TELEFONO.test(valor)) {

                    return "El teléfono debe tener exactamente 10 dígitos (" + valor.replace(/\D/g, "").length + " capturados).";

                }

                break;

            case "entero": {

                const minimo = parseInt(campo.dataset.min || "1", 10);

                const maximoNumero = parseInt(campo.dataset.max || "2147483647", 10);

                if (!REGEX_ENTERO.test(valor)) {

                    return "Solo se permiten números enteros, sin letras ni símbolos.";

                }

                const numero = parseInt(valor, 10);

                if (numero < minimo || numero > maximoNumero) {

                    return "Debe ser un número entre " + minimo + " y " + maximoNumero + ".";

                }

                break;

            }

            case "hora-cita": {

                const campoFecha = document.getElementById(campo.dataset.fecha || "");

                const fecha = campoFecha ? campoFecha.value : "";

                const conservaHorario =
                    campo.dataset.horaOriginal === valor.substring(0, 5) &&
                    campoFecha && campoFecha.dataset.fechaOriginal === fecha;

                if (fecha === fechaHoy() && valor.substring(0, 5) <= horaActual() && !conservaHorario) {

                    return "Esa hora ya pasó. Para hoy elija una hora posterior a las " + horaActual() + ".";

                }

                break;

            }

        }


        /* ---------- RANGO DE FECHAS ---------- */

        if (campo.type === "date") {

            const conservaFecha = campo.dataset.fechaOriginal && campo.dataset.fechaOriginal === valor;

            if (validez.rangeUnderflow && !conservaFecha) {

                return "La fecha no puede ser anterior al " + formatearFecha(campo.min) + ".";

            }

            if (validez.rangeOverflow) {

                return "La fecha no puede ser posterior al " + formatearFecha(campo.max) + ".";

            }

        }


        /* ---------- PATRON HTML5 GENERICO ---------- */

        if (validez.patternMismatch) {

            return campo.title || "El formato de " + etiquetaDe(campo) + " no es válido.";

        }

        return "";

    }


    /*
     * ======================================================
     * MOSTRAR / OCULTAR EL ERROR DEBAJO DEL CAMPO
     * ======================================================
     */

    function mostrarError(campo, mensaje) {

        const contenedor = campo.closest(".campo-formulario") || campo.parentElement;

        let aviso = contenedor.querySelector(".mensaje-error");

        if (mensaje === "") {

            campo.classList.remove("campo-invalido");

            campo.removeAttribute("aria-invalid");

            if (aviso) {

                aviso.remove();

            }

            return;

        }

        if (!aviso) {

            aviso = document.createElement("small");

            aviso.className = "mensaje-error";

            aviso.setAttribute("role", "alert");

            aviso.id = (campo.id || campo.name) + "_error";

            contenedor.appendChild(aviso);

        }

        aviso.textContent = mensaje;

        campo.classList.add("campo-invalido");

        campo.setAttribute("aria-invalid", "true");

        campo.setAttribute("aria-describedby", aviso.id);

    }


    /*
     * ======================================================
     * VALIDAR UN CAMPO
     * ======================================================
     */

    function validarCampo(campo) {

        const mensaje = mensajeError(campo);

        mostrarError(campo, mensaje);

        return mensaje === "";

    }


    /*
     * ======================================================
     * CONFIGURAR CADA FORMULARIO
     * ======================================================
     */

    function configurarFormulario(formulario) {

        formulario.setAttribute("novalidate", "novalidate");

        const campos = Array.from(
            formulario.querySelectorAll("input:not([type=hidden]):not([disabled]), select, textarea")
        );


        /*
         * --------------------------------------------------
         * FILTRAR TECLAS EN CAMPOS NUMERICOS
         * -------------------------------------------------
         */

        campos.forEach(function (campo) {

            const regla = campo.dataset.regla;

            if (regla === "telefono" || regla === "entero") {

                campo.addEventListener("input", function () {

                    const limpio = campo.value.replace(/\D/g, "");

                    if (limpio !== campo.value) {

                        campo.value = limpio;

                    }

                });

            }


            /*
             * Validar al salir del campo y, si ya mostro un
             * error, revalidar mientras el usuario escribe.
             */

            campo.addEventListener("blur", function () {

                normalizar(campo);

                validarCampo(campo);

            });

            campo.addEventListener(campo.tagName === "SELECT" ? "change" : "input", function () {

                if (campo.classList.contains("campo-invalido")) {

                    validarCampo(campo);

                }

            });

        });


        /*
         * --------------------------------------------------
         * AL CAMBIAR LA FECHA SE REVALIDA LA HORA
         * --------------------------------------------------
         */

        campos
            .filter(function (campo) { return campo.dataset.regla === "hora-cita"; })
            .forEach(function (campoHora) {

                const campoFecha = document.getElementById(campoHora.dataset.fecha || "");

                if (campoFecha) {

                    campoFecha.addEventListener("change", function () {

                        if (campoHora.value !== "") {

                            validarCampo(campoHora);

                        }

                    });

                }

            });


        /*
         * --------------------------------------------------
         * AL ENVIAR: VALIDAR TODO Y EVITAR DOBLE ENVIO
         * --------------------------------------------------
         */

        formulario.addEventListener("submit", function (evento) {

            if (formulario.dataset.enviando === "1") {

                evento.preventDefault();

                return;

            }

            let primerInvalido = null;

            campos.forEach(function (campo) {

                normalizar(campo);

                if (!validarCampo(campo) && primerInvalido === null) {

                    primerInvalido = campo;

                }

            });

            if (primerInvalido !== null) {

                evento.preventDefault();

                primerInvalido.focus();

                primerInvalido.scrollIntoView({ behavior: "smooth", block: "center" });

                return;

            }

            formulario.dataset.enviando = "1";

            formulario.querySelectorAll("button[type=submit]").forEach(function (boton) {

                boton.disabled = true;

                boton.dataset.textoOriginal = boton.textContent;

                boton.textContent = "Guardando...";

            });

        });


        /*
         * --------------------------------------------------
         * AL LIMPIAR EL FORMULARIO SE BORRAN LOS ERRORES
         * --------------------------------------------------
         */

        formulario.addEventListener("reset", function () {

            campos.forEach(function (campo) {

                mostrarError(campo, "");

            });

        });

    }


    /*
     * ======================================================
     * SI EL USUARIO REGRESA CON EL BOTON "ATRAS", REACTIVAR
     * LOS BOTONES (EL NAVEGADOR PUEDE RESTAURAR LA PAGINA
     * CON EL BOTON DESHABILITADO)
     * ======================================================
     */

    window.addEventListener("pageshow", function () {

        document.querySelectorAll("form[data-validar]").forEach(function (formulario) {

            formulario.dataset.enviando = "0";

            formulario.querySelectorAll("button[type=submit]").forEach(function (boton) {

                boton.disabled = false;

                if (boton.dataset.textoOriginal) {

                    boton.textContent = boton.dataset.textoOriginal;

                }

            });

        });

    });


    /*
     * ======================================================
     * INICIAR
     * ======================================================
     */

    document.addEventListener("DOMContentLoaded", function () {

        document.querySelectorAll("form[data-validar]").forEach(configurarFormulario);

    });

})();

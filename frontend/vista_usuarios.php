<?php

/*
 * ==========================================================
 * PROTEGER LA VISTA: SOLO ADMINISTRADOR
 * ==========================================================
 */

require_once __DIR__ . "/../backend/seguridad/Autenticacion.php";

$usuarioActual = Autenticacion::requerirVista(["admin"]);

?>
<!DOCTYPE html>
<html lang="es">

<head>

    <!-- Base para que CSS, imágenes y Ajax funcionen también con URLs limpias -->
    <base href="<?php echo Rutas::url("frontend/"); ?>">

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
        crossorigin="anonymous">

    <link rel="stylesheet" href="assets/estilos.css">

    <title>Cuentas de médicos | Wellmeadows Hospital</title>

    <style>

        /* Estilos propios de esta vista (el resto viene de estilos.css) */

        .estado-cuenta {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: bold;
            background-color: #e3f3ed;
            color: #276b5c;
        }

        .estado-cuenta.bloqueada {
            background-color: #fde2e2;
            color: #b02a37;
        }

        .boton-accion.boton-restablecer {
            width: auto;
            padding: 0 14px;
            gap: 6px;
            font-size: 13px;
            font-weight: bold;
            white-space: nowrap;
            background-color: #276b5c;
        }

        .boton-accion.boton-restablecer:hover {
            background-color: #173c35;
        }

        .modal-restablecer .modal-header {
            background-color: #173c35;
            color: #ffffff;
        }

        .modal-restablecer .modal-header .btn-close {
            filter: invert(1);
        }

        .modal-restablecer .form-control:focus {
            border-color: #276b5c;
            box-shadow: 0 0 0 0.2rem rgba(39, 107, 92, 0.25);
        }

        .ayuda-password {
            font-size: 0.82rem;
            color: #6c757d;
        }

        .password-generada {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 14px 16px;
            border: 2px dashed #7fd1b9;
            border-radius: 10px;
            background-color: #f2faf7;
            font-family: "SFMono-Regular", Consolas, monospace;
            font-size: 1.25rem;
            letter-spacing: 2px;
            color: #173c35;
            word-break: break-all;
        }

        .aviso-restablecer {
            font-size: 0.88rem;
            color: #6c757d;
        }

    </style>

</head>

<body>

    <div class="contenedor-principal">

        <?php include 'includes/sidebar.php'; ?>

        <div class="sidebar-overlay" id="sidebarOverlay"></div>


        <main class="contenido">

            <!-- ENCABEZADO SUPERIOR -->

            <header class="header">

                <button
                    type="button"
                    class="boton-menu"
                    id="botonMenu"
                    aria-label="Abrir menú lateral"
                    aria-expanded="false">

                    ☰

                </button>

                <div>

                    <h1>Cuentas de médicos</h1>

                    <p>Restablezca la contraseña de un médico que la olvidó</p>

                </div>

                <?php include 'includes/usuario_actual.php'; ?>

            </header>


            <section class="contenido-vista">

                <!-- BUSCADOR -->

                <div class="barra-herramientas">

                    <div class="formulario-busqueda">

                        <input
                            type="search"
                            id="buscarCuenta"
                            class="campo-busqueda"
                            maxlength="100"
                            autocomplete="off"
                            placeholder="Filtrar por ID o nombre del médico...">

                    </div>

                </div>


                <!-- TABLA DE CUENTAS -->

                <div class="panel-tabla">

                    <div class="panel-tabla-encabezado">

                        <div>

                            <h3>Médicos con cuenta de acceso</h3>

                            <p>
                                Por seguridad las contraseñas se guardan encriptadas y no
                                se pueden ver. Asigne una nueva y entréguesela al médico.
                            </p>

                        </div>

                    </div>

                    <div class="tabla-contenedor">

                        <table class="tabla-medicos">

                            <thead>

                                <tr>
                                    <th>Usuario (ID Médico)</th>
                                    <th>Nombre</th>
                                    <th>Registro</th>
                                    <th>Último acceso</th>
                                    <th>Estado</th>
                                    <th class="columna-acciones">Acciones</th>
                                </tr>

                            </thead>

                            <tbody id="tablaCuentas">

                                <tr>
                                    <td colspan="6" class="text-center">Cargando cuentas...</td>
                                </tr>

                            </tbody>

                        </table>

                    </div>

                </div>

            </section>

        </main>

    </div>


    <!-- ========================================
         POP-UP: RESTABLECER CONTRASEÑA
    ========================================= -->

    <div class="modal fade" id="modalRestablecer" tabindex="-1" aria-labelledby="tituloRestablecer" aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered">

            <form class="modal-content modal-restablecer" id="formularioRestablecer" novalidate autocomplete="off">

                <div class="modal-header">

                    <h5 class="modal-title" id="tituloRestablecer">Restablecer contraseña</h5>

                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>

                </div>

                <div class="modal-body">

                    <p>
                        Médico: <strong id="nombreCuenta"></strong>
                        (usuario <strong id="usuarioCuenta"></strong>)
                    </p>

                    <div class="alert alert-danger d-none" id="mensajeRestablecer" role="alert"></div>

                    <input type="hidden" id="idUsuarioRestablecer" name="idUsuario">

                    <div class="mb-3">

                        <label for="passwordNueva" class="form-label">Contraseña nueva</label>

                        <div class="input-group">

                            <input type="password"
                                   class="form-control"
                                   id="passwordNueva"
                                   name="password"
                                   minlength="<?php echo (int) ConfigSeguridad::PASSWORD_MIN; ?>"
                                   maxlength="<?php echo (int) ConfigSeguridad::PASSWORD_MAX; ?>"
                                   autocomplete="new-password"
                                   required>

                            <button type="button" class="btn btn-outline-secondary" id="botonVerPassword" aria-label="Mostrar contraseña">👁</button>

                            <button type="button" class="btn btn-outline-success" id="botonGenerar">Generar</button>

                        </div>

                        <div class="ayuda-password mt-1">
                            Mínimo <?php echo (int) ConfigSeguridad::PASSWORD_MIN; ?> caracteres, con mayúscula, minúscula y número.
                        </div>

                    </div>

                    <div class="mb-2">

                        <label for="passwordConfirmacion" class="form-label">Confirmar contraseña</label>

                        <input type="password"
                               class="form-control"
                               id="passwordConfirmacion"
                               name="confirmacion"
                               maxlength="<?php echo (int) ConfigSeguridad::PASSWORD_MAX; ?>"
                               autocomplete="new-password"
                               required>

                    </div>

                    <p class="aviso-restablecer mt-3 mb-0">
                        Al guardar se cierran las sesiones abiertas del médico y se
                        desbloquea su cuenta si estaba bloqueada por intentos fallidos.
                    </p>

                </div>

                <div class="modal-footer">

                    <button type="button" class="boton-cancelar" data-bs-dismiss="modal">Cancelar</button>

                    <button type="submit" class="boton-guardar" id="botonGuardarPassword">Guardar contraseña</button>

                </div>

            </form>

        </div>

    </div>


    <!-- ========================================
         POP-UP: CONTRASEÑA LISTA PARA ENTREGAR
    ========================================= -->

    <div class="modal fade" id="modalResultado" tabindex="-1" aria-labelledby="tituloResultado" aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content modal-restablecer">

                <div class="modal-header">

                    <h5 class="modal-title" id="tituloResultado">¡Contraseña restablecida!</h5>

                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>

                </div>

                <div class="modal-body">

                    <p>
                        Entregue estos datos al médico <strong id="resultadoNombre"></strong>.
                        Después de cerrar esta ventana ya no se podrá volver a ver la contraseña.
                    </p>

                    <p class="mb-1">Usuario: <strong id="resultadoUsuario"></strong></p>

                    <div class="password-generada">

                        <span id="resultadoPassword"></span>

                        <button type="button" class="btn btn-sm btn-outline-success" id="botonCopiar">Copiar</button>

                    </div>

                </div>

                <div class="modal-footer">

                    <button type="button" class="boton-guardar" data-bs-dismiss="modal">Listo</button>

                </div>

            </div>

        </div>

    </div>


<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

<script>

/* ========================================
   FUNCIONALIDAD DEL SIDEBAR
======================================== */

const sidebar = document.querySelector(".sidebar");
const botonMenu = document.getElementById("botonMenu");
const sidebarOverlay = document.getElementById("sidebarOverlay");

function cerrarSidebar() {

    sidebar.classList.remove("abierto");
    sidebarOverlay.classList.remove("activo");
    botonMenu.setAttribute("aria-expanded", "false");

}

botonMenu.addEventListener("click", function () {

    sidebar.classList.toggle("abierto");
    sidebarOverlay.classList.toggle("activo");
    botonMenu.setAttribute("aria-expanded", sidebar.classList.contains("abierto"));

});

sidebarOverlay.addEventListener("click", cerrarSidebar);

document.querySelectorAll(".menu-opcion").forEach((opcion) => opcion.addEventListener("click", cerrarSidebar));

document.addEventListener("keydown", (e) => { if (e.key === "Escape") cerrarSidebar(); });

window.addEventListener("resize", () => { if (window.innerWidth > 768) cerrarSidebar(); });

</script>

<script>

/*
 * ==========================================================
 * GESTION DE CUENTAS MEDIANTE AJAX
 * ==========================================================
 */

const URL_AJAX = "../backend/scripts/UsuarioAjax.php";

const PASSWORD_MIN = <?php echo (int) ConfigSeguridad::PASSWORD_MIN; ?>;

let cuentas = [];

let cuentaSeleccionada = null;

const modalRestablecer = new bootstrap.Modal(document.getElementById("modalRestablecer"));

const modalResultado = new bootstrap.Modal(document.getElementById("modalResultado"));


function mensajeErrorAjax(xhr, estado, porDefecto) {

    if (xhr.responseJSON && xhr.responseJSON.mensaje) return xhr.responseJSON.mensaje;

    if (estado === "timeout") return "El servidor tardó demasiado en responder. Intente de nuevo.";

    if (xhr.status === 0) return "No hay comunicación con el servidor.";

    if (xhr.status >= 500) return "Ocurrió un error interno en el servidor. Intente de nuevo.";

    return porDefecto;

}


function formatearFecha(valor) {

    if (!valor) return "Nunca";

    const fecha = new Date(String(valor).replace(" ", "T"));

    if (isNaN(fecha)) return valor;

    return fecha.toLocaleString("es-MX", { dateStyle: "medium", timeStyle: "short" });

}


function nombreCompleto(cuenta) {

    return [cuenta.nombre, cuenta.primerApellido, cuenta.segundoApellido].filter(Boolean).join(" ");

}


/*
 * ==========================================================
 * PINTAR LA TABLA (SIEMPRE CON .text(), NUNCA HTML CRUDO)
 * ==========================================================
 */

function mostrarCuentas(lista) {

    const cuerpo = $("#tablaCuentas").empty();

    if (lista.length === 0) {

        cuerpo.append(
            $("<tr>").append(
                $("<td>").attr("colspan", 6).addClass("text-center")
                    .text(cuentas.length === 0 ? "Ningún médico ha creado su cuenta todavía." : "Sin resultados.")
            )
        );

        return;

    }

    lista.forEach((cuenta) => {

        const estado = $("<span>").addClass("estado-cuenta")
            .text(cuenta.bloqueado ? "Bloqueada" : "Activa");

        if (cuenta.bloqueado) estado.addClass("bloqueada");

        const boton = $("<button>")
            .attr("type", "button")
            .addClass("boton-accion boton-restablecer")
            .attr("data-id", cuenta.idUsuario)
            .text("⚿ Restablecer contraseña");

        cuerpo.append(
            $("<tr>").append(
                $("<td>").text(cuenta.usuario),
                $("<td>").text(nombreCompleto(cuenta)),
                $("<td>").text(formatearFecha(cuenta.fechaRegistro)),
                $("<td>").text(formatearFecha(cuenta.ultimoAcceso)),
                $("<td>").append(estado),
                $("<td>").addClass("celda-acciones").append(
                    $("<div>").addClass("acciones-medico").append(boton)
                )
            )
        );

    });

}


function cargarCuentas() {

    $.ajax({
        url: URL_AJAX,
        type: "GET",
        data: { accion: "listar" },
        dataType: "json",
        timeout: 15000,
        success: function (respuesta) {

            cuentas = Array.isArray(respuesta) ? respuesta : [];

            filtrar();

        },
        error: function (xhr, estado) {

            $("#tablaCuentas").empty().append(
                $("<tr>").append(
                    $("<td>").attr("colspan", 6).addClass("text-center text-danger")
                        .text(mensajeErrorAjax(xhr, estado, "No se pudieron cargar las cuentas."))
                )
            );

        }
    });

}


/*
 * ==========================================================
 * FILTRO LOCAL (POR ID O NOMBRE)
 * ==========================================================
 */

function normalizar(texto) {

    return String(texto).toLowerCase().normalize("NFD").replace(/[̀-ͯ]/g, "");

}

function filtrar() {

    const termino = normalizar($("#buscarCuenta").val().trim());

    if (termino === "") {

        mostrarCuentas(cuentas);

        return;

    }

    mostrarCuentas(cuentas.filter((c) =>
        normalizar(c.usuario + " " + nombreCompleto(c)).includes(termino)
    ));

}

$("#buscarCuenta").on("input", filtrar);


/*
 * ==========================================================
 * GENERAR UNA CONTRASEÑA SEGURA (EN EL NAVEGADOR)
 * ==========================================================
 * Sin caracteres que se confunden (0/O, 1/l/I) para que sea
 * fácil de dictar o copiar a mano.
 */

function generarPassword(longitud = 10) {

    const mayusculas = "ABCDEFGHJKLMNPQRSTUVWXYZ";
    const minusculas = "abcdefghijkmnpqrstuvwxyz";
    const numeros = "23456789";
    const todos = mayusculas + minusculas + numeros;

    const azar = (max) => {

        const arreglo = new Uint32Array(1);

        crypto.getRandomValues(arreglo);

        return arreglo[0] % max;

    };

    const caracteres = [
        mayusculas[azar(mayusculas.length)],
        minusculas[azar(minusculas.length)],
        numeros[azar(numeros.length)]
    ];

    while (caracteres.length < Math.max(longitud, PASSWORD_MIN)) {

        caracteres.push(todos[azar(todos.length)]);

    }

    for (let i = caracteres.length - 1; i > 0; i--) {

        const j = azar(i + 1);

        [caracteres[i], caracteres[j]] = [caracteres[j], caracteres[i]];

    }

    return caracteres.join("");

}


/*
 * ==========================================================
 * ABRIR EL POP-UP DE RESTABLECER
 * ==========================================================
 */

const formulario = document.getElementById("formularioRestablecer");

const campoPassword = document.getElementById("passwordNueva");

const campoConfirmacion = document.getElementById("passwordConfirmacion");

const mensaje = document.getElementById("mensajeRestablecer");

const botonGuardar = document.getElementById("botonGuardarPassword");

function mostrarError(texto) {

    mensaje.textContent = texto;

    mensaje.classList.remove("d-none");

}

$("#tablaCuentas").on("click", ".boton-restablecer", function () {

    const id = Number($(this).attr("data-id"));

    cuentaSeleccionada = cuentas.find((c) => Number(c.idUsuario) === id) || null;

    if (cuentaSeleccionada === null) return;

    formulario.reset();

    mensaje.classList.add("d-none");

    campoPassword.type = "password";

    campoConfirmacion.type = "password";

    document.getElementById("idUsuarioRestablecer").value = cuentaSeleccionada.idUsuario;

    document.getElementById("nombreCuenta").textContent = nombreCompleto(cuentaSeleccionada);

    document.getElementById("usuarioCuenta").textContent = cuentaSeleccionada.usuario;

    modalRestablecer.show();

});

document.getElementById("modalRestablecer").addEventListener("shown.bs.modal", () => campoPassword.focus());

document.getElementById("botonVerPassword").addEventListener("click", () => {

    const tipo = campoPassword.type === "password" ? "text" : "password";

    campoPassword.type = tipo;

    campoConfirmacion.type = tipo;

});

document.getElementById("botonGenerar").addEventListener("click", () => {

    const nueva = generarPassword();

    campoPassword.value = nueva;

    campoConfirmacion.value = nueva;

    campoPassword.type = "text";

    campoConfirmacion.type = "text";

    mensaje.classList.add("d-none");

});


/*
 * ==========================================================
 * GUARDAR LA CONTRASEÑA NUEVA
 * ==========================================================
 */

formulario.addEventListener("submit", function (evento) {

    evento.preventDefault();

    mensaje.classList.add("d-none");

    const password = campoPassword.value;

    if (password.length < PASSWORD_MIN || !/[A-Z]/.test(password) || !/[a-z]/.test(password) || !/[0-9]/.test(password)) {

        mostrarError("La contraseña debe tener al menos " + PASSWORD_MIN + " caracteres, con mayúscula, minúscula y número.");

        return;

    }

    if (password !== campoConfirmacion.value) {

        mostrarError("Las contraseñas no coinciden.");

        return;

    }

    botonGuardar.disabled = true;

    botonGuardar.textContent = "Guardando...";

    $.ajax({
        url: URL_AJAX,
        type: "POST",
        data: {
            accion: "restablecer",
            idUsuario: document.getElementById("idUsuarioRestablecer").value,
            password: password,
            confirmacion: campoConfirmacion.value
        },
        dataType: "json",
        timeout: 15000,
        success: function (respuesta) {

            if (!respuesta.exito) {

                mostrarError(respuesta.mensaje || "No se pudo restablecer la contraseña.");

                return;

            }

            document.getElementById("resultadoNombre").textContent = nombreCompleto(cuentaSeleccionada);

            document.getElementById("resultadoUsuario").textContent = cuentaSeleccionada.usuario;

            document.getElementById("resultadoPassword").textContent = password;

            formulario.reset();

            // Abrir el resultado cuando el primer pop-up termine de cerrarse.
            document.getElementById("modalRestablecer").addEventListener(
                "hidden.bs.modal", () => modalResultado.show(), { once: true }
            );

            modalRestablecer.hide();

            cargarCuentas();

        },
        error: function (xhr, estado) {

            mostrarError(mensajeErrorAjax(xhr, estado, "No se pudo restablecer la contraseña."));

        },
        complete: function () {

            botonGuardar.disabled = false;

            botonGuardar.textContent = "Guardar contraseña";

        }
    });

});


/*
 * ==========================================================
 * COPIAR Y BORRAR LA CONTRASEÑA MOSTRADA
 * ==========================================================
 */

document.getElementById("botonCopiar").addEventListener("click", async function () {

    try {

        await navigator.clipboard.writeText(document.getElementById("resultadoPassword").textContent);

        this.textContent = "¡Copiada!";

    } catch (error) {

        this.textContent = "Selecciónela y cópiela";

    }

});

document.getElementById("modalResultado").addEventListener("hidden.bs.modal", function () {

    document.getElementById("resultadoPassword").textContent = "";

    document.getElementById("botonCopiar").textContent = "Copiar";

});


cargarCuentas();

</script>

</body>

</html>

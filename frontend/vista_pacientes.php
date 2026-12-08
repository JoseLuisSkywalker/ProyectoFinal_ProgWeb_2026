<?php

/*
 * ==========================================================
 * PROTEGER LA VISTA (SESION + ROL)
 * ==========================================================
 * También inicia la sesión de PHP para los mensajes toast.
 */

require_once __DIR__ . "/../backend/seguridad/Autenticacion.php";

$usuarioActual = Autenticacion::requerirVista(["admin", "medico"]);



/*
 * ==========================================================
 * RECUPERAR MENSAJE TOAST
 * ==========================================================
 */

$toast = null;

if (isset($_SESSION["toast"])) {

    $toast = $_SESSION["toast"];

    unset($_SESSION["toast"]);

}


/*
 * ==========================================================
 * ESTILO Y ETIQUETA DEL TOAST SEGUN SU TIPO
 * ==========================================================
 * success    -> verde  (alta de paciente)
 * modificado -> naranja (cambio de paciente)
 */

$clasesToast = [

    "success" => "text-bg-success",

    "modificado" => "toast-modificado"

];

$claseToast = "text-bg-success";

$etiquetaToast = "Número de paciente registrado:";

if ($toast !== null) {

    $claseToast = $clasesToast[$toast["tipo"] ?? "success"] ?? "text-bg-success";

    $etiquetaToast = $toast["etiqueta"] ?? $etiquetaToast;

}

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

    <title>Módulo Pacientes | Wellmeadows Hospital</title>

</head>

<body>

    <!-- ========================================
         CONTENEDOR PRINCIPAL
    ========================================= -->

    <div class="contenedor-principal">


        <!-- ========================================
             MENÚ LATERAL
        ========================================= -->

         <?php include 'includes/sidebar.php'; ?>


        <!-- FONDO OSCURO PARA EL MENÚ LATERAL -->

        <div class="sidebar-overlay" id="sidebarOverlay"></div>



        <!-- ========================================
             CONTENIDO PRINCIPAL
        ========================================= -->

        <main class="contenido">

<?php if ($toast !== null): ?>

    <div class="toast-container position-fixed top-0 end-0 p-3">

        <div
            id="toastRegistro"
            class="toast <?php echo $claseToast; ?> border-0"
            role="alert"
            aria-live="assertive"
            aria-atomic="true"
            data-bs-delay="4000"
        >

            <div class="toast-header">

                <strong class="me-auto">

                    <?php echo htmlspecialchars($toast["titulo"]); ?>

                </strong>

                <small>Ahora</small>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="toast"
                    aria-label="Cerrar"
                ></button>

            </div>


            <div class="toast-body">

                <?php echo htmlspecialchars($toast["mensaje"]); ?>

                <br>

                <?php echo htmlspecialchars($etiquetaToast); ?>

                <strong>

                    <?php echo htmlspecialchars((string) $toast["idPaciente"]); ?>

                </strong>

            </div>

        </div>

    </div>

<?php endif; ?>


            <!-- ENCABEZADO SUPERIOR -->

            <header class="header">
            
                <!-- BOTÓN PARA ABRIR EL SIDEBAR -->

    <button

        type="button"

        class="boton-menu"

        id="botonMenu"

        aria-label="Abrir menú lateral"

        aria-expanded="false">

        ☰

    </button>


                <div>

                    <h1>Gestión de Pacientes</h1>

                    <p>Administración de los pacientes del hospital</p>

                </div>


                <!-- USUARIO ACTUAL -->

                <?php include 'includes/usuario_actual.php'; ?>


            </header>



            <!-- ========================================
                 CONTENIDO DEL MÓDULO DE PACIENTES
            ========================================= -->

            <section class="contenido-vista">

                <!-- ========================================
                     BARRA DE BÚSQUEDA Y AGREGAR
                ========================================= -->

                <div class="barra-herramientas">


                    <!-- BUSCADOR -->

                    <div class="formulario-busqueda">

                        <input
                            type="search"
                            id="buscarPaciente"
                            class="campo-busqueda"
                            maxlength="100"
                            autocomplete="off"
                            placeholder="Buscar paciente por ID, nombre, apellido, teléfono o médico..."
                        >

                      

                    </div>


                    <!-- AGREGAR PACIENTE -->

                    <button
                    type="button"
                    class="boton-agregar"
                    onclick="window.location.href='<?php echo Rutas::url("pacientes/nuevo"); ?>'">
    
                        <span>+</span>

                        Agregar paciente

                    </button>


                </div>



                <!-- ========================================
                     TABLA DE PACIENTES
                ========================================= -->

                <div class="panel-tabla">


                    <!-- ENCABEZADO DE LA TABLA -->

                    <div class="panel-tabla-encabezado">

                        <div>

                            <h3>Pacientes registrados</h3>

                            <p>

                                Información general de los pacientes
                                registrados en el hospital y su médico asignado.

                            </p>

                        </div>

                    </div>



                    <!-- CONTENEDOR DE LA TABLA -->

                    <div class="tabla-contenedor">


                        <table class="tabla-medicos">


                            <!-- ENCABEZADOS -->

                            <thead>

                                <tr>

                                    <th>ID Paciente</th>

                                    <th>Nombre</th>

                                    <th>Primer Apellido</th>

                                    <th>Segundo Apellido</th>

                                    <th>Teléfono</th>

                                    <th>Fecha de Nacimiento</th>

                                    <th>Sexo</th>

                                    <th>Estado Civil</th>

                                    <th>Fecha de Registro</th>

                                    <th>Médico Asignado</th>

                                    <th>Acciones</th>

                                </tr>

                            </thead>



                            <!-- CUERPO DE LA TABLA -->

                            <tbody id="tablaPacientes">

                                <tr>
                                    <td colspan="11" class="text-center">
                                        Cargando pacientes...
                                    </td>
                                </tr>

                            </tbody>


                        </table>


                    </div>



                </div>


            </section>


        </main>


    </div>

<!-- ========================================
     POP-UP DE CONFIRMACIÓN PARA ELIMINAR
========================================= -->

<div
    class="modal fade"
    id="modalEliminarPaciente"
    tabindex="-1"
    aria-labelledby="tituloModalEliminar"
    aria-hidden="true"
>

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content modal-eliminar">

            <div class="modal-header">

                <h5 class="modal-title" id="tituloModalEliminar">

                    Eliminar paciente

                </h5>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                    aria-label="Cerrar"
                ></button>

            </div>


            <div class="modal-body">

                <p>

                    ¿Está seguro de que desea eliminar al paciente
                    <strong id="nombrePacienteEliminar"></strong>
                    (ID <strong id="idPacienteEliminar"></strong>)?

                </p>

                <p class="aviso-eliminar">

                    Esta acción no se puede deshacer. También se eliminarán
                    todas las citas registradas de este paciente.

                </p>

            </div>


            <div class="modal-footer">

                <button
                    type="button"
                    class="boton-cancelar"
                    data-bs-dismiss="modal"
                >

                    Cancelar

                </button>

                <button
                    type="button"
                    class="boton-confirmar-eliminar"
                    id="botonConfirmarEliminar"
                >

                    Sí, eliminar

                </button>

            </div>

        </div>

    </div>

</div>


<!-- ========================================
     TOAST DE PACIENTE ELIMINADO (ROJO)
========================================= -->

<div class="toast-container position-fixed top-0 end-0 p-3">

    <div
        id="toastEliminado"
        class="toast toast-eliminado border-0"
        role="alert"
        aria-live="assertive"
        aria-atomic="true"
        data-bs-delay="4000"
    >

        <div class="toast-header">

            <strong class="me-auto" id="toastEliminadoTitulo">

                ¡Paciente eliminado!

            </strong>

            <small>Ahora</small>

            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="toast"
                aria-label="Cerrar"
            ></button>

        </div>


        <div class="toast-body">

            <span id="toastEliminadoMensaje"></span>

            <br>

            Número de paciente eliminado:

            <strong id="toastEliminadoId"></strong>

        </div>

    </div>

</div>


<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>  

<script>

/* ========================================
   FUNCIONALIDAD DEL SIDEBAR
======================================== */

// Obtener elementos HTML

const sidebar = document.querySelector(".sidebar");

const botonMenu = document.getElementById("botonMenu");

const sidebarOverlay = document.getElementById("sidebarOverlay");

const opcionesMenu = document.querySelectorAll(".menu-opcion");


// ========================================
// ABRIR Y CERRAR SIDEBAR
// ========================================

botonMenu.addEventListener("click", function() {

    sidebar.classList.toggle("abierto");

    sidebarOverlay.classList.toggle("activo");

    const menuAbierto = sidebar.classList.contains("abierto");

    botonMenu.setAttribute("aria-expanded", menuAbierto);

});


// ========================================
// CERRAR SIDEBAR AL PRESIONAR EL OVERLAY
// ========================================

sidebarOverlay.addEventListener("click", function() {

    sidebar.classList.remove("abierto");

    sidebarOverlay.classList.remove("activo");

    botonMenu.setAttribute("aria-expanded", "false");

});


// ========================================
// CERRAR SIDEBAR AL SELECCIONAR UNA OPCIÓN
// ========================================

opcionesMenu.forEach(function(opcion) {

    opcion.addEventListener("click", function() {

        sidebar.classList.remove("abierto");

        sidebarOverlay.classList.remove("activo");

        botonMenu.setAttribute("aria-expanded", "false");

    });

});


// ========================================
// CERRAR SIDEBAR CON LA TECLA ESCAPE
// ========================================

document.addEventListener("keydown", function(event) {

    if (event.key === "Escape") {

        sidebar.classList.remove("abierto");

        sidebarOverlay.classList.remove("activo");

        botonMenu.setAttribute("aria-expanded", "false");

    }

});


// ========================================
// CERRAR SIDEBAR AL REGRESAR A ESCRITORIO
// ========================================

window.addEventListener("resize", function() {

    if (window.innerWidth > 768) {

        sidebar.classList.remove("abierto");

        sidebarOverlay.classList.remove("activo");

        botonMenu.setAttribute("aria-expanded", "false");

    }

});

</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

<script>

/*
 * ==========================================================
 * MOSTRAR TOAST DE REGISTRO
 * ==========================================================
 */

document.addEventListener("DOMContentLoaded", function() {

    const elementoToast = document.getElementById("toastRegistro");

    if (elementoToast !== null) {

        const toast = new bootstrap.Toast(elementoToast);

        toast.show();

    }

});

</script>

<script>

/*
 * ==========================================================
 * GESTION DE PACIENTES MEDIANTE AJAX
 * ==========================================================
 */


/*
 * ==========================================================
 * FUNCION PARA CARGAR LOS PACIENTES
 * ==========================================================
 */

/*
 * ==========================================================
 * TRADUCIR UN ERROR AJAX A UN MENSAJE CLARO
 * ==========================================================
 */

function mensajeErrorAjax(xhr, estado, porDefecto) {

    if (xhr.responseJSON && xhr.responseJSON.mensaje) {

        return xhr.responseJSON.mensaje;

    }

    if (estado === "timeout") {

        return "El servidor tardó demasiado en responder. Intente de nuevo.";

    }

    if (xhr.status === 0) {

        return "No hay comunicación con el servidor. Verifique que Apache esté activo en XAMPP.";

    }

    if (xhr.status === 404) {

        return "No se encontró el archivo del servidor. Verifique que todos los archivos del proyecto estén copiados.";

    }

    if (estado === "parsererror") {

        return "La respuesta del servidor no es válida. Revise el log de errores de PHP.";

    }

    if (xhr.status >= 500) {

        return "Ocurrió un error interno en el servidor. Intente de nuevo.";

    }

    return porDefecto;

}


/*
 * ----------------------------------------------------------
 * PETICION EN CURSO (SE CANCELA SI EL USUARIO SIGUE
 * ESCRIBIENDO, PARA QUE UNA RESPUESTA VIEJA NO SOBRESCRIBA
 * LA TABLA CON RESULTADOS DE UNA BUSQUEDA ANTERIOR)
 * ----------------------------------------------------------
 */

let peticionCarga = null;


function cargarPacientes(accion, termino = "") {

    if (peticionCarga !== null) {

        peticionCarga.abort();

    }

    peticionCarga = $.ajax({

        url: "../backend/scripts/PacienteAjax.php",

        type: "GET",

        data: {

            accion: accion,

            termino: termino

        },

        dataType: "json",

        timeout: 15000,

        success: function(pacientes) {

            mostrarPacientes(pacientes);

        },

        error: function(xhr, estado, error) {

            if (estado === "abort") {

                return;

            }


            console.error("Error al consultar los pacientes:");

            console.error(error);

            console.error(xhr.responseText);


            const celda = $("<td>")
                .attr("colspan", "11")
                .addClass("text-center text-danger")
                .text(mensajeErrorAjax(xhr, estado, "Ocurrió un error al cargar los pacientes."));

            $("#tablaPacientes").empty().append($("<tr>").append(celda));

        }

    });

}


/*
 * ==========================================================
 * FUNCION PARA MOSTRAR LOS PACIENTES EN LA TABLA
 * ==========================================================
 */

function mostrarPacientes(pacientes) {

    const tabla = $("#tablaPacientes");

    tabla.empty();


    /*
     * ------------------------------------------------------
     * VERIFICAR SI EXISTEN REGISTROS
     * ------------------------------------------------------
     */

    if (!Array.isArray(pacientes) || pacientes.length === 0) {

        tabla.append(
            '<tr><td colspan="11" class="text-center">' +
            'No se encontraron pacientes registrados.' +
            '</td></tr>'
        );

        return;

    }


    /*
     * ------------------------------------------------------
     * RECORRER LOS PACIENTES RECIBIDOS DESDE PHP
     * ------------------------------------------------------
     */

    pacientes.forEach(function(paciente) {

        const fila = $("<tr>");


        /*
         * --------------------------------------------------
         * CREAR CELDAS DE INFORMACION
         * --------------------------------------------------
         */

        fila.append(crearCelda(paciente.idPaciente));

        fila.append(crearCelda(paciente.nombre));

        fila.append(crearCelda(paciente.primerApellido));

        fila.append(crearCelda(paciente.segundoApellido));

        fila.append(crearCelda(paciente.telefono));

        fila.append(crearCelda(formatearFecha(paciente.fechaNacimiento)));

        fila.append(crearCelda(SEXOS[paciente.sexo] || paciente.sexo));

        fila.append(crearCelda(paciente.estadoCivil || "Sin especificar"));

        fila.append(crearCelda(formatearFecha(paciente.fechaRegistro)));

        fila.append(crearCelda(paciente.idMedico + " - " + (paciente.nombreMedico || "")));


        /*
         * --------------------------------------------------
         * COLUMNA DE ACCIONES
         * --------------------------------------------------
         */

        fila.append(crearCeldaAcciones(paciente));


        /*
         * --------------------------------------------------
         * AGREGAR FILA A LA TABLA
         * --------------------------------------------------
         */

        tabla.append(fila);

    });

}


/*
 * ==========================================================
 * FUNCIONES DE FORMATO
 * ==========================================================
 */

const SEXOS = {

    m: "Masculino",

    f: "Femenino"

};


function formatearFecha(fecha) {

    if (!fecha) {

        return "";

    }

    const partes = String(fecha).split("-");

    return partes.length === 3
        ? partes[2] + "/" + partes[1] + "/" + partes[0]
        : fecha;

}


/*
 * ==========================================================
 * FUNCION PARA CREAR CELDAS SEGURAS
 * ==========================================================
 */

function crearCelda(valor) {

    const celda = $("<td>");

    celda.text(valor ?? "");

    return celda;

}


/*
 * ==========================================================
 * FUNCION PARA CREAR LA CELDA DE ACCIONES
 * ==========================================================
 */

const ICONO_LAPIZ =
    '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" ' +
    'fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" ' +
    'stroke-linejoin="round" aria-hidden="true">' +
    '<path d="M12 20h9"/>' +
    '<path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/>' +
    '</svg>';

const ICONO_X =
    '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" ' +
    'fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" ' +
    'stroke-linejoin="round" aria-hidden="true">' +
    '<path d="M18 6 6 18"/>' +
    '<path d="m6 6 12 12"/>' +
    '</svg>';

function crearCeldaAcciones(paciente) {

    const idPaciente = paciente.idPaciente;

    const nombreCompleto = [
        paciente.nombre,
        paciente.primerApellido,
        paciente.segundoApellido
    ].filter(Boolean).join(" ");


    const celda = $("<td>").addClass("celda-acciones");

    const contenedor = $("<div>").addClass("acciones-medico");


    /*
     * ------------------------------------------------------
     * BOTON MODIFICAR (NARANJA)
     * ------------------------------------------------------
     */

    const botonModificar = $("<button>")
        .attr({
            type: "button",
            title: "Modificar paciente",
            "aria-label": "Modificar paciente " + idPaciente,
            "data-id": idPaciente
        })
        .addClass("boton-accion boton-modificar")
        .html(ICONO_LAPIZ);


    /*
     * ------------------------------------------------------
     * BOTON ELIMINAR (ROJO)
     * ------------------------------------------------------
     */

    const botonEliminar = $("<button>")
        .attr({
            type: "button",
            title: "Eliminar paciente",
            "aria-label": "Eliminar paciente " + idPaciente,
            "data-id": idPaciente,
            "data-nombre": nombreCompleto
        })
        .addClass("boton-accion boton-eliminar")
        .html(ICONO_X);


    contenedor.append(botonModificar, botonEliminar);

    celda.append(contenedor);

    return celda;

}


/*
 * ==========================================================
 * FUNCIONES DE APOYO PARA ELIMINAR
 * ==========================================================
 */

function recargarTabla() {

    const termino = $("#buscarPaciente").val().trim();

    if (termino === "") {

        cargarPacientes("listar");

    } else {

        cargarPacientes("buscar", termino);

    }

}

function mostrarToastEliminado(respuesta) {

    $("#toastEliminadoTitulo").text("¡Paciente eliminado!");

    $("#toastEliminadoMensaje").text(respuesta.mensaje);

    $("#toastEliminadoId").text(respuesta.idPaciente);

    bootstrap.Toast.getOrCreateInstance(
        document.getElementById("toastEliminado")
    ).show();

}

function alertarErrorEliminar(mensaje) {

    $("#toastEliminadoTitulo").text("No se pudo eliminar");

    $("#toastEliminadoMensaje").text(mensaje);

    $("#toastEliminadoId").text(idPacientePorEliminarTexto());

    bootstrap.Toast.getOrCreateInstance(
        document.getElementById("toastEliminado")
    ).show();

}

function idPacientePorEliminarTexto() {

    return $("#idPacienteEliminar").text();

}


/*
 * ==========================================================
 * CARGAR TODOS LOS PACIENTES AL ABRIR LA PAGINA
 * ==========================================================
 */

$(document).ready(function() {

    cargarPacientes("listar");


    /*
     * ------------------------------------------------------
     * BUSQUEDA DINAMICA DE PACIENTES
     * ------------------------------------------------------
     */

    /*
     * ------------------------------------------------------
     * BOTON MODIFICAR: ABRIR FORMULARIO DE CAMBIOS
     * ------------------------------------------------------
     */

    $("#tablaPacientes").on("click", ".boton-modificar", function() {

        const idPaciente = $(this).data("id");

        window.location.href =
            "<?php echo Rutas::url("pacientes/editar/"); ?>" + encodeURIComponent(idPaciente);

    });


    /*
     * ------------------------------------------------------
     * BOTON ELIMINAR: ABRIR POP-UP DE CONFIRMACION
     * ------------------------------------------------------
     */

    const modalEliminar = new bootstrap.Modal(
        document.getElementById("modalEliminarPaciente")
    );

    let idPacientePorEliminar = null;

    $("#tablaPacientes").on("click", ".boton-eliminar", function() {

        idPacientePorEliminar = $(this).data("id");


        $("#idPacienteEliminar").text(idPacientePorEliminar);

        $("#nombrePacienteEliminar").text($(this).data("nombre") || "");

        modalEliminar.show();

    });


    /*
     * ------------------------------------------------------
     * CONFIRMAR ELIMINACION
     * ------------------------------------------------------
     */

    $("#botonConfirmarEliminar").on("click", function() {

        if (idPacientePorEliminar === null) {

            return;

        }

        const boton = $(this);

        boton.prop("disabled", true);

        $.ajax({

            url: "../backend/scripts/PacienteAjax.php",

            type: "POST",

            data: {

                accion: "eliminar",

                idPaciente: idPacientePorEliminar

            },

            dataType: "json",

            success: function(respuesta) {

                modalEliminar.hide();

                if (!respuesta || respuesta.exito !== true) {

                    alertarErrorEliminar(
                        (respuesta && respuesta.mensaje) || "Ocurrió un error al eliminar el paciente."
                    );

                    recargarTabla();

                    return;

                }

                mostrarToastEliminado(respuesta);

                recargarTabla();

            },

            error: function(xhr, estado) {

                modalEliminar.hide();

                alertarErrorEliminar(
                    mensajeErrorAjax(xhr, estado, "Ocurrió un error al eliminar el paciente.")
                );

                if (xhr.status === 404) {

                    recargarTabla();

                }

            },

            complete: function() {

                boton.prop("disabled", false);

                idPacientePorEliminar = null;

            }

        });

    });


    $("#buscarPaciente").on("input", function() {

        const termino = $(this).val().trim();


        /*
         * --------------------------------------------------
         * SI EL CAMPO ESTA VACIO, MOSTRAR TODOS LOS PACIENTES
         * --------------------------------------------------
         */

        if (termino === "") {

            cargarPacientes("listar");

        } else {

            cargarPacientes("buscar", termino);

        }

    });

});

</script>

</body>

</html>
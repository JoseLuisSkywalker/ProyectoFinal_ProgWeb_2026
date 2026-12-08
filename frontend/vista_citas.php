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
 */

$clasesToast = [

    "success" => "text-bg-success",

    "modificado" => "toast-modificado"

];

$claseToast = "text-bg-success";

$etiquetaToast = "Número de cita registrada:";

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

    <title>Módulo Citas | Wellmeadows Hospital</title>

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

                    <?php echo htmlspecialchars((string) $toast["numCita"]); ?>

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

                    <h1>Gestión de Citas</h1>

                    <p>Administración de las citas médicas del hospital</p>

                </div>


                <!-- USUARIO ACTUAL -->

                <?php include 'includes/usuario_actual.php'; ?>


            


            </header>



            <!-- ========================================
                 CONTENIDO DEL MÓDULO DE CITAS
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
                            id="buscarCita"
                            class="campo-busqueda"
                            maxlength="100"
                            autocomplete="off"
                            placeholder="Buscar cita por número, fecha, paciente o médico..."
                        >

                      

                    </div>


                    <!-- AGREGAR CITA -->

                    <button
                    type="button"
                    class="boton-agregar"
                    onclick="window.location.href='<?php echo Rutas::url("citas/nuevo"); ?>'">
    
                        <span>+</span>

                        Agendar cita

                    </button>


                </div>



                <!-- ========================================
                     TABLA DE CITAS
                ========================================= -->

                <div class="panel-tabla">


                    <!-- ENCABEZADO DE LA TABLA -->

                    <div class="panel-tabla-encabezado">

                        <div>

                            <h3>Citas registradas</h3>

                            <p>

                                Citas agendadas en el hospital, con el paciente
                                y el médico que lo atiende.

                            </p>

                        </div>

                    </div>



                    <!-- CONTENEDOR DE LA TABLA -->

                    <div class="tabla-contenedor">


                        <table class="tabla-medicos">


                            <!-- ENCABEZADOS -->

                            <thead>

                                <tr>

                                    <th>Núm. Cita</th>

                                    <th>Fecha</th>

                                    <th>Hora</th>

                                    <th>Paciente</th>

                                    <th>Médico</th>

                                    <th>Acciones</th>

                                </tr>

                            </thead>



                            <!-- CUERPO DE LA TABLA -->

                            <tbody id="tablaCitas">

                                <tr>
                                    <td colspan="6" class="text-center">
                                        Cargando citas...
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
    id="modalEliminarCita"
    tabindex="-1"
    aria-labelledby="tituloModalEliminar"
    aria-hidden="true"
>

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content modal-eliminar">

            <div class="modal-header">

                <h5 class="modal-title" id="tituloModalEliminar">

                    Eliminar cita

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

                    ¿Está seguro de que desea eliminar la cita número
                    <strong id="idCitaEliminar"></strong>
                    de <strong id="descripcionCitaEliminar"></strong>?

                </p>

                <p class="aviso-eliminar">

                    Esta acción no se puede deshacer.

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
     TOAST DE CITA ELIMINADA (ROJO)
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

                ¡Cita eliminada!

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

            Número de cita eliminada:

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
 * GESTION DE CITAS MEDIANTE AJAX
 * ==========================================================
 */


/*
 * ==========================================================
 * FUNCION PARA CARGAR LAS CITAS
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


function cargarCitas(accion, termino = "") {

    if (peticionCarga !== null) {

        peticionCarga.abort();

    }

    peticionCarga = $.ajax({

        url: "../backend/scripts/CitaAjax.php",

        type: "GET",

        data: {

            accion: accion,

            termino: termino

        },

        dataType: "json",

        timeout: 15000,

        success: function(citas) {

            mostrarCitas(citas);

        },

        error: function(xhr, estado, error) {

            if (estado === "abort") {

                return;

            }


            console.error("Error al consultar las citas:");

            console.error(error);

            console.error(xhr.responseText);


            const celda = $("<td>")
                .attr("colspan", "6")
                .addClass("text-center text-danger")
                .text(mensajeErrorAjax(xhr, estado, "Ocurrió un error al cargar las citas."));

            $("#tablaCitas").empty().append($("<tr>").append(celda));

        }

    });

}


/*
 * ==========================================================
 * FUNCION PARA MOSTRAR LAS CITAS EN LA TABLA
 * ==========================================================
 */

function mostrarCitas(citas) {

    const tabla = $("#tablaCitas");

    tabla.empty();


    /*
     * ------------------------------------------------------
     * VERIFICAR SI EXISTEN REGISTROS
     * ------------------------------------------------------
     */

    if (!Array.isArray(citas) || citas.length === 0) {

        tabla.append(
            '<tr><td colspan="6" class="text-center">' +
            'No se encontraron citas registradas.' +
            '</td></tr>'
        );

        return;

    }


    /*
     * ------------------------------------------------------
     * RECORRER LAS CITAS RECIBIDAS DESDE PHP
     * ------------------------------------------------------
     */

    citas.forEach(function(cita) {

        const fila = $("<tr>");


        /*
         * --------------------------------------------------
         * CREAR CELDAS DE INFORMACION
         * --------------------------------------------------
         */

        fila.append(crearCelda(cita.numCita));

        fila.append(crearCelda(formatearFecha(cita.fechaCita)));

        fila.append(crearCelda(cita.horaCita));

        fila.append(crearCelda(cita.idPaciente + " - " + (cita.nombrePaciente || "")));

        fila.append(crearCelda(cita.idMedico + " - " + (cita.nombreMedico || "")));


        /*
         * --------------------------------------------------
         * COLUMNA DE ACCIONES
         * --------------------------------------------------
         */

        fila.append(crearCeldaAcciones(cita));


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

// Convierte AAAA-MM-DD (formato de MySQL) a DD/MM/AAAA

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

function crearCeldaAcciones(cita) {

    const numCita = cita.numCita;

    const descripcion = (cita.nombrePaciente || "") +
        " (" + formatearFecha(cita.fechaCita) + " a las " + cita.horaCita + ")";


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
            title: "Modificar cita",
            "aria-label": "Modificar cita " + numCita,
            "data-id": numCita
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
            title: "Eliminar cita",
            "aria-label": "Eliminar cita " + numCita,
            "data-id": numCita,
            "data-descripcion": descripcion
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

    const termino = $("#buscarCita").val().trim();

    if (termino === "") {

        cargarCitas("listar");

    } else {

        cargarCitas("buscar", termino);

    }

}

function mostrarToastEliminado(respuesta) {

    $("#toastEliminadoTitulo").text("¡Cita eliminada!");

    $("#toastEliminadoMensaje").text(respuesta.mensaje);

    $("#toastEliminadoId").text(respuesta.numCita);

    bootstrap.Toast.getOrCreateInstance(
        document.getElementById("toastEliminado")
    ).show();

}

function alertarErrorEliminar(mensaje) {

    $("#toastEliminadoTitulo").text("No se pudo eliminar");

    $("#toastEliminadoMensaje").text(mensaje);

    $("#toastEliminadoId").text($("#idCitaEliminar").text());

    bootstrap.Toast.getOrCreateInstance(
        document.getElementById("toastEliminado")
    ).show();

}


/*
 * ==========================================================
 * CARGAR TODAS LAS CITAS AL ABRIR LA PAGINA
 * ==========================================================
 */

$(document).ready(function() {

    cargarCitas("listar");


    /*
     * ------------------------------------------------------
     * BOTON MODIFICAR: ABRIR FORMULARIO DE CAMBIOS
     * ------------------------------------------------------
     */

    $("#tablaCitas").on("click", ".boton-modificar", function() {

        const numCita = $(this).data("id");

        window.location.href =
            "<?php echo Rutas::url("citas/editar/"); ?>" + encodeURIComponent(numCita);

    });


    /*
     * ------------------------------------------------------
     * BOTON ELIMINAR: ABRIR POP-UP DE CONFIRMACION
     * ------------------------------------------------------
     */

    const modalEliminar = new bootstrap.Modal(
        document.getElementById("modalEliminarCita")
    );

    let numCitaPorEliminar = null;

    $("#tablaCitas").on("click", ".boton-eliminar", function() {

        numCitaPorEliminar = $(this).data("id");

        $("#idCitaEliminar").text(numCitaPorEliminar);

        $("#descripcionCitaEliminar").text($(this).data("descripcion") || "");

        modalEliminar.show();

    });


    /*
     * ------------------------------------------------------
     * CONFIRMAR ELIMINACION
     * ------------------------------------------------------
     */

    $("#botonConfirmarEliminar").on("click", function() {

        if (numCitaPorEliminar === null) {

            return;

        }

        const boton = $(this);

        boton.prop("disabled", true);

        $.ajax({

            url: "../backend/scripts/CitaAjax.php",

            type: "POST",

            data: {

                accion: "eliminar",

                numCita: numCitaPorEliminar

            },

            dataType: "json",

            success: function(respuesta) {

                modalEliminar.hide();

                if (!respuesta || respuesta.exito !== true) {

                    alertarErrorEliminar(
                        (respuesta && respuesta.mensaje) || "Ocurrió un error al eliminar la cita."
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
                    mensajeErrorAjax(xhr, estado, "Ocurrió un error al eliminar la cita.")
                );

                if (xhr.status === 404) {

                    recargarTabla();

                }

            },

            complete: function() {

                boton.prop("disabled", false);

                numCitaPorEliminar = null;

            }

        });

    });


    /*
     * ------------------------------------------------------
     * BUSQUEDA DINAMICA DE CITAS
     * ------------------------------------------------------
     */

    $("#buscarCita").on("input", function() {

        const termino = $(this).val().trim();


        /*
         * --------------------------------------------------
         * SI EL CAMPO ESTA VACIO, MOSTRAR TODAS LAS CITAS
         * --------------------------------------------------
         */

        if (termino === "") {

            cargarCitas("listar");

        } else {

            cargarCitas("buscar", termino);

        }

    });

});

</script>

</body>

</html>

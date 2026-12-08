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

$etiquetaToast = "Número de médico registrado:";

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

    <title>Módulo Médicos | Wellmeadows Hospital</title>

</head>

<body class="<?php echo $usuarioActual["rol"] === "medico" ? "rol-medico" : ""; ?>">

    <?php if ($usuarioActual["rol"] === "medico"): ?>

        <!-- El médico solo consulta médicos: se ocultan agregar, modificar y eliminar.
             (El servidor también lo bloquea en las vistas y en el Ajax.) -->

        <style>
            .rol-medico .boton-agregar,
            .rol-medico .celda-acciones,
            .rol-medico th.columna-acciones {
                display: none;
            }
        </style>

    <?php endif; ?>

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

                    <?php echo htmlspecialchars((string) $toast["idMedico"]); ?>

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

                    <h1>Gestión de Médicos</h1>

                    <p>Administración del personal médico del hospital</p>

                </div>


                <!-- USUARIO ACTUAL -->

                <?php include 'includes/usuario_actual.php'; ?>


            </header>



            <!-- ========================================
                 CONTENIDO DEL MÓDULO DE MÉDICOS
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
                            id="buscarMedico"
                            class="campo-busqueda"
                            maxlength="100"
                            autocomplete="off"
                            placeholder="Buscar médico por nombre, apellido o departamento..."
                        >

                      

                    </div>


                    <!-- AGREGAR MÉDICO -->

                    <button
                    type="button"
                    class="boton-agregar"
                    onclick="window.location.href='<?php echo Rutas::url("medicos/nuevo"); ?>'">
    
                        <span>+</span>

                        Agregar médico

                    </button>


                </div>



                <!-- ========================================
                     TABLA DE MÉDICOS
                ========================================= -->

                <div class="panel-tabla">


                    <!-- ENCABEZADO DE LA TABLA -->

                    <div class="panel-tabla-encabezado">

                        <div>

                            <h3>Personal médico registrado</h3>

                            <p>

                                Información general de los médicos
                                pertenecientes al hospital.

                            </p>

                        </div>

                    </div>



                    <!-- CONTENEDOR DE LA TABLA -->

                    <div class="tabla-contenedor">


                        <table class="tabla-medicos">


                            <!-- ENCABEZADOS -->

                            <thead>

                                <tr>

                                    <th>ID Médico</th>

                                    <th>Nombre</th>

                                    <th>Primer Apellido</th>

                                    <th>Segundo Apellido</th>

                                    <th>Número de Departamento</th>

                                    <th>Ciudad</th>

                                    <th>Calle</th>

                                    <th>Número de Domicilio</th>

                                    <th>Teléfono</th>

                                    <th class="columna-acciones">Acciones</th>

                                </tr>

                            </thead>



                            <!-- CUERPO DE LA TABLA -->

                            <tbody id="tablaMedicos">

                                <tr>
                                    <td colspan="10" class="text-center">
                                        Cargando médicos...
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
    id="modalEliminarMedico"
    tabindex="-1"
    aria-labelledby="tituloModalEliminar"
    aria-hidden="true"
>

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content modal-eliminar">

            <div class="modal-header">

                <h5 class="modal-title" id="tituloModalEliminar">

                    Eliminar médico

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

                    ¿Está seguro de que desea eliminar al médico
                    <strong id="nombreMedicoEliminar"></strong>
                    (ID <strong id="idMedicoEliminar"></strong>)?

                </p>

                <p class="aviso-eliminar">

                    Esta acción no se puede deshacer. También se eliminarán
                    los pacientes asignados a este médico y sus citas.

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
     TOAST DE MÉDICO ELIMINADO (ROJO)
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

                ¡Médico eliminado!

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

            Número de médico eliminado:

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
 * GESTION DE MEDICOS MEDIANTE AJAX
 * ==========================================================
 */


/*
 * ==========================================================
 * FUNCION PARA CARGAR LOS MEDICOS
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




let peticionCarga = null;


function cargarMedicos(accion, termino = "") {

    if (peticionCarga !== null) {

        peticionCarga.abort();

    }

    peticionCarga = $.ajax({

        url: "../backend/scripts/MedicoAjax.php",

        type: "GET",

        data: {

            accion: accion,

            termino: termino

        },

        dataType: "json",

        timeout: 15000,

        success: function(medicos) {

            mostrarMedicos(medicos);

        },

        error: function(xhr, estado, error) {

            if (estado === "abort") {

                return;

            }


            console.error("Error al consultar los médicos:");

            console.error(error);

            console.error(xhr.responseText);


            const celda = $("<td>")
                .attr("colspan", "10")
                .addClass("text-center text-danger")
                .text(mensajeErrorAjax(xhr, estado, "Ocurrió un error al cargar los médicos."));

            $("#tablaMedicos").empty().append($("<tr>").append(celda));

        }

    });

}


/*
 * ==========================================================
 * FUNCION PARA MOSTRAR LOS MEDICOS EN LA TABLA
 * ==========================================================
 */

function mostrarMedicos(medicos) {

    const tabla = $("#tablaMedicos");

    tabla.empty();


    /*
     * ------------------------------------------------------
     * VERIFICAR SI EXISTEN REGISTROS
     * ------------------------------------------------------
     */

    if (!Array.isArray(medicos) || medicos.length === 0) {

        tabla.append(
            '<tr><td colspan="10" class="text-center">' +
            'No se encontraron médicos registrados.' +
            '</td></tr>'
        );

        return;

    }


    /*
     * ------------------------------------------------------
     * RECORRER LOS MEDICOS RECIBIDOS DESDE PHP
     * ------------------------------------------------------
     */

    medicos.forEach(function(medico) {

        const fila = $("<tr>");


        /*
         * --------------------------------------------------
         * CREAR CELDAS DE INFORMACION
         * --------------------------------------------------
         */

        fila.append(crearCelda(medico.idMedico));

        fila.append(crearCelda(medico.nombre));

        fila.append(crearCelda(medico.primerApellido));

        fila.append(crearCelda(medico.segundoApellido));

        fila.append(crearCelda(medico.numeroDepartamento));

        fila.append(crearCelda(medico.ciudad));

        fila.append(crearCelda(medico.calle));

        fila.append(crearCelda(medico.numeroDomicilio));

        fila.append(crearCelda(medico.telefono));


        /*
         * --------------------------------------------------
         * COLUMNA DE ACCIONES
         * --------------------------------------------------
         */

        fila.append(crearCeldaAcciones(medico));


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
 * Cada boton guarda el idMedico en el atributo data-id
 * para conectar despues la funcionalidad de modificar
 * y eliminar.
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

function crearCeldaAcciones(medico) {

    const idMedico = medico.idMedico;

    const nombreCompleto = [
        medico.nombre,
        medico.primerApellido,
        medico.segundoApellido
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
            title: "Modificar médico",
            "aria-label": "Modificar médico " + idMedico,
            "data-id": idMedico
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
            title: "Eliminar médico",
            "aria-label": "Eliminar médico " + idMedico,
            "data-id": idMedico,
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

    const termino = $("#buscarMedico").val().trim();

    if (termino === "") {

        cargarMedicos("listar");

    } else {

        cargarMedicos("buscar", termino);

    }

}

function mostrarToastEliminado(respuesta) {

    $("#toastEliminadoTitulo").text("¡Médico eliminado!");

    $("#toastEliminadoMensaje").text(respuesta.mensaje);

    $("#toastEliminadoId").text(respuesta.idMedico);

    bootstrap.Toast.getOrCreateInstance(
        document.getElementById("toastEliminado")
    ).show();

}

function alertarErrorEliminar(mensaje) {

    $("#toastEliminadoTitulo").text("No se pudo eliminar");

    $("#toastEliminadoMensaje").text(mensaje);

    $("#toastEliminadoId").text(idMedicoPorEliminarTexto());

    bootstrap.Toast.getOrCreateInstance(
        document.getElementById("toastEliminado")
    ).show();

}

function idMedicoPorEliminarTexto() {

    return $("#idMedicoEliminar").text();

}


/*
 * ==========================================================
 * CARGAR TODOS LOS MEDICOS AL ABRIR LA PAGINA
 * ==========================================================
 */

$(document).ready(function() {

    cargarMedicos("listar");


    /*
     * ------------------------------------------------------
     * BUSQUEDA DINAMICA DE MEDICOS
     * ------------------------------------------------------
     */

    /*
     * ------------------------------------------------------
     * BOTON MODIFICAR: ABRIR FORMULARIO DE CAMBIOS
     * ------------------------------------------------------
     * Se usa delegacion de eventos porque las filas se
     * crean dinamicamente con AJAX.
     */

    $("#tablaMedicos").on("click", ".boton-modificar", function() {

        const idMedico = $(this).data("id");

        window.location.href =
            "<?php echo Rutas::url("medicos/editar/"); ?>" + encodeURIComponent(idMedico);

    });


    /*
     * ------------------------------------------------------
     * BOTON ELIMINAR: ABRIR POP-UP DE CONFIRMACION
     * ------------------------------------------------------
     */

    const modalEliminar = new bootstrap.Modal(
        document.getElementById("modalEliminarMedico")
    );

    let idMedicoPorEliminar = null;

    $("#tablaMedicos").on("click", ".boton-eliminar", function() {

        idMedicoPorEliminar = $(this).data("id");

        // .text() evita insertar HTML de la base de datos
        $("#idMedicoEliminar").text(idMedicoPorEliminar);

        $("#nombreMedicoEliminar").text($(this).data("nombre") || "");

        modalEliminar.show();

    });


    /*
     * ------------------------------------------------------
     * CONFIRMAR ELIMINACION
     * ------------------------------------------------------
     */

    $("#botonConfirmarEliminar").on("click", function() {

        if (idMedicoPorEliminar === null) {

            return;

        }

        const boton = $(this);

        boton.prop("disabled", true);

        $.ajax({

            url: "../backend/scripts/MedicoAjax.php",

            type: "POST",

            data: {

                accion: "eliminar",

                idMedico: idMedicoPorEliminar

            },

            dataType: "json",

            success: function(respuesta) {

                modalEliminar.hide();

                if (!respuesta || respuesta.exito !== true) {

                    alertarErrorEliminar(
                        (respuesta && respuesta.mensaje) || "Ocurrió un error al eliminar el médico."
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
                    mensajeErrorAjax(xhr, estado, "Ocurrió un error al eliminar el médico.")
                );

                /*
                 * Si ya no existia (404), se recarga la tabla para
                 * que desaparezca de la lista.
                 */

                if (xhr.status === 404) {

                    recargarTabla();

                }

            },

            complete: function() {

                boton.prop("disabled", false);

                idMedicoPorEliminar = null;

            }

        });

    });


    $("#buscarMedico").on("input", function() {

        const termino = $(this).val().trim();


        /*
         * --------------------------------------------------
         * SI EL CAMPO ESTA VACIO, MOSTRAR TODOS LOS MEDICOS
         * --------------------------------------------------
         */

        if (termino === "") {

            cargarMedicos("listar");

        } else {

            cargarMedicos("buscar", termino);

        }

    });

});

</script>

</body>

</html>
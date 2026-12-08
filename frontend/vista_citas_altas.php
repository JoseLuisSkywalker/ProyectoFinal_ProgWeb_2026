<?php
/*
 * ==========================================================
 * PROTEGER LA VISTA (SESION + ROL)
 * ==========================================================
 * También inicia la sesión de PHP para los mensajes toast.
 */

require_once __DIR__ . "/../backend/seguridad/Autenticacion.php";

$usuarioActual = Autenticacion::requerirVista(["admin", "medico"]);


require_once __DIR__ . "/../backend/controllers/CitaController.php";


/*
 * ==========================================================
 * CREAR CONTROLADOR Y CONSULTAR PACIENTES PARA EL SELECT
 * ==========================================================
 */

$controlador = new CitaController();

$errorSistema = null;

try {

    $pacientes = $controlador->obtenerPacientesDisponibles();

} catch (RuntimeException $error) {

    $pacientes = [];

    $errorSistema = $error->getMessage();

}


/*
 * ==========================================================
 * PROCESAR REGISTRO DE CITA
 * ==========================================================
 */

$resultadoRegistro = null;

$valoresFormulario = array_map(function ($valor) { return is_scalar($valor) ? (string) $valor : ""; }, $_POST);

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $datosCita = [

        "fechaCita" => $_POST["fecha_cita"] ?? "",

        "horaCita" => $_POST["hora_cita"] ?? "",

        "idPaciente" => $_POST["id_paciente"] ?? ""

    ];

    $resultadoRegistro = $controlador->registrarCita($datosCita);

    /*
     * ------------------------------------------------------
     * REGISTRO EXITOSO: GUARDAR MENSAJE Y REDIRIGIR
     * ------------------------------------------------------
     */

    if ($resultadoRegistro["exito"] === true) {

        $_SESSION["toast"] = [

            "tipo" => "success",

            "titulo" => "¡Cita registrada!",

            "mensaje" => $resultadoRegistro["mensaje"],

            "numCita" => $resultadoRegistro["numCita"]

        ];

        header("Location: " . Rutas::url("citas"));

        exit;

    }

}


/*
 * ==========================================================
 * FECHA MINIMA PERMITIDA (HOY)
 * ==========================================================
 */

$fechaHoy = date("Y-m-d");

$fechaMaxima = date("Y-m-d", strtotime("+" . CitaController::ANIOS_MAXIMOS_ADELANTE . " years"));

$fechaMinima = $fechaHoy;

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

    <title>Alta de Citas</title>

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

                    <p>Registro de nuevas citas médicas</p>

                </div>


                <!-- USUARIO ACTUAL -->

                <?php include 'includes/usuario_actual.php'; ?>

            </header>



            <!-- ========================================
                 FORMULARIO DE ALTA DE CITAS
            ========================================= -->

            <section class="contenido-vista">


                <!-- ENCABEZADO DEL FORMULARIO -->

                <div class="encabezado-modulo">

                    <div>

                        <h2>Agendar nueva cita</h2>

                        <p>Seleccione el paciente, la fecha y la hora para agendar la cita.</p>

                    </div>

                </div>



                <!-- ========================================
                     PANEL DEL FORMULARIO
                ========================================= -->

                <div class="panel-formulario">


                    <?php if ($resultadoRegistro !== null && $resultadoRegistro["exito"] === false): ?>

                        <div class="alert alert-danger alert-dismissible fade show" role="alert">

                            <strong>Error en el registro.</strong>

                            <?php echo htmlspecialchars($resultadoRegistro["mensaje"]); ?>

                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>

                        </div>

                    <?php endif; ?>


                    <form action="<?php echo Rutas::url("citas/nuevo"); ?>" method="POST" id="formularioCita" data-validar novalidate>


                        <?php if ($errorSistema !== null): ?>

                            <div class="alert alert-danger" role="alert">

                                <strong>No se pudo cargar la lista de pacientes.</strong>

                                <?php echo htmlspecialchars($errorSistema, ENT_QUOTES, "UTF-8"); ?>

                            </div>

                        <?php elseif (empty($pacientes)): ?>

                            <div class="alert alert-warning" role="alert">

                                <strong>No hay pacientes registrados.</strong>

                                Para agendar una cita primero registre al menos un paciente.

                            </div>

                        <?php endif; ?>


                        <!-- PACIENTE Y MÉDICO -->

                        <div class="seccion-formulario">

                            <h3>Paciente</h3>

                            <p>La cita se agenda con el médico asignado al paciente.</p>

                        </div>


                        <div class="formulario-grid">

                            <!-- PACIENTE -->

                            <div class="campo-formulario">

                                <label for="id_paciente">Paciente</label>

                                <select
                                    id="id_paciente"
                                    name="id_paciente"
                                    required
                                >

                                    <option value="" disabled <?php echo ((string) ($valoresFormulario["id_paciente"] ?? "") === "") ? "selected" : ""; ?>>Seleccione un paciente</option>

                                    <?php foreach ($pacientes as $paciente): ?>

                                        <option
                                            value="<?php echo (int) $paciente["idPaciente"]; ?>"
                                            data-medico="<?php echo htmlspecialchars($paciente["idMedico"] . " - " . $paciente["nombreMedico"], ENT_QUOTES, "UTF-8"); ?>"
                                            <?php echo ((string) ($valoresFormulario["id_paciente"] ?? "") === (string) $paciente["idPaciente"]) ? "selected" : ""; ?>
                                        >
                                            <?php echo htmlspecialchars($paciente["idPaciente"] . " - " . $paciente["nombre"] . " " . $paciente["primerApellido"] . " " . $paciente["segundoApellido"], ENT_QUOTES, "UTF-8"); ?>
                                        </option>

                                    <?php endforeach; ?>

                                </select>

                            </div>


                            <!-- MÉDICO (SE TOMA DEL PACIENTE, SOLO LECTURA) -->

                            <div class="campo-formulario">

                                <label for="medico_asignado">Médico que atiende</label>

                                <input
                                    type="text"
                                    id="medico_asignado"
                                    placeholder="Se asigna al seleccionar el paciente"
                                    readonly
                                    disabled
                                >

                            </div>


                        </div>



                        <!-- ========================================
                             FECHA Y HORA
                        ========================================= -->

                        <div class="seccion-formulario">

                            <h3>Fecha y hora</h3>

                            <p>Un médico no puede tener dos citas en la misma fecha y hora.</p>

                        </div>


                        <div class="formulario-grid">


                            <!-- FECHA DE LA CITA -->

                            <div class="campo-formulario">

                                <label for="fecha_cita">Fecha de la cita</label>

                                <input
                                    type="date"
                                    id="fecha_cita"
                                    name="fecha_cita"
                                    max="<?php echo $fechaMaxima; ?>"
                                    min="<?php echo $fechaMinima; ?>"
                                    value="<?php echo htmlspecialchars($valoresFormulario["fecha_cita"] ?? "", ENT_QUOTES, "UTF-8"); ?>"
                                    required
                                >

                            </div>


                            <!-- HORA DE LA CITA -->

                            <div class="campo-formulario">

                                <label for="hora_cita">Hora de la cita</label>

                                <input
                                    type="time"
                                    id="hora_cita"
                                    name="hora_cita"
                                    data-regla="hora-cita"
                                    data-fecha="fecha_cita"
                                    value="<?php echo htmlspecialchars(substr((string) ($valoresFormulario["hora_cita"] ?? ""), 0, 5), ENT_QUOTES, "UTF-8"); ?>"
                                    required
                                >

                            </div>


                        </div>



                        <!-- ========================================
                             BOTONES DEL FORMULARIO
                        ========================================= -->

                        <div class="acciones-formulario">


                            <a href="<?php echo Rutas::url("citas"); ?>" class="boton-cancelar">

                                Cancelar

                            </a>


                            <button type="reset" class="boton-limpiar">

                                Limpiar campos

                            </button>


                            <button type="submit" class="boton-guardar" <?php echo empty($pacientes) ? "disabled" : ""; ?>>

                                Agendar cita

                            </button>


                        </div>


                    </form>


                </div>


            </section>


        </main>


    </div>

<script>

/* ========================================
   FUNCIONALIDAD DEL SIDEBAR
======================================== */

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

<script>

/*
 * ==========================================================
 * MOSTRAR EL MÉDICO ASIGNADO AL PACIENTE SELECCIONADO
 * ==========================================================
 */

const selectPaciente = document.getElementById("id_paciente");

const campoMedico = document.getElementById("medico_asignado");

function actualizarMedicoAsignado() {

    if (selectPaciente === null || campoMedico === null) {

        return;

    }

    const opcion = selectPaciente.options[selectPaciente.selectedIndex];

    campoMedico.value = (opcion && opcion.dataset.medico) ? opcion.dataset.medico : "";

}

if (selectPaciente !== null) {

    selectPaciente.addEventListener("change", actualizarMedicoAsignado);

    selectPaciente.form.addEventListener("reset", function() {

        setTimeout(actualizarMedicoAsignado, 0);

    });

    actualizarMedicoAsignado();

}

</script>


<script src="assets/validaciones.js"></script>

</body>

</html>
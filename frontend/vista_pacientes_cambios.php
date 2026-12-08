<?php
/*
 * ==========================================================
 * PROTEGER LA VISTA (SESION + ROL)
 * ==========================================================
 * También inicia la sesión de PHP para los mensajes toast.
 */

require_once __DIR__ . "/../backend/seguridad/Autenticacion.php";

$usuarioActual = Autenticacion::requerirVista(["admin", "medico"]);


require_once __DIR__ . "/../backend/controllers/PacienteController.php";


/*
 * ==========================================================
 * CREAR CONTROLADOR Y CONSULTAR MEDICOS PARA EL SELECT
 * ==========================================================
 */

$controlador = new PacienteController();

$errorSistema = null;

try {

    $medicos = $controlador->obtenerMedicosDisponibles();

} catch (RuntimeException $error) {

    $medicos = [];

    $errorSistema = $error->getMessage();

}

$resultadoCambio = null;


/*
 * ==========================================================
 * IDENTIFICAR EL PACIENTE A MODIFICAR
 * ==========================================================
 */

$idPaciente = $_SERVER["REQUEST_METHOD"] === "POST"
    ? ($_POST["id_paciente"] ?? "")
    : ($_GET["id"] ?? "");

try {

    $paciente = $controlador->obtenerPacientePorId($idPaciente);

} catch (RuntimeException $error) {

    $paciente = null;

    $errorSistema = $error->getMessage();

}


/*
 * ==========================================================
 * PROCESAR MODIFICACION DE PACIENTE
 * ==========================================================
 */

if ($paciente !== null && $_SERVER["REQUEST_METHOD"] === "POST") {

    $datosPaciente = [

        "nombre" => $_POST["nombre"] ?? "",

        "primerApellido" => $_POST["primer_apellido"] ?? "",

        "segundoApellido" => $_POST["segundo_apellido"] ?? "",

        "telefono" => $_POST["telefono"] ?? "",

        "fechaNacimiento" => $_POST["fecha_nacimiento"] ?? "",

        "sexo" => $_POST["sexo"] ?? "",

        "estadoCivil" => $_POST["estado_civil"] ?? "",

        "idMedico" => $_POST["id_medico"] ?? "",

        // Versión que tenía el registro al abrir el formulario
        "version" => $_POST["version"] ?? ""

    ];

    $resultadoCambio = $controlador->actualizarPaciente($paciente["idPaciente"], $datosPaciente);

    /*
     * ------------------------------------------------------
     * CAMBIO EXITOSO: GUARDAR MENSAJE Y REDIRIGIR
     * ------------------------------------------------------
     */

    if ($resultadoCambio["exito"] === true) {

        $_SESSION["toast"] = [

            "tipo" => "modificado",

            "titulo" => "¡Paciente modificado!",

            "mensaje" => $resultadoCambio["mensaje"],

            "etiqueta" => "Número de paciente modificado:",

            "idPaciente" => $resultadoCambio["idPaciente"]

        ];

        header("Location: " . Rutas::url("pacientes"));

        exit;

    }

    /*
     * ------------------------------------------------------
     * CONFLICTO (RACE CONDITION): OTRO USUARIO GUARDO PRIMERO
     * ------------------------------------------------------
     * Se vuelven a leer los datos actuales de la BD para que
     * el usuario los vea antes de guardar otra vez.
     */

    if (!empty($resultadoCambio["conflicto"])) {

        try {

            $paciente = $controlador->obtenerPacientePorId($paciente["idPaciente"]);

        } catch (RuntimeException $error) {

            $paciente = null;

            $errorSistema = $error->getMessage();

        }

    }

}


/*
 * ==========================================================
 * VALORES DEL FORMULARIO
 * ==========================================================
 */

$valoresFormulario = [];

if ($paciente !== null) {

    $valoresFormulario = ($resultadoCambio !== null && empty($resultadoCambio["conflicto"])) ? array_map(function ($valor) { return is_scalar($valor) ? (string) $valor : ""; }, $_POST) : [

        "nombre" => $paciente["nombre"],

        "primer_apellido" => $paciente["primerApellido"],

        "segundo_apellido" => $paciente["segundoApellido"],

        "telefono" => $paciente["telefono"],

        "fecha_nacimiento" => $paciente["fechaNacimiento"],

        "sexo" => $paciente["sexo"],

        "estado_civil" => $paciente["estadoCivil"] ?? "",

        "id_medico" => $paciente["idMedico"]

    ];

}


/*
 * ==========================================================
 * OPCIONES DE LOS SELECT
 * ==========================================================
 */

$estadosCiviles = PacienteController::ESTADOS_CIVILES;

$estadoCivilActual = (string) ($valoresFormulario["estado_civil"] ?? "");

if ($estadoCivilActual !== "" && !in_array($estadoCivilActual, $estadosCiviles, true)) {

    $estadosCiviles[] = $estadoCivilActual;

}

$fechaHoy = date("Y-m-d");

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

    <title>Modificación de Pacientes</title>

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

                    <h1>Gestión de Pacientes</h1>

                    <p>Modificación de datos de los pacientes</p>

                </div>


                <!-- USUARIO ACTUAL -->

                <?php include 'includes/usuario_actual.php'; ?>

            </header>



            <!-- ========================================
                 FORMULARIO DE ALTA DE PACIENTES
            ========================================= -->

            <section class="contenido-vista">


                <!-- ENCABEZADO DEL FORMULARIO -->

                <div class="encabezado-modulo">

                    <div>

                        <h2>Modificar paciente</h2>

                        <p>Actualice los campos necesarios y guarde los cambios del paciente.</p>

                    </div>

                </div>



                <!-- ========================================
                     PANEL DEL FORMULARIO
                ========================================= -->

                <div class="panel-formulario">


                    <?php if ($errorSistema !== null): ?>

                        <!-- ERROR DEL SISTEMA (POR EJEMPLO SIN CONEXION) -->

                        <div class="alert alert-danger" role="alert">

                            <strong>No se pudo cargar la información.</strong>

                            <?php echo htmlspecialchars($errorSistema, ENT_QUOTES, "UTF-8"); ?>

                        </div>

                        <div class="acciones-formulario">

                            <a href="<?php echo Rutas::url("pacientes"); ?>" class="boton-cancelar">

                                Regresar a pacientes

                            </a>

                        </div>

                    <?php elseif ($paciente === null): ?>

                        <!-- PACIENTE NO ENCONTRADO -->

                        <div class="alert alert-danger" role="alert">

                            <strong>Paciente no encontrado.</strong>

                            No existe un paciente con el identificador indicado.

                        </div>

                        <div class="acciones-formulario">

                            <a href="<?php echo Rutas::url("pacientes"); ?>" class="boton-cancelar">

                                Regresar a pacientes

                            </a>

                        </div>

                    <?php else: ?>


                    <?php if ($resultadoCambio !== null && $resultadoCambio["exito"] === false): ?>

                        <div class="alert alert-danger alert-dismissible fade show" role="alert">

                            <strong>Error en la modificación.</strong>

                            <?php echo htmlspecialchars($resultadoCambio["mensaje"]); ?>

                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>

                        </div>

                    <?php endif; ?>


                    <form action="<?php echo Rutas::url("pacientes/editar"); ?>" method="POST" data-validar novalidate>


                        <!-- ID DEL PACIENTE (NO SE PUEDE MODIFICAR) -->

                        <input
                            type="hidden"
                            name="id_paciente"
                            value="<?php echo htmlspecialchars((string) $paciente["idPaciente"], ENT_QUOTES, "UTF-8"); ?>"
                        >


                        <!-- VERSION DEL REGISTRO (BLOQUEO OPTIMISTA CONTRA RACE CONDITION) -->

                        <input
                            type="hidden"
                            name="version"
                            value="<?php echo (int) (($resultadoCambio !== null && empty($resultadoCambio["conflicto"])) ? ($_POST["version"] ?? 0) : ($paciente["version"] ?? 0)); ?>"
                        >


                        <?php if ($errorSistema !== null): ?>

                            <div class="alert alert-danger" role="alert">

                                <strong>No se pudo cargar la lista de médicos.</strong>

                                <?php echo htmlspecialchars($errorSistema, ENT_QUOTES, "UTF-8"); ?>

                            </div>

                        <?php elseif (empty($medicos)): ?>

                            <div class="alert alert-warning" role="alert">

                                <strong>No hay médicos registrados.</strong>

                                Para asignar un paciente primero registre al menos un médico.

                            </div>

                        <?php endif; ?>


                        <!-- DATOS PERSONALES -->

                        <div class="seccion-formulario">

                            <h3>Información personal</h3>

                            <p>Datos de identificación del paciente.</p>

                        </div>


                        <div class="formulario-grid">

                            <!-- ID PACIENTE (SOLO LECTURA) -->

                            <div class="campo-formulario">

                                <label for="id_paciente_vista">ID Paciente</label>

                                <input
                                    type="text"
                                    id="id_paciente_vista"
                                    value="<?php echo htmlspecialchars((string) $paciente["idPaciente"], ENT_QUOTES, "UTF-8"); ?>"
                                    readonly
                                    disabled
                                >

                            </div>



                            <!-- NOMBRE -->

                            <div class="campo-formulario">

                                <label for="nombre">Nombre</label>

                                <input
                                    type="text"
                                    id="nombre"
                                    name="nombre"
                                    data-regla="nombre"
                                    autocomplete="off"
                                    placeholder="Ingrese el nombre"
                                    maxlength="45"
                                    value="<?php echo htmlspecialchars($valoresFormulario["nombre"] ?? "", ENT_QUOTES, "UTF-8"); ?>"
                                    required
                                >

                            </div>


                            <!-- PRIMER APELLIDO -->

                            <div class="campo-formulario">

                                <label for="primer_apellido">Primer apellido</label>

                                <input
                                    type="text"
                                    id="primer_apellido"
                                    name="primer_apellido"
                                    data-regla="nombre"
                                    autocomplete="off"
                                    placeholder="Ingrese el primer apellido"
                                    maxlength="45"
                                    value="<?php echo htmlspecialchars($valoresFormulario["primer_apellido"] ?? "", ENT_QUOTES, "UTF-8"); ?>"
                                    required
                                >

                            </div>


                            <!-- SEGUNDO APELLIDO -->

                            <div class="campo-formulario">

                                <label for="segundo_apellido">Segundo apellido</label>

                                <input
                                    type="text"
                                    id="segundo_apellido"
                                    name="segundo_apellido"
                                    data-regla="nombre"
                                    autocomplete="off"
                                    placeholder="Ingrese el segundo apellido"
                                    maxlength="45"
                                    value="<?php echo htmlspecialchars($valoresFormulario["segundo_apellido"] ?? "", ENT_QUOTES, "UTF-8"); ?>"
                                    required
                                >

                            </div>


                            <!-- FECHA DE NACIMIENTO -->

                            <div class="campo-formulario">

                                <label for="fecha_nacimiento">Fecha de nacimiento</label>

                                <input
                                    type="date"
                                    id="fecha_nacimiento"
                                    name="fecha_nacimiento"
                                    min="1900-01-01"
                                    max="<?php echo $fechaHoy; ?>"
                                    value="<?php echo htmlspecialchars($valoresFormulario["fecha_nacimiento"] ?? "", ENT_QUOTES, "UTF-8"); ?>"
                                    required
                                >

                            </div>


                            <!-- SEXO -->

                            <div class="campo-formulario">

                                <label for="sexo">Sexo</label>

                                <select
                                    id="sexo"
                                    name="sexo"
                                    required
                                >

                                    <option value="" disabled <?php echo (($valoresFormulario["sexo"] ?? "") === "") ? "selected" : ""; ?>>Seleccione el sexo</option>

                                    <?php foreach (PacienteController::SEXOS as $valorSexo => $textoSexo): ?>

                                        <option value="<?php echo $valorSexo; ?>" <?php echo (($valoresFormulario["sexo"] ?? "") === $valorSexo) ? "selected" : ""; ?>>
                                            <?php echo $textoSexo; ?>
                                        </option>

                                    <?php endforeach; ?>

                                </select>

                            </div>


                            <!-- ESTADO CIVIL (OPCIONAL) -->

                            <div class="campo-formulario">

                                <label for="estado_civil">Estado civil (opcional)</label>

                                <select
                                    id="estado_civil"
                                    name="estado_civil"
                                >

                                    <option value="">Sin especificar</option>

                                    <?php foreach ($estadosCiviles as $estado): ?>

                                        <option value="<?php echo htmlspecialchars($estado, ENT_QUOTES, "UTF-8"); ?>" <?php echo ((string) ($valoresFormulario["estado_civil"] ?? "") === $estado) ? "selected" : ""; ?>>
                                            <?php echo htmlspecialchars($estado, ENT_QUOTES, "UTF-8"); ?>
                                        </option>

                                    <?php endforeach; ?>

                                </select>

                            </div>


                        </div>



                        <!-- ========================================
                             DATOS DE CONTACTO Y ATENCIÓN
                        ========================================= -->

                        <div class="seccion-formulario">

                            <h3>Contacto y atención médica</h3>

                            <p>Teléfono del paciente y médico que lo atiende.</p>

                        </div>


                        <div class="formulario-grid">


                            <!-- TELÉFONO -->

                            <div class="campo-formulario">

                                <label for="telefono">Teléfono</label>

                                <input
                                    type="tel"
                                    id="telefono"
                                    name="telefono"
                                    data-regla="telefono"
                                    inputmode="numeric"
                                    placeholder="Ingrese el número telefónico"
                                    maxlength="10"
                                    pattern="[0-9]{10}"
                                    title="Ingrese exactamente 10 dígitos"
                                    value="<?php echo htmlspecialchars($valoresFormulario["telefono"] ?? "", ENT_QUOTES, "UTF-8"); ?>"
                                    required
                                >

                            </div>


                            <!-- MÉDICO ASIGNADO -->

                            <div class="campo-formulario">

                                <label for="id_medico">Médico asignado</label>

                                <select
                                    id="id_medico"
                                    name="id_medico"
                                    required
                                >

                                    <option value="" disabled <?php echo ((string) ($valoresFormulario["id_medico"] ?? "") === "") ? "selected" : ""; ?>>Seleccione un médico</option>

                                    <?php foreach ($medicos as $medico): ?>

                                        <option value="<?php echo (int) $medico["idMedico"]; ?>" <?php echo ((string) ($valoresFormulario["id_medico"] ?? "") === (string) $medico["idMedico"]) ? "selected" : ""; ?>>
                                            <?php echo htmlspecialchars($medico["idMedico"] . " - " . $medico["nombre"] . " " . $medico["primerApellido"] . " " . $medico["segundoApellido"] . " (Depto. " . $medico["numeroDepartamento"] . ")", ENT_QUOTES, "UTF-8"); ?>
                                        </option>

                                    <?php endforeach; ?>

                                </select>

                            </div>


                            <!-- FECHA DE REGISTRO (SOLO LECTURA) -->

                            <div class="campo-formulario">

                                <label for="fecha_registro_vista">Fecha de registro</label>

                                <input
                                    type="date"
                                    id="fecha_registro_vista"
                                    value="<?php echo htmlspecialchars((string) ($paciente["fechaRegistro"] ?? ""), ENT_QUOTES, "UTF-8"); ?>"
                                    readonly
                                    disabled
                                >

                            </div>


                        </div>



                        <!-- ========================================
                             BOTONES DEL FORMULARIO
                        ========================================= -->

                        <div class="acciones-formulario">


                            <a href="<?php echo Rutas::url("pacientes"); ?>" class="boton-cancelar">

                                Cancelar

                            </a>


                            <button type="reset" class="boton-limpiar">

                                Restablecer datos

                            </button>


                            <button type="submit" class="boton-guardar boton-guardar-cambios">

                                Modificar paciente

                            </button>


                        </div>


                    </form>


                    <?php endif; ?>


                </div>


            </section>


        </main>


    </div>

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


<script src="assets/validaciones.js"></script>

</body>

</html>
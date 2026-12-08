<?php

require_once __DIR__ . "/../factories/RepositoryFactory.php";
require_once __DIR__ . "/../interfaces/DashboardRepositoryInterface.php";
require_once __DIR__ . "/../validadores/ValidadorCampos.php";
require_once __DIR__ . "/../validadores/ManejadorErroresBD.php";

class DashboardController {

    /*
     * ----------------------------------------------------------
     * EL CONTROLADOR DEPENDE DE LA INTERFAZ (INVERSION DE
     * DEPENDENCIAS)
     * ----------------------------------------------------------
     */

    private DashboardRepositoryInterface $dashboardRepository;


    /*
     * ----------------------------------------------------------
     * LIMITES
     * ----------------------------------------------------------
     */

    public const LIMITE_MEDICOS = 5;

    public const LIMITE_CITAS = 8;

    public const LIMITE_ACTIVIDAD = 8;

    public const DIAS_DEPURAR_MIN = 1;

    public const DIAS_DEPURAR_MAX = 3650;


    /*
     * ==========================================================
     * CONSTRUCTOR
     * ==========================================================
     */

    public function __construct(?DashboardRepositoryInterface $dashboardRepository = null) {

        $this->dashboardRepository = $dashboardRepository
            ?? RepositoryFactory::crearDashboardRepository();

    }


    /*
     * ==========================================================
     * RESUMEN Y MEDICOS CON MAS CITAS
     * ==========================================================
     */

    public function obtenerResumen() {

        try {

            return $this->dashboardRepository->obtenerResumen(self::LIMITE_MEDICOS);

        } catch (PDOException $error) {

            throw ManejadorErroresBD::excepcionConsulta(
                $error,
                "Ocurrió un error al consultar el resumen del dashboard."
            );

        }

    }


    /*
     * ==========================================================
     * PROXIMAS CITAS
     * ==========================================================
     */

    public function obtenerProximasCitas() {

        try {

            return $this->dashboardRepository->obtenerProximasCitas(self::LIMITE_CITAS);

        } catch (PDOException $error) {

            throw ManejadorErroresBD::excepcionConsulta(
                $error,
                "Ocurrió un error al consultar las próximas citas."
            );

        }

    }


    /*
     * ==========================================================
     * ACTIVIDAD RECIENTE
     * ==========================================================
     */

    public function obtenerActividadReciente() {

        try {

            return $this->dashboardRepository->obtenerActividadReciente(self::LIMITE_ACTIVIDAD);

        } catch (PDOException $error) {

            throw ManejadorErroresBD::excepcionConsulta(
                $error,
                "Ocurrió un error al consultar la actividad reciente."
            );

        }

    }


    /*
     * ==========================================================
     * DEPURAR BITACORA (SOLO ADMIN)
     * ==========================================================
     */

    public function depurarBitacora($dias) {

        if (!ValidadorCampos::esEnteroEnRango($dias, self::DIAS_DEPURAR_MIN, self::DIAS_DEPURAR_MAX)) {

            return ValidadorCampos::error(
                "Los días deben ser un número entre " . self::DIAS_DEPURAR_MIN . " y " . self::DIAS_DEPURAR_MAX . "."
            );

        }

        try {

            $eliminados = $this->dashboardRepository->depurarBitacora((int) $dias);

            return [

                "exito" => true,

                "mensaje" => $eliminados === 1
                    ? "Se eliminó 1 movimiento antiguo de la bitácora."
                    : "Se eliminaron $eliminados movimientos antiguos de la bitácora.",

                "eliminados" => $eliminados

            ];

        } catch (PDOException $error) {

            return ValidadorCampos::error(
                ManejadorErroresBD::mensaje($error, "Ocurrió un error al depurar la bitácora.")
            );

        }

    }


    /*
     * ==========================================================
     * CONSULTA DE CITA PARA PACIENTES (INVITADO)
     * ==========================================================
     * Privacidad:
     *   - Se piden 5 datos: número de cita, nombre, primer y
     *     segundo apellido y fecha de nacimiento.
     *   - Si algo no coincide se responde SIEMPRE el mismo
     *     mensaje, así no se puede adivinar qué dato es el
     *     correcto ni saber si una cita existe.
     *   - Solo se regresan datos de la cita (fecha, hora,
     *     médico y departamento), nunca datos del paciente.
     */

    public const MENSAJE_SIN_COINCIDENCIA = "Los datos no coinciden con ninguna cita. Revíselos e intente de nuevo.";

    public function consultarCitaPaciente($datos) {

        $numCita = ValidadorCampos::texto($datos, "numCita");

        $nombre = ValidadorCampos::texto($datos, "nombre");

        $primerApellido = ValidadorCampos::texto($datos, "primerApellido");

        $segundoApellido = ValidadorCampos::texto($datos, "segundoApellido");

        $fechaNacimiento = ValidadorCampos::texto($datos, "fechaNacimiento");

        foreach ([$numCita, $nombre, $primerApellido, $segundoApellido, $fechaNacimiento] as $valor) {

            if ($valor === null || $valor === "") {

                return ValidadorCampos::error("Todos los campos son obligatorios.");

            }

        }

        if (!ValidadorCampos::esId($numCita)) {

            return ValidadorCampos::error("El número de cita debe ser un número entero positivo.");

        }

        foreach ([$nombre, $primerApellido, $segundoApellido] as $valor) {

            if (!ValidadorCampos::longitudValida($valor) || !ValidadorCampos::esNombre($valor)) {

                return ValidadorCampos::error("El nombre y los apellidos solo pueden tener letras y espacios.");

            }

        }

        if (ValidadorCampos::fecha($fechaNacimiento) === null) {

            return ValidadorCampos::error("La fecha de nacimiento no es válida.");

        }

        try {

            $cita = $this->dashboardRepository->buscarCitaPaciente(
                (int) $numCita,
                $nombre,
                $primerApellido,
                $segundoApellido,
                $fechaNacimiento
            );

        } catch (PDOException $error) {

            return ValidadorCampos::error(
                ManejadorErroresBD::mensaje($error, "Ocurrió un error al consultar la cita.")
            );

        }

        if ($cita === null) {

            return ValidadorCampos::error(self::MENSAJE_SIN_COINCIDENCIA) + ["sinCoincidencia" => true];

        }

        return [

            "exito" => true,

            "cita" => [

                "fechaCita" => $cita["fechaCita"],

                "horaCita" => $cita["horaCita"],

                "nombreMedico" => $cita["nombreMedico"],

                "numeroDepartamento" => (int) $cita["numeroDepartamento"],

                "pendiente" => (bool) $cita["pendiente"]

            ]

        ];

    }

}

?>

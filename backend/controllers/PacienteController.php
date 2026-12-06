<?php

require_once __DIR__ . "/../factories/RepositoryFactory.php";
require_once __DIR__ . "/../interfaces/PacienteRepositoryInterface.php";
require_once __DIR__ . "/../interfaces/MedicoRepositoryInterface.php";

class PacienteController {

    /*
     * ----------------------------------------------------------
     * EL CONTROLADOR DEPENDE DE LAS INTERFACES, NO DE LAS
     * CLASES CONCRETAS (INVERSION DE DEPENDENCIAS)
     * ----------------------------------------------------------
     */

    private PacienteRepositoryInterface $pacienteRepository;

    private MedicoRepositoryInterface $medicoRepository;


    /*
     * ----------------------------------------------------------
     * VALORES PERMITIDOS
     * ----------------------------------------------------------
     */

    public const SEXOS = [

        "m" => "Masculino",

        "f" => "Femenino"

    ];

    public const ESTADOS_CIVILES = [

        "Soltero(a)",

        "Casado(a)",

        "Divorciado(a)",

        "Viudo(a)",

        "Unión libre"

    ];


    /*
     * ==========================================================
     * CONSTRUCTOR
     * ==========================================================
     */

    public function __construct(
        ?PacienteRepositoryInterface $pacienteRepository = null,
        ?MedicoRepositoryInterface $medicoRepository = null
    ) {

        $this->pacienteRepository = $pacienteRepository
            ?? RepositoryFactory::crearPacienteRepository();

        $this->medicoRepository = $medicoRepository
            ?? RepositoryFactory::crearMedicoRepository();

    }


    /*
     * ==========================================================
     * REGISTRAR PACIENTE
     * ==========================================================
     */

    public function registrarPaciente($datos) {

        /*
         * ------------------------------------------------------
         * VALIDAR Y LIMPIAR LOS DATOS DEL PACIENTE
         * ------------------------------------------------------
         */

        $validacion = $this->validarDatosPaciente($datos);

        if ($validacion["exito"] === false) {

            return $validacion;

        }

        $datosPaciente = $validacion["datos"];


        /*
         * ------------------------------------------------------
         * EJECUTAR REGISTRO MEDIANTE EL REPOSITORIO
         * ------------------------------------------------------
         */

        try {

            $idPaciente = $this->pacienteRepository->registrar($datosPaciente);

            return [

                "exito" => true,

                "mensaje" => "El paciente se registro correctamente.",

                "idPaciente" => $idPaciente

            ];

        } catch (PDOException $error) {

            return [

                "exito" => false,

                "mensaje" => "Ocurrio un error al registrar el paciente."

            ];

        }

    }


    /*
     * ==========================================================
     * CONSULTAR TODOS LOS PACIENTES
     * ==========================================================
     */

    public function obtenerPacientes() {

        try {

            return $this->pacienteRepository->obtenerTodos();

        } catch (PDOException $error) {

            return [];

        }

    }


    /*
     * ==========================================================
     * BUSCAR PACIENTES
     * ==========================================================
     */

    public function buscarPacientes($termino) {

        try {

            return $this->pacienteRepository->buscar($termino);

        } catch (PDOException $error) {

            return [];

        }

    }


    /*
     * ==========================================================
     * CONSULTAR UN PACIENTE POR SU ID
     * ==========================================================
     */

    public function obtenerPacientePorId($id) {

        if (filter_var($id, FILTER_VALIDATE_INT) === false || (int) $id <= 0) {

            return null;

        }

        try {

            $paciente = $this->pacienteRepository->obtenerPorId((int) $id);

            return $paciente !== false ? $paciente : null;

        } catch (PDOException $error) {

            return null;

        }

    }


    /*
     * ==========================================================
     * CONSULTAR MEDICOS PARA EL SELECT DEL FORMULARIO
     * ==========================================================
     */

    public function obtenerMedicosDisponibles() {

        try {

            return $this->medicoRepository->obtenerTodos();

        } catch (PDOException $error) {

            return [];

        }

    }


    /*
     * ==========================================================
     * ACTUALIZAR PACIENTE
     * ==========================================================
     */

    public function actualizarPaciente($id, $datos) {

        /*
         * ------------------------------------------------------
         * VALIDAR EL ID DEL PACIENTE
         * ------------------------------------------------------
         */

        if (filter_var($id, FILTER_VALIDATE_INT) === false || (int) $id <= 0) {

            return [
                "exito" => false,
                "mensaje" => "El identificador del paciente no es valido."
            ];

        }

        $id = (int) $id;


        /*
         * ------------------------------------------------------
         * VALIDAR Y LIMPIAR LOS DATOS DEL PACIENTE
         * (MISMAS REGLAS QUE EN EL REGISTRO)
         * ------------------------------------------------------
         */

        $validacion = $this->validarDatosPaciente($datos);

        if ($validacion["exito"] === false) {

            return $validacion;

        }

        $datosPaciente = $validacion["datos"];


        /*
         * ------------------------------------------------------
         * EJECUTAR ACTUALIZACION MEDIANTE EL REPOSITORIO
         * ------------------------------------------------------
         */

        try {

     

            if ($this->pacienteRepository->obtenerPorId($id) === false) {

                return [
                    "exito" => false,
                    "mensaje" => "El paciente que intenta modificar no existe."
                ];

            }

            $this->pacienteRepository->actualizar($id, $datosPaciente);

            return [

                "exito" => true,

                "mensaje" => "El paciente se modifico correctamente.",

                "idPaciente" => $id

            ];

        } catch (PDOException $error) {

        

            if ($error->getCode() === "23000") {

                return [
                    "exito" => false,
                    "mensaje" => "No se pudo cambiar el medico: alguna cita del paciente choca con otra cita del nuevo medico."
                ];

            }

            return [

                "exito" => false,

                "mensaje" => "Ocurrio un error al modificar el paciente."

            ];

        }

    }


    /*
     * ==========================================================
     * ELIMINAR PACIENTE
     * ==========================================================
     */

    public function eliminarPaciente($id) {

        /*
         * ------------------------------------------------------
         * VALIDAR EL ID DEL PACIENTE
         * ------------------------------------------------------
         */

        if (filter_var($id, FILTER_VALIDATE_INT) === false || (int) $id <= 0) {

            return [
                "exito" => false,
                "mensaje" => "El identificador del paciente no es valido."
            ];

        }

        $id = (int) $id;


        /*
         * ------------------------------------------------------
         * EJECUTAR ELIMINACION MEDIANTE EL REPOSITORIO
         * ------------------------------------------------------
         */

        try {

            $filasEliminadas = $this->pacienteRepository->eliminar($id);

            if ($filasEliminadas === 0) {

                return [
                    "exito" => false,
                    "mensaje" => "El paciente que intenta eliminar no existe."
                ];

            }

            return [

                "exito" => true,

                "mensaje" => "El paciente se elimino correctamente.",

                "idPaciente" => $id

            ];

        } catch (PDOException $error) {

            return [

                "exito" => false,

                "mensaje" => "Ocurrio un error al eliminar el paciente."

            ];

        }

    }


    /*
     * ==========================================================
     * VALIDAR DATOS DEL PACIENTE
     * ==========================================================
     */

    private function validarDatosPaciente($datos) {

        /*
         * ------------------------------------------------------
         * VERIFICAR QUE LOS DATOS SEAN UN ARREGLO
         * ------------------------------------------------------
         */

        if (!is_array($datos)) {

            return [
                "exito" => false,
                "mensaje" => "Los datos recibidos no son validos."
            ];

        }


        /*
         * ------------------------------------------------------
         * OBTENER LOS DATOS DEL PACIENTE
         * ------------------------------------------------------
         */

        $nombre = trim($datos["nombre"] ?? "");

        $primerApellido = trim($datos["primerApellido"] ?? "");

        $segundoApellido = trim($datos["segundoApellido"] ?? "");

        $telefono = trim($datos["telefono"] ?? "");

        $fechaNacimiento = trim($datos["fechaNacimiento"] ?? "");

        $sexo = trim($datos["sexo"] ?? "");

        $estadoCivil = trim($datos["estadoCivil"] ?? "");

        $idMedico = $datos["idMedico"] ?? "";


        /*
         * ------------------------------------------------------
         * VALIDAR CAMPOS OBLIGATORIOS
         * (ESTADO CIVIL ES OPCIONAL)
         * ------------------------------------------------------
         */

        if (
            $nombre === "" ||
            $primerApellido === "" ||
            $segundoApellido === "" ||
            $telefono === "" ||
            $fechaNacimiento === "" ||
            $sexo === "" ||
            $idMedico === ""
        ) {

            return [
                "exito" => false,
                "mensaje" => "Todos los campos son obligatorios, excepto el estado civil."
            ];

        }


        /*
         * ------------------------------------------------------
         * VALIDAR LONGITUD DE CAMPOS DE TEXTO
         * ------------------------------------------------------
         */

        if (
            mb_strlen($nombre) > 45 ||
            mb_strlen($primerApellido) > 45 ||
            mb_strlen($segundoApellido) > 45 ||
            mb_strlen($estadoCivil) > 45
        ) {

            return [
                "exito" => false,
                "mensaje" => "Los campos de texto no deben superar los 45 caracteres."
            ];

        }


        /*
         * ------------------------------------------------------
         * VALIDAR TELEFONO
         * ------------------------------------------------------
         */

        if (!preg_match("/^[0-9]{10}$/", $telefono)) {

            return [
                "exito" => false,
                "mensaje" => "El telefono debe contener exactamente 10 digitos."
            ];

        }


        /*
         * ------------------------------------------------------
         * VALIDAR FECHA DE NACIMIENTO (AAAA-MM-DD, NO FUTURA)
         * ------------------------------------------------------
         */

        $fecha = DateTime::createFromFormat("!Y-m-d", $fechaNacimiento);

        if ($fecha === false || $fecha->format("Y-m-d") !== $fechaNacimiento) {

            return [
                "exito" => false,
                "mensaje" => "La fecha de nacimiento no es valida."
            ];

        }

        if ($fecha > new DateTime("today") || (int) $fecha->format("Y") < 1900) {

            return [
                "exito" => false,
                "mensaje" => "La fecha de nacimiento no puede ser futura ni anterior a 1900."
            ];

        }


        /*
         * ------------------------------------------------------
         * VALIDAR SEXO
         * ------------------------------------------------------
         */

        if (!array_key_exists($sexo, self::SEXOS)) {

            return [
                "exito" => false,
                "mensaje" => "El sexo debe ser masculino o femenino."
            ];

        }


        /*
         * ------------------------------------------------------
         * VALIDAR MEDICO ASIGNADO
         * ------------------------------------------------------
         */

        if (filter_var($idMedico, FILTER_VALIDATE_INT) === false || (int) $idMedico <= 0) {

            return [
                "exito" => false,
                "mensaje" => "Debe seleccionar un medico valido."
            ];

        }

        try {

            if ($this->medicoRepository->obtenerPorId((int) $idMedico) === false) {

                return [
                    "exito" => false,
                    "mensaje" => "El medico seleccionado no existe."
                ];

            }

        } catch (PDOException $error) {

            return [
                "exito" => false,
                "mensaje" => "No fue posible verificar el medico seleccionado."
            ];

        }


        /*
         * ------------------------------------------------------
         * ORGANIZAR LOS DATOS DEL PACIENTE
         * ------------------------------------------------------
         */

        return [

            "exito" => true,

            "datos" => [

                "nombre" => $nombre,

                "primerApellido" => $primerApellido,

                "segundoApellido" => $segundoApellido,

                "telefono" => $telefono,

                "fechaNacimiento" => $fechaNacimiento,

                "sexo" => $sexo,

                "estadoCivil" => $estadoCivil === "" ? null : $estadoCivil,

                "idMedico" => (int) $idMedico

            ]

        ];

    }

}

?>

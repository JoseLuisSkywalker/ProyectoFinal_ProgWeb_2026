<?php

require_once __DIR__ . "/../factories/RepositoryFactory.php";
require_once __DIR__ . "/../interfaces/PacienteRepositoryInterface.php";
require_once __DIR__ . "/../interfaces/MedicoRepositoryInterface.php";
require_once __DIR__ . "/../validadores/ValidadorCampos.php";
require_once __DIR__ . "/../validadores/ManejadorErroresBD.php";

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

    public const ANIO_NACIMIENTO_MIN = 1900;

    public const LONGITUD_BUSQUEDA = 100;


    /*
     * ----------------------------------------------------------
     * CODIGOS DE MYSQL CUANDO EL CAMBIO DE MEDICO CHOCA CON
     * LAS CITAS (ON UPDATE CASCADE + UNIQUE fecha/hora/medico)
     * ----------------------------------------------------------
     */

    private const CODIGOS_CHOQUE_CITAS = [1062, 1557, 1761, 1762];


    /*
     * ==========================================================
     * CONSTRUCTOR
     * ==========================================================
     * Si no se reciben los repositorios, se solicitan a la
     * fabrica.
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

            if ($this->pacienteRepository->existeDuplicado($datosPaciente)) {

                return $this->respuestaDuplicado();

            }

            $idPaciente = $this->pacienteRepository->registrar($datosPaciente);

            return [

                "exito" => true,

                "mensaje" => "El paciente se registró correctamente.",

                "idPaciente" => $idPaciente

            ];

        } catch (PDOException $error) {

            return ValidadorCampos::error(
                ManejadorErroresBD::mensaje(
                    $error,
                    "Ocurrió un error al registrar el paciente.",
                    [1452 => "El médico seleccionado ya no existe. Actualice la página y seleccione otro."]
                )
            );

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

            throw ManejadorErroresBD::excepcionConsulta(
                $error,
                "Ocurrió un error al consultar los pacientes."
            );

        }

    }


    /*
     * ==========================================================
     * BUSCAR PACIENTES
     * ==========================================================
     */

    public function buscarPacientes($termino) {

        $termino = is_scalar($termino) ? trim((string) $termino) : "";

        $termino = mb_substr($termino, 0, self::LONGITUD_BUSQUEDA, "UTF-8");

        if ($termino === "") {

            return $this->obtenerPacientes();

        }

        try {

            return $this->pacienteRepository->buscar($termino);

        } catch (PDOException $error) {

            throw ManejadorErroresBD::excepcionConsulta(
                $error,
                "Ocurrió un error al buscar pacientes."
            );

        }

    }


    /*
     * ==========================================================
     * CONSULTAR UN PACIENTE POR SU ID
     * ==========================================================
     * Devuelve el arreglo del paciente o null si no existe.
     * Si la base de datos falla lanza RuntimeException.
     */

    public function obtenerPacientePorId($id) {

        if (!ValidadorCampos::esId($id)) {

            return null;

        }

        try {

            $paciente = $this->pacienteRepository->obtenerPorId((int) $id);

            return $paciente !== false ? $paciente : null;

        } catch (PDOException $error) {

            throw ManejadorErroresBD::excepcionConsulta(
                $error,
                "Ocurrió un error al consultar el paciente."
            );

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

            throw ManejadorErroresBD::excepcionConsulta(
                $error,
                "Ocurrió un error al consultar los médicos disponibles."
            );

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

        if (!ValidadorCampos::esId($id)) {

            return ValidadorCampos::error("El identificador del paciente no es válido.");

        }

        $id = (int) $id;


        /*
         * ------------------------------------------------------
         * VERSION QUE EL USUARIO TENIA AL ABRIR EL FORMULARIO
         * (BLOQUEO OPTIMISTA CONTRA RACE CONDITION)
         * ------------------------------------------------------
         */

        $version = is_array($datos) ? ($datos["version"] ?? "") : "";

        if (!ValidadorCampos::esId($version)) {

            return ValidadorCampos::error("No se pudo verificar la versión del paciente. Recargue la página e intente de nuevo.");

        }

        $version = (int) $version;


        try {

            /*
             * --------------------------------------------------
             * VERIFICAR QUE EL PACIENTE EXISTA
             * --------------------------------------------------
             * Se revisa antes porque UPDATE devuelve 0 filas
             * tambien cuando no hubo cambios.
             */

            $pacienteActual = $this->pacienteRepository->obtenerPorId($id);

            if ($pacienteActual === false) {

                return ValidadorCampos::error(
                    "El paciente que intenta modificar ya no existe. Es posible que haya sido eliminado."
                );

            }


            /*
             * --------------------------------------------------
             * VALIDAR Y LIMPIAR LOS DATOS DEL PACIENTE
             * (MISMAS REGLAS QUE EN EL REGISTRO)
             * --------------------------------------------------
             */

            $validacion = $this->validarDatosPaciente($datos, $pacienteActual);

            if ($validacion["exito"] === false) {

                return $validacion;

            }

            $datosPaciente = $validacion["datos"];

            if ($this->pacienteRepository->existeDuplicado($datosPaciente, $id)) {

                return $this->respuestaDuplicado();

            }

            /*
             * --------------------------------------------------
             * SI NO SE ACTUALIZO NINGUNA FILA, OTRO USUARIO LO
             * MODIFICO (O ELIMINO) MIENTRAS SE EDITABA
             * --------------------------------------------------
             */

            if ($this->pacienteRepository->actualizar($id, $datosPaciente, $version) === 0) {

                return [

                    "exito" => false,

                    "conflicto" => true,

                    "mensaje" => "Otro usuario modificó este registro mientras usted lo editaba. Se cargaron los datos más recientes: revíselos y guarde de nuevo."

                ];

            }

            return [

                "exito" => true,

                "mensaje" => "El paciente se modificó correctamente.",

                "idPaciente" => $id

            ];

        } catch (PDOException $error) {

            /*
             * Al cambiar de medico, sus citas se actualizan en
             * cascada. Si el nuevo medico ya tiene una cita en
             * la misma fecha y hora, MySQL rechaza el cambio.
             */

            $mensajes = [
                1452 => "El médico seleccionado ya no existe. Actualice la página y seleccione otro."
            ];

            foreach (self::CODIGOS_CHOQUE_CITAS as $codigo) {

                $mensajes[$codigo] = "No se pudo cambiar el médico: alguna cita del paciente coincide en fecha y hora con otra cita del nuevo médico. Reprograme o elimine esa cita primero.";

            }

            return ValidadorCampos::error(
                ManejadorErroresBD::mensaje($error, "Ocurrió un error al modificar el paciente.", $mensajes)
            );

        }

    }


    /*
     * ==========================================================
     * ELIMINAR PACIENTE
     * ==========================================================
     * Nota: por la llave foranea con ON DELETE CASCADE, al
     * eliminar un paciente tambien se eliminan sus citas.
     */

    public function eliminarPaciente($id) {

        /*
         * ------------------------------------------------------
         * VALIDAR EL ID DEL PACIENTE
         * ------------------------------------------------------
         */

        if (!ValidadorCampos::esId($id)) {

            return ValidadorCampos::error("El identificador del paciente no es válido.");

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

                return ValidadorCampos::error(
                    "El paciente que intenta eliminar no existe o ya fue eliminado."
                );

            }

            return [

                "exito" => true,

                "mensaje" => "El paciente se eliminó correctamente, junto con sus citas.",

                "idPaciente" => $id

            ];

        } catch (PDOException $error) {

            return ValidadorCampos::error(
                ManejadorErroresBD::mensaje($error, "Ocurrió un error al eliminar el paciente.")
            );

        }

    }


    /*
     * ==========================================================
     * RESPUESTA CUANDO EL PACIENTE YA ESTA REGISTRADO
     * ==========================================================
     */

    private function respuestaDuplicado() {

        return ValidadorCampos::error(
            "Ya existe un paciente registrado con el mismo nombre completo y fecha de nacimiento."
        );

    }


    /*
     * ==========================================================
     * VALIDAR DATOS DEL PACIENTE
     * ==========================================================
     * Reglas compartidas por el registro y la modificacion.
     * $pacienteActual solo se recibe al modificar: permite
     * conservar un estado civil antiguo que ya no este en la
     * lista.
     * Devuelve ["exito" => false, "mensaje" => ...] si hay un
     * error, o ["exito" => true, "datos" => [...]] si todo es
     * correcto.
     */

    private function validarDatosPaciente($datos, $pacienteActual = null) {

        /*
         * ------------------------------------------------------
         * VERIFICAR QUE LOS DATOS SEAN UN ARREGLO
         * ------------------------------------------------------
         */

        if (!is_array($datos)) {

            return ValidadorCampos::error("Los datos recibidos no son válidos.");

        }


        /*
         * ------------------------------------------------------
         * OBTENER LOS DATOS DEL PACIENTE
         * ------------------------------------------------------
         */

        $campos = [

            "nombre" => "nombre",

            "primerApellido" => "primer apellido",

            "segundoApellido" => "segundo apellido",

            "telefono" => "teléfono",

            "fechaNacimiento" => "fecha de nacimiento",

            "sexo" => "sexo",

            "estadoCivil" => "estado civil",

            "idMedico" => "médico asignado"

        ];

        $valores = [];

        foreach ($campos as $clave => $etiqueta) {

            $valor = ValidadorCampos::texto($datos, $clave);

            if ($valor === null) {

                return ValidadorCampos::error("El campo $etiqueta no es válido.");

            }

            $valores[$clave] = $valor;

        }


        /*
         * ------------------------------------------------------
         * VALIDAR CAMPOS OBLIGATORIOS
         * (ESTADO CIVIL ES OPCIONAL)
         * ------------------------------------------------------
         */

        $faltantes = [];

        foreach ($campos as $clave => $etiqueta) {

            if ($clave !== "estadoCivil" && $valores[$clave] === "") {

                $faltantes[] = $etiqueta;

            }

        }

        if (count($faltantes) > 0) {

            return ValidadorCampos::error(
                count($faltantes) === count($campos) - 1
                    ? "Todos los campos son obligatorios, excepto el estado civil."
                    : "Faltan campos obligatorios: " . implode(", ", $faltantes) . "."
            );

        }


        /*
         * ------------------------------------------------------
         * VALIDAR NOMBRE Y APELLIDOS
         * ------------------------------------------------------
         */

        foreach (["nombre", "primerApellido", "segundoApellido"] as $clave) {

            if (!ValidadorCampos::longitudValida($valores[$clave])) {

                return ValidadorCampos::error(
                    "El " . $campos[$clave] . " no debe superar los " . ValidadorCampos::LONGITUD_TEXTO . " caracteres."
                );

            }

            if (!ValidadorCampos::esNombre($valores[$clave])) {

                return ValidadorCampos::error(
                    "El " . $campos[$clave] . " solo puede contener letras (con o sin acentos) y espacios."
                );

            }

        }


        /*
         * ------------------------------------------------------
         * VALIDAR TELEFONO
         * ------------------------------------------------------
         */

        if (!ValidadorCampos::esTelefono($valores["telefono"])) {

            return ValidadorCampos::error(
                "El teléfono debe contener exactamente 10 dígitos, sin espacios ni guiones."
            );

        }


        /*
         * ------------------------------------------------------
         * VALIDAR FECHA DE NACIMIENTO (AAAA-MM-DD, NO FUTURA)
         * ------------------------------------------------------
         */

        $fecha = ValidadorCampos::fecha($valores["fechaNacimiento"]);

        if ($fecha === null) {

            return ValidadorCampos::error(
                "La fecha de nacimiento no es válida. Use una fecha existente con formato AAAA-MM-DD."
            );

        }

        if ($fecha > new DateTime("today")) {

            return ValidadorCampos::error("La fecha de nacimiento no puede ser futura.");

        }

        if ((int) $fecha->format("Y") < self::ANIO_NACIMIENTO_MIN) {

            return ValidadorCampos::error(
                "La fecha de nacimiento no puede ser anterior a " . self::ANIO_NACIMIENTO_MIN . "."
            );

        }


        /*
         * ------------------------------------------------------
         * VALIDAR SEXO (ENUM 'm', 'f')
         * ------------------------------------------------------
         */

        $sexo = mb_strtolower($valores["sexo"], "UTF-8");

        if (!array_key_exists($sexo, self::SEXOS)) {

            return ValidadorCampos::error("El sexo debe ser masculino o femenino.");

        }


        /*
         * ------------------------------------------------------
         * VALIDAR ESTADO CIVIL (OPCIONAL)
         * ------------------------------------------------------
         * Debe ser uno de la lista. Al modificar, tambien se
         * acepta el valor que el paciente ya tenia guardado.
         */

        $estadoCivil = $valores["estadoCivil"];

        $estadoCivilGuardado = $pacienteActual["estadoCivil"] ?? null;

        if (
            $estadoCivil !== "" &&
            !in_array($estadoCivil, self::ESTADOS_CIVILES, true) &&
            $estadoCivil !== $estadoCivilGuardado
        ) {

            return ValidadorCampos::error("El estado civil seleccionado no es válido.");

        }

        if (!ValidadorCampos::longitudValida($estadoCivil)) {

            return ValidadorCampos::error(
                "El estado civil no debe superar los " . ValidadorCampos::LONGITUD_TEXTO . " caracteres."
            );

        }


        /*
         * ------------------------------------------------------
         * VALIDAR MEDICO ASIGNADO
         * ------------------------------------------------------
         */

        if (!ValidadorCampos::esId($valores["idMedico"])) {

            return ValidadorCampos::error("Debe seleccionar un médico válido.");

        }

        try {

            if ($this->medicoRepository->obtenerPorId((int) $valores["idMedico"]) === false) {

                return ValidadorCampos::error(
                    "El médico seleccionado ya no existe. Actualice la página y seleccione otro."
                );

            }

        } catch (PDOException $error) {

            return ValidadorCampos::error(
                ManejadorErroresBD::mensaje($error, "No fue posible verificar el médico seleccionado.")
            );

        }


        /*
         * ------------------------------------------------------
         * ORGANIZAR LOS DATOS DEL PACIENTE
         * ------------------------------------------------------
         */

        return [

            "exito" => true,

            "datos" => [

                "nombre" => $valores["nombre"],

                "primerApellido" => $valores["primerApellido"],

                "segundoApellido" => $valores["segundoApellido"],

                "telefono" => $valores["telefono"],

                "fechaNacimiento" => $valores["fechaNacimiento"],

                "sexo" => $sexo,

                "estadoCivil" => $estadoCivil === "" ? null : $estadoCivil,

                "idMedico" => (int) $valores["idMedico"]

            ]

        ];

    }

}

?>

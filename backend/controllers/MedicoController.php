<?php

require_once __DIR__ . "/../factories/RepositoryFactory.php";
require_once __DIR__ . "/../interfaces/MedicoRepositoryInterface.php";
require_once __DIR__ . "/../validadores/ValidadorCampos.php";
require_once __DIR__ . "/../validadores/ManejadorErroresBD.php";

class MedicoController {

    /*
     * ----------------------------------------------------------
     * EL CONTROLADOR DEPENDE DE LA INTERFAZ, NO DE LA CLASE
     * CONCRETA (INVERSION DE DEPENDENCIAS)
     * ----------------------------------------------------------
     */

    private MedicoRepositoryInterface $medicoRepository;


    /*
     * ----------------------------------------------------------
     * VALORES PERMITIDOS
     * ----------------------------------------------------------
     */

    public const NUMERO_DEPARTAMENTO_MIN = 1;

    public const NUMERO_DEPARTAMENTO_MAX = 17;

    public const NUMERO_DOMICILIO_MAX = 99999;

    public const LONGITUD_BUSQUEDA = 100;


    /*
     * ==========================================================
     * CONSTRUCTOR
     * ==========================================================
     */

    public function __construct(?MedicoRepositoryInterface $medicoRepository = null) {

        $this->medicoRepository = $medicoRepository
            ?? RepositoryFactory::crearMedicoRepository();

    }


    /*
     * ==========================================================
     * REGISTRAR MEDICO
     * ==========================================================
     */

    public function registrarMedico($datos) {

        /*
         * ------------------------------------------------------
         * VALIDAR Y LIMPIAR LOS DATOS DEL MEDICO
         * ------------------------------------------------------
         */

        $validacion = $this->validarDatosMedico($datos);

        if ($validacion["exito"] === false) {

            return $validacion;

        }

        $datosMedico = $validacion["datos"];


        /*
         * ------------------------------------------------------
         * EJECUTAR REGISTRO MEDIANTE EL REPOSITORIO
         * ------------------------------------------------------
         */

        try {

            if ($this->medicoRepository->existeDuplicado($datosMedico)) {

                return $this->respuestaDuplicado();

            }

            $idMedico = $this->medicoRepository->registrar($datosMedico);

            return [

                "exito" => true,

                "mensaje" => "El médico se registró correctamente.",

                "idMedico" => $idMedico

            ];

        } catch (PDOException $error) {

            return ValidadorCampos::error(
                ManejadorErroresBD::mensaje($error, "Ocurrió un error al registrar el médico.")
            );

        }

    }


    /*
     * ==========================================================
     * CONSULTAR TODOS LOS MEDICOS
     * ==========================================================
     */

    public function obtenerMedicos() {

        try {

            return $this->medicoRepository->obtenerTodos();

        } catch (PDOException $error) {

            throw ManejadorErroresBD::excepcionConsulta(
                $error,
                "Ocurrió un error al consultar los médicos."
            );

        }

    }


    /*
     * ==========================================================
     * BUSCAR MEDICOS
     * ==========================================================
     */

    public function buscarMedicos($termino) {

        $termino = is_scalar($termino) ? trim((string) $termino) : "";

        $termino = mb_substr($termino, 0, self::LONGITUD_BUSQUEDA, "UTF-8");

        if ($termino === "") {

            return $this->obtenerMedicos();

        }

        try {

            return $this->medicoRepository->buscar($termino);

        } catch (PDOException $error) {

            throw ManejadorErroresBD::excepcionConsulta(
                $error,
                "Ocurrió un error al buscar médicos."
            );

        }

    }


    /*
     * ==========================================================
     * CONSULTAR UN MEDICO POR SU ID
     * ==========================================================
     */

    public function obtenerMedicoPorId($id) {

        if (!ValidadorCampos::esId($id)) {

            return null;

        }

        try {

            $medico = $this->medicoRepository->obtenerPorId((int) $id);

            return $medico !== false ? $medico : null;

        } catch (PDOException $error) {

            throw ManejadorErroresBD::excepcionConsulta(
                $error,
                "Ocurrió un error al consultar el médico."
            );

        }

    }


    /*
     * ==========================================================
     * ACTUALIZAR MEDICO
     * ==========================================================
     */

    public function actualizarMedico($id, $datos) {

        /*
         * ------------------------------------------------------
         * VALIDAR EL ID DEL MEDICO
         * ------------------------------------------------------
         */

        if (!ValidadorCampos::esId($id)) {

            return ValidadorCampos::error("El identificador del médico no es válido.");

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

            return ValidadorCampos::error("No se pudo verificar la versión del médico. Recargue la página e intente de nuevo.");

        }

        $version = (int) $version;


        /*
         * ------------------------------------------------------
         * VALIDAR Y LIMPIAR LOS DATOS DEL MEDICO
         * (MISMAS REGLAS QUE EN EL REGISTRO)
         * ------------------------------------------------------
         */

        $validacion = $this->validarDatosMedico($datos);

        if ($validacion["exito"] === false) {

            return $validacion;

        }

        $datosMedico = $validacion["datos"];


        /*
         * ------------------------------------------------------
         * EJECUTAR ACTUALIZACION MEDIANTE EL REPOSITORIO
         * ------------------------------------------------------
         */

        try {
            

            if ($this->medicoRepository->obtenerPorId($id) === false) {

                return ValidadorCampos::error(
                    "El médico que intenta modificar ya no existe. Es posible que haya sido eliminado."
                );

            }

            if ($this->medicoRepository->existeDuplicado($datosMedico, $id)) {

                return $this->respuestaDuplicado();

            }

            /*
             * --------------------------------------------------
             * SI NO SE ACTUALIZO NINGUNA FILA, OTRO USUARIO LO
             * MODIFICO (O ELIMINO) MIENTRAS SE EDITABA
             * --------------------------------------------------
             */

            if ($this->medicoRepository->actualizar($id, $datosMedico, $version) === 0) {

                return [

                    "exito" => false,

                    "conflicto" => true,

                    "mensaje" => "Otro usuario modificó este registro mientras usted lo editaba. Se cargaron los datos más recientes: revíselos y guarde de nuevo."

                ];

            }

            return [

                "exito" => true,

                "mensaje" => "El médico se modificó correctamente.",

                "idMedico" => $id

            ];

        } catch (PDOException $error) {

            return ValidadorCampos::error(
                ManejadorErroresBD::mensaje($error, "Ocurrió un error al modificar el médico.")
            );

        }

    }


    /*
     * ==========================================================
     * ELIMINAR MEDICO
     * ==========================================================
     */

    public function eliminarMedico($id) {

        /*
         * ------------------------------------------------------
         * VALIDAR EL ID DEL MEDICO
         * ------------------------------------------------------
         */

        if (!ValidadorCampos::esId($id)) {

            return ValidadorCampos::error("El identificador del médico no es válido.");

        }

        $id = (int) $id;


        /*
         * ------------------------------------------------------
         * EJECUTAR ELIMINACION MEDIANTE EL REPOSITORIO
         * ------------------------------------------------------
         */

        try {

            $filasEliminadas = $this->medicoRepository->eliminar($id);

            if ($filasEliminadas === 0) {

                return ValidadorCampos::error(
                    "El médico que intenta eliminar no existe o ya fue eliminado."
                );

            }

            return [

                "exito" => true,

                "mensaje" => "El médico se eliminó correctamente, junto con sus pacientes y citas asociadas.",

                "idMedico" => $id

            ];

        } catch (PDOException $error) {

            return ValidadorCampos::error(
                ManejadorErroresBD::mensaje($error, "Ocurrió un error al eliminar el médico.")
            );

        }

    }


    /*
     * ==========================================================
     * RESPUESTA CUANDO EL MEDICO YA ESTA REGISTRADO
     * ==========================================================
     */

    private function respuestaDuplicado() {

        return ValidadorCampos::error(
            "Ya existe un médico registrado con el mismo nombre completo y teléfono."
        );

    }


    /*
     * ==========================================================
     * VALIDAR DATOS DEL MEDICO
     * ==========================================================
     */

    private function validarDatosMedico($datos) {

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
         * OBTENER LOS DATOS DEL MEDICO
         * ------------------------------------------------------
         */

        $campos = [

            "nombre" => "nombre",

            "primerApellido" => "primer apellido",

            "segundoApellido" => "segundo apellido",

            "numeroDepartamento" => "número de departamento",

            "ciudad" => "ciudad",

            "calle" => "calle",

            "numeroDomicilio" => "número de domicilio",

            "telefono" => "teléfono"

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
         * ------------------------------------------------------
         */

        $faltantes = [];

        foreach ($campos as $clave => $etiqueta) {

            if ($valores[$clave] === "") {

                $faltantes[] = $etiqueta;

            }

        }

        if (count($faltantes) > 0) {

            return ValidadorCampos::error(
                count($faltantes) === count($campos)
                    ? "Todos los campos son obligatorios."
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
         * VALIDAR NUMERO DE DEPARTAMENTO
         * ------------------------------------------------------
         */

        if (!ValidadorCampos::esEnteroEnRango(
            $valores["numeroDepartamento"],
            self::NUMERO_DEPARTAMENTO_MIN,
            self::NUMERO_DEPARTAMENTO_MAX
        )) {

            return ValidadorCampos::error(
                "El número de departamento debe estar entre "
                . self::NUMERO_DEPARTAMENTO_MIN . " y " . self::NUMERO_DEPARTAMENTO_MAX . "."
            );

        }


        /*
         * ------------------------------------------------------
         * VALIDAR CIUDAD Y CALLE
         * ------------------------------------------------------
         */

        if (!ValidadorCampos::longitudValida($valores["ciudad"])) {

            return ValidadorCampos::error(
                "La ciudad no debe superar los " . ValidadorCampos::LONGITUD_TEXTO . " caracteres."
            );

        }

        if (!ValidadorCampos::esCiudad($valores["ciudad"])) {

            return ValidadorCampos::error("La ciudad solo puede contener letras, espacios y puntos.");

        }

        if (!ValidadorCampos::longitudValida($valores["calle"])) {

            return ValidadorCampos::error(
                "La calle no debe superar los " . ValidadorCampos::LONGITUD_TEXTO . " caracteres."
            );

        }

        if (!ValidadorCampos::esCalle($valores["calle"])) {

            return ValidadorCampos::error(
                "La calle debe contener letras y solo puede incluir números, espacios y los símbolos . , # -"
            );

        }


        /*
         * ------------------------------------------------------
         * VALIDAR NUMERO DEL DOMICILIO
         * ------------------------------------------------------
         */

        if (!ValidadorCampos::esEnteroEnRango($valores["numeroDomicilio"], 1, self::NUMERO_DOMICILIO_MAX)) {

            return ValidadorCampos::error(
                "El número de domicilio debe ser un número entero entre 1 y " . self::NUMERO_DOMICILIO_MAX . "."
            );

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
         * ORGANIZAR LOS DATOS DEL MEDICO
         * ------------------------------------------------------
         */

        return [

            "exito" => true,

            "datos" => [

                "nombre" => $valores["nombre"],

                "primerApellido" => $valores["primerApellido"],

                "segundoApellido" => $valores["segundoApellido"],

                "numeroDepartamento" => (int) $valores["numeroDepartamento"],

                "ciudad" => $valores["ciudad"],

                "calle" => $valores["calle"],

                "numeroDomicilio" => (int) $valores["numeroDomicilio"],

                "telefono" => $valores["telefono"]

            ]

        ];

    }

}

?>

<?php

require_once __DIR__ . "/../factories/RepositoryFactory.php";
require_once __DIR__ . "/../interfaces/UsuarioRepositoryInterface.php";
require_once __DIR__ . "/../interfaces/MedicoRepositoryInterface.php";
require_once __DIR__ . "/../config/ConfigSeguridad.php";
require_once __DIR__ . "/../config/Rutas.php";
require_once __DIR__ . "/../seguridad/TokenJWT.php";

class AuthController {

    /*
     * ----------------------------------------------------------
     * DEPENDE DE LA INTERFAZ (INVERSION DE DEPENDENCIAS)
     * ----------------------------------------------------------
     */

    private UsuarioRepositoryInterface $usuarioRepository;

    private MedicoRepositoryInterface $medicoRepository;

    private const MENSAJE_CREDENCIALES = "Usuario o contraseña incorrectos.";


    /*
     * ==========================================================
     * CONSTRUCTOR
     * ==========================================================
     */

    public function __construct(
        ?UsuarioRepositoryInterface $usuarioRepository = null,
        ?MedicoRepositoryInterface $medicoRepository = null
    ) {

        $this->usuarioRepository = $usuarioRepository
            ?? RepositoryFactory::crearUsuarioRepository();

        $this->medicoRepository = $medicoRepository
            ?? RepositoryFactory::crearMedicoRepository();

    }


    /*
     * ==========================================================
     * INICIAR SESION
     * ==========================================================
     * Devuelve:
     *   exito, mensaje, y si es correcto: token, rol, redireccion
     */

    public function iniciarSesion($usuario, $password) {

        /*
         * ------------------------------------------------------
         * VALIDAR FORMATO (ANTES DE TOCAR LA BD)
         * ------------------------------------------------------
         * Usuario: "admin" o un idMedico (solo dígitos).
         */

        $usuario = is_string($usuario) ? trim($usuario) : "";

        $password = is_string($password) ? $password : "";

        if ($usuario === "" || $password === "") {

            return $this->error("Ingrese su usuario y contraseña.");

        }

        if (!preg_match('/^(admin|[1-9][0-9]{0,9})$/', $usuario)
            || strlen($password) > ConfigSeguridad::PASSWORD_MAX) {

            return $this->error(self::MENSAJE_CREDENCIALES);

        }


        /*
         * ------------------------------------------------------
         * BUSCAR USUARIO (CONSULTA PREPARADA EN EL REPOSITORIO)
         * ------------------------------------------------------
         */

        $cuenta = $this->usuarioRepository->obtenerPorUsuario($usuario);

        if (!$cuenta) {

            return $this->error(self::MENSAJE_CREDENCIALES);

        }

        if ((int) $cuenta["bloqueado"] === 1) {

            return $this->error(
                "Demasiados intentos fallidos. Intente de nuevo en "
                . ConfigSeguridad::MINUTOS_BLOQUEO . " minutos."
            );

        }


        /*
         * ------------------------------------------------------
         * VERIFICAR CONTRASEÑA (MYSQL LA ENCRIPTA CON SHA2)
         * ------------------------------------------------------
         */

        if (!$this->usuarioRepository->validarPassword($cuenta["idUsuario"], $password)) {

            $this->usuarioRepository->registrarIntentoFallido(
                $cuenta["idUsuario"],
                ConfigSeguridad::MAX_INTENTOS,
                ConfigSeguridad::MINUTOS_BLOQUEO
            );

            return $this->error(self::MENSAJE_CREDENCIALES);

        }

        $this->usuarioRepository->registrarAccesoExitoso($cuenta["idUsuario"]);


        /*
         * ------------------------------------------------------
         * GENERAR TOKEN JWT
         * ------------------------------------------------------
         */

        // Todos los roles: el token vence tras 15 minutos sin actividad.
        // Cada petición lo renueva (ver Autenticacion::usuarioActual).
        $duracion = ConfigSeguridad::INACTIVIDAD_SEGUNDOS;

        $token = TokenJWT::generar([
            "sub" => (int) $cuenta["idUsuario"],
            "rol" => $cuenta["rol"],
            "idMedico" => $cuenta["idMedico"] !== null ? (int) $cuenta["idMedico"] : null,
            "ver" => (int) $cuenta["versionToken"]
        ], $duracion);

        return [
            "exito" => true,
            "mensaje" => "Bienvenido.",
            "token" => $token,
            "duracion" => $duracion,
            "rol" => $cuenta["rol"],
            "redireccion" => Rutas::url("dashboard")
        ];

    }


    /*
     * ==========================================================
     * ENTRAR COMO INVITADO (PACIENTES)
     * ==========================================================
     * No consulta ni guarda nada en la BD: solo genera un token
     * con rol "invitado" que vence tras 15 minutos sin actividad.
     */

    public function iniciarSesionInvitado() {

        return [
            "exito" => true,
            "mensaje" => "Bienvenido.",
            "token" => TokenJWT::generar(
                ["rol" => "invitado"],
                ConfigSeguridad::INACTIVIDAD_SEGUNDOS
            ),
            "duracion" => ConfigSeguridad::INACTIVIDAD_SEGUNDOS,
            "rol" => "invitado",
            "redireccion" => Rutas::url("dashboard")
        ];

    }


    /*
     * ==========================================================
     * REGISTRAR CUENTA DE MEDICO (SIGN UP)
     * ==========================================================
     * El usuario es el idMedico y la contraseña la elige el
     * propio médico.
     */

    public function registrarMedico($idMedico, $password, $confirmacion) {

        $idMedico = is_string($idMedico) ? trim($idMedico) : "";

        $password = is_string($password) ? $password : "";

        $confirmacion = is_string($confirmacion) ? $confirmacion : "";


        /*
         * ------------------------------------------------------
         * VALIDAR FORMATO
         * ------------------------------------------------------
         */

        if ($idMedico === "" || $password === "" || $confirmacion === "") {

            return $this->error("Complete todos los campos.");

        }

        if (!preg_match('/^[1-9][0-9]{0,9}$/', $idMedico)) {

            return $this->error("El ID de médico debe contener solo números.");

        }

        $errorPassword = $this->validarReglasPassword($password);

        if ($errorPassword !== null) {

            return $this->error($errorPassword);

        }

        if ($password !== $confirmacion) {

            return $this->error("Las contraseñas no coinciden.");

        }


        /*
         * ------------------------------------------------------
         * VERIFICAR QUE EL MEDICO EXISTA EN LA TABLA MEDICOS
         * ------------------------------------------------------
         */

        $medico = $this->medicoRepository->obtenerPorId((int) $idMedico);

        if (!$medico) {

            return $this->error("No existe un médico registrado con ese ID.");

        }


        /*
         * ------------------------------------------------------
         * CREAR LA CUENTA
         * ------------------------------------------------------
         * No se pregunta antes "¿ya existe?": se intenta insertar
         * y la restricción UNIQUE de la BD decide. Así, aunque
         * lleguen dos registros al mismo tiempo, solo uno gana
         * (solución a RACE CONDITION).
         */

        try {

            $this->usuarioRepository->registrar([
                "usuario" => $idMedico,
                "password" => $password,
                "rol" => "medico",
                "idMedico" => (int) $idMedico
            ]);

        } catch (PDOException $error) {

            if ($error->getCode() === "23000") {

                return $this->error("Este médico ya tiene una cuenta. Inicie sesión.");

            }

            throw $error;

        }

        return [
            "exito" => true,
            "mensaje" => "Cuenta creada. Ya puede iniciar sesión con su ID de médico.",
            "redireccion" => Rutas::url("login?registro=ok")
        ];

    }


    /*
     * ==========================================================
     * REGLAS DE CONTRASEÑA
     * ==========================================================
     */

    private function validarReglasPassword($password) {

        if (strlen($password) < ConfigSeguridad::PASSWORD_MIN
            || strlen($password) > ConfigSeguridad::PASSWORD_MAX) {

            return "La contraseña debe tener entre " . ConfigSeguridad::PASSWORD_MIN
                . " y " . ConfigSeguridad::PASSWORD_MAX . " caracteres.";

        }

        if (!preg_match('/[A-Z]/', $password)
            || !preg_match('/[a-z]/', $password)
            || !preg_match('/[0-9]/', $password)) {

            return "La contraseña debe incluir al menos una mayúscula, una minúscula y un número.";

        }

        return null;

    }


    /*
     * ==========================================================
     * RESPUESTA DE ERROR
     * ==========================================================
     */

    private function error($mensaje) {

        return [
            "exito" => false,
            "mensaje" => $mensaje
        ];

    }

}

?>

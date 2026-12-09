<?php

require_once __DIR__ . "/../factories/RepositoryFactory.php";
require_once __DIR__ . "/../interfaces/GestionUsuarioRepositoryInterface.php";
require_once __DIR__ . "/../config/ConfigSeguridad.php";

/*
 * ==========================================================
 * CONTROLADOR DE CUENTAS DE MEDICOS (SOLO ADMIN)
 * ==========================================================
 * Las contraseñas se guardan encriptadas con SHA2 (una sola
 * vía): no se pueden ver. Lo que sí se puede es asignar una
 * contraseña nueva y dársela al médico.
 */

class UsuarioController {

    /*
     * ----------------------------------------------------------
     * DEPENDE DE LA INTERFAZ (INVERSION DE DEPENDENCIAS)
     * ----------------------------------------------------------
     */

    private GestionUsuarioRepositoryInterface $usuarioRepository;


    /*
     * ==========================================================
     * CONSTRUCTOR
     * ==========================================================
     */

    public function __construct(?GestionUsuarioRepositoryInterface $usuarioRepository = null) {

        $this->usuarioRepository = $usuarioRepository
            ?? RepositoryFactory::crearGestionUsuarioRepository();

    }


    /*
     * ==========================================================
     * LISTAR CUENTAS DE MEDICOS
     * ==========================================================
     */

    public function obtenerCuentas() {

        $cuentas = $this->usuarioRepository->obtenerCuentasMedicos();

        foreach ($cuentas as &$cuenta) {

            $cuenta["bloqueado"] = (int) $cuenta["bloqueado"] === 1;

        }

        return $cuentas;

    }


    /*
     * ==========================================================
     * RESTABLECER CONTRASEÑA
     * ==========================================================
     */

    public function restablecerPassword($idUsuario, $password, $confirmacion) {

        $idUsuario = is_string($idUsuario) ? trim($idUsuario) : "";

        $password = is_string($password) ? $password : "";

        $confirmacion = is_string($confirmacion) ? $confirmacion : "";

        if ($idUsuario === "" || $password === "" || $confirmacion === "") {

            return $this->error("Complete todos los campos.");

        }

        if (!preg_match('/^[1-9][0-9]{0,9}$/', $idUsuario)) {

            return $this->error("La cuenta indicada no es válida.");

        }

        $errorPassword = $this->validarReglasPassword($password);

        if ($errorPassword !== null) {

            return $this->error($errorPassword);

        }

        if ($password !== $confirmacion) {

            return $this->error("Las contraseñas no coinciden.");

        }

        if (!$this->usuarioRepository->restablecerPasswordMedico((int) $idUsuario, $password)) {

            return $this->error("La cuenta de médico no existe o ya fue eliminada.");

        }

        return [
            "exito" => true,
            "mensaje" => "Contraseña restablecida. El médico ya puede entrar con la nueva contraseña."
        ];

    }


    /*
     * ==========================================================
     * REGLAS DE CONTRASEÑA (LAS MISMAS DEL REGISTRO)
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

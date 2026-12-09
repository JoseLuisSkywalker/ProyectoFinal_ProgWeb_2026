<?php

require_once __DIR__ . "/../repositories/MedicoRepository.php";
require_once __DIR__ . "/../repositories/PacienteRepository.php";
require_once __DIR__ . "/../repositories/CitaRepository.php";
require_once __DIR__ . "/../repositories/UsuarioRepository.php";
require_once __DIR__ . "/../repositories/DashboardRepository.php";
require_once __DIR__ . "/../repositories/CaptchaRepository.php";
require_once __DIR__ . "/../repositories/IntentoCitaRepository.php";

class RepositoryFactory {

    /*
     * ==========================================================
     * CREAR REPOSITORIO DE MEDICOS
     * ==========================================================
     */

    public static function crearMedicoRepository() {

        return new MedicoRepository();

    }


    /*
     * ==========================================================
     * CREAR REPOSITORIO DE PACIENTES
     * ==========================================================
     */

    public static function crearPacienteRepository() {

        return new PacienteRepository();

    }


    /*
     * ==========================================================
     * CREAR REPOSITORIO DE CITAS
     * ==========================================================
     */

    public static function crearCitaRepository() {

        return new CitaRepository();

    }


    /*
     * ==========================================================
     * CREAR REPOSITORIO DE USUARIOS
     * ==========================================================
     */

    public static function crearUsuarioRepository() {

        return new UsuarioRepository();

    }


    /*
     * ==========================================================
     * CREAR REPOSITORIO DE GESTION DE CUENTAS (ADMIN)
     * ==========================================================
     * Misma clase concreta, expuesta por su otra interfaz.
     */

    public static function crearGestionUsuarioRepository() {

        return new UsuarioRepository();

    }


    /*
     * ==========================================================
     * CREAR REPOSITORIO DEL DASHBOARD
     * ==========================================================
     */

    public static function crearDashboardRepository() {

        return new DashboardRepository();

    }



    /*
     * ==========================================================
     * CREAR REPOSITORIO DE CAPTCHAS USADOS (API ANDROID)
     * ==========================================================
     */

    public static function crearCaptchaRepository() {

        return new CaptchaRepository();

    }


    /*
     * ==========================================================
     * CREAR REPOSITORIO DE INTENTOS DE CONSULTA DE CITA
     * (API ANDROID)
     * ==========================================================
     */

    public static function crearIntentoCitaRepository() {

        return new IntentoCitaRepository();

    }

}

?>

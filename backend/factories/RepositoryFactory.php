<?php

require_once __DIR__ . "/../repositories/MedicoRepository.php";
require_once __DIR__ . "/../repositories/PacienteRepository.php";
require_once __DIR__ . "/../repositories/CitaRepository.php";
require_once __DIR__ . "/../repositories/UsuarioRepository.php";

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

}

?>

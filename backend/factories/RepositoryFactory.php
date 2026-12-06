<?php

require_once __DIR__ . "/../repositories/MedicoRepository.php";
require_once __DIR__ . "/../repositories/PacienteRepository.php";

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

}

?>

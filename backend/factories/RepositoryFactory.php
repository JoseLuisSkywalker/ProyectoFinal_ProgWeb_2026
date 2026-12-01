<?php

require_once __DIR__ . "/../repositories/MedicoRepository.php";

class RepositoryFactory {

    /*
     * ==========================================================
     * CREAR REPOSITORIO DE MEDICOS
     * ==========================================================
     */

    public static function crearMedicoRepository() {

        return new MedicoRepository();

    }

}

?>

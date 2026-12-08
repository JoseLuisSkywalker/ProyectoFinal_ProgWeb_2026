<?php

/*
 * ==========================================================
 * CONTRATO DEL REPOSITORIO DE INTENTOS DE CONSULTA DE CITA
 * (API ANDROID - PACIENTE INVITADO)
 * ==========================================================
 */

interface IntentoCitaRepositoryInterface {

    /*
     * ==========================================================
     * SEGUNDOS QUE FALTAN DE BLOQUEO PARA ESA IP (0 = LIBRE)
     * ==========================================================
     */

    public function segundosBloqueo($ip);


    /*
     * ==========================================================
     * SUMAR UN INTENTO FALLIDO (OPERACION ATOMICA)
     * ==========================================================
     * Al llegar a $maxIntentos se bloquea $minutosBloqueo y el
     * contador vuelve a 0.
     */

    public function registrarFallo($ip, $maxIntentos, $minutosBloqueo);


    /*
     * ==========================================================
     * REINICIAR LOS INTENTOS DE ESA IP
     * ==========================================================
     */

    public function reiniciar($ip);

}

?>

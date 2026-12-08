<?php

/*
 * ==========================================================
 * CONTRATO DEL REPOSITORIO DE CAPTCHAS (API ANDROID)
 * ==========================================================
 */

interface CaptchaRepositoryInterface {

    /*
     * ==========================================================
     * MARCAR UN CAPTCHA COMO USADO (UN SOLO USO)
     * ==========================================================
     * Regresa true si es la primera vez que se usa y false si
     * ya se había usado antes (la llave primaria lo rechaza).
     */

    public function marcarUsado($idCaptcha, $expira);


    /*
     * ==========================================================
     * BORRAR LOS CAPTCHAS QUE YA EXPIRARON
     * ==========================================================
     */

    public function depurarExpirados();

}

?>

<?php

require_once __DIR__ . "/../config/ConexionBD.php";
require_once __DIR__ . "/../interfaces/CaptchaRepositoryInterface.php";

class CaptchaRepository implements CaptchaRepositoryInterface {

    private $conexion = null;


    /*
     * ==========================================================
     * OBTENER LA CONEXION PDO (SINGLETON)
     * ==========================================================
     */

    private function conexion() {

        if ($this->conexion === null) {

            $this->conexion = ConexionBDWellmeadows::getInstancia()->getConexion();

        }

        return $this->conexion;

    }


    /*
     * ==========================================================
     * MARCAR UN CAPTCHA COMO USADO
     * ==========================================================
     * No se pregunta antes "¿ya se usó?": se intenta insertar y
     * la llave primaria decide. Aunque lleguen dos peticiones
     * al mismo tiempo con el mismo captcha, solo una gana.
     */

    public function marcarUsado($idCaptcha, $expira) {

        $sql = "INSERT INTO ApiCaptchasUsados (idCaptcha, expira)
                VALUES (:idCaptcha, FROM_UNIXTIME(:expira))";

        $consulta = $this->conexion()->prepare($sql);

        $consulta->bindValue(":idCaptcha", $idCaptcha);

        $consulta->bindValue(":expira", (int) $expira, PDO::PARAM_INT);

        try {

            $consulta->execute();

        } catch (PDOException $error) {

            if ($error->getCode() === "23000") {

                return false;

            }

            throw $error;

        }

        return true;

    }


    /*
     * ==========================================================
     * BORRAR CAPTCHAS EXPIRADOS
     * ==========================================================
     */

    public function depurarExpirados() {

        $consulta = $this->conexion()->prepare(
            "DELETE FROM ApiCaptchasUsados WHERE expira < NOW() - INTERVAL 1 HOUR"
        );

        $consulta->execute();

        return $consulta->rowCount();

    }

}

?>

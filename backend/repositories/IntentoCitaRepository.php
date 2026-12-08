<?php

require_once __DIR__ . "/../config/ConexionBD.php";
require_once __DIR__ . "/../interfaces/IntentoCitaRepositoryInterface.php";

class IntentoCitaRepository implements IntentoCitaRepositoryInterface {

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
     * SEGUNDOS DE BLOQUEO RESTANTES
     * ==========================================================
     */

    public function segundosBloqueo($ip) {

        $consulta = $this->conexion()->prepare(
            "SELECT GREATEST(TIMESTAMPDIFF(SECOND, NOW(), bloqueadoHasta), 0)
             FROM ApiIntentosCita
             WHERE ip = :ip AND bloqueadoHasta IS NOT NULL"
        );

        $consulta->bindValue(":ip", $ip);

        $consulta->execute();

        return (int) $consulta->fetchColumn();

    }


    /*
     * ==========================================================
     * SUMAR UN INTENTO FALLIDO
     * ==========================================================
     * Una sola sentencia (INSERT ... ON DUPLICATE KEY UPDATE):
     * es atómica, dos peticiones simultáneas no se pisan.
     */

    public function registrarFallo($ip, $maxIntentos, $minutosBloqueo) {

        $sql = "INSERT INTO ApiIntentosCita (ip, fallidos, bloqueadoHasta)
                VALUES (:ip, 1, NULL)
                ON DUPLICATE KEY UPDATE
                    bloqueadoHasta = IF(fallidos + 1 >= :maximo1, NOW() + INTERVAL :minutos MINUTE, bloqueadoHasta),
                    fallidos       = IF(fallidos + 1 >= :maximo2, 0, fallidos + 1)";

        $consulta = $this->conexion()->prepare($sql);

        $consulta->bindValue(":ip", $ip);

        $consulta->bindValue(":maximo1", (int) $maxIntentos, PDO::PARAM_INT);

        $consulta->bindValue(":maximo2", (int) $maxIntentos, PDO::PARAM_INT);

        $consulta->bindValue(":minutos", (int) $minutosBloqueo, PDO::PARAM_INT);

        $consulta->execute();

    }


    /*
     * ==========================================================
     * REINICIAR INTENTOS
     * ==========================================================
     */

    public function reiniciar($ip) {

        $consulta = $this->conexion()->prepare("DELETE FROM ApiIntentosCita WHERE ip = :ip");

        $consulta->bindValue(":ip", $ip);

        $consulta->execute();

    }

}

?>

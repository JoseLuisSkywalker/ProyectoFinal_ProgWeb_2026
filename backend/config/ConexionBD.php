<?php

class ConexionBDWellmeadows {

    private static $instancia = null;

    private $conexion;

    /*
     * ==========================================================
     * PARA LA CONEXIÓN LOCAL
     * ==========================================================
     */

    private $host = "localhost:3306";
    private $usuario = "joseluis";
    private $password = "joseluis";
    private $bd = "WellmeadowsHospital";

    /*
     * ==========================================================
     * CONSTRUCTOR PRIVADO
     * ==========================================================
     */

    private function __construct() {

        try {
            $this->conexion = new PDO(
                "mysql:host=$this->host;dbname=$this->bd;charset=utf8mb4",
                $this->usuario,
                $this->password,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                ]
            );

        } catch (PDOException $error) {

            throw new PDOException(
                "Error al conectar con WellmeadowsHospital: " . $error->getMessage()
            );

        }

    }

    /*
     * ==========================================================
     * PATRON SINGLETON
     * ==========================================================
     */

    public static function getInstancia() {

        if (self::$instancia === null) {

            self::$instancia = new ConexionBDWellmeadows();

        }

        return self::$instancia;

    }

    /*
     * ==========================================================
     * OBTENER CONEXION
     * ==========================================================
     */

    public function getConexion() {

        return $this->conexion;

    }

}

?>

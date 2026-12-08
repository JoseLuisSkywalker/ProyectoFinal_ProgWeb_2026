<?php

require_once __DIR__ . "/../config/ConexionBD.php";
require_once __DIR__ . "/../interfaces/MedicoRepositoryInterface.php";

class MedicoRepository implements MedicoRepositoryInterface {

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
     * CONSULTAR TODOS LOS MEDICOS
     * ==========================================================
     */

    public function obtenerTodos() {

        $sql = "SELECT * FROM Medicos";

        $consulta = $this->conexion()->prepare($sql);

        $consulta->execute();

        return $consulta->fetchAll();

    }


    /*
     * ==========================================================
     * CONSULTAR UN MEDICO POR SU ID
     * ==========================================================
     */

    public function obtenerPorId($id) {

        $sql = "SELECT * FROM Medicos WHERE idMedico = :idMedico";

        $consulta = $this->conexion()->prepare($sql);

        $consulta->bindParam(":idMedico", $id, PDO::PARAM_INT);

        $consulta->execute();

        return $consulta->fetch();

    }

    
        /*
     * ==========================================================
     * BUSCAR MEDICOS
     * ==========================================================
     */

    public function buscar($termino) {

        $sql = "SELECT * FROM Medicos
                WHERE CAST(idMedico AS CHAR) LIKE :idMedico
                OR nombre LIKE :nombre
                OR primerApellido LIKE :primerApellido
                OR segundoApellido LIKE :segundoApellido
                OR CAST(numeroDepartamento AS CHAR) LIKE :numeroDepartamento
                ORDER BY idMedico ASC";

        $consulta = $this->conexion()->prepare($sql);

        $parametro = "%" . $termino . "%";

        $consulta->bindValue(":idMedico", $parametro, PDO::PARAM_STR);

        $consulta->bindValue(":nombre", $parametro, PDO::PARAM_STR);

        $consulta->bindValue(":primerApellido", $parametro, PDO::PARAM_STR);

        $consulta->bindValue(":segundoApellido", $parametro, PDO::PARAM_STR);

        $consulta->bindValue(":numeroDepartamento", $parametro, PDO::PARAM_STR);

        $consulta->execute();

        return $consulta->fetchAll();

    }



    /*
     * ==========================================================
     * REGISTRAR UN MEDICO
     * ==========================================================
     */

    public function registrar($datos) {

        $sql = "INSERT INTO Medicos (
                    nombre,
                    primerApellido,
                    segundoApellido,
                    numeroDepartamento,
                    ciudad,
                    calle,
                    numeroDomicilio,
                    telefono
                ) VALUES (
                    :nombre,
                    :primerApellido,
                    :segundoApellido,
                    :numeroDepartamento,
                    :ciudad,
                    :calle,
                    :numeroDomicilio,
                    :telefono
                )";

        $consulta = $this->conexion()->prepare($sql);

        $consulta->bindParam(":nombre", $datos["nombre"]);
        $consulta->bindParam(":primerApellido", $datos["primerApellido"]);
        $consulta->bindParam(":segundoApellido", $datos["segundoApellido"]);
        $consulta->bindParam(":numeroDepartamento", $datos["numeroDepartamento"], PDO::PARAM_INT);
        $consulta->bindParam(":ciudad", $datos["ciudad"]);
        $consulta->bindParam(":calle", $datos["calle"]);
        $consulta->bindParam(":numeroDomicilio", $datos["numeroDomicilio"], PDO::PARAM_INT);
        $consulta->bindParam(":telefono", $datos["telefono"]);

        $consulta->execute();

        return $this->conexion()->lastInsertId();

    }


    /*
     * ==========================================================
     * ACTUALIZAR INFORMACION DE UN MEDICO
     * ==========================================================
     * RACE CONDITION (BLOQUEO OPTIMISTA): solo se actualiza si
     * la versión sigue siendo la que el usuario vio al abrir el
     * formulario. Cada cambio sube la versión en 1, así que si
     * otro usuario guardó primero, rowCount() regresa 0.
     */

    public function actualizar($id, $datos, $version) {

        $sql = "UPDATE Medicos SET
                    nombre = :nombre,
                    primerApellido = :primerApellido,
                    segundoApellido = :segundoApellido,
                    numeroDepartamento = :numeroDepartamento,
                    ciudad = :ciudad,
                    calle = :calle,
                    numeroDomicilio = :numeroDomicilio,
                    telefono = :telefono,
                    version = version + 1
                WHERE idMedico = :idMedico
                AND version = :version";

        $consulta = $this->conexion()->prepare($sql);

        $consulta->bindParam(":idMedico", $id, PDO::PARAM_INT);
        $consulta->bindValue(":version", $version, PDO::PARAM_INT);
        $consulta->bindParam(":nombre", $datos["nombre"]);
        $consulta->bindParam(":primerApellido", $datos["primerApellido"]);
        $consulta->bindParam(":segundoApellido", $datos["segundoApellido"]);
        $consulta->bindParam(":numeroDepartamento", $datos["numeroDepartamento"], PDO::PARAM_INT);
        $consulta->bindParam(":ciudad", $datos["ciudad"]);
        $consulta->bindParam(":calle", $datos["calle"]);
        $consulta->bindParam(":numeroDomicilio", $datos["numeroDomicilio"], PDO::PARAM_INT);
        $consulta->bindParam(":telefono", $datos["telefono"]);

        $consulta->execute();

        return $consulta->rowCount();

    }


    /*
     * ==========================================================
     * ELIMINAR UN MEDICO
     * ==========================================================
     */

    public function eliminar($id) {

        $sql = "DELETE FROM Medicos WHERE idMedico = :idMedico";

        $consulta = $this->conexion()->prepare($sql);

        $consulta->bindParam(":idMedico", $id, PDO::PARAM_INT);

        $consulta->execute();

        return $consulta->rowCount();

    }


    /*
     * ==========================================================
     * VERIFICAR SI YA EXISTE UN MEDICO CON EL MISMO NOMBRE
     * COMPLETO Y TELEFONO
     * ==========================================================
     */

    public function existeDuplicado($datos, $excluirId = null) {

        $sql = "SELECT COUNT(*) FROM Medicos
                WHERE nombre = :nombre
                AND primerApellido = :primerApellido
                AND segundoApellido = :segundoApellido
                AND telefono = :telefono";

        if ($excluirId !== null) {

            $sql .= " AND idMedico <> :excluirId";

        }

        $consulta = $this->conexion()->prepare($sql);

        $consulta->bindValue(":nombre", $datos["nombre"]);
        $consulta->bindValue(":primerApellido", $datos["primerApellido"]);
        $consulta->bindValue(":segundoApellido", $datos["segundoApellido"]);
        $consulta->bindValue(":telefono", $datos["telefono"]);

        if ($excluirId !== null) {

            $consulta->bindValue(":excluirId", $excluirId, PDO::PARAM_INT);

        }

        $consulta->execute();

        return (int) $consulta->fetchColumn() > 0;

    }

}

?>
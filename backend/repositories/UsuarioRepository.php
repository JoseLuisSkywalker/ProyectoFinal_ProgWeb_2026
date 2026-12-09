<?php

require_once __DIR__ . "/../config/ConexionBD.php";
require_once __DIR__ . "/../interfaces/UsuarioRepositoryInterface.php";
require_once __DIR__ . "/../interfaces/GestionUsuarioRepositoryInterface.php";

class UsuarioRepository implements UsuarioRepositoryInterface, GestionUsuarioRepositoryInterface {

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
     * BUSCAR POR NOMBRE DE USUARIO
     * ==========================================================
     * "bloqueado" se calcula con NOW() de MySQL para no
     * depender de la zona horaria de PHP.
     */

    public function obtenerPorUsuario($usuario) {

        $sql = "SELECT idUsuario, usuario, rol, idMedico,
                       versionToken, intentosFallidos,
                       (bloqueadoHasta IS NOT NULL AND bloqueadoHasta > NOW()) AS bloqueado
                FROM Usuarios
                WHERE usuario = :usuario
                LIMIT 1";

        $consulta = $this->conexion()->prepare($sql);

        $consulta->bindValue(":usuario", $usuario, PDO::PARAM_STR);

        $consulta->execute();

        return $consulta->fetch();

    }


    /*
     * ==========================================================
     * BUSCAR POR ID
     * ==========================================================
     */

    public function obtenerPorId($idUsuario) {

        $sql = "SELECT idUsuario, usuario, rol, idMedico, versionToken
                FROM Usuarios
                WHERE idUsuario = :idUsuario";

        $consulta = $this->conexion()->prepare($sql);

        $consulta->bindValue(":idUsuario", $idUsuario, PDO::PARAM_INT);

        $consulta->execute();

        return $consulta->fetch();

    }


    /*
     * ==========================================================
     * VALIDAR CONTRASEÑA
     * ==========================================================
     * La contraseña se envía como parámetro preparado y MySQL
     * la encripta con SHA2() para compararla con la guardada.
     * La columna password nunca sale de la base de datos.
     */

    public function validarPassword($idUsuario, $password) {

        $sql = "SELECT COUNT(*)
                FROM Usuarios
                WHERE idUsuario = :idUsuario
                  AND password = SHA2(:password, 256)";

        $consulta = $this->conexion()->prepare($sql);

        $consulta->bindValue(":idUsuario", (int) $idUsuario, PDO::PARAM_INT);

        $consulta->bindValue(":password", $password, PDO::PARAM_STR);

        $consulta->execute();

        return (int) $consulta->fetchColumn() === 1;

    }


    /*
     * ==========================================================
     * REGISTRAR USUARIO
     * ==========================================================
     * Si dos peticiones intentan registrar el mismo usuario,
     * el mismo médico o un segundo admin al mismo tiempo, las
     * restricciones UNIQUE hacen que solo una gane; la otra
     * recibe la excepción PDO 23000 (código 1062).
     */

    public function registrar($datos) {

        $sql = "INSERT INTO Usuarios (usuario, password, rol, idMedico)
                VALUES (:usuario, SHA2(:password, 256), :rol, :idMedico)";

        $consulta = $this->conexion()->prepare($sql);

        $consulta->bindValue(":usuario", $datos["usuario"], PDO::PARAM_STR);

        $consulta->bindValue(":password", $datos["password"], PDO::PARAM_STR);

        $consulta->bindValue(":rol", $datos["rol"], PDO::PARAM_STR);

        if ($datos["idMedico"] === null) {

            $consulta->bindValue(":idMedico", null, PDO::PARAM_NULL);

        } else {

            $consulta->bindValue(":idMedico", $datos["idMedico"], PDO::PARAM_INT);

        }

        $consulta->execute();

        return (int) $this->conexion()->lastInsertId();

    }


    /*
     * ==========================================================
     * INTENTO FALLIDO (ATOMICO, SIN RACE CONDITION)
     * ==========================================================
     * Se calcula dentro de un solo UPDATE en lugar de
     * "leer en PHP, sumar y guardar". Así, si llegan 10
     * peticiones a la vez, se cuentan las 10.
     *
     * Nota: bloqueadoHasta se asigna ANTES de incrementar,
     * porque MySQL evalúa el SET de izquierda a derecha.
     */

    public function registrarIntentoFallido($idUsuario, $maxIntentos, $minutosBloqueo) {

        $sql = "UPDATE Usuarios
                SET bloqueadoHasta = IF(intentosFallidos + 1 >= :maxIntentos,
                                        NOW() + INTERVAL :minutos MINUTE,
                                        bloqueadoHasta),
                    intentosFallidos = LEAST(intentosFallidos + 1, 255)
                WHERE idUsuario = :idUsuario";

        $consulta = $this->conexion()->prepare($sql);

        $consulta->bindValue(":maxIntentos", (int) $maxIntentos, PDO::PARAM_INT);

        $consulta->bindValue(":minutos", (int) $minutosBloqueo, PDO::PARAM_INT);

        $consulta->bindValue(":idUsuario", (int) $idUsuario, PDO::PARAM_INT);

        $consulta->execute();

    }


    /*
     * ==========================================================
     * ACCESO EXITOSO
     * ==========================================================
     */

    public function registrarAccesoExitoso($idUsuario) {

        $sql = "UPDATE Usuarios
                SET intentosFallidos = 0,
                    bloqueadoHasta = NULL,
                    ultimoAcceso = NOW()
                WHERE idUsuario = :idUsuario";

        $consulta = $this->conexion()->prepare($sql);

        $consulta->bindValue(":idUsuario", (int) $idUsuario, PDO::PARAM_INT);

        $consulta->execute();

    }


    /*
     * ==========================================================
     * EXISTE ADMIN
     * ==========================================================
     */

    public function existeAdmin() {

        $sql = "SELECT COUNT(*) FROM Usuarios WHERE rol = 'admin'";

        $consulta = $this->conexion()->prepare($sql);

        $consulta->execute();

        return (int) $consulta->fetchColumn() > 0;

    }


    /*
     * ==========================================================
     * INCREMENTAR VERSION DEL TOKEN (CERRAR SESION)
     * ==========================================================
     * Operación atómica en un solo UPDATE.
     */

    public function incrementarVersionToken($idUsuario) {

        $sql = "UPDATE Usuarios
                SET versionToken = versionToken + 1
                WHERE idUsuario = :idUsuario";

        $consulta = $this->conexion()->prepare($sql);

        $consulta->bindValue(":idUsuario", (int) $idUsuario, PDO::PARAM_INT);

        $consulta->execute();

    }


    /*
     * ==========================================================
     * LISTAR CUENTAS DE MEDICOS (VISTA DE CUENTAS)
     * ==========================================================
     * La columna password nunca sale de la base de datos.
     */

    public function obtenerCuentasMedicos() {

        $sql = "SELECT u.idUsuario, u.usuario, u.idMedico,
                       m.nombre, m.primerApellido, m.segundoApellido,
                       u.fechaRegistro, u.ultimoAcceso,
                       (u.bloqueadoHasta IS NOT NULL AND u.bloqueadoHasta > NOW()) AS bloqueado
                FROM Usuarios u
                INNER JOIN Medicos m ON m.idMedico = u.idMedico
                WHERE u.rol = 'medico'
                ORDER BY u.idMedico";

        $consulta = $this->conexion()->prepare($sql);

        $consulta->execute();

        return $consulta->fetchAll();

    }


    /*
     * ==========================================================
     * RESTABLECER CONTRASEÑA DE UN MEDICO
     * ==========================================================
     * Un solo UPDATE atómico:
     *   - Nueva contraseña con SHA2() (igual que registrar()).
     *   - Reinicia intentos y quita el bloqueo.
     *   - Sube versionToken: el médico debe entrar de nuevo
     *     con la contraseña nueva.
     * "rol = 'medico'" impide tocar la cuenta del admin.
     */

    public function restablecerPasswordMedico($idUsuario, $password) {

        $sql = "UPDATE Usuarios
                SET password = SHA2(:password, 256),
                    intentosFallidos = 0,
                    bloqueadoHasta = NULL,
                    versionToken = versionToken + 1
                WHERE idUsuario = :idUsuario
                  AND rol = 'medico'";

        $consulta = $this->conexion()->prepare($sql);

        $consulta->bindValue(":password", $password, PDO::PARAM_STR);

        $consulta->bindValue(":idUsuario", (int) $idUsuario, PDO::PARAM_INT);

        $consulta->execute();

        return $consulta->rowCount() === 1;

    }

}

?>

-- ==========================================================
-- WELLMEADOWS HOSPITAL - API REST PARA ANDROID
-- ==========================================================
-- Correr UNA vez en phpMyAdmin (AwardSpace) o en local, dentro
-- de la base del proyecto, DESPUÉS de:
--   1. wellmeadows_awardspace.sql   (tablas + Usuarios)
--   2. dashboard_bd.sql             (bitácora, vistas, procedimientos)
--
-- Agrega 2 tablas pequeñas que la API necesita porque Android
-- no usa la sesión de PHP ($_SESSION) como la página web:
--
--   * ApiCaptchasUsados: cada CAPTCHA de la API es de UN SOLO
--     USO. Al validarlo se inserta su id; si llega otra vez, la
--     llave primaria lo rechaza (también evita race condition).
--
--   * ApiIntentosCita: cuenta los intentos fallidos de la
--     consulta de cita del paciente (invitado) por dirección IP.
--     5 fallos -> bloqueo de 10 minutos (igual que la web).
-- ==========================================================

CREATE TABLE IF NOT EXISTS ApiCaptchasUsados (
    idCaptcha CHAR(32) NOT NULL PRIMARY KEY,
    expira    DATETIME NOT NULL,
    INDEX idx_captcha_expira (expira)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS ApiIntentosCita (
    ip             VARCHAR(45) NOT NULL PRIMARY KEY,
    fallidos       TINYINT UNSIGNED NOT NULL DEFAULT 0,
    bloqueadoHasta DATETIME NULL,
    actualizado    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

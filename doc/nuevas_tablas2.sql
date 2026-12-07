-- Nueva vista de trabajadores
CREATE VIEW listTrabajadores AS
  SELECT id_trabajador, CONCAT(nombres,' ', ap,' ', am) as nombre, nombres, ap,am FROM trabajadores;


-- ============================================================
-- 0. (Opcional) Contexto de base de datos
-- ============================================================
-- USE planilla_db;

-- ============================================================
-- 1. Respaldar la tabla original (seguridad)
-- ============================================================
DROP TABLE IF EXISTS planilla_backup;
CREATE TABLE planilla_backup AS SELECT * FROM planilla;

-- ============================================================
-- 2. Crear tabla de TRABAJADORES (si no existe)
--    id_trabajador = 1 para el primero (CARLOS ANDRES SUPO YUCRA)
-- ============================================================
CREATE TABLE IF NOT EXISTS trabajadores (
    id_trabajador  INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nombres        VARCHAR(80)  NOT NULL,
    ap             VARCHAR(80)  NOT NULL,
    am             VARCHAR(80)  NOT NULL,
    idpersonal     VARCHAR(20)  NULL,
    PRIMARY KEY (id_trabajador),
    UNIQUE KEY uq_trabajador (nombres, ap, am)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

-- Poblar trabajadores (el orden alfabético asegura que CARLOS ANDRES = 1)
INSERT INTO trabajadores (nombres, ap, am, idpersonal)
SELECT nombres, ap, am, MAX(idpersonal)
FROM planilla
WHERE nombres IS NOT NULL
GROUP BY nombres, ap, am
ORDER BY nombres, ap, am
ON DUPLICATE KEY UPDATE idpersonal = VALUES(idpersonal);

-- ============================================================
-- 3. Crear tabla CARGOS (catálogo por trabajador)
--    PK compuesta: (id_trabajador, nombre_cargo)
-- ============================================================
CREATE TABLE IF NOT EXISTS cargos (
    id_cargo       INT UNSIGNED NOT NULL AUTO_INCREMENT,
    id_trabajador  INT UNSIGNED NOT NULL,
    nombre_cargo   VARCHAR(120) NOT NULL,
    feccreate      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id_cargo),
    UNIQUE KEY uq_cargo_trabajador (id_trabajador, nombre_cargo),
    KEY ix_cargos_trabajador (id_trabajador),
    CONSTRAINT fk_cargos_trabajador
        FOREIGN KEY (id_trabajador) REFERENCES trabajadores(id_trabajador)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

-- ============================================================
-- 4. Poblar CARGOS con todos los cargos históricos por trabajador
--    (un registro por cada combinación única id_trabajador + cargo)
--    Se corrige el caracter corrupto ALABA�IL -> ALBAÑIL
-- ============================================================
INSERT INTO cargos (id_trabajador, nombre_cargo)
SELECT DISTINCT
       t.id_trabajador,
       CASE
           WHEN p.cargo LIKE 'ALABA%IL' THEN 'ALBAÑIL'
           ELSE TRIM(p.cargo)
       END AS nombre_cargo
FROM planilla p
JOIN trabajadores t
  ON t.nombres = p.nombres
 AND t.ap      = p.ap
 AND t.am      = p.am
WHERE p.cargo IS NOT NULL
  AND TRIM(p.cargo) <> ''
ON DUPLICATE KEY UPDATE nombre_cargo = VALUES(nombre_cargo);

-- ============================================================
-- 5. Agregar columna id_cargo a PLANILLA
-- ============================================================
ALTER TABLE planilla
    ADD COLUMN id_cargo INT UNSIGNED NULL AFTER cargo;

-- ============================================================
-- 6. Actualizar planilla.id_cargo (match por trabajador + cargo)
-- ============================================================
UPDATE planilla p
JOIN trabajadores t
  ON t.nombres = p.nombres
 AND t.ap      = p.ap
 AND t.am      = p.am
JOIN cargos c
  ON c.id_trabajador = t.id_trabajador
 AND c.nombre_cargo  = CASE
                          WHEN p.cargo LIKE 'ALABA%IL' THEN 'ALBAÑIL'
                          ELSE TRIM(p.cargo)
                       END
SET p.id_cargo = c.id_cargo
WHERE p.id_cargo IS NULL;

-- ============================================================
-- 7. Validación: filas sin id_cargo (debe ser 0)
-- ============================================================
SELECT 'filas sin id_cargo' AS control, COUNT(*) AS total
FROM planilla WHERE id_cargo IS NULL;

-- ============================================================
-- 8. Agregar FK de planilla.id_cargo -> cargos.id_cargo
-- ============================================================
ALTER TABLE planilla
    ADD CONSTRAINT fk_planilla_cargo
        FOREIGN KEY (id_cargo) REFERENCES cargos(id_cargo)
        ON UPDATE CASCADE ON DELETE RESTRICT;

CREATE INDEX ix_planilla_cargo ON planilla(id_cargo);

-- ============================================================
-- 9. (Opcional) Eliminar columna cargo redundante
--     SOLO después de validar el paso 7 = 0
-- ============================================================
-- ALTER TABLE planilla DROP COLUMN cargo;
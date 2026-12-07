CREATE VIEW listTrabajadores AS
	SELECT id_trabajador, CONCAT(nombres,' ', ap,' ', am) as nombre FROM trabajadores;


CREATE VIEW view_trabajadores_planilla AS
SELECT DISTINCT
    id_trabajador,
    nombres,
    ap,
    am,
    concat(nombres,' ',ap,' ',am) AS nombrec
FROM
    mtc.planilla;

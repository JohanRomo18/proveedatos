<?php
class DashboardController {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function procesarPeticion($metodo) {
        switch ($metodo) {
            case 'GET':
                $this->obtenerEstadisticas();
                break;
            default:
                http_response_code(405);
                echo json_encode(array("mensaje" => "Método no permitido."));
                break;
        }
    }

    private function obtenerEstadisticas() {
        try {
            $db = $this->db;

            $stmt_total = $db->prepare("SELECT COUNT(*) as total FROM empleados");
            $stmt_total->execute();
            $total_empleados = $stmt_total->fetch(PDO::FETCH_ASSOC)['total'];

            $stmt_jornada = $db->prepare("
                SELECT 
                    SUM(CASE WHEN jornada_parcial = 0 THEN 1 ELSE 0 END) as jornada_completa,
                    SUM(CASE WHEN jornada_parcial = 1 THEN 1 ELSE 0 END) as jornada_parcial
                FROM datos_laborales dl
                INNER JOIN empleados e ON dl.empleado_id = e.id
            ");
            $stmt_jornada->execute();
            $jornada_stats = $stmt_jornada->fetch(PDO::FETCH_ASSOC);

            $stmt_provincias = $db->prepare("
                SELECT 
                    COUNT(DISTINCT e.provincia_id) as total_residencia,
                    COUNT(DISTINCT dl.provincia_id) as total_trabajo
                FROM empleados e
                LEFT JOIN datos_laborales dl ON e.id = dl.empleado_id
                WHERE e.provincia_id IS NOT NULL OR dl.provincia_id IS NOT NULL
            ");
            $stmt_provincias->execute();
            $provincias_stats = $stmt_provincias->fetch(PDO::FETCH_ASSOC);
            $total_provincias = max(
                intval($provincias_stats['total_residencia']),
                intval($provincias_stats['total_trabajo'])
            );

            $stmt_deptos = $db->prepare("
                SELECT dl.departamento as nombre, COUNT(*) as cantidad
                FROM datos_laborales dl
                INNER JOIN empleados e ON dl.empleado_id = e.id
                WHERE dl.departamento IS NOT NULL AND dl.departamento != ''
                GROUP BY dl.departamento
                ORDER BY cantidad DESC
                LIMIT 10
            ");
            $stmt_deptos->execute();
            $departamentos = $stmt_deptos->fetchAll(PDO::FETCH_ASSOC);

            $stmt_sueldos = $db->prepare("
                SELECT 
                    AVG(dl.sueldo)  as promedio,
                    MAX(dl.sueldo)  as maximo,
                    MIN(dl.sueldo)  as minimo,
                    SUM(dl.sueldo)  as total_nomina
                FROM datos_laborales dl
                INNER JOIN empleados e ON dl.empleado_id = e.id
                WHERE dl.sueldo IS NOT NULL AND dl.sueldo > 0
            ");
            $stmt_sueldos->execute();
            $sueldos_stats = $stmt_sueldos->fetch(PDO::FETCH_ASSOC);

            $stmt_mensuales = $db->prepare("
                SELECT 
                    DATE_FORMAT(dl.fecha_ingreso, '%Y-%m') as mes,
                    COUNT(*) as cantidad
                FROM datos_laborales dl
                INNER JOIN empleados e ON dl.empleado_id = e.id
                WHERE dl.fecha_ingreso >= DATE_SUB(CURRENT_DATE, INTERVAL 6 MONTH)
                GROUP BY DATE_FORMAT(dl.fecha_ingreso, '%Y-%m')
                ORDER BY mes DESC
            ");
            $stmt_mensuales->execute();
            $ingresos_mensuales = $stmt_mensuales->fetchAll(PDO::FETCH_ASSOC);

            $stmt_provincia_trabajo = $db->prepare("
                SELECT p.nombre_provincia as provincia, COUNT(dl.empleado_id) as cantidad
                FROM datos_laborales dl
                INNER JOIN empleados e ON dl.empleado_id = e.id
                INNER JOIN Provincia p ON dl.provincia_id = p.id
                WHERE dl.provincia_id IS NOT NULL
                GROUP BY p.nombre_provincia
                ORDER BY cantidad DESC
                LIMIT 5
            ");
            $stmt_provincia_trabajo->execute();
            $provincias_trabajo = $stmt_provincia_trabajo->fetchAll(PDO::FETCH_ASSOC);

            $estadisticas = array(
                "totalEmpleados"    => intval($total_empleados),
                "totalProvincias"   => intval($total_provincias),
                "jornadaCompleta"   => intval($jornada_stats['jornada_completa'] ?? 0),
                "jornadaParcial"    => intval($jornada_stats['jornada_parcial'] ?? 0),
                "departamentos"     => $departamentos,
                "promedioSueldo"    => round(floatval($sueldos_stats['promedio'] ?? 0), 2),
                "maxSueldo"         => floatval($sueldos_stats['maximo'] ?? 0),
                "minSueldo"         => floatval($sueldos_stats['minimo'] ?? 0),
                "totalNomina"       => floatval($sueldos_stats['total_nomina'] ?? 0),
                "ingresosMensuales" => $ingresos_mensuales,
                "provinciasTrabajo" => $provincias_trabajo
            );

            http_response_code(200);
            echo json_encode($estadisticas);

        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(array(
                "mensaje" => "Error al obtener estadísticas",
                "error"   => $e->getMessage()
            ));
        }
    }
}
?>
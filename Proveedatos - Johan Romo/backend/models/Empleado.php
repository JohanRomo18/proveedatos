<?php
class Empleado {
    public $conn;
    private $table_name = "empleados";

    public $id;
    public $nombres;
    public $apellidos;
    public $cedula;
    public $provincia_id;
    public $fecha_nacimiento;
    public $email;
    public $observaciones;
    public $fotografia;
    public $fecha_creacion;

    public $fecha_ingreso;
    public $cargo;
    public $departamento;
    public $sueldo;
    public $jornada_parcial;
    public $provincia_trabajo_id;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function read() {
        $query = "
            SELECT 
                e.id, e.nombres, e.apellidos, e.cedula,
                e.provincia_id, e.fecha_nacimiento, e.email,
                e.observaciones, e.fotografia, e.fecha_creacion,
                dl.fecha_ingreso, dl.cargo, dl.departamento,
                dl.sueldo, dl.jornada_parcial,
                dl.provincia_id AS provincia_trabajo_id,
                p_res.nombre_provincia AS provincia_residencia,
                p_trab.nombre_provincia AS provincia_trabajo
            FROM " . $this->table_name . " e
            LEFT JOIN datos_laborales dl ON e.id = dl.empleado_id
            LEFT JOIN Provincia p_res ON e.provincia_id = p_res.id
            LEFT JOIN Provincia p_trab ON dl.provincia_id = p_trab.id
            ORDER BY e.fecha_creacion DESC
        ";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function readOne() {
        $query = "
            SELECT 
                e.id, e.nombres, e.apellidos, e.cedula,
                e.provincia_id, e.fecha_nacimiento, e.email,
                e.observaciones, e.fotografia, e.fecha_creacion,
                dl.fecha_ingreso, dl.cargo, dl.departamento,
                dl.sueldo, dl.jornada_parcial,
                dl.provincia_id AS provincia_trabajo_id,
                p_res.nombre_provincia AS provincia_residencia,
                p_trab.nombre_provincia AS provincia_trabajo
            FROM " . $this->table_name . " e
            LEFT JOIN datos_laborales dl ON e.id = dl.empleado_id
            LEFT JOIN Provincia p_res ON e.provincia_id = p_res.id
            LEFT JOIN Provincia p_trab ON dl.provincia_id = p_trab.id
            WHERE e.id = ?
            LIMIT 1
        ";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        $stmt->execute();
        return $stmt;
    }

    public function create() {
        $this->conn->beginTransaction();
        try {
            $query = "
                INSERT INTO " . $this->table_name . "
                (nombres, apellidos, cedula, provincia_id, fecha_nacimiento, email, observaciones)
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([
                htmlspecialchars(strip_tags($this->nombres)),
                htmlspecialchars(strip_tags($this->apellidos)),
                htmlspecialchars(strip_tags($this->cedula)),
                $this->provincia_id ?: null,
                $this->fecha_nacimiento ?: null,
                htmlspecialchars(strip_tags($this->email)),
                htmlspecialchars(strip_tags($this->observaciones))
            ]);

            $empleado_id = $this->conn->lastInsertId();

            $query2 = "
                INSERT INTO datos_laborales
                (empleado_id, fecha_ingreso, cargo, departamento, provincia_id, sueldo, jornada_parcial, observaciones)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            ";
            $stmt2 = $this->conn->prepare($query2);
            $stmt2->execute([
                $empleado_id,
                $this->fecha_ingreso ?: null,
                htmlspecialchars(strip_tags($this->cargo)),
                htmlspecialchars(strip_tags($this->departamento)),
                $this->provincia_trabajo_id ?: null,
                $this->sueldo ?: null,
                isset($this->jornada_parcial) ? (int)$this->jornada_parcial : 0,
                htmlspecialchars(strip_tags($this->observaciones))
            ]);

            $this->conn->commit();
            return true;
        } catch (Exception $e) {
            $this->conn->rollBack();
            return false;
        }
    }

    public function update() {
        $this->conn->beginTransaction();
        try {
            $query = "
                UPDATE " . $this->table_name . "
                SET nombres=?, apellidos=?, cedula=?, provincia_id=?,
                    fecha_nacimiento=?, email=?, observaciones=?
                WHERE id=?
            ";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([
                htmlspecialchars(strip_tags($this->nombres)),
                htmlspecialchars(strip_tags($this->apellidos)),
                htmlspecialchars(strip_tags($this->cedula)),
                $this->provincia_id ?: null,
                $this->fecha_nacimiento ?: null,
                htmlspecialchars(strip_tags($this->email)),
                htmlspecialchars(strip_tags($this->observaciones)),
                $this->id
            ]);

            $query2 = "
                UPDATE datos_laborales
                SET fecha_ingreso=?, cargo=?, departamento=?,
                    provincia_id=?, sueldo=?, jornada_parcial=?, observaciones=?
                WHERE empleado_id=?
            ";
            $stmt2 = $this->conn->prepare($query2);
            $stmt2->execute([
                $this->fecha_ingreso ?: null,
                htmlspecialchars(strip_tags($this->cargo)),
                htmlspecialchars(strip_tags($this->departamento)),
                $this->provincia_trabajo_id ?: null,
                $this->sueldo ?: null,
                isset($this->jornada_parcial) ? (int)$this->jornada_parcial : 0,
                htmlspecialchars(strip_tags($this->observaciones)),
                $this->id
            ]);

            $this->conn->commit();
            return true;
        } catch (Exception $e) {
            $this->conn->rollBack();
            return false;
        }
    }

    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        return $stmt->execute();
    }
}
?>
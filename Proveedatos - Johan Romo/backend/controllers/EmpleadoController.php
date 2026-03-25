<?php
class EmpleadoController {
    private $empleado;

    public function __construct($db) {
        require_once 'models/Empleado.php';
        $this->empleado = new Empleado($db);
    }

    public function procesarPeticion($metodo) {
        switch ($metodo) {
            case 'GET':
                $this->obtener();
                break;
            case 'POST':
                $this->crear();
                break;
            case 'PUT':
                $this->actualizar();
                break;
            case 'DELETE':
                $this->eliminar();
                break;
            default:
                http_response_code(405);
                echo json_encode(array("mensaje" => "Método no permitido."));
                break;
        }
    }

    private function obtener() {
        $id = isset($_GET['id']) ? $_GET['id'] : null;
        if (!empty($id) && $id != 'all') {
            $this->empleado->id = $id;
            $stmt = $this->empleado->readOne();
            $num = $stmt->rowCount();
            if ($num > 0) {
                $row = $stmt->fetch(PDO::FETCH_ASSOC);
                $emp_arr = array(
                    "id" => $row['id'],
                    "nombres" => $row['nombres'],
                    "apellidos" => $row['apellidos'],
                    "cedula" => $row['cedula'],
                    "provincia_id" => $row['provincia_id'],
                    "fecha_nacimiento" => $row['fecha_nacimiento'],
                    "email" => $row['email'],
                    "observaciones" => $row['observaciones'],
                    "fotografia" => $row['fotografia'],
                    "fecha_creacion" => $row['fecha_creacion'],

                    "fecha_ingreso" => $row['fecha_ingreso'],
                    "cargo" => $row['cargo'],
                    "departamento" => $row['departamento'],
                    "provincia_id_trabajo" => $row['provincia_trabajo_id'],
                    "nombre_provincia_residencia" => $row['provincia_residencia'],
                    "nombre_provincia_trabajo" => $row['provincia_trabajo'],
                    "sueldo" => $row['sueldo'] !== null ? floatval($row['sueldo']) : null,
                    "jornada_parcial" => $row['jornada_parcial'],
                    "observaciones_laborales" => $row['observaciones']
                );
                http_response_code(200);
                echo json_encode($emp_arr);
            } else {
                http_response_code(404);
                echo json_encode(array("mensaje" => "El empleado no existe."));
            }
        } else {
            $stmt = $this->empleado->read();
            $num = $stmt->rowCount();
            if ($num > 0) {
                $empleados_arr = array();
                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    extract($row);
                    $empleado_item = array(
                        "id" => $id,
                        "nombres" => $nombres,
                        "apellidos" => $apellidos,
                        "cedula" => $cedula,
                        "provincia_id" => $provincia_id,
                        "nombre_provincia_residencia" => $provincia_residencia,
                        "fecha_nacimiento" => $fecha_nacimiento,
                        "email" => $email,
                        "observaciones" => $observaciones,
                        "fotografia" => $fotografia,
                        "fecha_creacion" => $fecha_creacion,

                        "fecha_ingreso" => $fecha_ingreso,
                        "cargo" => $cargo,
                        "departamento" => $departamento,
                        "provincia_id_trabajo" => $provincia_trabajo_id,
                        "nombre_provincia_trabajo" => $provincia_trabajo,
                        "sueldo" => $sueldo,
                        "jornada_parcial" => $jornada_parcial,
                        "observaciones_laborales" => $observaciones
                    );
                    array_push($empleados_arr, $empleado_item);
                }
                http_response_code(200);
                echo json_encode($empleados_arr);
            } else {
                http_response_code(404);
                echo json_encode(array("mensaje" => "No se encontraron empleados."));
            }
        }
    }

    private function crear() {
        $data = json_decode(file_get_contents("php://input"));
        if (!empty($data->nombres) && !empty($data->apellidos) && !empty($data->cedula)) {
            $this->empleado->nombres = $data->nombres;
            $this->empleado->apellidos = $data->apellidos;
            $this->empleado->cedula = $data->cedula;
            $this->empleado->provincia_id = isset($data->provincia_id) ? $data->provincia_id : null;
            $this->empleado->fecha_nacimiento = isset($data->fecha_nacimiento) ? $data->fecha_nacimiento : null;
            $this->empleado->email = isset($data->email) ? $data->email : null;
            $this->empleado->observaciones = isset($data->observaciones) ? $data->observaciones : null;
            $this->empleado->fotografia = isset($data->fotografia) ? $data->fotografia : null;

            $this->empleado->fecha_ingreso = isset($data->fecha_ingreso) ? $data->fecha_ingreso : null;
            $this->empleado->cargo = isset($data->cargo) ? $data->cargo : null;
            $this->empleado->departamento = isset($data->departamento) ? $data->departamento : null;
            $this->empleado->provincia_trabajo_id = isset($data->provincia_id_trabajo) ? $data->provincia_id_trabajo : null;
            $this->empleado->sueldo = isset($data->sueldo) ? $data->sueldo : null;
            $this->empleado->jornada_parcial = !empty($data->jornada_parcial) ? true : false;

            if ($this->empleado->create()) {
                http_response_code(201);
                echo json_encode(array("mensaje" => "Empleado creado exitosamente."));
            } else {
                http_response_code(503);
                echo json_encode(array("mensaje" => "No se pudo crear el empleado."));
            }
        } else {
            http_response_code(400);
            echo json_encode(array("mensaje" => "Datos incompletos. Nombres, apellidos y cédula son requeridos."));
        }
    }

    private function actualizar() {
        $data = json_decode(file_get_contents("php://input"));
        if (!empty($data->id) && !empty($data->nombres) && !empty($data->apellidos) && !empty($data->cedula)) {
            $this->empleado->id = $data->id;
            
            $this->empleado->nombres = $data->nombres;
            $this->empleado->apellidos = $data->apellidos;
            $this->empleado->cedula = $data->cedula;
            $this->empleado->provincia_id = isset($data->provincia_id) ? $data->provincia_id : null;
            $this->empleado->fecha_nacimiento = isset($data->fecha_nacimiento) ? $data->fecha_nacimiento : null;
            $this->empleado->email = isset($data->email) ? $data->email : null;
            $this->empleado->observaciones = isset($data->observaciones) ? $data->observaciones : null;
            $this->empleado->fotografia = isset($data->fotografia) ? $data->fotografia : null;

            $this->empleado->fecha_ingreso = isset($data->fecha_ingreso) ? $data->fecha_ingreso : null;
            $this->empleado->cargo = isset($data->cargo) ? $data->cargo : null;
            $this->empleado->departamento = isset($data->departamento) ? $data->departamento : null;
            $this->empleado->provincia_trabajo_id = isset($data->provincia_id_trabajo) ? $data->provincia_id_trabajo : null;
            $this->empleado->sueldo = isset($data->sueldo) ? $data->sueldo : null;
            $this->empleado->jornada_parcial = !empty($data->jornada_parcial) ? true : false;

            if ($this->empleado->update()) {
                http_response_code(200);
                echo json_encode(array("mensaje" => "Empleado actualizado exitosamente."));
            } else {
                http_response_code(503);
                echo json_encode(array("mensaje" => "No se pudo actualizar el empleado."));
            }
        } else {
            http_response_code(400);
            echo json_encode(array("mensaje" => "Datos incompletos para actualizar."));
        }
    }

    private function eliminar() {
        $data = json_decode(file_get_contents("php://input"));
        if (!empty($data->id)) {
            $this->empleado->id = $data->id;
            if ($this->empleado->delete()) {
                http_response_code(200);
                echo json_encode(array("mensaje" => "Empleado eliminado."));
            } else {
                http_response_code(503);
                echo json_encode(array("mensaje" => "No se pudo eliminar el empleado."));
            }
        } else {
            http_response_code(400);
            echo json_encode(array("mensaje" => "No se proporcionó el ID para eliminar."));
        }
    }
}
?>
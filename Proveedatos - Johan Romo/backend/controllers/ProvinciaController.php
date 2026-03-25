<?php
class ProvinciaController {
    private $provincia;

    public function __construct($db) {
        require_once 'models/Provincia.php';
        $this->provincia = new Provincia($db);
    }

    public function procesarPeticion($metodo) {
        if ($metodo == 'GET') {
            $stmt = $this->provincia->read();
            $num = $stmt->rowCount();
            if ($num > 0) {
                $provincias_arr = array();
                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    extract($row);
                    $provincia_item = array(
                        "id" => $id,
                        "nombre_provincia" => $nombre_provincia,
                        "capital_provincia" => $capital_provincia
                    );
                    array_push($provincias_arr, $provincia_item);
                }
                http_response_code(200);
                echo json_encode($provincias_arr);
            } else {
                http_response_code(404);
                echo json_encode(array("mensaje" => "No se encontraron provincias."));
            }
        } else {
            http_response_code(405); // Method Not Allowed
            echo json_encode(array("mensaje" => "Método no permitido."));
        }
    }
}
?>

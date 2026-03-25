<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, GET, PUT, DELETE");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once 'config/Database.php';
include_once 'controllers/ProvinciaController.php';
include_once 'controllers/EmpleadoController.php';
include_once 'controllers/DashboardController.php';

$database = new Database();
$db = $database->getConnection();

$accion = isset($_GET['action']) ? $_GET['action'] : '';
$metodo = $_SERVER['REQUEST_METHOD'];

switch ($accion) {
    case 'dashboard':
        $controlador = new DashboardController($db);
        $controlador->procesarPeticion($metodo);
        break;

    case 'provinces':
        $controlador = new ProvinciaController($db);
        $controlador->procesarPeticion($metodo);
        break;

    case 'employees':
        $controlador = new EmpleadoController($db);
        $controlador->procesarPeticion($metodo);
        break;

    default:
        http_response_code(404);
        echo json_encode(array("mensaje" => "Ruta API no encontrada."));
        break;
}
?>

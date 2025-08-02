<?php
include(__DIR__ . '/includes/Empleado.php');
include(__DIR__ . '/includes/Database.php');

$database = new Database();
$db = $database->getConnection();
$empleado = new Empleado($db);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $id = $_POST['id'];
  $empleado->id = $id;
  if ($empleado->delete()) {
    $respuesta = ['estado' => 'ok'];
    ob_clean();
    header('Content-Type: application/json');
    echo json_encode($respuesta);
    die();
    } else {
        $respuesta = ['estado' => 'error'];;
        ob_clean();
        header('Content-Type: application/json');
        echo json_encode($respuesta);
        die();
    }
} else {
    $respuesta = ['estado' => 'error'];
    ob_clean();
    header('Content-Type: application/json');
    echo json_encode($respuesta);
    die();
}
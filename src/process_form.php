<?php 


$mostrar_error = false;
$error = "";

// var_dump($_POST);

if(
    (isset($_POST['nombre']) && $_POST['nombre'] !== "") && 
    (isset($_POST['email']) && $_POST['email'] !== "") && 
    (isset($_POST['sexo']) && $_POST['sexo'] !== "") && 
    (isset($_POST['area_id']) && $_POST['area_id'] !== "") && 
    (isset($_POST['descripcion']) && $_POST['descripcion'] !== "") && 
    (isset($_POST['roles']) && $_POST['roles'] !== "")) {
    $validaciones = new Validaciones();
    $mostrar_error = true;
    if(
        !$validaciones->validar_email($_POST['email']) ||
        !$validaciones->validar_nombre($_POST['nombre'])
    ) {
        $error = $Erros->error_snipet("Error al crear empleado: verifique que los datos sean correctos");
    } else {
        $empleado->nombre = $_POST['nombre'];
        $empleado->sexo = $_POST['sexo'];
        $empleado->area_id = $_POST['area_id'];
        $empleado->boletin = isset($_POST['boletin']) && $_POST['boletin'] !== "" ? 1 : 0;
        $empleado->descripcion = $_POST['descripcion'];
        $empleado->roles = $_POST['roles'];
        if (isset($_POST['id'])) {
            if ($empleado->update()) {
                $error = $Erros->success_snipet("Empleado actualizado con exito");
            } else {
                $error = $Erros->error_snipet("Error al actualizar empleado");
            }
        } else {

            $empleado->email = $_POST['email'];
            if ($empleado->create()) {
                $error = $Erros->success_snipet("Empleado creado con exito");
                $_POST = array();
            } else {
                $error = $Erros->error_snipet("Error al crear empleado");
            }
        }
    }
    
} else {
    if (!empty($_POST)) {
        $mostrar_error = true;
        $error = $Erros->error_snipet("Todos los campos son obligatorios");
    }
}
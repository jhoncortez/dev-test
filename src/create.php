<?php 

// phpinfo();

include(__DIR__ . '/includes/Database.php');
include(__DIR__ . '/includes/Empleado.php');
include(__DIR__ . '/includes/Area.php');
require_once(__DIR__ . '/includes/Rol.php');
include (__DIR__ . '/includes/validations.php');
include (__DIR__ . '/utils/errors_messages.php');

$database = new Database();
$db = $database->getConnection();
// var_dump($db);
$empleado = new Empleado($db);
$area = new Area($db);
$Rol = new Rol($db);
$Erros = new ErrorMessages();

$areas = $area->get_areas();
$roles = $Rol->get_roles();

include(__DIR__ . '/process_form.php');

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>

<link rel="stylesheet" href="/assets/css/style.css">

<body>
    <div class="container">
        <span class="msg obligatorio">Los campos con asteriscos (*) son obligatorios</span>
        <form action="" method="post">
            <div class="form-group">
                <div class="form-column">
                <label for="nombre">Nombre completo*</label>
                </div>
                <div class="form-column">
                <input id="nombre" type="text" name="nombre" placeholder="Nombre" <?php if($mostrar_error && isset($_POST['nombre'])) { echo "value='" . $_POST['nombre'] . "'"; } ?>>
                </div>
            </div>
            <div class="form-group">
                <div class="form-column">
                <label for="email">Correo electronico*</label>
                </div>
                <div class="form-column">
                <input id="email" type="text" name="email" placeholder="Email" <?php if($mostrar_error && isset($_POST['email'])) { echo "value='" . $_POST['email'] . "'"; } ?>>
                </div>
            </div>
            <div class="form-group">
                <div class="form-column">
                <label for="sexo">Sexo*</label>
                </div>
                <div class="form-column">
                <input type="radio" name="sexo" value="M" <?php if($mostrar_error && isset($_POST['sexo']) && $_POST['sexo'] === "M") { echo "checked"; } ?>>Masculino
                <input type="radio" name="sexo" value="F" <?php if($mostrar_error && isset($_POST['sexo']) && $_POST['sexo'] === "F") { echo "checked"; } ?>>Femenino
                </div>
            </div>
            <div class="form-group">
                <div class="form-column">
                <label for="area_id">Area*</label>
                </div>
                <div class="form-column">
                <select id="area_id" name="area_id">
                    <?php foreach ($areas as $area) { ?>
                    <option value="<?php echo $area['id']; ?>" <?php if($mostrar_error && isset($_POST['area_id']) && $_POST['area_id'] === $area['id']) { echo "selected"; } ?>><?php echo $area['nombre']; ?></option>
                    <?php } ?>
                </select>
                </div>
            </div>
            <div class="form-group">
                <div class="form-column">
                <label for="descripcion">Descripcion*</label>
                </div>
                <div class="form-column">
                <textarea id="descripcion" name="descripcion" placeholder="Descripcion" <?php if($mostrar_error && isset($_POST['descripcion'])) { echo "value='" . $_POST['descripcion'] . "'"; } ?>></textarea>
                </div>
            </div>
            <div class="form-group">
                <div class="form-column">
                <label for="boletin"></label>
                </div>
                <div class="form-column">
                <input type="checkbox" name="boletin" value="1"> Deseo recibir boletin informativo
                </div>
            </div>
            <div class="form-group">
                <div class="form-column">
                <label for="roles">Roles*</label>
                </div>
                <div class="form-column">
                    <?php foreach ($roles as $rol) { ?>
                        <input type="checkbox" name="roles[]" value="<?php echo $rol['id']; ?>" <?php if($mostrar_error && isset($_POST['roles']) && in_array($rol['id'], $_POST['roles'])) { echo "checked"; } ?>><?php echo $rol['nombre']; ?><br>
                    <?php } ?>
                </div>
            </div>
            <div class="form-group">
                <div class="form-column"></div>
                <div class="form-column">
                <button id="guardar" type="submit">Guardar</button>
                </div>
            </div>
            <?php if($mostrar_error) {
                echo $error;
            } ?>
        </form>
    </div>
</body>
</html>
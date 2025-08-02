
<?php
// phpinfo();

include(__DIR__ . '/includes/Empleado.php');
include(__DIR__ . '/includes/Database.php');

$database = new Database();
$db = $database->getConnection();
// var_dump($db);
$empleado = new Empleado($db);
$empleados = $empleado->get_empleados();
// echo "<pre>";
// // print_r($empleados);
// echo "</pre>";
ob_start()
?>


<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Lista de empleados</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css" integrity="sha512-DxV+EoADOkOygM4IR9yXP8Sb2qwgidEmeqAEmDKIOfPRQZOWbXCzLC6vjbZyy0vPisbH2SyW27+ddLVCN+OMzQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        table, th, td {
            border: 1px solid black;
        }
        .container {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }
    </style>
</head>

<body>

    <div class="container">
        <a href="create.php">Agregar empleados</a>
        <table>
            <tr>
                <th>Id</th>
                <th>Nombre</th>
                <th>Email</th>
                <th>Sexo</th>
                <th>Area</th>
                <th>Boletin</th>
                <th>Descripcion</th>
                <th>Modificar</th>
                <th>Eliminar</th>
            </tr>
            <?php foreach ($empleados as $empleado) { ?>
                <tr>
                    <td><?php echo $empleado['id']; ?><input type="hidden" name="id" value="<?php echo $empleado['id']; ?>"></td>
                    <td><?php echo $empleado['nombre']; ?></td>
                    <td><?php echo $empleado['email']; ?></td>
                    <td><?php echo $empleado['sexo']; ?></td>
                    <td><?php echo $empleado['area']; ?></td>
                    <td><?php echo $empleado['boletin'] == 1 ? "Sí" : "No"; ?></td>
                    <td><?php echo $empleado['descripcion']; ?></td>
                    <td><a href="edit.php?id=<?php echo $empleado['id']; ?>">Modificar</a></td>
                    <td><a href="#" onclick="eliminarEmpleado(<?php echo $empleado['id']; ?>)">
                        <i class="fa-solid fa-trash"></i>
                    </a></td>
                </tr>
            <?php } ?>
        </table>
        </table>
    </div>
    <script src="assets/js/scripts.js"></script>
</body>
</html>
<?php

ob_end_flush();

?>
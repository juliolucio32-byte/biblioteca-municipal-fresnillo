<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Conexion del Formulario X a una BD</title>
    <style>
        body {
            background-color: RGBA(250, 219, 219);
            font-family: Arial, sans-serif;
        }
    </style>
<head>
    <title>Conexion del Formulario X a una BD</title>
</head>
<body>
    
</style>
<?php 
    require('conexionFormularioX.php');
    // Nombre: Lorena Santana Martinez
    // Desarrolla aplicaciones Web con conexión a bases de datos
    $id = $_POST['id'];
    $nombre = $_POST['nombre'];
    $edad = $_POST['edad'];
    $telefono = $_POST['telefono'];
    $domicilio = $_POST['domicilio'];

    $query = "UPDATE prolore SET `nombre` = '$nombre', `edad` = '$edad', `telefono` = '$telefono', `domicilio` = '$domicilio' WHERE id = '$id'";
    $resultado = $mysqli->query($query);

    if ($resultado) {
        echo "<br/>   VERIFICACION DE DATOS";
        echo "<br><br>";
        echo "<br/>   Tu Numero de registro es: " . $id;
        echo "<br>";
        echo "<br/>   Tu nombre es: " . $nombre;
        echo "<br>";
        echo "<br/>   Tu telefono es: " . $telefono;
        echo "<br>";
        echo "<br/>   tu edad es: " . $edad;
        echo "<br>";
        echo "<br/>   Tu domicilio es: " . $domicilio;
        echo "<br><br>";
        echo "<br/>   Los datos han sido grabados en BD con exito";
        echo "<br><br>";
        echo "<br/>   Tus datos han sido actualizados";
        echo "<br><br>";
    } else {
        echo "<br/>   Error al actualizar en BD: " . $mysqli->error;
    }
?>
<h2><a href="CAMBIOSFormularioX.php">REGRESAR A REALIZAR OTRO CAMBIO</a></h2>
<h2><a href="index.php">REGRESAR A MENU PRINCIPAL</a></h2>
</body>
</html>
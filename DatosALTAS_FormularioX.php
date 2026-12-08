<!DOCTYPE html>
<head>
    <title>EJEMPLO DE MUESTRA DE REGISTRO DADO DE ALTA a una BD</title>
</head>
<body>
<style>
    body {
        background-color: #FADBDB;
    }
</style>
<?php
    // Nombre: Lorena Santana Martinez
    // Desarrolla aplicaciones Web con conexión a bases de datos
    $id = $_POST["id"];
    $nombre = $_POST["nombre"];
    $telefono = $_POST["telefono"];
    $edad = $_POST["edad"];
    $domicilio = $_POST["domicilio"];

    require('conexionFormularioX.php'); // Manda llamar el programa de conexión

    // Envia la informacion respetando el orden de las columnas en HeidiSQL
    $query = "INSERT INTO prolore (`nombre`, `edad`, `telefono`, `domicilio`, `id`) VALUES ('$nombre', '$edad', '$telefono', '$domicilio', '$id')";
    $resultado = $mysqli->query($query);

    if ($resultado) {
        // Muestra los datos en pantalla
        echo "<br/>   VERIFICACION DE DATOS";
        echo "<br><br>";
        echo "<br/>   Tu Numero de registro es: " . $id;
        echo "<br>";
        echo "<br/>   Tu nombre es: " . $nombre;
        echo "<br>";
        echo "<br/>   Tu numero de telefono es: " . $telefono;
        echo "<br>";
        echo "<br/>   Tu edad es: " . $edad;
        echo "<br>";
        echo "<br/>   Tu domicilio es: " . $domicilio;
        echo "<br><br>";
        echo "<br/>   Los datos han sido grabados en BD con exito";
    } else {
        echo "<br/>   Error al guardar en BD: " . $mysqli->error;
    }
?>
<center>
    <h2><a href="ALTASFormularioX.php">REGRESAR A DAR DE ALTA OTRO REGISTRO</a></h2>
    <h2><a href="index.php">REGRESAR AL MENU</a></h2>
</center>
</body>
</html>
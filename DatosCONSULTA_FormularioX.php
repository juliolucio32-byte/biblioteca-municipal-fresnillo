<!DOCTYPE html>
<html lang="es">
<head>
    <title>EJEMPLO consultas de BD HeidiSQL</title>
    <meta charset="utf-8">
    <style>
        body {
            background-color: RGBA(255, 255, 204);
            font-family: Arial, sans-serif;
        }
    </style>
</head>
<body>

<?php
    require('conexionFormularioX.php');
    $nams = $_POST['nombre'];
    
    // Consultamos directamente en tu tabla prolore
    $query = "SELECT * FROM prolore WHERE nombre = '$nams'";
    $resultado = $mysqli->query($query);		
    $row4 = $resultado->fetch_assoc();
?>

    <h3>EJEMPLO CONSULTAS</h3>

<?php
    if (!$row4) {
        echo "<b>NO EXISTE ESTE REGISTRO</b><br/><br/>";
    } else {
        echo "NUMERO DE REGISTRO (ID): " . $row4['id'] . "<br/><br/>";
        echo "NOMBRE COMPLETO: " . $row4['nombre'] . "<br/><br/>";
        echo "EDAD: " . $row4['edad'] . "<br/><br/>";
        echo "TELEFONO: " . $row4['telefono'] . "<br/><br/>";
        echo "DOMICILIO: " . $row4['domicilio'] . "<br/><br/>";
    }
?>
 
    <h2><a href="CONSULTAFormularioX.php">REGRESAR A CONSULTAS</a></h2>	
    <h2><a href="index.php">REGRESAR A MENU PRINCIPAL</a></h2>	

</body> 
</html>
<!DOCTYPE html>
<head>
		<title>EJEMPLO DE MUESTRA DE REGISTRO DADO DE  BAJAS</title>
	</head>
<body>

<H1> BAJAS DE REGISTRO</H1>
<style>
	body {
		background-color: RGBA(175,140,150);
	}
</style>
<?php
	//La informacion siguiente hay que verla de tu computadora  IP= localhost, 
	//Usuario=root,  contraseña="" y nombre base de datos=ProyectoUnidad3 
	$DB = require('conexionFormularioX.php');
	$name = $_POST['nombre'];
			
	$query = "DELETE FROM prolore where nombre = '$name' ;";
		    
 $resultado = $mysqli->query($query);		
  
 if ( $resultado > 0)
 {
	 echo "EL REGISTRO FUE BORRADO DE LA BASE DE DATOS" ."<br/>" ."<br/>";
 }
 
?>

<?php
 echo "NOMBRE : " . "<br/>" ;
 echo $row4['nombre']. "<br/>";
 echo "EDAD: " . "<br/>" ;
 echo $row4['edad']. "<br/>";
 echo "TELEFONO: ". "<br/>";
 echo $row4['telefono']. "<br/>";
 echo "DOMICILIO: ". "<br/>";
 echo $row4['domicilio']. "<br/>";
 echo "ID: ". "<br/>";
 echo $row4['id']. "<br/>";

 
 ?>
  <h2><a href="BAJASFormularioX.php">PROGRAMA DE BAJAS DE UN REGISTRO EN  BD HehidiSQL </a></h2>	

<h2><a href="index.php">REGRESAR A MENU PRINCIPAL </a></h2>	
</body> 
</html>

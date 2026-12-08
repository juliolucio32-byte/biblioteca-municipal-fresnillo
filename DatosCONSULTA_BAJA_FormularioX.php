<!DOCTYPE html>
	<head>
		<title> EJEMPLO consultas para la baja de un registro en  BD HehidiSQL</title>
		<meta charset="utf-8">
	</head>
	<body>
		
<style>
	body {
		background-color: RGBA(175,140,150);
	}
</style>
<?php
	   require('conexionFormularioX.php');
       $nams = $_POST['nombre'];
		$query = "select * from  prolore where nombre = '$nams' ;";
 $resultado=$mysqli->query($query);		
 $row4 = $resultado ->fetch_assoc();
  if ($row4['nombre'] == "")
 {
	 echo "NO EXISTE ESTE REGISTRO";
 }

?>
</html >
	<head>
		<title>Ejemplo conexion consultas</title>
	</head>
<body>

<H3> CONSULTA REGISTRO PARA DAR DE BAJA</H3>
<?php
echo "NUMERO REGISTRO :";
echo $idr = $row4['id'];
echo  "<br/><br/>";

echo "NOMBRE :";
echo $nom = $row4['nombre'];
echo  "<br/><br/>";
  
 echo "TELEFONO :";
 echo $nc= $row4['telefono'] ;
 echo  "<br/><br/>";
 
 echo "DOMICILIO :";
 echo $gr= $row4['domicilio'] ;
 echo  "<br/><br/>";
 
 echo "EDAD  :";
 echo $esp = $row4['especialidad'];
 echo  "<br/><br/>";
 
?>
<h2><a href="BAJASFormularioX.php">PROGRAMA DE BAJAS DE UN REGISTRO EN  BD HehidiSQL </a></h2>	

<h2><a href="index.php">REGRESAR A MENU PRINCIPAL </a></h2>		
</body> 
</html>

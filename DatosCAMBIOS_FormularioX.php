!DOCTYPE html>
	<head>
	<title>EJEMPLO DATOS CAMBIOS de  BD HehidiSQL</title>
	<meta charset="utf-8">
	</head>
	<body>
	<style>
	body {
	     background-color: RGBA(250, 219, 219);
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
<H2>REGISTRO ENCONTRADO</H2>
<?php
  echo "NUMERO REGISTRO :";
  echo $idr = $row4['id'];
  echo  "<br/>";
  echo "NOMBRE :";
  echo $nom = $row4['nombre'];
  echo  "<br/>";
  echo "TELEFONO :";
  echo $nc= $row4['telefono'] ;
  echo  "<br/>";
  echo "EDAD :";
  echo $gr= $row4['edad'] ;
  echo  "<br/>";
  echo "DOMICILIO  :";
  echo $esp = $row4['domicilio'];
  echo  "<br/>";
 
?>
 <form action="ActualizateFormularioX.php" method="post" class="form_contact" onsubmit="return checkSubmit();" >
        <h2>ACTUALIZAR DATOS DE REGISTRO </h2>
	    <label for="NOM">No de registro</label>
	    <input type="text" id="id" name="id" value="<?php echo $idr ;?>"   >
		<br><br>
		<label for="NOM">Nombre </label>
        <input type="text" id="nombre" name="nombre" value="<?php echo $nom;?>"   >
		<br><br>
		<label for="TEL">Telefono </label>
		<input type="text" id="telefono" name="telefono" value="<?php echo $nc;?>"   >
		<br><br>
	    <label for="EDA">Edad</label>
		<input type="text" id="edad" name="edad" value="<?php echo $gr;?>"   >
	    <br><br>
		<label for="DOM">Domicilio</label>
		<input type="text" id="domicilio" name="domicilio" value="<?php echo $esp;?>"   >
		<br><br>
        <input type="submit" onclick="alert(Espera tu registro esta siendo procesado presiona aceptar!')" value="Actualizar Registro" id="btnSend" ><br><br>
 </form>		
<h2><a href="CAMBIOSFormularioX.php">REGRESAR A CAMBIOS </a></h2>	
<h2><a href="index.php">REGRESAR A MENU PRINCIPAL </a></h2>	
</body> 
</html>

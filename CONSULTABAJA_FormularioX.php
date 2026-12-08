<!DOCTYPE html>
	<head>
		<title>EJEMPLO consultas de REGISTRO PARA BORRAR DE UNA BD HehidiSQL</title>
		<meta charset="utf-8">
	</head>
	<body>
<style>
	body {
	background-color: RGBA(175,140,150);
	}
</style>
<form   action="DatosCONSULTA_BAJA_FormularioX.php" method="post" enctype = "multipart/form-data" >
 <table style="text-align: left; width: 100%;" cellpadding="3" rules="rows">
 <tbody>
     <h3> <label for="names">Ingresar nombre del alumno que deseas Consultar para la BAJA</label></h3>
	 <input type="text" id= "names" name ="nombre" ><br><br>
	 <input type="submit"  value="Consultar" id="btnSend" >
	  <input type="reset" value="Restablecer" /></td>
	  <br/> <br/>
	  <h2><a href="BAJASFormularioX.php">REGRESAR A PANTALLA DE BAJAS </a></h2>	
</form>
	<?php 	
	//Nombre: Lorena Santana Martinez
	//Desarrolla aplicaciones Web con conexión a bases de datos
    //Este programa es un ejemplo de CONSULTA de registros para ser borrados
	//Los cuales los va a mostrar o borrar de la BD creada en HeidiSQL
	?>
	</body> 
</html>

<!DOCTYPE html>
	<head>
	<title>EJEMPLO cambios de  BD HehidiSQL con un Formulario </title>
	<meta charset="utf-8">
	</head>
	<body>
		
<style>
	body {
		
			background-color: RGBA(250, 219, 219);
	}
</style>
<form   action="DatosCAMBIOS_FormularioX.php" method="post" enctype = "multipart/form-data" >

 <table style="text-align: left; width: 100%;" cellpadding="3" rules="rows">
 <tbody>
    <h3> <label for="names">Ingresar nombre persona que deseas realizarle el cambios</label></h3>
	<input type="text" id= "names" name ="nombre" ><br><br>
	<input type="submit"  value="Consultar" id="btnSend" >
	<input type="reset" value="Restablecer" /></td>
	<br/> <br/>
	<h2><a href="index.php">REGRESAR AL MENU</a></h2>
       
</form>
	
<?php 	
	//Nombre: Lorena Santana Martinez
	//Desarrolla aplicaciones Web con conexión a bases de datos
    //Este programa es un ejemplo de CAMBIOS de registros
	//Los cuales los va a mostrar y almacenar en una BD creada en HeidiSQL
	?>
	</body> 
</html> 

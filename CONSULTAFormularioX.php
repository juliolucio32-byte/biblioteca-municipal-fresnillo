<!DOCTYPE html>
	<head>
		<title>EJEMPLO consultas de  BD HehidiSQL con un Formulario </title>
		<meta charset="utf-8">
	</head>
<style>
<body> {
        background-color: #f5f1eb;
        color: #1b2631;
        font-family: Arial, sans-serif;
    }
    a {
        color: #a93226;
    }
</style>
<form   action="DatosCONSULTA_FormularioX.php" method="post" enctype = "multipart/form-data" >

 <table style="text-align: left; width: 100%;" cellpadding="3" rules="rows">
 <tbody>
     <h3> <label for="names">Ingresar nombre de la persona que deseas Consultar</label></h3>
	 <input type="text" id= "names" name ="nombre" ><br><br>
	 
	 <input type="submit"  value="Consultar" id="btnSend" >
	  <input type="reset" value="Restablecer" /></td>
	  
	  <br/> <br/>
	  <h2><a href="index.php">REGRESAR AL MENU</a></h2>
       
	  
</form>
	<?php 	
	//Nombre: Lorena Santana Martinez
	//Desarrolla aplicaciones Web con conexión a bases de datos
    //Este programa es un ejemplo de CONSULTA de registros
	//Los cuales los va a mostrar y almacenar en una BD creada en HeidiSQL
	?>
	</body> 
</html>

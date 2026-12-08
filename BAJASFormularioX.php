<!DOCTYPE html>
	<head>
	<title>EJEMPLO PROGRAMA DE BAJAS DE UN REGISTRO EN  BD HehidiSQL</title>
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
<form   action="DatosBAJAS_FormularioX.php" method="post" enctype = "multipart/form-data" >
 <table style="text-align: left; width: 100%;" cellpadding="3" rules="rows">
 <tbody>
 	<h3> <label for="names">Ingresar nombre del alumno que deseas borrar</label></h3>
	 <input type="text" name = "nombre" ><br><br>
 	 "ESTAS SEGURO DE BORRAR EL REGISTRO"  
	 <img src="eliminar2.png" alt="Bote de basura" style="width: 60px; height: auto; vertical-align: middle;">
<br><br>
	 <input type="submit"  value="SI  BORRAR " id="btnSend" >
	   <input type="reset" value="NO  BORRAR" /></td>
<h2><a href="CONSULTABAJA_FormularioX.php">DAR CLIC PARA CONSULTAR DATOS REGISTRO ANTES DE BORRAR </a></h2>   
</form>
	 <?php 	
	?>
	</body> 
</html>


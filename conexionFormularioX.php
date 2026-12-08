
<?php
	//La informacion siguiente hay que verla de tu computadora  IP= localhost, 
	//Usuario=root,  contraseña="" y nombre base de datos=cbdunidad3 
	$mysqli=new mysqli("localhost","root","","cbdunidad3");   
	
	if(mysqli_connect_errno()){
		echo 'Conexion no responde : ', mysqli_connect_error();
		exit();
	}
?> 

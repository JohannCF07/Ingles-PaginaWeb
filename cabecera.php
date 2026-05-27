



<?php

session_start();
if ( isset($_SESSION['usuario'])!="johann"){ 
    header("location:login.php");           
}                                           

?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
</head>
<body>

	<div class="container"> 
		<header class="header">
		
		<div class="header__inicio">
			<div class="header__inicio-img">
				<img src="https://imgur.com/ahZPPHX.png">
			</div>
			<div class="header__inicio-links"> 
				<a href="index.php">INICIO</a>
				<a href="correo.php">TRABAJOS</a>
				<a href="cerrar.php">CIERRE</a>
			</div>
		</div>

</body>
</html>
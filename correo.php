<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
	<link rel="stylesheet" type="text/css" href="diseño_correo.css">
	<link href="https://fonts.googleapis.com/css2?family=Agdasima:wght@400;700&family=Lilita+One&display=swap" rel="stylesheet">
</head>
<body>
<?php include("cabecera.php");?>


		<div class="flex-contenedor">
			<form class="form">
			   <div class="form__seccion">
				  <input  class= "form__input" type="email" placeholder="Escriba su email" id="email">
			   </div>
			   <div class="form__seccion">
				  <input  class= "form__input" type="text" placeholder="Escriba la contraseña" id="password">
			   </div>
			   <div class="form__seccion">
				  <textarea class="form__input" placeholder="Escriba su mensaje" id="mensaje"></textarea>
			   </div>
			   <div class="form__seccion">
			   	  <input type="submit" class="form__input" id="enviar" value="enviar">
			   </div>
		    </form>
		    <div class="form-img">
		    	<img src="https://imgur.com/NJDmKOC.png" id="logo">
		    </div>
		</div> <!--flex-contenedor-->


		<script src="codigo.js"></script>
</body>
</html>
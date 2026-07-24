<?php	
  header( "Expires: Mon, 26 Jul 1997 05:00:00 GMT" );
  header( "Last-Modified: ". gmdate("D,dMYH:i:s"). " GMT" );
  header( "Cache-Control: no-cache, must-revalidate" );
  header( "Pragma: no-cache" );  
  ob_clean();  
  date_default_timezone_set("America/Mexico_City");
?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="utf-8">    
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>LIB :: Evaluación</title>    
  <!-- CSS -->
  <link rel="shortcut icon" href="images/log.png"/>  
	<link rel="stylesheet" href="css/all.css" integrity="sha384-UHRtZLI+pbxtHCWp1t77Bi1L4ZtiqrqD80Kn4Z8NTSRyMA2Fd33n5dQ8lWUE00s/" crossorigin="anonymous">
	<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.6.3/css/all.css" integrity="sha384-UHRtZLI+pbxtHCWp1t77Bi1L4ZtiqrqD80Kn4Z8NTSRyMA2Fd33n5dQ8lWUE00s/" crossorigin="anonymous">	
  <link rel="stylesheet" href="css/bootstrap.css"  type="text/css" />  
  <link rel="stylesheet" href="css/lib_evaluacion.css?x=<?php echo time();?>" rel="stylesheet" type="text/css" />  
  <link rel="stylesheet" href="sweetalert2/dist/sweetalert2.css" type="text/css" />	
</head>
<body class="fondo_index">
	<div class="container-fluid">	
		<div class="row" style="margin-top: 100px; opacity: 0.9;">
			<div class="col-md-4 offset-4">
				<div class="card">
					<div class="card-body" align="center">
						<img src="images/logo_azul.webp" class="img img-fluid">
						<br><br><br>
						<input type="text" name="user_ev" id="user_ev" class="form-control textmd" placeholder="Usuario"><br>
						<input type="password" name="pass_ev" id="pass_ev" class="form-control textmd" placeholder="Usuario"><br><br>
						<button type="button" class="btn btn-outline-info btnborde" onclick="login();">
							Iniciar Sesión
						</button>
					</div>
				</div>
			</div>
		</div>
	</div><!-- cierre de container-->

	<script type="text/javascript" language="javascript" src="sweetalert2/dist/sweetalert2.min.js"></script>	
	<script type="text/javascript" language="javascript" src="js/jquery-latest.js"></script>	
	<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js" integrity="sha384-ZMP7rVo3mIykV+2+9J3UJ46jBk0WLaUAdn689aCwoqbBJiSnjAK/l8WvCWPIPm49" crossorigin="anonymous"></script>	
	<script type="text/javascript" language="javascript" src="js/bootstrap.js"></script>				
	<script src="js/lib_evaluacion.js?x=<?php echo time();?>"></script>	
</body>
</html>
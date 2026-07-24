<?php
  header( "Expires: Mon, 26 Jul 1997 05:00:00 GMT" );
  header( "Last-Modified: ". gmdate("D,dMYH:i:s"). " GMT" );
  header( "Cache-Control: no-cache, must-revalidate" );
  header( "Pragma: no-cache" );  
  ob_clean();  
  date_default_timezone_set("America/Mexico_City");   
  require("class.pdo.php");
  $v = new Conexion();
  $v->conectar();
  $hoy       = date("Y-m-d");
	$time      = date("H:i");
	$anio      = date("Y");	

	$_SESSION["IdUser"]	 = 1;
?>

<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="utf-8">    
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>LIB :: Evaluación</title>    
  <!-- CSS -->
  <link rel="shortcut icon" href="images/favicon.png"/>  
	<link rel="stylesheet" href="css/all.css" integrity="sha384-UHRtZLI+pbxtHCWp1t77Bi1L4ZtiqrqD80Kn4Z8NTSRyMA2Fd33n5dQ8lWUE00s/" crossorigin="anonymous">
	<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.6.3/css/all.css" integrity="sha384-UHRtZLI+pbxtHCWp1t77Bi1L4ZtiqrqD80Kn4Z8NTSRyMA2Fd33n5dQ8lWUE00s/" crossorigin="anonymous">
	<link rel="stylesheet" href="bootstrap-select/dist/css/bootstrap-select.css" type="text/css" />
  <link rel="stylesheet" href="css/bootstrap.css"  type="text/css" />
  <link rel="stylesheet" href="summernote08/summernote-bs4.css">
  <link rel="stylesheet" href="css/lib_evaluacion.css?x=<?php echo time();?>" rel="stylesheet" type="text/css" />
  <link rel="stylesheet" href="css/hover.css" rel="stylesheet" type="text/css" />	
  <link rel="stylesheet" href="css/hint.css" rel="stylesheet" type="text/css" />
  <link rel="stylesheet" href="sweetalert2/dist/sweetalert2.css" type="text/css" />
  <link rel="stylesheet" href="css/dataTables.bootstrap4.min.css" type="text/css" />			  	  
	<script type="text/javascript" src="js/Chart.js"></script>						
</head>
<body>
	<div class="container-fluid">	
		<div class="row">
			<div class="col-md-3 col-12">
				<?php require('head.php'); ?>
			</div>
			<div class="col-md-9 col-12">			
				<div class="tab-content" id="v-pills-tabContent">
		      
		      <div class="tab-pane fade show active" id="navpreparacion" role="tabpanel">		      	
		      	<div class="card minheight600">
		      		<div class="card-body">
		      			<div class="nota nota-sm nota-info textlg">				      				      			
		      				<div class="row">
		      					<div class="col-10 margin5">
		      						Preparación	
		      					</div>
		      					<div class="col-2 margin5">
		      						<button type="button" class="btn btn-secondary btn-block btnborde hint--top" aria-label="Aggregar nueva preparación">
		      							<i class="fas fa-plus-circle fa-lg"></i>
		      						</button>
		      					</div>
		      				</div><!-- cierre de row-->
		      				<div class="res_ver_preparacion"></div>
		      			</div><!-- cierre de nota-->		      			
		      		</div><!-- cierre de card-body-->
		      	</div><!-- cierre de card-->
		      </div><!-- cierre de tab empleados-->
		      
		      <div class="tab-pane fade" id="navexamen" role="tabpanel">
		      	<div class="card">
		      		<div class="card-body">
		      			<div class="nota nota-sm nota-info textlg">		      							      				      		
		      				<div class="row">
		      					<div class="col-12 margin5">
		      						Exámenes
		      					</div>
		      				</div>		      				
		      			</div>		      					      			
		      		</div><!-- cierre de card-body-->
		      	</div><!-- cierre de card-->
		      </div><!-- cierre de tab marcaciones-->

		      <div class="tab-pane fade" id="navcatalogos" role="tabpanel">
		      	<div class="card">
		      		<div class="card-body">
		      			<div class="nota nota-sm nota-info textlg">		      							      				      		
		      				<div class="row">
		      					<div class="col-12 margin5">
		      						Catálogos
		      					</div>
		      				</div>		      				
		      			</div>		      					      			
		      		</div><!-- cierre de card-body-->
		      	</div><!-- cierre de card-->
		      </div><!-- cierre de tab marcaciones-->   		      

		    </div><!-- cierre de tab content-->
			</div><!-- cierre del col-->
		</div>	<!-- cierre de row-->
	</div><!-- cierre de container-->

	<script type="text/javascript" language="javascript" src="sweetalert2/dist/sweetalert2.min.js"></script>	
	<script type="text/javascript" language="javascript" src="js/jquery-3.3.1.js"></script>	
	<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js" integrity="sha384-ZMP7rVo3mIykV+2+9J3UJ46jBk0WLaUAdn689aCwoqbBJiSnjAK/l8WvCWPIPm49" crossorigin="anonymous"></script>	
	<script type="text/javascript" language="javascript" src="js/bootstrap.js"></script>	
	<script type="text/javascript" language="javascript" src="bootstrap-select/dist/js/bootstrap-select.js"></script>			
	<script type="text/javascript" language="javascript" src="js/jquery.dataTables.min.js"></script>
	<script type="text/javascript" language="javascript" src="js/dataTables.bootstrap4.min.js"></script> 
	<script src="summernote08/summernote-bs4.js"></script>	
	<script src="summernote08/lang/summernote-es-ES.js"></script> 			
	<script src="js/lib_evaluacion.js?x=<?php echo time();?>"></script>	

	<?php require("modal.php"); ?>		
</div><!-- cierre del container-fluid-->
<script type="text/javascript">		
	$('#combo_repor_biome').selectpicker({
	    style: 'btn-secondary',	    
	});
		
	$(".form-control").keyup(function() 
	{ 	
		id = $(this).attr("id");
			if(id != "contranumper")
  			this.value=this.value.toUpperCase();
	});	
</script>
</body>
</html>
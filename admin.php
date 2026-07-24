<?php
	require("seguridad.php");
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

	echo '<input type="hidden" id="sesion_activa" value="'.$_SESSION["IdUsuario"].'">';

	$combo_anio = '';
	for ($r=date('Y')+1; $r >= 2019; $r--) 
	{ 		
		$combo_anio.='<option value="'.$r.'">'.$r.'</option>';
	}

	$combo_usuarios     = '';
	$sql_usuarios       = $v->dbh->prepare("select IdUsuario,concat(Nombre,Apellidos) as Nombre, Nombre_Sucursal from usuarios where Activo = ?");
	$sql_usuarios->execute(array(1));
	while($row_usuarios = $sql_usuarios->fetch(PDO::FETCH_ASSOC))
	{
		$combo_usuarios.= '<option value="'.$row_usuarios["IdUsuario"].'" class="texts" data-subtext="'.utf8_encode($row_usuarios["Nombre_Sucursal"]).'">'.$row_usuarios["Nombre"].'</option>';
	}

	if($_SESSION["IdUsuario"] == '170907095223957' or $_SESSION["IdUsuario"] == '20170808120000'  or $_SESSION["IdUsuario"] == '20170808120001')
	{
		$tabadmin = "show active";
		$tabgral  = "";
		$body = '<body onload="bandeja_ranking(0);">';
	}
	else
	{
		$tabadmin = "";
		$tabgral  = "show active";
		$body = '<body onload="bandeja_examen_gral();">';
	}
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
	<link rel="stylesheet" href="bootstrap-select/dist/css/bootstrap-select.css" type="text/css" />
  <link rel="stylesheet" href="css/bootstrap.css"  type="text/css" />  
  <link rel="stylesheet" href="css/lib_evaluacion.css?x=<?php echo time();?>" rel="stylesheet" type="text/css" />
  <link rel="stylesheet" href="css/hover.css" rel="stylesheet" type="text/css" />	
  <link rel="stylesheet" href="css/hint.css" rel="stylesheet" type="text/css" />
  <link rel="stylesheet" href="sweetalert2/dist/sweetalert2.css" type="text/css" />
  <link rel="stylesheet" href="css/dataTables.bootstrap4.min.css" type="text/css" />	
  <link rel="stylesheet" href="css/swipebox.css" type="text/css">		  	  
	<script type="text/javascript" src="js/Chart.js"></script>						
</head>
<?php echo $body; ?>
	<div class="container-fluid">			
		<div class="row">
			<div class="col-md-3 col-12">
				<?php require('head.php'); ?>
			</div>
			<div class="col-md-9 col-12">			
				<div class="tab-content" id="v-pills-tabContent">		 

					<div class="tab-pane fade <?php echo $tabadmin; ?>" id="bandeja_ranking" role="tabpanel">
		      	<div class="card minheight600">
		      		<div class="card-body">
		      			<div class="nota nota-sm nota-info textlg">		      							      				      		
		      				<div class="row">
		      					<div class="col-10 margin5">
		      						Ranking de Colaboradores
		      					</div>
		      					<div class="col-2 margin5">
		      						<select name="filtro_anio" id="filtro_anio" class="form-control form-control-sm" onchange="bandeja_ranking();">		      							
		      							<?php echo $combo_anio; ?>
		      							<option value="0">TODOS</option>
		      						</select>
		      					</div>
		      				</div>		      				
		      			</div>	<!-- nota-->
		      			<div class="row margin10">	      					      			
		      				<div class="col-12">		      												
										<div class="card">
											<div class="card-body">																									 
										  	<div id="res_ver_bandeja_ranking"></div>
										  </div>
										</div>
		      				</div><!-- col-->
		      			</div><!-- row-->
		      		</div><!-- cierre de card-body-->
		      	</div><!-- cierre de card-->
		      </div><!-- cierre de tab marcaciones-->   

		      <div class="tab-pane fade" id="navpreparacion" role="tabpanel">		      	
		      	<div class="card minheight600">
		      		<div class="card-body">
		      			<div class="nota nota-sm nota-info textlg">				      				      			
		      				<div class="row">
		      					<div class="col-10 margin5">
		      						Preparación	
		      					</div>
		      					<div class="col-2 margin5">		      						
		      						<button type="button" class="btn btn-sm btn-block btn-secondary  hint--top" aria-label="Nueva preparación" data-toggle="collapse" data-target="#collapse_nvo_prep" aria-controls="control_nvo_prep" onclick="combo_preparacion();">
										    <i class="far fa-plus-square fa-lg"></i>
										  </button>
		      					</div>		      					
		      				</div><!-- cierre de row-->
		      				<div class="collapse" id="collapse_nvo_prep">
				      			<div class="row">
			      					<div class="col-sm-4 col-12 margin10">
			      						<select name="prep_usuario" id="prep_usuario" class="form-control form-control-sm selectpicker" data-live-search="true">
			      							<option value="0" class="texts" selected>COLABORADOR *</option>
			      							<?php echo $combo_usuarios; ?>
			      						</select>
			      					</div>
			      					<div class="col-sm-6 col-12 margin10">
			      						<div class="input-group">
				      						<select name="prep_concepto" id="prep_concepto" class="form-control form-control-sm selectpicker">
				      							<option value="0" class="texts" selected>ESTUDIO / PREPARACIÓN *</option>
				      						</select>
				      						<div class="input-group-append">
												    <button class="btn btn-outline-info btn-sm" type="button" onclick="modal_preparacion();">
												    	<i class="far fa-plus-square"></i>
												    </button>
												    <button class="btn btn-outline-danger btn-sm" type="button" onclick="borrar_concepto_prep();">
												    	<i class="far fa-trash-alt"></i>
												    </button>
												  </div>
				      					</div>
			      					</div>
			      					<div class="col-sm-1 col-12 margin10" align="center">	      						
			      						<button type="button" class="btn btn-sm btn-info btnborde" onclick="registra_preparacion();">
			      							Guardar
			      						</button>
			      					</div>
			      				</div>
									</div>
		      			</div><!-- cierre de nota-->
		      			<br>
		      			<div class="card">
									<div class="card-body">
				      			<div class="row">
					      			<div class="col-sm-4">
					      				Filtro por colaborador
					      				<select name="filtro_colaborador" id="filtro_colaborador" class="form-control form-control-sm selectpicker" data-live-search="true" onchange="ver_preparacion();">					      					
					      					<?php echo $combo_usuarios; ?>
					      					<option value="0" class="texts">TODOS</option>
					      				</select>
					      			</div>
					      		</div>
					      		<br>
	      						<div id="res_ver_preparacion"></div>
	      					</div>
	      				</div>
		      		</div>
		      	</div>
		      </div><!-- cierre de tab empleados-->
		      
		      <div class="tab-pane fade" id="navexamen" role="tabpanel">
		      	<div class="card minheight600">
		      		<div class="card-body">
		      			<div class="nota nota-sm nota-info textlg">		      							      				      		
		      				<div class="row">
		      					<div class="col-sm-3 col-12 margin5">
		      						Exámenes
		      					</div>
		      					<div class="col-sm-9 col-12 margin5">
		      						<div class="input-group">
		      							<select name="anio_cat_exam" id="anio_cat_exam" onchange="combo_examen();">
			      							<?php echo $combo_anio; ?>
			      						</select>
			      						<select name="cat_examen" id="cat_examen" class="form-control form-control-sm selectpicker" data-live-search="true" onchange="limpiar_divs_examen(),limpia_campos_exam(),bloqear_desactivar_exam();">
			      							<option value="0" class="texts" selected>EXÁMEN *</option>
			      						</select>
			      						<div class="input-group-append">			      							
											    <button class="btn btn-outline-info btn-sm hint--top" aria-label="Crear nuevo examen" type="button" data-toggle="collapse" data-target="#collapse_nvo_examen" onclick="combo_examen();">
											    	<i class="far fa-plus-square"></i>
											    </button>
											    <button id="btnasigna" class="btn btn-outline-secondary btn-sm hint--top" aria-label="Asignar examen" type="button" onclick="antesver_examen();">
			      								<i class="fas fa-users"></i>
			      							</button>
											    <button class="btn btn-outline-danger btn-sm hint--top" id="btn_desactiva_exam" aria-label="Desactivar examen" type="button" onclick="desactivar_examen(),limpia_campos_exam();">
											    	<i class="fas fa-toggle-off"></i>
											    </button>
											    <button class="btn btn-outline-success btn-sm hint--top" aria-label="Agregar preguntas" type="button" onclick="form_preguntas(),verfotos(0,1),ver_preguntas_examen(0,0,1),limpia_campos_exam();">
											    	<i class="fas fa-list-ol"></i>
											    </button>
											    <button class="btn btn-outline-dark btn-sm hint--top" aria-label="Ver vista examen" type="button" onclick="ver_vista_examen(1);">
											    	<i class="fas fa-file-contract"></i>
											    </button>
											  </div>
			      					</div>
		      					</div>
		      				</div>
		      				<div class="collapse" id="collapse_nvo_examen">
		      					<div class="row textsm">
		      						<div class="col-sm-7  col-12 margin10">
		      							<b>Ingresa el nombre del nuevo exámen *</b>
		      							<input type="text" name="nvo_examen" id="nvo_examen" class="form-control form-control-sm">
		      						</div>
		      						<div class="col-sm-3 col-4 margin10">
		      							<b>Fecha límite contestar *</b>
		      							<input type="date" name="fec_limit_examen" id="fec_limit_examen" class="inputdate" min="<?php echo $hoy; ?>">
		      						</div>
		      						<!-- <div class="col-sm-3 col-8 margin10">
		      							<b>Dirigido a</b>
		      							<select name="examen_a" id="examen_a" class="form-control form-control-sm">
		      								<option value="0">Dirigido a</option>
		      								<option value="RECEPCION">RECEPCION</option>
		      								<option value="LABORATORIO">LABORATORIO</option>		      								
		      							</select>
		      						</div> -->
		      						<div class="col-sm-1 col-4 margin10">
		      							<br>
		      							<button type="button" class="btn btn-sm btn-info btnborde" onclick="guarda_cat_examen();">
		      								Guardar
		      							</button>
		      						</div>
		      					</div>
		      				</div>		      				
		      			</div><!-- nota -->		      			
		      			<div id="res_form_preg"></div>
		      		</div><!-- cierre de card-body-->
		      	</div><!-- cierre de card-->
		      </div><!-- cierre de tab marcaciones-->
		      
		      <div class="tab-pane fade <?php echo $tabgral; ?>" id="navexamen_ges" role="tabpanel">
		      	<div class="card minheight600">
		      		<div class="card-body">
		      			<div class="nota nota-sm nota-info textlg">		      							      				      		
		      				<div class="row">
		      					<div class="col-12 margin5">
		      						Bandeja de Examenes
		      					</div>		      					
		      				</div>		      				
		      			</div>	<!-- nota-->
		      			<div class="row margin10">	      					      			
		      				<div class="col-12">
		      					<div id="res_ver_bandeja_examen_gral"></div>
		      				</div>
		      			</div>
		      		</div><!-- cierre de card-body-->
		      	</div><!-- cierre de card-->
		      </div><!-- cierre de tab marcaciones-->   		      

		      <div class="tab-pane fade" id="navexamen_calificado" role="tabpanel">
		      	<div class="card minheight600">
		      		<div class="card-body">
		      			<div class="nota nota-sm nota-info textlg">		      							      				      		
		      				<div class="row">
		      					<div class="col-12 margin5">
		      						Bandeja de Examenes Calificados
		      					</div>
		      				</div>		      				
		      			</div>	<!-- nota-->
		      			<div class="row margin10">	      					      			
		      				<div class="col-12">
		      					<div id="res_ver_bandeja_examen_calificado"></div>
		      				</div>
		      			</div>
		      		</div><!-- cierre de card-body-->
		      	</div><!-- cierre de card-->
		      </div><!-- cierre de tab marcaciones-->   

		      <div class="tab-pane fade" id="bandeja_rev_exam" role="tabpanel">
		      	<div class="card minheight600">
		      		<div class="card-body">
		      			<div class="nota nota-sm nota-info textlg">		      							      				      		
		      				<div class="row">
		      					<div class="col-10 margin5">
		      						Bandeja de Examenes
		      					</div>
		      					<div class="col-2">
		      						<select name="anio_b_exam" id="anio_b_exam" class="form-control form-control-sm">
		      							<?php echo $combo_anio; ?>
		      						</select>
		      					</div>
		      				</div>		      				
		      			</div>	<!-- nota-->
		      			<div class="row margin10">	      					      			
		      				<div class="col-12">
		      					<ul class="nav nav-tabs" id="tab_bandeja_examen" role="tablist">
										  <li class="nav-item">
										    <a class="nav-link active" id="recibido-tab" data-toggle="tab" href="#revision_examen" role="tab" aria-controls="recibido" aria-selected="true" onclick="bandeja_revisa_exam(0);"><b>Examenes recibidos</b></a>
										  </li>
										  <li class="nav-item">
										    <a class="nav-link" id="revisado-tab" data-toggle="tab" href="#revision_examen" role="tab" aria-controls="revisado" aria-selected="false" onclick="bandeja_revisa_exam(1);"><b>Examenes revisados</b></a>
										  </li>
										</ul>
										<div class="tab-content" id="myTabContent">
											<div class="tab-pane fade show active" id="revision_examen" role="tabpanel">
												<div class="card">
													<div class="card-body">																									 
												  	<div id="res_ver_bandeja_rev_exam"></div>
												  </div>
												</div>
											</div>										  					
										</div>
		      				</div><!-- col-->
		      			</div><!-- row-->
		      		</div><!-- cierre de card-body-->
		      	</div><!-- cierre de card-->
		      </div><!-- cierre de tab marcaciones-->   

		      <!-- <div class="tab-pane fade" id="bandeja_ranking" role="tabpanel">
		      	<div class="card minheight600">
		      		<div class="card-body">
		      			<div class="nota nota-sm nota-info textlg">		      							      				      		
		      				<div class="row">
		      					<div class="col-9 margin5">
		      						Ranking de Colaboradores
		      					</div>
		      					
		      				</div>		      				
		      			</div>	nota
		      			<div class="row margin10">	      					      			
		      				<div class="col-12">		      												
		      										<div class="card">
		      											<div class="card-body">																									 
		      										  	<div id="res_ver_bandeja_ranking"></div>
		      										  </div>
		      										</div>
		      				</div>col
		      			</div>row
		      		</div>cierre de card-body
		      	</div>cierre de card
		      </div>cierre de tab marcaciones    -->

		    </div><!-- cierre de tab content-->
			</div><!-- cierre del col-->
		</div>	<!-- cierre de row-->
	</div><!-- cierre de container-->

	<script type="text/javascript" language="javascript" src="sweetalert2/dist/sweetalert2.min.js"></script>	
	<script type="text/javascript" language="javascript" src="js/jquery-latest.js"></script>
	<!-- <script type="text/javascript" language="javascript" src="js/jquery-3.3.1.js"></script>	 -->
	<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js" integrity="sha384-ZMP7rVo3mIykV+2+9J3UJ46jBk0WLaUAdn689aCwoqbBJiSnjAK/l8WvCWPIPm49" crossorigin="anonymous"></script>	
	<script type="text/javascript" language="javascript" src="js/bootstrap.js"></script>	
	<script type="text/javascript" language="javascript" src="bootstrap-select/dist/js/bootstrap-select.js"></script>			
	<script type="text/javascript" language="javascript" src="js/jquery.dataTables.min.js"></script>
	<script type="text/javascript" language="javascript" src="js/dataTables.bootstrap4.min.js"></script> 
	<script type="text/javascript" language="javascript" src="js/jquery.swipebox.js"></script>	 		
	<script src="js/lib_evaluacion.js?x=<?php echo time();?>"></script>	

	<?php require("modal.php"); ?>		
</div><!-- cierre del container-fluid-->
<script type="text/javascript">			
	$('#aquien_asigna').selectpicker({
	    style: 'btn-outline-secondary',	    
	});
	$('#prep_usuario').selectpicker({
	    style: 'btn-dark',	    
	});
	$('#prep_concepto').selectpicker({
	    style: 'btn-dark',	    
	});
	$('#filtro_colaborador').selectpicker({
	    style: 'btn-secondary',	    
	});
	$('#cat_examen').selectpicker({
	    style: 'btn-info',	    
	});
		
	$(".form-control").keyup(function() 
	{ 	
		id = $(this).attr("id");
			if(id != "contranumper")
  			this.value=this.value.toUpperCase();
	});	 
</script>
<script>
		$(document).ready(function(){    
    	$(".swipebox").swipebox();    
  	});
  </script>
</body>
</html>
<?php
session_start();
require_once('class.pdo.php');
$v = new Conexion();
$v->conectar(); 
$fecha = date("Y-m-d");

function calcular_edad($fecha)
{
	$fecha_nac = new DateTime(date('Y/m/d',strtotime($fecha))); // Creo un objeto DateTime de la fecha ingresada
	$fecha_hoy =  new DateTime(date('Y/m/d',time())); // Creo un objeto DateTime de la fecha de hoy
	$edad = date_diff($fecha_hoy,$fecha_nac); // La funcion ayuda a calcular la diferencia, esto seria un objeto
	return $edad;
}	 	
function bitacora($mensaje,$numafec)
{				
	require_once('class.pdo.php');
	$v = new ConexionBD();
	$v->conectar(); 	

	$ip = $_SERVER["REMOTE_ADDR"];

	$sql = $v->dbh->prepare("insert into bitacora (IdUsuarioFK,Fecha,Hora,Accion,NumAfec,Ip) VALUES(?,?,?,?,?,?)");
	$sql->execute(array($_SESSION["IdUsuario"],date('Y-m-d'),date('H:i:s'),$mensaje,$numafec,$ip));
}
function validafecha($fecha,$ndias)
{
	list($year,$mon,$day) = explode('-',$fecha);
	return date('Y-m-d',mktime(0,0,0,$mon,$day+$ndias,$year));
}

if($_REQUEST["accion"] == "carga_combo_prep")
{
	$sql = $v->dbh->prepare("select id,concepto,puntos from cat_preparacion where activo = ?");	
	$sql->execute(array(1));	

	$html='<option value="0" class="texts">ESTUDIO / PREPARACIÓN *</option>';
	while($row = $sql->fetch(PDO::FETCH_ASSOC))
	{
		$html.='<option value="'.$row["id"].'&&'.$row["puntos"].'&&'.$row["concepto"].'" data-subtext="('.$row["puntos"].' pts.)" class="texts">'.utf8_encode($row["concepto"]).'</option>';
	}

	echo $html;
}
elseif($_REQUEST["accion"] == 'listar_preparacion')
{
	$html ='';
	
	$i   = 0;
	$res = '';

	if($_REQUEST["id_col"] == 0) //Todos los registros de la bandeja
	{
		$sql = $v->dbh->prepare("select id,id_colaborador,concepto_prep,puntos,CONCAT(Nombre,' ',Apellidos) AS nombre from bandeja_preparacion as bp inner join usuarios as us on us.IdUsuario = bp.id_colaborador");
	  $sql->execute();
	}
	else
	{
		$sql = $v->dbh->prepare("select id,id_colaborador,concepto_prep,puntos,CONCAT(Nombre,' ',Apellidos) AS nombre from bandeja_preparacion as bp inner join usuarios as us on us.IdUsuario = bp.id_colaborador where id_colaborador = ?");
	  $sql->execute(array($_REQUEST["id_col"]));  
	} 
  while ($row = $sql->fetch(PDO::FETCH_ASSOC))
	{
		$i++;
		$res.='
		<tr id="renglon'.$row["id"].'">			
			<td>
				<div class="row">
					<div class="col-sm-6 col-12 margin5">
						<b>Colaborador: </b> <br>'.utf8_encode($row["nombre"]).'
					</div>
					<div class="col-sm-3 col-8 margin5">
						<b>Preparación: </b> <br>'.utf8_encode($row["concepto_prep"]).'
					</div>
					<div class="col-sm-2 col-4 margin5">
						<b>Puntos: </b> <br>'.$row["puntos"].' pts.
					</div>
					<div class="col-sm-1 col-4 margin5">						
						<button type="button" class="btn btn-sm btn-outline-danger hint--top" aria-label="Borrar preparación" onclick="borra_prep('.$row["id"].',\''.utf8_encode($row["concepto_prep"]).'\',\''.utf8_encode($row["nombre"]).'\')">
							<i class="far fa-trash-alt"></i>
						</button>
					</div>
				</div>
			</td>				
	 	</tr>';
	}

  if($i >= 1)
  {
		$html.='
		<table class="table table-sm table-bordered table-striped" id="tbl_lista_preparacion" style="width:100%;">
			<thead>
				<tr align="center" class="thead">
		  		<td><b>Detalle tabla</b></td>		      
		  	</tr>
		  </thead>
		  <tbody class="tbody">';
	  	$html.=$res;
		$html.='</tbody></table>';
	}
	else
		$html.='<br><div class="alert alert-warning" align="center"><b>NO HAY CONCEPTOS DE PREPARACIÓN</b></div>';
	
	
	echo $html;
}
elseif($_REQUEST["accion"] == "carga_combo_examen")
{
	$sql = $v->dbh->prepare("select id_examen,nom_examen,fec_limite,estatus,imagen from cat_examen where estatus <> ? and YEAR(fec_limite) = ?");
	$sql->execute(array(3,$_REQUEST["anio"]));

	$html='<option value="0" class="texts">EXAMEN *</option>';
	while($row = $sql->fetch(PDO::FETCH_ASSOC))
	{
		if($row["estatus"] == 2) //Publicado
			$estatus = "PUBLICADO";
		else
			$estatus = "";
		$html.='<option value="'.$row["id_examen"].'&&'.utf8_encode($row["nom_examen"]).'&&'.$row["fec_limite"].'&&'.$row["estatus"].'&&'.$row["imagen"].'"  data-subtext="'.$estatus.' - '.$row["fec_limite"].'" class="texts">'.utf8_encode($row["nom_examen"]).'</option>';
	}

	echo $html;
}
elseif($_REQUEST["accion"] == "form_preguntas")
{
	$html='';

	if($_REQUEST["estatus"] == 1)
	{
		$html.=
		'<div class="row textsm">
			<div class="col-sm-4 col-9 margin10">
				<b>¿El exámen llevará una imagen?</b>
				<div class="input-group">			
					<input type="file" name="imagen_exam" id="imagen_exam" class="form-control form-control-sm" accept="image/*">
					<div class="input-group-append">
				    <button type="button" class="btn btn-success btn-sm hint--top" aria-label="Subir archivo" onclick="subir_imagen_exam();">
				    	<i class="fas fa-upload"></i>
				    </button>
				  </div>
				</div>
			</div>
			<div class="col-sm-1 col-3 margin10">
				<div id="ver_foto_examen"></div>
			</div>
		</div>
		<br>
		<div class="row textsm">
			<div class="col-12">
				<b>Ingresa la pregunta *</b>
				<div class="input-group">								
					<input type="text" name="pregunta" id="pregunta" class="form-control form-control-sm">			
					<div class="input-group-append">					
						<select name="tipo_preg" id="tipo_preg" class="form-control form-control-sm">
							<option value="0">TIPO</option>
							<option value="1">ABIERTA</option>
							<option value="2">CERRADA</option>
						</select>
				    <button type="button" class="btn btn-info btn-sm hint--left" aria-label="Guardar pregunta" onclick="guardar_pregunta();">
				    	<i class="far fa-save"></i>
				    </button>
				  </div>
				</div>
			</div>
		</div>
		<br>	
		<div class="row">
			<div class="col-12">
				<div id="res_ver_preguntas_examen"></div>
			</div>
		</div>';
	}
	else
		$html.=
		'<br><center><b class="textsm">EXAMEN PUBLICADO</b></center><br>
		<div class="row">
			<div class="col-12">
				<div id="res_ver_preguntas_examen"></div>
			</div>
		</div>';

	echo $html;
}
elseif($_REQUEST["accion"] == "ver_foto_examen")
{
	$html='';
	$sql = $v->dbh->prepare("select imagen from cat_examen where id_examen = ?");
	$sql->execute(array($_REQUEST["id"]));
	$row = $sql->fetch(PDO::FETCH_ASSOC);
	if($row["imagen"] == "")
		$html.=
		'<img src="images/icons/no_foto.png" class="img img-fluid img-thumbnail">';
	else
		$html.='<img src="fotos_examen/'.$row["imagen"].'" class="img img-fluid img-thumbnail">
						<button type="button" class="btn btn-xs btn-block btn-outline-danger hint--top" aria-label="Borrar imagen" onclick="borrar_foto_exam('.$_REQUEST["id"].',\''.$row["imagen"].'\');"><i class="far fa-times-circle"></i></button>';

	echo $html;
}
elseif($_REQUEST["accion"] == "ver_preguntas_examen")
{	
	$html='';
	$sql = $v->dbh->prepare("select id_preg,ce.id_examen,pregunta,tipo,estatus from cat_preguntas as cp inner join cat_examen as ce on cp.id_examen = ce.id_examen where cp.id_examen = ?");
	$sql->execute(array($_REQUEST["id_exam"]));
	$boton = "";
	if($sql->rowCount() >= 1)
	{
		$html.='<div class="alert alert-dark textsm" align="center">Preguntas registradas para el exámen</b> '.$_REQUEST["nom_exam"].'</b></div>';
		$i = 1;
		while($row = $sql->fetch(PDO::FETCH_ASSOC))
		{
			if($row["estatus"] == 1)
				$boton = "ok";
			
			if($row["tipo"] == 1)
				$tipo = "ABIERTA";
			else
				$tipo = "CERRADA";

			$html.=
			'<hr>
			<div class="row textsm">
				<div class="col-sm-8 col-12">
					'.$i.'.-'.utf8_encode($row["pregunta"]).'
				</div>
				<div class="col-sm-2 col-8">				
					'.$tipo.'
				</div>
				<div class="col-sm-2 col-4 textxs">
					<div class="btn-group">';
					if($row["estatus"] == 1)					
						$html.='					
						<button type="button" class="btn btn-sm btn-outline-danger hint--top" aria-label="Borrar pregunta" onclick="borrar_pregunta('.$row["id_preg"].','.$_REQUEST["id_exam"].',\''.$_REQUEST["nom_exam"].'\');">
							<i class="far fa-trash-alt"></i>
						</button>';					
					if($row["tipo"] == 2)
						$html.='
						<button type="button" class="btn btn-sm btn-outline-secondary hint--top" aria-label="Agregar respuestas" onclick="modal_respuestas('.$row["id_preg"].','.$_REQUEST["id_exam"].',\''.utf8_encode($row["pregunta"]).'\','.$row["estatus"].');">
							<i class="fas fa-list"></i>
						</button>';
						$html.='
					</div>
				</div>
			</div><hr>';
			$i++;
		}

		if($boton == "ok")
		{
			$html.=
			'<br>		
			<center>
				<button type="button" class="btn btn-sm btn-info btnborde" onclick="publicar_examen('.$_REQUEST["id_exam"].',\''.utf8_encode($_REQUEST["nom_exam"]).'\');">
					Publicar Examen
				</button>
			</center>';
		}
	}
	else
		$html.='<div class="alert alert-warning" align="center"><b>No hay preguntas registradas para este examen</b></div>';
	

	echo $html;

}
elseif($_REQUEST["accion"] == "ver_respuestas_preg")
{
	$html='';
	$sql = $v->dbh->prepare("select id_respuesta,id_pregunta,respuesta,correcta,id_examen from cat_respuestas where id_pregunta = ?");
	$sql->execute(array($_REQUEST["id_preg"]));
	if($sql->rowCount() >= 1)
	{		
		$i = 1;
		$html.='<br><div class="alert alert-dark" align="center"><b>RESPUESTAS</b></div>';
		while($row = $sql->fetch(PDO::FETCH_ASSOC))
		{			
			$html.=
			'<hr>
			<div class="row">
				<div class="col-sm-9 col-12">
					'.$i.'.-'.utf8_encode($row["respuesta"]).'
				</div>';
				
				if($_REQUEST["estatus_exam"] == 1)
				{
					$html.='
					<div class="col-sm-3 col-4" align="center">
						<div class="btn-group">
							<button type="button" class="btn btn-sm btn-outline-danger hint--top" aria-label="Borrar respuesta" onclick="borrar_respuesta('.$row["id_respuesta"].','.$row["id_pregunta"].','.$row["id_examen"].','.$_REQUEST["estatus_exam"].');">
								<i class="far fa-trash-alt"></i>
							</button>';
							if($row["correcta"] == 2)
							{
								$html.='
								<button type="button" class="btn btn-sm btn-success hint--top" aria-label="Respuesta correcta">
									<i class="far fa-check-circle"></i>
								</button>';
							}
							else
							{
								$html.='
								<button type="button" class="btn btn-sm btn-secondary hint--top" aria-label="Habilitar como respuesta correcta"  onclick="respuesta_correcta('.$row["id_respuesta"].','.$row["id_pregunta"].','.$row["id_examen"].',\''.utf8_encode($row["respuesta"]).'\','.$_REQUEST["estatus_exam"].');">
									<i class="fas fa-toggle-off"></i>
								</button>';
							}
						$html.='
						</div>
					</div>';
				}
				elseif($row["correcta"] == 2)
				{
					$html.='
					<button type="button" class="btn btn-sm btn-success hint--top" aria-label="Respuesta correcta">
						<i class="far fa-check-circle"></i>
					</button>';
				}

			$html.='				
			</div><hr>';
			$i++;
		}//while
	}
	else
		$html.='<div class="alert alert-warning" align="center"><b>No hay respuestas registradas para esta pregunta</b></div>';
	echo $html;
}
elseif($_REQUEST["accion"] == "ver_vista_examen")
{
	$html='';
	$sql = $v->dbh->prepare("select imagen from cat_examen where id_examen = ?");
	$sql->execute(array($_REQUEST["id_exam"]));
	$row = $sql->fetch(PDO::FETCH_ASSOC);

if($_REQUEST["imagen"] != "")
		$verimagen='		
			<a href="fotos_examen/'.$_REQUEST["imagen"].'" class="swipebox" title="Imagen demostrativa">
				Ver imagen
			</a>';
	else
		$verimagen = '';

	$sql_preg = $v->dbh->prepare("select id_preg,pregunta,tipo from cat_preguntas where id_examen = ?");
	$sql_preg->execute(array($_REQUEST["id_exam"]));
	$i = 1;

	$html.='<input type="hidden" name="id_examen" id="id_examen" value="'.$_REQUEST["id_exam"].'">';

	while($row_preg = $sql_preg->fetch(PDO::FETCH_ASSOC))
	{
		$html.='<div class="barra_gris"><b>'.$i.'.- '.utf8_encode($row_preg["pregunta"]).'</b> &nbsp;&nbsp;&nbsp;&nbsp;'.$verimagen.'';
		if($row_preg["tipo"] == 1) //pregunta abierta
		{
			$html.=
			'<div class="row">
				<div class="col-12">
					<textarea name="res'.$row_preg["id_preg"].'" id="res'.$row_preg["id_preg"].'" class="form-control form-control-sm" required></textarea>
				</div>
			</div>';
		}
		else
		{						
			$html.='<div class="row">';
			$sql_res = $v->dbh->prepare("select id_respuesta,respuesta,correcta from cat_respuestas where id_pregunta = ?");
			$sql_res->execute(array($row_preg["id_preg"]));			
			while($row_res = $sql_res->fetch(PDO::FETCH_ASSOC))
			{				
				$html.=
				'<div class="col-12">					
					<input type="radio" name="res'.$row_preg["id_preg"].'" value="'.$row_res["id_respuesta"].'" required>
					&nbsp;
					'.utf8_encode($row_res["respuesta"]).'
				</div>';
			}//while
			$html.='</div>';
		}//else
		$i++;
		$html.='</div><br>';
	}//while

	if($_REQUEST["origen"] == 2 && $_REQUEST["destino"] == 2) //Contestar examen
	{		
		$html.=
		'
		<center>
			<button type="button" class="btn btn-info btnborde btn-sm" onclick="reponde_examen(1,\''.$_SESSION["IdUsuario"].'\');">
				Enviar respuestas
			</button>			
		</center>';
	}

	$html.=
	'<script>
		$(document).ready(function(){    
    	$(".swipebox").swipebox();    
  	});
  </script>';
	echo $html;
}
elseif($_REQUEST["accion"] == 'bandeja_examen_gral')
{	
	$i=0;
	$res='';
	$html='';
		
	if(($_SESSION["IdUsuario"] == '24120712307211969') and date('Y-m-d') == '2025-01-06') {
		$sql = $v->dbh->prepare("select ce.id_examen,nom_examen,imagen,date_format(fec_limite,'%d-%m-%Y') as limite,fec_limite,date(ce.fec_cap) as fec_cap, puntos_examen from cat_examen as ce INNER JOIN dirigido_a AS da ON da.id_examen = ce.id_examen LEFT JOIN usuarios AS us ON us.IdUsuario = da.id_usuario left join calificacion_examen as cl on cl.id_examen = da.id_examen and cl.id_usuario = da.id_usuario where ce.estatus = ? and da.id_usuario = ? and ce.id_examen = ?");
		$sql->execute(array(2,$_SESSION["IdUsuario"], 57));
	} else {
		$sql = $v->dbh->prepare("select ce.id_examen,nom_examen,imagen,date_format(fec_limite,'%d-%m-%Y') as limite,fec_limite,date(ce.fec_cap) as fec_cap, puntos_examen from cat_examen as ce INNER JOIN dirigido_a AS da ON da.id_examen = ce.id_examen LEFT JOIN usuarios AS us ON us.IdUsuario = da.id_usuario left join calificacion_examen as cl on cl.id_examen = da.id_examen and cl.id_usuario = da.id_usuario where fec_limite >= ? and ce.estatus = ? and da.id_usuario = ? AND DATE(FechaCap) < DATE(ce.fec_cap)");
		$sql->execute(array(date('Y-m-d'),2,$_SESSION["IdUsuario"]));
	}
	
  while ($row = $sql->fetch(PDO::FETCH_ASSOC))
	{		
		//buscar si ese usuario ha contestado ese exmaen
		$bus_exam = $v->dbh->prepare("select id_res_examen,activo FROM respuestas_examen AS res LEFT JOIN calificacion_examen AS ca ON ca.id_examen = res.id_examen AND res.id_usuario = ca.id_usuario WHERE res.id_usuario = ? AND res.id_examen = ?");
		$bus_exam->execute(array($_SESSION["IdUsuario"],$row["id_examen"]));
		$rowbus = $bus_exam->fetch(PDO::FETCH_ASSOC);
				
		$i++;
		$res.='
		<tr id="reng'.$row["id_examen"].'">			
			<td>
				<div class="row">
					<div class="col-sm-4 col-12 margin5">
						<b>Examen: </b>'.utf8_encode($row["nom_examen"]).'<br>
						<b>Fecha límite de respuesta:</b> '.$row["limite"].'
					</div>';
					if($bus_exam->rowCount() <= 0)
					{
						$res.='	
						<div class="col-sm-2 col-4 margin5">
							<div class="btn-group">
								<button type="button" class="btn btn-sm btn-outline-dark hint--top" aria-label="Ver vista previa" onclick="contesta_examen('.$row["id_examen"].',\''.utf8_encode($row["nom_examen"]).'\',\''.$row["imagen"].'\',1)">
									<i class="far fa-list-alt"></i>
								</button>
								<button type="button" class="btn btn-sm btn-outline-info hint--top" aria-label="Contestar Examen" onclick="pregunta_contesta('.$row["id_examen"].',\''.utf8_encode($row["nom_examen"]).'\',\''.$row["imagen"].'\',2)">
									<i class="fas fa-file-contract"></i>
								</button>
							</div>
						</div>';
					}
					else
					{						
						$res.=
						'
						<div class="col-sm-2 col-4 margin5">
							<div class="alert alert-success padding5" align="center">
								<b>Examen contestado</b>								
							</div>
						</div>
						<div class="col-sm-2 col-4 margin5">
							<div class="alert alert-info padding5" align="center">								
								<b>Calificación: '.$row["puntos_examen"].'</b>
							</div>
						</div>';
						if($rowbus["activo"] != '' and $row["fec_limite"] < date('Y-m-d'))						
						{
							$res.=
							'
							<div class="col-sm-2 col-4 margin5">
								<a href="#" class="btn btn-sm btn-outline-info" onclick="ver_vista_examen_contestado('.$row["id_examen"].',\''.utf8_encode($row["nom_examen"]).'\',\''.$_SESSION["IdUsuario"].'\',\''.$row["imagen"].'\');">
									<b>Ver calificación</b>
								</a>
							</div>';
						}
					}
					$res.='					
				</div>
			</td>				
	 	</tr>';
	}

  if($i >= 1)
  {
		$html.='
		<table class="table table-sm table-bordered table-striped" id="tbl_bandeja_examen_gral" style="width:100%;">
			<thead>
				<tr align="center" class="thead">
		  		<td><b>Detalle tabla</b></td>		      
		  	</tr>
		  </thead>
		  <tbody class="tbody">';
	  	$html.=$res;
		$html.='</tbody></table>';
	}
	else
		$html.='<br><div class="alert alert-warning" align="center"><b>NO HAY EXAMENES DISPONIBLES</b></div>';
	
	
	echo $html;
}
elseif($_REQUEST["accion"] == 'bandeja_examen_calificado')
{	
	$i=0;
	$res='';
	$html='';
			
	$sql = $v->dbh->prepare("select ce.id_examen,nom_examen,imagen,date_format(fec_limite,'%d-%m-%Y') as limite,fec_limite,date(ce.fec_cap) as fec_cap, puntos_examen from cat_examen as ce INNER JOIN dirigido_a AS da ON da.id_examen = ce.id_examen LEFT JOIN usuarios AS us ON us.IdUsuario = da.id_usuario left join calificacion_examen as cl on cl.id_examen = da.id_examen and cl.id_usuario = da.id_usuario where ce.estatus = ? and da.id_usuario = ?");
	$sql->execute(array(2,$_SESSION["IdUsuario"]));
  while ($row = $sql->fetch(PDO::FETCH_ASSOC))
	{		
		//buscar si ese usuario ha contestado ese exmaen
		$bus_exam = $v->dbh->prepare("select id_res_examen,activo FROM respuestas_examen AS res LEFT JOIN calificacion_examen AS ca ON ca.id_examen = res.id_examen AND res.id_usuario = ca.id_usuario WHERE res.id_usuario = ? AND res.id_examen = ?");
		$bus_exam->execute(array($_SESSION["IdUsuario"],$row["id_examen"]));
		$rowbus = $bus_exam->fetch(PDO::FETCH_ASSOC);
				
		if($rowbus["activo"] != '')
		{
			$i++;
			$res.='
			<tr id="reng'.$row["id_examen"].'">			
				<td>
					<div class="row">
						<div class="col-sm-4 col-12 margin5">
							<b>Examen: </b>'.utf8_encode($row["nom_examen"]).'<br>
							<b>Fecha límite de respuesta:</b> '.$row["limite"].'
						</div>';					
						$res.=
						'
						<div class="col-sm-2 col-4 margin5">
							<div class="alert alert-success padding5" align="center">
								<b>Examen contestado</b>								
							</div>
						</div>
						<div class="col-sm-2 col-4 margin5">
							<div class="alert alert-info padding5" align="center">								
								<b>Calificación: '.$row["puntos_examen"].'</b>
							</div>
						</div>															
						<div class="col-sm-2 col-4 margin5">
							<a href="#" class="btn btn-sm btn-outline-info" onclick="ver_vista_examen_contestado('.$row["id_examen"].',\''.utf8_encode($row["nom_examen"]).'\',\''.$_SESSION["IdUsuario"].'\',\''.$row["imagen"].'\');">
								<b>Ver calificación</b>
							</a>
						</div>						
					</div>
				</td>				
		 	</tr>';
		}//Si está calificado se muestra
	}

  if($i >= 1)
  {
		$html.='
		<table class="table table-sm table-bordered table-striped" id="tbl_bandeja_examen_calificado" style="width:100%;">
			<thead>
				<tr align="center" class="thead">
		  		<td><b>Detalle tabla</b></td>		      
		  	</tr>
		  </thead>
		  <tbody class="tbody">';
	  	$html.=$res;
		$html.='</tbody></table>';
	}
	else
		$html.='<br><div class="alert alert-warning" align="center"><b>NO HAY EXAMENES DISPONIBLES</b></div>';
	
	
	echo $html;
}
elseif($_REQUEST["accion"] == 'bandeja_revisa_exam')
{	
	$i=0;
	$res='';
	$html='';

	$sql = $v->dbh->prepare("select id_res_examen,IdUsuario,CONCAT(Nombre,' ',Apellidos) AS nombre,nom_examen,revisado,res.id_examen,imagen FROM respuestas_examen AS res INNER JOIN usuarios AS us ON us.IdUsuario = res.id_usuario INNER JOIN cat_examen AS ce ON ce.id_examen = res.id_examen WHERE revisado = ? and YEAR(fec_limite) = ? GROUP BY res.id_usuario,res.id_examen ORDER BY revisado DESC");
	$sql->execute(array($_REQUEST["bandeja"],$_REQUEST["anio"]));	
  while ($row = $sql->fetch(PDO::FETCH_ASSOC))
	{		
		$i++;			
		$res.='
		<tr id="reng'.$row["IdUsuario"].'">			
			<td>
				<div class="row">
					<div class="col-sm-5 col-12 margin5">
						<b>Colaborador: </b> <br>'.utf8_encode($row["nombre"]).'
					</div>
					<div class="col-sm-5 col-8 margin5">
						<b>Examen: </b> <br>'.utf8_encode($row["nom_examen"]).'
					</div>
					<div class="col-sm-2 col-4 margin5">';					
						$res.='						
						<button type="button" class="btn btn-sm btn-outline-info hint--top" aria-label="Revisar Examen" onclick="revisa_examen('.$row["id_examen"].',\''.utf8_encode($row["nom_examen"]).'\',\''.$row["IdUsuario"].'\',\''.$row["imagen"].'\')">
							<i class="far fa-check-circle"></i>
						</button>';								
					$res.='
					</div>
				</div>
			</td>				
	 	</tr>';
			
	}  
	$html.='
	<table class="table table-sm table-bordered table-striped" id="tbl_bandeja_revisa_examen" style="width:100%;">
		<thead>
			<tr align="center" class="thead">
	  		<td><b>Detalle tabla</b></td>		      
	  	</tr>
	  </thead>
	  <tbody class="tbody">';
  		$html.=$res;
	$html.='</tbody></table>';	
	
	echo $html;
}
elseif($_REQUEST["accion"] == "ver_vista_examen_revision")
{	
	$html='';

	//validamos que ese examen no haya sido revisado previamente
	$revi = $v->dbh->prepare("select activo from calificacion_examen where id_examen = ? and id_usuario = ?");
	$revi->execute(array($_REQUEST["id_exam"],$_REQUEST["id_usuario"]));
	if($revi->rowCount() >= 1)
	{
		$html.='<div class="alert alert-dark" align="center"><b>EXAMEN CALIFICADO</b></div>';
		$revisado = "si";
	}
	else
		$revisado = "no";	

	if($_REQUEST["imagen"] != "")
		$verimagen='		
			<a href="fotos_examen/'.$_REQUEST["imagen"].'" class="swipebox" title="Imagen demostrativa">
				Ver imagen
			</a>';
	else
		$verimagen = '';

	$sql_preg = $v->dbh->prepare("select id_preg,pregunta,tipo from cat_preguntas where id_examen = ?");
	$sql_preg->execute(array($_REQUEST["id_exam"]));
	$i = 1;

	$html.='<input type="hidden" name="id_examen" id="id_examen" value="'.$_REQUEST["id_exam"].'">';
	$puntos_obtenidos = 0;

	while($row_preg = $sql_preg->fetch(PDO::FETCH_ASSOC))
	{
		//Consultamos las respuestas y si es correcta en el tipo de las cerradas
		$respuestas = $v->dbh->prepare("select id_res_examen,res.respuesta AS respuesta_res, cr.respuesta AS respuesta_cat ,calificacion FROM respuestas_examen  AS res LEFT JOIN cat_respuestas AS cr ON cr.id_respuesta = res.respuesta WHERE res.id_examen = ? AND id_usuario = ? AND res.id_pregunta = ?");
		$respuestas->execute(array($_REQUEST["id_exam"],$_REQUEST["id_usuario"],$row_preg["id_preg"]));
		$row_respuestas = $respuestas->fetch(PDO::FETCH_ASSOC);
			
		$html.='<div class="barra_gris"><b>'.$i.'.- '.utf8_encode($row_preg["pregunta"]).'</b> &nbsp;&nbsp;&nbsp;&nbsp;'.$verimagen.'';
		if($row_preg["tipo"] == 1) //pregunta abierta
		{
			if($row_respuestas["calificacion"] == 2)
				$calif_a = '<div class="row"><div class="col-sm-2 col-12"><div class="alert alert-success" align="center">CORRECTA</div></div></div>';
			elseif($row_respuestas["calificacion"] == 1)
				$calif_a = '<div class="row"><div class="col-sm-2 col-12"><div class="alert alert-warning" align="center">MEDIO PUNTO</div></div></div>';
			elseif($row_respuestas["calificacion"] == 0)
				$calif_a = '<div class="row"><div class="col-sm-2 col-12"><div class="alert alert-danger" align="center">INCORRECTA</div></div></div>';
			else
				$calif_a = '<div class="row"><div class="col-sm-2 col-12"><div class="alert alert-info" align="center">PENDIENTE POR REVISAR</div></div></div>';

			$html.=
			'<div class="row">			
				<div class="col-12">				
					<div class="input-group">				
						<textarea name="res'.$row_preg["id_preg"].'" id="res'.$row_preg["id_preg"].'" class="form-control form-control-sm" readonly>'.utf8_encode($row_respuestas["respuesta_res"]).'</textarea>';
						if($revisado == "no")
						{
							$html.='
							<div class="input-group-append">						  
								<button type="button" class="btn btn-outline-success hint--top" aria-label="Correcto" onclick="revision_pregunta(2,'.$row_respuestas["id_res_examen"].',\''.$_REQUEST["id_usuario"].'\',\''.$_REQUEST["imagen"].'\',\''.$_REQUEST["nom_exam"].'\','.$_REQUEST["id_exam"].');">
									<i class="fas fa-check"></i>
								</button>
								<button type="button" class="btn btn-outline-success hint--top" aria-label="Medio punto" onclick="revision_pregunta(1,'.$row_respuestas["id_res_examen"].',\''.$_REQUEST["id_usuario"].'\',\''.$_REQUEST["imagen"].'\',\''.$_REQUEST["nom_exam"].'\','.$_REQUEST["id_exam"].');">
									<i class="fas fa-check"></i>
								</button>
								<button type="button" class="btn btn-outline-danger hint--top" aria-label="Incorrecto" onclick="revision_pregunta(0,'.$row_respuestas["id_res_examen"].',\''.$_REQUEST["id_usuario"].'\',\''.$_REQUEST["imagen"].'\',\''.$_REQUEST["nom_exam"].'\','.$_REQUEST["id_exam"].')">
									<i class="fas fa-times"></i>
								</button>							
							</div>';
						}
						$html.='
					</div>
				</div>
			</div>
			'.$calif_a.'';
		}
		else
		{			
			if($row_respuestas["calificacion"] == 2)
				$calif = '<div class="row"><div class="col-sm-2 col-12"><div class="alert alert-success" align="center">CORRECTA</div></div></div>';
			elseif($row_respuestas["calificacion"] == 1) //medio punto
				$calif = '<div class="row"><div class="col-sm-2 col-12"><div class="alert alert-info" align="center">MEDIO PUNTO</div></div></div>';
			else
				$calif = '<div class="row"><div class="col-sm-2 col-12"><div class="alert alert-danger" align="center">INCORRECTA</div></div></div>';

			$html.='<div class="row">';
			$sql_res = $v->dbh->prepare("select id_respuesta,respuesta,correcta from cat_respuestas where id_pregunta = ?");
			$sql_res->execute(array($row_preg["id_preg"]));
			while($row_res = $sql_res->fetch(PDO::FETCH_ASSOC))
			{				
				if($row_respuestas["respuesta_res"] == $row_res["id_respuesta"])
					$checked = "checked";
				else
					$checked = "";

				$html.=
				'<div class="col-12 margin5">					
					<input type="radio" name="res'.$row_preg["id_preg"].'" '.$checked.' value="'.$row_res["id_respuesta"].'" disabled>&nbsp;
					'.utf8_encode($row_res["respuesta"]).'
				</div>';
			}//while
			$html.='</div>'.$calif.'';
		}//else
		$i++;

		if($row_respuestas["calificacion"] == 2 or $row_respuestas["calificacion"] == 1) //Si es respuesta correcta o medio punto
			$puntos_obtenidos = $puntos_obtenidos + $row_respuestas["calificacion"];

		$html.='</div><br>';
	}//while

	$puntos_totales = ($i-1) * 2;

	$calificacion_obtenida = ($puntos_obtenidos * 10) / $puntos_totales;
	$calif = number_format($calificacion_obtenida,2);

	//$html.='<br>Puntos totales '.round($puntos_totales);
	//$html.='<br>Puntos obtenidos '.round($puntos_obtenidos);
	$html.='<br><b class="textsm">Calificación obtenida: '.$calif.' pts.</b>';

	if($revisado == "no")
	{
		$html.=
		'<center>
			<button type="button" class="btn btn-info btnborde btn-sm" onclick="valida_ok_examen(\''.$_REQUEST["id_usuario"].'\','.$_REQUEST["id_exam"].','.$calif.');">
				Examen revisado
			</button>
		</center>';
	}
	$html.='
	<script>
		$(document).ready(function(){    
	  	$(".swipebox").swipebox();    
		});
	</script>';
	echo $html;
}
elseif($_REQUEST["accion"] == "ver_vista_examen_contestado")
{	
	$html='';
	
	if($_REQUEST["imagen"] != "")
		$html.='		
			<a href="fotos_examen/'.$_REQUEST["imagen"].'" class="swipebox btn btn-sm btn-outline-info" title="Imagen demostrativa">
				Ver imagen
			</a><br><br>';

	$sql_preg = $v->dbh->prepare("select id_preg,pregunta,tipo from cat_preguntas where id_examen = ?");
	$sql_preg->execute(array($_REQUEST["id_exam"]));
	$i = 1;

	$html.='<input type="hidden" name="id_examen" id="id_examen" value="'.$_REQUEST["id_exam"].'">';
	$puntos_obtenidos = 0;

	while($row_preg = $sql_preg->fetch(PDO::FETCH_ASSOC))
	{
		//Consultamos las respuestas y si es correcta en el tipo de las cerradas
		$respuestas = $v->dbh->prepare("select id_res_examen,res.respuesta AS respuesta_res, cr.respuesta AS respuesta_cat ,calificacion FROM respuestas_examen  AS res LEFT JOIN cat_respuestas AS cr ON cr.id_respuesta = res.respuesta WHERE res.id_examen = ? AND id_usuario = ? AND res.id_pregunta = ?");
		$respuestas->execute(array($_REQUEST["id_exam"],$_REQUEST["id_usuario"],$row_preg["id_preg"]));
		$row_respuestas = $respuestas->fetch(PDO::FETCH_ASSOC);
			
		$html.='<div class="barra_gris"><b>'.$i.'.- '.utf8_encode($row_preg["pregunta"]).'</b>';
		if($row_preg["tipo"] == 1) //pregunta abierta
		{
			if($row_respuestas["calificacion"] == 2)
				$calif_a = '<div class="row"><div class="col-sm-2 col-12"><div class="alert alert-success" align="center">CORRECTA</div></div></div>';
			elseif($row_respuestas["calificacion"] == 0)
				$calif_a = '<div class="row"><div class="col-sm-2 col-12"><div class="alert alert-danger" align="center">INCORRECTA</div></div></div>';
			elseif($row_respuestas["calificacion"] == 1)
				$calif_a = '<div class="row"><div class="col-sm-2 col-12"><div class="alert alert-warning" align="center">MEDIO PUNTO</div></div></div>';
			else
				$calif_a = '<div class="row"><div class="col-sm-2 col-12"><div class="alert alert-info" align="center">PENDIENTE POR REVISAR</div></div></div>';

			$html.=
			'<div class="row">			
				<div class="col-12">				
					<div class="input-group">				
						<textarea name="res'.$row_preg["id_preg"].'" id="res'.$row_preg["id_preg"].'" class="form-control form-control-sm" readonly>'.utf8_encode($row_respuestas["respuesta_res"]).'</textarea>';						
						$html.='
					</div>
				</div>
			</div>
			'.$calif_a.'';
		}
		else
		{			
			if($row_respuestas["calificacion"] == 2)
			{
				$calif = '<div class="row"><div class="col-sm-2 col-12"><div class="alert alert-success" align="center">CORRECTA</div></div></div>';	
			}
			else
			{
				$calif = '<div class="row"><div class="col-sm-2 col-12"><div class="alert alert-danger" align="center">INCORRECTA</div></div></div>';
			}

			$html.='<div class="row">';
			$sql_res = $v->dbh->prepare("select id_respuesta,respuesta,correcta from cat_respuestas where id_pregunta = ?");
			$sql_res->execute(array($row_preg["id_preg"]));
			while($row_res = $sql_res->fetch(PDO::FETCH_ASSOC))
			{				
				if($row_respuestas["respuesta_res"] == $row_res["id_respuesta"])
					$checked = "checked";
				else
					$checked = "";

				if($row_res["correcta"] == 2)
					$palomita = '<i class="far fa-check-circle fa-lg"></i>';
				else
					$palomita = '';

				$html.=
				'<div class="col-12">					
					<input type="radio" name="res'.$row_preg["id_preg"].'" '.$checked.' value="'.$row_res["id_respuesta"].'" disabled>&nbsp;
						'.utf8_encode($row_res["respuesta"]).'
						<span class="verde">'.$palomita.'</span>
				</div>';
			}//while
			$html.='</div>'.$calif.'';
		}//else
		$i++;

		if($row_respuestas["calificacion"] == 2 or $row_respuestas["calificacion"] == 1) //respuesta correcta o medio punto
			$puntos_obtenidos = $puntos_obtenidos + $row_respuestas["calificacion"];

		$html.='</div><br>';
	}//while

	$puntos_totales = ($i-1) * 2;

	$calificacion_obtenida = ($puntos_obtenidos * 10) / $puntos_totales;
	$calif = number_format($calificacion_obtenida,2);

	//$html.='<br>Puntos totales '.round($puntos_totales);
	//$html.='<br>Puntos obtenidos '.round($puntos_obtenidos);
	$html.='<br><b class="textsm">Calificación obtenida: '.$calif.' pts.</b>';
	
	$html.='
	<script>
		$(document).ready(function(){    
	  	$(".swipebox").swipebox();    
		});
	</script>';
	echo $html;
}
elseif($_REQUEST["accion"] == 'bandeja_ranking')
{		
	$res  = '';
	$i    = 1;	
	$html = '';

	if($_REQUEST["anio"] == 0)
		$condicion = '';
	else
		$condicion = 'and YEAR(ce.fec_cap) = '.$_REQUEST["anio"].'';

	$sql = $v->dbh->prepare("select IdUsuario,CONCAT(Nombre,' ',Apellidos) AS Nombre, SUM(puntos_examen) as puntos_examen, SUM(puntos) as puntos, UsuarioRec, UsuarioLab FROM usuarios AS us LEFT JOIN calificacion_examen AS ce ON ce.id_usuario = us.IdUsuario LEFT JOIN bandeja_preparacion AS bp ON bp.id_colaborador = us.IdUsuario where us.Activo = ? ".$condicion." group by IdUsuario;");
		$sql->execute(array(1));
    
	$html.='
	<table class="table table-sm table-bordered table-striped" id="tbl_bandeja_ranking" style="width:100%;">
		<thead>
			<tr align="center" class="thead">
	  		<td><b>Colaborador</b></td>	  		
	  		<td><b>Puntos examen</b></td>
	  		<td><b>Puntos participación</b></td>		  		
	  		<td><b>Puntos totales</b></td>		  		
	  	</tr>	  	
	  </thead>
	  <tbody class="tbody">';
	  while ($row = $sql->fetch(PDO::FETCH_ASSOC))
	  {						
		$total = $row["puntos_examen"] + $row["puntos"];
	
		if($row["puntos"] == "")
		{
			$disabled_pts_parti = "disabled";
			$puntos = 0;
		}
		else
		{
			$disabled_pts_parti = "";
			$puntos = $row["puntos"];
		}

		if($row["puntos_examen"] == "")
		{			
			$puntos_examen = 0;
			$disabled_pts_exam = "disabled";
		}
		else
		{			
			$puntos_examen = $row["puntos_examen"];
			$disabled_pts_exam = "";
		}

		$i++;
	
		$html.='
		<tr id="reng'.$row["IdUsuario"].'">			
			<td>'.$row["Nombre"].'</td>  		
  		<td>
  			<button type="button" '.$disabled_pts_exam.' class="btn btn-sm btn-outline-dark hint--top btn-block" aria-label="Ver detalle puntos" onclick="ver_detalle_puntos(\''.$row["IdUsuario"].'\',1, \''.$condicion.'\');">
  				'.$puntos_examen.'pts.
  			</button>
  		</td>
  		<td>
  			<button type="button" '.$disabled_pts_parti.' class="btn btn-sm btn-outline-info hint--top btn-block" aria-label="Ver detalle puntos" onclick="ver_detalle_puntos(\''.$row["IdUsuario"].'\',2, \''.$condicion.'\');">
  				'.$puntos.'pts.
  			</button>
  		</td>		  
  		<td class="textmd" align="center"><b>'.$total.'</b></td>
	 	</tr>';
	}  
	$html.='</tbody></table>';
		
	echo $html;
}
elseif($_REQUEST["accion"] == 'ver_detalle_puntos')
{		
	$res  = '';
	$i    = 1;	
	$html = '';

	if($_REQUEST["origen"] == 1)//Puntos de examen
		$sql = $v->dbh->prepare("select nom_examen as nombre,puntos_examen as puntos from calificacion_examen as ce inner join cat_examen as ct on ct.id_examen = ce.id_examen where ce.id_usuario = ? ".$_REQUEST["condicion"]." ");
	elseif($_REQUEST["origen"] == 2) //Puntos de preparación
		$sql = $v->dbh->prepare("select concepto_prep as nombre,puntos from bandeja_preparacion as ce where id_colaborador = ? ".$_REQUEST["condicion"]." ");

		$sql->execute(array($_REQUEST["id_usuario"]));
	$suma = 0;

	$html.='
	<table class="table table-sm table-bordered table-striped" id="tbl_bandeja_puntos_detalle" style="width:100%;">
		<thead>
			<tr align="center" class="thead">
	  		<td><b>Concepto</b></td>
	  		<td><b>Puntos</b></td>	  		
	  	</tr>
	  </thead>
	  <tbody class="tbody">';
			while ($row = $sql->fetch(PDO::FETCH_ASSOC))
			{							
				$i++;
				$html.='
				<tr>			
					<td>'.utf8_encode($row["nombre"]).'</td>
					<td align="center"><b>'.$row["puntos"].'</b></td>  		
			 	</tr>';
			 	$suma = $suma + $row["puntos"];
			}
		$html.=
		'</tbody>
	</table>
	<div class="row">
		<div class="col-12 textsm">
			<b>Total de puntos: '.$suma.'</b>
		</div>
	</div>';
 
		
	echo $html;
}
elseif($_REQUEST["accion"] == "ver_asigna_examen")
{
	$sql = $v->dbh->prepare("select id,id_usuario, CONCAT(Nombre,' ',Apellidos) as nombre from dirigido_a as da left join usuarios as us on us.IdUsuario = da.id_usuario where id_examen = ?");
	$sql->execute(array($_REQUEST["id_examen"]));
	$html=
	'
	<center><b>EXAMEN ASIGNADO A</b></center>
	<hr>
	<div class="row">';
	while($row = $sql->fetch(PDO::FETCH_ASSOC))
	{		
		$html.=
		'<div class="col-4 margin5" align="center">
			<div class="card">
				<div class="card-body" style="font-size:10px; padding:5px; min-height:70px;">';
					if($row["id_usuario"] == "TODOS")
					{
						$html.='Exámen asignado a todos los usuarios';
					}
					else
					{
						$html.= $row["nombre"].'<br>';
					}			
				$html.='
				<button type="button" class="btn btn-sm btn-danger hint--top" aria-label="Borrar asignación" onclick="borra_asigna_examen('.$_REQUEST["id_examen"].','.$row["id"].',\''.$row["id_usuario"].'\')">
					<i class="fas fa-user-minus"></i>
				</button>
			</div>
		</div>';
			
			$html.='
		</div>';		
	}
	$html.='</div>';

	echo $html;
}
$v->cerrarConexion();


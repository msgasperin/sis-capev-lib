<?php
session_start();
require_once('class.pdo.php');
$v = new Conexion();
$v->conectar(); 
$fecha = date("Y-m-d");

function bitacora($mensaje,$numafec)
{				
	require_once('class.pdo.php');
	$v = new Conexion();
	$v->conectar(); 	

	$ip = $_SERVER["REMOTE_ADDR"];

	$sql = $v->dbh->prepare("insert into bitacora (IdUsuarioFK,Fecha,Hora,Accion,NumAfec,Ip) VALUES(?,?,?,?,?,?)");
	$sql->execute(array($_SESSION["IdUsuario"],date('Y-m-d'),date('H:i:s'),$mensaje,$numafec,$ip));
}

function gen_folio($campo,$tabla)
{	
	require_once('class.pdo.php');
	$v = new Conexion();
	$v->conectar(); 	

	//Insertar en la bitácora
	$sql = $v->dbh->prepare("select max(".$campo.")+1 as fol from ".$tabla.";");
	$sql->execute();
	$row = $sql->fetch(PDO::FETCH_ASSOC);
	if($row["fol"] == "")
		return 1;
	else
		return $row["fol"];
}

function generar_cadena($length) 
{ 
  return $_SESSION["grupo"].'-'.substr(str_shuffle("0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ"), 0, $length); 
} 

//Función para calcular el número de días hábiles.
function numdias($fec1,$fec2)
{
	$dias = 0;
	while($fec1 <= $fec2)
  {
    $fes = $fec1;
    $fecha_in = date('l', strtotime($fes));
    if ($fecha_in !="Saturday" AND $fecha_in != "Sunday")
    {    	
	   	$dias++;
    }
    $fec1 = validafecha($fec1,1);
  }
	return $dias;
}
function validafecha($fecha,$ndias)
{
	list($year,$mon,$day) = explode('-',$fecha);
	return date('Y-m-d',mktime(0,0,0,$mon,$day+$ndias,$year));
}

if($_REQUEST["accion"] == "loguear")
{
	$usuario = $_REQUEST["user"];
	$pass    = $_REQUEST["pass"];

	$sql = $v->dbh->prepare("select IdUsuario,AES_DECRYPT(Passwd,'3valuaci0n') AS Ps,CONCAT(Nombre,' ',Apellidos) as Nombre,Sucursal,Foto,UsuarioAdmin, UsuarioPed from usuarios where Login = ? and AES_DECRYPT(Passwd,?) = ? and Activo = 1");
	$sql->execute(array($_REQUEST["user"],'3valuaci0n',$_REQUEST["pass"]));
	$row = $sql->fetch(PDO::FETCH_ASSOC);
	$cont = $sql->rowCount();
	if ($cont >= 1)//Logueo exitoso
	{ 				
		$_SESSION["login_ev"]      = "SI";
		$_SESSION["IdUsuario"]     = $row["IdUsuario"];
		$_SESSION["Ps"]            = $row["Ps"];		
		$_SESSION["Nombre"]        = $row["Nombre"];				
		$_SESSION["Sucursal"]      = $row["Sucursal"];		
		$_SESSION["Foto"]          = $row["Foto"];		
		$_SESSION["UsuarioAdmin"]  = $row["UsuarioAdmin"];
		$_SESSION["UsuarioPed"]    = $row["UsuarioPed"];
		bitacora('Inicio de sesión',$row["Nombre"]);
	}
	else
		$_SESSION["login_ev"] = "NO";	
	
	header('Content-Type: application/json');	
	$datos = array('cont' => $cont);	
	echo json_encode($datos, JSON_FORCE_OBJECT);
}
elseif($_REQUEST["accion"] == "cerrarsesion")
{
	
	if(session_destroy())
	{
		bitacora('Cierre de sesión','');
		$cont = 1;
	}
	else
		$cont = 2;
	
	header('Content-Type: application/json');
	$datos = array('cont' => $cont);
	echo json_encode($datos, JSON_FORCE_OBJECT);
}
elseif($_REQUEST["accion"] == "guarda_prep_cat") 
{
	$folio = gen_folio('id','cat_preparacion');

	$sql = $v->dbh->prepare("insert into cat_preparacion (id,concepto,puntos) values (?,?,?)");
	if($sql->execute(array($folio,utf8_decode($_REQUEST["concepto"]),$_REQUEST["puntos"])))
	{
		$cont = 1;
		bitacora('Registro en concepto preparacion', utf8_decode($_REQUEST["concepto"]));
	}
	else
		$cont = 2;

	header('Content-Type: application/json');
	$datos = array('cont' => $cont, 'id' => $folio);	
	echo json_encode($datos, JSON_FORCE_OBJECT);
}
elseif($_REQUEST["accion"] == "borrar_concepto_prep") 
{	
	$sql = $v->dbh->prepare("update cat_preparacion set activo = ? where id = ?");
	if($sql->execute(array(0,$_REQUEST["id_prep"])))
	{
		$cont = 1;
		bitacora(utf8_decode('Concepto preparación borrado'), utf8_decode($_REQUEST["id_prep"]));
	}
	else
		$cont = 2;

	header('Content-Type: application/json');
	$datos = array('cont' => $cont);	
	echo json_encode($datos, JSON_FORCE_OBJECT);
}
elseif($_REQUEST["accion"] == "registra_prep") 
{	
	$sql = $v->dbh->prepare("insert into bandeja_preparacion (id_colaborador,id_preparacion,concepto_prep,puntos,us_cap) values (?,?,?,?,?)");
	if($sql->execute(array($_REQUEST["colaborador"],$_REQUEST["id_prep"],utf8_decode($_REQUEST["concepto"]),$_REQUEST["puntos"],$_SESSION["IdUsuario"])))
	{
		$cont = 1;
		bitacora(utf8_decode('Preparación ('.$_REQUEST["concepto"].') registrada'), utf8_decode($_REQUEST["colaborador"]));
	}
	else
		$cont = 2;

	header('Content-Type: application/json');
	$datos = array('cont' => $cont);	
	echo json_encode($datos, JSON_FORCE_OBJECT);
}
elseif($_REQUEST["accion"] == "borra_prep") 
{	
	$sql = $v->dbh->prepare("delete from bandeja_preparacion where id = ?");
	if($sql->execute(array($_REQUEST["id"])))
	{
		$cont = 1;
		bitacora(utf8_decode('Preparación '.$_REQUEST["concepto"].' borrada al colaborador '), utf8_decode($_REQUEST["colaborador"]));
	}
	else
		$cont = 2;

	header('Content-Type: application/json');
	$datos = array('cont' => $cont);	
	echo json_encode($datos, JSON_FORCE_OBJECT);
}
elseif($_REQUEST["accion"] == "guarda_cat_examen") 
{	
	$folio = gen_folio('id_examen','cat_examen');
	$sql = $v->dbh->prepare("insert into cat_examen (id_examen,nom_examen,fec_limite) values (?,?,?)");
	if($sql->execute(array($folio,utf8_decode($_REQUEST["nvo_examen"]),$_REQUEST["fec_limit_examen"])))
	{
		$cont = 1;
		bitacora(utf8_decode('Nuevo examen registrado '), utf8_decode($_REQUEST["nvo_examen"]));
	}
	else
		$cont = 2;

	header('Content-Type: application/json');
	$datos = array('cont' => $cont, 'folio' => $folio);	
	echo json_encode($datos, JSON_FORCE_OBJECT);
}
elseif($_REQUEST["accion"] == "desactivar_examen") 
{		
	$sql = $v->dbh->prepare("update cat_examen set estatus = ? where id_examen = ?");
	if($sql->execute(array(3,$_REQUEST["id_exam"])))
	{
		$cont = 1;
		bitacora(utf8_decode('Examen desactivado'), utf8_decode($_REQUEST["nom_exam"]));
	}
	else
		$cont = 2;

	header('Content-Type: application/json');
	$datos = array('cont' => $cont);	
	echo json_encode($datos, JSON_FORCE_OBJECT);
}
elseif($_REQUEST["accion"] == "subir_foto_examen")
{
	$upload_folder  ='fotos_examen/';
	$nombre_archivo = $_FILES['doc']['name'];	
	$tamano_archivo = $_FILES['doc']['size'];
	$tmp_archivo    = $_FILES['doc']['tmp_name'];
	$nuevonom       = $_REQUEST["id_exam"]."-".$nombre_archivo;
	$archivador     = $upload_folder.$nuevonom;
	
	if($tamano_archivo >= 1000000)
		$cont = 2; //El archivo excede los 1 MB redúcelo 
	elseif(move_uploaded_file($tmp_archivo, $archivador)) 
	{
		$sql = $v->dbh->prepare("update cat_examen set imagen = ? where id_examen = ?");
		if($sql->execute(array($nuevonom,$_REQUEST["id_exam"])))
		{
			bitacora(utf8_decode('Imagen agregada al examen'), utf8_decode($_REQUEST["id_exam"]));
			$cont = 1;
		}
		else
		{
			unlink($archivador);
			$cont = 3; // No se realizó la acción
		}
	}
	else
		$cont = 3; //NO se realió la acción
	
	header('Content-Type: application/json');	
	$datos = array('cont' => $cont, 'imagen' => $nuevonom);	
	echo json_encode($datos, JSON_FORCE_OBJECT);
}
elseif($_REQUEST["accion"] == "borrar_foto_exam") 
{		
	$sql = $v->dbh->prepare("update cat_examen set imagen = ? where id_examen = ?");
	if($sql->execute(array("",$_REQUEST["id"])))
	{
		$cont = 1;
		unlink('fotos_examen/'.$_REQUEST["nom_arch"]);
		bitacora(utf8_decode('Imagen de examen eliminada'), utf8_decode($_REQUEST["id"]));
	}
	else
		$cont = 2;

	header('Content-Type: application/json');
	$datos = array('cont' => $cont);	
	echo json_encode($datos, JSON_FORCE_OBJECT);
}
elseif($_REQUEST["accion"] == "guardar_pregunta") 
{		
	$sql = $v->dbh->prepare("insert into cat_preguntas (id_examen,pregunta,tipo,us_cap) values (?,?,?,?)");
	if($sql->execute(array($_REQUEST["id_exam"],utf8_decode($_REQUEST["pregunta"]),$_REQUEST["tipo"],$_SESSION["IdUsuario"])))
	{
		$cont = 1;		
		bitacora(utf8_decode('Pregunta agregada al examen'), utf8_decode($_REQUEST["nom_exam"]));
	}
	else
		$cont = 2;

	header('Content-Type: application/json');
	$datos = array('cont' => $cont);	
	echo json_encode($datos, JSON_FORCE_OBJECT);
}
elseif($_REQUEST["accion"] == "borrar_pregunta") 
{		
	$sql = $v->dbh->prepare("delete from cat_preguntas where id_preg = ?");
	if($sql->execute(array($_REQUEST["id_preg"])))
	{
		$cont = 1;		
		bitacora(utf8_decode('Pregunta eliminada del examen'), utf8_decode($_REQUEST["nom_exam"]));
	}
	else
		$cont = 2;

	header('Content-Type: application/json');
	$datos = array('cont' => $cont);	
	echo json_encode($datos, JSON_FORCE_OBJECT);
}
elseif($_REQUEST["accion"] == "guardar_respuesta") 
{		
	$sql = $v->dbh->prepare("insert into cat_respuestas (id_pregunta,id_examen,respuesta) values (?,?,?)");
	if($sql->execute(array($_REQUEST["id_preg"],$_REQUEST["id_exam"],utf8_decode($_REQUEST["respuesta"]))))
	{
		$cont = 1;		
		bitacora(utf8_decode('Respuesta agregada '.$_REQUEST["respuesta"].' a la pregunta '), utf8_decode($_REQUEST["id_preg"]));
	}
	else
		$cont = 2;

	header('Content-Type: application/json');
	$datos = array('cont' => $cont);	
	echo json_encode($datos, JSON_FORCE_OBJECT);
}
elseif($_REQUEST["accion"] == "borrar_respuesta") 
{		
	$sql = $v->dbh->prepare("delete from cat_respuestas where id_respuesta = ?");
	if($sql->execute(array($_REQUEST["id_res"])))
	{
		$cont = 1;		
		bitacora(utf8_decode('Respuesta eliminada del examen de la pregunta '.$_REQUEST["id_preg"].' '), utf8_decode($_REQUEST["id_exam"]));
	}
	else
		$cont = 2;

	header('Content-Type: application/json');
	$datos = array('cont' => $cont);	
	echo json_encode($datos, JSON_FORCE_OBJECT);
}
elseif($_REQUEST["accion"] == "respuesta_correcta") 
{		
	$sql = $v->dbh->prepare("update cat_respuestas set correcta = ? where id_pregunta = ? and id_examen = ?");
	if($sql->execute(array(0,$_REQUEST["id_preg"],$_REQUEST["id_exam"])))
	{
		$sql = $v->dbh->prepare("update cat_respuestas set correcta = ? where id_respuesta = ?");
		if($sql->execute(array(2,$_REQUEST["id_res"])))
		{
			$cont = 1;
			bitacora(utf8_decode('Respuesta puesta como correcta ('.$_REQUEST["respuesta"].') de la pregunta'), utf8_decode($_REQUEST["id_preg"]));
		}
		else
			$cont = 2;		
	}
	else
		$cont = 2;

	header('Content-Type: application/json');
	$datos = array('cont' => $cont);	
	echo json_encode($datos, JSON_FORCE_OBJECT);
}
elseif($_REQUEST["accion"] == "publicar_examen") 
{		
	$sql = $v->dbh->prepare("update cat_examen set estatus = ? where id_examen = ?");
	if($sql->execute(array(2,$_REQUEST["id_exam"])))
	{				
		$cont = 1;

		$bus = $v->dbh->prepare("select id_usuario from dirigido_a where id_examen = ?");
		$bus->execute(array($_REQUEST["id_exam"]));
		while($rowbus = $bus->fetch(PDO::FETCH_ASSOC))
		{
			if($rowbus["id_usuario"] == "TODOS")
			{
				$sql_noti = $v->dbh->prepare("update usuarios set NotifExamen = ? where Activo = ?");	
				$sql_noti->execute(array(1,1));
			}
			else
			{
				$sql_noti = $v->dbh->prepare("update usuarios set NotifExamen = ? where Activo = ? and IdUsuario = ?");	
				$sql_noti->execute(array(1,1,$rowbus["id_usuario"]));
			}
		}		
		bitacora(utf8_decode('Examen publicado'), utf8_decode($_REQUEST["nom_exam"]));	
	}
	else
		$cont = 2;

	header('Content-Type: application/json');
	$datos = array('cont' => $cont);	
	echo json_encode($datos, JSON_FORCE_OBJECT);
}
elseif($_REQUEST["accion"] == "desactiva_notif") 
{		
	//Buscamos si ese empleado tiene un examen sin contestar
	$val = 0;
	$bus = $v->dbh->prepare("select d.id, id_res_examen FROM dirigido_a AS d LEFT JOIN respuestas_examen AS res ON res.id_usuario = d.id_usuario AND res.id_examen = d.id_examen WHERE d.id_usuario = ?  GROUP BY d.id");
	$bus->execute(array($_SESSION["IdUsuario"]));
	while($rowbus = $bus->fetch(PDO::FETCH_ASSOC))
	{
		if($rowbus["id_res_examen"] == "")
			$val = 1;
	}

	if($val == 0) //Significa que todos los examenes han sido contestados
	{
		$sql = $v->dbh->prepare("update usuarios set NotifExamen = ? where IdUsuario = ?");
		if($sql->execute(array(0,$_SESSION["IdUsuario"])))
			$cont = 1;	
		else
			$cont = 2;
	}
	else
		$cont = 3;

	header('Content-Type: application/json');
	$datos = array('cont' => $cont);	
	echo json_encode($datos, JSON_FORCE_OBJECT);
}
elseif($_REQUEST["accion"] == "reponde_examen")
{
	error_reporting(0);
	$html='';
	$error = 0;
	$identificadores = '';

	$sql_preg = $v->dbh->prepare("select id_preg,pregunta,tipo from cat_preguntas where id_examen = ?");
	$sql_preg->execute(array($_REQUEST["id_examen"]));
	$i = 1;
	while($row_preg = $sql_preg->fetch(PDO::FETCH_ASSOC))
	{	
		$valor        = 'res'.$row_preg["id_preg"];
		$respuesta    = $_REQUEST[$valor];
		$calificacion = 1;

		if($row_preg["tipo"] == 2) //"CERRADA"
		{
			$bus_res = $v->dbh->prepare("select correcta from cat_respuestas where id_examen = ? and id_pregunta = ? and id_respuesta = ?");
			$bus_res->execute(array($_REQUEST["id_examen"],$row_preg["id_preg"],$_REQUEST[$valor]));
			$rowbus = $bus_res->fetch(PDO::FETCH_ASSOC);		
			$calificacion = $rowbus["correcta"];
		}

		$ok    = "";		

		$sql = $v->dbh->prepare("insert into respuestas_examen (id_usuario,id_examen,id_pregunta,respuesta,calificacion,tipo_preg)values(?,?,?,?,?,?)");
		if($sql->execute(array($_REQUEST["usuario"],$_REQUEST["id_examen"],$row_preg["id_preg"],utf8_decode($respuesta),$calificacion,$row_preg["tipo"])))
			$ok = "ok";
		else		
		{	
			$error ++;			
		}

		//$html.= '<br>Pregunta '.$i.'.- respuesta: '.$respuesta.' calificación '.$calificacion;
		$i++;
	}
	
	header('Content-Type: application/json');
	$datos = array('error' => $error);
	echo json_encode($datos, JSON_FORCE_OBJECT);
}
elseif($_REQUEST["accion"] == "revision_pregunta")
{
	$sql = $v->dbh->prepare("update respuestas_examen set calificacion = ? where id_res_examen = ?");
	if($sql->execute(array($_REQUEST["decision"],$_REQUEST["id_res_examen"])))
		$cont = 1;
	else
		$cont = 2;	

	header('Content-Type: application/json');
	$datos = array('cont' => $cont);	
	echo json_encode($datos, JSON_FORCE_OBJECT);
}
elseif($_REQUEST["accion"] == "valida_ok_examen")
{
	$sql = $v->dbh->prepare("insert into calificacion_examen (id_examen,id_usuario,puntos_examen) values (?,?,?)");
	if($sql->execute(array($_REQUEST["id_examen"],$_REQUEST["id_usuario"],$_REQUEST["calificacion"])))
	{
		$upd = $v->dbh->prepare("update respuestas_examen set revisado = ? where id_examen = ? and id_usuario = ?");
		$upd->execute(array(1,$_REQUEST["id_examen"],$_REQUEST["id_usuario"]));
		$cont = 1;
	}
	else
		$cont = 2;	

	header('Content-Type: application/json');
	$datos = array('cont' => $cont);	
	echo json_encode($datos, JSON_FORCE_OBJECT);
}
elseif($_REQUEST["accion"] == "suma_puntos")
{
	$puntos = 0;

	$preparacion = $v->dbh->prepare("select sum(puntos) as puntos from bandeja_preparacion where id_colaborador = ?");
	$preparacion->execute(array($_SESSION["IdUsuario"]));
	$row_preparacion = $preparacion->fetch(PDO::FETCH_ASSOC);

	$examen = $v->dbh->prepare("select sum(puntos_examen) as puntos_examen from calificacion_examen where id_usuario = ? and YEAR(fec_cap) = ?");
	$examen->execute(array($_SESSION["IdUsuario"],date('Y-m-d')));
	$row_examen = $examen->fetch(PDO::FETCH_ASSOC);
	
	$puntos = $row_preparacion["puntos"] + $row_examen["puntos_examen"];

	if($puntos <= 0 || $puntos == "")
		$puntos = 0;

	header('Content-Type: application/json');
	$datos = array('puntos' => $puntos);	
	echo json_encode($datos, JSON_FORCE_OBJECT);
}
elseif($_REQUEST["accion"] == "asignar_examen")
{	
	$bus = $v->dbh->prepare("select id from dirigido_a where id_examen = ? and id_usuario = ?");
	$bus->execute(array($_REQUEST["id_examen"],'TODOS'));
	if($bus->rowCount() >= 1)
		$cont = 3; //Ya fue asignado a todos
	else
	{
		$sql = $v->dbh->prepare("insert into dirigido_a (id_examen,id_usuario) values (?,?)");
		if($sql->execute(array($_REQUEST["id_examen"],$_REQUEST["aquien_asigna"])))
			$cont = 1;
		else
			$cont = 2;
	}


	header('Content-Type: application/json');
	$datos = array('cont' => $cont);	
	echo json_encode($datos, JSON_FORCE_OBJECT);	
}
elseif($_REQUEST["accion"] == "borra_asigna_examen")
{	
	//Buscamos si esa persona no ha contestado el examen
	$bus = $v->dbh->prepare("select id_res_examen from respuestas_examen where id_usuario = ? and id_examen = ?");
	$bus->execute(array($_REQUEST["id_usuario"],$_REQUEST["id_examen"]));
	if($bus->rowCount() >= 1)//Si encuentra una respuesta de ese examen de ese usuario
		$cont = 3;
	else
	{
		$sql = $v->dbh->prepare("delete from dirigido_a where id = ?");
		if($sql->execute(array($_REQUEST["id_reg"])))
			$cont = 1;
		else
			$cont = 2;	
	}

	header('Content-Type: application/json');
	$datos = array('cont' => $cont);	
	echo json_encode($datos, JSON_FORCE_OBJECT);	
}
$v->cerrarConexion();
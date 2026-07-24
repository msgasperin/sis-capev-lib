<link rel="stylesheet" type="text/css" href="sweetalert2/dist/sweetalert2.css">
<script type="text/javascript" src="sweetalert2/dist/sweetalert2.js"></script>

<?php
require_once('class.pdo.php');
$v = new Conexion();
$v->conectar(); 

$sql_preg = $v->dbh->prepare("select id_preg,pregunta,tipo from cat_preguntas where id_examen = ?");
$sql_preg->execute(array($_REQUEST["id_examen"]));
$i = 1;
while($row_preg = $sql_preg->fetch(PDO::FETCH_ASSOC))
{	
	$valor        = 'res'.$row_preg["id_preg"];
	$respuesta    = $_REQUEST[$valor];
	$calificacion = 0;

	if($row_preg["tipo"] == 2) //"CERRADA"
	{
		$bus_res = $v->dbh->prepare("select correcta from cat_respuestas where id_examen = ? and id_pregunta = ? and id_respuesta = ?");
		$bus_res->execute(array($_REQUEST["id_examen"],$row_preg["id_preg"],$_REQUEST[$valor]));
		$rowbus = $bus_res->fetch(PDO::FETCH_ASSOC);		
		$calificacion = $rowbus["correcta"];
	}

	$ok    = "";
	$error = "";

	$sql = $v->dbh->prepare("insert into respuestas_examen (id_usuario,id_examen,id_pregunta,respuesta,calificacion,tipo_preg)values(?,?,?,?,?,?)");
	if($sql->execute(array($_SESSION["Id_Usuario"],$_REQUEST["id_examen"],$row_preg["id_preg"],$respuesta,$calificacion,$row_preg["tipo"])))
		$ok = "ok";
	else
		$error = "error";

	echo '<br>Pregunta '.$i.'.- respuesta: '.$respuesta.' calificación '.$calificacion;
	$i++;
}
?>
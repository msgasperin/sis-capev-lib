function login()
{
  user = $.trim($('#user_ev').val());
  pass = $.trim($('#pass_ev').val());

  if(user == "" || pass == "")
  {
    Swal({ type: 'warning', title: 'Debes ingresar usuario y contraseña', text: '',showConfirmButton: false, timer:1500});
    return false;
  }

  datos = {accion:'loguear',user:user, pass:pass};
  $.ajax({
    url: "fun_json.php",
    type: "POST",
    data: datos
  }).done(function(res){
    console.log(JSON.stringify(res));
    if(res.cont == 1)
    {          
      Swal({type: 'success',  title: '¡Bienvenido!',text: 'Es un gran día',  showConfirmButton: false});
      redireccionar(1);      
    }
    else
    {
      Swal({type: 'error',  title: 'Los datos ingresados no corresponden a una cuenta valida',text: '',  showConfirmButton: true});
      return false;
    }      
  });
}

function cierre()
{
  datos = {accion:'cerrarsesion'};
  $.ajax({
    url: "fun_json.php",
    type: "POST",
    data: datos
  }).done(function(res){
    console.log(JSON.stringify(res));
    if(res.cont == 1)
    {          
      Swal({type: 'success',  title: 'Cierre de sesión correcto',text: '',  showConfirmButton: false});
      redireccionar(2);      
    }
    else
    {
      Swal({type: 'error',  title: 'Hubo un problema, vuelve a intentarlo',text: '',  showConfirmButton: true});
      return false;
    }      
  });
}

function verpuntos_individuales()
{     
  datos = {accion:'suma_puntos'};

  $.ajax({
  url: "fun_json.php",
  type: "POST",
  data: datos
  }).done(function(res){        
    $('#res_puntos_individuales').html(res.puntos+' pts.');
  });//Cierre del ajax
}

function ver_detalle_puntos(id_usuario,origen)
{
  $('#mod_detalle_puntos').modal('show');
  $("#res_ver_detalle_puntos").html('<div id="wait"><div id="loader-wrap"><div id="loader"><div id="loader2"></div></div><p>Cargando...</p></div></div>');  
  $.post("fun_gen.php", {accion:'ver_detalle_puntos', id_usuario:id_usuario, origen:origen}, function(data)
  {         
    $('#res_ver_detalle_puntos').html(data);    
  });
}

function bandeja_ranking()
{  
  anio = $('#filtro_anio').val();
  $("#res_ver_bandeja_ranking").html('<div id="wait"><div id="loader-wrap"><div id="loader"><div id="loader2"></div></div><p>Cargando...</p></div></div>');  
  $.post("fun_gen.php", {accion:'bandeja_ranking', anio:anio}, function(data)
  {         
    $('#res_ver_bandeja_ranking').html(data);
    $('#tbl_bandeja_ranking').DataTable({
        "language": {
          "url": "//cdn.datatables.net/plug-ins/1.10.15/i18n/Spanish.json"
        },
        "order": [[3,"desc"]]
      });    
  });
}

function reponde_examen(origen,user)
{   
  if(user == "")
    redireccionar(1);
  
  destino = $('#destino_examen').val();
  usuario = $('#sesion_activa').val();
  if(destino == 1)
  {    
    if(origen == 1)
    {
      swal({
        title: '¿Estás seguro?',
        text: 'El exámen será contestado',
        type: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Sí, Contestar!',
        cancelButtonText: 'Cancelar'
        }).then((result) => {
        if (result.value) 
        {      
          $.ajax({
          url: "fun_json.php",
          type: "POST",
          data: $("#formcontesta_exam").serialize()+'&accion=reponde_examen&usuario='+usuario
          }).done(function(res){        
            if(res.error == 0)
            {              
              Swal({ type: 'success', title: 'Respuestas enviadas', text: 'CORRECTAMENTE',showConfirmButton: false, timer:1500});
              $('#mod_vista_examen').modal('hide');
              bandeja_examen_gral();
            }
            else
            {
              Swal({ type: 'error', title: res.error+' respuestas', text: 'No fueron almacenadas',showConfirmButton: false, timer:1500});
              return false;
            }
          });//Cierre del ajax
        }//Confirmación de la acción
      })//Cierre del swal
    }
    else
    {
      $.ajax({
        url: "fun_json.php",
        type: "POST",
        data: $("#formcontesta_exam").serialize()+'&accion=reponde_examen'
        }).done(function(res){        
          if(res.error == 0)
          {              
            Swal({ type: 'success', title: 'Respuestas enviadas', text: 'CORRECTAMENTE',showConfirmButton: false, timer:1500});
            $('#mod_vista_examen').modal('hide');
            bandeja_examen_gral();
          }
          else
          {
            Swal({ type: 'error', title: res.error+' respuestas', text: 'No fueron almacenadas',showConfirmButton: false, timer:1500});
            return false;
          }
        });//Cierre del ajax
    }//else
  }
}

//Funciones de examen
function valida_ok_examen(id_usuario,id_examen,calificacion)
{    
  swal({
  title: '¿Estás seguro se calificará el examen?',
  text: "",
  type: 'warning',
  showCancelButton: true,
  confirmButtonColor: '#3085d6',
  cancelButtonColor: '#d33',
  confirmButtonText: 'Sí, calificar!',
  cancelButtonText: 'Cancelar'
  }).then((result) => {
    if (result.value) 
    {       
      datos = {accion:'valida_ok_examen',id_usuario:id_usuario, id_examen:id_examen, calificacion:calificacion};
      $.ajax({
        url: "fun_json.php",
        type: "POST",
        data: datos
      }).done(function(res){
        console.log(JSON.stringify(res));
        if(res.cont == 1)
        {          
          Swal({type: 'success',  title: 'Examen calificado',text: 'CORRECTAMENTE',  showConfirmButton: true});
          $('#mod_vista_examen').modal('hide');
          $('#reng'+id_usuario).remove();
        }
        else if(res.cont == 2)
        {
          Swal({type: 'error',  title: 'Hubo un problema',text: 'VUELVE A INTENTARLO',  showConfirmButton: true});
          return false;
        }      
      });
    }
  });
}


function revisa_examen(id_exam,nom_exam,id_usuario,imagen)
{    
  $('#mod_vista_examen').modal('show');
  $('#titulo_vista_exam').html('Revisar Examen');
  $("#res_ver_vista_previa").html('');
  $.post("fun_gen.php", {accion:'ver_vista_examen_revision',id_exam:id_exam, id_usuario:id_usuario, imagen:imagen, nom_exam:nom_exam}, function(data)
  {        
    $("#res_ver_vista_previa").html(data);     
  });   
}

function ver_vista_examen_contestado(id_exam,nom_exam,id_usuario,imagen)
{    
  $('#mod_vista_examen').modal('show');
  $('#titulo_vista_exam').html('Revisar Examen');
  $("#res_ver_vista_previa").html('');
  $.post("fun_gen.php", {accion:'ver_vista_examen_contestado',id_exam:id_exam, id_usuario:id_usuario, imagen:imagen, nom_exam:nom_exam}, function(data)
  {        
    $("#res_ver_vista_previa").html(data);     
  });   
}

function revision_pregunta(decision,id_res_examen,id_usuario,imagen,nom_exam,id_examen)
{  
  if(decision == 0)
    mensaje = '¿Estás seguro que la respuesta es Incorrecta?';
  else if(decision == 1)
    mensaje = '¿Estás seguro que es medio punto?';
  else
    mensaje = '¿Estás seguro que es la respuesta correcta?';    

  swal({
  title: mensaje,
  text: "",
  type: 'warning',
  showCancelButton: true,
  confirmButtonColor: '#3085d6',
  cancelButtonColor: '#d33',
  confirmButtonText: 'Sí, Seguro!',
  cancelButtonText: 'Cancelar'
  }).then((result) => {
    if (result.value) 
    {       
      datos = {accion:'revision_pregunta',decision:decision, id_res_examen:id_res_examen};
      $.ajax({
        url: "fun_json.php",
        type: "POST",
        data: datos
      }).done(function(res){
        console.log(JSON.stringify(res));
        if(res.cont == 1)
        {          
          revisa_examen(id_examen,nom_exam,id_usuario,imagen);  
        }
        else if(res.cont == 2)
        {
          Swal({type: 'error',  title: 'Hubo un problema',text: 'VUELVE A INTENTARLO',  showConfirmButton: true});
          return false;
        }      
      });
    }
  });
}

function bandeja_revisa_exam(bandeja)
{
  anio = $('#anio_b_exam').val();
  $("#res_ver_bandeja_rev_exam").html('<div id="wait"><div id="loader-wrap"><div id="loader"><div id="loader2"></div></div><p>Cargando...</p></div></div>');  
  $.post("fun_gen.php", {accion:'bandeja_revisa_exam', bandeja:bandeja, anio:anio}, function(data)
  {         
    $('#res_ver_bandeja_rev_exam').html(data);
    $('#tbl_bandeja_revisa_examen').DataTable({
        "language": {
          "url": "//cdn.datatables.net/plug-ins/1.10.15/i18n/Spanish.json"
        },
        "order": [[0,"asc"]]
      });    
  });
}

function bandeja_examen_gral()
{
  $("#res_ver_bandeja_examen_gral").html('<div id="wait"><div id="loader-wrap"><div id="loader"><div id="loader2"></div></div><p>Cargando...</p></div></div>');
  id_col = $('#filtro_colaborador').val();

  $.post("fun_gen.php", {accion:'bandeja_examen_gral', id_col:id_col}, function(data)
  {         
    $('#res_ver_bandeja_examen_gral').html(data);
    $('#tbl_bandeja_examen_gral').DataTable({
        "language": {
          "url": "//cdn.datatables.net/plug-ins/1.10.15/i18n/Spanish.json"
        },
        "order": [[0,"asc"]]
      });    
  });
}

function bandeja_examen_calificado()
{
  $("#res_ver_bandeja_examen_calificado").html('<div id="wait"><div id="loader-wrap"><div id="loader"><div id="loader2"></div></div><p>Cargando...</p></div></div>');
  id_col = $('#filtro_colaborador').val();

  $.post("fun_gen.php", {accion:'bandeja_examen_calificado', id_col:id_col}, function(data)
  {         
    $('#res_ver_bandeja_examen_calificado').html(data);
    $('#tbl_bandeja_examen_calificado').DataTable({
        "language": {
          "url": "//cdn.datatables.net/plug-ins/1.10.15/i18n/Spanish.json"
        },
        "order": [[0,"asc"]]
      });    
  });
}

function desactiva_notif()
{
  datos = {accion:'desactiva_notif'};
  $.ajax({
    url: "fun_json.php",
    type: "POST",
    data: datos
  }).done(function(res){
    console.log(JSON.stringify(res));    
  });
}

function pregunta_contesta(id_exam, nom_exam , imagen, destino)
{
  swal({
  title: 'Una vez que entres al examen no tendrás otra opotunidad para contestarlo',
  text: "¿Estás seguro de querer contestarlo?",
  type: 'warning',
  showCancelButton: true,
  confirmButtonColor: '#3085d6',
  cancelButtonColor: '#d33',
  confirmButtonText: 'Sí, Contestar!',
  cancelButtonText: 'Cancelar'
  }).then((result) => {
    if (result.value) 
    {       
      contesta_examen(id_exam, nom_exam , imagen, destino);
      $('#destino_examen').val(1);
    }
  });
}

function contesta_examen(id_exam, nom_exam , imagen, destino)
{     
  $('#mod_vista_examen').modal('show');
  if(destino == 1)
  {
    $('#destino_examen').val(0);
    $('#titulo_vista_exam').html('Vista Previa Examen');
  }
  else
    $('#titulo_vista_exam').html('Contestar Examen');

  $("#res_ver_vista_previa").html('');
  $.post("fun_gen.php", {accion:'ver_vista_examen',id_exam:id_exam, imagen:imagen, origen:2, destino:destino}, function(data)
  {        
    $("#res_ver_vista_previa").html(data);     
  });   
}

function ver_vista_examen(origen)
{   
  id       = $('#cat_examen').val();
  id       = id.split('&&');
  id_exam  = id[0];
  nom_exam = id[1];
  dirigido = id[2];
  estatus  = id[3];
  imagen   = id[4];

  if(id_exam == 0)
  {
    Swal({type: 'warning',  title: 'Debes seleccionar un examen', text: '',  showConfirmButton: false, timer:1500});
    return false;
  }

  $('#mod_vista_examen').modal('show');
  $('#titulo_vista_exam').html('Vista previa');
  $("#res_ver_vista_previa").html('');
  $.post("fun_gen.php", {accion:'ver_vista_examen',id_exam:id_exam, imagen:imagen, origen:origen}, function(data)
  {        
    $("#res_ver_vista_previa").html(data);     
  });   
}

function bloqear_desactivar_exam()
{
  id = $('#cat_examen').val();
  id = id.split('&&');   
  estatus = id[3];  
  if(estatus == 2) //Examen publicado
  {
    $('#btn_desactiva_exam').prop('disabled',true);
    //$('#btnasigna').prop('disabled',true);
  }
  else
  {
    $('#btn_desactiva_exam').prop('disabled',false);
    //$('#btnasigna').prop('disabled',false);
  }
}

function antesver_examen()
{
  id = $('#cat_examen').val();
  id = id.split('&&');   
  id_examen = id[0];
  estatus = id[3];
  $("#aquien_asigna").selectpicker('refresh'); 
  ver_asigna_examen(id_examen, estatus);
}

function ver_asigna_examen(id_examen, estatus)
{ 
  if(id_examen == 0)
  {
    Swal({type: 'warning',  title: 'Debes seleccionar un examen', text: '',  showConfirmButton: false, timer:1500});
    return false;
  }

 /* if(estatus == 2) //Si está publicado
    $('#form_asigna_examen').hide();
  else
    $('#form_asigna_examen').show();*/


  $('#res_ver_asignaciones_examen').html('');
  $('#mod_asigna_examen').modal('show');

  $.post("fun_gen.php", {accion:'ver_asigna_examen',id_examen:id_examen, estatus:estatus}, function(data)
  {        
    $("#res_ver_asignaciones_examen").html(data);     
  });
}

function asignar_examen()
{
  id = $('#cat_examen').val();
  id = id.split('&&');   
  id_examen = id[0];
  aquien_asigna = $('#aquien_asigna').val();

  if(aquien_asigna == 0)
  {    
    Swal({type: 'error',  title: 'Debes seleccionar una opción',text: '',  showConfirmButton: false, timer: 1500});
    return false;   
  }
  else if(id_examen == 0)
  {    
    Swal({type: 'error',  title: 'Debes seleccionar un examen',text: '',  showConfirmButton: false, timer: 1500});
    return false;   
  }

  datos = {accion:'asignar_examen',aquien_asigna:aquien_asigna, id_examen:id_examen};

  $.ajax({
    url: "fun_json.php",
    type: "POST",
    data: datos
  }).done(function(res){
    console.log(JSON.stringify(res));
    if(res.cont == 1)
    {            
      $("#aquien_asigna").selectpicker('refresh');            
      ver_asigna_examen(id_examen);
    }
    else if(res.cont == 2)
    {
      Swal({type: 'error',  title: 'Hubo un problema',text: 'VUELVE A INTENTARLO',  showConfirmButton: true});
      return false;
    }       
    else if(res.cont == 3)
    {
      Swal({type: 'info',  title: 'El exámen ya se asignó a todos los usuarios',text: 'por lo tanto no puedes volver a asignarlo',  showConfirmButton: true});
      return false;
    }
  });
}

function borra_asigna_examen(id_examen,id_reg,id_usuario)
{
  datos = {accion:'borra_asigna_examen',id_reg:id_reg, id_examen:id_examen, id_usuario:id_usuario};

  $.ajax({
    url: "fun_json.php",
    type: "POST",
    data: datos
  }).done(function(res){
    console.log(JSON.stringify(res));
    if(res.cont == 1)
    {            
      ver_asigna_examen(id_examen);
    }
    else if(res.cont == 2)
    {
      Swal({type: 'error',  title: 'Hubo un problema',text: 'VUELVE A INTENTARLO',  showConfirmButton: true});
      return false;
    }           
    else if(res.cont == 3)
    {
      Swal({type: 'error',  title: 'Este trabajador ya contestó el Examen',text: 'NO SE PUEDE ELIMINAR',  showConfirmButton: true});
      return false;
    } 
  });
}

function publicar_examen(id_exam,nom_exam)
{  
  swal({
  title: '¿Estás seguro?',
  text: "El exámen será PUBLICADO!",
  type: 'warning',
  showCancelButton: true,
  confirmButtonColor: '#3085d6',
  cancelButtonColor: '#d33',
  confirmButtonText: 'Sí, Publicar!',
  cancelButtonText: 'Cancelar'
  }).then((result) => {
    if (result.value) 
    {       
      datos = {accion:'publicar_examen',id_exam:id_exam, nom_exam:nom_exam};
      $.ajax({
        url: "fun_json.php",
        type: "POST",
        data: datos
      }).done(function(res){
        console.log(JSON.stringify(res));
        if(res.cont == 1)
        {
          limpiar_divs_examen();
          limpia_campos_exam();
          Swal({type: 'success',  title: 'Exámen publicado', text:'CORRECTAMENTE', showConfirmButton: false,  timer: 1500}); 
          combo_examen();               
        }
        else if(res.cont == 2)
        {
          Swal({type: 'error',  title: 'Hubo un problema',text: 'VUELVE A INTENTARLO',  showConfirmButton: true});
          return false;
        }       
        else if(res.cont == 3)
        {
          Swal({type: 'info',  title: 'El exámen se publicó',text: 'PERO HUBO UN PROBLEMA CON LA NOTIFICACIÓN',  showConfirmButton: true});
          return false;
        }
      });
    }
  });
}

function modal_respuestas(id_preg,id_exam,pregunta,estatus_exam)
{
  $('#tit_pregunta').html('');
  $('#desc_respuesta').val('');
  $('#id_exam_res').val('');
  $('#id_preg_res').val('');
  $('#estatus_exam_res').val('');

  $('#mod_respuestas').modal('show');
  $('#tit_pregunta').html(pregunta);
  $('#id_exam_res').val(id_exam);
  $('#id_preg_res').val(id_preg);
  $('#estatus_exam_res').val(estatus_exam);

  if(estatus_exam == 1)
    $('#form_captura_res').show();
  else
    $('#form_captura_res').hide();

  ver_respuestas_preg(id_preg,id_exam,estatus_exam);
}

function guardar_respuesta()
{
  id_exam   = $('#id_exam_res').val();
  id_preg   = $('#id_preg_res').val();
  respuesta = $.trim($('#desc_respuesta').val());
  estatus   = $('#estatus_exam_res').val();

  if(respuesta == "")
  {
    Swal({type: 'warning',  title: 'Debes ingresar una respuesta', text: '',  showConfirmButton: false, timer:1000});
    return false;
  }
  if(id_exam == "" || id_preg == "")
  {
    Swal({type: 'warning',  title: 'Hay un problema con la obtención de datos', text: 'VUELVE A INICIAR SESIÓN',  showConfirmButton: false, timer:1000});
    return false; 
  }

  datos = {accion:'guardar_respuesta',id_exam:id_exam, id_preg:id_preg, respuesta:respuesta};

  $.ajax({
    url: "fun_json.php",
    type: "POST",
    data: datos
  }).done(function(res){
    console.log(JSON.stringify(res));
    if(res.cont == 1)
    {
      //Swal({type: 'success',  title: 'Pregunta registrada', text:'CORRECTAMENTE', showConfirmButton: false,  timer: 1500});      
      $('#desc_respuesta').val('');    
      ver_respuestas_preg(id_preg,id_exam,estatus);            
    }
    else if(res.cont == 2)
    {
      Swal({type: 'error',  title: 'Hubo un problema',text: 'VUELVE A INTENTARLO',  showConfirmButton: true});
      return false;
    }       
  });
}

function borrar_respuesta(id_res,id_preg,id_exam,estatus_exam)
{  
  datos = {id_res:id_res, id_exam:id_exam, id_preg:id_preg, accion:'borrar_respuesta'};

  $.ajax({
    url: "fun_json.php",
    type: "POST",
    data: datos
  }).done(function(res){
    console.log(JSON.stringify(res));
    if(res.cont == 1)
    {
      Swal({type: 'success',  title: 'Respuesta eliminada', text:'CORRECTAMENTE', showConfirmButton: false,  timer: 1000});      
      ver_respuestas_preg(id_preg,id_exam,estatus_exam);            
    }
    else if(res.cont == 2)
    {
      Swal({type: 'error',  title: 'Hubo un problema',text: 'VUELVE A INTENTARLO',  showConfirmButton: true});
      return false;
    }       
  });
}

function respuesta_correcta(id_res,id_preg,id_exam,respuesta,estatus_exam)
{  
  datos = {id_res:id_res, id_exam:id_exam, id_preg:id_preg, respuesta:respuesta,  accion:'respuesta_correcta'};

  $.ajax({
    url: "fun_json.php",
    type: "POST",
    data: datos
  }).done(function(res){
    console.log(JSON.stringify(res));
    if(res.cont == 1)
    {
      //Swal({type: 'success',  title: 'Respuesta eliminada', text:'CORRECTAMENTE', showConfirmButton: false,  timer: 1000});      
      ver_respuestas_preg(id_preg,id_exam,estatus_exam);            
    }
    else if(res.cont == 2)
    {
      Swal({type: 'error',  title: 'Hubo un problema',text: 'VUELVE A INTENTARLO',  showConfirmButton: true});
      return false;
    }       
  });
}

function ver_respuestas_preg(id_preg,id_exam,estatus_exam)
{ 
  $("#res_ver_respuestas_preg").html('');
  $.post("fun_gen.php", {accion:'ver_respuestas_preg',id_preg:id_preg, id_exam:id_exam, estatus_exam:estatus_exam}, function(data)
  {        
    $("#res_ver_respuestas_preg").html(data);     
  });   
}

function limpiar_divs_examen()
{
  $('#res_form_preg').html('');
  $('#res_ver_preguntas_examen').html('');
}

function guardar_pregunta()
{
  id       = $('#cat_examen').val();
  id       = id.split('&&');
  id_exam  = id[0];
  nom_exam = id[1];
  dirigido = id[2];
  pregunta = $.trim($('#pregunta').val());
  tipo     = $('#tipo_preg').val();
  
  if(pregunta == "" || tipo == 0)
  {
    Swal({type: 'warning',  title: 'La pregunta y el tipo de pregunta',text: 'SON NECESARIOS',  showConfirmButton: false, timer:1000});
    return false;
  }

  datos = {pregunta:pregunta, tipo:tipo, id_exam:id_exam, nom_exam:nom_exam, accion:'guardar_pregunta'};

  $.ajax({
    url: "fun_json.php",
    type: "POST",
    data: datos
  }).done(function(res){
    console.log(JSON.stringify(res));
    if(res.cont == 1)
    {
      Swal({type: 'success',  title: 'Pregunta registrada', text:'CORRECTAMENTE', showConfirmButton: false,  timer: 1500});
      $('#pregunta').val('');
      $('#tipo_preg').val(0);
      $('#tipo_preg').change();
      ver_preguntas_examen(id_exam,nom_exam,0);            
    }
    else if(res.cont == 2)
    {
      Swal({type: 'error',  title: 'Hubo un problema',text: 'VUELVE A INTENTARLO',  showConfirmButton: true});
      return false;
    }       
  });
}

function borrar_pregunta(id_preg,id_exam,nom_exam)
{  
  datos = {id_preg:id_preg, id_exam:id_exam, nom_exam:nom_exam, accion:'borrar_pregunta'};

  $.ajax({
    url: "fun_json.php",
    type: "POST",
    data: datos
  }).done(function(res){
    console.log(JSON.stringify(res));
    if(res.cont == 1)
    {
      Swal({type: 'success',  title: 'Pregunta eliminada', text:'CORRECTAMENTE', showConfirmButton: false,  timer: 1000});      
      ver_preguntas_examen(id_exam,nom_exam,0);            
    }
    else if(res.cont == 2)
    {
      Swal({type: 'error',  title: 'Hubo un problema',text: 'VUELVE A INTENTARLO',  showConfirmButton: true});
      return false;
    }       
  });
}

function ver_preguntas_examen(id_exam,nom_exam,origen)
{
  if(origen == 1)
  {
    id       = $('#cat_examen').val();
    id       = id.split('&&');
    id_exam  = id[0];
    nom_exam = id[1];
    imagen   = id[4];
  }
  $.post("fun_gen.php", {accion:'ver_preguntas_examen', id_exam:id_exam, nom_exam:nom_exam, imagen:imagen}, function(data)
  {        
    $("#res_ver_preguntas_examen").html(data);     
  });   
}

function subir_imagen_exam()
{ 
  file0    = document.getElementById('imagen_exam');
  file     = file0.files[0];
  id       = $('#cat_examen').val();
  id       = id.split('&&');
  id_exam  = id[0];
  nom_exam = id[1];
  dirigido = id[2];
  estatus  = id[3];
  imagen   = id[4];

  if(typeof(file) == "undefined")
  {
    Swal({type: 'warning',  title: 'Debes seleccionar un archivo', text: 'es obligatorio',  showConfirmButton: false,  timer: 1500});      
    return false;
  }

  //if(!document.getElementById('archivo'+idres).value.match(/\.(jpeg)$/))
  if (!(/\.(jpg|jpeg|png|gif)$/i).test(file.name))
  {
    Swal({type: 'warning',  title: 'Debes elegir una imagen', text: 'es necesario',  showConfirmButton: false,  timer: 1500});      
    return false;
  }      

  var data   = new FormData();
  data.append('accion','subir_foto_examen');data.append('doc',file);data.append('id_exam',id_exam);

  $.ajax({
    url: "fun_json.php",
    type: "POST",
    data: data,
    contentType:false,
    processData:false,
    cache:false
  }).done(function(res){
    if(res.cont == 1)
    {
      verfotos(id_exam,0);        
    }
    else if(res.cont == 2)
    {
      Swal({ type: 'error', title: 'El archivo excede 1MB', text: 'REDÚCELO',showConfirmButton: true});        
      return false;
    }
    else if(res.cont == 3)
    {
      Swal({ type: 'error', title: 'Hubo un problema', text: 'VUELVE A INTENTARLO',showConfirmButton: false, timer: 1000});        
      return false; 
    }
  });  
}

function verfotos(id,origen)
{
  if(origen == 1)
  {
    id       = $('#cat_examen').val();
    id       = id.split('&&');
    id  = id[0];    
  }
  $.post("fun_gen.php", {accion:'ver_foto_examen', id:id}, function(data)
  {        
    $("#ver_foto_examen").html(data);     
  });   
}

function borrar_foto_exam(id,nom_arch)
{  
  datos = {id:id, nom_arch:nom_arch, accion:'borrar_foto_exam'};

  $.ajax({
    url: "fun_json.php",
    type: "POST",
    data: datos
  }).done(function(res){
    console.log(JSON.stringify(res));
    if(res.cont == 1)
    {
     verfotos(id,0);
    }
    else if(res.cont == 2)
    {
      Swal({type: 'error',  title: 'Hubo un problema',text: 'VUELVE A INTENTARLO',  showConfirmButton: true});
      return false;
    }       
  });
}

function combo_examen()
{     
  anio = $('#anio_cat_exam').val();
  $.post("fun_gen.php", {accion:'carga_combo_examen', anio:anio}, function(data)
  {        
    $("#cat_examen").html(data); 
    $("#cat_examen").selectpicker('refresh');   
  }); 
}

function limpia_campos_exam()
{
  $('#nvo_examen').val('');
  $('#examen_a').val(0);
  $('#examen_a').change();
  $('#collapse_nvo_examen').collapse('hide');
}

function guarda_cat_examen()
{
  nvo_examen       = $.trim($('#nvo_examen').val());
  fec_limit_examen = $('#fec_limit_examen').val();
  
  if(nvo_examen == "" || fec_limit_examen == '')
  {
    Swal({type: 'warning',  title: 'Los campos con *',text: 'SON NECESARIOS',  showConfirmButton: false, timer:1500});
    return false;
  }

  datos = {nvo_examen:nvo_examen, fec_limit_examen:fec_limit_examen, accion:'guarda_cat_examen'};

  $.ajax({
    url: "fun_json.php",
    type: "POST",
    data: datos
  }).done(function(res){
    console.log(JSON.stringify(res));
    if(res.cont == 1)
    {
      Swal({type: 'success',  title: 'Registro almacenado', text:'CORRECTAMENTE', showConfirmButton: false,  timer: 2000});
      combo_examen();      
      $('#nvo_examen').val('');
      $('#fec_limit_examen').val('');
      $('#collapse_nvo_examen').collapse('hide');          
    }
    else if(res.cont == 2)
    {
      Swal({type: 'error',  title: 'Hubo un problema',text: 'VUELVE A INTENTARLO',  showConfirmButton: true});
      return false;
    }       
  });
}

function desactivar_examen()
{
  id       = $('#cat_examen').val();
  id       = id.split('&&');
  id_exam  = id[0];
  nom_exam = id[1];
  dirigido = id[2];
   
  if(id_exam == 0)
  {
    Swal({type: 'warning',  title: 'Debes seleccionar una opción', text: '', showConfirmButton: false, timer: 1500});
    return false;
  }

  swal({
  title: '¿Estás seguro?',
  text: "El exámen será desactivado!",
  type: 'warning',
  showCancelButton: true,
  confirmButtonColor: '#3085d6',
  cancelButtonColor: '#d33',
  confirmButtonText: 'Sí, Desactivar!',
  cancelButtonText: 'Cancelar'
  }).then((result) => {
    if (result.value) 
    {       
      datos = {accion: 'desactivar_examen', id_exam:id_exam, nom_exam:nom_exam};

      $.ajax({
        url: "fun_json.php",
        type: "POST",
        data: datos
      }).done(function(res){
        console.log(JSON.stringify(res));
        if(res.cont == 1)
        {
          Swal({type: 'success',  title: 'Examen desactivado', text:'CORRECTAMENTE', showConfirmButton: false,  timer: 2000});
          combo_examen();
          limpia_campos_exam();
          limpiar_divs_examen();
        }
        else if(res.cont == 2)
        {
          Swal({type: 'error',  title: 'Hubo un problema',text: 'VUELVE A INTENTARLO',  showConfirmButton: true});
          return false;
        }        
      });
    }
  });
}

function form_preguntas()
{     
  id       = $('#cat_examen').val();
  id       = id.split('&&');
  id_exam  = id[0];
  nom_exam = id[1];
  dirigido = id[2];
  estatus  = id[3];

  if(id_exam == 0)
  {
    Swal({type: 'warning',  title: 'Debes seleccionar un examen', text: '', showConfirmButton: false, timer: 1500});
    return false;
  }
  $.post("fun_gen.php", {accion:'form_preguntas', id_exam:id_exam, estatus:estatus}, function(data)
  {        
    $("#res_form_preg").html(data);    
  });   
}

//Funciones de preparación

function combo_preparacion()
{   
  $('#prep_usuario').val(0);
  $('#prep_usuario').change();
  $.post("fun_gen.php", {accion:'carga_combo_prep'}, function(data)
  {        
    $("#prep_concepto").html(data); 
    $("#prep_concepto").selectpicker('refresh');   
  }); 
}

function modal_preparacion()
{
  $('#modpreparacion').modal('show');
  $('#puntos_prep').val('');
  $('#nom_concepto').val('');
}

function numeros(e)
{
  tecla = e.which || e.keyCode;
  patron = /\d/; // Solo acepta números
  te = String.fromCharCode(tecla);
  return (patron.test(te) || tecla == 9 || tecla == 8 || tecla == 46 || tecla == 127);
  // 46 es el punto, 127 DEL, 9 TAB, 8 Retroceso
}  

function guardar_concepto_prep()
{
  concepto = $.trim($('#nom_concepto').val());
  puntos   = $.trim($('#puntos_prep').val());
  
  if(concepto == "0" || puntos == 0 || puntos == '')
  {
    Swal({type: 'warning',  title: 'El concepto y los puntos son necesarios',text: '',  showConfirmButton: false, timer:1500});
    return false;
  }

  datos = {concepto:concepto, puntos:puntos, accion:'guarda_prep_cat'};

  $.ajax({
    url: "fun_json.php",
    type: "POST",
    data: datos
  }).done(function(res){
    console.log(JSON.stringify(res));
    if(res.cont == 1)
    {
      Swal({type: 'success',  title: 'Registro almacenado', text:'CORRECTAMENTE', showConfirmButton: false,  timer: 2000});
      combo_preparacion();
      $("#prep_concepto").val(res.id);
      $('#prep_concepto').change();      
      $('#modpreparacion').modal('hide');           
    }
    else if(res.cont == 2)
    {
      Swal({type: 'error',  title: 'Hubo un problema',text: 'VUELVE A INTENTARLO',  showConfirmButton: true});
      return false;
    }       
  });
}

function borrar_concepto_prep()
{
  id      = $('#prep_concepto').val();
  id      = id.split('&&');
  id_prep = id[0];
  puntos  = id[1];
   
  if(id_prep == 0)
  {
    Swal({type: 'warning',  title: 'Debes seleccionar una opción', text: '', showConfirmButton: false, timer: 1500});
    return false;
  }

  swal({
  title: '¿Estás seguro?',
  text: "El concepto será eliminado!",
  type: 'warning',
  showCancelButton: true,
  confirmButtonColor: '#3085d6',
  cancelButtonColor: '#d33',
  confirmButtonText: 'Sí, Eliminar!',
  cancelButtonText: 'Cancelar'
  }).then((result) => {
    if (result.value) 
    {       
      datos = {accion: 'borrar_concepto_prep', id_prep:id_prep};

      $.ajax({
        url: "fun_json.php",
        type: "POST",
        data: datos
      }).done(function(res){
        console.log(JSON.stringify(res));
        if(res.cont == 1)
        {
          Swal({type: 'success',  title: 'Concepto eliminado', text:'CORRECTAMENTE', showConfirmButton: false,  timer: 2000});
          combo_preparacion();
        }
        else if(res.cont == 2)
        {
          Swal({type: 'error',  title: 'Hubo un problema',text: 'VUELVE A INTENTARLO',  showConfirmButton: true});
          return false;
        }        
      });
    }
  });
}

function registra_preparacion()
{
  id          = $('#prep_concepto').val();
  id          = id.split('&&');
  id_prep     = id[0];
  puntos      = id[1];
  concepto    = id[2];
  colaborador = $('#prep_usuario').val();
   
  if(id_prep == 0)
  {
    Swal({type: 'warning',  title: 'Los campos con *', text: 'SON NECESARIOS', showConfirmButton: false, timer: 1500});
    return false;
  }

  swal({
  title: '¿Estás seguro?',
  text: "El registro será almacenado!",
  type: 'warning',
  showCancelButton: true,
  confirmButtonColor: '#3085d6',
  cancelButtonColor: '#d33',
  confirmButtonText: 'Sí, Guardar!',
  cancelButtonText: 'Cancelar'
  }).then((result) => {
    if (result.value) 
    {       
      datos = {accion: 'registra_prep', id_prep:id_prep, puntos:puntos, concepto:concepto, colaborador:colaborador};

      $.ajax({
        url: "fun_json.php",
        type: "POST",
        data: datos
      }).done(function(res){
        console.log(JSON.stringify(res));
        if(res.cont == 1)
        {
          Swal({type: 'success',  title: 'Registro almacenado', text:'CORRECTAMENTE', showConfirmButton: false,  timer: 2000});
          $('#filtro_colaborador').val(colaborador);
          $('#filtro_colaborador').change();
          $('#prep_usuario').val(0);
          $('#prep_usuario').change();
          combo_preparacion();
          $('#collapse_nvo_prep').collapse('hide');
          ver_preparacion();
        }
        else if(res.cont == 2)
        {
          Swal({type: 'error',  title: 'Hubo un problema',text: 'VUELVE A INTENTARLO',  showConfirmButton: true});
          return false;
        }        
      });
    }
  });
}

function borra_prep(id,concepto,colaborador)
{   
  swal({
  title: '¿Estás seguro?',
  text: "La preparación será eliminada!",
  type: 'warning',
  showCancelButton: true,
  confirmButtonColor: '#3085d6',
  cancelButtonColor: '#d33',
  confirmButtonText: 'Sí, Eliminar!',
  cancelButtonText: 'Cancelar'
  }).then((result) => {
    if (result.value) 
    {       
      datos = {accion: 'borra_prep', id:id, concepto:concepto, colaborador:colaborador};

      $.ajax({
        url: "fun_json.php",
        type: "POST",
        data: datos
      }).done(function(res){
        console.log(JSON.stringify(res));
        if(res.cont == 1)
        {
          Swal({type: 'success',  title: 'Registro eliminado', text:'CORRECTAMENTE', showConfirmButton: false,  timer: 2000});
          $('#renglon'+id).hide();
          $('#collapse_nvo_prep').collapse('hide');          
        }
        else if(res.cont == 2)
        {
          Swal({type: 'error',  title: 'Hubo un problema',text: 'VUELVE A INTENTARLO',  showConfirmButton: true});
          return false;
        }        
      });
    }
  });
}

function ver_preparacion()
{ 
  $("#res_ver_preparacion").html('<div id="wait"><div id="loader-wrap"><div id="loader"><div id="loader2"></div></div><p>Cargando...</p></div></div>');
  id_col = $('#filtro_colaborador').val();

  $.post("fun_gen.php", {accion:'listar_preparacion', id_col:id_col}, function(data)
  {         
    $('#res_ver_preparacion').html(data);
    $('#tbl_lista_preparacion').DataTable({
        "language": {
          "url": "//cdn.datatables.net/plug-ins/1.10.15/i18n/Spanish.json"
        },
        "order": [[0,"asc"]]
      });    
  });
}

function ver_reportes(origen,titulo,fec1,fec2,area,justi)
{  
  if(origen == 4 & area == 0)
  {
    Swal({type: 'warning',  title: 'Debes seleccionar una opción', text: '', showConfirmButton: false,  timer: 1500});
    return false;
  }

  if(origen == 3)
  {
    $.post("fun_gen.php", {accion:'ver_report', origen:origen, fec1:fec1, fec2:fec2, area:area, justi:justi}, function(data)
    {                   
      $("#ver_reportes_excel").html(data);  
    });
  }
  else
  {
    $('#modverpdf').modal('show');
    $('#vertitulo_pdf').html(titulo);  
    $("#vercontenido_pdf").html('<div id="wait"><div id="loader-wrap"><div id="loader"><div id="loader2"></div></div><p>Cargando...</p></div></div>');  
    $.post("fun_gen.php", {accion:'ver_report', origen:origen, fec1:fec1, fec2:fec2, area:area, justi:justi}, function(data)
    {                   
      $("#vercontenido_pdf").html(data);  
    });
  }
}

function si_confirmar() //Confirma una decisión y realiza la acción
{    
  id_confirmacion = $('#id_confirmacion').val(); 
  observacion = $.trim($('#observ_confirmacion').val()); 
  origen = $('#origen_confirmacion').val();

  if(observacion == "")
  {
    Swal({type: 'warning',  title: 'Debes ingresar un motivo', text: 'ES NECESARIO',  showConfirmButton: false, timer:1500}); 
    return false;
  }

  datos = {id_confirmacion:id_confirmacion, observacion:observacion, origen:origen, accion:'confirmar_accion'};
  $.ajax({
    url: "fun_json.php",
    type: "POST",
    data: datos
  }).done(function(res){
    console.log(JSON.stringify(res));
    if(res.cont == 1)
    {      
      limpia_confirm();
      $('#mod_conformacion').modal('hide');      
      Swal({type: 'success',  title: 'Justificado eliminado', text: 'CORRECTAMENTE',  showConfirmButton: false, timer:1500}); 
      $('#renglon'+id_confirmacion).html('');
    }
    else if(res.cont == 2)
    {
      Swal({type: 'error',  title: 'Hubo un problema', text: 'VUELVE A INTENTARLO',  showConfirmButton: false, timer:1500});
      return false;
    }
  }); 
}

function bloquearfecha(campo1,campo2) // bloquear fecha final en función de la elección de la fecha inicial
{  
  if($('#'+campo1).val() == "")
  {
    $('#'+campo2).val('');
    $('#'+campo2).prop('disabled',true);      
  }
  else
    $('#'+campo2).prop('disabled',false);

  $('#'+campo2).attr('min',$('#'+campo1).val());
}

function listaempleados()  //Realiza el filtro de empleados de acuerdo al área seleccionada
{               
  adscripcion  = $('#comboarea').val();
  a = adscripcion.split('&');
  adscripcion = a[0];
  nom_adscrip = a[1];

  direccion    = $('#combodir').val();
  d = direccion.split('&');
  direccion = d[0];
  nom_direc = d[1];

  departamento = $('#combodepto').val();
  dep = departamento.split('&');
  departamento = dep[0];
  nom_depto    = dep[1];

  oficina      = $('#comboofi').val();
  o = oficina.split('&');
  oficina = o[0];
  nom_ofi = o[1];

  bus_sindi    = $('#bus_sindi').val();
  b = bus_sindi.split('&');
  bus_sindi = b[0];
  nom_sindi = b[1];

  busestatus   = $('#busestatus').val();  

  if(busestatus == 0)
  {
    Swal({type: 'warning',  title: 'Debes seleccionar un estatus',text: 'ES NECESARIO',  showConfirmButton: false,  timer: 1500})
    return false;
  }

  $("#veropcionesempleado").html('<div id="wait"><div id="loader-wrap"><div id="loader"><div id="loader2"></div></div><p>Cargando...</p></div></div>');

  $.post("fun_gen.php", {adscripcion:adscripcion, nom_adscrip:nom_adscrip, direccion:direccion, nom_direc:nom_direc, departamento:departamento, nom_depto:nom_depto, oficina:oficina, nom_ofi:nom_ofi, bus_sindi:bus_sindi, nom_sindi:nom_sindi , busestatus:busestatus, accion:15}, function(data)
  {       
    $("#veropcionesempleado").html(data);
    $('#tableempleados').DataTable({
        "language": {
          "url": "//cdn.datatables.net/plug-ins/1.10.15/i18n/Spanish.json"
        },
        "order": [[0,"asc"]]
      });    
  }); 
}

function imprime_pdf(origen,busestatus,adscripcion,nom_adscrip,direccion,nom_direc,departamento,nom_depto,oficina,nom_ofi,bus_sindi,nom_sindi) //Manda a imprimir en excel un reporte
{    
  $('#modverpdf').modal('show');
  if(origen == 2) //Reporte general
    $('#vertitulo_pdf').html('Reporte');

  $.post("fun_gen.php", {accion:23, origen:origen, adscripcion:adscripcion, nom_adscrip:nom_adscrip, direccion:direccion, nom_direc:nom_direc, departamento:departamento, nom_depto:nom_depto, oficina:oficina, nom_ofi:nom_ofi, bus_sindi:bus_sindi, nom_sindi:nom_sindi , busestatus:busestatus}, function(data)
  {         
    $("#vercontenido_pdf").html(data);    
  }); 
}

function cambia_numper(pas) //Cambia el número de personal de un empleado
{
  numperactual = $.trim($('#numperactual').val());
  nuevonumper  = $.trim($('#nuevonumper').val());
  nuevonumper2 = $.trim($('#nuevonumper2').val());
  contrasena   = $.trim($('#contranumper').val());

  if(nuevonumper == "" || contrasena == "")
  {
    Swal({type: 'warning',  title: 'El nuevo No. Personal  y la Contraseña SON NECESARIOS', showConfirmButton: true});
    return false; 
  }

  if(nuevonumper != nuevonumper2)
  {
    Swal({type: 'warning',  title: 'El nuevo número de personal y su confirmación NO coinciden', showConfirmButton: true});
    return false;
  }

  if(contrasena != pas)
  {
    Swal({type: 'error',  title: 'La contraseña es incorrecta', text: 'Vuelve a intentarlo', showConfirmButton: true});
    return false;
  }

  swal({
  title: '¿Estás seguro?',
  text: "El No. de Personal será actualizado!",
  type: 'warning',
  showCancelButton: true,
  confirmButtonColor: '#3085d6',
  cancelButtonColor: '#d33',
  confirmButtonText: 'Sí, actualizar!',
  cancelButtonText: 'Cancelar'
  }).then((result) => {
    if (result.value) 
    {       
      datos = {accion: 'cambia_numper', numperactual:numperactual, nuevonumper:nuevonumper, contrasena:contrasena};

      $.ajax({
        url: "fun_json.php",
        type: "POST",
        data: datos
      }).done(function(res){
        console.log(JSON.stringify(res));
        if(res.cont == 1)
        {
          Swal({type: 'success',  title: 'Actualización de No. Personal', text:'CORRECTAMENTE', showConfirmButton: false,  timer: 2000});
          $('#inpbusnumper').val(nuevonumper);
          recibefolio(2);
          limpia_cambia_numper();
          $('#modcambianumper').modal('hide');          
        }
        else if(res.cont == 2)
        {
          Swal({type: 'error',  title: 'Hubo un problema',text: 'VUELVE A INTENTARLO',  showConfirmButton: true});
          return false;
        }
        else if(res.cont == 3)
        {
          Swal({type: 'warning',  title: 'Se cambió el estatus PERO HUBO UN PROBLEMA con la Información Personal',text: 'COMUNÍCATE CON EL ADMINISTRADOR',  showConfirmButton: true});
          return false;
        }
        else if(res.cont == 4)
        {
          Swal({type: 'warning',  title: 'Se cambió el estatus PERO HUBO UN PROBLEMA con la Información Profesional',text: 'COMUNÍCATE CON EL ADMINISTRADOR',  showConfirmButton: true});
          return false;
        }
        else if(res.cont == 5)
        {
          Swal({type: 'warning',  title: 'Se cambió el estatus PERO HUBO UN PROBLEMA con el cambio en MARCACIONES',text: 'COMUNÍCATE CON EL ADMINISTRADOR',  showConfirmButton: true});
          return false;
        }
        else if(res.cont == 6)
        {
          Swal({type: 'warning',  title: 'Se cambió el estatus PERO HUBO UN PROBLEMA con el cambio en MARCAJES',text: 'COMUNÍCATE CON EL ADMINISTRADOR',  showConfirmButton: true});
          return false;
        }
        else if(res.cont == 7)
        {
          Swal({type: 'error',  title: 'NO TIENES PERMISOS PARA REALIZAR ESTA ACCIÓN',text: 'TEN CUIDADO',  showConfirmButton: true});
          return false;
        }
      });
    }
  });
}

function redireccionar(dir)
{
	if(dir == 1)//Administración
		setTimeout("location.href='admin.php'",1000);
	if(dir == 2)//Cierre de sesión
		setTimeout("location.href='index.php'",1000);				
}
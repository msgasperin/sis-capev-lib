<div class="card transparente borde">  
  <div class="card-body">
    <div class="row">
      <div class="col-12" align="center">
        <img src="images/logo.png" class="img img-fluid">        
      </div>
    </div>    
    <hr>    
    <?php  
      if($_SESSION["Foto"] == "") 
        $foto = "fotos/user.png";
      else
        $foto =  "../sislib/images/usuarios/".$_SESSION["Foto"]."";
    echo '
    <div class="row">
      <div class="col-md-4 offset-md-4 col-12" align="center">
        <img src="'.$foto.'" class="img img-fluid img-thumbnail">        
      </div>
    </div>
    <div class="row">
      <div class="col-12 textmd blanco" align="center">
        <div id="res_puntos_individuales"></div>
      </div>
    </div>
    <div class="row">
      <div class="col-12 textsm blanco" align="center" onclick="verpuntos_individuales();">        
        '.$_SESSION["Nombre"].'
      </div>
    </div>';    
    ?>    
    <div class="row margin5">
      <div class="col-sm-6 offset-sm-3 col-12">        
        <a href="#" class="btn btn-outline-light btn-block btn-sm hint--bottom" aria-label="Regresar" onclick="cierre();">
          Cerrar sesión
        </a>           
      </div>      
    </div>
    <hr>
    <br>
    <div class="nav flex-column nav-pills" id="v-pills-tab" role="tablist" aria-orientation="vertical">
    <?php
    if($_SESSION["UsuarioAdmin"] == 1 and $_SESSION["UsuarioPed"] == 1)
    {
      echo 
      ' <a class="nav-link active menprincipal" id="ctrranking" data-toggle="pill" href="#bandeja_ranking" role="tab" onclick="bandeja_ranking(0);">
          Ranking
        </a>     
        <a class="nav-link menprincipal" id="ctrpreparecion" data-toggle="pill" href="#navpreparacion" role="tab" onclick="ver_preparacion(),$("#filtro_colaborador").val(0),$("#filtro_colaborador").change(),$("#collapse_nvo_prep").collapse("hide");">
          Preparación
        </a>
        <a class="nav-link menprincipal" id="ctrexamen" data-toggle="pill" href="#navexamen" role="tab" onclick="combo_examen(),limpia_campos_exam(),limpiar_divs_examen();">
          Gestión de Exámen
        </a>      
        <a class="nav-link menprincipal" id="ctrmarcaciones" data-toggle="pill" href="#bandeja_rev_exam" role="tab" onclick="bandeja_revisa_exam(0);">
          Revisión Exámenes
        </a>';
    }
    else
    {
      echo'
      <a class="nav-link active menprincipal" id="ctrgestexamen" data-toggle="pill" href="#navexamen_ges" role="tab" onclick="bandeja_examen_gral();">
        Bandeja de Exámenes
      </a>
      <a class="nav-link menprincipal" id="ctrcalificados" data-toggle="pill" href="#navexamen_calificado" role="tab" onclick="bandeja_examen_calificado();">
        Exámenes Calificados
      </a>';
    }   
    ?>
    </div>
  </div>
</div>
<div class="modal fade" id="mod_asigna_examen" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" data-keyboard="false" data-backdrop="static">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header header2">
				<div class="row ancho100">					
					<div class="col-lg-11">Asignación de examen</div>					
        	<div class="col-lg-1" align="right">
		        <button type="button" class="btn btn-sm btn-outline-light marin10 hint--bottom" data-dismiss="modal" aria-label="Cerrar">
		          <i class="fas fa-times fa-lg"></i>
		        </button>
		      </div>
		    </div><!-- row-->		    
      </div><!-- header-->	
		  <div class="modal-body">
		  	<!--<div class="row" style="display: none;" id="form_asigna_examen">-->
		  	<div class="row" id="form_asigna_examen">
		  		<div class="col-12">
		  			<div class="input-group">
		  				<select name="aquien_asigna" id="aquien_asigna" class="selectpicker form-control form-control-sm" data-live-search="true">
		  					<option value="0">Asignar a</option>
		  					<option value="TODOS">TODOS</option>
		  					<?php echo $combo_usuarios; ?>
		  				</select>
		  				<div class="input-group-append">
		  					<button type="button" class="btn btn-sm btn-secondary hint--top" aria-label="Seleccionar" onclick="asignar_examen();">
		  						<i class="fas fa-user-check"></i>
		  					</button>
		  				</div>
		  			</div>
		  		</div>
		  	</div>
		  	<hr>	  		  	
		  	<div id="res_ver_asignaciones_examen"></div>		  	
		  </div><!-- cierre del modal body-->
		  <div class="modal-footer texto1" align="left" style="font-size: 10px;">		  	
		  </div>		 
		</div><!-- CIERRE DEL modal content-->
	</div><!-- CIERRE DEL modal dialog-->
</div><!-- cierre del modal-->


<div class="modal fade" id="mod_detalle_puntos" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" data-keyboard="false" data-backdrop="static">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header header2">
				<div class="row ancho100">					
					<div class="col-lg-11">Detalle de puntos</div>					
        	<div class="col-lg-1" align="right">
		        <button type="button" class="btn btn-sm btn-outline-light marin10 hint--bottom" data-dismiss="modal" aria-label="Cerrar">
		          <i class="fas fa-times fa-lg"></i>
		        </button>
		      </div>
		    </div><!-- row-->		    
      </div><!-- header-->	
		  <div class="modal-body">		  		  	
		  	<div id="res_ver_detalle_puntos"></div>		  	
		  </div><!-- cierre del modal body-->
		  <div class="modal-footer texto1" align="left" style="font-size: 10px;">		  	
		  </div>		 
		</div><!-- CIERRE DEL modal content-->
	</div><!-- CIERRE DEL modal dialog-->
</div><!-- cierre del modal-->


<div class="modal fade" id="mod_vista_examen" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" data-keyboard="false" data-backdrop="static">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header header2">
				<div class="row ancho100">					
					<div class="col-lg-11"><span id="titulo_vista_exam"></span></div>					
        	<div class="col-lg-1" align="right">
		        <button type="button" class="btn btn-sm btn-outline-light marin10 hint--bottom" data-dismiss="modal" aria-label="Cerrar" onclick="reponde_examen(2);">
		          <i class="fas fa-times fa-lg"></i>
		        </button>
		      </div>
		    </div><!-- row-->		    
      </div><!-- header-->	
		  <div class="modal-body">
		  	<input type="hidden" name="destino_examen" value="0" id="destino_examen">
		  	<form action="responder_examen.php" name="formcontesta_exam" id="formcontesta_exam" method="post" target="_blank">
		  		<div id="res_ver_vista_previa"></div>
		  	</form>
		  </div><!-- cierre del modal body-->
		  <div class="modal-footer texto1" align="left" style="font-size: 10px;">
		  	<div id="ver_respuesta_prueba"></div>
		  </div>		 
		</div><!-- CIERRE DEL modal content-->
	</div><!-- CIERRE DEL modal dialog-->
</div><!-- cierre del modal-->

<!-- VENTANA MODAL QUE VISUALIZA LA FICHA DE INFORMACIÓN DEL AGREMIADO-->
<div class="modal fade" id="mod_respuestas" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" data-keyboard="false" data-backdrop="static">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header header2">
				<div class="row ancho100">					
					<div class="col-lg-11">Gestión de respuestas</span></div>					
        	<div class="col-lg-1" align="right">
		        <button type="button" class="btn btn-sm btn-outline-light marin10 hint--bottom" data-dismiss="modal" aria-label="Cerrar">
		          <i class="fas fa-times fa-lg"></i>
		        </button>
		      </div>
		    </div><!-- row-->		    
      </div><!-- header-->	
		  <div class="modal-body">
		  	<input type="hidden" name="id_exam_res" id="id_exam_res">
		  	<input type="hidden" name="id_preg_res" id="id_preg_res">
		  	<input type="hidden" name="estatus_exam_res" id="estatus_exam_res">
		  	<div id="tit_pregunta" class="textsm"></div>
		  	<div class="row" id="form_captura_res">
		  		<div class="col-sm-12 margin10">
		  			Ingresa la respuesta
		  			<div class="input-group">
		  				<input type="text" name="desc_respuesta" id="desc_respuesta" class="form-control form-control-sm" maxlength="300">
		  				<div class="input-group-append">
		  					<button type="button" class="btn btn-sm btn-info" onclick="guardar_respuesta();">
				  				<i class="far fa-save"></i>
				  			</button>
		  				</div>
		  			</div><!-- input group -->
		  		</div><!-- col-->
		  	</div>
		  	<div id="res_ver_respuestas_preg"></div>
		  </div><!-- cierre del modal body-->
		  <div class="modal-footer texto1" align="left" style="font-size: 10px;"></div>		 
		</div><!-- CIERRE DEL modal content-->
	</div><!-- CIERRE DEL modal dialog-->
</div><!-- cierre del modal-->

<!-- VENTANA MODAL QUE VISUALIZA LA FICHA DE INFORMACIÓN DEL AGREMIADO-->
<div class="modal fade" id="modpreparacion" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" data-keyboard="false" data-backdrop="static">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header header2">
				<div class="row ancho100">					
					<div class="col-lg-11">Gestión de preparación</div>					
        	<div class="col-lg-1" align="right">
		        <button type="button" class="btn btn-sm btn-outline-light marin10 hint--bottom" data-dismiss="modal" aria-label="Cerrar">
		          <i class="fas fa-times fa-lg"></i>
		        </button>
		      </div>
		    </div><!-- row-->		    
      </div><!-- header-->	
		  <div class="modal-body">
		  	<div class="row">
		  		<div class="col-sm-12 margin10">
		  			Concepto
		  			<input type="text" name="nom_concepto" id="nom_concepto" class="form-control form-control-sm" maxlength="150">
		  		</div>
		  		<div class="col-6 margin10">
		  			Puntos
		  			<input type="text" name="puntos_prep" id="puntos_prep" class="form-control form-control-sm" onKeyPress="return numeros(event);">
		  		</div>
		  		<div class="col-6 margin20">		  			
		  			<button type="button" class="btn btn-sm btn-info btnborde" onclick="guardar_concepto_prep();">
		  				Guardar
		  			</button>
		  		</div>
		  	</div>
		  </div><!-- cierre del modal body-->
		  <div class="modal-footer texto1" align="left" style="font-size: 10px;"></div>		 
		</div><!-- CIERRE DEL modal content-->
	</div><!-- CIERRE DEL modal dialog-->
</div><!-- cierre del modal-->
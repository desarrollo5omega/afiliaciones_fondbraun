<div data-aos="fade-up" data-aos-duration="1500" class="disenio4 caja-contenido-simple cont-id-<?php echo $contenido->contenido_id ?>" style="background-color: <?php if($contenido->contenido_fondo_color){ echo  $contenido->contenido_fondo_color;  } else if($colorfondo){ echo $colorfondo; }   ?>">
	<?php if($contenido->contenido_imagen){ ?>
		<div class="imagen-contenido">
			<div><img src="/images/<?php echo $contenido->contenido_imagen; ?>"></div>
		</div> </br>
	<?php } ?>
	<?php if($contenido->contenido_titulo_ver == 1){ ?>
		<h2 <?php if($contenido->contenido_color_titulo) { ?> style="color: <?php echo $contenido->contenido_color_titulo; ?>"  <?php } else {?> style="color: #43A135" <?php } ?>><?php echo $contenido->contenido_titulo; ?></h2>
	<?php } ?>
	
	<div>
		<?php if($contenido->contenido_introduccion){?>
			<div class="introduccion">
				<?php echo $contenido->contenido_introduccion; ?>
			</div>
		<?php } ?>
		<?php if($contenido->contenido_descripcion){?>
			<div class="descripcion">
				<?php echo $contenido->contenido_descripcion; ?>
			</div>
		<?php } ?>
		<?php if ($contenido->contenido_archivo) { ?>
			<div align="center" class="archivo">
				<a href="/files/<?php echo $contenido->contenido_archivo ?>" target="blank">Descargar Archivo <i class="fas fa-download"></i></a>
			</div>
		<?php } ?>
		<?php if($contenido->contenido_enlace){ ?>
			<div class="d4-btn-vermas">
				<a href="<?php echo $contenido->contenido_enlace; ?>" <?php if($contenido->contenido_enlace_abrir == 1){ ?> target="_blank" <?php } ?>   class="btn btn-block btn-vermas"> <?php if( $contenido->contenido_vermas){ ?><?php echo $contenido->contenido_vermas; ?><?php } else { ?>Ver Más<?php } ?></a>
			</div>
		<?php } ?>
	</div>
</div>
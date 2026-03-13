<div class="disenio7 caja-contenido-simple mb-4" style="background-color: <?php if($contenido->contenido_fondo_color){ echo  $contenido->contenido_fondo_color;  } else if($colorfondo){ echo $colorfondo; }   ?>">
	<?php if($contenido->contenido_imagen){ ?>
		<div class="content-image">
			<div><img src="/images/<?php echo $contenido->contenido_imagen; ?>"></div>
		</div> </br>
	<?php } ?>
    <div class="contain-detail" >
        <?php if($contenido->contenido_titulo_ver == 1){ ?>
            <div class="content-title">
            <h2><?php echo $contenido->contenido_titulo; ?></h2>
            </div>
            <hr>
        <?php } ?>
		<?php if($contenido->contenido_introduccion){?>
			<div class="content-description">
				<?php echo $contenido->contenido_introduccion; ?>
			</div>
		<?php } ?>
		<?php if ($contenido->contenido_archivo) { ?>
			<div align="center" class="content-file">
				<a href="/files/<?php echo $contenido->contenido_archivo ?>" target="blank">Descargar Archivo <i class="fas fa-download"></i></a>
			</div>
		<?php } ?>
		
		<div class="content-vermas">
			<a href="/page/actividades/detalle?id=<?php echo $contenido->contenido_id; ?>" target="_blank" class="btn btn-block btn-vermas">Ver Más</a>
		</div>
		
	</div>
</div>
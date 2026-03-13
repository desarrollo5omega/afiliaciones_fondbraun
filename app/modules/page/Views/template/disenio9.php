<div data-aos="fade-up" data-aos-duration="1500" class="disenio4 caja-contenido-simple" style="background-color: <?php if($contenido->contenido_fondo_color){ echo  $contenido->contenido_fondo_color;  } else if($colorfondo){ echo $colorfondo; }   ?>">
	<?php if($contenido->contenido_imagen){ ?>
		<div class="imagen-contenido">
            <a href="<?php echo $contenido->contenido_enlace; ?>" <?php if($contenido->contenido_enlace_abrir == 1){ ?> target="_blank" <?php } ?> >
                <div><img src="/images/<?php echo $contenido->contenido_imagen; ?>"></div>
            </a>
		</div> 
        </br>
	<?php } ?>
</div>
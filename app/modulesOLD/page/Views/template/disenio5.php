
<div class="disenio5 caja-contenido-simple" data-aos="fade-up" data-aos-duration="1500" style="background-image: url('/images/<?php echo $contenido->contenido_fondo_imagen; ?>');">
    <div class="container">
        <div class="row">
            <div class="col-md-12 content-image">
                <?php if($contenido->contenido_imagen){ ?>
                    <div class="content-image">
                        <div><img src="/images/<?php echo $contenido->contenido_imagen; ?>"></div>
                    </div>
                <?php } ?>
            </div>
            <div class="col-md-12 content-description">
                <?php if($contenido->contenido_titulo_ver == 1){ ?>
                    <div class="w-100">
                        <span class="content-titulo"><?php echo $contenido->contenido_titulo; ?></span>
                    </div>
                <?php } ?>
                
                <?php if ($contenido->contenido_descripcion) { ?>
                    <div class="descripcion">
                        <?php echo $contenido->contenido_descripcion; ?>
                    </div>
                <?php } ?>
                
                <?php if ($contenido->contenido_archivo) { ?>
                    <div class="archivo">
                        <a href="/files/<?php echo $contenido->contenido_archivo ?>" target="blank">Descargar Archivo <i
                                class="fas fa-download"></i></a>
                    </div>
                <?php } ?>

                
                <div class="content-vermas">
                    <a href="<?php echo $contenido->contenido_enlace?>" <?php if($contenido->contenido_enlace_abrir == 1){ ?> target="_blank" <?php } ?> class="btn btn-block btn-vermas"> <?php if( $contenido->contenido_vermas){ ?><?php echo $contenido->contenido_vermas; ?><?php } else { ?>Ver Más<?php } ?></a>
                </div>
                
            </div>
            
        </div>
    </div>
</div>


<div class="disenio6 caja-contenido-simple"
    style="background-color: <?php if($contenido->contenido_fondo_color){ echo  $contenido->contenido_fondo_color;  } else if($colorfondo){ echo $colorfondo; }   ?>">
    <a href="/page/noticias/detalle?id=<?php echo $contenido->contenido_id; ?>">
        <div class="">
            <?php if($contenido->contenido_imagen){ ?>
                <div class="content-image" align="center">
                    <div><img src="/images/<?php echo $contenido->contenido_imagen; ?>"></div>
                </div>
            </br>
            <?php } ?>
    
            <div class="content-description">
                <?php if($contenido->contenido_titulo_ver == 1){ ?>
                    <div class="w-100 text-center">
                        <span class="content-titulo"><?php echo $contenido->contenido_titulo; ?></span>
                    </div>
                <?php } ?>
                <div class="descripcion font-weight-light">
                    <?php echo $contenido->contenido_introduccion; ?>
                </div>
    </a>   
                <?php if ($contenido->contenido_archivo) { ?>
                    <div align="center" class="archivo">
                        <a href="/files/<?php echo $contenido->contenido_archivo ?>" target="blank">Descargar Archivo <i
                                class="fas fa-download"></i></a>
                    </div>
                <?php } ?>

                <div class="row">
                    <div class="col-5">
                        <div class="content-fecha">
                            <?php echo $contenido->contenido_fecha ?>
                        </div>
                    </div>
                    <div class="col-7">
                        <div class="content-compartir" align="right">Compartir
                            <a href="https://www.facebook.com/sharer/sharer.php?u=http%3A//<?php echo $_SERVER['HTTP_HOST'] ?>/page/noticias/detalle?id=<?php echo $contenido->contenido_id ?>"  target="blank"><i class="fab fa-facebook-f"></i></a>
                            <a href="whatsapp://send?text=<?php echo $_SERVER['HTTP_HOST'] ?>/page/noticias/detalle?id=<?php echo $contenido->contenido_id ?>"  target="blank"><i class="fab fa-whatsapp"></i></a>
                            <a href="https://twitter.com/home?status=http%3A//<?php echo $_SERVER['HTTP_HOST'] ?>/page/noticias/detalle?id=<?php echo $contenido->contenido_id ?>"  target="blank"><i class="fab fa-twitter"></i></a>                
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
    
</div>
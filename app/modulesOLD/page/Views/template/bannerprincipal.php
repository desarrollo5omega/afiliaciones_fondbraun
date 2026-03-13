<div class="slider-principal">
    <div id="carouselprincipal<?php echo $this->seccionbanner; ?>" class="carousel slide" data-ride="carousel">
        <?php if (count($this->banners) > 1) { ?>

            <ol class="carousel-indicators">
                <?php foreach ($this->banners as $key => $banner) { ?>
                    <li data-target="#carouselprincipal<?php echo $this->seccionbanner; ?>" data-slide-to="0" <?php if (
                           $key == 0
                       ) { ?>class="active" <?php } ?>></li>
                <?php } ?>
            </ol>
        <?php } ?>

        <div class="carousel-inner">
            <?php foreach ($this->banners as $key => $banner) { ?>
                <div class="carousel-item <?php if ($key == 0) { ?>active <?php } ?>">
                    <a style="text-decoration:none" href="<?php echo $banner->publicidad_enlace; ?>" <?php if ($banner->publicidad_tipo_enlace == 1) { ?> target="blank" <?php } ?>>
                        <?php if ($this->id_youtube($banner->publicidad_video) != false) { ?>
                            <div class="fondo-video-youtube">
                                <div class="banner-video-youtube" id="videobanner<?php echo $banner->publicidad_id; ?> "
                                    data-video="<?php echo $this->id_youtube($banner->publicidad_video); ?>"></div>
                            </div>
                        <?php } else { ?>
                            <div class="fondo-imagen d-none d-md-flex flex-column justify-content-center"
                                style="background-image: url(/images/<?php echo $banner->publicidad_imagen; ?>);">
                                <?php if ($banner->publicidad_descripcion) { ?>
                                    <div class="pub-bp-img"><?php echo $banner->publicidad_descripcion; ?></div>
                                <?php } ?>
                            </div>
                            <img class="d-block d-md-none w-100"
                                src="/images/<?php echo $banner->publicidad_imagenresponsive; ?> " alt="">
                            <div class="fondo-imagen-responsive d-none"
                                style="background-image: url(/images/<?php echo $banner->publicidad_imagenresponsive; ?>);">
                            </div>
                        <?php } ?>
                    </a>
                </div>
            <?php } ?>
        </div>
        <?php if (count($this->banners) > 1) { ?>
            <a class="carousel-control-prev" href="#carouselprincipal<?php echo $this->seccionbanner; ?>" role="button"
                data-slide="prev">
                <span class="carrusel-derecha" aria-hidden="true">
                    <i class="fas fa-chevron-left"></i>
                </span>
                <span class="sr-only">Previous</span>
            </a>
            <a class="carousel-control-next" href="#carouselprincipal<?php echo $this->seccionbanner; ?>" role="button"
                data-slide="next">
                <span class="carrusel-izquierda" aria-hidden="true">
                    <i class="fas fa-chevron-right"></i>
                </span>
                <span class="sr-only">Next</span>
            </a>
        <?php } ?>
    </div>
</div>
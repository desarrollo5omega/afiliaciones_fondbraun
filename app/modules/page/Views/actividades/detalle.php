<div class="banner-internas">
    <?php echo $this->bannerprincipal; ?>
</div>

<div class="detalle-actividades">
    <div class="container my-5 py-3" data-aos="fade-up" data-aos-duration="1500">
        <div class="row">
            <div class="col-sm-5">
                <div class="descripcion-detalle">
                    <div class="imagen"> 
                        <img class="w-100" src="/images/<?php echo $this->detalle->contenido_imagen; ?>" alt=""> 
                    </div>          
                    
                </div>              
            </div>
            <div class="col-sm-7 d-block m-auto">
                <div class="texto-primario mt-3">
                    <h2><?php echo $this->detalle->contenido_titulo ?></h2>
                </div>
                <div class="texto-gris">
                    <?php echo $this->detalle->contenido_descripcion ?>
                </div>

                <hr>
            
                <?php if ($this->detalle->contenido_enlace != "") { ?>
                    <div class="box-vermas d-flex justify-content-end">
                        <a href="<?php echo $this->detalle->contenido_enlace ?>" class="btn btn-vermas" <?php if ($this->detalle->contenido_enlace_abrir == 1) { ?> target="blank"  <?php } ?>> <?php if( $this->detalle->contenido_vermas){ ?><?php echo $this->detalle->contenido_vermas; ?><?php } else { ?>Ver Más<?php } ?></a>
                    </div>
                <?php } ?>
                
            </div>

            
        </div>
    </div>
</div>

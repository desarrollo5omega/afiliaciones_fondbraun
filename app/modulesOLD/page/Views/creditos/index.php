<div class="banner-internas">
    <?php echo $this->banner; ?>
</div>
<div class="container container-creditos py-5" data-aos="fade-up" data-aos-duration="1500">
        <div class="row py-5">
        <div class="col-12 mb-3">
            <h2>
                <?php echo $this->introduccion->contenido_titulo?>
            </h2>
        </div>
        <div class="col-12">
            <?php echo $this->introduccion->contenido_descripcion?>
        </div>
        <?php foreach ($this->tipos_ahorro as $key => $value) {?>
        <div class="col-md-4 div-creditos">
            <img class="w-100" src="/images/<?php echo $value->contenido_imagen ?>" alt="">
           
            <div id="accordion<?php echo $key?>">
                <div class="card mb-3 border-top-0">
                    <div class="card-header panel-hide p-0 fondo-secundario" id="heading<?php echo $key?>">
                        <h5 class="mb-0">
                            <button class="btn titulo-accordion w-100 bg-transparent " data-toggle="collapse"
                                data-target="#collapse<?php echo $key?>" aria-expanded="false"
                                aria-controls="collapse<?php echo $key?>">
                                <h5 style="white-space:normal; font-size:18px" class="mb-0 text-center justify-content-center py-2 d-flex align-items-center text-white"><?php echo $value->contenido_titulo ?>  <i id="icono"
                                        class="ml-2 icono-convenios fa fa-angle-down"></i></h5>
                            </button>
                        </h5>
                    </div>

                    <div id="collapse<?php echo $key?>" class="collapse" aria-labelledby="headingOne<?php echo $key?>"
                        data-parent="#accordion<?php echo $key?>">
                        <div class="card-body">
                            <?php echo $value->contenido_descripcion; ?>
                        </div>
                    </div>
                </div>

            </div>
        </div>
        <?php }?>
    </div>

</div>

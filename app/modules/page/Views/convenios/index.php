<div class="banner-internas">
    <?php echo $this->banner; ?>
</div>

<div class="container-convenios">
    <?php echo $this->conveniosintro; ?>
</div>

<div class="container py-2" data-aos="fade-up" data-aos-duration="1500">
    <div class="row">
        <?php foreach ($this->categorias as $key => $value) {?>
        <div class="col-md-4 my-4">
            <div class="img-conv">
                <img src="/images/<?php echo $value->imagen ?>" alt="imagen_convenio">
            </div>
            <div class="titulo-conv">
            <h4 class="text-center color-secundario"><?php echo $value->nombre ?></h4>
            </div>
            <?php foreach ($this->convenios as $key2 => $value2) {?>
            <?php if($value->id==$value2->categoria){?>
            <button style="white-space: normal;" type="button" data-toggle="modal" data-target="#convenio<?php echo $value2->id?>" class="mb-2 btn btn-block text-left bg-transparent btn-convenios texto-gris py-2"><i
                    class="fas fa-plus-circle" style="margin-right: 15px;"></i><?php echo $value2->nombre;?></button>
            
            <?php }?>
            <?php } ?>
        </div>
        <?php } ?>
    </div>
</div>

<?php foreach ($this->convenios as $key2 => $value2) {?>
    <div class="modal fade convenio-modal" id="convenio<?php echo $value2->id?>" tabindex="-1" role="dialog" aria-labelledby="convenio<?php echo $value2->id?>Label"
                aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title texto-azul" id="convenio<?php echo $value2->id?>Label"><?php echo $value2->nombre?></h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body p-5">
                        <div class="text-center">
                        <img src="/images/<?php echo $value2->imagen?>" alt="">
                        </div>
                        <?php echo $value2->descripcion?>
                        </div>
                    </div>
                </div>
            </div>
    <?php } ?>

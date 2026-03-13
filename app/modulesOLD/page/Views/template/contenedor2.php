<div class="slider-model caja-tipografica d-flex justify-content-start align-items-center mb-5" style="width: 80%;">
<div class="pro-cero">
  <span class="pro-one">
    Productos
  </span>
  <span class="pro-two">
    & Servicios
  </span>
</div>
<?php foreach ($this->contenidos as $key => $rescontenido): ?>
  <?php $e = $rescontenido['detalle']; ?>
    <div id="slider-<?php echo $e->id; ?>" class="slider-element <?php if($key == 0){ echo 'active'; } ?> px-2 "  data-id="<?php echo $e->id; ?>">
      <div class="slider-model-element"  id="slider-element-<?php echo $e->id; ?>">
	<div class="img-cont">
	  <img src="/images/<?php echo $e->imagen; ?>" alt="">
	</div>

	<div class="cont-title text-center">
	  <h4><?php echo $e->titulo; ?></h4>
	</div>
      </div>
    </div>
<?php endforeach ?>
</div>

<div class="row caja-tipografica" id="des-model-container">
  <?php foreach($this->contenidos as $key2 => $rescontenido4): ?>
  <?php $elll = $rescontenido4['detalle']; ?>
  <?php foreach($rescontenido4['hijos'] as $key3 => $rescontenido5): ?>
    <?php $cont = $rescontenido5['nietos']; ?>
    <?php echo $cont->descripcion; ?>
    </div>
    <?php endforeach; ?>
  <?php endforeach; ?>
</div>

<?php foreach ($this->contenidos as $key2 => $rescontenido2): ?>
  <?php $el = $rescontenido2['detalle']; ?>
  
<div class="accordion w-100 accordion-design p-0 <?php if($key2 == 0){ echo 'active'; }?>" id="accordion-design-<?php echo $el->id; ?>" >
  <?php foreach($rescontenido2['hijos'] as $key3 => $rescolumna){ ?>
  <?php $eli = $rescolumna['detalle'];?>
    <?php if($eli->tipo == 1){ ?>
      <div class="card">
        <div class="card-header p-0" data-id="<?php echo $el->id; ?>" id="heading<?php echo $eli->id; ?>" style=" background-color: <?php echo $eli->color_acordion; ?>;">
          <h2 class="mb-0">
            <button class="btn btn-link btn-block text-left" type="button" data-toggle="collapse" data-target="#collapse-<?php echo $eli->id; ?>" aria-expanded="true" aria-controls="collapseOne">
              <img src="/images/<?php echo $eli->icono; ?>" alt="">
              <?php echo $eli->titulo; ?>
            </button>
            <span class="indicator plus" id="plus-<?php echo $el->id; ?>"><i class="fa fa-plus" aria-hidden="true"></i></span>
            <span class="indicator minus" id="minus-<?php echo $el->id; ?>"><i class="fa fa-minus" aria-hidden="true"></i></span>
          </h2>
        </div>
        <div id="collapse-<?php echo $eli->id; ?>" class="collapse " aria-labelledby="heading<?php echo $eli->id; ?>" data-parent="#accordion-design-<?php echo $el->id; ?>">
          <div class="card-body p-0">
            <div class="row mx-0 d-flex justify-content-center align-items-start container m-auto">
              <?php foreach($rescolumna['hijos'] as $rescont){ ?>
                
              <?php $cont = $rescont['nietos']; ?>
              <?php if($cont->tipo == '2'){ 
                include(APP_PATH . "modules/page/Views/template/acordionnew.php"); 
              }else if($cont->tipo == '3'){ 
                include(APP_PATH . "modules/page/Views/template/datos.php"); 
              } else if ($cont->tipo == '6'){ ?>
              <?php include(APP_PATH . "modules/page/Views/template/acordionnew.php"); ?>
              <div class="contenidocategorias ">
                <div class="  d-flex justify-content-sm-start justify-content-around align-items-center flex-wrap">
                <?php foreach($rescont['subnietos'] as $subcategoria){ ?> 
                  <?php $but = $subcategoria; ?>
                  <a class="botoncategorias " id="<?php echo $but->id?>" data-filter="<?php echo $but->id; ?>"><?php echo $but->nombre_categoria?></a>
                <?php } ?>
                </div>
              </div>
              <?php } ?>

              <?php if ($cont->tipo == '6'){ ?>
                <div class="content-products">
                <?php foreach($rescont['subnietos'] as $subnieto){ 
                  
                  $cont = $subnieto; ?>
                    
                  <div class="contenidocategoriasdos <?php echo $cont->id; ?>">

                    <?php if ($cont->disenio == 1) { ?>
                    <?php include(APP_PATH . "modules/page/Views/template/dis1.php"); ?>
                    <?php } else if ($cont->disenio == 2) { ?>
                    <?php include(APP_PATH . "modules/page/Views/template/dis2.php"); ?>
                    <?php } else if ($cont->disenio == 3) { ?>
                    <?php include(APP_PATH . "modules/page/Views/template/dis3.php"); ?>
                    <?php } else if ($cont->disenio == 4) { ?>
                    <?php include(APP_PATH . "modules/page/Views/template/dis4.php"); ?>
                    <?php } else if ($cont->disenio == 5) { ?>
                    <?php include(APP_PATH . "modules/page/Views/template/dis5.php"); ?>
                    <?php } ?>

                  </div>

                <?php } ?>
                </div>
                <?php } ?>
                <?php foreach($rescont['nietos'] as $uy){?>
                <?php $cont = $uy['subnietos']; ?>
                <?php echo $cont->descripcion ?>
                <?php } ?>

              <?php } ?>
            </div>
          </div>
        </div>
      </div>
    <?php }else if($eli->tipo == 5){ ?>
      <?php include(APP_PATH . "modules/page/Views/template/container.php");  ?>
    <?php } ?>
  <?php } ?>
</div>
<?php endforeach ?>

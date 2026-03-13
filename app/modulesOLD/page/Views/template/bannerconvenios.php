<div  data-aos="fade-up" data-aos-duration="1500">
<h2 class="texto-azul text-center mb-4"><?php echo $contenedor->contenido_titulo;  ?></h2>
<div class="slider-simple d-none d-md-block">
    <div id="carouselsimple<?php echo $contenedor->contenido_id;  ?>" class="carousel slide"  data-ride="carousel">
        <ol class="carousel-indicators d-none">
            <?php foreach ($rescontenido['hijos'] as $key=> $resbanner) { ?>
            <?php $banner = $resbanner['detalle']; ?>
            <?php if($key%2==0){?> <li data-target="#carouselsimple<?php echo $contenedor->contenido_id;  ?>"
                data-slide-to="0" <?php if ($key == 0) { ?>class="active" <?php }  ?>></li><?php }?>
            <?php } ?>
        </ol>


        <div class="carousel-inner">
            <?php $c=0?>
            <?php $count=count($rescontenido['hijos'])-1;?>
            <?php foreach ($rescontenido['hijos'] as $key => $resbanner) { ?>
            <?php $banner = $resbanner['detalle']; ?>
            <?php $c=$c+1?>
            <?php if($key%2==0){?><div class="carousel-item  <?php if ($key == 0) { ?>active <?php } ?>"><?php }?>
            
                <?php if($key%2==0){?> <div class="d-flex flex-row"><?php }?>
                <a class="w-100 <?php if ($key %2== 0 & $count!=$key) { ?>pr-3 <?php } ?>" href="<?php if($banner->contenido_enlace!=""){echo $banner->contenido_enlace;}else{echo "";} ?>"
                        target="<?php if($banner->contenido_enlace_abrir==1){ ?>_blank<?php } ?>"> 
                     <div
                            class="w-100  fondo-convenios"
                            style="background-image:url('/images/<?php echo $banner->contenido_fondo_imagen; ?>')"
                            alt="<?php echo $banner->publicidad_titulo; ?>"> </div></a>
                    <?php if($c%2==0 || $count==$key ){?>
                </div><?php } ?>
                <?php if($c%2==0 || $count==$key){?> </div><?php } ?>

            <?php } ?>

        </div>

        <a class="carousel-control-prev" href="#carouselsimple<?php echo $contenedor->contenido_id;  ?>" role="button"
            data-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="sr-only">Previous</span>
        </a>
        <a class="carousel-control-next" href="#carouselsimple<?php echo $contenedor->contenido_id;  ?>" role="button"
            data-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="sr-only">Next</span>
        </a>
    </div>
</div>

<!-- RESPONSIVE -->

<div class="slider-simple d-block d-md-none">
	<div id="carousel2simple<?php echo $contenedor->contenido_id;  ?>" class="carousel slide" data-ride="carousel">
		<ol class="carousel-indicators">
			<?php foreach ($rescontenido['hijos'] as $resbanner) { ?>
				<?php $banner = $resbanner['detalle']; ?>
				<li data-target="#carousel2simple<?php echo $contenedor->contenido_id;  ?>" data-slide-to="<?php echo $contenedor->contenido_id;  ?>" <?php if ($key == 0) { ?>class="active" <?php }  ?>></li>
			<?php } ?>
		</ol>
			<a href="<?php if($banner->contenido_enlace!=""){echo $banner->contenido_enlace;}else{echo "";} ?>" target="<?php if($banner->contenido_enlace_abrir==1){ ?>_blank<?php } ?>">

			<div class="carousel-inner">
				<?php foreach ($rescontenido['hijos'] as $key => $resbanner) { ?>
					<?php $banner = $resbanner['detalle']; ?>
					<div class="carousel-item <?php if ($key == 0) { ?>active <?php } ?>">
						<img class="d-block w-100" src="/images/<?php echo $banner->contenido_fondo_imagen; ?>" alt="<?php echo $banner->publicidad_titulo; ?>">
						<div class="carousel-caption d-flex h-100 align-items-center  <?php if ($banner->contenido_columna_alineacion == 2) { ?>justify-content-center text-center<?php } else if ($banner->contenido_columna_alineacion == 3) { ?> justify-content-end text-right  <?php } else { ?> justify-content-start  text-left<?php } ?>">
							<div class="<?php echo $banner->contenido_columna; ?>">
								<div class="content-caption" style="background-color:<?php echo $banner->contenido_fondo_color; ?> ">
									<?php if ($banner->contenido_titulo_ver == 1) { ?>
										<h2><?php echo $banner->contenido_titulo; ?></h2>
									<?php } ?>
									<div><?php echo $banner->contenido_descripcion; ?></div>
								</div>
							</div>
						</div>
					</div>
				<?php } ?>
			</div>
		</a>
		<a class="carousel-control-prev" href="#carousel2simple<?php echo $contenedor->contenido_id;  ?>" role="button" data-slide="prev">
			<span class="carousel-control-prev-icon" aria-hidden="true"></span>
			<span class="sr-only">Previous</span>
		</a>
		<a class="carousel-control-next" href="#carousel2simple<?php echo $contenedor->contenido_id;  ?>" role="button" data-slide="next">
			<span class="carousel-control-next-icon" aria-hidden="true"></span>
			<span class="sr-only">Next</span>
		</a>
	</div>
</div>
</div>
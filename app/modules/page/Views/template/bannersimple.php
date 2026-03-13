<div class="slider-testimonios container">
	<div class="slider-simple">
		<div id="carouselsimple<?php echo $contenedor->contenido_id;  ?>" class="carousel slide" data-ride="carousel">
			<ol class="carousel-indicators">
				<?php foreach ($rescontenido['hijos'] as $resbanner) { ?>
					<?php $banner = $resbanner['detalle']; ?>
					<li data-target="#carouselsimple<?php echo $contenedor->contenido_id;  ?>" data-slide-to="0" <?php if ($key == 0) { ?>class="active d-none" <?php }  ?>></li>
				<?php } ?>
			</ol>
				<a href="<?php if($banner->contenido_enlace!=""){echo $banner->contenido_enlace;}else{echo "";} ?>" target="<?php if($banner->contenido_enlace_abrir==1){ ?>_blank<?php } ?>">

				<div class="carousel-inner">
					<?php foreach ($rescontenido['hijos'] as $key => $resbanner) { ?>
						<?php $banner = $resbanner['detalle']; ?>
						<div class="carousel-item <?php if ($key == 0) { ?>active <?php } ?>">
						<div class="container">
							<div class="row">
								<div class="col-md-4 col-sm-4">
									<div class="bansimple-image">
										<img class="d-block ml-auto" src="/images/<?php echo $banner->contenido_fondo_imagen; ?>" alt="<?php echo $banner->publicidad_titulo; ?>">
									</div>
								</div>
								<div class="col-md-8 col-sm-8">
								<div class="carousel-caption d-flex h-100 align-items-center  <?php if ($banner->contenido_columna_alineacion == 2) { ?>justify-content-center text-center<?php } else if ($banner->contenido_columna_alineacion == 3) { ?> justify-content-end text-right  <?php } else { ?> justify-content-start  text-left<?php } ?>">
									<div class="<?php echo $banner->contenido_columna; ?>">
										<div class="content-caption" style="background-color:<?php echo $banner->contenido_fondo_color; ?> ">
											<div class="bansimple-comillas"><img src="/skins/page/images/comillas.PNG" alt="Comillas"></div>
											<?php if ($banner->contenido_titulo_ver == 1) { ?>
												<h2><?php echo $banner->contenido_titulo; ?></h2>
											<?php } ?>
											<div class="bansimple-description"><?php echo $banner->contenido_descripcion; ?></div>
											<?php if ($banner->contenido_firma){?>
												<div class="bansimple-firma <?php echo $banner->contenido_fuente; ?>"><?php echo $banner->contenido_firma; ?></div>
											<?php } ?>
											<?php if ($banner->contenido_cargo){?>
												<h5 class="d-block m-auto bansimple-cargo"><?php echo $banner->contenido_cargo; ?></h5>
											<?php } ?>
										</div>
									</div>
								</div>
								</div>
							</div>
							</div>
						</div>
					<?php } ?>
				</div>
			</a>
			<a class="carousel-control-prev" href="#carouselsimple<?php echo $contenedor->contenido_id;  ?>" role="button" data-slide="prev">
				<span class="carousel-control-prev-icon" aria-hidden="true"></span>
				<span class="sr-only">Previous</span>
			</a>
			<a class="carousel-control-next" href="#carouselsimple<?php echo $contenedor->contenido_id;  ?>" role="button" data-slide="next">
				<span class="carousel-control-next-icon" aria-hidden="true"></span>
				<span class="sr-only">Next</span>
			</a>
		</div>
	</div>
</div>
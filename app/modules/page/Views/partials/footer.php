<div class="fondo-gris font-weight-light">
	<div class="container">
		<div class="row">

			<div class="col-sm-12 col-md-6 col-lg-3 column-footer" style="">
				<div class="footer-logo">
					<img src="/skins/page/images/flogoblanco.png" alt="">
				</div>
				<div class="desc-footer">
					Bienvenido a Fondebraun fondo de empleados
				</div>

			</div>

			<div class="col-sm-12 col-md-6 col-lg-3 column-footer" style="">
				<div class="titulo-footer"><span>Nuestros Servicios</span></div>
				<div class="fancy-border mt-2 mx-auto mx-md-0"></div>
				<div class="enlaces">
					<ul class="pl-0">
						<?php foreach ($this->enlaces as $key => $enlace) { ?>
							<li><a class="text-white" href="<?php echo $enlace->enlaces_link ?>"
									target="blank"><?php echo $enlace->enlaces_titulo ?></a></li>
						<?php } ?>
					</ul>
				</div>
				<div class="titulo-footer"><span>Números de emergencias</span></div>
				<div class="fancy-border mt-2 mx-auto mx-md-0"></div>
				<div class="enlaces">
					<ul class="pl-0">
						<?php foreach ($this->numeros as $key => $value) { ?>
							<li><a class="text-white" data-toggle="modal"
									data-target="#num<?php echo $value->em_id ?>"><?php echo $value->em_titulo ?></a></li>
						<?php } ?>
					</ul>
				</div>
			</div>

			<div class="col-sm-12 col-md-6 col-lg-3 column-footer" style="">
				<div class="titulo-footer"><span>Nuestro Horario</span></div>
				<div class="fancy-border mt-2 mx-auto mx-md-0"></div>
				<div class="desc-footer">
					<?php echo $this->infopage->info_pagina_horario ?>
				</div>
				<?php if ($this->infopage->info_pagina_direccion_contacto) { ?>
					<span class="address-footer"><?php echo $this->infopage->info_pagina_direccion_contacto ?></span>
				<?php } ?>
			</div>

			<div class="col-sm-12 col-md-6 col-lg-3 column-footer">
				<div class="titulo-footer"><span>Email Corporativo</span></div>
				<div class="fancy-border mt-2 mx-auto mx-md-0"></div>
				<div class="desc-footer">
					<?php echo $this->infopage->info_pagina_informacion_contacto_footer ?>
				</div>
			</div>
		</div>
	</div>
</div>

<div class="fondo-primario py-3 derechos-footer" align="center">
	<div class="container">
		<div class="row">
			<div class="col-sm-7 d-flex justify-content-start div-derechos">
				&copy;<?php echo date('Y'); ?> DERECHOS RESERVADOS | Diseñado por Omega Soluciones Web
			</div>
			<div class="col-sm-5 d-flex justify-content-end div-redes-footer ">
				<div class="redes-footer">
					<?php if ($this->infopage->info_pagina_facebook) { ?>
						<a href="<?php echo $this->infopage->info_pagina_facebook ?>" target="_blank" class="red">
							<i class="fab fa-facebook-f"></i>
						</a>
					<?php } ?>
					<?php if ($this->infopage->info_pagina_twitter) { ?>
						<a href="<?php echo $this->infopage->info_pagina_twitter ?>" target="_blank" class="red">
							<i class="fab fa-twitter"></i>
						</a>
					<?php } ?>
					<?php if ($this->infopage->info_pagina_instagram) { ?>
						<a href="<?php echo $this->infopage->info_pagina_instagram ?>" target="_blank" class="red">
							<i class="fab fa-instagram"></i>
						</a>
					<?php } ?>
					<?php if ($this->infopage->info_pagina_youtube) { ?>
						<a href="<?php echo $this->infopage->info_pagina_youtube ?>" target="_blank" class="red">
							<i class="fab fa-youtube"></i>
						</a>
					<?php } ?>
					<?php if ($this->infopage->info_pagina_pinterest) { ?>
						<a href="<?php echo $this->infopage->info_pagina_pinterest ?>" target="_blank" class="red">
							<i class="fab fa-pinterest-p"></i>
						</a>
					<?php } ?>
					<?php if ($this->infopage->info_pagina_linkedin) { ?>
						<a href="<?php echo $this->infopage->info_pagina_linkedin ?>" target="_blank" class="red">
							<i class="fab fa-linkedin-in"></i>
						</a>
					<?php } ?>
					<?php if ($this->infopage->info_pagina_google) { ?>
						<a href="<?php echo $this->infopage->info_pagina_google ?>" target="_blank" class="red">
							<i class="fab fa-google-plus-g"></i>
						</a>
					<?php } ?>
					<?php if ($this->infopage->info_pagina_flickr) { ?>
						<a href="<?php echo $this->infopage->info_pagina_flickr ?>" target="_blank" class="red">
							<i class="fab fa-flickr"></i>
						</a>
					<?php } ?>
					<?php if ($this->infopage->info_pagina_whatsapp) { ?>
						<?php $whatsapp = intval(preg_replace('/[^0-9]+/', '', $this->infopage->info_pagina_whatsapp), 10); ?>
						<a href="https://api.whatsapp.com/send?phone=<?php echo $whatsapp; ?>" target="_blank" class="red">
							<i class="fab fa-whatsapp"></i>
						</a>
					<?php } ?>

				</div>
			</div>
		</div>
	</div>
</div>


<?php foreach ($this->numeros as $key2 => $value) { ?>
	<div class="modal fade num-modal" id="num<?php echo $value->em_id ?>" tabindex="-1" role="dialog"
		aria-labelledby="num<?php echo $value->em_id ?>Label" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title texto-azul" id="num<?php echo $value->em_id ?>Label"><?php echo $value->em_titulo ?></h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body p-5">
					<div class="text-center">
						<img src="/images/<?php echo $value->em_imagen ?>" alt="">
					</div>
					<?php echo $value->em_descripcion ?>
				</div>
			</div>
		</div>
	</div>
<?php } ?>
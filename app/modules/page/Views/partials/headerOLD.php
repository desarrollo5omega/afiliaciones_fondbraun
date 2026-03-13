<div class="header-redes d-md-block d-none bg-white">
	
    <div class="row no-gutters">
        <div class="col-md-7 fondo-primario radio header-redsocial">
            <div class="header-div h-100 font-14 text-center d-flex align-items-center justify-content-center">
                <?php if ($this->infopage->info_pagina_correos_contacto) { ?>
                <i class="far fa-envelope"></i>Email: <a
                    href="mailto:<?php echo $this->infopage->info_pagina_correos_contacto; ?>" target="_blank"
                    class="red">

                    <span><?php echo $this->infopage->info_pagina_correos_contacto; ?></span>
                </a>
                <?php }?>
                <i class="fas fa-phone-alt"></i>Telefonos:
                    
                <?php if ($this->infopage->info_pagina_telefono) { ?>
                <?php $telefono = intval(preg_replace('/[^0-9]+/', '', $this->infopage->info_pagina_telefono), 10);  ?>
                
                   
                <a href="tel:<?php echo $telefono; ?>" target="_blank" class="red">  <span><?php echo $this->infopage->info_pagina_telefono ?></span> </a>
               
                <?php } ?>
                <?php if ($this->infopage->info_pagina_whatsapp) { ?>
                    <?php $whatsapp = intval(preg_replace('/[^0-9]+/', '', $this->infopage->info_pagina_whatsapp), 10);  ?>
                    <a href="https://api.whatsapp.com/send?phone=<?php echo $whatsapp; ?>" target="_blank" class="red">
                    <span class="ml-1"><?php echo $this->infopage->info_pagina_whatsapp ?></span>
                    </a>
                    
                <?php } ?>
            </div>
        </div>
        <div class="col-md-5">
            <div class="header-contactenos d-flex justify-content-end align-items-end">
                <i style="color: #238441; padding-bottom: 4px; padding-right: 4px;" class="fa fa-credit-card" aria-hidden="true"></i>
                <a class="texto-verde texto-nohover mr-2" href="/sistema/">Oficina Virtual</a>
                <a href="/page/contacto" class="px-3  pb-1 btn-contactenos text-white hover-azul texto-nohover">Contáctenos</a>
            </div>
        </div>
    </div>
	
</div>

<div class="header-content w-100">

    <div class="container">
        <div class="row align-items-center d-none d-sm-none d-md-flex no-gutters">

            <div class="col-md-12  align-items-center justify-content-center ">
                
                <ul class="nav justify-content-end">
                    <li class="img-logo width-auto px-2 ">
                        <a style="padding: 0px !important;" href="/page/">
                        <img src="/skins/page/images/logo.png" alt="logo">
                        </a>
                    </li>
                
                    <li class="width-auto  px-0 pl-4 pr-0">
                        <a class="botones" href="/page/">Inicio</a>
                    </li>

					<div class="linea">|</div>

                    <li class="width-auto px-0 pl-4 pr-0">
                        <a class="botones" href="/page/nosotros">Nosotros</a>
                    </li>
					<div class="linea">|</div>
                    <li class="width-auto px-0 pl-4 pr-0">
                        <a class="botones" href="/page/servicios">Nuestros Servicios</a>
                        <ul>
                            <li><a href="/page/ahorros">Ahorros</a></li>
                            <li><a href="/page/creditos">Créditos</a></li>
                            <li><a href="/page/auxilios">Auxilios</a></li>
                        </ul>
                    </li>
					<div class="linea">|</div>
                    <li class="width-auto  px-0 pl-4 pr-0">
                        <a class="botones" href="/page/convenios">Convenios</a>
                    </li>
                    <div class="linea">|</div>
                    <li class="width-auto  px-0 pl-4 pr-0">
                        <a class="botones" href="/sistema/">Oficina Virtual</a>
                    </li>
                    
					<div class="linea">|</div>
                    <li class="width-auto  px-0 pl-4 pr-0">
                        <a class="botones" href="/page/actividades">Actividades</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<div class="menu-respon position-fixed fondo-secundario container-fluid d-sm-block d-md-none">
    <div class="row align-items-center justify-content-center no-gutters">
        <div class="col-4 text-center"><img style="position: relative; bottom: 3px;" src="/skins/page/images/flogoblanco.png" width="120px" alt=""></div>
        <div class="col-8 text-right">
            <div>
            <a class="menu-responsive d-block d-sm-block text-white d-md-none fa-1x"><i class="text-white fas fa-bars fa-2x"></i>
            </a>
            </div>
            <div class="usuario mt-2">
				<?php if ($_SESSION['kt_login_id'] > 0) { ?> 
							
							<a href="/page/login/logout" class="enlace-salir cap zonaheadersalir">Salir <i class="fas fa-sign-out-alt"></i></a></i>
						<?php } else { ?>
							<!--<a c
							lass="cap" href="" data-toggle="modal" data-target="#exampleModal"><i class="fas fa-sign-in-alt"></i> Iniciar Sesión </a>-->
				<?php } ?>
					
				<a class="cap zonaheader" href="/sistema/"><i class="fas fa-user-shield"></i> Oficina Virtual Asociados</a>
			</div>
        </div>
    </div>
</div>
<div class="botonera-resposive position-fixed fondo-azul">
<div class="row col-12 align-items-center no-gutters py-3">
	<div class="col-11">
	    			
		<span class="title-menu-responsive"> Menú</span>
	</div>
	<div class="col-1">
		<a class="menu-responsive"><i class="fas fa-times-circle"></i></a>
	</div>
         </div>
		<table class="table table-striped">
			<tbody>
				<tr>
					<td><li class="item"><a href="/" rel="noopener noreferrer"><i class="fas fa-home mr-2"></i> Inicio</a></li></td>
				</tr>
				
				<tr>
					<td><li class="item"><a href="/sistema/" rel="noopener noreferrer"><i class="fas fa-home mr-2"></i> Oficina Virtual Asociados</a></li></td>
				</tr>
				
                <tr>
					<td><li class="item"><a href="/page/nosotros" rel="noopener noreferrer"><i class="far fa-bookmark mr-2"></i> Nosotros</a></li></td>
				</tr>
				<tr>
					<td><li class="item">
						<a href="/page/servicios" rel="noopener noreferrer" data-toggle="collapse" data-target="#sub-menu"><span><i class="fas fa-check mr-2"></i>Nuestros Servicios<i class="fas fa-angle-down ml-2"></i></span></a>
							<ul class="sub-menu1 collapse" id="sub-menu">
							<table class="table table-striped">
							<tbody>
					
							<tr><td><li><a href="/page/ahorros"> Ahorro</a></li></td></tr>
							<tr><td><li><a href="/page/creditos"> Créditos</a></li></td></tr>
							<tr><td><li><a href="/page/auxilios"> Auxilios</a></li></td></tr>
                            
							</tbody>
							</table>
							</ul>
						</li> 
					</td>
				</tr>
				<tr>
					<td><li class="item"><a href="/page/convenios"><i class="fas fa-handshake mr-2"></i><span> Convenios</span></a></li></td>
				</tr>
                <!-- <tr>
					<td><li class="item"><a href="/page/educacion"><i class="fas fa-graduation-cap"></i><span>Educación</span></a></li></td>
				</tr> -->
                <tr>
					<td><li class="item"><a href="/page/galeria"><i class="fas fa-newspaper"></i><span> Actividades</span></a></li></td>
				</tr>
                <tr>
					<td><li class="item"><a href="/page/contacto"><i class="fas fa-phone"></i><span> Contáctenos</span></a></li></td>
				</tr>
				<tr>
			
			</tbody>
		</table>
		<div class="col-12 align-self-center">
			<div class="redes-responsive">
				<!--<?php if($this->infopage->info_pagina_telefono) {?>
				<?php $telefono = intval(preg_replace('/[^0-9]+/', '', $this->infopage->info_pagina_telefono), 10);  ?>
				<a href="tel:<?php echo $telefono; ?>" target="_blank" class="red">
					<i class="fas fa-phone"></i>
					<!--<span><?php echo $this->infopage->info_pagina_telefono ?></span>
				</a>
				<?php } ?>
				<?php if($this->infopage->info_pagina_whatsapp) {?>
					<?php $whatsapp = intval(preg_replace('/[^0-9]+/', '', $this->infopage->info_pagina_whatsapp), 10);  ?>
					<a href="https://api.whatsapp.com/send?phone=<?php echo $whatsapp; ?>" target="_blank" class="red" >
						<i class="fab fa-whatsapp"></i>
						<span><?php echo $this->infopage->info_pagina_whatsapp ?></span>
					</a>
				<?php } ?>-->
				<?php if($this->infopage->info_pagina_facebook) {?>
					<a href="<?php echo $this->infopage->info_pagina_facebook ?>" target="_blank" class="red">
						<i class="fab fa-facebook-f"></i>
					</a>
				<?php } ?>
				<?php if($this->infopage->info_pagina_twitter) {?>
					<a href="<?php echo $this->infopage->info_pagina_twitter ?>" target="_blank" class="red">
						<i class="fab fa-twitter"></i>
					</a>
				<?php } ?>
				<?php if($this->infopage->info_pagina_instagram) {?>
					<a href="<?php echo $this->infopage->info_pagina_instagram ?>" target="_blank" class="red">
						<i class="fab fa-instagram"></i>
					</a>
				<?php } ?>
				<?php if($this->infopage->info_pagina_pinterest) {?>
					<a href="<?php echo $this->infopage->info_pagina_pinterest ?>" target="_blank" class="red">
						<i class="fab fa-pinterest-p"></i>
					</a>
				<?php } ?>
				<?php if($this->infopage->info_pagina_youtube) {?>
					<a href="<?php echo $this->infopage->info_pagina_youtube ?>" target="_blank" class="red">
						<i class="fab fa-youtube"></i>
					</a>
				<?php } ?>
				<?php if($this->infopage->info_pagina_linkedin) {?>
					<a href="<?php echo $this->infopage->info_pagina_linkdn ?>" target="_blank" class="red">
						<i class="fab fa-linkedin-in"></i>
					</a>
				<?php } ?>
				<?php if($this->infopage->info_pagina_google) {?>
					<a href="<?php echo $this->infopage->info_pagina_google ?>" target="_blank" class="red">
						<i class="fab fa-google-plus-g"></i>
					</a>
				<?php } ?>
				<?php if($this->infopage->info_pagina_flickr) {?>
					<a href="<?php echo $this->infopage->info_pagina_flickr ?>" target="_blank" class="red">
						<i class="fab fa-flickr"></i>
					</a>
				<?php } ?>
				</div>
			</div>
			</table>
			<div class="mt-2 redes2-responsive">
		<div class="col-12 align-self-center ">
			<?php if($this->infopage->info_pagina_whatsapp) {?>
			  <?php $whatsapp = intval(preg_replace('/[^0-9]+/', '', $this->infopage->info_pagina_whatsapp), 10);  ?>
			  <a href="https://api.whatsapp.com/send?phone=<?php echo $whatsapp; ?>" target="_blank" class="red mr-4" >
				  <i class="fab fa-whatsapp mr-2"></i>
				  <span><?php echo $this->infopage->info_pagina_whatsapp ?></span>
			  </a>
			  </div>
			  <div class="col-12 align-self-center">
		  <?php } ?>
		  <?php if($this->infopage->info_pagina_correos_contacto) {?>
		<a href="mailto:<?php echo $this->infopage->info_pagina_correos_contacto; ?>" target="_blank" class="red"> <i class="fas fa-envelope mr-2"></i><span><?php echo $this->infopage->info_pagina_correos_contacto; ?></span></a>
		  <?php } ?>
		  </div>	
			</div>
			</div>
</div>
<div class="pqr-app">
    <?php foreach ($this->botones as $key => $boton) { ?>
    <div class="app" style="background:<?php echo $boton->publicidad_color_fondo ?>" align="center">
        <a href="<?php echo $boton->publicidad_enlace ?>">
            <?php if ($boton->publicidad_nombre) { ?>
            <!--<p> <?php echo $boton->publicidad_nombre ?></p>-->
            <?php } ?>
            <?php if ($boton->publicidad_imagen) { ?>
            <img src="/images/<?php echo $boton->publicidad_imagen?>" alt="">
            <?php } ?>
            <?php if ($boton->publicidad_texto_enlace) { ?>
            <div class="btnf-vermas mt-1"><?php echo $boton->publicidad_texto_enlace?></div>
            <?php } ?>
            <!-- <?php if (!$boton->publicidad_imagen) { ?>				<p><i class="fas fa-chevron-circle-right"></i></p>
				<?php } ?> -->
        </a>
    </div>
    <?php } ?>
</div>
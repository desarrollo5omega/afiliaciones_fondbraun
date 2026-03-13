<div class="caja-reglamentos pt-4">
    <div class="container">
        <div align="left" >
            <h3 class="texto-azul text-center">Galería</h3>
        </div>
    </div>
</div>

<div class="categoriasHome" id="categoriasHome">
    <div class="container">
	<div class="contenidoCategorias">
		<div class="container d-flex justify-content-sm-center justify-content-around flex-wrap">
            <?php foreach ($this->categorias as $key => $value): ?>
                <a id="<?php echo $value->categoria_id; ?>" data-filter="<?php echo $value->categoria_id; ?>" class=" botonCategorias"><?php echo $value->categoria_titulo; ?></a>
            <?php endforeach ?>
		</div>
	</div>
				
    <div style="background-color: #FFF;">
    	<div class="imagenesHome pb-4 ">
    			<div class="row ">
    
    				<?php foreach ($this->imagenes as $key => $value): ?>
    					<div class="contenidoImagenes <?php echo $value->categoria_imagenes; ?> col-md-4 p-1 lightbox col-12" src="/images/<?php echo $value->imagen_titulo; ?>" >
                            
                            
                            
    						<div class="">
    							
    								<img  src="/images/<?php echo $value->imagen_titulo; ?>" width="100%" />
    							
    							 <div class="vermasimagen">
    							 <a data-fresco-group="unique_name" data-fresco-options="ui: 'outside'" class="fresco" href="/images/<?php echo $value->imagen_titulo; ?>">
    							     <h1>Ver Más</h1>
    							 </a>
    							 </div>
    						</div>
    		
    					</div>				
    				<?php endforeach ?>
    			</div>
    			
    	</div>
    </div>
    </div>
</div>
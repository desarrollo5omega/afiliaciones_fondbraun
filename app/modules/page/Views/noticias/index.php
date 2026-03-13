<div class="banner-internas">
    <?php echo $this->banner; ?>
</div>
<div class="container container-notices" data-aos="fade-up" data-aos-duration="1500">
    <div class="row">
        <div class="col-md-8">
            <?php foreach ($this->noticias as $key => $value) {?>
            <div class="my-5 py-3">
                <div class="img-noticias">
                    <img class="w-100" src="/images/<?php echo $value->contenido_imagen?>" alt="">
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="mt-4 texto-primario mb-0"><?php echo $value->contenido_titulo ?></h4>
                        <div class="texto-gris">
                            <?php setlocale(LC_TIME, "es_ES");
                                    echo ucfirst(strftime("%B", strtotime($value->contenido_fecha)))." ".date("d", strtotime($value->contenido_fecha))." de ".date("Y", strtotime($value->contenido_fecha));?>
                        </div>
                    </div>
                    <div class="compartir" align="right">Compartir:
                        <a href="https://www.facebook.com/sharer/sharer.php?u=http%3A//<?php echo $_SERVER['HTTP_HOST'] ?>/page/noticias/detalle?id=<?php echo $value->contenido_id ?>"
                            target="blank"><i class="fab fa-facebook-f"></i></a>
                        <a href="whatsapp://send?text=<?php echo $_SERVER['HTTP_HOST'] ?>/page/noticias/detalle?id=<?php echo $value->contenido_id ?>"
                            target="blank"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>
                <hr>
                <div class="introduccion-noticia">
                    <?php echo $value->contenido_introduccion?>
                </div>
                <a href="/page/noticias/detalle?id=<?php echo $value->contenido_id?>" class="btn btn-vermas2">Ver más</a>
            </div>
            <?php }?>
        </div>
        <div class="col-md-4">
            <div class="facebook my-5 py-3">
                <div id="fb-root"></div>
                <script>
                (function(d, s, id) {
                    var js, fjs = d.getElementsByTagName(s)[0];
                    if (d.getElementById(id)) return;
                    js = d.createElement(s);
                    js.id = id;
                    js.src = 'https://connect.facebook.net/es_LA/sdk.js#xfbml=1&version=v3.2';
                    fjs.parentNode.insertBefore(js, fjs);
                }(document, 'script', 'facebook-jssdk'));
                </script>
                <div class="fb-page" data-href="https://www.facebook.com/" data-tabs="timeline"
                    data-small-header="false" data-adapt-container-width="true" data-hide-cover="false"
                    data-show-facepile="true">
                    <blockquote cite="https://www.facebook.com/" class="fb-xfbml-parse-ignore"><a
                            href="https://www.facebook.com/">Fej</a></blockquote>
                </div>
            </div>

            <h4 class="texto-azul mb-4">Noticias más importantes</h4>
            <?php foreach ($this->noticiasimportantes as $key => $value) {?>
            <div class="row no-gutters my-4">
                <div class="col-md-5">
                    <img src="/images/<?php echo $value->contenido_imagen?>" alt="">
                    <div class="fondo-azul text-center py-1">
                        <?php setlocale(LC_TIME, "es_ES");
                                    echo ucfirst(strftime("%B", strtotime($value->contenido_fecha)))." ".date("d", strtotime($value->contenido_fecha));?>
                    </div>
                </div>
                <div class="col-md-7">
                    <div class="ml-0 ml-md-3">
                        <span class="texto-azul"><?php echo $value->titulo?></span>
                        <div class="introduccion-noticias-importantes">
                            <?php echo $value->contenido_introduccion;?>
                        </div>
                    </div>
                    <div class="row no-gutters ml-0 ml-md-3 font-12 vermas-not mt-3">
                    <div class="col-md-5 border-right-azul p-0 p-md-1">
                    <a href="/page/noticias/detalle?id=<?php echo $value->contenido_id; ?>" class="texto-azul no-hover">Ver más</a>
                    </div>
                    <div class="col-md-7 p-0 p-md-1">
                    <div class="compartir2 font-12">
                        Compartir
                    <a href="https://www.facebook.com/sharer/sharer.php?u=http%3A//<?php echo $_SERVER['HTTP_HOST'] ?>/page/noticias/detalle?id=<?php echo $value->contenido_id ?>"
                            target="blank"><i class="fab font-12 fa-facebook-f"></i></a>
                        <a href="whatsapp://send?text=<?php echo $_SERVER['HTTP_HOST'] ?>/page/noticias/detalle?id=<?php echo $value->contenido_id ?>"
                            target="blank"><i class="fab font-12 fa-whatsapp"></i></a>
                            </div>
                    </div>
                    </div>
                </div>
            </div>
            <?php }?>
        </div>
    </div>
</div>
<div class="container">
    <div align="center">
        <ul class="pagination justify-content-center">
            <?php
				$url = '/page/noticias';
				if ($this->totalpages > 1) {
					if ($this->page != 1)
						echo '<li class="page-item"><a class="page-link" href="'.$url.'?page='.($this->page-1).'"> &laquo; Anterior </a></li>';
					for ($i=1;$i<=$this->totalpages;$i++) {
						if ($this->page == $i)
							echo '<li class="page-item active"><a class="page-link">'.$this->page.'</a></li>';
						else
							echo '<li class="page-item"><a class="page-link" href="'.$url.'?page='.$i.'">'.$i.'</a></li>  ';
					}
					if ($this->page != $this->totalpages)
						echo '<li class="page-item"><a class="page-link" href="'.$url.'?page='.($this->page+1).'">Siguiente &raquo;</a></li>';
				}
			?>
        </ul>
    </div>
</div>
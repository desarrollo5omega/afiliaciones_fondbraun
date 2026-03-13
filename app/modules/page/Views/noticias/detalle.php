<div class="detalle-noticias">

    <div class="container my-5 py-3" data-aos="fade-up" data-aos-duration="1500">
        <a class="btn btn-volver mb-3" href="/page/noticias"><i class="fa fa-arrow-left mr-2" aria-hidden="true"></i> Volver</a>

        <div class="row">
            <div class="col-sm-8">
                <div class="descripcion-detalle">
                    <div class="imagen"> <img class="w-100" src="/images/<?php echo $this->detalle->contenido_imagen; ?>" alt=""> </div>
                    <div class="texto-gris mt-2"><?php echo $this->detalle->contenido_fecha ?></div>
                    <div class="texto-primario mt-3">
                        <h2><?php echo $this->detalle->contenido_titulo ?></h2>
                    </div>
                    <div class="texto-gris"><?php echo $this->detalle->contenido_descripcion ?></div>
                </div>
                <div class="compartir">
                    Compartir:
                    <a target="_blank" href="whatsapp://send?text=<?php echo $_SERVER['HTTP_HOST'] ?>/page/noticias/detalle?id=<?php echo $this->id ?>"><i class="fab fa-whatsapp"></i></i></a>
                    <a target="_blank" href="https://www.facebook.com/sharer/sharer.php?u=http%3A//<?php echo $_SERVER['HTTP_HOST'] ?>/page/noticias/detalle?id=<?php echo $this->id ?>"><i class="fab fa-facebook-f"></i></a>
                </div>
            </div>
            <div class="col-sm-4">
                <div class="facebook ">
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
                    <div class="fb-page" data-href="https://www.facebook.com/fondebraun.braun/?modal=admin_todo_tour" data-tabs="timeline" data-small-header="false" data-adapt-container-width="true" data-hide-cover="false" data-show-facepile="true">
                        <blockquote cite="https://www.facebook.com/fondebraun.braun/?modal=admin_todo_tour" class="fb-xfbml-parse-ignore"><a href="https://www.facebook.com/fondebraun.braun/?modal=admin_todo_tour">Fej</a></blockquote>
                    </div>
                </div>

                <h4 class="titulo-noticias-importantes mb-4">Noticias más importantes</h4>
                <!-- <?php print_r($this->noticiasimportantes) ?> -->
                <?php foreach ($this->noticiasimportantes as $key => $value) { ?>
                    <div class="row no-gutters my-4 shadow-sm rounded">
                        <div class="col-md-5">
                            <img src="/images/<?php echo $value->contenido_imagen ?>" alt="">
                            <div class="fondo-azul fecha-noticias-importantes py-1">
                                <?php

                                setlocale(LC_TIME, "es_ES@euro", "es_ES", "esp");
                                echo ucfirst(strftime("%B", strtotime($value->contenido_fecha))) . " " . date("m, Y", strtotime($value->contenido_fecha)); ?>
                            </div>
                        </div>
                        <div class="col-md-7">
                            <div class="ml-3">
                                <span class="texto-azul text-center  titulo-noticia-importante"><?php echo $value->contenido_titulo ?></span>
                                <div class="introduccion-noticias-importantes">
                                    <p class="text-left"><?php echo $value->contenido_introduccion; ?></p>
                                </div>
                            </div>
                            <div class="row no-gutters ml-3 font-12 vermas-not mt-3">
                                <div class="col-md-5 border-right-azul p-1">
                                    <a href="/page/noticias/detalle?id=<?php echo $value->contenido_id; ?>" class="texto-azul enlace-noticias-importantes no-hover">Ver más</a>
                                </div>
                                <div class="col-md-7 p-1">
                                    <div class="compartir2 font-12">
                                        Compartir
                                        <a href="https://www.facebook.com/sharer/sharer.php?u=http%3A//<?php echo $_SERVER['HTTP_HOST'] ?>/page/noticias/detalle?id=<?php echo $value->contenido_id ?>" target="blank"><i class="fab font-12 fa-facebook-f"></i></a>
                                        <a href="whatsapp://send?text=<?php echo $_SERVER['HTTP_HOST'] ?>/page/noticias/detalle?id=<?php echo $value->contenido_id ?>" target="blank"><i class="fab font-12 fa-whatsapp"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>
</div>
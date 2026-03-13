<script>
    $(document).ready(function () {
        <?php if ($this->popup->publicidad_estado == 1) { ?>
            $("#popupoficina").modal("show");
        <?php } ?>
        //   setTimeout(function() {$('#popup').modal('hide');}, 18000);

    });
</script>
<h1 class="titulo-seccion titulo-morado">
    <div class="container">Servicios en línea</div>
</h1>

<div class="separador-subtitulos"></div>
<?php echo $this->getRoutPHP('modules/page/Views/partials/botonessistema.php'); ?>
<div class="home ">
    <?php echo $this->contenidopanel; ?>
</div>
<div style="display: none" id="popup">
    <div align="center">
        <div class="popup">
            <div onclick="cerrar()" class="cerrarpopup">
                <img src="/skins/page/images/cerrar.png" />
            </div>
            <?php if ($this->contenidopopup->content_link) { ?>
                <a href="<?php echo $this->popupcontenido->content_link; ?>">
                    <img src="/images/<?php echo $this->contenidopopup->content_image; ?>" style="max-width:100%;">
                </a>
            <?php } else { ?>
                <img src="/images/<?php echo $this->contenidopopup->content_image; ?>" style="max-width:100%;">
            <?php } ?>
            <form id="valoracion">
                <div class="formulario">
                    <h3>Valora nuestro Servicio</h3>

                    <div class="radio">
                        <label>
                            <input type="radio" name="valoracion" id="valoracion" value="1" checked>
                            <div> 1</div>
                        </label>
                    </div>
                    <div class="radio">
                        <label>
                            <input type="radio" name="valoracion" id="valoracion" value="2">
                            <div> 2</div>
                        </label>
                    </div>
                    <div class="radio">
                        <label>
                            <input type="radio" name="valoracion" id="valoracion" value="3">
                            <div> 3</div>
                        </label>
                    </div>
                    <div class="radio">
                        <label>
                            <input type="radio" name="valoracion" id="valoracion" value="4">
                            <div> 4</div>
                        </label>
                    </div>
                    <div class="radio">
                        <label>
                            <input type="radio" name="valoracion" id="valoracion" value="5">
                            <div> 5</div>
                        </label>
                    </div>
                    <br />
                    <button type="button" onclick="valorar()">Valorar</button>

                </div>
                <div class="envio">
                    Gracias por tu respuesta!!
                </div>
            </form>
        </div>
    </div>
</div>

<?php if ($this->popup->publicidad_estado == 1) { ?>
    <div class="modal fade" id="popupoficina" tabindex="-1" role="dialog" aria-labelledby="popupLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            <div class="modal-content">

                <div class="modal-body">
                    <?php if ($this->popup->publicidad_video != "") { ?>
                        <div class="fondo-video-youtube">
                            <div class="banner-video-youtube" id="videobanner<?php echo $this->popup->publicidad_id; ?> "
                                data-video="<?php echo $this->id_youtube($this->popup->publicidad_video); ?>"></div>
                        </div>
                    <?php } ?>
                    <?php if ($this->popup->publicidad_imagen != "") { ?>
                        <?php if ($this->popup->publicidad_enlace != "") { ?> <a class="d-block"
                                href="<?php echo $this->popup->publicidad_enlace ?>" <?php if ($this->popup->publicidad_tipo_enlace == 1) {
                                       echo "target='_blank'";
                                   } ?>> <?php } ?><img src="/images/<?php echo $this->popup->publicidad_imagen ?>"
                                alt=""><?php if ($this->popup->publicidad_enlace != "") { ?> </a><?php } ?>
                    <?php } ?>
                </div>

            </div>
        </div>
    </div>
<?php } ?>
<div style="visibility: hidden;">
    <iframe height="0" width="0"
        src="//zonaprivada.fondebraun.com/page/sistema/autenticar/?kt_login_user=<?php echo $_SESSION['kt_login_user']; ?>&f=<?php echo microtime(); ?>&e=<?php echo $_GET['e'] ?>&id=<?php echo $_GET['id'] ?>&n=<?php echo $_GET['n'] ?>">
    </iframe>
</div>

<style>
    .contenedor-seccion{
        padding: 20px 0;
    }
    .home .columna {
        margin-bottom: 10px;
    }
     .content-sistema{
        min-height: calc(100dvh - 300px);
    }
</style>
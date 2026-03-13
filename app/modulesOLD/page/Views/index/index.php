<script>
    $(document).ready(function () {
        <?php if ($this->popup->publicidad_estado == 1) { ?>
            $("#popup").modal("show");
        <?php } ?>
        //   setTimeout(function() {$('#popup').modal('hide');}, 18000);

    });
</script>

<div class="home ">
    <?php echo $this->bannerprincipal; ?>
    <?php echo $this->contenidohome; ?>
</div>



<div class="home-noticias">
    <?php echo $this->noticiashome; ?>
</div>

<div class="home-carrusel">
    <?php echo $this->carruselhome; ?>
</div>

<?php if ($this->popup->publicidad_estado == 1) { ?>
    <div class="modal fade" id="popup" tabindex="-1" role="dialog" aria-labelledby="popupLabel" aria-hidden="true">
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

<script>
    function miFuncion (a) {
        var response = grecaptcha.getResponse();
        console.log(response.length);
        if (response.length == 0) {
            alert("Captcha no verificado");
            return false;
            event.preventDefault();
        } else {
            return true;
        }
    }
</script>
<script type="text/javascript">
    <?php if ($_GET['res'] != "") { ?>

        $('#envio').modal('show');
    <?php } ?>

    onload = "pageScroll()";

    function pageScroll () {
        window.scrollBy(0, 20); // horizontal and vertical scroll increments
        scrolldelay = setTimeout('pageScroll()', 2000);
        if (document.body.scrollHeight ==
            document.body.scrollTop +
            window.innerHeight) {
            window.scrollTo(0, 0);
            //$(window).scrollTop();
        }

    }
</script>
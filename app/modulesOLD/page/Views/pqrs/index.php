<div class="contactenos" style="background-image: url('/images/<?php echo $this->imagen ?>');">
    <div class="container">

        <div class="row">
            <div class="col-md-6 d-block m-auto">
                <div class="mt-4 contact-info">
                    <div><?php echo $this->infopage->info_pagina_informacion_pqrs ?></div>
                </div>
                <div class="botones-contacto mt-5">
                    <a href="/page/preguntasfrecuentes" class="btn btn-preguntas py-1 px-4">Preguntas Frecuentes<i id="icono" class="d-none ml-2 icono-convenios fa fa-angle-down"></i></a>

                </div>

            </div>
            <div class="col-md-6">


                <div class="col-md-12 contenedor-form">
                    <form class="form-contactenos" onsubmit="return miFuncionPQRS(this)" action="/page/index/enviarPQRS" method="post">

                        <div class="contact-img">
                            <img src="/skins/page/images/logo.png" alt="">
                        </div>

                        <div class="contact-text">
                            Dejanos tus dudas, nos <br> pondremos en contacto.
                        </div>

                        <div class="form-group">
                            <label for="">Asunto</label>
                            <select class="form-control" name="asunto" required>
                                <option value="Peticiones">Peticiones</option>
                                <option value="Quejas y Reclamos">Quejas y reclamos</option>
                                <option value="Felicitaciones">Felicitaciones</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="">Nombre</label>
                            <input type="text" class="form-control " name="nombre" placeholder="Tu nombre" required>
                        </div>
                        <div class="form-group">
                            <label for="">Correo</label>
                            <input type="email" class="form-control " name="correo" placeholder="Tu correo" required>
                        </div>
                        <div class="form-group">
                            <label for="">Teléfono</label>
                            <input type="number" class="form-control " name="telefono" placeholder="Tu teléfono" required>
                        </div>
                        <div class="form-group">
                            <label for="">Mensaje</label>
                            <textarea class="form-control " name="mensaje" placeholder="Cuéntanos lo que deseas" name="" id="" cols="30" rows="3" required></textarea>
                        </div>
                        <div class="form-check mt-3">
                            <input class="form-check-input" type="checkbox" value="" id="defaultCheck1" required>
                            <label class="form-check-label" for="defaultCheck1">
                                Acepto <a data-toggle="modal" data-target="#terminos" href="#terminos">términos y condiciones</a>
                            </label>
                        </div>
                        <div class="form-check mt-3 text-center" style="display:grid; justify-content:center">

                            <div class="g-recaptcha mt-3 " data-sitekey="6LfFDZskAAAAAE2HmM7Z16hOOToYIWZC_31E61Sr"></div>

                        </div>
                        <div class="text-center">
                            <button type="submit" name="envio" value="contacto" class="btn btn-vermas hover-azul px-5 mt-4">Enviar
                                ahora</button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="terminos" tabindex="-1" role="dialog" aria-labelledby="terminosLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title texto-azul" id="terminosLabel"><?php echo $this->infopage->info_pagina_titulo_legal ?></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <?php echo $this->infopage->info_pagina_descripcion_legal ?>
            </div>

        </div>
    </div>
</div>
</script>
<script type="text/javascript">
    function miFuncionPQRS(a) {
        var response = grecaptcha.getResponse();
        console.log(response.length);
        if (response.length == 0) {
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: 'Captcha no verificado',
                confirmButtonColor: '#d33',

            })
            return false;
            event.preventDefault();
        } else {
            return true;
        }
    }
    <?php if ($_GET['res'] != "") { ?>

        $('#envio').modal('show');
    <?php } ?>

    <?php if ($_GET['res'] === "1") { ?>

        Swal.fire({
            icon: 'success',
            title: 'Ok',
            text: 'Mensaje enviado correctamente',
            confirmButtonColor: '#43A135',

        })
    <?php } ?>

    <?php if ($_GET['res'] && $_GET['res'] !== "1") { ?>

        Swal.fire({
            icon: 'error',
            title: 'Oops...',
            text: 'El mensaje no fue enviado correctamente',
            confirmButtonColor: '#d33',

        })
    <?php } ?>
</script>
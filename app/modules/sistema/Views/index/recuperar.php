<h1 class="titulo-seccion titulo-morado mt-5">
    <div class="container">Servicios en línea</div>
</h1>
<div class="separador-subtitulos"></div>
<div class="container text-center  mb-5">
    <div class="caja-login">
        <div class="row">
           <div class="col-sm-6">
                <div class="text-left">
                    Los servicios en línea son exclusivos para asociados de FONDEBRAUN. Digite su cédula y contraseña para acceder a la siguiente información <br><br>
                    - Actualización de información<br>
                    - Consulta de saldos<br>
                    <!-- - Simulador de crédito<br>-->
                    - Solicitud de crédito
                </div>
            </div>
            <div class="col-sm-6">
                <form id="login_form" autocomplete="off" method="post" action="/sistema/index/recuperar2" data-toggle="validator">
                    <div class="form-group text-left">
                        <h4 class="control-label">Recuperar contraseña</h4>
                    </div>
                    <div class="form-group text-left" >
                        <label class="control-label">Email</label>
                        <input type="email" class="form-control" id="email" pattern="[^\s@]+@[^\s@]+\.[^\s@]+" name="email"  required>
                    </div>

                    <div id="error_login"></div>
                    <input type="hidden" id="csrf" value="<?php echo $this->csrf; ?>" />
                    <button  class="btn btn-block btn-success" type="submit">Enviar</button>

                    <?php if($_GET['error']=="1"){ ?>
                        <br>
                        <div class="alert alert-danger">No se encuentra registrado</div>
                    <?php } ?>

                    <?php if($_GET['enviado']=="1"){ ?>
                        <br>
                        <div class="alert alert-success">Enviamos su contraseña al correo <b><?php echo $_GET['email']; ?></b></div>
                    <?php } ?>

                </form>
            </div>
        </div>
    </div>
</div>

<?php
/*echo $this->getRoutPHP('modules/page/Views/partials/cafe.php');*/ 
?>
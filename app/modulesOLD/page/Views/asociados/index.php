<div class="fondo-login" style="background-image: url('/skins/page/images/fondo.png');">
<div class="container py-5 d-flex justify-content-center">
    <div class="caja-login ">
    <div class="fondo-azul p-3 text-center titulo-login">
    <h5 class="mb-0">Revalorización de Aportes</h5>
    </div>
        <div class="row px-5 py-3">
            <!-- <div class="col-sm-6 d-flex align-items-">
                <div class="text-login">
                    <p> Los servicios en línea son exclusivos para asociados de FEDIMEL. Digite su cédula y contraseña
                        para
                        acceder a los rendimientos</p>
                    
                </div>
            </div> -->
            <div class="col-sm-12">
                <form method="POST" id="formularior" action="/page/login">
                    <div class="form-group">
                        <label class="text-muted font-weight-bold">Usuario</label>
                        <input type="text" name="user" class="form-control" placeholder="Usuario" required>
                    </div>
                    <div class="form-group">
                        <label class="text-muted font-weight-bold">Contraseña</label>
                        <input type="password" name="password" class="form-control" placeholder="Contraseña" required>
                    </div>
                    <input id="asociados" name="asociados" type="hidden" value="asociados">
                    <div id="resp" align="center"></div>
                    <div align=center><button id="btn-ingresar2" type="submit" id="" style="color:#ffffff;"
                            class="btn btn-entrar w-auto px-4 ">Entrar</button></div>
                    <div class="text-center d-none"><a href="/page/index/olvido" class="olvido-contrasena">¿Haz olvidado tu
                            contraseña?</a></div> </br>

                </form>
                <?php if($_GET['error']==1){ ?>
                <div class="alert alert-danger" role="alert">
                Lo sentimos ocurrio un error intente de nuevo.
                </div>
                <?php } ?>
                <?php if($_GET['error']==3){ ?>
                <div class="alert alert-danger" role="alert">
                El Usuario se encuentra inactivo.
                </div>
                <?php } ?>
                <?php if($_GET['error']==4){ ?>
                <div class="alert alert-danger" role="alert">
                El perfil del usuario no es el correcto.
                </div>
                <?php } ?>
                <?php if($_GET['error']==2){ ?>
                <div class="alert alert-danger" role="alert">
                El Usuario o Contraseña son incorrectos.
                            </div>
                <?php } ?>
            </div>
        </div>
    </div>
</div>
</div>
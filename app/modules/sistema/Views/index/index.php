<div class="h-custom">
    <div class="container h-100">
        <a href="/" class="text-decoration-none  btn  btn-secondary fw-semibold mt-5 mb-5 md-md-0"><i
                class="fas fa-arrow-circle-left"></i> Volver</a>

        <div class="row d-flex justify-content-end align-items-center" style="height:73%">

            <div class="col-12 col-md-7 col-lg-5  d-flex justify-content-center align-items-center">
                <form class="form-login shadow rounded-lg pb-4" id="login_form" autocomplete="off"
                    action="/sistema/login" data-toggle="validator">
                    <div class="header-form"></div>
                    <div class="w-100 d-flex justify-content-center">

                        <img src="/skins/page/images/logo1.png" class="img-fluid" alt="Imagen de seguro">
                    </div>
                    <div class="body-form px-5 text-center">

                        <h2 class="">Bienvenido</h2>
                        <p>Estas a un click de conectarte con tu mejor aliado social y financiero Fondebraun: </p>
                        <hr>
                        <h3>INICIAR SESIÓN</h3>
                        <div class="d-flex align-items-center mb-3">

                            <i class="fa fa-user form-control-feedback"></i>
                            <input type="text" placeholder="Usuario" class="form-control ml-1" id="user" required>
                        </div>
                        <div class="d-flex align-items-center mb-3">

                            <i class="fa fa-lock form-control-feedback"></i>
                            <input type="password" placeholder="Contraseña" class="form-control ml-1" id="password"
                                required>
                        </div>
                        <div id="error_login"></div>
                        <div class="">
                            <a href="/sistema/index/recuperar" class="py-2">¿Olvidó su contraseña?</a>
                        </div>
                        <input type="hidden" id="csrf" value="<?php echo $this->csrf; ?>" />
                        <button class="btn-sistema mt-2" onclick="return login()" type="submit">
                            Ingresar
                        </button>


                        <input type="hidden" name="id" id="id" value="<?php echo $_GET['id']; ?>">
                        <input type="hidden" name="e" id="e" value="<?php echo $_GET['e']; ?>">
                        <input type="hidden" name="login_codeudor" id="login_codeudor"
                            value="<?php echo $_GET['login_codeudor']; ?>">
                        <input type="hidden" name="n" id="n" value="<?php echo $_GET['n']; ?>">
                        <br>
                        <?php if ($_GET['auto_login'] == "OMEGA") { ?>
                            <input type="hidden" name="auto_login" id="auto_login"
                                value="<?php echo $_GET['auto_login']; ?>">
                        <?php } ?>

                    </div>
                </form>
            </div>
        </div>
    </div>
</div>




<style>
    /*  body{
        overflow: hidden;
    } */
    * {
        /* border:1px solid red*/
    }

    header {
        display: none;
    }


    .h-custom {
        height: calc(100dvh - 61px);


        background-image: url(/skins/page/images/FondoInicioSesion.jpg);
        background-repeat: no-repeat;
        background-size: cover;

    }

    .form-login {
        background-color: #FFF;
        border-radius: 20px;
    }

    .header-form {
        background-color: #44a236;
        height: 30px;
        border-radius: 20px 20px 0 0;

    }

    .form-login h2 {
        color: #eb685a;
    }

    .form-login h3 {
        color: #1e562d;
        font-weight: 900;
        font-size: 18px;
        margin-bottom: 1rem;
    }

    .form-login p {
        color: #828282;
    }

    .form-login hr {
        background-color: #f7a9a1;
    }

    .form-login i {
        color: #eb685a;
    }

    .derechos-footer .redes-footer i:hover {
        color: #404c3e;
        transform: scale(1.03);
    }

    .form-login .form-control {

        border: 1px solid #6db067;
        border-radius: 35px;
    }

    .form-login a {
        color: #1e562d;
    }

    .form-login .form-control::placeholder {
        color: #6db067;

    }

    .form-login .form-control:focus {

        box-shadow: 0 0 0 0.2rem #6db0676b;
    }

    .form-login button {
        background: #eb685a;
        color: #FFF;
        border: none;
        padding: 5px 10px;
        text-align: center;
        cursor: pointer;
        transition: all 300ms;
    }

    .form-login button:hover {
        background: #b96057;
    }

    .form-login button:focus {
        outline: none;

    }


    .fondo-gris {
        display: none;

    }

    .fondo-primario {
        background-color: #44a236;
    }

    @media (max-width:571px) {
        .h-custom {
            margin-top: -50px;
        }
    }

    /* 
    body {
        background-image: url(/skins/page/images/Fondo-Inicio.jpg);
        background-repeat: no-repeat;
        background-size: cover;
        height: 100%;
    } */
</style>
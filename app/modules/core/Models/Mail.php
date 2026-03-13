<?php

/**
 * Modelo del modulo Core que se encarga de inicializar  la clase de envio de correos
 */
class Core_Model_Mail
{
    /**
     * classe de  phpmailer
     * @var class
     */
    private $mail;

    /**
     * asigna los valores a la clase e instancia el phpMailer
     */
    public function __construct()
    {

        /*
        $this->mail = new PHPMailer;
        $this->mail->CharSet = 'UTF-8';
        //$this->mail->isSMTP();
        $this->mail->SMTPDebug = 0;
        $this->mail->SMTPSecure = "ssl";
        $this->mail->Host = "server28.rootservers.co";
        $this->mail->Port = 465;
        $this->mail->SMTPAuth = true;
        $this->mail->Username ="email@omegasolucionesweb.com";
-       $this->mail->Password ="omega.2007.";
-       $this->mail->setFrom("email@omegasolucionesweb.com","Crediciti");
        */
        /*$informacionModel = new Page_Model_DbTable_Informacion();
        $informacion = $informacionModel->getList("","orden ASC")[0];

        $this->mail = new PHPMailer;
        $this->mail->CharSet = 'UTF-8';
        $this->mail->isSMTP();
        $this->mail->SMTPDebug = 0;
        $this->mail->SMTPSecure = "ssl";
        $this->mail->Host = $informacion->info_pagina_host;
        $this->mail->Port = $informacion->info_pagina_port;
        $this->mail->SMTPAuth = true;
        $this->mail->Username =$informacion->info_pagina_username;
-       $this->mail->Password =$informacion->info_pagina_password;
-       $this->mail->setFrom($informacion->info_pagina_correo_remitente,$informacion->info_pagina_nombre_remitente);*/

        //serverOmega
        $this->mail = new PHPMailer;
        $this->mail->CharSet = 'UTF-8';
        $this->mail->isSMTP();
        $this->mail->SMTPDebug = 0;
        $this->mail->SMTPSecure = "ssl";
        $this->mail->Host = "smtp.gmail.com";
        $this->mail->Port = 465;
        $this->mail->SMTPAuth = true;
        if (APPLICATION_ENV == 'development') {
            $this->mail->Username = "notificationsfondebraun@gmail.comBORRARDESDEAQUI";
            $this->mail->Password = "kfcwmxnqczzbayyaBORRARDESDEAQUI";
        } else {
            $this->mail->Username = "notificationsfondebraun@gmail.com";
            $this->mail->Password = "kfcwmxnqczzbayya";
        }

        $this->mail->setFrom("notificationsfondebraun@gmail.com", "Solicitud Fondebraun");

        /*
        $this->mail = new PHPMailer;
        $this->mail->CharSet = 'UTF-8';
        //$this->mail->isSMTP();
        $this->mail->SMTPDebug = 0;
        $this->mail->SMTPSecure = "ssl";
        $this->mail->Host = "smtp.office365.com";
        $this->mail->Port = 587;
        $this->mail->SMTPAuth = true;
        $this->mail->Username ="ingresoweb@crediciti.coop";
-       $this->mail->Password ="Cred&citi**19";
-       $this->mail->setFrom("ingresoweb@crediciti.coop","Crediciti");
*/
    }
    /**
     * retorna la  instancia de email
     * @return class email
     */
    public function getMail()
    {
        return $this->mail;
    }

    /**
     * envia el correo
     * @return bool envia el estado del correo
     */
    public function sed()
    {
        if ($this->mail->send()) {
            return true;
        } else {
            return false;
        }
    }
}
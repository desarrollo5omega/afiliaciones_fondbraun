<?php 

/**
*
*/
class Page_asociadosController extends Page_mainController
{

	public function indexAction()
	{
        if($_SESSION['kt_login_id'] != '' && $_SESSION['kt_login_level'] == 3  ){
            header('Location: /page/asociados/panel');
        }
    }
    public function panelAction()
	{
        if($_SESSION['kt_login_id'] != '' && $_SESSION['kt_login_level'] == 3 || $_SESSION['kt_login_level'] == 1 ){
            $userModel = new Administracion_Model_DbTable_Usuario();
            $cedula=$_SESSION['kt_login_user'];
            $asociadosModel = new Administracion_Model_DbTable_Rendimientos();
            $asociados=$asociadosModel->getList("cedula LIKE '$cedula'","")[0];
           $user=$userModel->getById($_SESSION['kt_login_id']);
            //$this->_view->correo_user=$correo_user;
           $this->_view->rendimientos=$asociados;
        }else{
            header('Location: /page/asociados');
        }
	}
    public function enviorendimientosAction(){
        $this->setLayout('blanco');
        $id=$this->_getSanitizedParam("id");
        $op=$this->_getSanitizedParam("op");
        //echo $id."<br>";
        //echo $op."<br>";
        $num_obligacion=$this->_getSanitizedParam("num_obligacion");
        if($id AND $op){
            $asociadosModel = new Administracion_Model_DbTable_Rendimientos();
            $asociados=$asociadosModel->getById($id);
            if($op=="1"){
                $opcion="Giro de Revalorización";
            }
            if($op=="2"){
                $opcion="Abonos a las obligaciones de FEJ";
            }
            if($op=="3"){
                $opcion="Abono a ahorros permanente";
            }
            //echo $opcion;
            $infopageModel = new Page_Model_DbTable_Informacion();
            $infopage = $infopageModel->getById(1);
            $correo= $infopage->info_pagina_correos_contacto;
            //echo $correo;
 
            $content = '<p> <h2> Solicitud de Rendimiento </h2></p>
        <strong>Nombre: </strong>'.$asociados->nombre.'<br>
        <strong>Tipo de solicitud: </strong>'.$opcion.'<br>
		'
		;
        if($op=="2"){
            $content=$content."<strong>Número de obligación: </strong>".$num_obligacion."<br>";
        }

        $emailModel = new Core_Model_Mail();
        $asunto = "Solicitud de Rendimiento";

        $emailModel->getMail()->addBCC("soporteomega@omegawebsystems.com");
        //$emailModel->getMail()->addBCC("desarrollo5@omegawebsystems.com");
        //$emailModel->getMail()->addAddress("contabilidad@fedimel.com.co");

        $emailModel->getMail()->Subject = $asunto;
        $emailModel->getMail()->msgHTML($content);
        $emailModel->getMail()->AltBody = $content;
        $emailModel->getMail()->SMTPDebug = 0;
        if($emailModel->sed()==true){            
            header('Location: /page/asociados/panel?error=0');
        }else{
            header('Location: /page/asociados/panel?error=1');
        }
        }
    }
	
}
<?php 

/**
*
*/

class Page_mainController extends Controllers_Abstract
{

	public $template;

	public function init()
	{
		$this->setLayout('page_page');
		$this->template = new Page_Model_Template_Template($this->_view);
		$infopageModel = new Page_Model_DbTable_Informacion();
		$conveniosModel = new Page_Model_DbTable_Convenios();
		$userModel = new Core_Model_DbTable_User();

		$informacion = $infopageModel->getById(1);
		$this->_view->infopage = $informacion;
		$this->_view->user = $userModel->getById(Session::getInstance()->get("kt_login_id"));
		$this->getLayout()->setData("meta_description","$informacion->info_pagina_descripcion");
		$this->getLayout()->setData("meta_keywords","$informacion->info_pagina_tags");
		$this->getLayout()->setData("scripts","$informacion->info_pagina_scripts");
		$botonesModel = new Page_Model_DbTable_Publicidad();
		$this->_view->botones = $botonesModel->getList("publicidad_seccion='3' AND publicidad_estado='1'","orden ASC");
		$contenidoModel = new Page_Model_DbTable_Contenido();
        $this->_view->botonesnosotros= $contenidoModel->getList("contenido_seccion = '6' AND contenido_padre = '0'", "orden ASC");
		$this->_view->convenios= $conveniosModel->getList("", "");

		$header = $this->_view->getRoutPHP('modules/page/Views/partials/header.php');
		$this->getLayout()->setData("header",$header);
		$enlaceModel = new Page_Model_DbTable_Enlace();
		$this->_view->enlaces = $enlaceModel->getList("","orden ASC");
		$numerosModel = new Administracion_Model_DbTable_Numemergencias();
		$this->_view->numeros = $numerosModel->getList("em_estado = '1'","orden ASC");
		
		$footer = $this->_view->getRoutPHP('modules/page/Views/partials/footer.php');
		$this->getLayout()->setData("footer",$footer);
		$adicionales = $this->_view->getRoutPHP('modules/page/Views/partials/adicionales.php');
		$this->getLayout()->setData("adicionales",$adicionales);
		$this->usuario();
	}


	public function usuario(){
		$userModel = new Core_Model_DbTable_User();
		$user = $userModel->getById(Session::getInstance()->get("kt_login_id"));
		if($user->user_id == 1){
			$this->editarpage = 1;
		}
	}

} 
<?php

/**
 *
 */

class Sistema_mainController extends Controllers_Abstract
{
	public $template;
	public function init()
	{
		$this->setLayout('page_page');
		$contentModel = new Page_Model_DbTable_Content();
		$infopageModel = new Page_Model_DbTable_Informacion();
		//$redesModel = new Page_Model_DbTable_Redes();
		$this->template = new Page_Model_Template_Template($this->_view);

		$informacion = $infopageModel->getById(1);
		$this->_view->infopage = $informacion;
		$botonesModel = new Page_Model_DbTable_Publicidad();
		$this->_view->botones = $botonesModel->getList("publicidad_seccion='3' AND publicidad_estado='1'", "orden ASC");
		$this->_view->bannerprincipal = $contentModel->getList("content_section = 'Publicidad - Banner'", "orden ASC");
		$this->_view->contacto_footer = $contentModel->getList("content_section = 'Contacto'", "orden ASC");
		$this->_view->conocenos = $contentModel->getList("content_section = 'Conocenos' AND  content_padre = 0  AND content_vermas > 0 ", "orden ASC");
		$this->_view->servicios = $contentModel->getList("content_section = 'Servicios' AND  content_padre = 0  AND content_vermas > 0 ", "orden ASC");

		$this->_view->equipo = $contentModel->getList("content_section = 'Equipo' AND  content_padre = 0  AND content_vermas > 0 ", "orden ASC");
		//$this->_view->redes = $redesModel->getList("","orden ASC");
		$header = $this->_view->getRoutPHP('modules/page/Views/partials/header.php');
		$this->getLayout()->setData("header", $header);
		$enlaceModel = new Page_Model_DbTable_Enlace();
		$this->_view->enlaces = $enlaceModel->getList("", "orden ASC");
		$numerosModel = new Administracion_Model_DbTable_Numemergencias();
		$this->_view->numeros = $numerosModel->getList("em_estado = '1'", "orden ASC");
		$footer = $this->_view->getRoutPHP('modules/sistema/Views/partials/footer.php');
		$this->getLayout()->setData("footer", $footer);
		if (Session::getInstance()->get("kt_login_id") < 0 || Session::getInstance()->get("kt_login_id", "") == '') {
			session_destroy();
			header('Location: /sistema');
			exit;

		}
		$inactivo = 9000000;
		if (Session::getInstance()->get('tiempo') != '') {
			$vida_session = time() - Session::getInstance()->get('tiempo');
			if ($vida_session > $inactivo) {
				session_destroy();
				header('Location: /sistema?inactividad=1');
			exit;

			}
		}
	}
}

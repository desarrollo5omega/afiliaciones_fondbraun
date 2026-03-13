<?php 

/**
*
*/

class Page_creditosController extends Page_mainController
{

	public function indexAction()
	{
		$this->_view->banner = $this->template->bannerprincipal(7);
		//$serviciosModel = new Administracion_Model_DbTable_Servicios();
		//$id = $this->_getSanitizedParam("id");
		//$this->_view->servicio=$serviciosModel->getById($id);
		$this->_view->contenido = $this->template->getContentseccion(8);
		$contenidoModel = new Page_Model_DbTable_Contenido();
		$this->_view->introduccion = $contenidoModel->getList("contenido_seccion = '9' AND contenido_estado='1' AND contenido_padre=0", "orden asc")[0];
		$this->_view->tipos_ahorro = $contenidoModel->getList("contenido_seccion = '9' AND contenido_estado='1' AND contenido_padre!=0", "orden asc");
	}

}
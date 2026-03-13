<?php 

/**
*
*/

class Page_actividadesController extends Page_mainController
{

	public function indexAction()
	{
        $this->_view->bannerprincipal = $this->template->bannerprincipal(10);
		$this->_view->actividades = $this->template->getContentseccion(6); 	
	}

	public function detalleAction()
	{
		$this->_view->bannerprincipal = $this->template->bannerprincipal(10);
		$actividadesModel = new Administracion_Model_DbTable_Contenido();
		$identificador = $this->_getSanitizedParam("id");
		$this->_view->detalle = $actividadesModel->getById($identificador);
	}

}
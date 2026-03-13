<?php 

/**
*
*/

class Sistema_reglamentosController extends Sistema_mainController
{
	public $botonpanel = 6;

	public function indexAction()
	{
		//$this->_view->normatividad = $this->template->getContentseccion(26);
		/* $contenidoModel = new Administracion_Model_DbTable_Contenido();
		$this->_view->normatividad = $contenidoModel->getList("contenido_seccion = '15' AND contenido_padre = '317' AND contenido_estado='1'","orden ASC");
 */        $this->_view->fromatosdocs = $this->template->getContentseccion(13); 

	}

}
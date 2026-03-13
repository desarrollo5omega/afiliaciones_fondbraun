<?php 

/**
*
*/

class Page_serviciosController extends Page_mainController
{

	public function indexAction()
	{
        $this->_view->bannerprincipal = $this->template->bannerprincipal(11);
		$this->_view->servicios = $this->template->getContentseccion(7); 	
	}

}
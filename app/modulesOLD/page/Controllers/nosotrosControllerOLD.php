<?php 

/**
*
*/

class Page_nosotrosController extends Page_mainController
{

	public function indexAction()
	{
        $this->_view->bannerprincipal = $this->template->bannerprincipal(4);
		$this->_view->nosotros = $this->template->getContentseccion(4); 	
	}

}
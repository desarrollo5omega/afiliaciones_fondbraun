<?php 

/**
*
*/

class Page_ahorrosController extends Page_mainController
{

	public function indexAction()
	{
		$this->_view->banner = $this->template->bannerprincipal(5);
		$this->_view->ahorros = $this->template->getContentseccion(8);
	}

}
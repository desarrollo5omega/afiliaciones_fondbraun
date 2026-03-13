<?php 

/**
*
*/

class Sistema_asambleasController extends Sistema_mainController
{
	public $botonpanel = 6;

	public function indexAction()
	{
        $this->_view->asambleadocs = $this->template->getContentseccion(12); 
	}

}
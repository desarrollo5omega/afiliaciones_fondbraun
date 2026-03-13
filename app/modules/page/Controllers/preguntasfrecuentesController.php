<?php 

/**
*
*/

class Page_preguntasfrecuentesController extends Page_mainController
{

	public function indexAction()
	{
		$this->_view->bannerprincipal = $this->template->bannerprincipal(9);
		$this->_view->preguntas = $this->template->getContentseccion(5);
	}

}
<?php 

/**
*
*/

class Page_conveniosController extends Page_mainController
{

	public function indexAction()
	{
		$conveniosModel = new Administracion_Model_DbTable_Convenios();
		$convenioscategoriaModel = new Administracion_Model_DbTable_Categoriasconvenios();
        $categorias = $convenioscategoriaModel->getList("estado = '1'", "orden ASC");
		$convenios = $conveniosModel->getList("estado = '1'", "orden ASC");
		$this->_view->conveniosintro = $this->template->getContentseccion(11);
		$this->_view->banner = $this->template->bannerprincipal(8);
		$this->_view->categorias = $categorias; 
		$this->_view->convenios = $convenios; 
	}
}
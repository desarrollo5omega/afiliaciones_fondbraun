<?php 

/**
*
*/

class Sistema_formulariosController extends Sistema_mainController{

	public function indexAction()
	{
		$formatosModel = new Sistema_Model_DbTable_Formatos();
		$this->_view->formatos = $formatosModel->getList("formatos_categoria = '2' ","orden ASC");
	}

}
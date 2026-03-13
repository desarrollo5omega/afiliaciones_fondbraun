<?php

/**
 *
 */

class Page_noticiasController extends Page_mainController
{
	public function indexAction()
	{
		$noticiasModel = new Administracion_Model_DbTable_Contenido();
		$this->_view->banner = $this->template->bannerprincipal(12);
		$filters = "contenido_seccion = 3 AND contenido_padre = 473 AND contenido_estado = 1";
		$order = "orden ASC";
		$list = count($noticiasModel->getList($filters, $order));
		$amount = 3;
		$page = $this->_getSanitizedParam("page");
		if (!$page) {
			$start = 0;
			$page = 1;
		} else {
			$start = ($page - 1) * $amount;
		}
		$this->_view->totalpages = ceil($list / $amount);
		$this->_view->page = $page;
		$this->_view->noticias = $noticiasModel->getListPages($filters, $order, $start, $amount);
		// $this->_view->noticiasimportantes = $noticiasModel->getList("estado=1 AND importante=1", "fecha DESC, orden ASC");
	}
	public function detalleAction()
	{
		$noticiasModel = new Administracion_Model_DbTable_Contenido();
		$identificador = $this->_getSanitizedParam("id");
		$filters = "contenido_seccion = 3 AND contenido_id != $identificador AND contenido_padre = 473 AND contenido_estado = 1 AND contenido_importante = 1";
		$order = "orden ASC LIMIT 3";
		$this->_view->id = $identificador;
		$this->_view->detalle = $noticiasModel->getById($identificador);
		$this->_view->noticiasimportantes = $noticiasModel->getList($filters, $order );
	}
}

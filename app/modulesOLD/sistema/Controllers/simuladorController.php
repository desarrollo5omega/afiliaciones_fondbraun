<?php 

/**
*
*/

class Sistema_estadocuentaController extends Sistema_mainController
{

	public function indexAction()
	{
		$this->getLayout()->setTitle("Estado de Cuenta");
		$userModel = new Core_Model_DbTable_User();
		$aportesModel = new Administracion_Model_DbTable_Ecaportes();
		$ahorrosModel = new Administracion_Model_DbTable_Ecahorros();
		$serviciosModel = new Administracion_Model_DbTable_Ecservicios();
		$carteraModel = new Administracion_Model_DbTable_Eccartera();

		$aportesmesaModel = new Administracion_Model_DbTable_Ecmesaaportes();
		$ahorrosmesaModel = new Administracion_Model_DbTable_Ecmesaahorros();
		$serviciosmesaModel = new Administracion_Model_DbTable_Ecmesaservicios();
		$carteramesaModel = new Administracion_Model_DbTable_Ecmesacartera();

		$user = $userModel->getById(Session::getInstance()->get("kt_login_id"));
		$cedula = $user->user_codigointerno;
		//print_r($cedula);

		$this->_view->user = $userModel->getById(Session::getInstance()->get("kt_login_id"));
		$this->_view->aportes = $aportesModel->getList("codigointerno = '$cedula'","");
		$this->_view->ahorros = $ahorrosModel->getList("codigointerno = '$cedula'","");
		$this->_view->cartera = $carteraModel->getList("codigointerno = '$cedula'","");
		$this->_view->servicios = $serviciosModel->getList("codigointerno = '$cedula'","");

		$this->_view->aportesmesa = $aportesmesaModel->getList("codigointerno = '$cedula'","");
		$this->_view->ahorrosmesa = $ahorrosmesaModel->getList("codigointerno = '$cedula'","");
		$this->_view->carteramesa = $carteramesaModel->getList("codigointerno = '$cedula'","");
		$this->_view->serviciosmesa = $serviciosmesaModel->getList("codigointerno = '$cedula'","");

	}


	public function impresionAction()
	{
		$this->setLayout('blanco');
		$userModel = new Core_Model_DbTable_User();
		$aportesModel = new Administracion_Model_DbTable_Ecaportes();
		$ahorrosModel = new Administracion_Model_DbTable_Ecahorros();
		$carteraModel = new Administracion_Model_DbTable_Eccartera();
		$user = $userModel->getById(Session::getInstance()->get("kt_login_id"));
		$cedula = $user->user_codigointerno;
		$this->_view->user = $userModel->getById(Session::getInstance()->get("kt_login_id"));
		$this->_view->aportes = $aportesModel->getList("codigointerno = '$cedula'","");
		$this->_view->ahorros = $ahorrosModel->getList("codigointerno = '$cedula'","");
		$this->_view->cartera = $carteraModel->getList("codigointerno = '$cedula'","");
		$this->setLayout('blanco');
		$this->getLayout()->setTitle("PDF");
		$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
		$pdf->SetMargins(PDF_MARGIN_LEFT,10, PDF_MARGIN_RIGHT);
		$pdf->setPrintHeader(false);
		$pdf->setPrintFooter(false);
		$pdf->SetHeaderMargin(0);
		$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);
		$pdf->AddPage('P', 'A4');
		$pdf->SetFont('helvetica','',8);
		$content = $this->_view->getRoutPHP('modules/sistema/Views/estadocuenta/imprimir.php');
		$pdf->writeHTML($content, true, false, true, false, '');
		$pdf->Output($cedula.'.pdf', 'I');

	}

	public function imprimirAction()
	{
		$this->setLayout('sistema_blanco');
		$this->getLayout()->setTitle("Imprimir Estado de Cuenta");
		$userModel = new Core_Model_DbTable_User();
		$aportesModel = new Administracion_Model_DbTable_Ecaportes();
		$ahorrosModel = new Administracion_Model_DbTable_Ecahorros();
		$carteraModel = new Administracion_Model_DbTable_Eccartera();
		$user = $userModel->getById(Session::getInstance()->get("kt_login_id"));
		$cedula = $user->user_codigointerno;
		$this->_view->user = $userModel->getById(Session::getInstance()->get("kt_login_id"));
		$this->_view->aportes = $aportesModel->getList("codigointerno = '$cedula'","");
		$this->_view->ahorros = $ahorrosModel->getList("codigointerno = '$cedula'","");
		$this->_view->cartera = $carteraModel->getList("codigointerno = '$cedula'","");
	}

}
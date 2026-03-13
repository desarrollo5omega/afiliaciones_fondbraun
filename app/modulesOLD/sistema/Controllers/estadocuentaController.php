<?php 

/**
*
*/

class Sistema_estadocuentaController extends Sistema_mainController
{

 protected $mes;
 protected $mesAnterior;

  public function init()
  {
    
    $infopageModel = new Page_Model_DbTable_Informacion();
    $informacion = $infopageModel->getById(1);
    $this->mes  = $informacion->info_pagina_mes;
    $this->_view->mes =  $this->convertir_fecha($this->mes);
      $this->mesAnterior  = $informacion->info_pagina_mespenultimo;
    $this->_view->mesAnterior =  $this->convertir_fecha($this->mesAnterior);

    parent::init();
  }
	public function indexAction()
	{
		$this->getLayout()->setTitle("Estado de Cuenta");
		$userModel = new Core_Model_DbTable_User();
		$aportesModel = new Administracion_Model_DbTable_Ecaportes();
		$ahorrosModel = new Administracion_Model_DbTable_Ecahorros();
		$serviciosModel = new Administracion_Model_DbTable_Ecservicios();
		$carteraModel = new Administracion_Model_DbTable_Eccartera();
		$user = $userModel->getById(Session::getInstance()->get("kt_login_id"));
		$cedula = $user->user_codigointerno;
		//print_r($cedula);

		$this->_view->user = $userModel->getById(Session::getInstance()->get("kt_login_id"));
		$this->_view->aportes = $aportesModel->getList("codigointerno = '$cedula'","");
		$this->_view->ahorros = $ahorrosModel->getList("codigointerno = '$cedula'","");
		$this->_view->cartera = $carteraModel->getList("codigointerno = '$cedula'","");
		$this->_view->servicios = $serviciosModel->getList("codigointerno = '$cedula'","");
     //print_r($this->_view->servicios);

	}


	public function impresionAction()
	{
		$this->setLayout('blanco');
		$userModel = new Core_Model_DbTable_User();
		$aportesModel = new Administracion_Model_DbTable_Ecaportes();
		$ahorrosModel = new Administracion_Model_DbTable_Ecahorros();
		$carteraModel = new Administracion_Model_DbTable_Eccartera();
   $serviciosModel = new Administracion_Model_DbTable_Ecservicios();
		$user = $userModel->getById(Session::getInstance()->get("kt_login_id"));
		$cedula = $user->user_codigointerno;
		$this->_view->user = $userModel->getById(Session::getInstance()->get("kt_login_id"));
		$this->_view->aportes = $aportesModel->getList("codigointerno = '$cedula'","");
		$this->_view->ahorros = $ahorrosModel->getList("codigointerno = '$cedula'","");
		$this->_view->cartera = $carteraModel->getList("codigointerno = '$cedula'","");
   	$this->_view->servicios = $serviciosModel->getList("codigointerno = '$cedula'","");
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
    $this->_view->mesImprimir = $this->_getSanitizedParam("mesImprimir");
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
   $serviciosModel = new Administracion_Model_DbTable_Ecservicios();
		$user = $userModel->getById(Session::getInstance()->get("kt_login_id"));
		$cedula = $user->user_codigointerno;
		$this->_view->user = $userModel->getById(Session::getInstance()->get("kt_login_id"));
		$this->_view->aportes = $aportesModel->getList("codigointerno = '$cedula'","");
		$this->_view->ahorros = $ahorrosModel->getList("codigointerno = '$cedula'","");
		$this->_view->cartera = $carteraModel->getList("codigointerno = '$cedula'","");
   	$this->_view->servicios = $serviciosModel->getList("codigointerno = '$cedula'","");
   $this->_view->mesImprimir = $this->_getSanitizedParam("mesImprimir");
	}

 function convertir_fecha($fecha)
  {
    // Extraer el año y el mes de la fecha proporcionada
    list($anio, $mes) = explode('-', $fecha);

    // Convertir el mes de número a nombre en inglés
    $nombre_mes_ingles = date("F", mktime(0, 0, 0, $mes, 1, $anio));

    // Convertir el nombre del mes al idioma español (puedes adaptar esto a tu idioma preferido)
    $meses = array(
      'January' => 'enero',
      'February' => 'febrero',
      'March' => 'marzo',
      'April' => 'abril',
      'May' => 'mayo',
      'June' => 'junio',
      'July' => 'julio',
      'August' => 'agosto',
      'September' => 'septiembre',
      'October' => 'octubre',
      'November' => 'noviembre',
      'December' => 'diciembre'
    );

    // Obtener el nombre del mes en español
    $nombre_mes_espanol = $meses[$nombre_mes_ingles];

    // Devolver el resultado
    return $anio . ' ' . $nombre_mes_espanol;
  }
}
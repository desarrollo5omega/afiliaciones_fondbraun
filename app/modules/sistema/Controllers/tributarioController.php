<?php 

/**
*
*/

class Sistema_tributarioController extends Sistema_mainController
{
    public function indexAction()
	{

	}

    public function insertSolicitudCertificadoAction(){
        
        if($this->_getSanitizedParam("certificado")==2){
            $this->certificadotributariopdfAction();
        }
        
    }

    public function certificadotributariopdfAction()
    {
        $this->setLayout('blanco');
        $userModel = new Core_Model_DbTable_User();
        $ibasicaModel = new Administracion_Model_DbTable_Ecinformacionbasica();
        $certahorrosModel = new Administracion_Model_DbTable_Certahorros();
        $certcreditosModel = new Administracion_Model_DbTable_Certcreditos();       
        $user = $userModel->getById(Session::getInstance()->get("kt_login_id"));
        $cedula = $user->user_user;
		$this->_view->user = $userModel->getById(Session::getInstance()->get("kt_login_id"));
		$this->_view->ibasica = $ibasicaModel->getList("cedula = '$cedula'","")[0];
        $this->_view->certahorros = $certahorrosModel->getListColumns("ahorros, aportes, fonvivienda, fondoreserva","cedula = '$cedula'","");
        $this->_view->certabonos = $certahorrosModel->getListColumns("bonosolidario, asamblea, bononavideño","cedula = '$cedula'","");
        $this->_view->certcreditos = $certcreditosModel->getList("cedula = '$cedula'","");
        $this->_view->rendipagados = $certahorrosModel->getListColumns("intahorros, intfonvivienda, intbeneficios","cedula = '$cedula'","");
        $this->_view->retenciones = $certahorrosModel->getListColumns("basefonvivienda,retencionahorros, retencionfv, retencionbeneficios","cedula = '$cedula'","");
        $saldosfej = $certcreditosModel->getList("cedula='".$cedula."' AND  linea LIKE '%COMPRA DE VIVIENDA FEJ'", "");
        $saldosfv = $certcreditosModel->getList("cedula='".$cedula."' AND  linea LIKE '%COMPRA DE VIVIENDA FV'", "");

        foreach($saldosfej as $key => $value){
            $varfej = $value->saldo;
        }

        foreach($saldosfv as $key => $value){
            $varfv=$value->saldo;
        }

        $sumsaldos = $varfej + $varfv;

        $this->_view->sumsaldos = $sumsaldos;

        $this->setLayout('blanco');
        $this->getLayout()->setTitle("PDF");
        $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
        $pdf->SetMargins(25,15, 25);
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(true);
        $pdf->SetHeaderMargin(0);
        $pdf->SetFooterMargin(PDF_MARGIN_FOOTER);
        $pdf->AddPage('P', 'A4');
        $pdf->SetFont('helvetica','',8);
        $content = $this->_view->getRoutPHP('modules/sistema/Views/certificados/tributario.php');
        $pdf->writeHTML($content, true, false, true, false, '');
        $pdf->Output($cedula.'.pdf', 'I');
    }
}
<?php

/**

 * Controlador de Firmas que permite la  creacion, edicion  y eliminacion de los firmas del Sistema

 */
 use Mpdf\Mpdf;

class Administracion_firmasController extends Administracion_mainController

{
	public $botonpanel = 23;

	/**

	 * $mainModel  instancia del modelo de  base de datos firmas

	 * @var modeloContenidos

	 */

	public $mainModel;



	/**

	 * $route  url del controlador base

	 * @var string

	 */

	protected $route;



	/**

	 * $pages cantidad de registros a mostrar por pagina]

	 * @var integer

	 */

	protected $pages;



	/**

	 * $namefilter nombre de la variable a la fual se le van a guardar los filtros

	 * @var string

	 */

	protected $namefilter;



	/**

	 * $_csrf_section  nombre de la variable general csrf  que se va a almacenar en la session

	 * @var string

	 */

	protected $_csrf_section = "administracion_firmas";



	/**

	 * $namepages nombre de la pvariable en la cual se va a guardar  el numero de seccion en la paginacion del controlador

	 * @var string

	 */

	protected $namepages;







	/**

	 * Inicializa las variables principales del controlador firmas .

	 *

	 * @return void.

	 */

	public function init()

	{

		$this->mainModel = new Administracion_Model_DbTable_Firmas();
		$this->tiposModel = new Administracion_Model_DbTable_Afiliacion();
		$this->namefilter = "parametersfilterfirmas";
		$this->route = "/administracion/firmas";
		$this->namepages = "pages_firmas";
		$this->namepageactual = "page_actual_firmas";
		$this->_view->route = $this->route;
		if (Session::getInstance()->get($this->namepages)) {
			$this->pages = Session::getInstance()->get($this->namepages);
		} else {
			$this->pages = 20;
		}
		parent::init();
	}

	/**

	 * Recibe la informacion y  muestra un listado de  firmas con sus respectivos filtros.

	 *

	 * @return void.

	 */

	public function indexAction()

	{

		$title = "Administración de firmas";
		$this->getLayout()->setTitle($title);
		$this->_view->titlesection = $title;
		$this->_view->estados_afiliacion = $this->getEstados();
		$this->filters();
		$this->_view->csrf = Session::getInstance()->get('csrf')[$this->_csrf_section];
		$filters = (object)Session::getInstance()->get($this->namefilter);
		$this->_view->filters = $filters;
		$filters = $this->getFilter();
		$i = $this->_getSanitizedParam("i");
		if ($i != "") {
			$filters = $filters . " AND afiliaciones.af_estado = '$i' ";
		}
  
		$order = "firmas.id DESC";
		$list = $this->mainModel->getList3($filters, $order);
		$amount = $this->pages;
		$this->_view->estado = $this->getEstado();
		$this->_view->solicitud = $this->getSolicitud();
		$page = $this->_getSanitizedParam("page");

		if (!$page && Session::getInstance()->get($this->namepageactual)) {
			$page = Session::getInstance()->get($this->namepageactual);
			$start = ($page - 1) * $amount;
		} else if (!$page) {
			$start = 0;
			$page = 1;
			Session::getInstance()->set($this->namepageactual, $page);
		} else {
			Session::getInstance()->set($this->namepageactual, $page);
			$start = ($page - 1) * $amount;
		}
		$this->_view->register_number = count($list);
   		$this->_view->pages = $this->pages;
		$this->_view->totalpages = ceil(count($list) / $amount);
		$this->_view->page = $page;
		$this->_view->lists = $this->mainModel->getListFirmas($filters, $order, $start, $amount);
		$this->_view->csrf_section = $this->_csrf_section;
	}



	/**

	 * Genera la Informacion necesaria para editar o crear un  firma  y muestra su formulario

	 *

	 * @return void.

	 */

	public function manageAction()

	{
		$this->_view->route = $this->route;
		$this->_csrf_section = "manage_firmas_" . date("YmdHis");
		$this->_csrf->generateCode($this->_csrf_section);
		$this->_view->csrf_section = $this->_csrf_section;
		$this->_view->csrf = Session::getInstance()->get('csrf')[$this->_csrf_section];
		$id = $this->_getSanitizedParam("id");
		$_SESSION['id_impresion'] = $id;
		if ($id > 0) {
			$afiliacionesModel = new Administracion_Model_DbTable_Afiliacion();
			$regionalModel = new Administracion_Model_DbTable_Regional();
			$this->_view->regional = $regionalModel->getList("", " nombre ASC ");
			$content = $afiliacionesModel->getById($id);
			if ($content->af_id) {
				$comiteModel = new Administracion_Model_DbTable_Comiteafiliacion();
				$userModel = new Administracion_Model_DbTable_Usuario();
				$gerencia = $this->_view->gerencia = $comiteModel->getList("id_afiliacion='$id' AND comite_aprobacion='1' AND comite_tipo='1'", "id DESC")[0];
				$asistentePresidencia = $this->_view->asistentePresidencia = $comiteModel->getList("id_afiliacion='$id' AND comite_aprobacion='1' AND comite_tipo='2'", "id DESC")[0];
				$presidencia = $this->_view->presidencia = $comiteModel->getList("id_afiliacion='$id' AND comite_aprobacion='1' AND comite_tipo='3'", "id DESC")[0];
			//$general3 = $this->_view->general3 = $comiteModel->getList("id_afiliacion='$id' AND comite_aprobacion='1' AND comite_tipo='4'", "id DESC")[0];

      	$userGerencia = $userModel->getById($gerencia->comite_user_id);
				$userAsistentePresidencia = $userModel->getById($asistentePresidencia->comite_user_id);
				$userPresidencia = $userModel->getById($presidencia->comite_user_id);
				//$userGerencia = $userModel->getById($gerencia->comite_user_id);
				$this->_view->nombreGerencia = $userGerencia->user_names;
				$this->_view->nombreAsistentePresidencia = $userAsistentePresidencia->user_names;
				$this->_view->nombrePresidencia = $userPresidencia->user_names;
				//$this->_view->nombreGerencia = $userGerencia->user_names;
				$afiliacionesGrupofamiliarModel = new Administracion_Model_DbTable_Afiliaciongrupofamiliar();
				$afiliacionesBeneficiario = new Administracion_Model_DbTable_Afiliacionbeneficiario();
				$afiliacionobligacionModel = new Administracion_Model_DbTable_Afiliacionobligacion();
				$this->_view->afiliacionB = $afiliacionesBeneficiario->getList("afiliacion='$id'", "");
				$ciudadModel = new Administracion_Model_DbTable_Ciudad();
				$this->_view->ciudades = $ciudadModel->getList("", " Municipio ASC ");
				$departamentosModel =  new Administracion_Model_DbTable_Departamentos();
				$departamentos = $this->_view->departamentos = $departamentosModel->getList("", "Description ASC");
				$this->_view->afiliacion = $afiliacionesModel->getById($id);
				$this->_view->afiliacionGf = $afiliacionesGrupofamiliarModel->getList("afiliacion='$id'", "");
				$this->_view->content = $this->mainModel->getList("afiliacion='$id'", "")[0];
				$this->_view->afiliacionOb = $afiliacionobligacionModel->getList("af_obligacion_af ='$id'", "");
			}
		} else {

			$this->_view->routeform = $this->route . "/insert";

			$title = "Crear firma";

			$this->getLayout()->setTitle($title);

			$this->_view->titlesection = $title;
		}
	}
	public function manage2Action()

	{

		$this->_view->route = $this->route;

		$this->_csrf_section = "manage_firmas_" . date("YmdHis");

		$this->_csrf->generateCode($this->_csrf_section);

		$this->_view->csrf_section = $this->_csrf_section;

		$this->_view->csrf = Session::getInstance()->get('csrf')[$this->_csrf_section];

		$id = $this->_getSanitizedParam("id");


		if ($id > 0) {
			$afiliacionesModel = new Administracion_Model_DbTable_Afiliacion();
			$regionalModel = new Administracion_Model_DbTable_Regional();
			$this->_view->regional = $regionalModel->getList("", " nombre ASC ");

			$content = $afiliacionesModel->getById($id);



			if ($content->af_id) {




				$comiteModel = new Administracion_Model_DbTable_Comiteafiliacion();

				$userModel = new Administracion_Model_DbTable_Usuario();

				$general = $this->_view->general = $comiteModel->getList("id_afiliacion='$id' AND comite_aprobacion='1' AND comite_tipo='1'", "id DESC")[0];

				$general2 = $this->_view->general2 = $comiteModel->getList("id_afiliacion='$id' AND comite_aprobacion='1' AND comite_tipo='2'", "id DESC")[0];

				$general3 = $this->_view->general3 = $comiteModel->getList("id_afiliacion='$id' AND comite_aprobacion='1' AND comite_tipo='4'", "id DESC")[0];

				$gerencia = $this->_view->gerencia = $comiteModel->getList("id_afiliacion='$id' AND comite_aprobacion='1' AND comite_tipo='3'", "id DESC")[0];

				$userGeneral = $userModel->getById($general->comite_user_id);

				$userGeneral2 = $userModel->getById($general2->comite_user_id);

				$userGeneral3 = $userModel->getById($general3->comite_user_id);

				$userGerencia = $userModel->getById($gerencia->comite_user_id);

				$this->_view->nombreGeneral = $userGeneral->user_names;

				$this->_view->nombreGeneral2 = $userGeneral2->user_names;

				$this->_view->nombreGeneral3 = $userGeneral3->user_names;

				$this->_view->nombreGerencia = $userGerencia->user_names;

				$afiliacionesGrupofamiliarModel = new Administracion_Model_DbTable_Afiliaciongrupofamiliar();
				$afiliacionesBeneficiario = new Administracion_Model_DbTable_Afiliacionbeneficiario();

				$ciudadModel = new Administracion_Model_DbTable_Ciudad();

				$this->_view->ciudades = $ciudadModel->getList("", " Municipio ASC ");
				$departamentosModel =  new Administracion_Model_DbTable_Departamentos();
				$departamentos = $this->_view->departamentos = $departamentosModel->getList("", "Description ASC");

				$this->_view->afiliacion = $afiliacionesModel->getById($id);

				$this->_view->afiliacionGf = $afiliacionesGrupofamiliarModel->getList("afiliacion='$id'", "");
				$this->_view->afiliacionB = $afiliacionesBeneficiario->getList("afiliacion='$id'", "");

				$this->_view->content = $this->mainModel->getList("afiliacion='$id'", "")[0];
			}
		} else {

			$this->_view->routeform = $this->route . "/insert";

			$title = "Crear firma";

			$this->getLayout()->setTitle($title);

			$this->_view->titlesection = $title;
		}
	}

	public function imprimirAction()

	{
 $this->setLayout('blanco');
    // error_reporting(E_ALL);


		$this->_view->route = $this->route;

		$this->_csrf_section = "manage_firmas_" . date("YmdHis");

		$this->_csrf->generateCode($this->_csrf_section);

		$this->_view->csrf_section = $this->_csrf_section;
     $this->_view->imprimir = $this->_getSanitizedParam("imprimir");

		$this->_view->csrf = Session::getInstance()->get('csrf')[$this->_csrf_section];

		$id = $_SESSION['id_impresion'];
  

		if ($id > 0) {

			$afiliacionesModel = new Administracion_Model_DbTable_Afiliacion();

			$content = $afiliacionesModel->getById($id);
			if ($content->af_id) {

        $comiteModel = new Administracion_Model_DbTable_Comiteafiliacion();
				$userModel = new Administracion_Model_DbTable_Usuario();
				$gerencia = $this->_view->gerencia = $comiteModel->getList("id_afiliacion='$id' AND comite_aprobacion='1' AND comite_tipo='1'", "id DESC")[0];
				$asistentePresidencia = $this->_view->asistentePresidencia = $comiteModel->getList("id_afiliacion='$id' AND comite_aprobacion='1' AND comite_tipo='2'", "id DESC")[0];
				$presidencia = $this->_view->presidencia = $comiteModel->getList("id_afiliacion='$id' AND comite_aprobacion='1' AND comite_tipo='3'", "id DESC")[0];
			//$general3 = $this->_view->general3 = $comiteModel->getList("id_afiliacion='$id' AND comite_aprobacion='1' AND comite_tipo='4'", "id DESC")[0];

      	$userGerencia = $userModel->getById($gerencia->comite_user_id);
				$userAsistentePresidencia = $userModel->getById($asistentePresidencia->comite_user_id);
				$userPresidencia = $userModel->getById($presidencia->comite_user_id);
				//$userGerencia = $userModel->getById($gerencia->comite_user_id);
				$this->_view->nombreGerencia = $userGerencia->user_names;
				$this->_view->nombreAsistentePresidencia = $userAsistentePresidencia->user_names;
				$this->_view->nombrePresidencia = $userPresidencia->user_names;
				//$this->_view->nombreGerencia = $userGerencia->user_names;
				$afiliacionesGrupofamiliarModel = new Administracion_Model_DbTable_Afiliaciongrupofamiliar();
				$afiliacionesBeneficiario = new Administracion_Model_DbTable_Afiliacionbeneficiario();
				$this->_view->afiliacionB = $afiliacionesBeneficiario->getList("afiliacion='$id'", "");
				$ciudadModel = new Administracion_Model_DbTable_Ciudad();
				$this->_view->ciudades = $ciudadModel->getList("", " Municipio ASC ");
				$departamentosModel =  new Administracion_Model_DbTable_Departamentos();
				$departamentos = $this->_view->departamentos = $departamentosModel->getList("", "Description ASC");
				$this->_view->afiliacion = $afiliacionesModel->getById($id);
				$this->_view->afiliacionGf = $afiliacionesGrupofamiliarModel->getList("afiliacion='$id'", "");
				$this->_view->content = $this->mainModel->getList("afiliacion='$id'", "")[0];
			}
		} else {

			$this->_view->routeform = $this->route . "/insert";

			$title = "Crear firma";

			$this->getLayout()->setTitle($title);

			$this->_view->titlesection = $title;
		}
	}


	public function impresionAction()

	{
 
 
$this->setLayout('blanco');
   // error_reporting(E_ALL);
   
   ini_set("memory_limit", "-1");
		ini_set('max_execution_time', 30000);

		$this->_view->route = $this->route;

		$this->_csrf_section = "manage_firmas_" . date("YmdHis");

		$this->_csrf->generateCode($this->_csrf_section);

		$this->_view->csrf_section = $this->_csrf_section;

		$this->_view->csrf = Session::getInstance()->get('csrf')[$this->_csrf_section];

		$id = $_SESSION['id_impresion'];

   

		if ($id > 0) {
      


			$afiliacionesModel = new Administracion_Model_DbTable_Afiliacion();

			$content = $afiliacionesModel->getById($id);
      //print_r(	$content);
     // exit();

			if ($content->af_id) {

				$comiteModel = new Administracion_Model_DbTable_Comiteafiliacion();
				$userModel = new Administracion_Model_DbTable_Usuario();
				$gerencia = $this->_view->gerencia = $comiteModel->getList("id_afiliacion='$id' AND comite_aprobacion='1' AND comite_tipo='1'", "id DESC")[0];
				$asistentePresidencia = $this->_view->asistentePresidencia = $comiteModel->getList("id_afiliacion='$id' AND comite_aprobacion='1' AND comite_tipo='2'", "id DESC")[0];
				$presidencia = $this->_view->presidencia = $comiteModel->getList("id_afiliacion='$id' AND comite_aprobacion='1' AND comite_tipo='3'", "id DESC")[0];
			//$general3 = $this->_view->general3 = $comiteModel->getList("id_afiliacion='$id' AND comite_aprobacion='1' AND comite_tipo='4'", "id DESC")[0];

      	$userGerencia = $userModel->getById($gerencia->comite_user_id);
				$userAsistentePresidencia = $userModel->getById($asistentePresidencia->comite_user_id);
				$userPresidencia = $userModel->getById($presidencia->comite_user_id);
				//$userGerencia = $userModel->getById($gerencia->comite_user_id);
				$this->_view->nombreGerencia = $userGerencia->user_names;
				$this->_view->nombreAsistentePresidencia = $userAsistentePresidencia->user_names;
				$this->_view->nombrePresidencia = $userPresidencia->user_names;
				//$this->_view->nombreGerencia = $userGerencia->user_names;
				$afiliacionesGrupofamiliarModel = new Administracion_Model_DbTable_Afiliaciongrupofamiliar();
				$afiliacionesBeneficiario = new Administracion_Model_DbTable_Afiliacionbeneficiario();
				$this->_view->afiliacionB = $afiliacionesBeneficiario->getList("afiliacion='$id'", "");
				$ciudadModel = new Administracion_Model_DbTable_Ciudad();
				$this->_view->ciudades = $ciudadModel->getList("", " Municipio ASC ");
				$departamentosModel =  new Administracion_Model_DbTable_Departamentos();
				$departamentos = $this->_view->departamentos = $departamentosModel->getList("", "Description ASC");
				$this->_view->afiliacion = $afiliacionesModel->getById($id);
				$this->_view->afiliacionGf = $afiliacionesGrupofamiliarModel->getList("afiliacion='$id'", "");
				$this->_view->content = $this->mainModel->getList("afiliacion='$id'", "")[0];
   
        
			}
		} else {

			$this->_view->routeform = $this->route . "/insert";

			$title = "Crear firma";

			$this->getLayout()->setTitle($title);

			$this->_view->titlesection = $title;
		}



		$this->getLayout()->setTitle("PDF");
   
   /*$mpdf = new \Mpdf\Mpdf();
   	$content = $this->_view->getRoutPHP('modules/administracion/Views/firmas/imprimir.php');

    // Escribe algo de HTML básico para el PDF
$mpdf->WriteHTML($content);

// Cierra y genera el archivo PDF
$mpdf->Output('afiliacion'.$afiliacion->af_num_documento.'.pdf', 'I');*/

		$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

		$pdf->SetMargins(PDF_MARGIN_LEFT, 10, PDF_MARGIN_RIGHT);
  // Habilita el subsetting de fuentes para reducir el tamaño del archivo PDF
  $pdf->setFontSubsetting(true);

		$pdf->setPrintHeader(false);
   $pdf->SetCompression(true);


		$pdf->setPrintFooter(false);

		$pdf->SetHeaderMargin(0);

		$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);

		$pdf->AddPage('P', 'A4');

		$pdf->SetFont('helvetica', '', 8);
   $pdf->SetTitle('Resumen afiliación');

		$content = $this->_view->getRoutPHP('modules/administracion/Views/firmas/imprimir.php');
   
 
		$pdf->writeHTML($content, true, false, false, false, '');
    

		$pdf->Output('afiliacion'.$afiliacion->af_num_documento.'.pdf', 'I');
   
   
	}

	/**

	 * Inserta la informacion de un firma  y redirecciona al listado de firmas.

	 *

	 * @return void.

	 */

public function pruebaAction()
	{

    // Crea una instancia de mPDF
    
  $mpdf = new \Mpdf\Mpdf();

    // Escribe algo de HTML básico para el PDF
$mpdf->WriteHTML('<h1>Hola Mundo!</h1><p>Esto es un PDF generado con mPDF.</p>');

// Cierra y genera el archivo PDF
$mpdf->Output('mi_archivo.pdf', 'I');
}
	public function insertAction()
	{

		$this->setLayout('blanco');

		$csrf = $this->_getSanitizedParam("csrf");

		if (Session::getInstance()->get('csrf')[$this->_getSanitizedParam("csrf_section")] == $csrf) {

			$data = $this->getData();

			$id = $this->mainModel->insert($data);



			$data['id'] = $id;

			$data['log_log'] = print_r($data, true);

			$data['log_tipo'] = 'CREAR FIRMA';

			$logModel = new Administracion_Model_DbTable_Log();

			$logModel->insert($data);
		}

		header('Location: ' . $this->route . '' . '');
	}



	/**

	 * Recibe un identificador  y Actualiza la informacion de un firma  y redirecciona al listado de firmas.

	 *

	 * @return void.

	 */

	public function updateAction()
	{

		$this->setLayout('blanco');
		$a = $_POST['familia'];
		$id = $this->_getSanitizedParam("id");
		$afiliacionesModel = new Administracion_Model_DbTable_Afiliacion();
		$afiliacionesGrupofamiliarModel = new Administracion_Model_DbTable_Afiliaciongrupofamiliar();
		$data = $this->getDataAfiliaciones();
		$afiliaciones = $afiliacionesModel->getById($id);
		$uploadDocument =  new Core_Model_Upload_Document();
		if ($_FILES['archivo_cedula']['name'] != '') {
			$data['archivo_cedula'] = $uploadDocument->upload("archivo_cedula");
		} else {
			$data['archivo_cedula'] = $afiliaciones->archivo_cedula;
		}
		if ($_FILES['archivo_desprendible']['name'] != '') {
			$data['archivo_desprendible'] = $uploadDocument->upload("archivo_desprendible");
		} else {
			$data['archivo_desprendible'] = $afiliaciones->archivo_desprendible;
		}
		if ($_FILES['archivo_contrato']['name'] != '') {
			$data['archivo_contrato'] = $uploadDocument->upload("archivo_contrato");
		} else {
			$data['archivo_contrato'] = $afiliaciones->archivo_contrato;
		}
		$afiliacionesModel->update($data, $id);

		$data2 = array();
		//print_r($a);
		foreach ($a as $key => $value) {

			$data2['afiliacion'] = $id;
			$data2["nombres_familia"] = $value["nombres_familia"];
			$data2['apellidos_familia'] = $value["apellidos_familia"];
			$data2['fecha_nacimiento_familia'] = $value["fecha_nacimiento_familia"];
			$data2['lugar_nacimiento_familia'] = $value["lugar_nacimiento_familia"];
			$data2['documento_familia'] = $value["documento_familia"];
			$data2['tipo_identificacion_familia'] = $value["tipo_identificacion_familia"];
			$data2['parentesco_familia'] = $value["parentesco_familia"];
			$data2['devolucion_fallecimiento'] = $value["devolucion_fallecimiento"];
			if ($data2["nombres_familia"] != "") {
				$afiliacionesGrupofamiliarModel->update($data2, $key);
			}
		}

		$data['id'] = $id;
		$data['log_log'] = print_r($data, true);
		$data['log_tipo'] = 'ACTUALIZAR AFILIACION';
		$logModel = new Administracion_Model_DbTable_Log();
		$logModel->insert($data);
		//header('Location: ' . $this->route . '/manage2?id='.$id.' ' . '');

	}



	/**

	 * Recibe un identificador  y elimina un firma  y redirecciona al listado de firmas.

	 *

	 * @return void.

	 */

	public function deleteAction()

	{

		$this->setLayout('blanco');

		$csrf = $this->_getSanitizedParam("csrf");

		if (Session::getInstance()->get('csrf')[$this->_csrf_section] == $csrf) {

			$id =  $this->_getSanitizedParam("id");

			if (isset($id) && $id > 0) {

				$content = $this->mainModel->getById($id);

				if (isset($content)) {

					$afiliacionesModel = new Administracion_Model_DbTable_Afiliacion();

					$afiliacionesGrupofamiliarModel = new Administracion_Model_DbTable_Afiliaciongrupofamiliar();

					$this->mainModel->deleteRegister($id);
					$data = (array)$content;

					$afiliacionesModel->deleteRegister($content->afiliacion);

					$afiliacionesGrupofamiliarModel->deleteAfiliacion($content->afiliacion);

					$data['log_log'] = print_r($data, true);

					$data['log_tipo'] = 'BORRAR FIRMA';

					$logModel = new Administracion_Model_DbTable_Log();

					$logModel->insert($data);
				}
			}
		}

		header('Location: ' . $this->route . '' . '');
	}





	/**

	 * Recibe la informacion del formulario y la retorna en forma de array para la edicion y creacion de Firmas.

	 *

	 * @return array con toda la informacion recibida del formulario.

	 */

	private function getData()

	{

		$data = array();

		if ($this->_getSanitizedParam("afiliacion") == '') {

			$data['afiliacion'] = '0';
		} else {

			$data['afiliacion'] = $this->_getSanitizedParam("afiliacion");
		}

		$data['fecha_firma'] = $this->_getSanitizedParam("fecha_firma");

		$data['ip'] = $this->_getSanitizedParam("ip");

		$data['firma'] = $this->_getSanitizedParam("firma");

		$data['font'] = $this->_getSanitizedParam("font");

		$data['tipo_solicitud'] = $this->_getSanitizedParam("tipo_solicitud");

		return $data;
	}
	private function getDataAfiliaciones()
	{
		$data = array();
		$data['nombres'] = $this->_getSanitizedParam("nombres");
		$data['apellidos'] = $this->_getSanitizedParam("apellidos");
		$data['fecha_nacimiento'] = $this->_getSanitizedParam("fecha_nacimiento");
		if ($this->_getSanitizedParam("lugar_nacimiento") == '') {
			$data['lugar_nacimiento'] = '0';
		} else {
			$data['lugar_nacimiento'] = $this->_getSanitizedParam("lugar_nacimiento");
		}
		$data['nacionalidad'] = $this->_getSanitizedParam("nacionalidad");
		if ($this->_getSanitizedParam("residencia_ciudad") == '') {
			$data['residencia_ciudad'] = '0';
		} else {
			$data['residencia_ciudad'] = $this->_getSanitizedParam("residencia_ciudad");
		}
		if ($this->_getSanitizedParam("depto") == '') {
			$data['depto'] = '0';
		} else {
			$data['depto'] = $this->_getSanitizedParam("depto");
		}
		$data['telefono_personal'] = $this->_getSanitizedParam("telefono_personal");
		if ($this->_getSanitizedParam("numero_hijos") == '') {
			$data['numero_hijos'] = '0';
		} else {
			$data['numero_hijos'] = $this->_getSanitizedParam("numero_hijos");
		}
		$data['cooperativismo'] = $this->_getSanitizedParam("cooperativismo");
		$data['documento'] = $this->_getSanitizedParam("documento");
		$data['tipo_identificacion'] = $this->_getSanitizedParam("tipo_identificacion");
		$data['genero'] = $this->_getSanitizedParam("genero");
		$data['estado_civil'] = $this->_getSanitizedParam("estado_civil");
		if ($this->_getSanitizedParam("personas_cargo") == '') {
			$data['personas_cargo'] = '0';
		} else {
			$data['personas_cargo'] = $this->_getSanitizedParam("personas_cargo");
		}
		$data['direccion_residencia'] = $this->_getSanitizedParam("direccion_residencia");
		$data['barrio'] = $this->_getSanitizedParam("barrio");
		if ($this->_getSanitizedParam("ciudad") == '') {
			$data['ciudad'] = '0';
		} else {
			$data['ciudad'] = $this->_getSanitizedParam("ciudad");
		}
		$data['celular'] = $this->_getSanitizedParam("celular");
		if ($this->_getSanitizedParam("estrato") == '') {
			$data['estrato'] = '0';
		} else {
			$data['estrato'] = $this->_getSanitizedParam("estrato");
		}
		$data['nivel_estudios'] = $this->_getSanitizedParam("nivel_estudios");
		$data['correo'] = $this->_getSanitizedParam("correo");
		$data['empresa'] = $this->_getSanitizedParam("empresa");
		$data['profesion'] = $this->_getSanitizedParam("profesion");
		$data['tipo_vinculacion'] = $this->_getSanitizedParam("tipo_vinculacion");
		$data['subdireccion_trabajo'] = $this->_getSanitizedParam("subdireccion_trabajo");
		$data['fecha_ingreso'] = $this->_getSanitizedParam("fecha_ingreso");
		$data['cargo'] = $this->_getSanitizedParam("cargo");
		$data['telefono'] = $this->_getSanitizedParam("telefono");
		if ($this->_getSanitizedParam("porcentaje_aporteahorro") == '') {
			$data['porcentaje_aporteahorro'] = '0';
		} else {
			$data['porcentaje_aporteahorro'] = $this->_getSanitizedParam("porcentaje_aporteahorro");
		}
		$data['cuenta_nomina'] = $this->_getSanitizedParam("cuenta_nomina");
		$data['banco'] = $this->_getSanitizedParam("banco");
		$data['declara_renta'] = $this->_getSanitizedParam("declara_renta");
		$data['tipo_cuenta'] = $this->_getSanitizedParam("tipo_cuenta");
		if ($this->_getSanitizedParam("total_activos") == '') {
			$data['total_activos'] = '0';
		} else {
			$data['total_activos'] =  str_replace(".", "", $this->_getSanitizedParam("total_activos"));
		}
		if ($this->_getSanitizedParam("suma_aporte") == '') {
			$data['suma_aporte'] = '0';
		} else {
			$data['suma_aporte'] =  str_replace(".", "", $this->_getSanitizedParam("suma_aporte"));
		}
		if ($this->_getSanitizedParam("total_pasivos") == '') {
			$data['total_pasivos'] = '0';
		} else {
			$data['total_pasivos'] = str_replace(".", "", $this->_getSanitizedParam("total_pasivos"));
		}
		if ($this->_getSanitizedParam("total_patrimonio") == '') {
			$data['total_patrimonio'] = '0';
		} else {
			$data['total_patrimonio'] = str_replace(".", "", $this->_getSanitizedParam("total_patrimonio"));
		}
		if ($this->_getSanitizedParam("egresos_mensuales") == '') {
			$data['egresos_mensuales'] = '0';
		} else {
			$data['egresos_mensuales'] = str_replace(".", "", $this->_getSanitizedParam("egresos_mensuales"));
		}
		if ($this->_getSanitizedParam("ingresos_mensuales") == '') {
			$data['ingresos_mensuales'] = '0';
		} else {
			$data['ingresos_mensuales'] = str_replace(".", "", $this->_getSanitizedParam("ingresos_mensuales"));
		}
		if ($this->_getSanitizedParam("saldo_hipoteca") == '') {
			$data['saldo_hipoteca'] = '0';
		} else {
			$data['saldo_hipoteca'] = str_replace(".", "", $this->_getSanitizedParam("saldo_hipoteca"));
		}
		if ($this->_getSanitizedParam("saldo_prenda") == '') {
			$data['saldo_prenda'] = '0';
		} else {
			$data['saldo_prenda'] = str_replace(".", "", $this->_getSanitizedParam("saldo_prenda"));
		}
		if ($this->_getSanitizedParam("sueldo_pension") == '') {
			$data['salud_pension'] = '0';
		} else {
			$data['salud_pension'] = str_replace(".", "", $this->_getSanitizedParam("sueldo_pension"));
		}
		if ($this->_getSanitizedParam("honorarios") == '') {
			$data['honorarios'] = '0';
		} else {
			$data['honorarios'] = str_replace(".", "", $this->_getSanitizedParam("honorarios"));
		}
		if ($this->_getSanitizedParam("otros_ingresos") == '') {
			$data['otros_ingresos'] = '0';
		} else {
			$data['otros_ingresos'] = str_replace(".", "", $this->_getSanitizedParam("otros_ingresos"));
		}
		if ($this->_getSanitizedParam("inmuebles") == '') {
			$data['inmuebles'] = '0';
		} else {
			$data['inmuebles'] = str_replace(".", "", $this->_getSanitizedParam("inmuebles"));
		}
		if ($this->_getSanitizedParam("vehiculos") == '') {
			$data['vehiculos'] = '0';
		} else {
			$data['vehiculos'] = str_replace(".", "", $this->_getSanitizedParam("vehiculos"));
		}
		if ($this->_getSanitizedParam("otros_activos") == '') {
			$data['otros_activos'] = '0';
		} else {
			$data['otros_activos'] = str_replace(".", "", $this->_getSanitizedParam("otros_activos"));
		}
		$data['tipo_vivienda'] = $this->_getSanitizedParam("tipo_vivienda");
		if ($this->_getSanitizedParam("vivienda_valor_comercial") == '') {
			$data['vivienda_valor_comercial'] = '0';
		} else {
			$data['vivienda_valor_comercial'] = str_replace(".", "", $this->_getSanitizedParam("vivienda_valor_comercial"));
		}
		$data['vivienda_afavor'] = $this->_getSanitizedParam("vivienda_afavor");
		$data['posee_vehiculo'] = $this->_getSanitizedParam("posee_vehiculo");
		$data['hipoteca'] = $this->_getSanitizedParam("hipoteca");
		$data['vehiculo_marca'] = $this->_getSanitizedParam("vehiculo_marca");
		$data['vehiculo_modelo'] = $this->_getSanitizedParam("vehiculo_modelo");
		$data['vehiculo_placa'] = $this->_getSanitizedParam("vehiculo_placa");
		$data['vehiculo_tipo'] = $this->_getSanitizedParam("vehiculo_tipo");
		$data['prenda'] = $this->_getSanitizedParam("prenda");
		$data['prenda_afavor'] = $this->_getSanitizedParam("prenda_afavor");
		if ($this->_getSanitizedParam("prenda_valor_comercial") == '') {
			$data['prenda_valor_comercial'] = '0';
		} else {
			$data['prenda_valor_comercial'] = str_replace(".", "", $this->_getSanitizedParam("prenda_valor_comercial"));
		}
		$data['descripcion_otros_ingresos'] = $this->_getSanitizedParam("descripcion_otros_ingresos");
		$data['poder_publico'] = $this->_getSanitizedParam("poder_publico");
		$data['recursos_publicos'] = $this->_getSanitizedParam("recursos_publicos");
		$data['reconocimiento_publico'] = $this->_getSanitizedParam("reconocimiento_publico");
		$data['asociado_referencias_personal'] = $this->_getSanitizedParam("asociado_referencias_personal");
		$data['asociado_referencias_familiares'] = $this->_getSanitizedParam("asociado_referencias_familiares");
		$data['familiares'] = $this->_getSanitizedParam("familiares");
		$data['operaciones_moneda_extranjera'] = $this->_getSanitizedParam("operaciones_moneda_extranjera");
		$data['cuentas_moneda_extranjera'] = $this->_getSanitizedParam("cuentas_moneda_extranjera");
		$data['banco_pep'] = $this->_getSanitizedParam("banco_pep");
		$data['cuenta_pep'] = $this->_getSanitizedParam("cuenta_pep");
		$data['moneda'] = $this->_getSanitizedParam("moneda");
		$data['ciudad_pep'] = $this->_getSanitizedParam("ciudad_pep");
		$data['pais_pep'] = $this->_getSanitizedParam("pais_pep");
		$data['nombres_referencias_familiares'] = $this->_getSanitizedParam("nombres_referencias_familiares");
		$data['apellidos_referencias_familiares'] = $this->_getSanitizedParam("apellidos_referencias_familiares");
		$data['celular_referencias_familiares'] = $this->_getSanitizedParam("celular_referencias_familiares");
		$data['parentesco_referencias_familiares'] = $this->_getSanitizedParam("parentesco_referencias_familiares");
		$data['nombres_referencias_personales'] = $this->_getSanitizedParam("nombres_referencias_personales");
		$data['apellidos_referencias_personales'] = $this->_getSanitizedParam("apellidos_referencias_personales");
		$data['celular_referencias_personales'] = $this->_getSanitizedParam("celular_referencias_personales");
		$data['parentesco_referencias_personales'] = $this->_getSanitizedParam("parentesco_referencias_personales");
		$data['fecha_solicitud'] = $this->_getSanitizedParam("fecha_solicitud");
		$data['autorizacion_nombres'] = $this->_getSanitizedParam("autorizacion_nombres");
		$data['autorizacion_cedula'] = $this->_getSanitizedParam("autorizacion_cedula");
		$data['autorizacion_expedicion'] = $this->_getSanitizedParam("autorizacion_expedicion");
		$data['fecha_expedicion'] = $this->_getSanitizedParam("fecha_expedicion");
		$data['archivo_cedula'] = $this->_getSanitizedParam("archivo_cedula");
		$data['archivo_desprendible'] = $this->_getSanitizedParam("archivo_desprendible");
		$data['archivo_contrato'] = $this->_getSanitizedParam("archivo_contrato");
		$data['validacion'] = $this->_getSanitizedParam("validacion");
		$data['fecha_validacion'] = $this->_getSanitizedParam("fecha_validacion");
		$data['tipo_solicitud'] = $this->_getSanitizedParam("tipo_solicitud");
		$data['actividad_econimica'] = $this->_getSanitizedParam("actividad_econimica");
		$data['tipo_contrato'] = $this->_getSanitizedParam("tipo_contrato");
		$data['autorizo_correo'] = $this->_getSanitizedParam("autorizo_correo");
		$data['autorizo_celular'] = $this->_getSanitizedParam("autorizo_celular");
		$data['plan_exequial'] = $this->_getSanitizedParam("plan_exequial");
		$data['seguro_vida'] = $this->_getSanitizedParam("seguro_vida");
		$data['familiares_vinculados'] = $this->_getSanitizedParam("familiares_vinculados");
		$data['envio_correspondencia'] = $this->_getSanitizedParam("envio_correspondencia");
		return $data;
	}
	private function getDataGrupofamiliar($id)
	{
		$data = array();

		$data['afiliacion'] = $id;

		$data['nombres_familia'] = $this->_getSanitizedParam("nombres_familia");
		$data['apellidos_familia'] = $this->_getSanitizedParam("apellidos_familia");
		$data['fecha_nacimiento_familia'] = $this->_getSanitizedParam("fecha_nacimiento_familia");
		$data['lugar_nacimiento_familia'] = $this->_getSanitizedParam("lugar_nacimiento_familia");
		$data['documento_familia'] = $this->_getSanitizedParam("documento_familia");
		$data['tipo_identificacion_familia'] = $this->_getSanitizedParam("tipo_identificacion_familia");
		$data['parentesco_familia'] = $this->_getSanitizedParam("parentesco_familia");
		if ($this->_getSanitizedParam("devolucion_fallecimiento") == '') {
			$data['devolucion_fallecimiento'] = '0';
		} else {
			$data['devolucion_fallecimiento'] = $this->_getSanitizedParam("devolucion_fallecimiento");
		}
		return $data;
	}

	/**

	 * Genera la consulta con los filtros de este controlador.

	 *

	 * @return array cadena con los filtros que se van a asignar a la base de datos

	 */

	protected function getFilter()

	{

		$filtros = " 1 = 1";

		if (Session::getInstance()->get($this->namefilter) != "") {

			$filters = (object)Session::getInstance()->get($this->namefilter);

			if ($filters->afiliacion != '') {

				$filtros = $filtros . " AND firmas.afiliacion LIKE '%" . $filters->afiliacion . "%'";
			}

			if ($filters->fecha_firma != '') {

				$filtros = $filtros . " AND firmas.fecha_firma LIKE '%" . $filters->fecha_firma . "%'";
			}

			if ($filters->ip != '') {

				$filtros = $filtros . " AND firmas.ip LIKE '%" . $filters->ip . "%'";
			}

			if ($filters->firma != '') {

				$filtros = $filtros . " AND firmas.firma LIKE '%" . $filters->firma . "%'";
			}

			if ($filters->font != '') {

				$filtros = $filtros . " AND firmas.font LIKE '%" . $filters->font . "%'";
			}

			if ($filters->estado != '') {

				$filtros = $filtros . " AND firmas.validacion = " . $filters->estado . "";
			}

			if ($filters->tipo_solicitud != '') {

				$filtros = $filtros . " AND afiliaciones.af_tipo_solicitud LIKE '%" . $filters->tipo_solicitud . "%'";
			}
			if ($filters->cedula != '') {

				$filtros = $filtros . " AND afiliaciones.af_num_documento LIKE '%" . $filters->cedula . "%'";
			}
		}
   //print_r($filtros);

		return $filtros;
	}

	function enviarageneralAction()
	{



		$afiliacionModel = new Administracion_Model_DbTable_Afiliacion();

		$firmaModel = new Administracion_Model_DbTable_Firmas();

		$id = $this->_getSanitizedParam("id");

		$firmas = $firmaModel->getList("afiliacion='$id'", "id DESC")[0];

		$this->_view->id = $id;

		$this->_view->numero = $numero = str_pad($id, 6, "0", STR_PAD_LEFT);



		$emailModel = new Core_Model_Mail();

		$asunto = " Solicitud aprobación afiliacion" . $numero . "";

		$content = "<br>Gerencia, la solicitud de afiliación WEB" . $numero . " requiere de su validación: ";





		$hash = md5("omega" . $id);



		$userModel = new Administracion_Model_DbTable_Usuario();
		$regionalModel = new Administracion_Model_DbTable_Regional();
		$afiliacion = $afiliacionModel->getById($id);
		$regional = $regionalModel->getById($afiliacion->sede_laboral);
		$aprobadores = $userModel->getById($regional->asesor);

		//$aprobadores = $userModel->getList(" user_level='12' ", "");




		$email = $aprobadores->user_email;


		$user_id = $aprobadores->user_id;

		$codificado = base64_encode($user_id);

		$codificado = str_replace("=", "_", $codificado);

		//envio

		$content1 = $content . "<br><br><br>Por favor ingrese al siguiente enlace y valide su solicitud: <a href='https://vinculacion.fonkoba.com/page/general/index?id=" . $id . "&e=" . $hash . "&f=" . $firmas->id . "&i=" . $codificado . "'><button type='button' class='btn btn-primary' style='background:#0084C9; color:#FFFFFF; padding:5px 10px;'>Ingresar</button></a><br><br>
			Fondebraun.";



		$emailModel->getMail()->ClearAllRecipients();

		$emailModel->getMail()->setFrom("notificaciones@fonkoba.com.co", "Notificaciones Sistema de afiliaciones");

		$emailModel->getMail()->addBCC("Proyectos@omegawebsystems.com");
		//$emailModel->getMail()->addAddress("desarrollo5@omegawebsystems.com");
		$emailModel->getMail()->addAddress("" . $email);



		$emailModel->getMail()->Subject = $asunto;

		$emailModel->getMail()->msgHTML($content1);

		$emailModel->getMail()->AltBody = $content;

		if ($emailModel->sed()) {
			$afiliacionesModel = new Administracion_Model_DbTable_Afiliacion();
			$afiliacionesModel->editField($id, "enviado_comercial", 1);
			$logModel = new Administracion_Model_DbTable_Logestado();
			$datalog["solicitud"] = $id;
			$datalog["estado"] = 10;
			$datalog["usuario"] = $_SESSION["kt_login_name"];
			$datalog["fecha"] = date("Y-m-d h:i:s");
			$datalog["observacion"] = "";
			$logModel->insert($datalog);
		}

		header("Location:/administracion/firmas/generalenviado/");
	}




	function enviarageneral2Action()
	{

		$afiliacionModel = new Administracion_Model_DbTable_Afiliacion();

		$firmaModel = new Administracion_Model_DbTable_Firmas();

		$id = $this->_getSanitizedParam("id");

		$firmas = $firmaModel->getList("afiliacion='$id'", "id DESC")[0];

		$this->_view->id = $id;

		$this->_view->numero = $numero = str_pad($id, 6, "0", STR_PAD_LEFT);



		$emailModel = new Core_Model_Mail();

		$asunto = " Solicitud aprobación afiliación " . $numero . "";

		$content = "<br>Presidencia, la solicitud de afiliación WEB" . $numero . " requiere de su validación: ";


		$hash = md5("omega" . $id);

		$userModel = new Administracion_Model_DbTable_Usuario();
		//Tener en cuenta el usuario de aprobaciones => 
		$aprobadores = $userModel->getList(" user_level='14' ", "");

		foreach ($aprobadores as $key => $value) {

			$email = $value->user_email;

			$user_id = $value->user_id;

			$codificado = base64_encode($user_id);

			$codificado = str_replace("=", "_", $codificado);

			//envio

			$content1 = $content . "<br><br><br>Por favor ingrese al siguiente enlace y valide su solicitud 
			<a href='https://fondebraun.com/page/general2/index?id=" . $id . "&e=" . $hash . "&f=" . $firmas->id . "&i=" . $codificado . "'>
			<button type='button' class='btn btn-primary' style='background:#0084C9; color:#FFFFFF; padding:5px 10px;'>Ingresar</button></a><br><br>
			FondeBraun.";



			$emailModel->getMail()->ClearAllRecipients();

			$emailModel->getMail()->setFrom("gerencia@fondebraun.com", "Notificaciones Sistema de afiliaciones FondeBraun");

			$emailModel->getMail()->addBCC("desarrollo5@omegawebsystems.com");

			$emailModel->getMail()->addAddress("" . $email);



			$emailModel->getMail()->Subject = $asunto;

			$emailModel->getMail()->msgHTML($content1);

			$emailModel->getMail()->AltBody = $content;

			$emailModel->sed();

			//envio

		}



		header("Location:/administracion/firmas/general2enviado/");
	}

	function enviaragerenciaAction()
	{

		$afiliacionModel = new Administracion_Model_DbTable_Afiliacion();
		$firmaModel = new Administracion_Model_DbTable_Firmas();
		$id = $this->_getSanitizedParam("id");
		$firmas = $firmaModel->getList("afiliacion='$id'", "id DESC")[0];
		$this->_view->id = $id;
		$this->_view->numero = $numero = str_pad($id, 6, "0", STR_PAD_LEFT);

		$emailModel = new Core_Model_Mail();
		$asunto = " Solicitud aprobación afiliacion" . $numero . "";
		$content = "<br>Gerencia, la solicitud de afiliación WEB" . $numero . " requiere de su aprobación: ";

		$hash = md5("omega" . $id);
		$userModel = new Administracion_Model_DbTable_Usuario();
		$aprobadores = $userModel->getList(" user_level='8' ", "");
		foreach ($aprobadores as $key => $value) {
			$email = $value->user_email;
			$user_id = $value->user_id;
			$codificado = base64_encode($user_id);
			$codificado = str_replace("=", "_", $codificado);

			//envio

			$content1 = $content . "<br><br><br>Por favor ingrese al siguiente enlace y valide su solicitud <a href='https://fondebraun.com/page/gerenciaafiliaciones/index?id=" . $id . "&e=" . $hash . "&f=" . $firmas->id . "&i=" . $codificado . "'><button type='button' class='btn btn-primary' style='background:#0084C9; color:#FFFFFF; padding:5px 10px;'>Ingresar</button></a><br><br>
			Fondebraun.";

			$emailModel->getMail()->ClearAllRecipients();
			$emailModel->getMail()->setFrom("notificaciones@fondebraun.com.co", "Notificaciones Fondebraun");
			$emailModel->getMail()->addBCC("desarrollo5@omegawebsystems.com");
			$emailModel->getMail()->addAddress("" . $email);
			$emailModel->getMail()->Subject = $asunto;
			$emailModel->getMail()->msgHTML($content1);
			$emailModel->getMail()->AltBody = $content;
			$emailModel->sed();
		}
		//$afiliacionModel->editField($id, 'af_estado',1);
		header("Location:/administracion/firmas/gerenciaenviado/");
	}

	function enviarageneral3Action()
	{
		$afiliacionModel = new Administracion_Model_DbTable_Afiliacion();

		$firmaModel = new Administracion_Model_DbTable_Firmas();

		$id = $this->_getSanitizedParam("id");

		$firmas = $firmaModel->getList("afiliacion='$id'", "id DESC")[0];

		$this->_view->id = $id;

		$this->_view->numero = $numero = str_pad($id, 6, "0", STR_PAD_LEFT);


		$emailModel = new Core_Model_Mail();

		$asunto = " Solicitud aprobación afiliacion " . $numero . "";

		$content = "<br>Asistencia de presidencia, la solicitud de afiliación WEB" . $numero . " requiere de su validación: ";

		$hash = md5("omega" . $id);

		$userModel = new Administracion_Model_DbTable_Usuario();

		$aprobadores = $userModel->getList(" user_level='12' ", "");
  

		foreach ($aprobadores as $key => $value) {

			$email = $value->user_email;

			$user_id = $value->user_id;

			$codificado = base64_encode($user_id);

			$codificado = str_replace("=", "_", $codificado);

			$content1 = $content . "<br><br><br><span>Por favor ingrese al siguiente enlace y valide su solicitud </span>
			<a href='https://fondebraun.com/page/general3/index?id=" . $id . "&e=" . $hash . "&f=" . $firmas->afiliacion  . "&i=" . $codificado . "'>
			    <button type='button' class='btn btn-primary' style='background:#0084C9; color:#FFFFFF; padding:5px 10px;'>Ingresar</button>
			</a><br><br>
			<span>Fondebraun.</span>";

			$emailModel->getMail()->ClearAllRecipients();

			$emailModel->getMail()->setFrom("notificaciones@fondebraun.com.co", "Notificaciones sistema de afiliaciones Fondebraun");

			//$emailModel->getMail()->addBCC("Proyectos@omegawebsystems.com");
      		$emailModel->getMail()->addBCC("desarrollo5@omegawebsystems.com");

			$emailModel->getMail()->addAddress("" . $email);

			$emailModel->getMail()->Subject = $asunto;

			$emailModel->getMail()->msgHTML($content1);

			$emailModel->getMail()->AltBody = $content;

			$emailModel->sed();

			//envio

		}



		header("Location:/administracion/firmas/general3enviado/");
	}



	/**

	 * Recibe y asigna los filtros de este controlador

	 *

	 * @return void

	 */

	protected function filters()

	{

		if ($this->getRequest()->isPost() == true) {

			Session::getInstance()->set($this->namepageactual, 1);

			$parramsfilter = array();

			$parramsfilter['afiliacion'] =  $this->_getSanitizedParam("afiliacion");

			$parramsfilter['fecha_firma'] =  $this->_getSanitizedParam("fecha_firma");

			$parramsfilter['ip'] =  $this->_getSanitizedParam("ip");

			$parramsfilter['firma'] =  $this->_getSanitizedParam("firma");

			$parramsfilter['font'] =  $this->_getSanitizedParam("font");

			$parramsfilter['tipo_solicitud'] =  $this->_getSanitizedParam("tipo_solicitud");

			$parramsfilter['estado'] =  $this->_getSanitizedParam("estado");

			$parramsfilter['cedula'] =  $this->_getSanitizedParam("cedula");

			Session::getInstance()->set($this->namefilter, $parramsfilter);
		}

		if ($this->_getSanitizedParam("cleanfilter") == 1) {

			Session::getInstance()->set($this->namefilter, '');

			Session::getInstance()->set($this->namepageactual, 1);
		}
	}

	function generalenviadoAction()
	{
	}

	function general2enviadoAction()
	{
	}

	function general3enviadoAction()
	{
	}

	function gerenciaenviadoAction()
	{
	}

	public function getEstado()
	{

		$firmasModel = new Administracion_Model_DbTable_Firmas();

		$firmas = $firmasModel->getList("", "");

		$data = array();

		foreach ($firmas as $key => $value) {

			if ($value->validacion == 1) {

				$data[$value->id]["validacion"] = "Aprobado";
			} else if ($value->validacion == 4) {

				$data[$value->id]["validacion"] = "Rechazado";
			} else {

				$data[$value->id]["validacion"] = "En estudio";
			}
		}

		return $data;
	}

	public function getSolicitud()
	{

		$solicitudModel = new Administracion_Model_DbTable_Afiliacion();

		$solicitud = $solicitudModel->getList("", "");

		$data = array();

		foreach ($solicitud as $key => $value) {

			if ($value->tipo_solicitud == 'Afiliacion') {

				$data[$value->id]["tipo_solicitud"] = "Afiliacion";
			} else if ($value->tipo_solicitud == 'Actualizacion de datos') {

				$data[$value->id]["tipo_solicitud"] = "Actualizacion de datos";
			}
		}

		return $data;
	}



	public function exportarAction()
	{


		$this->setLayout('blanco');

		$order = "firmas.id DESC";

		$filters = $this->getFilter();
	$estado = $this->getEstados();
 //print_r($estado);
		$list = $this->mainModel->getList3($filters, $order);
    $afiliacionesGrupofamiliarModel = new Administracion_Model_DbTable_Afiliaciongrupofamiliar();

  foreach ($list as  $value) {
			$value->familia = $afiliacionesGrupofamiliarModel->getList("afiliacion='$value->af_id'", "");
		}
	  
		$this->_view->firmas = $list;
		$this->_view->ciudades = $ciudades = $this->getciudades();
		$dptos = $this->getDptos();
    //print_r($dptos[11]);
		$hoy = date("YmdHis");

		$excel = $this->_getSanitizedParam("excel");

	
  
		$output = '';

		$output .= '<table border="1" cellspacing="0" cellpadding="5">';
		$output .= '
		<tr>
		<th>Tipo solicitud</th>
		<th>N de afiliación</th>
		<th>Nombres</th>
		<th>Apellidos</th>
		<th>Fecha de nacimiento</th>
		<th>Lugar de nacimiento</th>
		<th>Tipo de identificación</th>
		<th>Documento</th>
		<th>Genero</th>
		<th>Estado civil</th>

		<th>Dirección de residencia</th>
		<th>Barrio</th>
		<th>Ciudad</th>
		<th>Celular</th>

		<th>Estrato</th>
		<th>Nivel de estudios</th>
		<th>Correo</th>
		<th>Profesión</th>
		<th>Envio de correspondencia</th>
	
		<th>Subdirección donde labora</th>
		
		<th>Fecha de ingreso a la entidad</th>
		<th>Cargo</th>
   
		<th>Sueldo básico</th>
   <th>Adicional al básico</th>
    <th>Salario promedio</th>
    	<th>Otros ingresos mensuales</th>
		<th>Descripción otros ingresos</th>
		<th>Teléfono</th>
	
		
		<th>Valor descuento mensual</th>
		<th>Fecha descuento</th>
   
	
		<th>Banco</th>
		<th>Tipo de cuenta</th>
		<th>Total activos</th>
		<th>Total pasivos</th>
		<th>Total patrimonio</th>
		
	
		
		<th>¿Maneja recursos públicos?</th>
		<th>¿Goza de reconocimiento público?</th>
		<th>¿Tiene familiares hasta el segundo grado de consanguinidad y afinidad que encajen en los escenarios descritos previamente?</th>
		<th>¿Realiza operaciones en moneda extranjera?</th>
		<th>¿Posee cuentas en moneda extranjera?</th>
		<th>Banco</th>
		<th>Nº de cuenta</th>
		<th>Moneda</th>
		<th>Ciudad</th>
		<th>País</th>';
   
   	foreach ($value->familia  as $value2) {
			

		$output .= '	<th>Nombres (grupo familiar)</th>
		<th>Apellidos (grupo familiar)</th>
		<th>Fecha nacimiento (grupo familiar)</th>
		<th>Tipo documento (grupo personal)</th>
		<th>Documento (grupo personal)</th>
		<th>Parentesco (grupo personal)</th>';
   
   }
   
		$output .= '	<th>Fecha de lo solicitud</th>
		<th>Fecha de la firma</th>
		<th>IP</th>
		<th>Firma</th>
		<th>estado</th>
	</tr>';



		foreach ($list as $value) {
   

		
			$id =  $value->id;
			$output .= '

		<tr>
			<td>' . $value->af_tipo_solicitud . '</td>
			<td>' . ($value->af_id) . '</td>
			<td>' . ($value->af_nombres) . '</td>
			<td>' . ($value->af_apellidos) . '</td>
			<td>' . $value->af_fecha_nacimiento . '</td>
			<td>' . $dptos[$value->af_dep_nacimiento] . '</td>
			<td>' . $value->af_tipo_documento . '</td>
			<td>' . $value->af_num_documento . '</td>
			<td>' . $value->af_genero . '</td>
			<td>' . ($value->af_estado_civil) . '</td>
			<td>' . ($value->af_direccion_domicilio) . '</td>
			<td>' . ($value->af_lugar_domicilio) . '</td>
			<td>' . ($value->af_lugar_nacimiento) . '</td>
			<td>' . $value->af_celular . '</td>
			
			<td>' . $value->af_estrato . '</td>
			<td>' . ($value->af_nivel_escolaridad) . '</td>
			<td>' . $value->af_correo_personal . '</td>
			<td>' . ($value->af_profesion) . '</td>
			<td>' . ($value->af_correo_personal) . '</td>
		
			<td>' . ($value->af_direccion_empresa) . '</td>
		
			<td>' . $value->af_fecha_ingreso . '</td>
			<td>' . ($value->af_cargo) . '</td>
			<td>' . $value->af_salario_basico . '</td>
      
      <td>' . $value->af_adicional_basico . '</td>
      <td>' . $value->af_salario_promedio	 . '</td>
			<td>' . $value->af_otros_ingresos . '</td>
      <td>' . $value->af_otro_descripcion . '</td>
      
			<td>' . $value->af_telefono_empresa . '</td>
		
			<td>' . $value->af_desc_mensual . '</td>
			<td>' . $value->af_desc_fecha . '</td>
	
      
      
			<td>' . $value->af_banco_nomina . '</td>
			<td>' . $value->af_tipo_nomina . '</td>
			<td>' . $value->af_activos . '</td>
			<td>' . $value->af_pasivos . '</td>
			<td>' . $value->af_patrimonio . '</td>
			
			
			<td>' . $value->af_pep_recursos . '</td>
			<td>' . $value->af_pep_expuesta . '</td>
			<td>' . $value->af_pep_familiares . '</td>
      
      
			<td>' . $value->af_moneda_extranjera . '</td>
			<td>' . $value->af_cuenta_extranjera . '</td>
			<td>' . $value->af_ext_banco . '</td>
			<td>' . $value->af_ext_numcuenta . '</td>
			<td>' . $value->af_ext_moneda . '</td>
			<td>' . $value->af_ext_ciudad . '</td>
			<td>' . $value->af_ext_pais . '</td>';
      
      
	   
		foreach ($value->familia  as $value2) {
			

			
			$output .= '<td>' . ($value2->nombres_familia) . '</td>
			<td>' . ($value2->apellidos_familia) . '</td>
			<td>' . $value2->fecha_nacimiento_familia . '</td>
		<td>' . ($value2->tipo_identificacion_familia) . '</td>
			<td>' . ($value2->documento_familia) . '</td>
			<td>' . $value2->parentesco_familia . '</td>';
      
      }
      	
		$output .= '<td>' . $value->af_fecha_solicitud . '</td>
			<td>' . $value->fecha_firma . '</td>
			<td>' . $value->ip . '</td>
			<td>' . $value->firma . '</td>
			<td>' . $estado[$value->af_validacion]. '</td>
		</tr>';
		}

		$output .= '</table>';
	
    if ($excel == 1) {
    // Convertir la salida de UTF-8 a ISO-8859-1
    $output = mb_convert_encoding($output, 'ISO-8859-1', 'UTF-8');

    header('Content-Type: application/vnd.ms-excel');
    header("Content-Disposition: attachment; filename=afiliaciones" . $hoy . ".xls");
    
    }
		echo $output;
	}
	public function getciudad()
	{
		$ciudadModel = new Administracion_Model_DbTable_Ciudad();
		$ciudades = $ciudadModel->getList("", "");
		$ciudades2 = array();
		foreach ($ciudades as $key => $value) {
			$ciudades2[$value->codigo] = $value->nombre;
		}
		return $ciudades2;
	}
 	public function getciudades()
	{
	
   $modelData = new Administracion_Model_DbTable_Ciudad();
		$data = $modelData->getList();
		$array = array();
		foreach ($data as $key => $value) {
			$array[$value->CityId] = $value->Municipio;
		}
		return $array;
	}
  	public function getDptos()
	{
	
   $modelData = new Administracion_Model_DbTable_Ciudad();
		$data = $modelData->getList();
		$array = array();
		foreach ($data as $key => $value) {
			$array[$value->StateId] = $value->Departamento;
		}
		return $array;
	}
	public function vboentrevistaAction()
	{
		$this->setLayout('blanco');

		$csrf = $this->_getSanitizedParam("csrf");
		//echo "hola";

		if (Session::getInstance()->get('csrf')[$this->_csrf_section] == $csrf) {
			$id =  $this->_getSanitizedParam("id");

			if (isset($id) && $id > 0) {

				$afiliacionesModel = new Administracion_Model_DbTable_Afiliacion();
				$content = $afiliacionesModel->getById($id);

				if (isset($content)) {
					//echo "hola";
					$afiliacionesModel = new Administracion_Model_DbTable_Afiliacion();


					$afiliacionesModel->editField($id, "estado", 1);


					$logModel = new Administracion_Model_DbTable_Logestado();
					$datalog["solicitud"] = $id;
					$datalog["estado"] = 2;
					$datalog["usuario"] = $_SESSION["kt_login_name"];
					$datalog["fecha"] = date("Y-m-d h:i:s");
					$datalog["observacion"] = "";
					$logModel->insert($datalog);
					$data = (array)$content;
					$data['log_log'] = print_r($data, true);

					$data['log_tipo'] = 'EDITAR AFILIACION';

					$logModel = new Administracion_Model_DbTable_Log();

					$logModel->insert($data);
					header('Location: ' . $this->route . '/enviarageneral/?id=' . $id . '');
				}
			}
		}
	}
	public function getEstados()
	{
		$data = [];
		$data[0] = "Radicado";
		$data[1] = "Entrevista";
		$data[2] = "En revisión";
		$data[3] = "Aprobado";
		$data[4] = "Rechazado";

		return $data;
	}
}

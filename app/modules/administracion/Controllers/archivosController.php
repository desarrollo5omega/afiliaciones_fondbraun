<?php

/**
 * Controlador de Archivos que permite la  creacion, edicion  y eliminacion de los Archivo del Sistema
 */
use PhpOffice\PhpSpreadsheet\IOFactory;
class Administracion_archivosController extends Administracion_mainController
{
	public $botonpanel = 26;
	/**
	 * $mainModel  instancia del modelo de  base de datos Archivo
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
	protected $_csrf_section = "administracion_archivos";

	/**
	 * $namepages nombre de la pvariable en la cual se va a guardar  el numero de seccion en la paginacion del controlador
	 * @var string
	 */
	protected $namepages;

	protected $namepageactual;


	/**
	 * Inicializa las variables principales del controlador archivos .
	 *
	 * @return void.
	 */
	public function init()
	{
		$this->mainModel = new Administracion_Model_DbTable_Archivos();
		$this->namefilter = "parametersfilterarchivos";
		$this->route = "/administracion/archivos";
		$this->namepages = "pages_archivos";
		$this->namepageactual = "page_actual_archivos";
		$this->_view->route = $this->route;
		if (Session::getInstance()->get($this->namepages)) {
			$this->pages = Session::getInstance()->get($this->namepages);
		} else {
			$this->pages = 20;
		}
		parent::init();
	}


	/**
	 * Recibe la informacion y  muestra un listado de  Archivo con sus respectivos filtros.
	 *
	 * @return void.
	 */
	public function indexAction()
	{
		$title = "Administración de Archivo";
		$this->getLayout()->setTitle($title);
		$this->_view->titlesection = $title;
		$this->filters();
		$this->_view->csrf = Session::getInstance()->get('csrf')[$this->_csrf_section];
		$filters = (object) Session::getInstance()->get($this->namefilter);
		$this->_view->filters = $filters;
		$filters = $this->getFilter();
		$order = "";
		$list = $this->mainModel->getList($filters, $order);
		$amount = $this->pages;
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
		$this->_view->lists = $this->mainModel->getListPages($filters, $order, $start, $amount);
		$this->_view->csrf_section = $this->_csrf_section;
		$informacionModel = new Administracion_Model_DbTable_Informacion();
		$informacion = $informacionModel->getById(1);
		$this->_view->mes_estado_cuenta = $informacion->info_pagina_mes;

		$archivosCargaModel = new Administracion_Model_DbTable_Archivoscarga();

		$this->_view->ultimaCargaActualAportes = $archivosCargaModel->getUltimaCarga('aportes', 'actual')[0];
		$this->_view->ultimaCargaActualUsuarios = $archivosCargaModel->getUltimaCarga('usuarios', 'actual')[0];
		$this->_view->ultimaCargaActualAhorros = $archivosCargaModel->getUltimaCarga('ahorros', 'actual')[0];
		$this->_view->ultimaCargaActualCartera = $archivosCargaModel->getUltimaCarga('cartera', 'actual')[0];
		$this->_view->ultimaCargaActualServicios = $archivosCargaModel->getUltimaCarga('servicios', 'actual')[0];

	}

	/**
	 * Genera la Informacion necesaria para editar o crear un  Archivo  y muestra su formulario
	 *
	 * @return void.
	 */
	public function manageAction()
	{
		$this->_view->route = $this->route;
		$this->_csrf_section = "manage_archivos_" . date("YmdHis");
		$this->_csrf->generateCode($this->_csrf_section);
		$this->_view->csrf_section = $this->_csrf_section;
		$this->_view->csrf = Session::getInstance()->get('csrf')[$this->_csrf_section];
		$id = $this->_getSanitizedParam("id");
		if ($id > 0) {
			$content = $this->mainModel->getById($id);
			if ($content->id) {
				$this->_view->content = $content;
				$this->_view->routeform = $this->route . "/update";
				$title = "Actualizar Archivo";
				$this->getLayout()->setTitle($title);
				$this->_view->titlesection = $title;
			} else {
				$this->_view->routeform = $this->route . "/insert";
				$title = "Crear Archivo";
				$this->getLayout()->setTitle($title);
				$this->_view->titlesection = $title;
			}
		} else {
			$this->_view->routeform = $this->route . "/insert";
			$title = "Crear Archivo";
			$this->getLayout()->setTitle($title);
			$this->_view->titlesection = $title;
		}
	}

	/**
	 * Inserta la informacion de un Archivo  y redirecciona al listado de Archivo.
	 *
	 * @return void.
	 */
	public function insertAction()
	{
		$this->setLayout('blanco');
		$csrf = $this->_getSanitizedParam("csrf");
		if (Session::getInstance()->get('csrf')[$this->_getSanitizedParam("csrf_section")] == $csrf) {
			$data = $this->getData();
			$uploadDocument = new Core_Model_Upload_Document();
			if ($_FILES['nombre']['name'] != '') {
				$data['nombre'] = $uploadDocument->upload("nombre");
			}
			$id = $this->mainModel->insert($data);

			$data['id'] = $id;
			$data['log_log'] = print_r($data, true);
			$data['log_tipo'] = 'CREAR ARCHIVO';
			$logModel = new Administracion_Model_DbTable_Log();
			$logModel->insert($data);
		}
		header('Location: ' . $this->route . '' . '');
	}

	/**
	 * Recibe un identificador  y Actualiza la informacion de un Archivo  y redirecciona al listado de Archivo.
	 *
	 * @return void.
	 */
	public function updateAction()
	{
		$this->setLayout('blanco');
		$csrf = $this->_getSanitizedParam("csrf");
		if (Session::getInstance()->get('csrf')[$this->_getSanitizedParam("csrf_section")] == $csrf) {
			$id = $this->_getSanitizedParam("id");
			$content = $this->mainModel->getById($id);
			if ($content->id) {
				$data = $this->getData();
				$uploadDocument = new Core_Model_Upload_Document();
				if ($_FILES['nombre']['name'] != '') {
					if ($content->nombre) {
						$uploadDocument->delete($content->nombre);
					}
					$data['nombre'] = $uploadDocument->upload("nombre");
				} else {
					$data['nombre'] = $content->nombre;
				}
				$this->mainModel->update($data, $id);
			}
			$data['id'] = $id;
			$data['log_log'] = print_r($data, true);
			$data['log_tipo'] = 'EDITAR ARCHIVO';
			$logModel = new Administracion_Model_DbTable_Log();
			$logModel->insert($data);
		}
		header('Location: ' . $this->route . '' . '');
	}

	/**
	 * Recibe un identificador  y elimina un Archivo  y redirecciona al listado de Archivo.
	 *
	 * @return void.
	 */
	public function deleteAction()
	{
		$this->setLayout('blanco');
		$csrf = $this->_getSanitizedParam("csrf");
		if (Session::getInstance()->get('csrf')[$this->_csrf_section] == $csrf) {
			$id = $this->_getSanitizedParam("id");
			if (isset($id) && $id > 0) {
				$content = $this->mainModel->getById($id);
				if (isset($content)) {
					$uploadDocument = new Core_Model_Upload_Document();
					if (isset($content->nombre) && $content->nombre != '') {
						$uploadDocument->delete($content->nombre);
					}
					$this->mainModel->deleteRegister($id);
					$data = (array) $content;
					$data['log_log'] = print_r($data, true);
					$data['log_tipo'] = 'BORRAR ARCHIVO';
					$logModel = new Administracion_Model_DbTable_Log();
					$logModel->insert($data);
				}
			}
		}
		header('Location: ' . $this->route . '' . '');
	}

	/**
	 * Recibe la informacion del formulario y la retorna en forma de array para la edicion y creacion de Archivos.
	 *
	 * @return array con toda la informacion recibida del formulario.
	 */
	private function getData()
	{
		$data = array();
		$data['nombre'] = "";
		return $data;
	}
	/**
	 * Genera la consulta con los filtros de este controlador.
	 *
	 * @return array cadena con los filtros que se van a asignar a la base de datos
	 */
	protected function getFilter()
	{
		$filtros = " 1 = 1 ";
		if (Session::getInstance()->get($this->namefilter) != "") {
			$filters = (object) Session::getInstance()->get($this->namefilter);
			if ($filters->nombre != '') {
				$filtros = $filtros . " AND nombre LIKE '%" . $filters->nombre . "%'";
			}
		}
		return $filtros;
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
			$parramsfilter['nombre'] = $this->_getSanitizedParam("nombre");
			Session::getInstance()->set($this->namefilter, $parramsfilter);
		}
		if ($this->_getSanitizedParam("cleanfilter") == 1) {
			Session::getInstance()->set($this->namefilter, '');
			Session::getInstance()->set($this->namepageactual, 1);
		}
	}


	public function uploadexcelAction()
	{
		//error_reporting(E_ALL);
		ini_set('memory_limit', '-1');
		ini_set('max_execution_time', 30000);
		$uploadDocument = new Core_Model_Upload_Document();
		if ($_FILES['upload_archive']['name'] != '') {
			$archivo = $uploadDocument->upload("upload_archive");
		}
		$inputFileName = FILE_PATH . $archivo;
		$spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($inputFileName);
		$infoexel = $spreadsheet->getActiveSheet()->toArray(null, true, true, true);
		Session::getInstance()->set('file_array', $infoexel);
		$res = array(
			"file" => $archivo
		);
		die(json_encode($res));
	}

	public function cargaAction()
	{

		$res = array();
		$archivo = $this->_getSanitizedParam('file');
		$loop = $this->_getSanitizedParam('loop');
		if (!$loop) {
			$loop = 1;
			$userModel = new Administracion_Model_DbTable_Usuario();
			$userModel->inactivarUsuarios();
		}
		$res['file'] = $archivo;

		$userModel = new Administracion_Model_DbTable_Usuario();
		$archivoCargaModel = new Administracion_Model_DbTable_Archivoscarga();


		$infoexel = Session::getInstance()->get('file_array');
		ini_set('memory_limit', '-1');
		ini_set('max_execution_time', 30000);

		$registrosProcesados = 0;
		$i = 1;
		$ultimaIteracion = false;
		foreach ($infoexel as $fila) {
			$i++;
			if ($i > $loop && $i <= ($loop + 1)) {
				$cedula = $fila['A'];
				$user = $userModel->getList("user_user = '" . $cedula . "'", "");
				if (count($user) == 0) {
					if ($cedula != "" && $cedula != "CEDULA") {
						$dataUsuario['nombre'] = $fila['B'];
						$dataUsuario['user_date'] = date("Y-m-d");
						$dataUsuario['user_names'] = $fila['C'];
						$dataUsuario['user_cedula'] = $fila['A'];
						$dataUsuario['user_codigointerno'] = $fila['B'];
						$dataUsuario['user_email'] = $fila['F'];
						$dataUsuario['user_level'] = 3;
						$dataUsuario['user_state'] = 1;
						$dataUsuario['user_user'] = $cedula;
						$dataUsuario['user_password'] = $cedula;
						$dataUsuario['user_delete'] = 1;
						$dataUsuario['user_current_user'] = 1;
						$dataUsuario['user_code'] = 1;
						$dataUsuario['user_empresa'] = $fila['E'];
						$dataUsuario['user_fecha_afiliacion'] = $this->formatofecha($fila['D']);
						$userModel->insert($dataUsuario);
					}
				} else {
					$userActivar = $user[0];
					$userModel->editField($userActivar->user_id, 'user_state', 1);


					if (($userActivar->user_empresa != $fila['E']) && ($fila['E'] != "")) {
						$userModel->editField($userActivar->user_id, 'user_empresa', $fila['E']);
					}

					if (($userActivar->user_codigointerno != $fila['B']) && ($fila['B'] != "")) {
						$userModel->editField($userActivar->user_id, 'user_codigointerno', $fila['B']);
					}

					if (($userActivar->user_email != $fila['F']) && ($fila['F'] != "")) {
						$userModel->editField($userActivar->user_id, 'user_email', $fila['F']);
					}
				}
				// ----------------------------------------------------------------------------------
				if ($cedula != "" && $cedula != "CEDULA") {

					$userModel->insert($dataUsuario);
					$registrosProcesados++;
				}
				if ($i > count($infoexel)) {
					$ultimaIteracion = true;
				}
				if ($cedula != '') {
					$res['state'] = true;
				} else {
					$res['state'] = false;
				}
			}
		}
		if ($ultimaIteracion && $cedula != '') {
			try {
				$informacionModel = new Administracion_Model_DbTable_Informacion();
				$informacion = $informacionModel->getById(1);
				$mesPeriodo = $informacion->info_pagina_mes;
				$idR = $archivoCargaModel->registrarCarga(
					'usuarios',
					'actual',
					$mesPeriodo,
					$archivo,
					$registrosProcesados
				);
			} catch (\Throwable $th) {
				error_log("Error al registrar el archivo de carga de usuarios: " . $th->getMessage());
			}
		}

		$res['loop'] = $loop + 1;
		die(json_encode($res));
	}


	public function uploadexcelaportesAction()
	{
		ini_set('memory_limit', '-1');
		ini_set('max_execution_time', 30000);
		$uploadDocument = new Core_Model_Upload_Document();
		if ($_FILES['upload_archiveaportes']['name'] != '') {
			$archivo = $uploadDocument->upload("upload_archiveaportes");
		}
		$inputFileName = FILE_PATH . $archivo;
		$spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($inputFileName);
		$infoexel = $spreadsheet->getActiveSheet()->toArray(null, true, true, true);
		Session::getInstance()->set('file_array_aportes', $infoexel);
		$res = array(
			"file" => $archivo
		);
		die(json_encode($res));
	}

	public function cargaaportesAction()
	{
		$res = array();
		$archivo = $this->_getSanitizedParam('file');
		$loop = $this->_getSanitizedParam('loop');
		if (!$loop) {
			$loop = 1;
		}
		$res['file'] = $archivo;

		$aportesModel = new Administracion_Model_DbTable_Ecaportes();
		$archivoCargaModel = new Administracion_Model_DbTable_Archivoscarga();
		$infoexel = Session::getInstance()->get('file_array_aportes');
		ini_set('memory_limit', '-1');
		ini_set('max_execution_time', 30000);


		if ($loop == 1) {
			$aportesModel->vaciar();
		}

		$registrosProcesados = count($infoexel) ?? 0;
		$i = 1;
		$ultimaIteracion = false;
		foreach ($infoexel as $fila) {
			$i++;
			if ($i > $loop && $i <= ($loop + 1)) {
				$codigointerno = $fila['A'];
				// ----------------------------------------------------------------------------------
				$dataAportes['codigointerno'] = $fila['A'];
				$dataAportes['cuota_mes'] = $this->limpiarN($fila['B']);
				$dataAportes['sal_aportes'] = $this->limpiarN($fila['C']);
				$dataAportes['sal_ahop'] = $this->limpiarN($fila['D']);
				$dataAportes['revalorizacion'] = $this->limpiarN($fila['E']);
				$dataAportes['int_ahorro'] = $this->limpiarN($fila['F']);
				$dataAportes['saldo_total'] = $this->limpiarN($fila['C']) + $this->limpiarN($fila['D']) + $this->limpiarN($fila['E']) + $this->limpiarN($fila['F']);
				$dataAportes['fecha_cargue'] = date('Y-m-d');

				if ($codigointerno != "") {

					$aportesModel->insert($dataAportes);
					$registrosProcesados++;
				}
				if ($i > count($infoexel)) {
					$ultimaIteracion = true;
				}
				if ($codigointerno != '') {
					$res['state'] = true;
				} else {
					$res['state'] = false;
				}
			}
		}
		if ($ultimaIteracion && $codigointerno != '') {
			try {
				$informacionModel = new Administracion_Model_DbTable_Informacion();
				$informacion = $informacionModel->getById(1);
				$mesPeriodo = $informacion->info_pagina_mes;
				$idR = $archivoCargaModel->registrarCarga(
					'aportes',
					'actual',
					$mesPeriodo,
					$archivo,
					$registrosProcesados
				);
			} catch (\Throwable $th) {
				error_log("Error al registrar el archivo de carga de aportes: " . $th->getMessage());
			}
		}
		$res['loop'] = $loop + 1;
		die(json_encode($res));
	}

	public function uploadexcelahorrosAction()
	{
		ini_set('memory_limit', '-1');
		ini_set('max_execution_time', 30000);
		$uploadDocument = new Core_Model_Upload_Document();
		if ($_FILES['upload_archiveahorros']['name'] != '') {
			$archivo = $uploadDocument->upload("upload_archiveahorros");
		}
		$inputFileName = FILE_PATH . $archivo;
		$spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($inputFileName);
		$infoexel = $spreadsheet->getActiveSheet()->toArray(null, true, true, true);
		Session::getInstance()->set('file_array_ahorros', $infoexel);
		$res = array(
			"file" => $archivo
		);
		die(json_encode($res));
	}

	public function cargaahorrosAction()
	{
		$res = array();
		$archivo = $this->_getSanitizedParam('file');
		$loop = $this->_getSanitizedParam('loop');
		if (!$loop) {
			$loop = 1;
		}
		$res['file'] = $archivo;

		$ahorrosModel = new Administracion_Model_DbTable_Ecahorros();
		$archivoCargaModel = new Administracion_Model_DbTable_Archivoscarga();

		$infoexel = Session::getInstance()->get('file_array_ahorros');
		ini_set('memory_limit', '-1');
		ini_set('max_execution_time', 30000);


		if ($loop == 1) {
			$ahorrosModel->vaciar();
		}

		$registrosProcesados = 0;
		$i = 1;
		$ultimaIteracion = false;
		foreach ($infoexel as $fila) {
			$i++;
			if ($i > $loop && $i <= ($loop + 1)) {
				$codigointerno = $fila['A'];
				// ----------------------------------------------------------------------------------
				$dataAhorros['codigointerno'] = $fila['A'];
				$dataAhorros['ahorro'] = $fila['B'];
				$dataAhorros['descripcion'] = $fila['C'];
				$dataAhorros['fecha_inicial'] = $this->formatofecha($fila['D']);
				$dataAhorros['fecha_vence'] = $this->formatofecha($fila['E']);
				$dataAhorros['plazo'] = $fila['F'];
				$dataAhorros['interes'] = $this->limpiarN($fila['G']);
				$dataAhorros['cuota'] = $this->limpiarN($fila['H']);
				$dataAhorros['capital'] = $this->limpiarN($fila['I']);
				$dataAhorros['rendimiento'] = $this->limpiarN($fila['J']);
				$dataAhorros['saldo_total'] = $this->limpiarN($fila['K']);
				$dataAhorros['fecha_cargue'] = date('Y-m-d');

				if ($codigointerno != "") {

					$ahorrosModel->insert($dataAhorros);
					$registrosProcesados++;
				}
				if ($i > count($infoexel)) {
					$ultimaIteracion = true;
				}
				if ($codigointerno != '') {
					$res['state'] = true;
				} else {
					$res['state'] = false;
				}
			}
		}
		if ($ultimaIteracion && $codigointerno != '') {
			try {
				$informacionModel = new Administracion_Model_DbTable_Informacion();
				$informacion = $informacionModel->getById(1);
				$mesPeriodo = $informacion->info_pagina_mes;
				$idR = $archivoCargaModel->registrarCarga(
					'ahorros',
					'actual',
					$mesPeriodo,
					$archivo,
					$registrosProcesados
				);
			} catch (\Throwable $th) {
				error_log("Error al registrar el archivo de carga de ahorros: " . $th->getMessage());
			}
		}

		$res['loop'] = $loop + 1;
		die(json_encode($res));
	}

	public function uploadexcelcarteraAction()
	{
		ini_set('memory_limit', '-1');
		ini_set('max_execution_time', 30000);
		$uploadDocument = new Core_Model_Upload_Document();
		if ($_FILES['upload_archivecartera']['name'] != '') {
			$archivo = $uploadDocument->upload("upload_archivecartera");
		}
		$inputFileName = FILE_PATH . $archivo;
		$spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($inputFileName);
		$infoexel = $spreadsheet->getActiveSheet()->toArray(null, true, true, true);
		Session::getInstance()->set('file_array_cartera', $infoexel);
		$res = array(
			"file" => $archivo
		);
		die(json_encode($res));
	}

	public function cargacarteraAction()
	{
		$res = array();
		$archivo = $this->_getSanitizedParam('file');
		$loop = $this->_getSanitizedParam('loop');


		if (!$loop) {
			$loop = 1;
		}


		$res['file'] = $archivo;

		$carteraModel = new Administracion_Model_DbTable_Eccartera();
		$archivoCargaModel = new Administracion_Model_DbTable_Archivoscarga();

		$infoexel = Session::getInstance()->get('file_array_cartera');
		ini_set('memory_limit', '-1');
		ini_set('max_execution_time', 30000);

		if ($loop == 1) {
			$carteraModel->vaciar();
		}

		$registrosProcesados = 0;

		$i = 1;
		$ultimaIteracion = false;
		foreach ($infoexel as $fila) {
			$i++;
			if ($i > $loop && $i <= ($loop + 1)) {
				$codigointerno = $fila['A'];
				// ----------------------------------------------------------------------------------
				$dataCartera['codigointerno'] = $fila['A'];
				$dataCartera['pagare'] = $fila['B'];
				$dataCartera['linea'] = $fila['C'];
				$dataCartera['tasa'] = $this->limpiarN($fila['D']);
				$dataCartera['monto'] = $this->limpiarN($fila['E']);
				$dataCartera['plazo'] = $fila['F'];
				$dataCartera['ctas_pendientes'] = $fila['G'];
				$dataCartera['fcha_desembolso'] = $this->formatofecha($fila['H']);
				$dataCartera['fcha_proxpago'] = $this->formatofecha($fila['I']);
				$dataCartera['fecha_vence'] = $this->formatofecha($fila['J']);
				$dataCartera['cuota'] = $this->limpiarN($fila['K']);
				$dataCartera['saldo_actual'] = $this->limpiarN($fila['L']);
				$dataCartera['diasmora'] = $fila['M'];
				$dataCartera['fecha_cargue'] = date('Y-m-d');

				if ($codigointerno != "") {

					$carteraModel->insert($dataCartera);
					$registrosProcesados++;
				}
				if ($i > count($infoexel)) {
					$ultimaIteracion = true;
				}
				if ($codigointerno != '') {
					$res['state'] = true;
				} else {
					$res['state'] = false;
				}
			}
		}
		if ($ultimaIteracion && $codigointerno != '') {
			try {
				$informacionModel = new Administracion_Model_DbTable_Informacion();
				$informacion = $informacionModel->getById(1);
				$mesPeriodo = $informacion->info_pagina_mes;
				$idR = $archivoCargaModel->registrarCarga(
					'cartera',
					'actual',
					$mesPeriodo,
					$archivo,
					$registrosProcesados
				);
			} catch (\Throwable $th) {
				error_log("Error al registrar el archivo de carga de cartera: " . $th->getMessage());
			}
		}

		$res['loop'] = $loop + 1;
		die(json_encode($res));
	}


	public function uploadexcelserviciosAction()
	{
		ini_set('memory_limit', '-1');
		ini_set('max_execution_time', 30000);
		$uploadDocument = new Core_Model_Upload_Document();
		if ($_FILES['upload_archiveservicios']['name'] != '') {
			$archivo = $uploadDocument->upload("upload_archiveservicios");
		}
		$inputFileName = FILE_PATH . $archivo;
		$spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($inputFileName);
		$infoexel = $spreadsheet->getActiveSheet()->toArray(null, true, true, true);
		Session::getInstance()->set('file_array_servicios', $infoexel);
		$res = array(
			"file" => $archivo
		);
		die(json_encode($res));
	}

	public function cargaserviciosAction()
	{
		$res = array();
		$archivo = $this->_getSanitizedParam('file');
		$loop = $this->_getSanitizedParam('loop');
		if (!$loop) {
			$loop = 1;
		}
		$res['file'] = $archivo;

		$serviciosModel = new Administracion_Model_DbTable_Ecservicios();
		$archivoCargaModel = new Administracion_Model_DbTable_Archivoscarga();

		$infoexel = Session::getInstance()->get('file_array_servicios');
		ini_set('memory_limit', '-1');
		ini_set('max_execution_time', 30000);


		if ($loop == 1) {
			$serviciosModel->vaciar();
		}

		$registrosProcesados = 0;
		$i = 1;
		$ultimaIteracion = false;
		foreach ($infoexel as $fila) {
			$i++;
			if ($i > $loop && $i <= ($loop + 1)) {
				$codigointerno = $fila['A'];
				// ----------------------------------------------------------------------------------
				$dataServicios['codigointerno'] = $fila['A'];
				$dataServicios['contrato'] = $fila['B'];
				$dataServicios['linea'] = $fila['C'];
				$dataServicios['tasa'] = $this->limpiarN($fila['D']);
				$dataServicios['plazo'] = $fila['E'];
				$dataServicios['ctas_pendientes'] = $fila['F'];
				$dataServicios['monto'] = $this->limpiarN($fila['G']);
				$dataServicios['fcha_desembolso'] = $this->formatofecha($fila['H']);
				$dataServicios['fcha_proxpago'] = $this->formatofecha($fila['I']);
				$dataServicios['fcha_vence'] = $this->formatofecha($fila['J']);
				$dataServicios['cuota'] = $this->limpiarN($fila['K']);
				$dataServicios['saldo_actual'] = $this->limpiarN($fila['L']);
				$dataServicios['diasmora'] = $fila['M'];
				$dataServicios['fecha_cargue'] = date('Y-m-d');

				if ($codigointerno != "") {

					$serviciosModel->insert($dataServicios);
					$registrosProcesados++;
				}
				if ($i > count($infoexel)) {
					$ultimaIteracion = true;
				}
				if ($codigointerno != '') {
					$res['state'] = true;
				} else {
					$res['state'] = false;
				}
			}
		}
		if ($ultimaIteracion && $codigointerno != '') {
			try {
				$informacionModel = new Administracion_Model_DbTable_Informacion();
				$informacion = $informacionModel->getById(1);
				$mesPeriodo = $informacion->info_pagina_mes;
				$idR = $archivoCargaModel->registrarCarga(
					'servicios',
					'actual',
					$mesPeriodo,
					$archivo,
					$registrosProcesados
				);
			} catch (\Throwable $th) {
				error_log("Error al registrar el archivo de carga de servicios: " . $th->getMessage());
			}
		}

		$res['loop'] = $loop + 1;
		die(json_encode($res));
	}

	function limpiarN($x)
	{
		$x = str_replace('$', '', $x);
		$x = str_replace(',', '', $x);
		$x = str_replace(' ', '', $x);
		$x = str_replace("'", '', $x);
		$x = (float) $x;
		return $x;
	}

	function formatofecha($x)
	{
		if ($x == "") {
			$r = "";
		} else {
			$r = date('Y/m/d', strtotime($x));
		}
		return $r;
	}

	public function updatemesAction()
	{



		$this->setLayout('blanco');

		$mes = $this->_getSanitizedParam("mes");

		if ($mes != '') {
			$infobasicaModel = new Administracion_Model_DbTable_Informacion();
			$infobasicaModel->editField(1, "info_pagina_mes", $mes);
		}
	}
}

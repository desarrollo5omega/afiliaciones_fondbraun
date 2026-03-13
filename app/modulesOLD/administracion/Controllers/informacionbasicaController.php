<?php
/**
* Controlador de Informacionbasica que permite la  creacion, edicion  y eliminacion de los Informacion Basica del Sistema
*/
class Administracion_informacionbasicaController extends Administracion_mainController
{
	/**
	 * $mainModel  instancia del modelo de  base de datos Informacion Basica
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
	protected $pages ;

	/**
	 * $namefilter nombre de la variable a la fual se le van a guardar los filtros
	 * @var string
	 */
	protected $namefilter;

	/**
	 * $_csrf_section  nombre de la variable general csrf  que se va a almacenar en la session
	 * @var string
	 */
	protected $_csrf_section = "administracion_informacionbasica";

	/**
	 * $namepages nombre de la pvariable en la cual se va a guardar  el numero de seccion en la paginacion del controlador
	 * @var string
	 */
	protected $namepages;



	/**
     * Inicializa las variables principales del controlador informacionbasica .
     *
     * @return void.
     */
	public function init()
	{
		$this->mainModel = new Administracion_Model_DbTable_Informacionbasica();
		$this->namefilter = "parametersfilterinformacionbasica";
		$this->route = "/administracion/informacionbasica";
		$this->namepages ="pages_informacionbasica";
		$this->namepageactual ="page_actual_informacionbasica";
		$this->_view->route = $this->route;
		if(Session::getInstance()->get($this->namepages)){
			$this->pages = Session::getInstance()->get($this->namepages);
		} else {
			$this->pages = 20;
		}
		parent::init();
	}


	/**
     * Recibe la informacion y  muestra un listado de  Informacion Basica con sus respectivos filtros.
     *
     * @return void.
     */
	public function indexAction()
	{
		$title = "Aministración de Informacion Basica";
		$this->getLayout()->setTitle($title);
		$this->_view->titlesection = $title;
		$this->filters();
		$this->_view->csrf = Session::getInstance()->get('csrf')[$this->_csrf_section];
		$filters =(object)Session::getInstance()->get($this->namefilter);
        $this->_view->filters = $filters;
		$filters = $this->getFilter();
		$order = "";
		$list = $this->mainModel->getList($filters,$order);
		$amount = $this->pages;
		$page = $this->_getSanitizedParam("page");
		if (!$page && Session::getInstance()->get($this->namepageactual)) {
		   	$page = Session::getInstance()->get($this->namepageactual);
		   	$start = ($page - 1) * $amount;
		} else if(!$page){
			$start = 0;
		   	$page=1;
			Session::getInstance()->set($this->namepageactual,$page);
		} else {
			Session::getInstance()->set($this->namepageactual,$page);
		   	$start = ($page - 1) * $amount;
		}
		$this->_view->register_number = count($list);
		$this->_view->pages = $this->pages;
		$this->_view->totalpages = ceil(count($list)/$amount);
		$this->_view->page = $page;
		$this->_view->lists = $this->mainModel->getListPages($filters,$order,$start,$amount);
		$this->_view->csrf_section = $this->_csrf_section;
	}

	/**
     * Genera la Informacion necesaria para editar o crear un  Informacion Basica  y muestra su formulario
     *
     * @return void.
     */
	public function manageAction()
	{
		$this->_view->route = $this->route;
		$this->_csrf_section = "manage_informacionbasica_".date("YmdHis");
		$this->_csrf->generateCode($this->_csrf_section);
		$this->_view->csrf_section = $this->_csrf_section;
		$this->_view->csrf = Session::getInstance()->get('csrf')[$this->_csrf_section];
		$id = $this->_getSanitizedParam("id");
		if ($id > 0) {
			$content = $this->mainModel->getById($id);
			if($content->estadocuenta_informacionbasica_cedula){
				$this->_view->content = $content;
				$this->_view->routeform = $this->route."/update";
				$title = "Actualizar Informacion Basica";
				$this->getLayout()->setTitle($title);
				$this->_view->titlesection = $title;
			}else{
				$this->_view->routeform = $this->route."/insert";
				$title = "Crear Informacion Basica";
				$this->getLayout()->setTitle($title);
				$this->_view->titlesection = $title;
			}
		} else {
			$this->_view->routeform = $this->route."/insert";
			$title = "Crear Informacion Basica";
			$this->getLayout()->setTitle($title);
			$this->_view->titlesection = $title;
		}
	}

	/**
     * Inserta la informacion de un Informacion Basica  y redirecciona al listado de Informacion Basica.
     *
     * @return void.
     */
	public function insertAction(){
		$this->setLayout('blanco');
		$csrf = $this->_getSanitizedParam("csrf");
		if (Session::getInstance()->get('csrf')[$this->_getSanitizedParam("csrf_section")] == $csrf ) {	
			$data = $this->getData();
			$id = $this->mainModel->insert($data);
			
			$data['estadocuenta_informacionbasica_cedula']= $id;
			$data['log_log'] = print_r($data,true);
			$data['log_tipo'] = 'CREAR INFORMACION BASICA';
			$logModel = new Administracion_Model_DbTable_Log();
			$logModel->insert($data);
		}
		header('Location: '.$this->route.''.'');
	}

	/**
     * Recibe un identificador  y Actualiza la informacion de un Informacion Basica  y redirecciona al listado de Informacion Basica.
     *
     * @return void.
     */
	public function updateAction(){
		$this->setLayout('blanco');
		$csrf = $this->_getSanitizedParam("csrf");
		if (Session::getInstance()->get('csrf')[$this->_getSanitizedParam("csrf_section")] == $csrf ) {
			$id = $this->_getSanitizedParam("id");
			$content = $this->mainModel->getById($id);
			if ($content->estadocuenta_informacionbasica_cedula) {
				$data = $this->getData();
					$this->mainModel->update($data,$id);
			}
			$data['estadocuenta_informacionbasica_cedula']=$id;
			$data['log_log'] = print_r($data,true);
			$data['log_tipo'] = 'EDITAR INFORMACION BASICA';
			$logModel = new Administracion_Model_DbTable_Log();
			$logModel->insert($data);}
		header('Location: '.$this->route.''.'');
	}

	/**
     * Recibe un identificador  y elimina un Informacion Basica  y redirecciona al listado de Informacion Basica.
     *
     * @return void.
     */
	public function deleteAction()
	{
		$this->setLayout('blanco');
		$csrf = $this->_getSanitizedParam("csrf");
		if (Session::getInstance()->get('csrf')[$this->_csrf_section] == $csrf ) {
			$id =  $this->_getSanitizedParam("id");
			if (isset($id) && $id > 0) {
				$content = $this->mainModel->getById($id);
				if (isset($content)) {
					$this->mainModel->deleteRegister($id);$data = (array)$content;
					$data['log_log'] = print_r($data,true);
					$data['log_tipo'] = 'BORRAR INFORMACION BASICA';
					$logModel = new Administracion_Model_DbTable_Log();
					$logModel->insert($data); }
			}
		}
		header('Location: '.$this->route.''.'');
	}

	/**
     * Recibe la informacion del formulario y la retorna en forma de array para la edicion y creacion de Informacionbasica.
     *
     * @return array con toda la informacion recibida del formulario.
     */
	private function getData()
	{
		$data = array();
		$data['estadocuenta_informacionbasica_nombre'] = $this->_getSanitizedParam("estadocuenta_informacionbasica_nombre");
		$data['estadocuenta_informacionbasica_empresa'] = $this->_getSanitizedParam("estadocuenta_informacionbasica_empresa");
		$data['estadocuenta_informacionbasica_cencos'] = $this->_getSanitizedParam("estadocuenta_informacionbasica_cencos");
		$data['estadocuenta_informacionbasica_codigo'] = $this->_getSanitizedParam("estadocuenta_informacionbasica_codigo");
		$data['estadocuenta_informacionbasica_fafiliacion'] = $this->_getSanitizedParam("estadocuenta_informacionbasica_fafiliacion");
		$data['estadocuenta_informacionbasica_fingreso'] = $this->_getSanitizedParam("estadocuenta_informacionbasica_fingreso");
		$data['estadocuenta_informacionbasica_fsaldo'] = $this->_getSanitizedParam("estadocuenta_informacionbasica_fsaldo");
		$data['estadocuenta_informacionbasica_ahorrop'] = $this->_getSanitizedParam("estadocuenta_informacionbasica_ahorrop");
		$data['estadocuenta_informacionbasica_ahorrov'] = $this->_getSanitizedParam("estadocuenta_informacionbasica_ahorrov");
		$data['estadocuenta_informacionbasica_aportes'] = $this->_getSanitizedParam("estadocuenta_informacionbasica_aportes");
		$data['estadocuenta_informacionbasica_saldos'] = $this->_getSanitizedParam("estadocuenta_informacionbasica_saldos");
		$data['estadocuenta_informacionbasica_cuota'] = $this->_getSanitizedParam("estadocuenta_informacionbasica_cuota");
		$data['estadocuenta_informacionbasica_mora'] = $this->_getSanitizedParam("estadocuenta_informacionbasica_mora");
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
        if (Session::getInstance()->get($this->namefilter)!="") {
            $filters =(object)Session::getInstance()->get($this->namefilter);
            if ($filters->estadocuenta_informacionbasica_nombre != '') {
                $filtros = $filtros." AND estadocuenta_informacionbasica_nombre LIKE '%".$filters->estadocuenta_informacionbasica_nombre."%'";
            }
            if ($filters->estadocuenta_informacionbasica_empresa != '') {
                $filtros = $filtros." AND estadocuenta_informacionbasica_empresa LIKE '%".$filters->estadocuenta_informacionbasica_empresa."%'";
            }
            if ($filters->estadocuenta_informacionbasica_cencos != '') {
                $filtros = $filtros." AND estadocuenta_informacionbasica_cencos LIKE '%".$filters->estadocuenta_informacionbasica_cencos."%'";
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
        if ($this->getRequest()->isPost()== true) {
        	Session::getInstance()->set($this->namepageactual,1);
            $parramsfilter = array();
					$parramsfilter['estadocuenta_informacionbasica_nombre'] =  $this->_getSanitizedParam("estadocuenta_informacionbasica_nombre");
					$parramsfilter['estadocuenta_informacionbasica_empresa'] =  $this->_getSanitizedParam("estadocuenta_informacionbasica_empresa");
					$parramsfilter['estadocuenta_informacionbasica_cencos'] =  $this->_getSanitizedParam("estadocuenta_informacionbasica_cencos");Session::getInstance()->set($this->namefilter, $parramsfilter);
        }
        if ($this->_getSanitizedParam("cleanfilter") == 1) {
            Session::getInstance()->set($this->namefilter, '');
            Session::getInstance()->set($this->namepageactual,1);
        }
    }
}
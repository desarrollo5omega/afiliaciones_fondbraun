<?php
/**
* Controlador de Ecservicios que permite la  creacion, edicion  y eliminacion de los ecservicios del Sistema
*/
class Administracion_ecserviciosController extends Administracion_mainController
{
	/**
	 * $mainModel  instancia del modelo de  base de datos ecservicios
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
	protected $_csrf_section = "administracion_ecservicios";

	/**
	 * $namepages nombre de la pvariable en la cual se va a guardar  el numero de seccion en la paginacion del controlador
	 * @var string
	 */
	protected $namepages;



	/**
     * Inicializa las variables principales del controlador ecservicios .
     *
     * @return void.
     */
	public function init()
	{
		$this->mainModel = new Administracion_Model_DbTable_Ecservicios();
		$this->namefilter = "parametersfilterecservicios";
		$this->route = "/administracion/ecservicios";
		$this->namepages ="pages_ecservicios";
		$this->namepageactual ="page_actual_ecservicios";
		$this->_view->route = $this->route;
		if(Session::getInstance()->get($this->namepages)){
			$this->pages = Session::getInstance()->get($this->namepages);
		} else {
			$this->pages = 20;
		}
		parent::init();
	}


	/**
     * Recibe la informacion y  muestra un listado de  ecservicios con sus respectivos filtros.
     *
     * @return void.
     */
	public function indexAction()
	{
		$title = "Aministración de ecservicios";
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
     * Genera la Informacion necesaria para editar o crear un  ecservicios  y muestra su formulario
     *
     * @return void.
     */
	public function manageAction()
	{
		$this->_view->route = $this->route;
		$this->_csrf_section = "manage_ecservicios_".date("YmdHis");
		$this->_csrf->generateCode($this->_csrf_section);
		$this->_view->csrf_section = $this->_csrf_section;
		$this->_view->csrf = Session::getInstance()->get('csrf')[$this->_csrf_section];
		$id = $this->_getSanitizedParam("id");
		if ($id > 0) {
			$content = $this->mainModel->getById($id);
			if($content->id){
				$this->_view->content = $content;
				$this->_view->routeform = $this->route."/update";
				$title = "Actualizar ecservicios";
				$this->getLayout()->setTitle($title);
				$this->_view->titlesection = $title;
			}else{
				$this->_view->routeform = $this->route."/insert";
				$title = "Crear ecservicios";
				$this->getLayout()->setTitle($title);
				$this->_view->titlesection = $title;
			}
		} else {
			$this->_view->routeform = $this->route."/insert";
			$title = "Crear ecservicios";
			$this->getLayout()->setTitle($title);
			$this->_view->titlesection = $title;
		}
	}

	/**
     * Inserta la informacion de un ecservicios  y redirecciona al listado de ecservicios.
     *
     * @return void.
     */
	public function insertAction(){
		$this->setLayout('blanco');
		$csrf = $this->_getSanitizedParam("csrf");
		if (Session::getInstance()->get('csrf')[$this->_getSanitizedParam("csrf_section")] == $csrf ) {	
			$data = $this->getData();
			$id = $this->mainModel->insert($data);
			
			$data['id']= $id;
			$data['log_log'] = print_r($data,true);
			$data['log_tipo'] = 'CREAR ECSERVICIOS';
			$logModel = new Administracion_Model_DbTable_Log();
			$logModel->insert($data);
		}
		header('Location: '.$this->route.''.'');
	}

	/**
     * Recibe un identificador  y Actualiza la informacion de un ecservicios  y redirecciona al listado de ecservicios.
     *
     * @return void.
     */
	public function updateAction(){
		$this->setLayout('blanco');
		$csrf = $this->_getSanitizedParam("csrf");
		if (Session::getInstance()->get('csrf')[$this->_getSanitizedParam("csrf_section")] == $csrf ) {
			$id = $this->_getSanitizedParam("id");
			$content = $this->mainModel->getById($id);
			if ($content->id) {
				$data = $this->getData();
					$this->mainModel->update($data,$id);
			}
			$data['id']=$id;
			$data['log_log'] = print_r($data,true);
			$data['log_tipo'] = 'EDITAR ECSERVICIOS';
			$logModel = new Administracion_Model_DbTable_Log();
			$logModel->insert($data);}
		header('Location: '.$this->route.''.'');
	}

	/**
     * Recibe un identificador  y elimina un ecservicios  y redirecciona al listado de ecservicios.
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
					$data['log_tipo'] = 'BORRAR ECSERVICIOS';
					$logModel = new Administracion_Model_DbTable_Log();
					$logModel->insert($data); }
			}
		}
		header('Location: '.$this->route.''.'');
	}

	/**
     * Recibe la informacion del formulario y la retorna en forma de array para la edicion y creacion de Ecservicios.
     *
     * @return array con toda la informacion recibida del formulario.
     */
	private function getData()
	{
		$data = array();
		if($this->_getSanitizedParam("codigointerno") == '' ) {
			$data['codigointerno'] = '0';
		} else {
			$data['codigointerno'] = $this->_getSanitizedParam("codigointerno");
		}
		$data['contrato'] = $this->_getSanitizedParam("contrato");
		$data['linea'] = $this->_getSanitizedParam("linea");
		if($this->_getSanitizedParam("tasa") == '' ) {
			$data['tasa'] = '0';
		} else {
			$data['tasa'] = $this->_getSanitizedParam("tasa");
		}
		$data['plazo'] = $this->_getSanitizedParam("plazo");
		$data['ctas_pendientes'] = $this->_getSanitizedParam("ctas_pendientes");
		if($this->_getSanitizedParam("monto") == '' ) {
			$data['monto'] = '0';
		} else {
			$data['monto'] = $this->_getSanitizedParam("monto");
		}
		$data['fcha_desembolso'] = $this->_getSanitizedParam("fcha_desembolso");
		$data['fcha_proxpago'] = $this->_getSanitizedParam("fcha_proxpago");
		$data['fcha_vence'] = $this->_getSanitizedParam("fcha_vence");
		if($this->_getSanitizedParam("cuota") == '' ) {
			$data['cuota'] = '0';
		} else {
			$data['cuota'] = $this->_getSanitizedParam("cuota");
		}
		if($this->_getSanitizedParam("saldo_actual") == '' ) {
			$data['saldo_actual'] = '0';
		} else {
			$data['saldo_actual'] = $this->_getSanitizedParam("saldo_actual");
		}
		$data['diasmora'] = $this->_getSanitizedParam("diasmora");
		$data['fecha_cargue'] = date(Y-m-d);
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
            if ($filters->codigointerno != '') {
                $filtros = $filtros." AND codigointerno LIKE '%".$filters->codigointerno."%'";
            }
            if ($filters->contrato != '') {
                $filtros = $filtros." AND contrato LIKE '%".$filters->contrato."%'";
            }
            if ($filters->linea != '') {
                $filtros = $filtros." AND linea LIKE '%".$filters->linea."%'";
            }
            if ($filters->tasa != '') {
                $filtros = $filtros." AND tasa LIKE '%".$filters->tasa."%'";
            }
            if ($filters->plazo != '') {
                $filtros = $filtros." AND plazo LIKE '%".$filters->plazo."%'";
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
					$parramsfilter['codigointerno'] =  $this->_getSanitizedParam("codigointerno");
					$parramsfilter['contrato'] =  $this->_getSanitizedParam("contrato");
					$parramsfilter['linea'] =  $this->_getSanitizedParam("linea");
					$parramsfilter['tasa'] =  $this->_getSanitizedParam("tasa");
					$parramsfilter['plazo'] =  $this->_getSanitizedParam("plazo");Session::getInstance()->set($this->namefilter, $parramsfilter);
        }
        if ($this->_getSanitizedParam("cleanfilter") == 1) {
            Session::getInstance()->set($this->namefilter, '');
            Session::getInstance()->set($this->namepageactual,1);
        }
    }
}
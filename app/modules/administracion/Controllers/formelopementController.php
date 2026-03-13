<?php
/**
* Controlador de Formelopement que permite la  creacion, edicion  y eliminacion de los Elopement del Sistema
*/
class Administracion_formelopementController extends Administracion_mainController
{
	/**
	 * $mainModel  instancia del modelo de  base de datos Elopement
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
	protected $_csrf_section = "administracion_formelopement";

	/**
	 * $namepages nombre de la pvariable en la cual se va a guardar  el numero de seccion en la paginacion del controlador
	 * @var string
	 */
	protected $namepages;



	/**
     * Inicializa las variables principales del controlador formelopement .
     *
     * @return void.
     */
	public function init()
	{
		$this->mainModel = new Administracion_Model_DbTable_Formelopement();
		$this->namefilter = "parametersfilterformelopement";
		$this->route = "/administracion/formelopement";
		$this->namepages ="pages_formelopement";
		$this->namepageactual ="page_actual_formelopement";
		$this->_view->route = $this->route;
		if(Session::getInstance()->get($this->namepages)){
			$this->pages = Session::getInstance()->get($this->namepages);
		} else {
			$this->pages = 20;
		}
		parent::init();
	}


	/**
     * Recibe la informacion y  muestra un listado de  Elopement con sus respectivos filtros.
     *
     * @return void.
     */
	public function indexAction()
	{
		$title = "Aministración de Elopement";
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
     * Genera la Informacion necesaria para editar o crear un  Elopement  y muestra su formulario
     *
     * @return void.
     */
	public function manageAction()
	{
		$this->_view->route = $this->route;
		$this->_csrf_section = "manage_formelopement_".date("YmdHis");
		$this->_csrf->generateCode($this->_csrf_section);
		$this->_view->csrf_section = $this->_csrf_section;
		$this->_view->csrf = Session::getInstance()->get('csrf')[$this->_csrf_section];
		$id = $this->_getSanitizedParam("id");
		if ($id > 0) {
			$content = $this->mainModel->getById($id);
			if($content->elopement_id){
				$this->_view->content = $content;
				$this->_view->routeform = $this->route."/update";
				$title = "Actualizar Elopement";
				$this->getLayout()->setTitle($title);
				$this->_view->titlesection = $title;
			}else{
				$this->_view->routeform = $this->route."/insert";
				$title = "Crear Elopement";
				$this->getLayout()->setTitle($title);
				$this->_view->titlesection = $title;
			}
		} else {
			$this->_view->routeform = $this->route."/insert";
			$title = "Crear Elopement";
			$this->getLayout()->setTitle($title);
			$this->_view->titlesection = $title;
		}
	}

	/**
     * Inserta la informacion de un Elopement  y redirecciona al listado de Elopement.
     *
     * @return void.
     */
	public function insertAction(){
		$this->setLayout('blanco');
		$csrf = $this->_getSanitizedParam("csrf");
		if (Session::getInstance()->get('csrf')[$this->_getSanitizedParam("csrf_section")] == $csrf ) {	
			$data = $this->getData();
			$id = $this->mainModel->insert($data);
			
			$data['elopement_id']= $id;
			$data['log_log'] = print_r($data,true);
			$data['log_tipo'] = 'CREAR ELOPEMENT';
			$logModel = new Administracion_Model_DbTable_Log();
			$logModel->insert($data);
		}
		header('Location: '.$this->route.''.'');
	}

	/**
     * Recibe un identificador  y Actualiza la informacion de un Elopement  y redirecciona al listado de Elopement.
     *
     * @return void.
     */
	public function updateAction(){
		$this->setLayout('blanco');
		$csrf = $this->_getSanitizedParam("csrf");
		if (Session::getInstance()->get('csrf')[$this->_getSanitizedParam("csrf_section")] == $csrf ) {
			$id = $this->_getSanitizedParam("id");
			$content = $this->mainModel->getById($id);
			if ($content->elopement_id) {
				$data = $this->getData();
					$this->mainModel->update($data,$id);
			}
			$data['elopement_id']=$id;
			$data['log_log'] = print_r($data,true);
			$data['log_tipo'] = 'EDITAR ELOPEMENT';
			$logModel = new Administracion_Model_DbTable_Log();
			$logModel->insert($data);}
		header('Location: '.$this->route.''.'');
	}

	/**
     * Recibe un identificador  y elimina un Elopement  y redirecciona al listado de Elopement.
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
					$data['log_tipo'] = 'BORRAR ELOPEMENT';
					$logModel = new Administracion_Model_DbTable_Log();
					$logModel->insert($data); }
			}
		}
		header('Location: '.$this->route.''.'');
	}

	/**
     * Recibe la informacion del formulario y la retorna en forma de array para la edicion y creacion de Formelopement.
     *
     * @return array con toda la informacion recibida del formulario.
     */
	private function getData()
	{
		$data = array();
		$data['elopement_resident'] = $this->_getSanitizedParam("elopement_resident");
		$data['elopement_date_admission'] = $this->_getSanitizedParam("elopement_date_admission");
		if($this->_getSanitizedParam("elopement_anger") == '' ) {
			$data['elopement_anger'] = '0';
		} else {
			$data['elopement_anger'] = $this->_getSanitizedParam("elopement_anger");
		}
		if($this->_getSanitizedParam("elopement_combativeness") == '' ) {
			$data['elopement_combativeness'] = '0';
		} else {
			$data['elopement_combativeness'] = $this->_getSanitizedParam("elopement_combativeness");
		}
		if($this->_getSanitizedParam("elopement_verbally") == '' ) {
			$data['elopement_verbally'] = '0';
		} else {
			$data['elopement_verbally'] = $this->_getSanitizedParam("elopement_verbally");
		}
		if($this->_getSanitizedParam("elopement_unsuccess") == '' ) {
			$data['elopement_unsuccess'] = '0';
		} else {
			$data['elopement_unsuccess'] = $this->_getSanitizedParam("elopement_unsuccess");
		}
		if($this->_getSanitizedParam("elopement_success") == '' ) {
			$data['elopement_success'] = '0';
		} else {
			$data['elopement_success'] = $this->_getSanitizedParam("elopement_success");
		}
		$data['elopement_date_location'] = $this->_getSanitizedParam("elopement_date_location");
		if($this->_getSanitizedParam("elopement_repeated") == '' ) {
			$data['elopement_repeated'] = '0';
		} else {
			$data['elopement_repeated'] = $this->_getSanitizedParam("elopement_repeated");
		}
		if($this->_getSanitizedParam("elopement_constant") == '' ) {
			$data['elopement_constant'] = '0';
		} else {
			$data['elopement_constant'] = $this->_getSanitizedParam("elopement_constant");
		}
		if($this->_getSanitizedParam("elopement_wendering") == '' ) {
			$data['elopement_wendering'] = '0';
		} else {
			$data['elopement_wendering'] = $this->_getSanitizedParam("elopement_wendering");
		}
		if($this->_getSanitizedParam("elopement_enviroment") == '' ) {
			$data['elopement_enviroment'] = '0';
		} else {
			$data['elopement_enviroment'] = $this->_getSanitizedParam("elopement_enviroment");
		}
		if($this->_getSanitizedParam("elopement_recreation") == '' ) {
			$data['elopement_recreation'] = '0';
		} else {
			$data['elopement_recreation'] = $this->_getSanitizedParam("elopement_recreation");
		}
		if($this->_getSanitizedParam("elopement_personalized") == '' ) {
			$data['elopement_personalized'] = '0';
		} else {
			$data['elopement_personalized'] = $this->_getSanitizedParam("elopement_personalized");
		}
		if($this->_getSanitizedParam("elopement_staff") == '' ) {
			$data['elopement_staff'] = '0';
		} else {
			$data['elopement_staff'] = $this->_getSanitizedParam("elopement_staff");
		}
		if($this->_getSanitizedParam("elopement_learning") == '' ) {
			$data['elopement_learning'] = '0';
		} else {
			$data['elopement_learning'] = $this->_getSanitizedParam("elopement_learning");
		}
		if($this->_getSanitizedParam("elopement_utilizing") == '' ) {
			$data['elopement_utilizing'] = '0';
		} else {
			$data['elopement_utilizing'] = $this->_getSanitizedParam("elopement_utilizing");
		}
		if($this->_getSanitizedParam("elopement_family") == '' ) {
			$data['elopement_family'] = '0';
		} else {
			$data['elopement_family'] = $this->_getSanitizedParam("elopement_family");
		}
		if($this->_getSanitizedParam("elopement_medication") == '' ) {
			$data['elopement_medication'] = '0';
		} else {
			$data['elopement_medication'] = $this->_getSanitizedParam("elopement_medication");
		}
		if($this->_getSanitizedParam("elopement_physician") == '' ) {
			$data['elopement_physician'] = '0';
		} else {
			$data['elopement_physician'] = $this->_getSanitizedParam("elopement_physician");
		}
		$data['elopement_other'] = $this->_getSanitizedParam("elopement_other");
		$data['elopement_date_completion'] = $this->_getSanitizedParam("elopement_date_completion");
		$data['elopement_signature'] = $this->_getSanitizedParam("elopement_signature");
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
            $parramsfilter = array();Session::getInstance()->set($this->namefilter, $parramsfilter);
        }
        if ($this->_getSanitizedParam("cleanfilter") == 1) {
            Session::getInstance()->set($this->namefilter, '');
            Session::getInstance()->set($this->namepageactual,1);
        }
    }
}
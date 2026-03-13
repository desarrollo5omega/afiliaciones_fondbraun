<?php
/**
* Controlador de Formpersonnelreportvtwo que permite la  creacion, edicion  y eliminacion de los formpersonnel del Sistema
*/
class Administracion_formpersonnelreportvtwoController extends Administracion_mainController
{
	/**
	 * $mainModel  instancia del modelo de  base de datos formpersonnel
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
	protected $_csrf_section = "administracion_formpersonnelreportvtwo";

	/**
	 * $namepages nombre de la pvariable en la cual se va a guardar  el numero de seccion en la paginacion del controlador
	 * @var string
	 */
	protected $namepages;



	/**
     * Inicializa las variables principales del controlador formpersonnelreportvtwo .
     *
     * @return void.
     */
	public function init()
	{
		$this->mainModel = new Administracion_Model_DbTable_Formpersonnelreportvtwo();
		$this->namefilter = "parametersfilterformpersonnelreportvtwo";
		$this->route = "/administracion/formpersonnelreportvtwo";
		$this->namepages ="pages_formpersonnelreportvtwo";
		$this->namepageactual ="page_actual_formpersonnelreportvtwo";
		$this->_view->route = $this->route;
		if(Session::getInstance()->get($this->namepages)){
			$this->pages = Session::getInstance()->get($this->namepages);
		} else {
			$this->pages = 20;
		}
		parent::init();
	}


	/**
     * Recibe la informacion y  muestra un listado de  formpersonnel con sus respectivos filtros.
     *
     * @return void.
     */
	public function indexAction()
	{
		$title = "Aministración de formpersonnel";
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
     * Genera la Informacion necesaria para editar o crear un  formpersonnel  y muestra su formulario
     *
     * @return void.
     */
	public function manageAction()
	{
		$this->_view->route = $this->route;
		$this->_csrf_section = "manage_formpersonnelreportvtwo_".date("YmdHis");
		$this->_csrf->generateCode($this->_csrf_section);
		$this->_view->csrf_section = $this->_csrf_section;
		$this->_view->csrf = Session::getInstance()->get('csrf')[$this->_csrf_section];
		$id = $this->_getSanitizedParam("id");
		if ($id > 0) {
			$content = $this->mainModel->getById($id);
			if($content->lic_id){
				$this->_view->content = $content;
				$this->_view->routeform = $this->route."/update";
				$title = "Actualizar formpersonnel";
				$this->getLayout()->setTitle($title);
				$this->_view->titlesection = $title;
			}else{
				$this->_view->routeform = $this->route."/insert";
				$title = "Crear formpersonnel";
				$this->getLayout()->setTitle($title);
				$this->_view->titlesection = $title;
			}
		} else {
			$this->_view->routeform = $this->route."/insert";
			$title = "Crear formpersonnel";
			$this->getLayout()->setTitle($title);
			$this->_view->titlesection = $title;
		}
	}

	/**
     * Inserta la informacion de un formpersonnel  y redirecciona al listado de formpersonnel.
     *
     * @return void.
     */
	public function insertAction(){
		$this->setLayout('blanco');
		$csrf = $this->_getSanitizedParam("csrf");
		if (Session::getInstance()->get('csrf')[$this->_getSanitizedParam("csrf_section")] == $csrf ) {	
			$data = $this->getData();
			$id = $this->mainModel->insert($data);
			
			$data['lic_id']= $id;
			$data['log_log'] = print_r($data,true);
			$data['log_tipo'] = 'CREAR FORMPERSONNEL';
			$logModel = new Administracion_Model_DbTable_Log();
			$logModel->insert($data);
		}
		header('Location: '.$this->route.''.'');
	}

	/**
     * Recibe un identificador  y Actualiza la informacion de un formpersonnel  y redirecciona al listado de formpersonnel.
     *
     * @return void.
     */
	public function updateAction(){
		$this->setLayout('blanco');
		$csrf = $this->_getSanitizedParam("csrf");
		if (Session::getInstance()->get('csrf')[$this->_getSanitizedParam("csrf_section")] == $csrf ) {
			$id = $this->_getSanitizedParam("id");
			$content = $this->mainModel->getById($id);
			if ($content->lic_id) {
				$data = $this->getData();
					$this->mainModel->update($data,$id);
			}
			$data['lic_id']=$id;
			$data['log_log'] = print_r($data,true);
			$data['log_tipo'] = 'EDITAR FORMPERSONNEL';
			$logModel = new Administracion_Model_DbTable_Log();
			$logModel->insert($data);}
		header('Location: '.$this->route.''.'');
	}

	/**
     * Recibe un identificador  y elimina un formpersonnel  y redirecciona al listado de formpersonnel.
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
					$data['log_tipo'] = 'BORRAR FORMPERSONNEL';
					$logModel = new Administracion_Model_DbTable_Log();
					$logModel->insert($data); }
			}
		}
		header('Location: '.$this->route.''.'');
	}

	/**
     * Recibe la informacion del formulario y la retorna en forma de array para la edicion y creacion de Formpersonnelreportvtwo.
     *
     * @return array con toda la informacion recibida del formulario.
     */
	private function getData()
	{
		$data = array();
		$data['lica_id_employee'] = $this->_getSanitizedParam("lica_id_employee");
		$data['lica_name'] = $this->_getSanitizedParam("lica_name");
		$data['lica_date'] = $this->_getSanitizedParam("lica_date");
		$data['lica_job'] = $this->_getSanitizedParam("lica_job");
		$data['lica_dutya_days'] = $this->_getSanitizedParam("lica_dutya_days");
		$data['lica_dutya_from'] = $this->_getSanitizedParam("lica_dutya_from");
		$data['lica_dutya_to'] = $this->_getSanitizedParam("lica_dutya_to");
		$data['lica_dutyb_days'] = $this->_getSanitizedParam("lica_dutyb_days");
		$data['lica_dutyb_from'] = $this->_getSanitizedParam("lica_dutyb_from");
		$data['lica_dutyb_to'] = $this->_getSanitizedParam("lica_dutyb_to");
		$data['lica_dutyc_days'] = $this->_getSanitizedParam("lica_dutyc_days");
		$data['lica_dutyc_from'] = $this->_getSanitizedParam("lica_dutyc_from");
		$data['lica_dutyc_to'] = $this->_getSanitizedParam("lica_dutyc_to");
		if($this->_getSanitizedParam("lica_file") == '' ) {
			$data['lica_file'] = '0';
		} else {
			$data['lica_file'] = $this->_getSanitizedParam("lica_file");
		}
		$data['licb_name'] = $this->_getSanitizedParam("licb_name");
		$data['licb_date'] = $this->_getSanitizedParam("licb_date");
		$data['licb_job'] = $this->_getSanitizedParam("licb_job");
		$data['licb_dutya_days'] = $this->_getSanitizedParam("licb_dutya_days");
		$data['licb_dutya_from'] = $this->_getSanitizedParam("licb_dutya_from");
		$data['licb_dutya_to'] = $this->_getSanitizedParam("licb_dutya_to");
		$data['licb_dutyb_days'] = $this->_getSanitizedParam("licb_dutyb_days");
		$data['licb_dutyb_from'] = $this->_getSanitizedParam("licb_dutyb_from");
		$data['licb_dutyb_to'] = $this->_getSanitizedParam("licb_dutyb_to");
		$data['licb_dutyc_days'] = $this->_getSanitizedParam("licb_dutyc_days");
		$data['licb_dutyc_from'] = $this->_getSanitizedParam("licb_dutyc_from");
		$data['licb_dutyc_to'] = $this->_getSanitizedParam("licb_dutyc_to");
		if($this->_getSanitizedParam("licb_file") == '' ) {
			$data['licb_file'] = '0';
		} else {
			$data['licb_file'] = $this->_getSanitizedParam("licb_file");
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
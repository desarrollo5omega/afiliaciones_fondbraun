<?php
/**
* Controlador de Archivoscarga que permite la  creacion, edicion  y eliminacion de los archivoscarga del Sistema
*/
class Administracion_archivoscargaController extends Administracion_mainController
{
	/**
	 * $mainModel  instancia del modelo de  base de datos archivoscarga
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
	protected $_csrf_section = "administracion_archivoscarga";

	/**
	 * $namepages nombre de la pvariable en la cual se va a guardar  el numero de seccion en la paginacion del controlador
	 * @var string
	 */
	protected $namepages;



	/**
     * Inicializa las variables principales del controlador archivoscarga .
     *
     * @return void.
     */
	public function init()
	{
		$this->mainModel = new Administracion_Model_DbTable_Archivoscarga();
		$this->namefilter = "parametersfilterarchivoscarga";
		$this->route = "/administracion/archivoscarga";
		$this->namepages ="pages_archivoscarga";
		$this->namepageactual ="page_actual_archivoscarga";
		$this->_view->route = $this->route;
		if(Session::getInstance()->get($this->namepages)){
			$this->pages = Session::getInstance()->get($this->namepages);
		} else {
			$this->pages = 20;
		}
		parent::init();
	}


	/**
     * Recibe la informacion y  muestra un listado de  archivoscarga con sus respectivos filtros.
     *
     * @return void.
     */
	public function indexAction()
	{
		$title = "Aministración de archivoscarga";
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
     * Genera la Informacion necesaria para editar o crear un  archivoscarga  y muestra su formulario
     *
     * @return void.
     */
	public function manageAction()
	{
		$this->_view->route = $this->route;
		$this->_csrf_section = "manage_archivoscarga_".date("YmdHis");
		$this->_csrf->generateCode($this->_csrf_section);
		$this->_view->csrf_section = $this->_csrf_section;
		$this->_view->csrf = Session::getInstance()->get('csrf')[$this->_csrf_section];
		$id = $this->_getSanitizedParam("id");
		if ($id > 0) {
			$content = $this->mainModel->getById($id);
			if($content->id){
				$this->_view->content = $content;
				$this->_view->routeform = $this->route."/update";
				$title = "Actualizar archivoscarga";
				$this->getLayout()->setTitle($title);
				$this->_view->titlesection = $title;
			}else{
				$this->_view->routeform = $this->route."/insert";
				$title = "Crear archivoscarga";
				$this->getLayout()->setTitle($title);
				$this->_view->titlesection = $title;
			}
		} else {
			$this->_view->routeform = $this->route."/insert";
			$title = "Crear archivoscarga";
			$this->getLayout()->setTitle($title);
			$this->_view->titlesection = $title;
		}
	}

	/**
     * Inserta la informacion de un archivoscarga  y redirecciona al listado de archivoscarga.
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
			$data['log_tipo'] = 'CREAR ARCHIVOSCARGA';
			$logModel = new Administracion_Model_DbTable_Log();
			$logModel->insert($data);
		}
		header('Location: '.$this->route.''.'');
	}

	/**
     * Recibe un identificador  y Actualiza la informacion de un archivoscarga  y redirecciona al listado de archivoscarga.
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
			$data['log_tipo'] = 'EDITAR ARCHIVOSCARGA';
			$logModel = new Administracion_Model_DbTable_Log();
			$logModel->insert($data);}
		header('Location: '.$this->route.''.'');
	}

	/**
     * Recibe un identificador  y elimina un archivoscarga  y redirecciona al listado de archivoscarga.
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
					$data['log_tipo'] = 'BORRAR ARCHIVOSCARGA';
					$logModel = new Administracion_Model_DbTable_Log();
					$logModel->insert($data); }
			}
		}
		header('Location: '.$this->route.''.'');
	}

	/**
     * Recibe la informacion del formulario y la retorna en forma de array para la edicion y creacion de Archivoscarga.
     *
     * @return array con toda la informacion recibida del formulario.
     */
	private function getData()
	{
		$data = array();
		$data['tipo_archivo'] = $this->_getSanitizedParam("tipo_archivo");
		$data['periodo_tipo'] = $this->_getSanitizedParam("periodo_tipo");
		$data['mes_periodo'] = $this->_getSanitizedParam("mes_periodo");
		$data['fecha_carga'] = $this->_getSanitizedParam("fecha_carga");
		$data['nombre_archivo'] = $this->_getSanitizedParam("nombre_archivo");
		if($this->_getSanitizedParam("usuario_id") == '' ) {
			$data['usuario_id'] = '0';
		} else {
			$data['usuario_id'] = $this->_getSanitizedParam("usuario_id");
		}
		if($this->_getSanitizedParam("registros_procesados") == '' ) {
			$data['registros_procesados'] = '0';
		} else {
			$data['registros_procesados'] = $this->_getSanitizedParam("registros_procesados");
		}
		$data['estado'] = $this->_getSanitizedParam("estado");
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
            if ($filters->tipo_archivo != '') {
                $filtros = $filtros." AND tipo_archivo LIKE '%".$filters->tipo_archivo."%'";
            }
            if ($filters->periodo_tipo != '') {
                $filtros = $filtros." AND periodo_tipo LIKE '%".$filters->periodo_tipo."%'";
            }
            if ($filters->mes_periodo != '') {
                $filtros = $filtros." AND mes_periodo LIKE '%".$filters->mes_periodo."%'";
            }
            if ($filters->fecha_carga != '') {
                $filtros = $filtros." AND fecha_carga LIKE '%".$filters->fecha_carga."%'";
            }
            if ($filters->nombre_archivo != '') {
                $filtros = $filtros." AND nombre_archivo LIKE '%".$filters->nombre_archivo."%'";
            }
            if ($filters->usuario_id != '') {
                $filtros = $filtros." AND usuario_id LIKE '%".$filters->usuario_id."%'";
            }
            if ($filters->registros_procesados != '') {
                $filtros = $filtros." AND registros_procesados LIKE '%".$filters->registros_procesados."%'";
            }
            if ($filters->estado != '') {
                $filtros = $filtros." AND estado LIKE '%".$filters->estado."%'";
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
					$parramsfilter['tipo_archivo'] =  $this->_getSanitizedParam("tipo_archivo");
					$parramsfilter['periodo_tipo'] =  $this->_getSanitizedParam("periodo_tipo");
					$parramsfilter['mes_periodo'] =  $this->_getSanitizedParam("mes_periodo");
					$parramsfilter['fecha_carga'] =  $this->_getSanitizedParam("fecha_carga");
					$parramsfilter['nombre_archivo'] =  $this->_getSanitizedParam("nombre_archivo");
					$parramsfilter['usuario_id'] =  $this->_getSanitizedParam("usuario_id");
					$parramsfilter['registros_procesados'] =  $this->_getSanitizedParam("registros_procesados");
					$parramsfilter['estado'] =  $this->_getSanitizedParam("estado");Session::getInstance()->set($this->namefilter, $parramsfilter);
        }
        if ($this->_getSanitizedParam("cleanfilter") == 1) {
            Session::getInstance()->set($this->namefilter, '');
            Session::getInstance()->set($this->namepageactual,1);
        }
    }
}
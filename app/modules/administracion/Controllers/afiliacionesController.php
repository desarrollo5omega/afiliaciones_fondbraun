<?php
/**
* Controlador de Afiliaciones que permite la  creacion, edicion  y eliminacion de los Afiliacion del Sistema
*/
class Administracion_afiliacionesController extends Administracion_mainController
{
	/**
	 * $mainModel  instancia del modelo de  base de datos Afiliacion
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
	protected $_csrf_section = "administracion_afiliaciones";

	/**
	 * $namepages nombre de la pvariable en la cual se va a guardar  el numero de seccion en la paginacion del controlador
	 * @var string
	 */
	protected $namepages;



	/**
     * Inicializa las variables principales del controlador afiliaciones .
     *
     * @return void.
     */
	public function init()
	{
		$this->mainModel = new Administracion_Model_DbTable_Afiliaciones();
		$this->namefilter = "parametersfilterafiliaciones";
		$this->route = "/administracion/afiliaciones";
		$this->namepages ="pages_afiliaciones";
		$this->namepageactual ="page_actual_afiliaciones";
		$this->_view->route = $this->route;
		if(Session::getInstance()->get($this->namepages)){
			$this->pages = Session::getInstance()->get($this->namepages);
		} else {
			$this->pages = 20;
		}
		parent::init();
	}


	/**
     * Recibe la informacion y  muestra un listado de  Afiliacion con sus respectivos filtros.
     *
     * @return void.
     */
	public function indexAction()
	{
		$title = "Aministración de Afiliacion";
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
     * Genera la Informacion necesaria para editar o crear un  Afiliacion  y muestra su formulario
     *
     * @return void.
     */
	public function manageAction()
	{
		$this->_view->route = $this->route;
		$this->_csrf_section = "manage_afiliaciones_".date("YmdHis");
		$this->_csrf->generateCode($this->_csrf_section);
		$this->_view->csrf_section = $this->_csrf_section;
		$this->_view->csrf = Session::getInstance()->get('csrf')[$this->_csrf_section];
		$id = $this->_getSanitizedParam("id");
		if ($id > 0) {
			$content = $this->mainModel->getById($id);
			if($content->af_id){
				$this->_view->content = $content;
				$this->_view->routeform = $this->route."/update";
				$title = "Actualizar Afiliacion";
				$this->getLayout()->setTitle($title);
				$this->_view->titlesection = $title;
			}else{
				$this->_view->routeform = $this->route."/insert";
				$title = "Crear Afiliacion";
				$this->getLayout()->setTitle($title);
				$this->_view->titlesection = $title;
			}
		} else {
			$this->_view->routeform = $this->route."/insert";
			$title = "Crear Afiliacion";
			$this->getLayout()->setTitle($title);
			$this->_view->titlesection = $title;
		}
	}

	/**
     * Inserta la informacion de un Afiliacion  y redirecciona al listado de Afiliacion.
     *
     * @return void.
     */
	public function insertAction(){
		$this->setLayout('blanco');
		$csrf = $this->_getSanitizedParam("csrf");
		if (Session::getInstance()->get('csrf')[$this->_getSanitizedParam("csrf_section")] == $csrf ) {	
			$data = $this->getData();
			$id = $this->mainModel->insert($data);
			
			$data['af_id']= $id;
			$data['log_log'] = print_r($data,true);
			$data['log_tipo'] = 'CREAR AFILIACION';
			$logModel = new Administracion_Model_DbTable_Log();
			$logModel->insert($data);
		}
		header('Location: '.$this->route.''.'');
	}

	/**
     * Recibe un identificador  y Actualiza la informacion de un Afiliacion  y redirecciona al listado de Afiliacion.
     *
     * @return void.
     */
	public function updateAction(){
		$this->setLayout('blanco');
		$csrf = $this->_getSanitizedParam("csrf");
		if (Session::getInstance()->get('csrf')[$this->_getSanitizedParam("csrf_section")] == $csrf ) {
			$id = $this->_getSanitizedParam("id");
			$content = $this->mainModel->getById($id);
			if ($content->af_id) {
				$data = $this->getData();
					$this->mainModel->update($data,$id);
			}
			$data['af_id']=$id;
			$data['log_log'] = print_r($data,true);
			$data['log_tipo'] = 'EDITAR AFILIACION';
			$logModel = new Administracion_Model_DbTable_Log();
			$logModel->insert($data);}
		header('Location: '.$this->route.''.'');
	}

	/**
     * Recibe un identificador  y elimina un Afiliacion  y redirecciona al listado de Afiliacion.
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
					$data['log_tipo'] = 'BORRAR AFILIACION';
					$logModel = new Administracion_Model_DbTable_Log();
					$logModel->insert($data); }
			}
		}
		header('Location: '.$this->route.''.'');
	}

	/**
     * Recibe la informacion del formulario y la retorna en forma de array para la edicion y creacion de Afiliaciones.
     *
     * @return array con toda la informacion recibida del formulario.
     */
	private function getData()
	{
		$data = array();
		$data['af_nombres'] = $this->_getSanitizedParam("af_nombres");
		$data['af_apellidos'] = $this->_getSanitizedParam("af_apellidos");
		$data['af_fecha_nacimiento'] = $this->_getSanitizedParam("af_fecha_nacimiento");
		if($this->_getSanitizedParam("af_lugar_nacimiento") == '' ) {
			$data['af_lugar_nacimiento'] = '0';
		} else {
			$data['af_lugar_nacimiento'] = $this->_getSanitizedParam("af_lugar_nacimiento");
		}
		if($this->_getSanitizedParam("af_departamento") == '' ) {
			$data['af_departamento'] = '0';
		} else {
			$data['af_departamento'] = $this->_getSanitizedParam("af_departamento");
		}
		$data['af_direccion_domicilio'] = $this->_getSanitizedParam("af_direccion_domicilio");
		if($this->_getSanitizedParam("af_lugar_domicilio") == '' ) {
			$data['af_lugar_domicilio'] = '0';
		} else {
			$data['af_lugar_domicilio'] = $this->_getSanitizedParam("af_lugar_domicilio");
		}
		$data['af_correo_personal'] = $this->_getSanitizedParam("af_correo_personal");
		$data['af_nivel_escolaridad'] = $this->_getSanitizedParam("af_nivel_escolaridad");
		$data['af_profesion'] = $this->_getSanitizedParam("af_profesion");
		$data['af_num_documento'] = $this->_getSanitizedParam("af_num_documento");
		$data['af_tipo_documento'] = $this->_getSanitizedParam("af_tipo_documento");
		$data['af_fecha_expedicion'] = $this->_getSanitizedParam("af_fecha_expedicion");
		if($this->_getSanitizedParam("af_lugar_expedicion") == '' ) {
			$data['af_lugar_expedicion'] = '0';
		} else {
			$data['af_lugar_expedicion'] = $this->_getSanitizedParam("af_lugar_expedicion");
		}
		$data['af_estrato'] = $this->_getSanitizedParam("af_estrato");
		$data['af_cafebeza_familia'] = $this->_getSanitizedParam("af_cafebeza_familia");
		$data['af_barrio'] = $this->_getSanitizedParam("af_barrio");
		$data['af_nacionalidad'] = $this->_getSanitizedParam("af_nacionalidad");
		$data['af_celular'] = $this->_getSanitizedParam("af_celular");
		$data['af_estado_civil'] = $this->_getSanitizedParam("af_estado_civil");
		$data['af_genero'] = $this->_getSanitizedParam("af_genero");
		$data['af_telefono_fijo'] = $this->_getSanitizedParam("af_telefono_fijo");
		$data['af_nombre_empresa'] = $this->_getSanitizedParam("af_nombre_empresa");
		$data['af_fecha_ingreso'] = $this->_getSanitizedParam("af_fecha_ingreso");
		$data['af_direccion_empresa'] = $this->_getSanitizedParam("af_direccion_empresa");
		if($this->_getSanitizedParam("af_correo_empresa") == '' ) {
			$data['af_correo_empresa'] = '0';
		} else {
			$data['af_correo_empresa'] = $this->_getSanitizedParam("af_correo_empresa");
		}
		$data['af_telefono_empresa'] = $this->_getSanitizedParam("af_telefono_empresa");
		$data['af_cargo'] = $this->_getSanitizedParam("af_cargo");
		$data['af_tipo_contrato'] = $this->_getSanitizedParam("af_tipo_contrato");
		$data['af_pep_expuesta'] = $this->_getSanitizedParam("af_pep_expuesta");
		$data['af_pep_recursos'] = $this->_getSanitizedParam("af_pep_recursos");
		$data['af_pep_familiares'] = $this->_getSanitizedParam("af_pep_familiares");
		$data['af_pep_descripcion'] = $this->_getSanitizedParam("af_pep_descripcion");
		$data['af_banco_nomina'] = $this->_getSanitizedParam("af_banco_nomina");
		$data['af_tipo_nomina'] = $this->_getSanitizedParam("af_tipo_nomina");
		$data['af_num_nomina'] = $this->_getSanitizedParam("af_num_nomina");
		if($this->_getSanitizedParam("af_salario_basico") == '' ) {
			$data['af_salario_basico'] = '0';
		} else {
			$data['af_salario_basico'] = $this->_getSanitizedParam("af_salario_basico");
		}
		if($this->_getSanitizedParam("af_adicional_basico") == '' ) {
			$data['af_adicional_basico'] = '0';
		} else {
			$data['af_adicional_basico'] = $this->_getSanitizedParam("af_adicional_basico");
		}
		if($this->_getSanitizedParam("af_salario_promedio") == '' ) {
			$data['af_salario_promedio'] = '0';
		} else {
			$data['af_salario_promedio'] = $this->_getSanitizedParam("af_salario_promedio");
		}
		if($this->_getSanitizedParam("af_otros_ingresos") == '' ) {
			$data['af_otros_ingresos'] = '0';
		} else {
			$data['af_otros_ingresos'] = $this->_getSanitizedParam("af_otros_ingresos");
		}
		$data['af_otro_descripcion'] = $this->_getSanitizedParam("af_otro_descripcion");
		if($this->_getSanitizedParam("af_activos") == '' ) {
			$data['af_activos'] = '0';
		} else {
			$data['af_activos'] = $this->_getSanitizedParam("af_activos");
		}
		if($this->_getSanitizedParam("af_pasivos") == '' ) {
			$data['af_pasivos'] = '0';
		} else {
			$data['af_pasivos'] = $this->_getSanitizedParam("af_pasivos");
		}
		if($this->_getSanitizedParam("af_patrimonio") == '' ) {
			$data['af_patrimonio'] = '0';
		} else {
			$data['af_patrimonio'] = $this->_getSanitizedParam("af_patrimonio");
		}
		$data['af_moneda_extranjera'] = $this->_getSanitizedParam("af_moneda_extranjera");
		$data['af_me_cuales'] = $this->_getSanitizedParam("af_me_cuales");
		$data['af_cuenta_extranjera'] = $this->_getSanitizedParam("af_cuenta_extranjera");
		$data['af_ext_banco'] = $this->_getSanitizedParam("af_ext_banco");
		$data['af_ext_numcuenta'] = $this->_getSanitizedParam("af_ext_numcuenta");
		$data['af_ext_moneda'] = $this->_getSanitizedParam("af_ext_moneda");
		$data['af_ext_ciudad'] = $this->_getSanitizedParam("af_ext_ciudad");
		$data['af_ext_pais'] = $this->_getSanitizedParam("af_ext_pais");
		if($this->_getSanitizedParam("af_desc_mensual") == '' ) {
			$data['af_desc_mensual'] = '0';
		} else {
			$data['af_desc_mensual'] = $this->_getSanitizedParam("af_desc_mensual");
		}
		$data['af_desc_fecha'] = $this->_getSanitizedParam("af_desc_fecha");
		$data['af_archivo_cedula'] = $this->_getSanitizedParam("af_archivo_cedula");
		$data['af_archivo_constancia'] = $this->_getSanitizedParam("af_archivo_constancia");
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
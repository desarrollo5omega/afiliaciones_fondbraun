<?php
/**
* Controlador de Formarizona que permite la  creacion, edicion  y eliminacion de los formarizona del Sistema
*/
class Administracion_formarizonaController extends Administracion_mainController
{
	/**
	 * $mainModel  instancia del modelo de  base de datos formarizona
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
	protected $_csrf_section = "administracion_formarizona";

	/**
	 * $namepages nombre de la pvariable en la cual se va a guardar  el numero de seccion en la paginacion del controlador
	 * @var string
	 */
	protected $namepages;



	/**
     * Inicializa las variables principales del controlador formarizona .
     *
     * @return void.
     */
	public function init()
	{
		$this->mainModel = new Administracion_Model_DbTable_Formarizona();
		$this->namefilter = "parametersfilterformarizona";
		$this->route = "/administracion/formarizona";
		$this->namepages ="pages_formarizona";
		$this->namepageactual ="page_actual_formarizona";
		$this->_view->route = $this->route;
		if(Session::getInstance()->get($this->namepages)){
			$this->pages = Session::getInstance()->get($this->namepages);
		} else {
			$this->pages = 20;
		}
		parent::init();
	}


	/**
     * Recibe la informacion y  muestra un listado de  formarizona con sus respectivos filtros.
     *
     * @return void.
     */
	public function indexAction()
	{
		$title = "Aministración de formarizona";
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
     * Genera la Informacion necesaria para editar o crear un  formarizona  y muestra su formulario
     *
     * @return void.
     */
	public function manageAction()
	{
		$this->_view->route = $this->route;
		$this->_csrf_section = "manage_formarizona_".date("YmdHis");
		$this->_csrf->generateCode($this->_csrf_section);
		$this->_view->csrf_section = $this->_csrf_section;
		$this->_view->csrf = Session::getInstance()->get('csrf')[$this->_csrf_section];
		$id = $this->_getSanitizedParam("id");
		if ($id > 0) {
			$content = $this->mainModel->getById($id);
			if($content->arizona_id){
				$this->_view->content = $content;
				$this->_view->routeform = $this->route."/update";
				$title = "Actualizar formarizona";
				$this->getLayout()->setTitle($title);
				$this->_view->titlesection = $title;
			}else{
				$this->_view->routeform = $this->route."/insert";
				$title = "Crear formarizona";
				$this->getLayout()->setTitle($title);
				$this->_view->titlesection = $title;
			}
		} else {
			$this->_view->routeform = $this->route."/insert";
			$title = "Crear formarizona";
			$this->getLayout()->setTitle($title);
			$this->_view->titlesection = $title;
		}
	}

	/**
     * Inserta la informacion de un formarizona  y redirecciona al listado de formarizona.
     *
     * @return void.
     */
	public function insertAction(){
		$this->setLayout('blanco');
		$csrf = $this->_getSanitizedParam("csrf");
		if (Session::getInstance()->get('csrf')[$this->_getSanitizedParam("csrf_section")] == $csrf ) {	
			$data = $this->getData();
			$id = $this->mainModel->insert($data);
			
			$data['arizona_id']= $id;
			$data['log_log'] = print_r($data,true);
			$data['log_tipo'] = 'CREAR FORMARIZONA';
			$logModel = new Administracion_Model_DbTable_Log();
			$logModel->insert($data);
		}
		header('Location: '.$this->route.''.'');
	}

	/**
     * Recibe un identificador  y Actualiza la informacion de un formarizona  y redirecciona al listado de formarizona.
     *
     * @return void.
     */
	public function updateAction(){
		$this->setLayout('blanco');
		$csrf = $this->_getSanitizedParam("csrf");
		if (Session::getInstance()->get('csrf')[$this->_getSanitizedParam("csrf_section")] == $csrf ) {
			$id = $this->_getSanitizedParam("id");
			$content = $this->mainModel->getById($id);
			if ($content->arizona_id) {
				$data = $this->getData();
					$this->mainModel->update($data,$id);
			}
			$data['arizona_id']=$id;
			$data['log_log'] = print_r($data,true);
			$data['log_tipo'] = 'EDITAR FORMARIZONA';
			$logModel = new Administracion_Model_DbTable_Log();
			$logModel->insert($data);}
		header('Location: '.$this->route.''.'');
	}

	/**
     * Recibe un identificador  y elimina un formarizona  y redirecciona al listado de formarizona.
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
					$data['log_tipo'] = 'BORRAR FORMARIZONA';
					$logModel = new Administracion_Model_DbTable_Log();
					$logModel->insert($data); }
			}
		}
		header('Location: '.$this->route.''.'');
	}

	/**
     * Recibe la informacion del formulario y la retorna en forma de array para la edicion y creacion de Formarizona.
     *
     * @return array con toda la informacion recibida del formulario.
     */
	private function getData()
	{
		$data = array();
		$data['arizona_ambulatory'] = $this->_getSanitizedParam("arizona_ambulatory");
		$data['arizona_behavorial'] = $this->_getSanitizedParam("arizona_behavorial");
		$data['arizona_brising'] = $this->_getSanitizedParam("arizona_brising");
		$data['arizona_cane'] = $this->_getSanitizedParam("arizona_cane");
		$data['arizona_cog_bed'] = $this->_getSanitizedParam("arizona_cog_bed");
		$data['arizona_cog_dressing'] = $this->_getSanitizedParam("arizona_cog_dressing");
		$data['arizona_cog_glasses'] = $this->_getSanitizedParam("arizona_cog_glasses");
		$data['arizona_cog_hearing'] = $this->_getSanitizedParam("arizona_cog_hearing");
		$data['arizona_cog_laundry'] = $this->_getSanitizedParam("arizona_cog_laundry");
		$data['arizona_cog_other_two'] = $this->_getSanitizedParam("arizona_cog_other_two");
		$data['arizona_cog_shoes'] = $this->_getSanitizedParam("arizona_cog_shoes");
		$data['arizona_cog_writing'] = $this->_getSanitizedParam("arizona_cog_writing");
		$data['arizona_diagnoses'] = $this->_getSanitizedParam("arizona_diagnoses");
		$data['arizona_form_date'] = $this->_getSanitizedParam("arizona_form_date");
		$data['arizona_hours'] = $this->_getSanitizedParam("arizona_hours");
		$data['arizona_hoyer'] = $this->_getSanitizedParam("arizona_hoyer");
		$data['arizona_medication'] = $this->_getSanitizedParam("arizona_medication");
		$data['arizona_physchological'] = $this->_getSanitizedParam("arizona_physchological");
		$data['arizona_planned'] = $this->_getSanitizedParam("arizona_planned");
		$data['arizona_request'] = $this->_getSanitizedParam("arizona_request");
		$data['arizona_skincheck_coordinates'] = $this->_getSanitizedParam("arizona_skincheck_coordinates");
		$data['arizona_skincheck_date'] = $this->_getSanitizedParam("arizona_skincheck_date");
		$data['arizona_skincheck_date_input'] = $this->_getSanitizedParam("arizona_skincheck_date_input");
		$data['arizona_skincheck_details'] = $this->_getSanitizedParam("arizona_skincheck_details");
		$data['arizona_skincheck_image'] = $this->_getSanitizedParam("arizona_skincheck_image");
		$data['arizona_skincheckcode'] = $this->_getSanitizedParam("arizona_skincheckcode");
		$data['arizona_skincheckcolor'] = $this->_getSanitizedParam("arizona_skincheckcolor");
		$data['arizona_skincheckmoisure'] = $this->_getSanitizedParam("arizona_skincheckmoisure");
		$data['arizona_skinchecktemperature'] = $this->_getSanitizedParam("arizona_skinchecktemperature");
		$data['arizona_skincheckturgor'] = $this->_getSanitizedParam("arizona_skincheckturgor");
		$data['arizona_skincheckurl'] = $this->_getSanitizedParam("arizona_skincheckurl");
		$data['arizona_sugeries'] = $this->_getSanitizedParam("arizona_sugeries");
		$data['arizona_text_cane'] = $this->_getSanitizedParam("arizona_text_cane");
		$data['arizona_text_hoyer'] = $this->_getSanitizedParam("arizona_text_hoyer");
		$data['arizona_text_walker'] = $this->_getSanitizedParam("arizona_text_walker");
		$data['arizona_text_wheel'] = $this->_getSanitizedParam("arizona_text_wheel");
		$data['arizona_treatment'] = $this->_getSanitizedParam("arizona_treatment");
		$data['arizona_walker'] = $this->_getSanitizedParam("arizona_walker");
		$data['arizona_wheel'] = $this->_getSanitizedParam("arizona_wheel");
		$data['arizona_resident_id'] = $this->_getSanitizedParam("arizona_resident_id");
		$data['arizona_service_date'] = $this->_getSanitizedParam("arizona_service_date");
		$data['arizona_dob'] = $this->_getSanitizedParam("arizona_dob");
		$data['arizona_date_admission'] = $this->_getSanitizedParam("arizona_date_admission");
		$data['arizona_assessment'] = $this->_getSanitizedParam("arizona_assessment");
		$data['arizona_pcp'] = $this->_getSanitizedParam("arizona_pcp");
		$data['arizona_address'] = $this->_getSanitizedParam("arizona_address");
		$data['arizona_phone'] = $this->_getSanitizedParam("arizona_phone");
		$data['arizona_food_allergies'] = $this->_getSanitizedParam("arizona_food_allergies");
		$data['arizona_drugs_allergies'] = $this->_getSanitizedParam("arizona_drugs_allergies");
		$data['arizona_level_care'] = $this->_getSanitizedParam("arizona_level_care");
		$data['arizona_text_level_care'] = $this->_getSanitizedParam("arizona_text_level_care");
		$data['arizona_weight'] = $this->_getSanitizedParam("arizona_weight");
		$data['arizona_height'] = $this->_getSanitizedParam("arizona_height");
		$data['arizona_hp'] = $this->_getSanitizedParam("arizona_hp");
		$data['arizona_pulse'] = $this->_getSanitizedParam("arizona_pulse");
		$data['arizona_resp'] = $this->_getSanitizedParam("arizona_resp");
		$data['arizona_oxy'] = $this->_getSanitizedParam("arizona_oxy");
		$data['arizona_temp'] = $this->_getSanitizedParam("arizona_temp");
		$data['arizona_level_adl'] = $this->_getSanitizedParam("arizona_level_adl");
		$data['arizona_text_level_adl'] = $this->_getSanitizedParam("arizona_text_level_adl");
		$data['arizona_full_shower'] = $this->_getSanitizedParam("arizona_full_shower");
		$data['arizona_text_full_shower'] = $this->_getSanitizedParam("arizona_text_full_shower");
		$data['arizona_daily_bed'] = $this->_getSanitizedParam("arizona_daily_bed");
		$data['arizona_text_daily_bed'] = $this->_getSanitizedParam("arizona_text_daily_bed");
		$data['arizona_shampoo'] = $this->_getSanitizedParam("arizona_shampoo");
		$data['arizona_text_shampoo'] = $this->_getSanitizedParam("arizona_text_shampoo");
		$data['arizona_hy_dental'] = $this->_getSanitizedParam("arizona_hy_dental");
		$data['arizona_text_hy_dental'] = $this->_getSanitizedParam("arizona_text_hy_dental");
		$data['arizona_nail_clean'] = $this->_getSanitizedParam("arizona_nail_clean");
		$data['arizona_nail_cut'] = $this->_getSanitizedParam("arizona_nail_cut");
		$data['arizona_nail_paint'] = $this->_getSanitizedParam("arizona_nail_paint");
		$data['arizona_text_dental'] = $this->_getSanitizedParam("arizona_text_dental");
		$data['arizona_facial_plucking'] = $this->_getSanitizedParam("arizona_facial_plucking");
		$data['arizona_facial_shaving'] = $this->_getSanitizedParam("arizona_facial_shaving");
		$data['arizona_text_facial'] = $this->_getSanitizedParam("arizona_text_facial");
		$data['arizona_level_toileting'] = $this->_getSanitizedParam("arizona_level_toileting");
		$data['arizona_text_level_toileting'] = $this->_getSanitizedParam("arizona_text_level_toileting");
		$data['arizona_device_toileting'] = $this->_getSanitizedParam("arizona_device_toileting");
		$data['arizona_text_device_toileting'] = $this->_getSanitizedParam("arizona_text_device_toileting");
		$data['arizona_bladder'] = $this->_getSanitizedParam("arizona_bladder");
		$data['arizona_text_bladder'] = $this->_getSanitizedParam("arizona_text_bladder");
		$data['arizona_garmet'] = $this->_getSanitizedParam("arizona_garmet");
		$data['arizona_garmet_brief'] = $this->_getSanitizedParam("arizona_garmet_brief");
		$data['arizona_garmet_tabbed'] = $this->_getSanitizedParam("arizona_garmet_tabbed");
		$data['arizona_text_garmet'] = $this->_getSanitizedParam("arizona_text_garmet");
		$data['arizona_bowel'] = $this->_getSanitizedParam("arizona_bowel");
		$data['arizona_text_bowel'] = $this->_getSanitizedParam("arizona_text_bowel");
		$data['arizona_checks'] = $this->_getSanitizedParam("arizona_checks");
		$data['arizona_text_checks'] = $this->_getSanitizedParam("arizona_text_checks");
		$data['arizona_type_diet'] = $this->_getSanitizedParam("arizona_type_diet");
		$data['arizona_dhysphagia'] = $this->_getSanitizedParam("arizona_dhysphagia");
		$data['arizona_mechanical'] = $this->_getSanitizedParam("arizona_mechanical");
		$data['arizona_encourage'] = $this->_getSanitizedParam("arizona_encourage");
		$data['arizona_day_monday'] = $this->_getSanitizedParam("arizona_day_monday");
		$data['arizona_day_tuesday'] = $this->_getSanitizedParam("arizona_day_tuesday");
		$data['arizona_day_wednesday'] = $this->_getSanitizedParam("arizona_day_wednesday");
		$data['arizona_day_thursday'] = $this->_getSanitizedParam("arizona_day_thursday");
		$data['arizona_day_friday'] = $this->_getSanitizedParam("arizona_day_friday");
		$data['arizona_day_saturday'] = $this->_getSanitizedParam("arizona_day_saturday");
		$data['arizona_day_sunday'] = $this->_getSanitizedParam("arizona_day_sunday");
		$data['arizona_following_easily'] = $this->_getSanitizedParam("arizona_following_easily");
		$data['arizona_following_thin'] = $this->_getSanitizedParam("arizona_following_thin");
		$data['arizona_following_eczema'] = $this->_getSanitizedParam("arizona_following_eczema");
		$data['arizona_following_psoriasis'] = $this->_getSanitizedParam("arizona_following_psoriasis");
		$data['arizona_following_rosacea'] = $this->_getSanitizedParam("arizona_following_rosacea");
		$data['arizona_text_following'] = $this->_getSanitizedParam("arizona_text_following");
		$data['arizona_prescription'] = $this->_getSanitizedParam("arizona_prescription");
		$data['arizona_glasses'] = $this->_getSanitizedParam("arizona_glasses");
		$data['arizona_text_glasses'] = $this->_getSanitizedParam("arizona_text_glasses");
		$data['arizona_hearing'] = $this->_getSanitizedParam("arizona_hearing");
		$data['arizona_text_hearing'] = $this->_getSanitizedParam("arizona_text_hearing");
		$data['arizona_ms_days'] = $this->_getSanitizedParam("arizona_ms_days");
		$data['arizona_ms_ambulation'] = $this->_getSanitizedParam("arizona_ms_ambulation");
		$data['arizona_ms_balance'] = $this->_getSanitizedParam("arizona_ms_balance");
		$data['arizona_ms_streching'] = $this->_getSanitizedParam("arizona_ms_streching");
		$data['arizona_ms_strenghtening'] = $this->_getSanitizedParam("arizona_ms_strenghtening");
		$data['arizona_ms_other'] = $this->_getSanitizedParam("arizona_ms_other");
		$data['arizona_cog_days'] = $this->_getSanitizedParam("arizona_cog_days");
		$data['arizona_cog_photo'] = $this->_getSanitizedParam("arizona_cog_photo");
		$data['arizona_cog_reminicsing'] = $this->_getSanitizedParam("arizona_cog_reminicsing");
		$data['arizona_cog_craft'] = $this->_getSanitizedParam("arizona_cog_craft");
		$data['arizona_cog_puzzles'] = $this->_getSanitizedParam("arizona_cog_puzzles");
		$data['arizona_cog_music'] = $this->_getSanitizedParam("arizona_cog_music");
		$data['arizona_cog_tv'] = $this->_getSanitizedParam("arizona_cog_tv");
		$data['arizona_cog_affairs'] = $this->_getSanitizedParam("arizona_cog_affairs");
		$data['arizona_cog_games'] = $this->_getSanitizedParam("arizona_cog_games");
		$data['arizona_cog_other_one'] = $this->_getSanitizedParam("arizona_cog_other_one");
		$data['arizona_cog_telephone'] = $this->_getSanitizedParam("arizona_cog_telephone");
		$data['arizona_cog_reading'] = $this->_getSanitizedParam("arizona_cog_reading");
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
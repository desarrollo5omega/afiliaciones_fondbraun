<?php
/**
 * Controlador de Newcontentson que permite la  creacion, edicion  y eliminacion de los Contenido del Sistema
 */
class Administracion_newcontentsonController extends Administracion_mainController
{
  /**
   * $mainModel  instancia del modelo de  base de datos Contenido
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
  protected $_csrf_section = "administracion_newcontentson";

  /**
   * $namepages nombre de la pvariable en la cual se va a guardar  el numero de seccion en la paginacion del controlador
   * @var string
   */
  protected $namepages;



  /**
   * Inicializa las variables principales del controlador newcontentson .
   *
   * @return void.
   */
  public function init()
  {
    $this->mainModel = new Administracion_Model_DbTable_Newcontentson();
    $this->namefilter = "parametersfilternewcontentson";
    $this->route = "/administracion/newcontentson";
    $this->namepages ="pages_newcontentson";
    $this->namepageactual ="page_actual_newcontentson";
    $this->_view->route = $this->route;
    if(Session::getInstance()->get($this->namepages)){
      $this->pages = Session::getInstance()->get($this->namepages);
    } else {
      $this->pages = 20;
    }
    parent::init();
  }


  /**
   * Recibe la informacion y  muestra un listado de  Contenido con sus respectivos filtros.
   *
   * @return void.
   */
  public function indexAction()
  {
    $title = "Administraci贸n de Contenido";
    $this->getLayout()->setTitle($title);
    $this->_view->titlesection = $title;
    $this->filters();
    $this->_view->csrf = Session::getInstance()->get('csrf')[$this->_csrf_section];
    $filters =(object)Session::getInstance()->get($this->namefilter);
    $this->_view->filters = $filters;
    $filters = $this->getFilter();
    $order = "orden ASC";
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
    $this->_view->padre_id = $this->_getSanitizedParam("padre_id");
    $this->_view->contenido_id = $this->_getSanitizedParam("contenido_id");
  }

  /**
   * Genera la Informacion necesaria para editar o crear un  Contenido  y muestra su formulario
   *
   * @return void.
   */
  public function manageAction()
  {
    $this->_view->route = $this->route;
    $this->_csrf_section = "manage_newcontentson_".date("YmdHis");
    $this->_csrf->generateCode($this->_csrf_section);
    $this->_view->csrf_section = $this->_csrf_section;
    $this->_view->csrf = Session::getInstance()->get('csrf')[$this->_csrf_section];
    $this->_view->padre_id = $this->_getSanitizedParam("padre_id");
    $padre_id = $this->_getSanitizedParam("padre_id");
    $contenido_id = $this->_getSanitizedParam("contenido_id");
    if($padre_id != ''){
      $padreMan = $padre_id;
      $type = 0;
    }else if($contenido_id != ''){
      $padreMan = $contenido_id;
      $type = 1;
    }
    $this->_view->contenido_id = $this->_getSanitizedParam("contenido_id");
    // $this->_view->list_tipo = $this->getTipo();
    $this->_view->list_fondo_imagen_tipo = $this->getFondoimagentipo();
    $this->_view->list_enlace_tipo = $this->getEnlacetipo();
    $id = $this->_getSanitizedParam("id");
    if ($id > 0) {
      $content = $this->mainModel->getById($id);
      if($content->id){
	$padreMan = $content->contenido_id;
	$type = 1;
	$this->_view->content = $content;
	$this->_view->routeform = $this->route."/update";
	$title = "Actualizar Contenido";
	$this->getLayout()->setTitle($title);
	$this->_view->titlesection = $title;
      }else{
	$this->_view->routeform = $this->route."/insert";
	$title = "Crear Contenido";
	$this->getLayout()->setTitle($title);
	$this->_view->titlesection = $title;
      }
    } else {
      $this->_view->routeform = $this->route."/insert";
      $title = "Crear Contenido";
      $this->getLayout()->setTitle($title);
      $this->_view->titlesection = $title;
    }
    $contentpadre = $this->mainModel->getById($padreMan);
    if ($contentpadre->tipo == 3) {
      $this->_view->tipo = 4;
    } 
    $this->_view->list_tipo = $this->getTipo($padreMan, $type);
    // echo $padreMan;
  }

  /**
   * Inserta la informacion de un Contenido  y redirecciona al listado de Contenido.
   *
   * @return void.
   */
  public function insertAction(){
    $this->setLayout('blanco');
    $csrf = $this->_getSanitizedParam("csrf");
    if (Session::getInstance()->get('csrf')[$this->_getSanitizedParam("csrf_section")] == $csrf ) {	
      $data = $this->getData();
      $uploadImage =  new Core_Model_Upload_Image();
      if($_FILES['imagen']['name'] != ''){
	$data['imagen'] = $uploadImage->upload("imagen");
      }
      if($_FILES['icono']['name'] != ''){
	$data['icono'] = $uploadImage->upload("icono");
      }
      if($_FILES['fondo_imagen']['name'] != ''){
	$data['fondo_imagen'] = $uploadImage->upload("fondo_imagen");
      }
      $uploadDocument =  new Core_Model_Upload_Document();
      if($_FILES['archivo']['name'] != ''){
	$data['archivo'] = $uploadDocument->upload("archivo");
      }
      $id = $this->mainModel->insert($data);
      $this->mainModel->changeOrder($id,$id);
      $data['id']= $id;
      $data['log_log'] = print_r($data,true);
      $data['log_tipo'] = 'CREAR CONTENIDO';
      $logModel = new Administracion_Model_DbTable_Log();
      $logModel->insert($data);
    }
    $padre_id = $this->_getSanitizedParam("padre_id");
    $contenido_id = $this->_getSanitizedParam("contenido_id");
    header('Location: '.$this->route.'?padre_id='.$padre_id.'&contenido_id='.$contenido_id.'');
  }

  /**
   * Recibe un identificador  y Actualiza la informacion de un Contenido  y redirecciona al listado de Contenido.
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
	$uploadImage =  new Core_Model_Upload_Image();
	if($_FILES['imagen']['name'] != ''){
	  if($content->imagen){
	    $uploadImage->delete($content->imagen);
	  }
	  $data['imagen'] = $uploadImage->upload("imagen");
	} else {
	  $data['imagen'] = $content->imagen;
	}

	if($_FILES['icono']['name'] != ''){
	  if($content->icono){
	    $uploadImage->delete($content->icono);
	  }
	  $data['icono'] = $uploadImage->upload("icono");
	} else {
	  $data['icono'] = $content->icono;
	}

	if($_FILES['fondo_imagen']['name'] != ''){
	  if($content->fondo_imagen){
	    $uploadImage->delete($content->fondo_imagen);
	  }
	  $data['fondo_imagen'] = $uploadImage->upload("fondo_imagen");
	} else {
	  $data['fondo_imagen'] = $content->fondo_imagen;
	}
	$uploadDocument =  new Core_Model_Upload_Document();
	if($_FILES['archivo']['name'] != ''){
	  if($content->archivo){
	    $uploadDocument->delete($content->archivo);
	  }
	  $data['archivo'] = $uploadDocument->upload("archivo");
	} else {
	  $data['archivo'] = $content->archivo;
	}
	$this->mainModel->update($data,$id);
      }
      $data['id']=$id;
      $data['log_log'] = print_r($data,true);
      $data['log_tipo'] = 'EDITAR CONTENIDO';
      $logModel = new Administracion_Model_DbTable_Log();
      $logModel->insert($data);}
      $padre_id = $this->_getSanitizedParam("padre_id");
    $contenido_id = $this->_getSanitizedParam("contenido_id");
    header('Location: '.$this->route.'?padre_id='.$padre_id.'&contenido_id='.$contenido_id.'');
  }

  /**
   * Recibe un identificador  y elimina un Contenido  y redirecciona al listado de Contenido.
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
	  $uploadImage =  new Core_Model_Upload_Image();
	  if (isset($content->imagen) && $content->imagen != '') {
	    $uploadImage->delete($content->imagen);
	  }

	  if (isset($content->icono) && $content->icono != '') {
	    $uploadImage->delete($content->icono);
	  }

	  if (isset($content->fondo_imagen) && $content->fondo_imagen != '') {
	    $uploadImage->delete($content->fondo_imagen);
	  }
	  $uploadDocument =  new Core_Model_Upload_Document();
	  if (isset($content->archivo) && $content->archivo != '') {
	    $uploadDocument->delete($content->archivo);
	  }
	  $this->mainModel->deleteRegister($id);$data = (array)$content;
	  $data['log_log'] = print_r($data,true);
	  $data['log_tipo'] = 'BORRAR CONTENIDO';
	  $logModel = new Administracion_Model_DbTable_Log();
	  $logModel->insert($data); }
      }
    }
    $padre_id = $this->_getSanitizedParam("padre_id");
    $contenido_id = $this->_getSanitizedParam("contenido_id");
    header('Location: '.$this->route.'?padre_id='.$padre_id.'&contenido_id='.$contenido_id.'');
  }

  /**
   * Recibe la informacion del formulario y la retorna en forma de array para la edicion y creacion de Newcontentson.
   *
   * @return array con toda la informacion recibida del formulario.
   */
  private function getData()
  {
    $data = array();
    $data['padre_id'] = $this->_getSanitizedParamHtml("padre_id");
    $data['contenido_id'] = $this->_getSanitizedParamHtml("contenido_id");
    $data['tipo'] = $this->_getSanitizedParam("tipo");
    $data['estado'] = $this->_getSanitizedParam("estado");
    $data['caja'] = $this->_getSanitizedParam("caja");
    $data['columnas'] = $this->_getSanitizedParam("columnas");
    $data['disenio'] = $this->_getSanitizedParam("disenio");
    $data['margin_top'] = $this->_getSanitizedParam("margin_top");
    $data['margin_bottom'] = $this->_getSanitizedParam("margin_bottom");
    $data['margin_left'] = $this->_getSanitizedParam("margin_left");
    $data['margin_right'] = $this->_getSanitizedParam("margin_right");
    $data['mt'] = $this->_getSanitizedParam("mt");
    $data['mb'] = $this->_getSanitizedParam("mb");
    $data['color_acordion'] = $this->_getSanitizedParam("color_acordion");
    $data['fecha'] = $this->_getSanitizedParam("fecha");
    $data['titulo'] = $this->_getSanitizedParam("titulo");
    $data['titulo_ver'] = $this->_getSanitizedParam("titulo_ver");
    $data['imagen'] = "";
    $data['icono'] = "";
    $data['video'] = $this->_getSanitizedParamHtml("video");
    $data['archivo'] = "";
    $data['fondo_imagen'] = "";
    $data['fondo_imagen_tipo'] = $this->_getSanitizedParam("fondo_imagen_tipo");
    $data['fondo_color'] = $this->_getSanitizedParam("fondo_color");
    $data['descripcion'] = $this->_getSanitizedParamHtml("descripcion");
    $data['enlace'] = $this->_getSanitizedParam("enlace");
    $data['enlace_tipo'] = $this->_getSanitizedParam("enlace_tipo");
    return $data;
  }

  /**
   * Genera los valores del campo Tipo.
   *
   * @return array cadena con los valores del campo Tipo.
   */
  private function getTipo($padre_id = 0, $type)
  {
    if ($type == 1) {
      $padre = $this->mainModel->getById($padre_id);
    }else{
      $padre = 0;
    }
    $array = array();
    if ($padre == 0) {
      $array['1'] = 'Acorde贸n';
      $array['5'] = 'Contenedor';
    } else if ($padre->tipo == 1 || $padre->tipo == 5 ) {
      $array['2'] = 'Contenido';
      $array['3'] = 'Contadores';
      $array['6'] = 'Categoria';
    } else if($padre->tipo == 3){
      $array['4'] = 'Dato contador';
    }
    return $array;
  }


  /**
   * Genera los valores del campo Tipo de fondo.
   *
   * @return array cadena con los valores del campo Tipo de fondo.
   */
  private function getFondoimagentipo()
  {
    $array = array();
    $array['1'] = 'Dinamico';
    $array['2'] = 'Estatico';
    return $array;
  }


  /**
   * Genera los valores del campo Abrir en.
   *
   * @return array cadena con los valores del campo Abrir en.
   */
  private function getEnlacetipo()
  {
    $array = array();
    $array['1'] = 'Nueva ventana';
    $array['2'] = 'Ventana Actual';
    return $array;
  }

  /**
   * Genera la consulta con los filtros de este controlador.
   *
   * @return array cadena con los filtros que se van a asignar a la base de datos
   */
  protected function getFilter()
  {
    $filtros = " 1 = 1 ";
    $padre_id= $this->_getSanitizedParam("padre_id");
    $filtros = $filtros." AND padre_id = '$padre_id' ";
    $contenido_id= $this->_getSanitizedParam("contenido_id");
    $filtros = $filtros." AND contenido_id = '$contenido_id' ";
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

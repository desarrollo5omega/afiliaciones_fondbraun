<?php 

/**
*
*/

class Page_pqrsController extends Page_mainController
{ 
    public function indexAction(){
		$this->_view->res = $this->_getSanitizedParam('res');
		$infopageModel = new Page_Model_DbTable_Informacion();
		$publicidad = new Administracion_Model_DbTable_Publicidad();
		$list = $publicidad->getList("publicidad_id = '119' ","");

		foreach ($list as $key => $value) {
			$this->_view->imagen = $value->publicidad_imagen;
		}

		$informacion = $infopageModel->getById(1);
		$this->_view->infopage = $informacion;
		$contenidoModel = new Page_Model_DbTable_Contenido();
		$this->_view->preguntas = $this->template->getContentseccion(5);
		//$this->_view->preguntas = $contenidoModel->getList("contenido_seccion = '12' AND contenido_estado='1' AND contenido_padre!=0", "orden asc");

    }
    public function enviarAction()
	{
		$this->setLayout('blanco');
		$data = [''];
        $data ['servicio'] = $this->_getSanitizedParam('servicio');
		$data ['nombre'] = $this->_getSanitizedParam('nombre'); 
		$data ['email'] = $this->_getSanitizedParam('email');
        $data ['telefono'] = $this->_getSanitizedParam('telefono');
        $data ['ciudad'] = $this->_getSanitizedParam('ciudad');
		$data ['mensaje'] = $this->_getSanitizedParam('mensaje');
		$email = new Core_Model_Sendingemail($this->_view); 
		$res = $email->enviarcorreopqrs($data);
		header("Location: /page/contacto?res=".$res); 
	}
}
<?php 

/**
*
*/

class Page_contactoController extends Page_mainController
{ 
    public function indexAction(){
		$this->_view->res = $this->_getSanitizedParam('res');
		$infopageModel = new Page_Model_DbTable_Informacion();
		$publicidad = new Administracion_Model_DbTable_Publicidad();
		$list = $publicidad->getList(" publicidad_id = '111' ","");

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
		$data ['nombre'] = $this->_getSanitizedParam('nombre'); 
		$data ['email'] = $this->_getSanitizedParam('email');
        $data ['telefono'] = $this->_getSanitizedParam('telefono');
        $data ['ciudad'] = $this->_getSanitizedParam('ciudad');
		$data ['mensaje'] = $this->_getSanitizedParam('mensaje');
		$data['name'] = $this->_getSanitizedParam('name');
		$data['info'] = $this->_getSanitizedParam('info');
		$captcha = $this->_getSanitizedParam('g-recaptcha-response');

		if ($data['name'] != '' || $data['info'] != '') {
			header("Location: /page/contacto" );

		} else if (!$this->verifyCaptcha($captcha)) {
			header("Location: /page/contacto");
		} else {
			$email = new Core_Model_Sendingemail($this->_view);
			$res = $email->enviarcorreo($data);
			header("Location: /page/contacto?res=" . $res);
		}
	}
	private function verifyCaptcha($response)
	{
		$secretKey = '6LfFDZskAAAAAOvo1878Gv4vLz3CjacWqy08WqYP';

		$url = 'https://www.google.com/recaptcha/api/siteverify';
		$data = array(
			'secret' => $secretKey,
			'response' => $response
		);

		$options = array(
			'http' => array(
				'header' => "Content-type: application/x-www-form-urlencoded\r\n",
				'method' => 'POST',
				'content' => http_build_query($data)
			)
		);

		$context = stream_context_create($options);
		$result = file_get_contents($url, false, $context);
		$response = json_decode($result);

		return $response->success;
	}
	public function pruebaAction(){
		$this->setLayout('blanco');
		$data = [''];
		$data ['nombre'] = "alejandro"; 
		$data ['email'] ="desarrollo4@omegawensystems.com";
        $data ['telefono'] = "213123123";
        $data ['ciudad'] ="bogota";
		$data ['mensaje'] = "prueba";
		$email = new Core_Model_Sendingemail($this->_view); 
		echo $res = $email->enviarcorreo($data);
	}	
}
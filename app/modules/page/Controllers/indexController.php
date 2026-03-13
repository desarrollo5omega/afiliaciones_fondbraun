<?php 

/**
*
*/

class Page_indexController extends Page_mainController
{

	public function indexAction()
	{
	    //phpinfo();
		$this->_view->bannerprincipal = $this->template->bannerprincipal(1);
		//$this->_view->banner = $this->template->bannerprincipal(2);
		$modalModel = new Page_Model_DbTable_Publicidad();
		//$this->_view->modal = $modalModel->getList("publicidad_seccion='2' AND publicidad_estado='1'","orden ASC")[0];
		$this->_view->contenidohome = $this->template->getContentseccion(1);
        $this->_view->carruselhome = $this->template->getContentseccion(2);
        $this->_view->noticiashome = $this->template->getContentseccion(3);
        $noticiasModel = new Administracion_Model_DbTable_Noticias();
		$this->_view->noticias = $noticiasModel->getList("estado=1","fecha DESC LIMIT 4");
        $this->_view->popup = $modalModel->getList("publicidad_seccion=2 AND publicidad_estado=1","")[0];
		$contenidoModel = new Page_Model_DbTable_Contenido();
		$this->_view->noticia_introduccion = $contenidoModel->getList("contenido_seccion = '2' AND contenido_estado='1'", "")[0];
		//$this->_view->clasificados = $this->template->getContentseccion(4);
	}
	public function olvidoAction() 
	{
		$this->getLayout()->setTitle("¿Haz olvidado tu contraseña?");
		$id = Session::getInstance()->get("kt_login_id");
		$level = Session::getInstance()->get("kt_login_level");
		if(isset($id) && $id > 0 && $level != 2 ){
			header('Location: /page/index');
		}
		$csrf = Session::getInstance()->get('csrf')[$this->_csrf_section];
		$this->_view->csrf = $csrf;
		$this->_view->error_olvido = Session::getInstance()->get("error_olvido");
		Session::getInstance()->set("error_olvido","");
		$this->_view->mensaje_olvido = Session::getInstance()->get("mensaje_olvido");
		Session::getInstance()->set("mensaje_olvido","");
	}
	public function changepasswordAction()
    { 
       
        $user = $this->validarCodigo();
        if (isset($user['error'])) {
            if ($user['error'] == 1) {
                $this->_view->error = "Lo sentimos este codigo ya fue utilizado.";
            } else {
                $this->_view->error = "La información Suministrada es invalida.";
            }
        } else {
        	$this->_view->usuario = $user['user']->user_user;
        	new Core_Model_Csrf('nueva_contrasena');
            $csrf = Session::getInstance()->get('csrf')['nueva_contrasena'];
            $password = $this->_getSanitizedParam("password");
            $re_password = $this->_getSanitizedParam("re_password");
            if ($this->getRequest()->isPost() == true && $password == $re_password) {
                $id_user = $user['user']->user_id;
                $modelUser = new Core_Model_DbTable_User();
                $modelUser->changePassword($id_user, $password);
                $modelUser->editCode($id_user, $csrf);
                $this->_view->message = "Se ha cambiado su contraseña satisfactoriamente.";
            } else {
                $this->_view->code = $this->_getSanitizedParam("code");
                $this->_view->usuario = $user['user']->user_user;
                $this->_view->csrf = $this->_getSanitizedParam("csrf");
            }
        }
	}
	protected function validarCodigo()
    {
        $res = [];
        $code =  base64_decode($this->_getSanitizedParam("code"));
        if (isset($code) && $this->isJson($code)== true) {
            $code = json_decode($code, true);
            $modelUser = new Core_Model_DbTable_User();
            if (isset($code['user'])) {
                $user = $modelUser->getById($code['user']);
                if (isset($user->user_id)) {
                    if ($user->user_code == $code['code']) {
                        $res['user'] = $user;
                    } else {
                        $res['error'] =  1;
                        $res['user'] = $user;
                    }
                } else {
                    $res['error'] =  2;
                }
            } else {
                $res['error'] =  3;
            }
        } else {
            $res['error'] =  4;
        }
        return $res;
    }

    /**
     * verifica si una cadena es de tipo json
     * @param  string  $string cadena a evaluar
     * @return boolean    resultado de la evaluacion
     */
    private function isJson($string)
    {
        return ((is_string($string) && (is_object(json_decode($string)) || is_array(json_decode($string))))) ? true : false;
    }
    public function enviarAction()
	{
        $this->setLayout('blanco');
		$data = [''];
		$data ['asunto'] = $this->_getSanitizedParam('asunto'); 
		$data ['nombre'] = $this->_getSanitizedParam('nombre');
        $data ['correo'] = $this->_getSanitizedParam('correo');
        $data ['telefono'] = $this->_getSanitizedParam('telefono');
		$data ['mensaje'] = $this->_getSanitizedParam('mensaje');
		$email = new Core_Model_Sendingemail($this->_view); 
		$res = $email->enviarcorreo($data);
        if($res==""){
            $res==0;
        }
        if($this->_getSanitizedParam('envio')=="contacto"){
            header("Location: /page/contacto?res=".$res); 
        }else{
        header("Location: /page/index?res=".$res); 
        }
    
    }
    public function enviarPQRSAction()
	{
        $this->setLayout('blanco');
		$data = [''];
		$data ['asunto'] = $this->_getSanitizedParam('asunto'); 
		$data ['nombre'] = $this->_getSanitizedParam('nombre');
        $data ['correo'] = $this->_getSanitizedParam('correo');
        $data ['telefono'] = $this->_getSanitizedParam('telefono');
		$data ['mensaje'] = $this->_getSanitizedParam('mensaje');
		$email = new Core_Model_Sendingemail($this->_view); 
		$res = $email->enviarcorreoPQRS($data);
        if($res==""){
            $res==0;
        }
        if($this->_getSanitizedParam('envio')=="contacto"){
            header("Location: /page/pqrs?res=".$res); 
        }else{
        header("Location: /page/index?res=".$res); 
        }
    
    }
    public function infoAction(){
	    phpinfo();
    }

}

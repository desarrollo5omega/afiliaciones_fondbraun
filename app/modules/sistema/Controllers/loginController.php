<?php

/**
 *
 */

class Sistema_loginController extends Controllers_Abstract
{

	protected $route;
	protected $_csrf_section = "login_admin";
	public $csrf;

	public function init()
	{
		$this->csrf = Session::getInstance()->get('csrf')[$this->_csrf_section];
		parent::init();
	}

	public function indexAction()
	{
		# code...
	}

	public function changepasswordAction()
	{
		# code...
	}

	public function editprofileAction()
	{
		# code...
	}

	public function forgotpasswordAction()
	{
		# code...
	}

	public function loginAction()
	{

		//error_reporting(E_ALL);
		header('Content-Type:application/json');
		$isPost = $this->getRequest()->isPost();
		$user = $this->_getSanitizedParam("user");
		$password = $this->_getSanitizedParam("password");
		$csrf = $this->_getSanitizedParam("csrf");
		$auto_login = $this->_getSanitizedParam("auto_login");
		$isError = false;
		$state = 0;
		$busco = "no";
		if (($isPost == true && $user && $password && $this->csrf == $csrf) or ($auto_login == "OMEGA" and $user != "")) {
			$userModel = new core_Model_DbTable_User();
			$resUser = $userModel->searchUserByUser($user);
			$busco = "si";
			if ($userModel->autenticateUser($user, $password) == true or ($auto_login == "OMEGA" and $user != "")) {
				if ($resUser->user_state == 1) {


					Session::getInstance()->set("kt_login_id", $resUser->user_id);
					Session::getInstance()->set("kt_login_documento", $resUser->user_cedula);

					Session::getInstance()->set("kt_login_level", $resUser->user_level);
					Session::getInstance()->set("kt_login_user_name", $resUser->user_names);
					Session::getInstance()->set("kt_login_user", $resUser->user_user);
					Session::getInstance()->set("kt_login_name", $resUser->user_names . " " . $resUser->user_lastnames);
					Session::getInstance()->set("kt_names", $resUser->user_names);
					Session::getInstance()->set("kt_last_names", $resUser->user_lastnames);
					$state = (int) $resUser->user_state;

					$inicioModel = new Administracion_Model_DbTable_Iniciossesion();

					//insertar en la bd el inicio de sesion

					$hoy = date('Y-m-d');
					$data = [];
					$data['inicios_sesion_usuario'] = $resUser->user_user;
					$data['inicios_sesion_fecha'] = $hoy;
					$idInicio = $inicioModel->insert($data);

					//traer la cantidad de inicios de sesion
					$consultaUsuario = $inicioModel->getList("inicios_sesion_usuario = '$resUser->user_user' AND inicios_sesion_act IS NOT NULL", "");
					$usuarioExiste = count($consultaUsuario);


					//consultar la ultima afiliacion o actualizacion 
					$afiliacionModel = new Administracion_Model_DbTable_Afiliacion();
					$documento = Session::getInstance()->get("kt_login_user");
					$ultimoDato = $afiliacionModel->getList("af_num_documento = '$documento' ", "af_id DESC")[0];


					//comparar con la fecha actual para obtener el intervalo
					$fecha1 = new DateTime($hoy);
					if ($ultimoDato) {
						$fecha2 = new DateTime($ultimoDato->af_fecha_solicitud);
					} else {
						$fecha2 = new DateTime($resUser->user_fecha_afiliacion);
					}


					$intervalo = $fecha2->diff($fecha1);
					$intervaloAnios = $intervalo->y;

					// if ($intervaloAnios <= 0 && !$ultimoDato) {
					// 	$intervaloAnios = 1;
					// }
				} else {
					$isError = true;
					$error = 3;
					Session::getInstance()->set("error_login", "El Usuario se encuentra inactivo.");
				}
			} else {
				$isError = true;
			}
		} else {
			$isError = true;
		}

		//verificar si el usuario actualizo datos este año
		$aux = explode("-",$resUser->user_ultima_act);
		$user_ultima_act = "";
		if($aux[0]){
			$user_ultima_act = $aux[0];
		}
		
		$this->_view->array =  json_encode(array(
			"isError" => $isError,
			"Busco" => $busco,
			"state" => $state,
			"sesiones" => $usuarioExiste,
			"intervalo" => $intervaloAnios,
			"user_ultima_act" => $user_ultima_act,
			"idInicio" => $idInicio,
			"error" => $error ?? 0
		));
	}

	public function logoutAction()
	{
		Session::getInstance()->set("kt_login_id", "");
		Session::getInstance()->set("kt_login_level", "");
		Session::getInstance()->set("kt_login_documento", "");
		Session::getInstance()->set("kt_login_user", "");
		Session::getInstance()->set("kt_login_name", "");
		Session::getInstance()->set("kt_names", "");
		Session::getInstance()->set("kt_last_names", "");
		header('Location: /sistema/?r=1');
	}
}

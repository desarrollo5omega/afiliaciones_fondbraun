<?php

/**
 *
 */

class Sistema_perfilController extends Sistema_mainController
{

	private $mainModel;
	public $noaplica;

	public function init()
	{
		$this->edituser = 1;
		$this->noaplica = 1;
		$this->mainModel = new Sistema_Model_DbTable_User();
		parent::init();
	}

	public function indexAction()
	{
		$this->getLayout()->setTitle("Mi Perfil");
		$afiliacionesModel = new Administracion_Model_DbTable_Afiliacion();
		$user = $this->mainModel->getById(Session::getInstance()->get("kt_login_id"));
		$afiliacion = $afiliacionesModel->getList("af_num_documento='$user->user_user'", "")[0];
		$ciudades = $this->getciudades();
		$this->_view->actualizo = $this->_getSanitizedParam("actualizo");
		if ($user->user_telefono == "") {
			$user->user_telefono = $afiliacion->af_celular;
		}
		if ($user->user_telefono_oficina == "") {
			$user->user_telefono_oficina = $afiliacion->af_telefono_empresa;
		}
		if ($user->user_telefono_casa == "") {
			$user->user_telefono_casa = $afiliacion->af_telefono_fijo;
		}
		if ($user->user_city == "") {
			$user->user_city = $ciudades[$afiliacion->af_lugar_domicilio];
		}
		if ($user->user_country == "") {
			$user->user_country = $afiliacion->af_nacionalidad;
		}
		if ($user->user_address == "") {
			$user->user_address = $afiliacion->af_direccion_domicilio;
		}

		$this->_view->user = $user;
		$usuario = $user->user_user;
		$clave = $user->user_password;


		$claveSinActualizar = password_verify($usuario, $clave);

		if ($claveSinActualizar) {
			header("location: /sistema/perfil/password?first=1");
			exit;
		}
	}

	public function editarAction()
	{
		$this->getLayout()->setTitle("Actualizar mis datos");
		$cargoModel = new Sistema_Model_DbTable_Cargo();
		$afiliacionesModel = new Administracion_Model_DbTable_Afiliacion();



		$user = $this->mainModel->getById(Session::getInstance()->get("kt_login_id"));
		$this->_view->afiliacion = $afiliacion = $afiliacionesModel->getList("af_num_documento='$user->user_user'", "")[0];
		$ciudades = $this->getciudades();

		$this->_view->cargos = $cargoModel->getList("", "");
		if ($user->user_telefono == "") {
			$user->user_telefono = $afiliacion->af_celular;
		}
		if ($user->user_telefono_oficina == "") {
			$user->user_telefono_oficina = $afiliacion->af_telefono_empresa;
		}
		if ($user->user_telefono_casa == "") {
			$user->user_telefono_casa = $afiliacion->af_telefono_fijo;
		}
		if ($user->user_city == "") {
			$user->user_city = $ciudades[$afiliacion->af_lugar_domicilio];
		}
		if ($user->user_country == "") {
			$user->user_country = $afiliacion->af_nacionalidad;
		}
		if ($user->user_address == "") {
			$user->user_address = $afiliacion->af_direccion_domicilio;
		}

		$this->_view->user = $user;
	}
	public function valoracionAction()
	{

		$usuario = Session::getInstance()->get('kt_login_id');
		$valoracion = $this->_getSanitizedParam("valoracion");
		$valoracionModel = new Sistema_Model_DbTable_Valoracion();
		$valoracionModel->insert($usuario, $valoracion);

	}
	public function actualizarAction()
	{


		$this->setLayout('blanco');
		$user = $this->mainModel->getById(Session::getInstance()->get("kt_login_id"));
		$uploadImage = new Core_Model_Upload_Image();
		$this->edituser = 1;
		$data = array();
		$data['user_names'] = $this->_getSanitizedParam("names");
		$data['user_lastnames'] = $this->_getSanitizedParam("lastnames");
		$data['user_email'] = $this->_getSanitizedParam("email");
		$data['user_cedula'] = $this->_getSanitizedParam("idnumber");
		$data['user_city'] = $this->_getSanitizedParam("city");
		$data['user_country'] = $this->_getSanitizedParam("country");
		$data['user_telefono'] = $this->_getSanitizedParam("phone");
		$data['user_telefono_oficina'] = $this->_getSanitizedParam("telefono_oficina");
		$data['user_telefono_casa'] = $this->_getSanitizedParam("telefono_casa");
		$data['user_address'] = $this->_getSanitizedParam("address");
		$data['user_position'] = $this->_getSanitizedParam("position");
		$data['user_current_user'] = Session::getInstance()->get("kt_login_id") ?? $user->user_id;
		$data['user_photo'] = '';
		if ($_FILES['photo']['name'] != '') {

			if ($user->user_photo != '') {
				$uploadImage->delete($user->user_photo);
			}
			echo $_FILES['photo']['name'];
			$data['user_photo'] = $uploadImage->upload("photo");
			echo $data['user_photo'];
		} else if ($user->user_photo) {

			$data['user_photo'] = $user->user_photo;
		}
		//print_r($data);
		$this->mainModel->update($data, Session::getInstance()->get("kt_login_id"));
		header('Location: /sistema/perfil?actualizo=1');
	}

	public function passwordAction()
	{
		//echo Session::getInstance()->get("kt_login_id");
		$this->getLayout()->setTitle("Cambiar Contraseña");
		$this->_view->user = $this->mainModel->getById(Session::getInstance()->get("kt_login_id"));

		$this->_view->error = $this->_getSanitizedParam("error");
		$this->_view->actualizo = $this->_getSanitizedParam("actualizo");
		/*if($this->_getSanitizedParam("initial") == 1){
					$this->_view->error = "Por ser tu primer ingreso debes de cambiar la contraseña. ";
				} else {
					$this->_view->error = $this->_getSanitizedParam("error");
				}*/
	}
	public function changepasswordAction()
	{
		$this->setLayout('blanco');
		$user = $this->mainModel->getById(Session::getInstance()->get("kt_login_id"));

		$password = $this->_getSanitizedParam("current_password");
		//   echo $password;
		$first = $this->_getSanitizedParam("first");

		if (password_verify($password, $user->user_password)) {
			$newpassword = $this->_getSanitizedParam("re-password");


			$this->mainModel->changePassword($newpassword, $user->user_id);
			if ($first && $first == 1) {
				header("location: /sistema/panel");
			} else {
				header("location: /sistema/perfil?actualizo=2");
			}
		} else {
			if ($first && $first == 1) {
				header("location: /sistema/perfil/password?first=1&error=1");

			} else {
				header("location: /sistema/perfil/password?error=1");
			}
		}
	}
	public function getciudades()
	{

		$modelData = new Administracion_Model_DbTable_Ciudad();
		$data = $modelData->getList();
		$array = array();
		foreach ($data as $key => $value) {
			$array[$value->CityId] = $value->Municipio;
		}
		return $array;
	}

}
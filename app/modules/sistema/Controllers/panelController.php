<?php

/**
 *
 */

class Sistema_panelController extends Sistema_mainController
{

	public function indexAction()
	{
		$contentModel = new Page_Model_DbTable_Content();
		$userModel = new Sistema_Model_DbTable_User();
		$valoracionModel = new Sistema_Model_DbTable_Valoracion();

		$actPrimeraVez = $userModel->getById(Session::getInstance()->get("kt_login_id"));
		$hoy = date('Y-m-d');
		//comparar con la fecha actual para obtener el intervalo
		$fecha1 = new DateTime($hoy);
		$fecha2 = new DateTime($actPrimeraVez->user_ultima_act);

		$intervalo = $fecha2->diff($fecha1);
		$intervaloAnios = $intervalo->y;

		//consultar la ultima afiliacion o actualizacion 
		$afiliacionModel = new Administracion_Model_DbTable_Afiliacion();
		$ultimoDato = $afiliacionModel->getList("af_num_documento = '" . Session::getInstance()->get("kt_login_user") . "'", "af_id DESC")[0];

		$fecha3 = new DateTime($ultimoDato->af_fecha_solicitud);
		$fecha4 = new DateTime($actPrimeraVez->user_fecha_afiliacion);

		if ($ultimoDato) {
			$intervalo2 = $fecha3->diff($fecha1);
		} else {
			$intervalo2 = $fecha4->diff($fecha1);
		}


		$intervaloAnios2 = $intervalo2->y;

		if ($intervaloAnios >= 1 || $intervaloAnios2 >= 1) {
			//header('Location: /sistema/login/logout');
			//exit;
		}


		$this->_view->user = $userModel->getById(Session::getInstance()->get("kt_login_id"));

		$modalModel = new Page_Model_DbTable_Publicidad();

		$this->_view->popup = $modalModel->getList("publicidad_seccion=14 AND publicidad_estado=1", "")[0];
		$this->_view->bannerprincipaloficina = $this->template->bannerprincipal(15);

		//$sarlaftModel = new Page_Model_DbTable_Sarlaft();
		//$cedula = $_SESSION['kt_login_user'];
		//$existe = $sarlaftModel->getList(" cedula='$cedula' ","")[0];
		//$this->_view->existe_sarlaft = $existe;
		//print_r($existe);
		//print_r($_SESSION);
		$this->_view->contenidopanel = $this->template->getContentseccion(15);
		$usuario = $actPrimeraVez->user_user;
		$clave = $actPrimeraVez->user_password;


		$claveSinActualizar = password_verify($usuario, $clave);

		if ($claveSinActualizar) {
			header("location: /sistema/perfil/password?first=1");
			exit;
		}

	    $fechaUltimaAct = new DateTime($actPrimeraVez->user_ultima_act);
		$hoy = new DateTime(date('Y-m-d'));

		$intervalo = $fechaUltimaAct->diff($hoy);

		// Han pasado 12 meses o más
		$debeActualizar = ($intervalo->y >= 1);

		if ($debeActualizar && !$ultimoDato) {

			$inicioModel = new Administracion_Model_DbTable_Iniciossesion();
			$documento = $actPrimeraVez->user_user;
			$fechaHoy = date('Y-m-d');

			$inicio = $inicioModel->getList(
				"inicios_sesion_usuario='$documento' AND inicios_sesion_fecha='$fechaHoy'",
				"inicios_sesion_id DESC"
			)[0];

			header("location: /page/afiliacion?tipo=act&idSesion=".$inicio->inicios_sesion_id);
			exit;
		}


	}

	public function fecha_aleatoria($formato = "Y-m-d", $limiteInferior = "2018-07-18", $limiteSuperior = "2018-07-31")
	{
		// Convertimos la fecha como cadena a milisegundos
		$milisegundosLimiteInferior = strtotime($limiteInferior);
		$milisegundosLimiteSuperior = strtotime($limiteSuperior);
		$milisegundosAleatorios = mt_rand($milisegundosLimiteInferior, $milisegundosLimiteSuperior);
		// Regresamos la fecha con el formato especificado y los milisegundos aleatorios
		return date($formato, $milisegundosAleatorios);
	}
}

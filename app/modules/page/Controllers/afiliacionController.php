<?php
class Page_afiliacionController extends Page_mainController
{

	public function indexAction()
	{
		$header = $this->_view->getRoutPHP('modules/page/Views/partials/botonera2.php');
		$this->getLayout()->setData("header", $header);
		$ciudadModel = new Administracion_Model_DbTable_Ciudad();
		$contenidoModel = new Administracion_Model_DbTable_Contenido();

		$this->_view->ciudades = $ciudadModel->getList("Municipio!=''", " Municipio ASC ");
		$departamentosModel = new Administracion_Model_DbTable_Departamentos();
		$empresasModel = new Administracion_Model_DbTable_Empresas();
		$departamentos = $this->_view->departamentos = $departamentosModel->getList("", "Description ASC");
		$empresas = $this->_view->empresas = $empresasModel->getList("empresa_estado ='1'", "orden ASC");
		$this->getLayout()->setData("flotantes", "");
		$bancosModel = new Administracion_Model_DbTable_Bancos();
		$this->_view->bancos = $bancosModel->getList("", " nombre ASC ");
		$this->_view->tipo = $tipo = $this->_getSanitizedParam('tipo');
		$this->_view->volver = $this->_getSanitizedParam('volver');
		$this->_view->salarioMinimo = $contenidoModel->getById(569)->contenido_titulo;


		$this->_view->idSesion = $idSesion = $this->_getSanitizedParam('idSesion');
		if ($tipo) {
			$documento = Session::getInstance()->get("kt_login_user");
			
			$userModel = new Sistema_Model_DbTable_User();
			$actPrimeraVez = $userModel->getById(Session::getInstance()->get("kt_login_id"));

			$afiliacionesModel = new Administracion_Model_DbTable_Afiliacion();
			$afiliacionesGrupofamiliarModel = new Administracion_Model_DbTable_Afiliaciongrupofamiliar();
			$afiliacion = $afiliacionesModel->getList("af_num_documento='$documento'", "af_id DESC")[0];

			$this->_view->afiliacionGf = $afiliacionesGrupofamiliarModel->getList("afiliacion=' $afiliacion->af_id'", "");

			if ($afiliacion->af_num_documento == "") {
				$afiliacion->af_num_documento = $actPrimeraVez->user_user;
			}
			if ($afiliacion->af_nombres == "" && $afiliacion->af_apellidos == "") {
				$resultado = $this->separarNombre($actPrimeraVez->user_names);
				$afiliacion->af_nombres = $resultado['apellidos'] . PHP_EOL;
				$afiliacion->af_apellidos = $resultado['nombre'] . PHP_EOL;
			}

			$this->_view->afiliacion = $afiliacion;



		}


		/*$regionalModel = new Administracion_Model_DbTable_Regional();
				$this->_view->regional = $regionalModel->getList(""," nombre ASC ");*/

		$cadenaHash = 'OmegaFondebraun2025';
		$hoy = date('Y-m-d');
		$hash = md5($cadenaHash . $hoy);
		$this->_view->hash = $hash;
	}
	public function buscarCiudadAction()
	{
		header('Content-Type:application/json');
		$this->setLayout('blanco');
		$respuesta = array();
		$departamento = $this->_getSanitizedParam('departamento');
		$ciudadesModel = new Administracion_Model_DbTable_Ciudad();
		$ciudades = $ciudadesModel->getList("StateId='" . $departamento . "'", "");

		foreach ($ciudades as $key => $value) {
			$respuesta[$key]["CityId"] = $value->CityId;
			$respuesta[$key]["Municipio"] = utf8_encode($value->Municipio);
		}
		//$respuesta2["p"]="hola";

		echo json_encode($respuesta);
	}
	public function insertAction()
	{

		if ($this->_getSanitizedParam("company_cc") !== '') {
			return;
		}
		if ($this->_getSanitizedParam("company_cc") !== '') {
			return;
		}
		$cadenaHash = 'OmegaFondebraun2025';
		$hoy = date('Y-m-d');
		$hash = md5($cadenaHash . $hoy);
		if ($this->_getSanitizedParam("company_hash") !== $hash) {
			return;
		}

		$this->setLayout('blanco');

		$a = $_POST['familia'];

		$afiliacionesModel = new Administracion_Model_DbTable_Afiliacion();
		$afiliacionesGrupofamiliarModel = new Administracion_Model_DbTable_Afiliaciongrupofamiliar();
		$afiliacionobligacionModel = new Administracion_Model_DbTable_Afiliacionobligacion();

		$data = $this->getData();


		$uploadDocument = new Core_Model_Upload_Document();
		if ($_FILES['af_archivo_cedula']['name'] != '') {
			$data['af_archivo_cedula'] = $uploadDocument->upload("af_archivo_cedula");
		}

		if ($_FILES['af_archivo_bancaria']['name'] != '') {
			$data['af_archivo_bancaria'] = $uploadDocument->upload("af_archivo_bancaria");
		}

		if ($_FILES['af_archivo_laboral']['name'] != '') {
			$data['af_archivo_laboral'] = $uploadDocument->upload("af_archivo_laboral");
		}

		/* if($_FILES['af_archivo_menores']['name'] != ''){
						$data['af_archivo_menores'] = $uploadDocument->upload("af_archivo_menores");
					} */

		$id = $afiliacionesModel->insert($data);
		//echo $id;

		$tipo = $this->_getSanitizedParam('tipo');
		$idSesion = $this->_getSanitizedParam('idSesion');

		$hoy = date('Y-m-d');
		if ($tipo || $idSesion) {

			//si existe los datos que se envian al iniciar sesion y redireccionan al formulario
			$inicioModel = new Administracion_Model_DbTable_Iniciossesion();
			$inicioModel->editField($idSesion, 'inicios_sesion_act', "1");

			$userModel = new Sistema_Model_DbTable_User();
			$userModel->editField(Session::getInstance()->get("kt_login_id"), 'user_primer_act', '1');
			$userModel->editField(Session::getInstance()->get("kt_login_id"), 'user_ultima_act', $hoy);
		}


		$data2 = array();

		if ($id > 0) {
			$logModel = new Administracion_Model_DbTable_Logestado();
			$datalog["solicitud"] = $id;
			$datalog["estado"] = 0;
			$datalog["usuario"] = "Asociado";
			$datalog["fecha"] = date("Y-m-d h:i:s");
			$datalog["observacion"] = "";
			$logModel->insert($datalog);

			for ($i = 0; $i <= count($a); $i++) {
				$data2['afiliacion'] = $id;
				$data2["nombres_familia"] = $a["nombres_familia"][$i];
				$data2['apellidos_familia'] = $a["apellidos_familia"][$i];
				$data2['fecha_nacimiento_familia'] = $a["fecha_nacimiento_familia"][$i];
				$data2['documento_familia'] = $a["documento_familia"][$i];
				$data2['tipo_identificacion_familia'] = $a["tipo_identificacion_familia"][$i];
				$data2['parentesco_familia'] = $a["parentesco_familia"][$i];
				$data2['devolucion_fallecimiento'] = 0;
				/*echo '<pre>';
						print_r($data2);
						echo '</pre>';*/
				if ($data2["nombres_familia"] != "") {
					$id2 = $afiliacionesGrupofamiliarModel->insert($data2);
					//echo $id2;
				}
			}
		}

		
		for ($i = 0; $i < 4; $i++) {

			$nombre = $this->_getSanitizedParam("af_obligacion_nombre".$i);

			if ($nombre) {

				$dataafo["af_obligacion_af"]    	= $id;
				$dataafo["af_obligacion_nombre"]    = $nombre;
				$dataafo["af_obligacion_apellidos"] = $this->_getSanitizedParam("af_obligacion_apellidos".$i);
				$dataafo["af_obligacion_valor"]     = $this->_getSanitizedParam("af_obligacion_valor".$i);
				$dataafo["af_obligacion_fecha"]     = $this->_getSanitizedParam("af_obligacion_fecha".$i);

				$afiliacionobligacionModel->insert($dataafo);
			}
		}



		$data['id'] = $id;
		$data['log_log'] = print_r($data, true);
		$data['log_tipo'] = 'CREAR AFILIACION';
		$logModel = new Administracion_Model_DbTable_Log();
		$logModel->insert($data);

		if ($id > 0) {

			if ($this->enviarCorreo($id, $data['af_correo_personal']) == true) {

				if ($tipo || $idSesion) {

					header('location: /page/afiliacion?envio=1&correo=' . $this->_getSanitizedParam("af_correo_personal") . '&nombres=' . $this->_getSanitizedParam("af_nombres") . '&volver=volver');
				} else {
					header('location: /page/afiliacion?envio=1&correo=' . $this->_getSanitizedParam("af_correo_personal") . '&nombres=' . $this->_getSanitizedParam("af_nombres") . '');
				}
			} else {
				header('location: /page/afiliacion?envio=2');
			}
		} else {
			header('location: /page/afiliacion?envio=3');
		}
	}
	private function getData()
	{
		$data = array();

		$data['af_tipo_solicitud'] = $this->_getSanitizedParam("af_tipo_solicitud");
		$data['af_nombres'] = $this->_getSanitizedParam("af_nombres");
		$data['af_apellidos'] = $this->_getSanitizedParam("af_apellidos");
		$data['af_fecha_nacimiento'] = $this->_getSanitizedParam("af_fecha_nacimiento");
		if ($this->_getSanitizedParam("af_dep_nacimiento") == '') {
			$data['af_dep_nacimiento'] = '0';
		} else {
			$data['af_dep_nacimiento'] = $this->_getSanitizedParam("af_dep_nacimiento");
		}
		if ($this->_getSanitizedParam("af_lugar_nacimiento") == '') {
			$data['af_lugar_nacimiento'] = '0';
		} else {
			$data['af_lugar_nacimiento'] = $this->_getSanitizedParam("af_lugar_nacimiento");
		}
		if ($this->_getSanitizedParam("af_departamento") == '') {
			$data['af_departamento'] = '0';
		} else {
			$data['af_departamento'] = $this->_getSanitizedParam("af_departamento");
		}
		$data['af_direccion_domicilio'] = $this->_getSanitizedParam("af_direccion_domicilio");
		if ($this->_getSanitizedParam("af_lugar_domicilio") == '') {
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
		if ($this->_getSanitizedParam("af_lugar_expedicion") == '') {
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
		if ($this->_getSanitizedParam("af_correo_empresa") == '') {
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
		if ($this->_getSanitizedParam("af_salario_basico") == '') {
			$data['af_salario_basico'] = '0';
		} else {
			$data['af_salario_basico'] = str_replace(".", "", $this->_getSanitizedParam("af_salario_basico"));
		}
		if ($this->_getSanitizedParam("af_adicional_basico") == '') {
			$data['af_adicional_basico'] = '0';
		} else {
			$data['af_adicional_basico'] = str_replace(".", "", $this->_getSanitizedParam("af_adicional_basico"));
		}
		if ($this->_getSanitizedParam("af_salario_promedio") == '') {
			$data['af_salario_promedio'] = '0';
		} else {
			$data['af_salario_promedio'] = str_replace(".", "", $this->_getSanitizedParam("af_salario_promedio"));
		}
		if ($this->_getSanitizedParam("af_otros_ingresos") == '') {
			$data['af_otros_ingresos'] = '0';
		} else {
			$data['af_otros_ingresos'] = str_replace(".", "", $this->_getSanitizedParam("af_otros_ingresos"));
		}
		$data['af_otro_descripcion'] = $this->_getSanitizedParam("af_otro_descripcion");
		if ($this->_getSanitizedParam("af_activos") == '') {
			$data['af_activos'] = '0';
		} else {
			$data['af_activos'] = str_replace(".", "", $this->_getSanitizedParam("af_activos"));
		}
		if ($this->_getSanitizedParam("af_pasivos") == '') {
			$data['af_pasivos'] = '0';
		} else {
			$data['af_pasivos'] = str_replace(".", "", $this->_getSanitizedParam("af_pasivos"));
		}
		if ($this->_getSanitizedParam("af_patrimonio") == '') {
			$data['af_patrimonio'] = '0';
		} else {
			$data['af_patrimonio'] = str_replace(".", "", $this->_getSanitizedParam("af_patrimonio"));
		}
		$data['af_moneda_extranjera'] = $this->_getSanitizedParam("af_moneda_extranjera");
		$data['af_me_cuales'] = $this->_getSanitizedParam("af_me_cuales");
		$data['af_cuenta_extranjera'] = $this->_getSanitizedParam("af_cuenta_extranjera");
		$data['af_ext_banco'] = $this->_getSanitizedParam("af_ext_banco");
		$data['af_ext_numcuenta'] = $this->_getSanitizedParam("af_ext_numcuenta");
		$data['af_ext_moneda'] = $this->_getSanitizedParam("af_ext_moneda");
		$data['af_ext_ciudad'] = $this->_getSanitizedParam("af_ext_ciudad");
		$data['af_ext_pais'] = $this->_getSanitizedParam("af_ext_pais");
		if ($this->_getSanitizedParam("af_desc_mensual") == '') {
			$data['af_desc_mensual'] = '0';
		} else {
			$data['af_desc_mensual'] = str_replace(".", "", $this->_getSanitizedParam("af_desc_mensual"));
		}

		$data['af_obligaciones_personas'] = $this->_getSanitizedParam("af_obligaciones_personas");
		
		$data['af_desc_fecha'] = $this->_getSanitizedParam("af_desc_fecha");
		if (!$data['af_desc_fecha']) {
			$data['af_desc_fecha'] = '0000-00-00';
		}

		$data['af_auto_bienes'] = $this->_getSanitizedParam("af_auto_bienes");
		$data['af_archivo_cedula'] = $this->_getSanitizedParam("af_archivo_cedula");
		$data['af_archivo_constancia'] = $this->_getSanitizedParam("af_archivo_constancia");
		return $data;
	}

	private function getDataGrupofamiliar($id)
	{
		$data = array();
		$data['afiliacion'] = $id;
		$data['nombres_familia'] = $this->_getSanitizedParam("nombres_familia");
		$data['apellidos_familia'] = $this->_getSanitizedParam("apellidos_familia");
		$data['fecha_nacimiento_familia'] = $this->_getSanitizedParam("fecha_nacimiento_familia");
		$data['lugar_nacimiento_familia'] = $this->_getSanitizedParam("lugar_nacimiento_familia");
		$data['documento_familia'] = $this->_getSanitizedParam("documento_familia");
		$data['tipo_identificacion_familia'] = $this->_getSanitizedParam("tipo_identificacion_familia");
		$data['parentesco_familia'] = $this->_getSanitizedParam("parentesco_familia");
		if ($this->_getSanitizedParam("devolucion_fallecimiento") == '') {
			$data['devolucion_fallecimiento'] = '0';
		} else {
			$data['devolucion_fallecimiento'] = $this->_getSanitizedParam("devolucion_fallecimiento");
		}
		return $data;
	}
	public function enviarCorreo($id, $correo)
	{

		$hash = md5($id . "omega2020" . $id);


		$enlace = "https://fondebraun.com/page/afiliacion/firma?hash=" . $hash . "&id=" . $id . "#firma";
		$emailModel = new Core_Model_Mail();
		$asunto = "Solicitud firma electrónica afiliación FondeBraun";
		$content = '<p>Apreciado Colaborador, por favor ingrese al siguiente enlace para continuar con el proceso de firma electrónica
		</p>
		<a href="' . $enlace . '" target="_blank">Ingrese aquí</a><br><br>
		FondeBraun.';

		$emailModel->getMail()->setFrom("notificaciones@fondebraun.com.co", "Notificaciones FondeBraun");
		//$emailModel->getMail()->addBCC("desarrollo1@omegawebsystems.com", "Notificaciones FondeBraun");
		$emailModel->getMail()->addBCC("gerencia@fondebraun.com", "Notificaciones FondeBraun");
		$emailModel->getMail()->addBCC("proyectos@omegawebsystems.com", "Notificaciones FondeBraun");
		$emailModel->getMail()->addAddress($correo, "Notificaciones FondeBraun");

		$emailModel->getMail()->Subject = $asunto;
		$emailModel->getMail()->msgHTML($content);
		$emailModel->getMail()->AltBody = $content;
		return $emailModel->sed();
	}

	public function firmaAction()
	{
		$regionalModel = new Administracion_Model_DbTable_Regional();
		$this->_view->regional = $regionalModel->getList("", " nombre ASC ");
		$id = $this->_getSanitizedParam("id");
		$hash = md5($id . "omega2020" . $id);
		$hash2 = $this->_getSanitizedParam("hash");
		$fecha = date("d");
		$fecha2 = 25;
		$fecha;
		if (($hash == $hash2) & $hash != "" & $id != "") {
			$header = $this->_view->getRoutPHP('modules/page/Views/partials/botonera2.php');
			$this->getLayout()->setData("header", $header);
			$afiliacionesModel = new Administracion_Model_DbTable_Afiliacion();
			$firmasModel = new Administracion_Model_DbTable_Firmas();
			$afiliacionesGrupofamiliarModel = new Administracion_Model_DbTable_Afiliaciongrupofamiliar();
			$afiliacionesbeneficiarioModel = new Administracion_Model_DbTable_Afiliacionbeneficiario();
			$afiliacionobligacionModel = new Administracion_Model_DbTable_Afiliacionobligacion();

			$ciudadModel = new Administracion_Model_DbTable_Ciudad();
			$this->_view->ciudades = $ciudadModel->getList("", " Municipio ASC ");
			$departamentosModel = new Administracion_Model_DbTable_Departamentos();
			$departamentos = $this->_view->departamentos = $departamentosModel->getList("", "Description ASC");
			$existe = $firmasModel->getList("afiliacion=" . $id . "", "");
			$this->_view->existe = $existe;
			$this->_view->afiliacion = $afiliacionesModel->getList("af_id='$id'", "")[0];
			$this->_view->afiliacionGf = $afiliacionesGrupofamiliarModel->getList("afiliacion='$id'", "");
			$this->_view->afiliacionOb = $afiliacionobligacionModel->getList("af_obligacion_af ='$id'", "");
		} else {
			header('location: /page/afiliacion/');
		}
	}
	public function firmarAction()
	{
		$this->setLayout('blanco');
		if ($this->_getSanitizedParam("submit") == "enviar") {
			$firmasModel = new Administracion_Model_DbTable_Firmas();
			$data = $this->getDataFirmas();
			$id = $firmasModel->insert($data);

			//$logModel->insert($datalog);
			$data['id'] = $id;
			$data['log_log'] = print_r($data, true);
			$data['log_tipo'] = 'CREAR FIRMA';
			$logModel = new Administracion_Model_DbTable_Log();
			$logModel->insert($data);
			if ($id > 0) {
				$afiliacionModel = new Administracion_Model_DbTable_Afiliacion();
				$logModel = new Administracion_Model_DbTable_Logestado();
				$datalog["solicitud"] = $data['afiliacion'];
				$datalog["estado"] = 13;
				$datalog["usuario"] = "Asociado";
				$datalog["fecha"] = date("Y-m-d h:i:s");
				$datalog["observacion"] = "";
				$logModel->insert($datalog);
				$afiliacionModel->editField($data['afiliacion'], "estado", 1);
				$firma = $firmasModel->getById($id);
				//$this->enviarAsesor($firma->afiliacion);
				$this->enviarAlertaGerencia($firma->afiliacion);
				$this->enviarCorreofirma($id);
				header('location: /page/afiliacion?firma=1');
			}
		} else {
			header('location: /page/afiliacion/');
		}
	}
	public function enviarCorreofirma($id)
	{
		$afiliacionModel = new Administracion_Model_DbTable_Afiliacion();
		//$comiteModel = new Administracion_Model_DbTable_Comiteafiliacion();
		$firmaModel = new Administracion_Model_DbTable_Firmas();
		$firma = $firmaModel->getById($id);
		$afiliacion = $afiliacionModel->getById($firma->afiliacion);
		$emailModel = new Core_Model_Mail();
		$asunto = "Solicitud firma electrónica afiliación FondeBraun";
		$content = '<p>Apreciado Colaborador,  el documento ha sido firmado exitosamente, la solicitud ingresa a proceso de validación, pronto estaremos notificando una cordial Bienvenida a nuestro Fondo de empleados.
		</p>
		FondeBraun, para todos.
		';

		//$emailModel->getMail()->setFrom("notificaciones@fondebraun.com.co", "Notificaciones FondeBraun");
		$emailModel->getMail()->addBCC("desarrollo8@omegawebsystems.com");
		//$emailModel->getMail()->addBCC("desarrollo3@omegawebsystems.com");

		$emailModel->getMail()->addAddress($afiliacion->af_correo_personal);

		$emailModel->getMail()->Subject = $asunto;
		$emailModel->getMail()->msgHTML($content);
		$emailModel->getMail()->AltBody = $content;
		return $emailModel->sed();
	}


	public function enviarAsesor($id)
	{
		$afiliacionModel = new Administracion_Model_DbTable_Afiliacion();

		$firmaModel = new Administracion_Model_DbTable_Firmas();


		$firmas = $firmaModel->getList("afiliacion='$id'", "id DESC")[0];

		$this->_view->id = $id;

		$this->_view->numero = $numero = str_pad($id, 6, "0", STR_PAD_LEFT);



		$emailModel = new Core_Model_Mail();

		$asunto = " Solicitud aprobación afiliacion" . $numero . "";

		$content = "<br>Apreciado Colaborador, la solicitud de afiliación WEB" . $numero . " requiere de su validación: ";





		$hash = md5("omega" . $id);



		$userModel = new Administracion_Model_DbTable_Usuario();
		$regionalModel = new Administracion_Model_DbTable_Regional();
		$afiliacion = $afiliacionModel->getById($id);
		$regional = $regionalModel->getById($afiliacion->sede_laboral);
		$aprobadores = $userModel->getById($regional->asesor);





		$email = $aprobadores->user_email;


		$user_id = $aprobadores->user_id;

		$codificado = base64_encode($user_id);

		$codificado = str_replace("=", "_", $codificado);

		//envio

		$content1 = $content . "<br><br><br>Por favor ingrese al siguiente enlace y valide su solicitud <a href='https://vinculacion.fondebraun.com/page/general/index?id=" . $id . "&e=" . $hash . "&f=" . $firmas->id . "&i=" . $codificado . "'><button type='button' class='btn btn-primary' style='background:#0084C9; color:#FFFFFF; padding:5px 10px;'>Ingresar</button></a><br><br>fondebraun, para todos.";



		$emailModel->getMail()->ClearAllRecipients();

		$emailModel->getMail()->setFrom("notificaciones@fondebraun.com.co", "Notificaciones Sistema de afiliaciones");

		$emailModel->getMail()->addBCC("desarrollo8@omegawebsystems.com");
		//$emailModel->getMail()->addAddress("desarrollo5@omegawebsystems.com");
		$emailModel->getMail()->addAddress("" . $email);



		$emailModel->getMail()->Subject = $asunto;

		$emailModel->getMail()->msgHTML($content1);

		$emailModel->getMail()->AltBody = $content;

		$emailModel->sed();
	}




	public function enviarAlertaGerencia($id)
	{
		$afiliacionModel = new Administracion_Model_DbTable_Afiliacion();

		$firmaModel = new Administracion_Model_DbTable_Firmas();


		$firmas = $firmaModel->getList("afiliacion='$id'", "id DESC")[0];

		$this->_view->id = $id;

		$this->_view->numero = $numero = str_pad($id, 6, "0", STR_PAD_LEFT);



		$emailModel = new Core_Model_Mail();

		$asunto = " Solicitud aprobación afiliacion" . $numero . "";

		$content = "<br>Apreciado Colaborador, la solicitud de afiliación WEB" . $numero . " requiere de su validación: ";


		$content1 = $content . "<br><br><br>Por favor ingrese al siguiente enlace y valide su solicitud <a href='https://www.fondebraun.com/administracion/firmas'><button type='button' class='btn btn-primary' style='background:#0084C9; color:#FFFFFF; padding:5px 10px;'>Ingresar</button></a><br><br>fondebraun.";




		$hash = md5("omega" . $id);



		$userModel = new Administracion_Model_DbTable_Usuario();
		$regionalModel = new Administracion_Model_DbTable_Regional();
		$afiliacion = $afiliacionModel->getById($id);
		if ($afiliacion->sede_laboral) {
			$regional = $regionalModel->getById($afiliacion->sede_laboral);
			$aprobadores = $userModel->getById($regional->asesor);
			$email = $aprobadores->user_email;
			$user_id = $aprobadores->user_id;

			$codificado = base64_encode($user_id);

			$codificado = str_replace("=", "_", $codificado);

			//envio

			//$content1 = $content . "<br><br><br>Por favor ingrese al siguiente enlace y valide su solicitud <a href='https://vinculacion.fondebraun.com/page/general/index?id=" . $id . "&e=" . $hash . "&f=" . $firmas->id . "&i=" . $codificado . "'><button type='button' class='btn btn-primary' style='background:#0084C9; color:#FFFFFF; padding:5px 10px;'>Ingresar</button></a><br><br>fondebraun, para todos.";
		}




		$emailModel->getMail()->ClearAllRecipients();

		$emailModel->getMail()->setFrom("notificaciones@fondebraun.com.co", "Notificaciones Sistema de afiliaciones");

		$emailModel->getMail()->addAddress("gerencia@fondebraun.com", "Validación solicitud");

		$userModel = new Administracion_Model_DbTable_Usuario();
		$aprobadores = $userModel->getList(" user_level='8' ", "");
		foreach ($aprobadores as $key => $value) {
			$emailGerencia = $value->user_email;
			if ($emailGerencia != '') {
				$emailModel->getMail()->addBCC($emailGerencia);
			}
		}
		$emailModel->getMail()->addBCC("desarrollo8@omegawebsystems.com");
		$emailModel->getMail()->addBCC("proyectos@omegawebsystems.com");
		//$emailModel->getMail()->addAddress("" . $email);




		$emailModel->getMail()->Subject = $asunto;

		$emailModel->getMail()->msgHTML($content1);

		$emailModel->getMail()->AltBody = $content1;

		$emailModel->sed();
	}




	private function getDataFirmas()
	{
		$data = array();
		if ($this->_getSanitizedParam("afiliacion") == '') {
			$data['afiliacion'] = '0';
		} else {
			$data['afiliacion'] = $this->_getSanitizedParam("afiliacion");
		}
		$data['fecha_firma'] = date("Y-m-d H:i:s");
		$data['ip'] = $_SERVER['REMOTE_ADDR'];
		$data['firma'] = $this->_getSanitizedParam("firma");
		$data['font'] = $this->_getSanitizedParam("font-input");
		if ($this->_getSanitizedParam("validacion") == '') {
			$data['validacion'] = '0';
		} else {
			$data['validacion'] = $this->_getSanitizedParam("validacion");
		}
		if ($this->_getSanitizedParam("fecha_validacion") == '') {
			$data['fecha_validacion'] = '';
		} else {
			$data['fecha_validacion'] = $this->_getSanitizedParam("fecha_validacion");
		}

		return $data;
	}
	public function quitarPuntos($x)
	{
		$x = str_replace(".", "", $x);
		return $x;
	}
	public function validarUsuarioAction()
	{
		header('Content-Type:application/json');
		$this->setLayout('blanco');
		$afiliacionesModel = new Administracion_Model_DbTable_Afiliacion();
		$cedula = $this->_getSanitizedParam("documento");




		$afiliaciones = $afiliacionesModel->getList("af_num_documento= '$cedula' AND af_tipo_solicitud = 'Afiliacion'", "");
		$solicitud = count($afiliaciones);
		$respuesta["solicitud"] = $solicitud;
		echo json_encode($respuesta);
	}
	public function separarNombre($nombreCompleto)
	{
		// Dividir el nombre completo en partes usando espacios como delimitadores
		$partes = explode(' ', $nombreCompleto);

		// Tomar las dos primeras partes como apellidos
		$apellido1 = isset($partes[0]) ? $partes[0] : '';
		$apellido2 = isset($partes[1]) ? $partes[1] : '';

		// Unir el resto de las partes como nombre
		$nombre = '';
		if (count($partes) > 2) {
			$nombre = implode(' ', array_slice($partes, 2));
		}

		// Retornar un array con apellidos y nombre
		return [
			'apellidos' => $apellido1 . ' ' . $apellido2,
			'nombre' => $nombre
		];
	}
}

<?php 
class Page_general2Controller extends Page_mainController
{

public function indexAction(){
    // Obtener la lista de regionales y enviarla a la vista
    $regionalModel = new Administracion_Model_DbTable_Regional();
    $this->_view->regional = $regionalModel->getList("", "nombre ASC");

    // Obtener los parámetros y limpiarlos
    $id = $this->_getSanitizedParam("id");
    $firma = $this->_getSanitizedParam("f");
    $hash = md5("omega".$id);
    $hash2 = $this->_getSanitizedParam("e");
    $i = $this->_getSanitizedParam("i");

    // Verificar que los hashes coincidan para validar la solicitud
    if ($hash == $hash2) {
        // Incluir un header personalizado en el layout
        $header = $this->_view->getRoutPHP('modules/page/Views/partials/botonera2.php');
        $this->getLayout()->setData("header", $header);

        // Decodificar el parámetro "i" para obtener el ID del usuario
        $e = str_replace("_", "=", $i);
        $user_id = base64_decode($e);
        $userModel = new Administracion_Model_DbTable_Usuario();
        $aprobador = $userModel->getById($user_id);
        $this->_view->aprobador = $aprobador;
      

        // Definir las opciones de validación
        $this->_view->validaciones = $this->getEstados();
        $tipo = 3;

        // Verificar si el usuario ya aprobó o rechazó esta solicitud
        $comiteModel = new Administracion_Model_DbTable_Comiteafiliacion();
        $existe = $comiteModel->getList(" id_afiliacion='$id' AND comite_user_id='$user_id' AND comite_tipo='$tipo' AND (comite_aprobacion='1' OR comite_aprobacion='4') ", "id DESC");
        $this->_view->existe = $existe;

        // Obtener información sobre la afiliación y su grupo familiar
        $afiliacionesModel = new Administracion_Model_DbTable_Afiliacion();
        $afiliacionesGrupofamiliarModel = new Administracion_Model_DbTable_Afiliaciongrupofamiliar();
        $ciudadModel = new Administracion_Model_DbTable_Ciudad();
        $this->_view->ciudades = $ciudadModel->getList("", "Municipio ASC");
        $departamentosModel =  new Administracion_Model_DbTable_Departamentos();
        $departamentos = $this->_view->departamentos = $departamentosModel->getList("", "Description ASC");
        $this->_view->afiliacion = $afiliacionesModel->getList("af_id='$id'", "")[0];
        $this->_view->afiliacionGf = $afiliacionesGrupofamiliarModel->getList("afiliacion='$id'", "");
        $afiliacionobligacionModel = new Administracion_Model_DbTable_Afiliacionobligacion();
        $this->_view->afiliacionOb = $afiliacionobligacionModel->getList("af_obligacion_af ='$id'", "");
    } else {
        // Redirigir si los hashes no coinciden
        header('location: /page/afiliacion/');
    }
}



public function guardadoAction(){
    $header = $this->_view->getRoutPHP('modules/page/Views/partials/botonera2.php');
    $this->getLayout()->setData("header",$header);

}


public function guardarAction(){
    // Obtener los parámetros y limpiarlos
    $id = $this->_getSanitizedParam("id");
    $firma = $this->_getSanitizedParam("f");
    $aprobacion = $this->_getSanitizedParam("aprobacion");
    $comite_sueldo = $this->_getSanitizedParam("comite_sueldo") >= 1 ? $this->_getSanitizedParam("comite_sueldo") : 0;
    $comite_pago = $this->_getSanitizedParam("comite_pago") >= 1 ? $this->_getSanitizedParam("comite_pago") : 0;
    $comite_empresa = $this->_getSanitizedParam("comite_empresa");
    $observacion = $this->_getSanitizedParam("observacion");
    $fecha = $this->_getSanitizedParam("fecha");
    $usuario = $this->_getSanitizedParam("usuario");
    $firma_usuario = $this->_getSanitizedParam("firma");
    $font = $this->_getSanitizedParam("font");
    $numero_consulta = $this->_getSanitizedParam("numero_consulta");
    $codigo_asociado = $this->_getSanitizedParam("codigo_asociado");
    $tipo = 3;

    // Crear instancia del modelo Comiteafiliacion
    $comiteModel = new Administracion_Model_DbTable_Comiteafiliacion();

    // Crear array con los datos a guardar
    $data['id_afiliacion'] = $id;
    $data['id_firma'] = $firma;
    $data['comite_aprobacion'] = $aprobacion;  
    $data['comite_sueldo'] = $comite_sueldo;
    $data['comite_pago'] = $comite_pago;  
    $data['comite_empresa'] = $comite_empresa;
    $data['comite_observacion'] = $observacion;
    $data['comite_user_id'] = $usuario;
    $data['comite_fecha'] = $fecha;
    $data['comite_tipo'] = $tipo;
    $data['comite_firma'] = $firma_usuario;
    $data['font'] = $font;
    $data['numero_consulta'] = $numero_consulta;
    $data['codigo_asociado'] = $codigo_asociado;

    // Insertar los datos si el ID no está vacío
    if($id != "") {
        $comiteModel->insert($data);
        $logModel= new Administracion_Model_DbTable_Logestado();
					$datalog["solicitud"]=$id;
					$datalog["estado"]=3;
					$datalog["usuario"]=$_SESSION["kt_login_name"];
					$datalog["fecha"]=date("Y-m-d h:i:s");
					$datalog["observacion"]=$observacion;
					$logModel->insert($datalog);
    }

    // Obtener información adicional necesaria
    $firmaModel = new Administracion_Model_DbTable_Firmas();
    $firma = $firmaModel->getById($firma);

  

    // Obtener modelos necesarios
    $afiliacionModel = new Administracion_Model_DbTable_Afiliacion();

    // Actualizar los datos de la afiliación y la firma según la aprobación
    $firma = $firmaModel->getList("afiliacion=$id", "")[0];
    $hoy = date("Y-m-d");
    if ($aprobacion == 1) {
        $afiliacionModel->editField($id, "af_validacion", "3");
        $afiliacionModel->editField($id, "af_fecha_validacion", $hoy);
        $afiliacionModel->editField($id, "af_estado", "3");
        $firmaModel->editField($firma->id, "validacion", "3");
        $firmaModel->editField($firma->id, "fecha_validacion", $hoy);
       
    } else if ($aprobacion == 2) {
        $afiliacionModel->editField($id, "af_validacion", "4");
        $afiliacionModel->editField($id, "af_fecha_validacion", $hoy);
        $afiliacionModel->editField($id, "af_estado", "4");
        $firmaModel->editField($firma->id, "validacion", "4");
        $firmaModel->editField($firma->id, "fecha_validacion", $hoy);
    }
   $this->enviaraprobacion($id, $aprobacion, $observacion);
   // Notificar al aprobador
    $this->notificaraprobador($id, $data);
    // Redireccionar al usuario a una página de confirmación
    header('location: /page/general2/guardado');
}


public function notificaraprobador($id,$data){
    // Inicializa una variable de validación
    $validacion1 = "";
    
    // Obtiene el estado de aprobación desde los datos recibidos
    $validacion = $data['comite_aprobacion'];
    
    // Determina el texto de validación basado en el estado de aprobación
    if($validacion=="1"){
        $validacion1="Revisado";
    }

    // Instancia el modelo de afiliación y obtiene la afiliación por ID con ceros a la izquierda para el formato
    $afiliacionModel = new Administracion_Model_DbTable_Afiliacion();
    $numero = str_pad($id,6,"0",STR_PAD_LEFT);
    $afiliacion = $afiliacionModel->getById($id);

    // Prepara el correo electrónico para enviar
    $emailModel = new Core_Model_Mail();
    $asunto = "Confirmación solicitud de afiliación WEB".$numero."";

    // Obtiene la información del aprobador usando el modelo de usuario
    $usuarioModel = new Administracion_Model_DbTable_Usuario();
    $aprobador = $usuarioModel->getById($data['comite_user_id']);

    // Prepara el correo del aprobador y la observación
    $correo1 = $aprobador->user_email;
    $observacion = "-";
    if($data['comite_observacion']!=""){
        $observacion=$data['comite_observacion'];
    }

    // Crea el contenido del correo usando HTML
    $content = '
    <p>Estimado usuario, usted dio su opinión respecto a la solicitud de afiliación <b>WEB'.$numero.'</b>,<br>
    Validación: <b>'.$validacion1.'</b><br>
    Observación: <b>'.$observacion.'</b><br>
    Fecha: <b>'.$data['comite_fecha'].'</b><br>
    </p>';

    // Configura el correo y lo envía
    $emailModel->getMail()->setFrom("notificaciones@fondebraun.com.co", "Notificaciones FondeBraun");
    $emailModel->getMail()->addBCC("desarrollo8@omegawebsystems.com");
    $emailModel->getMail()->addAddress("".$correo1);
    $emailModel->getMail()->Subject = $asunto;
    $emailModel->getMail()->msgHTML($content);
    $emailModel->getMail()->AltBody = $content;
    $emailModel->sed();
}

public function enviaraprobacion($id, $validacion, $observacion)
{
    // Inicializa la variable de estado de validación
    $validacion1 = "";
    
    // Establece el estado de la validación según el parámetro recibido
    if ($validacion == "1") {
        $validacion1 = "APROBADA";
    } else {
        $validacion1 = "RECHAZADA";
    }

    // Obtiene la información de la afiliación y el correo del solicitante
    $afiliacionModel = new Administracion_Model_DbTable_Afiliacion();
    $numero = str_pad($id, 6, "0", STR_PAD_LEFT);
    $afiliacion = $afiliacionModel->getById($id);
    $email = $afiliacion->af_correo_personal;


    // Prepara el correo electrónico
    $emailModel = new Core_Model_Mail();
    $asunto = "Notificación solicitud de afiliación WEB" . $numero . "";

    // Prepara el contenido del correo según el resultado de la validación
    $content = '<p>Estimado asociado(a), su solicitud de afiliación <b>WEB' . $numero . '</b> fue <b>' . $validacion1 . '</b></p>';
    if ($validacion1 == "APROBADA") {
        $content .= "<p>Bienvenido(a) al Fondo de empleados de FONDEBRAUN, a partir del próximo mes puedes ingresar a nuestra zona privada, ten en cuenta que tus accesos de ingreso por defecto en usuario y contraseña es tu número de documento</p>";
    }
    if ($observacion != "") {
        $content .= "Observación: " . $observacion;
    }

    // Configura y envía el correo
    $emailModel->getMail()->setFrom("gerencia@fondebraun.com", "Notificaciones FONDEBRAUN");
    $emailModel->getMail()->addBCC("Proyectos@omegawebsystems.com");
    $emailModel->getMail()->addBCC("desarrollo8@omegawebsystems.com");
    $emailModel->getMail()->addAddress("" . $email);
    $emailModel->getMail()->Subject = $asunto;
    $emailModel->getMail()->msgHTML($content);
    $emailModel->getMail()->AltBody = $content;
    $emailModel->sed();
}

	public function getEstados()
	{
		$data = [];
		$data[0] = "Radicado";
		$data[1] = "Entrevista";
		$data[2] = "En revisión";
		$data[3] = "Aprobado";
		$data[4] = "Rechazado";

		return $data;
	}

}

?>
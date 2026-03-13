<?php 
class Page_gerenciaafiliacionesController extends Page_mainController
{

public function indexAction(){
    $regionalModel = new Administracion_Model_DbTable_Regional();
	$this->_view->regional = $regionalModel->getList(""," nombre ASC ");
    $id=$this->_getSanitizedParam("id");
    // print_r($id);
    $firma=$this->_getSanitizedParam("f");
    $hash = md5("omega".$id);
    $hash2=$this->_getSanitizedParam("e");
    $i=$this->_getSanitizedParam("i");
    if($hash==$hash2){
        $header = $this->_view->getRoutPHP('modules/page/Views/partials/botonera2.php');
    $this->getLayout()->setData("header",$header);
    $e = str_replace("_","=",$i);
    $user_id = base64_decode($e);
    $userModel = new Administracion_Model_DbTable_Usuario();
    $aprobador = $userModel->getById($user_id);
    $this->_view->aprobador = $aprobador;
    $this->_view->validaciones = $this->getEstados();
    $tipo=1;
    
    $comiteModel = new Administracion_Model_DbTable_Comiteafiliacion();
    $existe = $comiteModel->getList(" id_afiliacion='$id' AND comite_user_id='$user_id' AND comite_tipo='$tipo' AND (comite_aprobacion='1' OR comite_aprobacion='4') ","");
    $this->_view->existe = $existe;
    $afiliacionesModel = new Administracion_Model_DbTable_Afiliacion();
    $afiliacionesGrupofamiliarModel = new Administracion_Model_DbTable_Afiliaciongrupofamiliar();
    $ciudadModel = new Administracion_Model_DbTable_Ciudad();
    $afiliacionobligacionModel = new Administracion_Model_DbTable_Afiliacionobligacion();
	$this->_view->ciudades = $ciudadModel->getList(""," Municipio ASC ");
	$departamentosModel =  new Administracion_Model_DbTable_Departamentos();
	$departamentos=$this->_view->departamentos = $departamentosModel->getList("","Description ASC");
    $this->_view->afiliacion=$afiliacionesModel->getList("af_id='$id'","")[0];
    $this->_view->afiliacionGf=$afiliacionesGrupofamiliarModel->getList("afiliacion='$id'","");
    $empresasModel =  new Administracion_Model_DbTable_Empresas();
    $empresas = $this->_view->empresas = $empresasModel->getList("empresa_estado ='1'", "orden ASC");
    $this->_view->afiliacionOb = $afiliacionobligacionModel->getList("af_obligacion_af ='$id'", "");

    }else{
        header('location: /page/afiliacion/');
    }
}
public function guardadoAction(){
    $header = $this->_view->getRoutPHP('modules/page/Views/partials/botonera2.php');
    $this->getLayout()->setData("header",$header);

}
public function guardarAction(){
    $id = $this->_getSanitizedParam("id");
    $firma=$this->_getSanitizedParam("f");
    $aprobacion = $this->_getSanitizedParam("aprobacion");
    $comite_sueldo = $this->_getSanitizedParam("comite_sueldo");
    $comite_pago = $this->_getSanitizedParam("comite_pago");
    $comite_empresa = $this->_getSanitizedParam("comite_empresa");
    $observacion = $this->_getSanitizedParam("observacion");
    $fecha = $this->_getSanitizedParam("fecha");
    $usuario = $this->_getSanitizedParam("usuario");
    $firma_usuario = $this->_getSanitizedParam("firma");
    $font = $this->_getSanitizedParam("font");
    $numero_consulta = $this->_getSanitizedParam("numero_consulta");
    $codigo_asociado = $this->_getSanitizedParam("codigo_asociado");
    $tipo = 1;
    $afiliacionModel = new Administracion_Model_DbTable_Afiliacion();
    $comiteModel = new Administracion_Model_DbTable_Comiteafiliacion();
    $firmaModel = new Administracion_Model_DbTable_Firmas();
    $firma=$firmaModel->getList("afiliacion=$id","")[0];
    $data['id_afiliacion'] = $id;
    $data['id_firma	'] = $firma->id;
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
    if($id!=""){
        $comiteModel->insert($data);
          $logModel= new Administracion_Model_DbTable_Logestado();
					$datalog["solicitud"]=$id;
					$datalog["estado"]=1;
					$datalog["usuario"]=$_SESSION["kt_login_name"];
					$datalog["fecha"]=date("Y-m-d h:i:s");
					$datalog["observacion"]=$observacion;
					$logModel->insert($datalog);
    }
  
    $hoy = date("Y-m-d");

    if($aprobacion==1){
    
    
    /*
		$data[0] = "Radicado";
		$data[1] = "Entrevista";
		$data[2] = "En revisión";
		$data[3] = "Aprobado";
		$data[4] = "Rechazado";
    */
    
        $afiliacionModel->editField($id,"af_validacion","1");
        $afiliacionModel->editField($id,"af_fecha_validacion",$hoy);
        $afiliacionModel->editField($id,"af_estado","1");
        $firmaModel->editField($firma->id,"validacion","1");
        $firmaModel->editField($firma->id,"fecha_validacion",$hoy);
        $this->enviarageneral3();
    }else if($aprobacion==2){ 
        $afiliacionModel->editField($id,"af_validacion","4");
        $afiliacionModel->editField($id,"af_fecha_validacion",$hoy);
        $afiliacionModel->editField($id,"af_estado","4");
        $firmaModel->editField($firma->id,"validacion","4");
        $firmaModel->editField($firma->id,"fecha_validacion",$hoy);
        $this->enviaraprobacion($id, $aprobacion, $observacion);
        
    }
    $this->notificaraprobador($id,$data);
    
   
    
  
    
    
    /*
    $aprobado = count($comiteModel->getList(" comite_solicitud_id='$id' AND comite_aprobacion='1' AND comite_tipo='$tipo' ",""));
    $rechazado = count($comiteModel->getList(" comite_solicitud_id='$id' AND comite_aprobacion='2' AND comite_tipo='$tipo' ",""));
    $aplazado = count($comiteModel->getList(" comite_solicitud_id='$id' AND comite_aprobacion='3' AND comite_tipo='$tipo' ",""));
    $afiliacionModel = new Administracion_Model_DbTable_Afiliacion;
    $hoy = date("Y-m-d");
    $this->notificaraprobador($id,$data);
    if($aprobado>=3){
        $afiliacionModel->editField($id,"validacion","1");
        $afiliacionModel->editField($id,"fecha_validacion",$hoy);
        $this->enviaraprobacion($id,"1",$observacion);
    }
    if($rechazado>=3){
        $afiliacionModel->editField($id,"validacion","4");
        $afiliacionModel->editField($id,"fecha_validacion",$hoy);
        $this->enviaraprobacion($id,"2",$observacion);
    }
    */
        
    header('location: /page/gerenciaafiliaciones/guardado');

}
public function notificaraprobador($id,$data){
    $validacion1 = "";
    $validacion = $data['comite_aprobacion'];
    if($validacion=="1"){
        $validacion1="Aprobado";
    }
    if($validacion=="2"){
        $validacion1="Rechazado";
    }
    $afiliacionModel = new Administracion_Model_DbTable_Afiliacion();
    $numero = str_pad($id,6,"0",STR_PAD_LEFT);
    $afiliacion = $afiliacionModel->getById($id);

    $emailModel = new Core_Model_Mail();
    $asunto = "Confirmación solicitud de afiliación WEB".$numero."";

    $usuarioModel = new Administracion_Model_DbTable_Usuario();
    $aprobador = $usuarioModel->getById($data['comite_user_id']);

    $correo1 = $aprobador->user_email;
    $observacion = "-";
    if($data['comite_observacion']!=""){
        $observacion=$data['comite_observacion'];
    }

    $content = '
    <p>Estimado usuario, usted dio su opinión respecto a la solicitud de afiliación <b>WEB'.$numero.'</b>,<br>
    Validación: <b>'.$validacion1.'</b><br>
    Observación: <b>'.$observacion.'</b><br>
    Fecha: <b>'.$data['comite_fecha'].'</b><br>
    </p>';

    $emailModel->getMail()->setFrom("notificaciones@fondebraun.com.co", "Notificaciones FONDEBRAUN");
    $emailModel->getMail()->addBCC("desarrollo8@omegawebsystems.com");
    $emailModel->getMail()->addBCC("Proyectos@omegawebsystems.com");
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
    $emailModel->getMail()->addAddress("" . $email);
    $emailModel->getMail()->Subject = $asunto;
    $emailModel->getMail()->msgHTML($content);
    $emailModel->getMail()->AltBody = $content;
    $emailModel->sed();
}

function enviarageneral3()
{
    // Crear instancias de los modelos necesarios
    $afiliacionModel = new Administracion_Model_DbTable_Afiliacion();
    $firmaModel = new Administracion_Model_DbTable_Firmas();
    $emailModel = new Core_Model_Mail();
    $userModel = new Administracion_Model_DbTable_Usuario();

    // Obtener el parámetro "id" y limpiarlo
    $id = $this->_getSanitizedParam("id");

    // Obtener la última firma asociada a la afiliación
    $firmas = $firmaModel->getList("afiliacion='$id'", "id DESC")[0];

    // Preparar el número de afiliación con ceros a la izquierda
    $numero = str_pad($id, 6, "0", STR_PAD_LEFT);

    // Configurar la vista con los datos necesarios
    $this->_view->id = $id;
    $this->_view->numero = $numero;

    // Crear el asunto del correo
    $asunto = "Solicitud aprobación afiliacion " . $numero;

    // Crear el contenido del correo
    $content = "<br>Asistencia de presidencia, la solicitud de afiliación WEB" . $numero . " requiere de su validación: ";
    $hash = md5("omega" . $id);
    $aprobadores = $userModel->getList(" user_level='12' ", "");

    // Iterar sobre los aprobadores y enviarles un correo
    foreach ($aprobadores as $key => $value) {
        $email = $value->user_email;
        $user_id = $value->user_id;
        $codificado = str_replace("=", "_", base64_encode($user_id));

        // Construir el contenido del correo con el enlace personalizado para cada aprobador
        $content1 = $content . "<br><br><br><span>Por favor ingrese al siguiente enlace y valide su solicitud </span>
            <a href='https://fondebraun.com/page/general3/index?id=" . $id . "&e=" . $hash . "&f=" . $firmas->id  . "&i=" . $codificado . "'>
                <button type='button' class='btn btn-primary' style='background:#0084C9; color:#FFFFFF; padding:5px 10px;'>Ingresar</button>
            </a><br><br>
            <span>Fondebraun.</span>";

        // Configurar el correo
        $emailModel->getMail()->ClearAllRecipients();
        $emailModel->getMail()->setFrom("notificaciones@fondebraun.com.co", "Notificaciones sistema de afiliaciones Fondebraun");
        $emailModel->getMail()->addBCC("desarrollo8@omegawebsystems.com");
        $emailModel->getMail()->addAddress($email);
        $emailModel->getMail()->Subject = $asunto;
        $emailModel->getMail()->msgHTML($content1);
        $emailModel->getMail()->AltBody = $content;
        $emailModel->sed(); // Se necesita más contexto sobre esta función

        // Envío del correo
    }

    // Redirigir al usuario a una página de confirmación
    header("Location:/administracion/firmas/general3enviado/");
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
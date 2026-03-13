<?php 
class Page_general3Controller extends Page_mainController
{

public function indexAction(){
    $regionalModel = new Administracion_Model_DbTable_Regional();
		$this->_view->regional = $regionalModel->getList(""," nombre ASC ");
    $id=$this->_getSanitizedParam("id");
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
    $tipo=2;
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
    $afiliacionesBeneficiario=new Administracion_Model_DbTable_Afiliacionbeneficiario();
    $this->_view->afiliacionB=$afiliacionesBeneficiario->getList("afiliacion='$id'","");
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
    $this->setLayout('blanco');
    $id = $this->_getSanitizedParam("id");
    $firma=$this->_getSanitizedParam("f");
    $aprobacion = $this->_getSanitizedParam("aprobacion");
    $comite_sueldo = $this->_getSanitizedParam("comite_sueldo") >=1 ? $this->_getSanitizedParam("comite_sueldo") : 0;
    $comite_pago = $this->_getSanitizedParam("comite_pago")>=1 ? $this->_getSanitizedParam("comite_pago") : 0;
    $comite_empresa = $this->_getSanitizedParam("comite_empresa");

   
    $observacion = $this->_getSanitizedParam("observacion");
    $fecha = $this->_getSanitizedParam("fecha");
    $usuario = $this->_getSanitizedParam("usuario");
    $firma_usuario = $this->_getSanitizedParam("firma");
    $font = $this->_getSanitizedParam("font");
    $consulta = "";
    $codigo_asociado = $this->_getSanitizedParam("codigo_asociado");
    $tipo = 2;
    $comiteModel = new Administracion_Model_DbTable_Comiteafiliacion();

    $data['id_afiliacion'] = $id;
    $data['id_firma	'] = $firma;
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
    $data['consulta'] = $consulta;
    $data['codigo_asociado'] = $codigo_asociado;
    if($id!=""){
    //print_r($data);
    $idc=$comiteModel->insert($data);
    //echo $idc;
    $uploadImage =  new Core_Model_Upload_Document();
	if($_FILES['consulta']['name'] != ''){
        //echo "entro";
		$archivo = $uploadImage->upload("consulta");
		$comiteModel->editField($idc,'consulta',$archivo);
	}
    $afiliacionesModel = new Administracion_Model_DbTable_Afiliacion();
    //$afiliacionesModel->editField($id,"estado",3);
    $logModel= new Administracion_Model_DbTable_Logestado();
					$datalog["solicitud"]=$id;
					$datalog["estado"]=2;
					$datalog["usuario"]=$_SESSION["kt_login_name"];
					$datalog["fecha"]=date("Y-m-d h:i:s");
					$datalog["observacion"]=$observacion;
					$logModel->insert($datalog);
}
    $afiliacionModel = new Administracion_Model_DbTable_Afiliacion();
    $comiteModel = new Administracion_Model_DbTable_Comiteafiliacion();
    $firmaModel = new Administracion_Model_DbTable_Firmas();
    $firma=$firmaModel->getList("afiliacion=$id","")[0];
    $hoy = date("Y-m-d");
    
    
   
    if($aprobacion==1){
    
        $afiliacionModel->editField($id,"af_validacion","2");
        $afiliacionModel->editField($id,"af_fecha_validacion",$hoy);
        $afiliacionModel->editField($id,"af_estado","2");
        $firmaModel->editField($firma->id,"validacion","2");
        $firmaModel->editField($firma->id,"fecha_validacion",$hoy);
         $this->enviarageneral2Action();
    }else if($aprobacion==2){ 
        $afiliacionModel->editField($id,"af_validacion","4");
        $afiliacionModel->editField($id,"af_fecha_validacion",$hoy);
         $afiliacionModel->editField($id,"af_estado","4");
        $firmaModel->editField($firma->id,"validacion","4");
        $firmaModel->editField($firma->id,"fecha_validacion",$hoy);
    }
    
   
        
    $this->notificaraprobador($id,$data);
    //$this->enviaraprobacion($id,$aprobacion,$observacion);

    /*$aprobado = count($comiteModel->getList(" comite_solicitud_id='$id' AND comite_aprobacion='1' AND comite_tipo='$tipo' ",""));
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
        
    header('location: /page/general3/guardado');

}
public function notificaraprobador($id,$data){
    $validacion1 = "";
    $validacion = $data['comite_aprobacion'];
    if($validacion=="1"){
        $validacion1="Revisado";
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

    $emailModel->getMail()->setFrom("notificaciones@fondebraun.com.co", "Notificaciones FondeBraun");
    $emailModel->getMail()->addBCC("desarrollo8@omegawebsystems.com");
    $emailModel->getMail()->addAddress("".$correo1);

    $emailModel->getMail()->Subject = $asunto;
    $emailModel->getMail()->msgHTML($content);
    $emailModel->getMail()->AltBody = $content;
    $emailModel->sed();

}

public function enviaraprobacion($id,$validacion,$observacion){
    $validacion1 = "";
    if($validacion=="1"){
        $validacion1="APROBADA";
    }else{
        $validacion1="RECHAZADA";
    }

    $afiliacionModel = new Administracion_Model_DbTable_Afiliacion();
    $numero = str_pad($id,6,"0",STR_PAD_LEFT);
    $afiliacion = $afiliacionModel->getById($id);

    $emailModel = new Core_Model_Mail();
    $asunto = "Notificación solicitud crédito WEB".$numero."";

    $usuarioModel = new Administracion_Model_DbTable_Usuario();
   
  
    $email = $afiliacion->correo;

    $content = '
    <p>Estimado asociado(a), su solicitud de afiliación <b>WEB'.$numero.'</b> fue <b>'.$validacion1.'</b></p>';

    if($validacion1=="APROBADA"){
        //$content.="<br>Por favor imprima y firme el pagaré y carta de instrucciones anexo en el correo. Debe enviar esta documentación a la oficina de Fesdis en físico.";
        //$content.="<br><p><b>Espere próximamente nuestro servicio de pagaré digital</b></p>";
        $content=$content."<p>Bienvenido al Fondo de empleados de Braun Colombia – FondeBraun, ya somos más de 6.500 asociados en esta gran comunidad, disfrutando de servicios y beneficios.</p><br>
        <img src='https://fondebraun.com/skins/page/images/bienvenida.jpeg'>
        ";

        //$emailModel->getMail()->addStringAttachment(file_get_contents("http://creditos.fesdis.com.co/corte/ACPAGARE.pdf"), "ACPAGARE.pdf");
        //$emailModel->getMail()->addStringAttachment(file_get_contents("http://creditos.fesdis.com.co/corte/formato_seguro_creditos_-_fendesa.pdf"), "formato_seguro_creditos_-_fendesa.pdf");
    }

    // if($observacion!=""){
    //     $content .= "Observación: ".$observacion;
    // }

    $emailModel->getMail()->setFrom("notificaciones@fondebraun.com.co", "Notificaciones FondeBraun");
    $emailModel->getMail()->addBCC("desarrollo8@omegawebsystems.com");
    $emailModel->getMail()->addAddress("".$email);
    //$emailModel->getMail()->addAddress("".$correo1);

    $emailModel->getMail()->Subject = $asunto;
    $emailModel->getMail()->msgHTML($content);
    $emailModel->getMail()->AltBody = $content;
    if($emailModel->sed()){
        $afiliacionesModel = new Administracion_Model_DbTable_Afiliacion();


        $afiliacionesModel->editField($id,"envio_aprobacion_asociado",1);
        

        $logModel= new Administracion_Model_DbTable_Logestado();
        $datalog["solicitud"]=$id;
        $datalog["estado"]=12;
        $datalog["usuario"]=$_SESSION["kt_login_name"];
        $datalog["fecha"]=date("Y-m-d h:i:s");
        $datalog["observacion"]="";
        $logModel->insert($datalog);
    }

}

function enviarageneral2Action()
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
    $asunto = "Solicitud aprobación afiliación " . $numero;

    // Crear el contenido del correo
    $content = "<br>Presidencia, la solicitud de afiliación WEB" . $numero . " requiere de su validación: ";
    $hash = md5("omega" . $id);

    // Obtener los usuarios con nivel de aprobación 14
    $aprobadores = $userModel->getList(" user_level='14' ", "");

    // Iterar sobre los aprobadores y enviarles un correo
    foreach ($aprobadores as $key => $value) {
        $email = $value->user_email;
        $user_id = $value->user_id;
        $codificado = str_replace("=", "_", base64_encode($user_id));

        // Construir el contenido del correo con el enlace personalizado para cada aprobador
        $content1 = $content . "<br><br><br>Por favor ingrese al siguiente enlace y valide su solicitud 
            <a href='https://fondebraun.com/page/general2/index?id=" . $id . "&e=" . $hash . "&f=" . $firmas->id . "&i=" . $codificado . "'>
            <button type='button' class='btn btn-primary' style='background:#0084C9; color:#FFFFFF; padding:5px 10px;'>Ingresar</button></a><br><br>
            FondeBraun.";

        // Configurar el correo
        $emailModel->getMail()->ClearAllRecipients();
        $emailModel->getMail()->setFrom("gerencia@fondebraun.com", "Notificaciones Sistema de afiliaciones FondeBraun");
        $emailModel->getMail()->addBCC("Proyectos@omegawebsystems.com");
        $emailModel->getMail()->addBCC("desarrollo8@omegawebsystems.com");
        $emailModel->getMail()->addAddress($email);
        $emailModel->getMail()->Subject = $asunto;
        $emailModel->getMail()->msgHTML($content1);
        $emailModel->getMail()->AltBody = $content;
        $emailModel->sed(); // Se necesita más contexto sobre esta función

        // Envío del correo
    }

    // Redirigir al usuario a una página de confirmación
    //header("Location:/administracion/firmas/general2enviado/");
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
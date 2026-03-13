<?php 
class Page_generalController extends Page_mainController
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
    $this->_view->validaciones = array("En estudio","Aprobado","Contabilizado","Anulado","Rechazado","Procesado","Aplazado");
    $tipo=1;
    $comiteModel = new Administracion_Model_DbTable_Comiteafiliacion();
    $existe = $comiteModel->getList(" id_afiliacion='$id' AND comite_user_id='$user_id' AND comite_tipo='$tipo' AND (comite_aprobacion='1' OR comite_aprobacion='4') ","");
    $this->_view->existe = $existe;
    $afiliacionesModel = new Administracion_Model_DbTable_Afiliacion();
    $afiliacionesGrupofamiliarModel = new Administracion_Model_DbTable_Afiliaciongrupofamiliar();
   
    $ciudadModel = new Administracion_Model_DbTable_Ciudad();
		$this->_view->ciudades = $ciudadModel->getList(""," Municipio ASC ");
		$departamentosModel =  new Administracion_Model_DbTable_Departamentos();
		$departamentos=$this->_view->departamentos = $departamentosModel->getList("","Description ASC");
    $this->_view->afiliacion=$afiliacionesModel->getList("id='$id'","")[0];
    $this->_view->afiliacionGf=$afiliacionesGrupofamiliarModel->getList("afiliacion='$id'","");
    $afiliacionesBeneficiario=new Administracion_Model_DbTable_Afiliacionbeneficiario();
    $this->_view->afiliacionB=$afiliacionesBeneficiario->getList("afiliacion='$id'","");

    }else{
        header('location: /page/afiliacion/');
    }
}
public function guardarAction(){
    $id = $this->_getSanitizedParam("id");
    $f=$this->_getSanitizedParam("f");
    $aprobacion = $this->_getSanitizedParam("aprobacion");
    $observacion = $this->_getSanitizedParam("observacion");
    $fecha = $this->_getSanitizedParam("fecha");
    $usuario = $this->_getSanitizedParam("usuario");
    $firma = $this->_getSanitizedParam("firma");
    $font = $this->_getSanitizedParam("font");
    $numero_consulta = $this->_getSanitizedParam("numero_consulta");
    $codigo_asociado = $this->_getSanitizedParam("codigo_asociado");
    $tipo = 1;
    $comiteModel = new Administracion_Model_DbTable_Comiteafiliacion();

    $data['id_afiliacion'] = $id;
    $data['id_firma	'] = $f;
    $data['comite_aprobacion'] = $aprobacion;
    $data['comite_observacion'] = $observacion;
    $data['comite_user_id'] = $usuario;
    $data['comite_fecha'] = $fecha;
    $data['comite_tipo'] = $tipo;
    $data['comite_firma'] = $firma;
    $data['font'] = $font;
    $data['numero_consulta'] = $numero_consulta;
    $data['codigo_asociado'] = $codigo_asociado;
    if($id!=""){
    $comiteModel->insert($data);
    }
    
    $tipo = 2;
    $data['id_afiliacion'] = $id;
    $data['id_firma	'] = $f;
    $data['comite_aprobacion'] = $aprobacion;
    $data['comite_observacion'] = $observacion;
    $data['comite_user_id'] = $usuario;
    $data['comite_fecha'] = $fecha;
    $data['comite_tipo'] = $tipo;
    $data['comite_firma'] = $firma;
    $data['font'] = $font;
    $data['numero_consulta'] = $numero_consulta;
    $data['codigo_asociado'] = $codigo_asociado;
    if($id!=""){
    $comiteModel->insert($data);
    $afiliacionesModel = new Administracion_Model_DbTable_Afiliacion();
    $afiliacionesModel->editField($id,"estado",2);
    $logModel= new Administracion_Model_DbTable_Logestado();
					$datalog["solicitud"]=$id;
					$datalog["estado"]=2;
					$datalog["usuario"]=$_SESSION["kt_login_name"];
					$datalog["fecha"]=date("Y-m-d h:i:s");
					$datalog["observacion"]="";
					$logModel->insert($datalog);
    }
    
        $firmaModel = new Administracion_Model_DbTable_Firmas();
        $firma=$firmaModel->getById($firma);
		$this->enviaraoficial($id);
        $this->notificaraprobador($id,$data);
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
        
    header('location: /page/general/guardado');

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
    $asunto = "Confirmación solicitud afiliación WEB".$numero."";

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

    $emailModel->getMail()->setFrom("notificaciones@fonkoba.com.co", "Notificaciones FONKOBA");
    $emailModel->getMail()->addBCC("desarrollo5@omegawebsystems.com");
    $emailModel->getMail()->addAddress("".$correo1);

    $emailModel->getMail()->Subject = $asunto;
    $emailModel->getMail()->msgHTML($content);
    $emailModel->getMail()->AltBody = $content;
    $emailModel->sed();

}
public function guardadoAction(){
    $header = $this->_view->getRoutPHP('modules/page/Views/partials/botonera2.php');
    $this->getLayout()->setData("header",$header);
}
function enviaraoficial($id)
	{



			$afiliacionModel = new Administracion_Model_DbTable_Afiliacion();

		$firmaModel = new Administracion_Model_DbTable_Firmas();
		$firmas = $firmaModel->getList("afiliacion='$id'","id DESC")[0];

		$this->_view->id = $id;

		$this->_view->numero = $numero = str_pad($id, 6, "0", STR_PAD_LEFT);



		$emailModel = new Core_Model_Mail();

		$asunto = " Solicitud aprobación afiliacion" . $numero . "";

		$content = "<br>Apreciado Colaborador, la solicitud de afiliación WEB" . $numero . " requiere de su validación: ";







		$hash = md5("omega" . $id);

		$userModel = new Administracion_Model_DbTable_Usuario();

		$aprobadores = $userModel->getList(" user_level='14' ", "");

		foreach ($aprobadores as $key => $value) {

			$email = $value->user_email;

			$user_id = $value->user_id;

			$codificado = base64_encode($user_id);

			$codificado = str_replace("=", "_", $codificado);





			//envio

			$content1 = $content . "<br><br><br>Por favor ingrese al siguiente enlace y valide su solicitud <a href='https://vinculacion.fonkoba.com/page/general3/index?id=" . $id . "&e=" . $hash . "&f=" . $firmas->afiliacion  . "&i=" . $codificado . "'><button type='button' class='btn btn-primary' style='background:#0084C9; color:#FFFFFF; padding:5px 10px;'>Ingresar</button></a><br><br>
            Fonkoba D-todos, para todos.";



			$emailModel->getMail()->ClearAllRecipients();

			$emailModel->getMail()->setFrom("notificaciones@fonkoba.com.co", "Notificaciones Sistema de afiliaciones");

			$emailModel->getMail()->addBCC("desarrollo5@omegawebsystems.com");

			$emailModel->getMail()->addAddress("" . $email);



			$emailModel->getMail()->Subject = $asunto;

			$emailModel->getMail()->msgHTML($content1);

			$emailModel->getMail()->AltBody = $content;

			if($emailModel->sed()){
                $afiliacionesModel = new Administracion_Model_DbTable_Afiliacion();


					$afiliacionesModel->editField($id,"enviado_oficial",1);
					

					$logModel= new Administracion_Model_DbTable_Logestado();
					$datalog["solicitud"]=$id;
					$datalog["estado"]=11;
					$datalog["usuario"]=$_SESSION["kt_login_name"];
					$datalog["fecha"]=date("Y-m-d h:i:s");
					$datalog["observacion"]="";
					$logModel->insert($datalog);
            }

			//envio

		}
    }
}

?>
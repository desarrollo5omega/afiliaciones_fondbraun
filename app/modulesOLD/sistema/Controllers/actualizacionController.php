<?php 

/**
*
*/

class Sistema_actualizacionController extends Sistema_mainController
{
    public function indexAction()
	{

		$userModel = new Core_Model_DbTable_User();
		$ciudadModel = new Administracion_Model_DbTable_Ciudades();
		$actualizacionModel = new Administracion_Model_DbTable_Actualizaciones();
		$user = $userModel->getById(Session::getInstance()->get("kt_login_id"));
		$cedula = $user->user_user;

		$ciudadModel = new Administracion_Model_DbTable_Ciudades();
		$this->_view->ciudades = $ciudadModel->getList(""," Municipio ASC ");
		$departamentosModel =  new Administracion_Model_DbTable_Departamentos();
		$departamentos=$this->_view->departamentos = $departamentosModel->getList("","Description ASC");

		$prueba = $actualizacionModel->getList("documento='$cedula'","")[0];
		$this->_view->asociados = $actualizacionModel->getList("documento='".$cedula."'","")[0];

		//print_r($prueba);
            
	}

    public function updateAsociadosAction(){
		$this->setLayout('blanco');
		$csrf = $this->_getSanitizedParam("csrf");
		
		    $actualizacionModel = new Administracion_Model_DbTable_Actualizaciones;
            
			$userModel = new Core_Model_DbTable_User();
			$user = $userModel->getById(Session::getInstance()->get("kt_login_id"));
			$cedula = $user->user_user;
            
            $actualizacion = $actualizacionModel->getList("documento LIKE '%$cedula%'","")[0];
		
			$id=$actualizacion->id;

				$data = $this->getDataInfoAsociados();
					$actualizacionModel->update($data,$id);
			
			$data['id']=$id;
			$data['log_log'] = print_r($data,true);
			$data['log_tipo'] = 'EDITAR ASOCIADOS';
			$logModel = new Administracion_Model_DbTable_Log();
			$logModel->insert($data);
	    header('Location: /sistema/panel');
	}

    private function getDataInfoAsociados()
	{
		$data = array();
		$data['nombre'] = $this->_getSanitizedParam("nombre");
		$data['fecha_nacimiento'] = $this->_getSanitizedParam("fecha_nacimiento");
		if($this->_getSanitizedParam("lugar_nacimiento") == '' ) {
			$data['lugar_nacimiento'] = '0';
		} else {
			$data['lugar_nacimiento'] = $this->_getSanitizedParam("lugar_nacimiento");
		}
		$data['nacionalidad'] = $this->_getSanitizedParam("nacionalidad");
		if($this->_getSanitizedParam("residencia_ciudad") == '' ) {
			$data['residencia_ciudad'] = '0';
		} else {
			$data['residencia_ciudad'] = $this->_getSanitizedParam("residencia_ciudad");
		}
		$data['telefono_personal'] = $this->_getSanitizedParam("telefono_personal");
		if($this->_getSanitizedParam("numero_hijos") == '' ) {
			$data['numero_hijos'] = '0';
		} else {
			$data['numero_hijos'] = $this->_getSanitizedParam("numero_hijos");
		}
		$data['cooperativismo'] = $this->_getSanitizedParam("cooperativismo");
        $data['cabezahogar'] = $this->_getSanitizedParam("cabezahogar");
		$data['documento'] = $this->_getSanitizedParam("documento");
		$data['tipo_identificacion'] = $this->_getSanitizedParam("tipo_identificacion");
		$data['genero'] = $this->_getSanitizedParam("genero");
		$data['estado_civil'] = $this->_getSanitizedParam("estado_civil");
		if($this->_getSanitizedParam("personas_cargo") == '' ) {
			$data['personas_cargo'] = '0';
		} else {
			$data['personas_cargo'] = $this->_getSanitizedParam("personas_cargo");
		}
		$data['direccion_residencia'] = $this->_getSanitizedParam("direccion_residencia");
		$data['barrio'] = $this->_getSanitizedParam("barrio");
		if($this->_getSanitizedParam("ciudad") == '' ) {
			$data['ciudad'] = '0';
		} else {
			$data['ciudad'] = $this->_getSanitizedParam("ciudad");
		}
		$data['celular'] = $this->_getSanitizedParam("celular");
		if($this->_getSanitizedParam("estrato") == '' ) {
			$data['estrato'] = '0';
		} else {
			$data['estrato'] = $this->_getSanitizedParam("estrato");
		}
		$data['nivel_estudios'] = $this->_getSanitizedParam("nivel_estudios");
		$data['correo'] = $this->_getSanitizedParam("correo");
		$data['empresa'] = $this->_getSanitizedParam("empresa");
		$data['profesion'] = $this->_getSanitizedParam("profesion");
		$data['tipo_vinculacion'] = $this->_getSanitizedParam("tipo_vinculacion");
		$data['subdireccion_trabajo'] = $this->_getSanitizedParam("subdireccion_trabajo");
        $data['envio_correspondencia'] = $this->_getSanitizedParam("envio_correspondencia");
		$data['fecha_ingreso'] = $this->_getSanitizedParam("fecha_ingreso");
		$data['cargo'] = $this->_getSanitizedParam("cargo");
		$data['telefono'] = $this->_getSanitizedParam("telefono");
        $data['perfil'] = $this->_getSanitizedParam("perfil");
        if($this->_getSanitizedParam("ingresolaboral") == '' ) {
			$data['ingresolaboral'] = '0';
		} else {
			$data['ingresolaboral'] = $this->_getSanitizedParam("ingresolaboral");
		}
        
		if($this->_getSanitizedParam("porcentaje_aporteahorro") == '' ) {
			$data['porcentaje_aporteahorro'] = '0';
		} else {
			$data['porcentaje_aporteahorro'] = $this->_getSanitizedParam("porcentaje_aporteahorro");
		}
		$data['cuenta_nomina'] = $this->_getSanitizedParam("cuenta_nomina");
		$data['banco'] = $this->_getSanitizedParam("banco");
		$data['declara_renta'] = $this->_getSanitizedParam("declara_renta");
		$data['tipo_cuenta'] = $this->_getSanitizedParam("tipo_cuenta");
		if($this->_getSanitizedParam("total_activos") == '' ) {
			$data['total_activos'] = '0';
		} else {
			$data['total_activos'] = str_replace(".","",$this->_getSanitizedParam("total_activos"));
		}
		if($this->_getSanitizedParam("total_pasivos") == '' ) {
			$data['total_pasivos'] = '0';
		} else {
			$data['total_pasivos'] = str_replace(".","",$this->_getSanitizedParam("total_pasivos"));
		}
		if($this->_getSanitizedParam("total_patrimonio") == '' ) {
			$data['total_patrimonio'] = '0';
		} else {
			$data['total_patrimonio'] = str_replace(".","",$this->_getSanitizedParam("total_patrimonio"));
		}
		if($this->_getSanitizedParam("egresos_mensuales") == '' ) {
			$data['egresos_mensuales'] = '0';
		} else {
			$data['egresos_mensuales'] = str_replace(".","",$this->_getSanitizedParam("egresos_mensuales"));
		}
		if($this->_getSanitizedParam("sueldo_pension") == '' ) {
			$data['salud_pension'] = '0';
		} else {
			$data['salud_pension'] = str_replace(".","",$this->_getSanitizedParam("sueldo_pension"));
		}
		if($this->_getSanitizedParam("honorarios") == '' ) {
			$data['honorarios'] = '0';
		} else {
			$data['honorarios'] = str_replace(".","",$this->_getSanitizedParam("honorarios"));
		}
		if($this->_getSanitizedParam("otros_ingresos") == '' ) {
			$data['otros_ingresos'] = '0';
		} else {
			$data['otros_ingresos'] = str_replace(".","",$this->_getSanitizedParam("otros_ingresos"));
		}
		if($this->_getSanitizedParam("inmuebles") == '' ) {
			$data['inmuebles'] = '0';
		} else {
			$data['inmuebles'] = str_replace(".","",$this->_getSanitizedParam("inmuebles"));
		}
		if($this->_getSanitizedParam("vehiculos") == '' ) {
			$data['vehiculos'] = '0';
		} else {
			$data['vehiculos'] = str_replace(".","",$this->_getSanitizedParam("vehiculos"));
		}
		if($this->_getSanitizedParam("otros_activos") == '' ) {
			$data['otros_activos'] = '0';
		} else {
			$data['otros_activos'] = str_replace(".","",$this->_getSanitizedParam("otros_activos"));
		}
		$data['tipo_vivienda'] = $this->_getSanitizedParam("tipo_vivienda");
		if($this->_getSanitizedParam("vivienda_valor_comercial") == '' ) {
			$data['vivienda_valor_comercial'] = '0';
		} else {
			$data['vivienda_valor_comercial'] = str_replace(".","",$this->_getSanitizedParam("vivienda_valor_comercial"));
		}
		$data['vivienda_afavor'] = $this->_getSanitizedParam("vivienda_afavor");
		$data['posee_vehiculo'] = $this->_getSanitizedParam("posee_vehiculo");
		$data['hipoteca'] = $this->_getSanitizedParam("hipoteca");
		$data['vehiculo_marca'] = $this->_getSanitizedParam("vehiculo_marca");
		$data['vehiculo_modelo'] = $this->_getSanitizedParam("vehiculo_modelo");
		$data['vehiculo_placa'] = $this->_getSanitizedParam("vehiculo_placa");
		$data['vehiculo_tipo'] = $this->_getSanitizedParam("vehiculo_tipo");
		$data['prenda'] = $this->_getSanitizedParam("prenda");
		$data['prenda_afavor'] = $this->_getSanitizedParam("prenda_afavor");
		if($this->_getSanitizedParam("prenda_valor_comercial") == '' ) {
			$data['prenda_valor_comercial'] = '0';
		} else {
			$data['prenda_valor_comercial'] = str_replace(".","",$this->_getSanitizedParam("prenda_valor_comercial"));
		}
		$data['descripcion_otros_ingresos'] = $this->_getSanitizedParam("descripcion_otros_ingresos");
		$data['poder_publico'] = $this->_getSanitizedParam("poder_publico");
		$data['recursos_publicos'] = $this->_getSanitizedParam("recursos_publicos");
		$data['reconocimiento_publico'] = $this->_getSanitizedParam("reconocimiento_publico");
		$data['asociado_referencias_personal'] = $this->_getSanitizedParam("asociado_referencias_personal");
		$data['asociado_referencias_familiares'] = $this->_getSanitizedParam("asociado_referencias_familiares");
		$data['familiares'] = $this->_getSanitizedParam("familiares");
		$data['operaciones_moneda_extranjera'] = $this->_getSanitizedParam("operaciones_moneda_extranjera");
		$data['cuentas_moneda_extranjera'] = $this->_getSanitizedParam("cuentas_moneda_extranjera");
		$data['banco_pep'] = $this->_getSanitizedParam("banco_pep");
		$data['cuenta_pep'] = $this->_getSanitizedParam("cuenta_pep");
		$data['moneda'] = $this->_getSanitizedParam("moneda");
		$data['ciudad_pep'] = $this->_getSanitizedParam("ciudad_pep");
		$data['pais_pep'] = $this->_getSanitizedParam("pais_pep");
		$data['nombres_referencias_familiares'] = $this->_getSanitizedParam("nombres_referencias_familiares");
		$data['apellidos_referencias_familiares'] = $this->_getSanitizedParam("apellidos_referencias_familiares");
		$data['celular_referencias_familiares'] = $this->_getSanitizedParam("celular_referencias_familiares");
		$data['parentesco_referencias_familiares'] = $this->_getSanitizedParam("parentesco_referencias_familiares");
		$data['nombres_referencias_personales'] = $this->_getSanitizedParam("nombres_referencias_personales");
		$data['apellidos_referencias_personales'] = $this->_getSanitizedParam("apellidos_referencias_personales");
		$data['celular_referencias_personales'] = $this->_getSanitizedParam("celular_referencias_personales");
		$data['parentesco_referencias_personales'] = $this->_getSanitizedParam("parentesco_referencias_personales");
		$data['autorizacion_nombres'] = $this->_getSanitizedParam("autorizacion_nombres");
		$data['autorizacion_cedula'] = $this->_getSanitizedParam("autorizacion_cedula");
		$data['autorizacion_expedicion'] = $this->_getSanitizedParam("autorizacion_expedicion");
		$data['fecha_expedicion'] = $this->_getSanitizedParam("fecha_expedicion");
		$data['archivo_cedula'] = $this->_getSanitizedParam("archivo_cedula");
		$data['archivo_desprendible'] = $this->_getSanitizedParam("archivo_desprendible");
		$data['archivo_contrato'] = $this->_getSanitizedParam("archivo_contrato");
		$data['validacion'] = $this->_getSanitizedParam("validacion");
		$data['fecha_validacion'] = $this->_getSanitizedParam("fecha_validacion");
		$data['tipo_solicitud'] = $this->_getSanitizedParam("tipo_solicitud");
		$data['correolaboral'] = $this->_getSanitizedParam("correolaboral");
		$data['tipo_contrato'] = $this->_getSanitizedParam("tipo_contrato");
		if($this->_getSanitizedParam("depto") == '' ) {
			$data['depto'] = '0';
		} else {
			$data['depto'] = $this->_getSanitizedParam("depto");
		}
		$data['fecha_actualizacion'] = $this->_getSanitizedParam("fecha_actualizacion");
		return $data;
	}
}
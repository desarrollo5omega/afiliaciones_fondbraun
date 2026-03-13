<?php 
/**
* clase que genera la insercion y edicion  de Afiliacion en la base de datos
*/
class Administracion_Model_DbTable_Afiliacion extends Db_Table
{
	/**
	 * [ nombre de la tabla actual]
	 * @var string
	 */
	protected $_name = 'afiliaciones';

	/**
	 * [ identificador de la tabla actual en la base de datos]
	 * @var string
	 */
	protected $_id = 'af_id';

	/**
	 * insert recibe la informacion de un Afiliacion y la inserta en la base de datos
	 * @param  array Array array con la informacion con la cual se va a realizar la insercion en la base de datos
	 * @return integer      identificador del  registro que se inserto
	 */
	public function insert($data){
		$af_tipo_solicitud = $data['af_tipo_solicitud'];
		$af_nombres = $data['af_nombres'];
		$af_apellidos = $data['af_apellidos'];
		$af_fecha_nacimiento = $data['af_fecha_nacimiento'];
		$af_lugar_nacimiento = $data['af_lugar_nacimiento'];
		$af_dep_nacimiento = $data['af_dep_nacimiento'];

		$af_departamento = $data['af_departamento'];
		$af_direccion_domicilio = $data['af_direccion_domicilio'];
		$af_lugar_domicilio = $data['af_lugar_domicilio'];
		$af_correo_personal = $data['af_correo_personal'];
		$af_nivel_escolaridad = $data['af_nivel_escolaridad'];
		$af_profesion = $data['af_profesion'];
		$af_num_documento = $data['af_num_documento'];
		$af_tipo_documento = $data['af_tipo_documento'];
		$af_fecha_expedicion = $data['af_fecha_expedicion'];
		$af_lugar_expedicion = $data['af_lugar_expedicion'];
		$af_estrato = $data['af_estrato'];
		$af_cafebeza_familia = $data['af_cafebeza_familia'];
		$af_barrio = $data['af_barrio'];
		$af_nacionalidad = $data['af_nacionalidad'];
		$af_celular = $data['af_celular'];
		$af_estado_civil = $data['af_estado_civil'];
		$af_genero = $data['af_genero'];
		$af_telefono_fijo = $data['af_telefono_fijo'];
		$af_nombre_empresa = $data['af_nombre_empresa'];
		$af_fecha_ingreso = $data['af_fecha_ingreso'];
		$af_direccion_empresa = $data['af_direccion_empresa'];
		$af_correo_empresa = $data['af_correo_empresa'];
		$af_telefono_empresa = $data['af_telefono_empresa'];
		$af_cargo = $data['af_cargo'];
		$af_tipo_contrato = $data['af_tipo_contrato'];
		$af_pep_expuesta = $data['af_pep_expuesta'];
		$af_pep_recursos = $data['af_pep_recursos'];
		$af_pep_familiares = $data['af_pep_familiares'];
		$af_pep_descripcion = $data['af_pep_descripcion'];
		$af_banco_nomina = $data['af_banco_nomina'];
		$af_tipo_nomina = $data['af_tipo_nomina'];
		$af_num_nomina = $data['af_num_nomina'];
		$af_salario_basico = $data['af_salario_basico'];
		$af_adicional_basico = $data['af_adicional_basico'];
		$af_salario_promedio = $data['af_salario_promedio'];
		$af_otros_ingresos = $data['af_otros_ingresos'];
		$af_otro_descripcion = $data['af_otro_descripcion'];
		$af_activos = $data['af_activos'];
		$af_pasivos = $data['af_pasivos'];
		$af_patrimonio = $data['af_patrimonio'];
		$af_moneda_extranjera = $data['af_moneda_extranjera'];
		$af_me_cuales = $data['af_me_cuales'];
		$af_cuenta_extranjera = $data['af_cuenta_extranjera'];
		$af_ext_banco = $data['af_ext_banco'];
		$af_ext_numcuenta = $data['af_ext_numcuenta'];
		$af_ext_moneda = $data['af_ext_moneda'];
		$af_ext_ciudad = $data['af_ext_ciudad'];
		$af_ext_pais = $data['af_ext_pais'];
		$af_desc_mensual = $data['af_desc_mensual'];
		$af_desc_fecha = $data['af_desc_fecha'];
		$af_auto_bienes = $data['af_auto_bienes'];

		$af_obligaciones_personas = $data['af_obligaciones_personas'];
		
		$af_archivo_cedula = $data['af_archivo_cedula'];
		$af_archivo_bancaria = $data['af_archivo_bancaria'];
		$af_archivo_laboral = $data['af_archivo_laboral'];
		$af_fecha_solicitud = date('Y-m-d');

		// $af_archivo_menores = $data['af_archivo_menores'];
		
	$query = "INSERT INTO afiliaciones( af_tipo_solicitud, af_nombres, af_apellidos, af_fecha_nacimiento, af_lugar_nacimiento, af_dep_nacimiento, af_departamento, af_direccion_domicilio, af_lugar_domicilio, af_correo_personal, af_nivel_escolaridad, af_profesion, af_num_documento, af_tipo_documento, af_fecha_expedicion, af_lugar_expedicion, af_estrato, af_cafebeza_familia, af_barrio, af_nacionalidad, af_celular, af_estado_civil, af_genero, af_telefono_fijo, af_nombre_empresa, af_fecha_ingreso, af_direccion_empresa, af_correo_empresa, af_telefono_empresa, af_cargo, af_tipo_contrato, af_pep_expuesta, af_pep_recursos, af_pep_familiares, af_pep_descripcion, af_banco_nomina, af_tipo_nomina, af_num_nomina, af_salario_basico, af_adicional_basico, af_salario_promedio, af_otros_ingresos, af_otro_descripcion, af_activos, af_pasivos, af_patrimonio, af_moneda_extranjera, af_me_cuales, af_cuenta_extranjera, af_ext_banco, af_ext_numcuenta, af_ext_moneda, af_ext_ciudad, af_ext_pais, af_desc_mensual, af_desc_fecha, af_auto_bienes, af_archivo_cedula, af_archivo_bancaria, af_archivo_laboral, af_fecha_solicitud/* , af_archivo_menores */ , af_obligaciones_personas) VALUES ( '$af_tipo_solicitud', '$af_nombres', '$af_apellidos', '$af_fecha_nacimiento', '$af_lugar_nacimiento', '$af_dep_nacimiento', '$af_departamento', '$af_direccion_domicilio', '$af_lugar_domicilio', '$af_correo_personal', '$af_nivel_escolaridad', '$af_profesion', '$af_num_documento', '$af_tipo_documento', '$af_fecha_expedicion', '$af_lugar_expedicion', '$af_estrato', '$af_cafebeza_familia', '$af_barrio', '$af_nacionalidad', '$af_celular', '$af_estado_civil', '$af_genero', '$af_telefono_fijo', '$af_nombre_empresa', '$af_fecha_ingreso', '$af_direccion_empresa', '$af_correo_empresa', '$af_telefono_empresa', '$af_cargo', '$af_tipo_contrato', '$af_pep_expuesta', '$af_pep_recursos', '$af_pep_familiares', '$af_pep_descripcion', '$af_banco_nomina', '$af_tipo_nomina', '$af_num_nomina', '$af_salario_basico', '$af_adicional_basico', '$af_salario_promedio', '$af_otros_ingresos', '$af_otro_descripcion', '$af_activos', '$af_pasivos', '$af_patrimonio', '$af_moneda_extranjera', '$af_me_cuales', '$af_cuenta_extranjera', '$af_ext_banco', '$af_ext_numcuenta', '$af_ext_moneda', '$af_ext_ciudad', '$af_ext_pais', '$af_desc_mensual', '$af_desc_fecha',  '$af_auto_bienes', '$af_archivo_cedula', '$af_archivo_bancaria', '$af_archivo_laboral', '$af_fecha_solicitud', '$af_obligaciones_personas')";
		 $res = $this->_conn->query($query);
        return mysqli_insert_id($this->_conn->getConnection());
	}

	/**
	 * update Recibe la informacion de un Afiliacion  y actualiza la informacion en la base de datos
	 * @param  array Array Array con la informacion con la cual se va a realizar la actualizacion en la base de datos
	 * @param  integer    identificador al cual se le va a realizar la actualizacion
	 * @return void
	 */
	public function update($data,$id){
		$af_tipo_solicitud = $data['af_tipo_solicitud'];
		$af_nombres = $data['af_nombres'];
		$af_apellidos = $data['af_apellidos'];
		$af_fecha_nacimiento = $data['af_fecha_nacimiento'];
		$af_lugar_nacimiento = $data['af_lugar_nacimiento'];
		$af_dep_nacimiento = $data['af_dep_nacimiento'];

		$af_departamento = $data['af_departamento'];
		$af_direccion_domicilio = $data['af_direccion_domicilio'];
		$af_lugar_domicilio = $data['af_lugar_domicilio'];
		$af_correo_personal = $data['af_correo_personal'];
		$af_nivel_escolaridad = $data['af_nivel_escolaridad'];
		$af_profesion = $data['af_profesion'];
		$af_num_documento = $data['af_num_documento'];
		$af_tipo_documento = $data['af_tipo_documento'];
		$af_fecha_expedicion = $data['af_fecha_expedicion'];
		$af_lugar_expedicion = $data['af_lugar_expedicion'];
		$af_estrato = $data['af_estrato'];
		$af_cafebeza_familia = $data['af_cafebeza_familia'];
		$af_barrio = $data['af_barrio'];
		$af_nacionalidad = $data['af_nacionalidad'];
		$af_celular = $data['af_celular'];
		$af_estado_civil = $data['af_estado_civil'];
		$af_genero = $data['af_genero'];
		$af_telefono_fijo = $data['af_telefono_fijo'];
		$af_nombre_empresa = $data['af_nombre_empresa'];
		$af_fecha_ingreso = $data['af_fecha_ingreso'];
		$af_direccion_empresa = $data['af_direccion_empresa'];
		$af_correo_empresa = $data['af_correo_empresa'];
		$af_telefono_empresa = $data['af_telefono_empresa'];
		$af_cargo = $data['af_cargo'];
		$af_tipo_contrato = $data['af_tipo_contrato'];
		$af_pep_expuesta = $data['af_pep_expuesta'];
		$af_pep_recursos = $data['af_pep_recursos'];
		$af_pep_familiares = $data['af_pep_familiares'];
		$af_pep_descripcion = $data['af_pep_descripcion'];
		$af_banco_nomina = $data['af_banco_nomina'];
		$af_tipo_nomina = $data['af_tipo_nomina'];
		$af_num_nomina = $data['af_num_nomina'];
		$af_salario_basico = $data['af_salario_basico'];
		$af_adicional_basico = $data['af_adicional_basico'];
		$af_salario_promedio = $data['af_salario_promedio'];
		$af_otros_ingresos = $data['af_otros_ingresos'];
		$af_otro_descripcion = $data['af_otro_descripcion'];
		$af_activos = $data['af_activos'];
		$af_pasivos = $data['af_pasivos'];
		$af_patrimonio = $data['af_patrimonio'];
		$af_moneda_extranjera = $data['af_moneda_extranjera'];
		$af_me_cuales = $data['af_me_cuales'];
		$af_cuenta_extranjera = $data['af_cuenta_extranjera'];
		$af_ext_banco = $data['af_ext_banco'];
		$af_ext_numcuenta = $data['af_ext_numcuenta'];
		$af_ext_moneda = $data['af_ext_moneda'];
		$af_ext_ciudad = $data['af_ext_ciudad'];
		$af_ext_pais = $data['af_ext_pais'];
		$af_desc_mensual = $data['af_desc_mensual'];
		$af_desc_fecha = $data['af_desc_fecha'];
		$af_archivo_cedula = $data['af_archivo_cedula'];
		$af_archivo_bancaria = $data['af_archivo_bancaria'];
		$af_archivo_laboral = $data['af_archivo_laboral'];
		// $af_archivo_menores = $data['af_archivo_menores'];
		$af_fecha_solicitud = date('Y-m-d');

		$query = "UPDATE afiliaciones2 SET  af_tipo_solicitud = '$af_tipo_solicitud', af_nombres = '$af_nombres', af_apellidos = '$af_apellidos', af_fecha_nacimiento = '$af_fecha_nacimiento', af_lugar_nacimiento = '$af_lugar_nacimiento', af_dep_nacimiento = '$af_dep_nacimiento', af_departamento = '$af_departamento', af_direccion_domicilio = '$af_direccion_domicilio', af_lugar_domicilio = '$af_lugar_domicilio', af_correo_personal = '$af_correo_personal', af_nivel_escolaridad = '$af_nivel_escolaridad', af_profesion = '$af_profesion', af_num_documento = '$af_num_documento', af_tipo_documento = '$af_tipo_documento', af_fecha_expedicion = '$af_fecha_expedicion', af_lugar_expedicion = '$af_lugar_expedicion', af_estrato = '$af_estrato', af_cafebeza_familia = '$af_cafebeza_familia', af_barrio = '$af_barrio', af_nacionalidad = '$af_nacionalidad', af_celular = '$af_celular', af_estado_civil = '$af_estado_civil', af_genero = '$af_genero', af_telefono_fijo = '$af_telefono_fijo', af_nombre_empresa = '$af_nombre_empresa', af_fecha_ingreso = '$af_fecha_ingreso', af_direccion_empresa = '$af_direccion_empresa', af_correo_empresa = '$af_correo_empresa', af_telefono_empresa = '$af_telefono_empresa', af_cargo = '$af_cargo', af_tipo_contrato = '$af_tipo_contrato', af_pep_expuesta = '$af_pep_expuesta', af_pep_recursos = '$af_pep_recursos', af_pep_familiares = '$af_pep_familiares', af_pep_descripcion = '$af_pep_descripcion', af_banco_nomina = '$af_banco_nomina', af_tipo_nomina = '$af_tipo_nomina', af_num_nomina = '$af_num_nomina', af_salario_basico = '$af_salario_basico', af_adicional_basico = '$af_adicional_basico', af_salario_promedio = '$af_salario_promedio', af_otros_ingresos = '$af_otros_ingresos', af_otro_descripcion = '$af_otro_descripcion', af_activos = '$af_activos', af_pasivos = '$af_pasivos', af_patrimonio = '$af_patrimonio', af_moneda_extranjera = '$af_moneda_extranjera', af_me_cuales = '$af_me_cuales', af_cuenta_extranjera = '$af_cuenta_extranjera', af_ext_banco = '$af_ext_banco', af_ext_numcuenta = '$af_ext_numcuenta', af_ext_moneda = '$af_ext_moneda', af_ext_ciudad = '$af_ext_ciudad', af_ext_pais = '$af_ext_pais', af_desc_mensual = '$af_desc_mensual', af_desc_fecha = '$af_desc_fecha', af_archivo_cedula = '$af_archivo_cedula', af_archivo_bancaria = '$af_archivo_bancaria', af_archivo_laboral = '$af_archivo_laboral', af_fecha_solicitud = '$af_fecha_solicitud' WHERE af_id = '".$id."'";
		$res = $this->_conn->query($query);
	}

	public function getListSinFirma($filters = '', $order = '')
	{
		$filter = '';
		if ($filters != '') {
			$filter = ' AND ' . $filters;
		}

		$orders = '';
		if ($order != '') {
			$orders = ' ORDER BY ' . $order;
		}

		$select = "
			SELECT *
			FROM afiliaciones a
			WHERE NOT EXISTS (
				SELECT 1
				FROM firmas f
				WHERE f.afiliacion = a.af_id
			)
			$filter
			$orders
		";
		
		$res = $this->_conn->query($select)->fetchAsObject();
		return $res;
	}

}
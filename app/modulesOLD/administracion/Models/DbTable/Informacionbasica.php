<?php 
/**
* clase que genera la insercion y edicion  de Informacion Basica en la base de datos
*/
class Administracion_Model_DbTable_Informacionbasica extends Db_Table
{
	/**
	 * [ nombre de la tabla actual]
	 * @var string
	 */
	protected $_name = 'estadocuenta_informacionbasica';

	/**
	 * [ identificador de la tabla actual en la base de datos]
	 * @var string
	 */
	protected $_id = 'estadocuenta_informacionbasica_cedula';

	/**
	 * insert recibe la informacion de un Informacion Basica y la inserta en la base de datos
	 * @param  array Array array con la informacion con la cual se va a realizar la insercion en la base de datos
	 * @return integer      identificador del  registro que se inserto
	 */
	public function insert($data){
		$estadocuenta_informacionbasica_nombre = $data['estadocuenta_informacionbasica_nombre'];
		$estadocuenta_informacionbasica_empresa = $data['estadocuenta_informacionbasica_empresa'];
		$estadocuenta_informacionbasica_cencos = $data['estadocuenta_informacionbasica_cencos'];
		$estadocuenta_informacionbasica_codigo = $data['estadocuenta_informacionbasica_codigo'];
		$estadocuenta_informacionbasica_fafiliacion = $data['estadocuenta_informacionbasica_fafiliacion'];
		$estadocuenta_informacionbasica_fingreso = $data['estadocuenta_informacionbasica_fingreso'];
		$estadocuenta_informacionbasica_fsaldo = $data['estadocuenta_informacionbasica_fsaldo'];
		$estadocuenta_informacionbasica_ahorrop = $data['estadocuenta_informacionbasica_ahorrop'];
		$estadocuenta_informacionbasica_ahorrov = $data['estadocuenta_informacionbasica_ahorrov'];
		$estadocuenta_informacionbasica_aportes = $data['estadocuenta_informacionbasica_aportes'];
		$estadocuenta_informacionbasica_saldos = $data['estadocuenta_informacionbasica_saldos'];
		$estadocuenta_informacionbasica_cuota = $data['estadocuenta_informacionbasica_cuota'];
		$estadocuenta_informacionbasica_mora = $data['estadocuenta_informacionbasica_mora'];
		$query = "INSERT INTO estadocuenta_informacionbasica( estadocuenta_informacionbasica_nombre, estadocuenta_informacionbasica_empresa, estadocuenta_informacionbasica_cencos, estadocuenta_informacionbasica_codigo, estadocuenta_informacionbasica_fafiliacion, estadocuenta_informacionbasica_fingreso, estadocuenta_informacionbasica_fsaldo, estadocuenta_informacionbasica_ahorrop, estadocuenta_informacionbasica_ahorrov, estadocuenta_informacionbasica_aportes, estadocuenta_informacionbasica_saldos, estadocuenta_informacionbasica_cuota, estadocuenta_informacionbasica_mora) VALUES ( '$estadocuenta_informacionbasica_nombre', '$estadocuenta_informacionbasica_empresa', '$estadocuenta_informacionbasica_cencos', '$estadocuenta_informacionbasica_codigo', '$estadocuenta_informacionbasica_fafiliacion', '$estadocuenta_informacionbasica_fingreso', '$estadocuenta_informacionbasica_fsaldo', '$estadocuenta_informacionbasica_ahorrop', '$estadocuenta_informacionbasica_ahorrov', '$estadocuenta_informacionbasica_aportes', '$estadocuenta_informacionbasica_saldos', '$estadocuenta_informacionbasica_cuota', '$estadocuenta_informacionbasica_mora')";
		$res = $this->_conn->query($query);
        return mysqli_insert_id($this->_conn->getConnection());
	}

	/**
	 * update Recibe la informacion de un Informacion Basica  y actualiza la informacion en la base de datos
	 * @param  array Array Array con la informacion con la cual se va a realizar la actualizacion en la base de datos
	 * @param  integer    identificador al cual se le va a realizar la actualizacion
	 * @return void
	 */
	public function update($data,$id){
		
		$estadocuenta_informacionbasica_nombre = $data['estadocuenta_informacionbasica_nombre'];
		$estadocuenta_informacionbasica_empresa = $data['estadocuenta_informacionbasica_empresa'];
		$estadocuenta_informacionbasica_cencos = $data['estadocuenta_informacionbasica_cencos'];
		$estadocuenta_informacionbasica_codigo = $data['estadocuenta_informacionbasica_codigo'];
		$estadocuenta_informacionbasica_fafiliacion = $data['estadocuenta_informacionbasica_fafiliacion'];
		$estadocuenta_informacionbasica_fingreso = $data['estadocuenta_informacionbasica_fingreso'];
		$estadocuenta_informacionbasica_fsaldo = $data['estadocuenta_informacionbasica_fsaldo'];
		$estadocuenta_informacionbasica_ahorrop = $data['estadocuenta_informacionbasica_ahorrop'];
		$estadocuenta_informacionbasica_ahorrov = $data['estadocuenta_informacionbasica_ahorrov'];
		$estadocuenta_informacionbasica_aportes = $data['estadocuenta_informacionbasica_aportes'];
		$estadocuenta_informacionbasica_saldos = $data['estadocuenta_informacionbasica_saldos'];
		$estadocuenta_informacionbasica_cuota = $data['estadocuenta_informacionbasica_cuota'];
		$estadocuenta_informacionbasica_mora = $data['estadocuenta_informacionbasica_mora'];
		$query = "UPDATE estadocuenta_informacionbasica SET  estadocuenta_informacionbasica_nombre = '$estadocuenta_informacionbasica_nombre', estadocuenta_informacionbasica_empresa = '$estadocuenta_informacionbasica_empresa', estadocuenta_informacionbasica_cencos = '$estadocuenta_informacionbasica_cencos', estadocuenta_informacionbasica_codigo = '$estadocuenta_informacionbasica_codigo', estadocuenta_informacionbasica_fafiliacion = '$estadocuenta_informacionbasica_fafiliacion', estadocuenta_informacionbasica_fingreso = '$estadocuenta_informacionbasica_fingreso', estadocuenta_informacionbasica_fsaldo = '$estadocuenta_informacionbasica_fsaldo', estadocuenta_informacionbasica_ahorrop = '$estadocuenta_informacionbasica_ahorrop', estadocuenta_informacionbasica_ahorrov = '$estadocuenta_informacionbasica_ahorrov', estadocuenta_informacionbasica_aportes = '$estadocuenta_informacionbasica_aportes', estadocuenta_informacionbasica_saldos = '$estadocuenta_informacionbasica_saldos', estadocuenta_informacionbasica_cuota = '$estadocuenta_informacionbasica_cuota', estadocuenta_informacionbasica_mora = '$estadocuenta_informacionbasica_mora' WHERE estadocuenta_informacionbasica_cedula = '".$id."'";
		$res = $this->_conn->query($query);
	}

	public function vaciar(){
		$query = "truncate table estadocuenta_informacionbasica";
		$res = $this->_conn->query($query);
	}
}
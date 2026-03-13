<?php 
/**
* clase que genera la insercion y edicion  de Ahorros en la base de datos
*/
class Administracion_Model_DbTable_Ahorros extends Db_Table
{
	/**
	 * [ nombre de la tabla actual]
	 * @var string
	 */
	protected $_name = 'estadocuenta_ahorros';

	/**
	 * [ identificador de la tabla actual en la base de datos]
	 * @var string
	 */
	protected $_id = 'estadocuenta_ahorros_numero';

	/**
	 * insert recibe la informacion de un Ahorros y la inserta en la base de datos
	 * @param  array Array array con la informacion con la cual se va a realizar la insercion en la base de datos
	 * @return integer      identificador del  registro que se inserto
	 */
	public function insert($data){
		$estadocuenta_ahorros_modalidad = $data['estadocuenta_ahorros_modalidad'];
		$estadocuenta_ahorros_femision = $data['estadocuenta_ahorros_femision'];
		$estadocuenta_ahorros_fvencimiento = $data['estadocuenta_ahorros_fvencimiento'];
		$estadocuenta_ahorros_vcuota = $data['estadocuenta_ahorros_vcuota'];
		$estadocuenta_ahorros_fp = $data['estadocuenta_ahorros_fp'];
		$estadocuenta_ahorros_saldo = $data['estadocuenta_ahorros_saldo'];
		$estadocuenta_ahorros_rendimientos = $data['estadocuenta_ahorros_rendimientos'];
		$estadocuenta_ahorros_cedula = $data['estadocuenta_ahorros_cedula'];
		$query = "INSERT INTO estadocuenta_ahorros( estadocuenta_ahorros_modalidad, estadocuenta_ahorros_femision, estadocuenta_ahorros_fvencimiento, estadocuenta_ahorros_vcuota, estadocuenta_ahorros_fp, estadocuenta_ahorros_saldo, estadocuenta_ahorros_rendimientos, estadocuenta_ahorros_cedula) VALUES ( '$estadocuenta_ahorros_modalidad', '$estadocuenta_ahorros_femision', '$estadocuenta_ahorros_fvencimiento', '$estadocuenta_ahorros_vcuota', '$estadocuenta_ahorros_fp', '$estadocuenta_ahorros_saldo', '$estadocuenta_ahorros_rendimientos', '$estadocuenta_ahorros_cedula')";
		$res = $this->_conn->query($query);
        return mysqli_insert_id($this->_conn->getConnection());
	}

	/**
	 * update Recibe la informacion de un Ahorros  y actualiza la informacion en la base de datos
	 * @param  array Array Array con la informacion con la cual se va a realizar la actualizacion en la base de datos
	 * @param  integer    identificador al cual se le va a realizar la actualizacion
	 * @return void
	 */
	public function update($data,$id){
		
		$estadocuenta_ahorros_modalidad = $data['estadocuenta_ahorros_modalidad'];
		$estadocuenta_ahorros_femision = $data['estadocuenta_ahorros_femision'];
		$estadocuenta_ahorros_fvencimiento = $data['estadocuenta_ahorros_fvencimiento'];
		$estadocuenta_ahorros_vcuota = $data['estadocuenta_ahorros_vcuota'];
		$estadocuenta_ahorros_fp = $data['estadocuenta_ahorros_fp'];
		$estadocuenta_ahorros_saldo = $data['estadocuenta_ahorros_saldo'];
		$estadocuenta_ahorros_rendimientos = $data['estadocuenta_ahorros_rendimientos'];
		$estadocuenta_ahorros_cedula = $data['estadocuenta_ahorros_cedula'];
		$query = "UPDATE estadocuenta_ahorros SET  estadocuenta_ahorros_modalidad = '$estadocuenta_ahorros_modalidad', estadocuenta_ahorros_femision = '$estadocuenta_ahorros_femision', estadocuenta_ahorros_fvencimiento = '$estadocuenta_ahorros_fvencimiento', estadocuenta_ahorros_vcuota = '$estadocuenta_ahorros_vcuota', estadocuenta_ahorros_fp = '$estadocuenta_ahorros_fp', estadocuenta_ahorros_saldo = '$estadocuenta_ahorros_saldo', estadocuenta_ahorros_rendimientos = '$estadocuenta_ahorros_rendimientos', estadocuenta_ahorros_cedula = '$estadocuenta_ahorros_cedula' WHERE estadocuenta_ahorros_numero = '".$id."'";
		$res = $this->_conn->query($query);
	}

	public function vaciar(){
		$query = "truncate table estadocuenta_ahorros";
		$res = $this->_conn->query($query);
	}
}
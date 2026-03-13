<?php 
/**
* clase que genera la insercion y edicion  de saldos en la base de datos
*/
class Sistema_Model_DbTable_Saldos extends Db_Table
{
	/**
	 * [ nombre de la tabla actual]
	 * @var string
	 */
	protected $_name = 'estadocuenta_saldos';

	/**
	 * [ identificador de la tabla actual en la base de datos]
	 * @var string
	 */
	protected $_id = 'estadocuenta_saldos_numero';

	/**
	 * insert recibe la informacion de un saldos y la inserta en la base de datos
	 * @param  array Array array con la informacion con la cual se va a realizar la insercion en la base de datos
	 * @return integer      identificador del  registro que se inserto
	 */
	public function insert($data){
		$estadocuenta_saldos_numero = $data['estadocuenta_saldos_numero'];
		$estadocuenta_saldos_linea = $data['estadocuenta_saldos_linea'];
		$estadocuenta_saldos_femision = $data['estadocuenta_saldos_femision'];
		$estadocuenta_saldos_fvencimiento = $data['estadocuenta_saldos_fvencimiento'];
		$estadocuenta_saldos_vinicial = $data['estadocuenta_saldos_vinicial'];
		$estadocuenta_saldos_cuotasp = $data['estadocuenta_saldos_cuotasp'];
		$estadocuenta_saldos_vcuota = $data['estadocuenta_saldos_vcuota'];
		$estadocuenta_saldos_smora = $data['estadocuenta_saldos_smora'];
		$estadocuenta_saldos_scapital = $data['estadocuenta_saldos_scapital'];
		$estadocuenta_saldos_sotros = $data['estadocuenta_saldos_sotros'];
		$estadocuenta_saldos_stotal = $data['estadocuenta_saldos_stotal'];
		$estadocuenta_saldos_cedula = $data['estadocuenta_saldos_cedula'];
		$query = "INSERT INTO estadocuenta_saldos( estadocuenta_saldos_numero,  estadocuenta_saldos_linea, estadocuenta_saldos_femision, estadocuenta_saldos_fvencimiento, estadocuenta_saldos_vinicial, estadocuenta_saldos_cuotasp, estadocuenta_saldos_vcuota, estadocuenta_saldos_smora, estadocuenta_saldos_scapital, estadocuenta_saldos_sotros, estadocuenta_saldos_stotal, estadocuenta_saldos_cedula) VALUES ( '$estadocuenta_saldos_numero', '$estadocuenta_saldos_linea', '$estadocuenta_saldos_femision', '$estadocuenta_saldos_fvencimiento', '$estadocuenta_saldos_vinicial', '$estadocuenta_saldos_cuotasp', '$estadocuenta_saldos_vcuota', '$estadocuenta_saldos_smora', '$estadocuenta_saldos_scapital', '$estadocuenta_saldos_sotros', '$estadocuenta_saldos_stotal', '$estadocuenta_saldos_cedula')";
		$res = $this->_conn->query($query);
        return mysqli_insert_id($this->_conn->getConnection());
	}

	/**
	 * update Recibe la informacion de un saldos  y actualiza la informacion en la base de datos
	 * @param  array Array Array con la informacion con la cual se va a realizar la actualizacion en la base de datos
	 * @param  integer    identificador al cual se le va a realizar la actualizacion
	 * @return void
	 */
	public function update($data,$id){
		
		$estadocuenta_saldos_linea = $data['estadocuenta_saldos_linea'];
		$estadocuenta_saldos_femision = $data['estadocuenta_saldos_femision'];
		$estadocuenta_saldos_fvencimiento = $data['estadocuenta_saldos_fvencimiento'];
		$estadocuenta_saldos_vinicial = $data['estadocuenta_saldos_vinicial'];
		$estadocuenta_saldos_cuotasp = $data['estadocuenta_saldos_cuotasp'];
		$estadocuenta_saldos_vcuota = $data['estadocuenta_saldos_vcuota'];
		$estadocuenta_saldos_smora = $data['estadocuenta_saldos_smora'];
		$estadocuenta_saldos_scapital = $data['estadocuenta_saldos_scapital'];
		$estadocuenta_saldos_sotros = $data['estadocuenta_saldos_sotros'];
		$estadocuenta_saldos_stotal = $data['estadocuenta_saldos_stotal'];
		$estadocuenta_saldos_cedula = $data['estadocuenta_saldos_cedula']; $query = "UPDATE estadocuenta_saldos SET  estadocuenta_saldos_linea = '$estadocuenta_saldos_linea', estadocuenta_saldos_femision = '$estadocuenta_saldos_femision', estadocuenta_saldos_fvencimiento = '$estadocuenta_saldos_fvencimiento', estadocuenta_saldos_vinicial = '$estadocuenta_saldos_vinicial', estadocuenta_saldos_cuotasp = '$estadocuenta_saldos_cuotasp', estadocuenta_saldos_vcuota = '$estadocuenta_saldos_vcuota', estadocuenta_saldos_smora = '$estadocuenta_saldos_smora', estadocuenta_saldos_scapital = '$estadocuenta_saldos_scapital', estadocuenta_saldos_sotros = '$estadocuenta_saldos_sotros', estadocuenta_saldos_stotal = '$estadocuenta_saldos_stotal', estadocuenta_saldos_cedula = '$estadocuenta_saldos_cedula' WHERE estadocuenta_saldos_numero = '".$id."'";
		$res = $this->_conn->query($query);
	}
}
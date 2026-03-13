<?php 
/**
* clase que genera la insercion y edicion  de Aportes en la base de datos
*/
class Administracion_Model_DbTable_Ecaportes extends Db_Table
{
	/**
	 * [ nombre de la tabla actual]
	 * @var string
	 */
	protected $_name = 'estadocuenta_aportes';

	/**
	 * [ identificador de la tabla actual en la base de datos]
	 * @var string
	 */
	protected $_id = 'id';

	/**
	 * insert recibe la informacion de un Aportes y la inserta en la base de datos
	 * @param  array Array array con la informacion con la cual se va a realizar la insercion en la base de datos
	 * @return integer      identificador del  registro que se inserto
	 */
	public function insert($data){
		$codigointerno = $data['codigointerno'];
		$cuota_mes = $data['cuota_mes'];
		$sal_aportes = $data['sal_aportes'];
		$sal_ahop = $data['sal_ahop'];
		$revalorizacion = $data['revalorizacion'];
		$int_ahorro = $data['int_ahorro'];
		$saldo_total = $data['saldo_total'];
		$fecha_cargue = $data['fecha_cargue'];
		$query = "INSERT INTO estadocuenta_aportes( codigointerno, cuota_mes, sal_aportes, sal_ahop, revalorizacion, int_ahorro, saldo_total, fecha_cargue) VALUES ( '$codigointerno', '$cuota_mes', '$sal_aportes', '$sal_ahop', '$revalorizacion', '$int_ahorro', '$saldo_total', '$fecha_cargue')";
		$res = $this->_conn->query($query);
        return mysqli_insert_id($this->_conn->getConnection());
	}

	/**
	 * update Recibe la informacion de un Aportes  y actualiza la informacion en la base de datos
	 * @param  array Array Array con la informacion con la cual se va a realizar la actualizacion en la base de datos
	 * @param  integer    identificador al cual se le va a realizar la actualizacion
	 * @return void
	 */
	public function update($data,$id){
		
		$codigointerno = $data['codigointerno'];
		$cuota_mes = $data['cuota_mes'];
		$sal_aportes = $data['sal_aportes'];
		$sal_ahop = $data['sal_ahop'];
		$revalorizacion = $data['revalorizacion'];
		$int_ahorro = $data['int_ahorro'];
		$saldo_total = $data['saldo_total'];
		$query = "UPDATE estadocuenta_aportes SET  codigointerno = '$codigointerno', cuota_mes = '$cuota_mes', sal_aportes = '$sal_aportes', sal_ahop = '$sal_ahop', revalorizacion = '$revalorizacion', int_ahorro = '$int_ahorro', saldo_total = '$saldo_total' WHERE id = '".$id."'";
		$res = $this->_conn->query($query);
	}

	public function vaciar(){
		$query = "truncate table estadocuenta_aportes";
		$res = $this->_conn->query($query);
	}
}
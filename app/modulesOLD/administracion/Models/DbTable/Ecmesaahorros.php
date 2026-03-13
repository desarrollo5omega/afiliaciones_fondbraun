<?php 
/**
* clase que genera la insercion y edicion  de Ahorros en la base de datos
*/
class Administracion_Model_DbTable_Ecmesaahorros extends Db_Table
{
	/**
	 * [ nombre de la tabla actual]
	 * @var string
	 */
	protected $_name = 'estadocuentamesa_ahorros';

	/**
	 * [ identificador de la tabla actual en la base de datos]
	 * @var string
	 */
	protected $_id = 'id';

	/**
	 * insert recibe la informacion de un Ahorros y la inserta en la base de datos
	 * @param  array Array array con la informacion con la cual se va a realizar la insercion en la base de datos
	 * @return integer      identificador del  registro que se inserto
	 */
	public function insert($data){
		$codigointerno = $data['codigointerno'];
		$ahorro = $data['ahorro'];
		$descripcion = $data['descripcion'];
		$fecha_inicial = $data['fecha_inicial'];
		$fecha_vence = $data['fecha_vence'];
		$plazo = $data['plazo'];
		$interes = $data['interes'];
		$cuota = $data['cuota'];
		$capital = $data['capital'];
		$rendimiento = $data['rendimiento'];
		$saldo_total = $data['saldo_total'];
		$fecha_cargue = $data['fecha_cargue'];
		$query = "INSERT INTO estadocuentamesa_ahorros( codigointerno, ahorro, descripcion, fecha_inicial, fecha_vence, plazo, interes, cuota, capital, rendimiento, saldo_total, fecha_cargue) VALUES ( '$codigointerno', '$ahorro', '$descripcion', '$fecha_inicial', '$fecha_vence', '$plazo', '$interes', '$cuota', '$capital', '$rendimiento', '$saldo_total', '$fecha_cargue')";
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
		
		$codigointerno = $data['codigointerno'];
		$ahorro = $data['ahorro'];
		$descripcion = $data['descripcion'];
		$fecha_inicial = $data['fecha_inicial'];
		$fecha_vence = $data['fecha_vence'];
		$plazo = $data['plazo'];
		$interes = $data['interes'];
		$cuota = $data['cuota'];
		$capital = $data['capital'];
		$rendimiento = $data['rendimiento'];
		$saldo_total = $data['saldo_total'];
		$query = "UPDATE estadocuentamesa_ahorros SET  codigointerno = '$codigointerno', ahorro = '$ahorro', descripcion = '$descripcion', fecha_inicial = '$fecha_inicial', fecha_vence = '$fecha_vence', plazo = '$plazo', interes = '$interes', cuota = '$cuota', capital = '$capital', rendimiento = '$rendimiento', saldo_total = '$saldo_total' WHERE id = '".$id."'";
		$res = $this->_conn->query($query);
	}

	public function vaciar(){
		$query = "truncate table estadocuentamesa_ahorros";
		$res = $this->_conn->query($query);
	}
}
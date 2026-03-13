<?php 
/**
* clase que genera la insercion y edicion  de Cartera en la base de datos
*/
class Administracion_Model_DbTable_Ecmesacartera extends Db_Table
{
	/**
	 * [ nombre de la tabla actual]
	 * @var string
	 */
	protected $_name = 'estadocuentamesa_cartera';

	/**
	 * [ identificador de la tabla actual en la base de datos]
	 * @var string
	 */
	protected $_id = 'id';

	/**
	 * insert recibe la informacion de un Cartera y la inserta en la base de datos
	 * @param  array Array array con la informacion con la cual se va a realizar la insercion en la base de datos
	 * @return integer      identificador del  registro que se inserto
	 */
	public function insert($data){
		$codigointerno = $data['codigointerno'];
		$pagare = $data['pagare'];
		$linea = $data['linea'];
		$tasa = $data['tasa'];
		$monto = $data['monto'];
		$plazo = $data['plazo'];
		$ctas_pendientes = $data['ctas_pendientes'];
		$fcha_desembolso = $data['fcha_desembolso'];
		$fcha_proxpago = $data['fcha_proxpago'];
		$fecha_vence = $data['fecha_vence'];
		$cuota = $data['cuota'];
		$saldo_actual = $data['saldo_actual'];
		$diasmora = $data['diasmora'];
		$fecha_cargue = $data['fecha_cargue'];
		$query = "INSERT INTO estadocuentamesa_cartera( codigointerno, pagare, linea, tasa, monto, plazo, ctas_pendientes, fcha_desembolso, fcha_proxpago, fecha_vence, cuota, saldo_actual, diasmora, fecha_cargue) VALUES ( '$codigointerno', '$pagare', '$linea', '$tasa', '$monto', '$plazo', '$ctas_pendientes', '$fcha_desembolso', '$fcha_proxpago', '$fecha_vence', '$cuota', '$saldo_actual', '$diasmora', '$fecha_cargue')";
		$res = $this->_conn->query($query);
        return mysqli_insert_id($this->_conn->getConnection());
	}

	/**
	 * update Recibe la informacion de un Cartera  y actualiza la informacion en la base de datos
	 * @param  array Array Array con la informacion con la cual se va a realizar la actualizacion en la base de datos
	 * @param  integer    identificador al cual se le va a realizar la actualizacion
	 * @return void
	 */
	public function update($data,$id){
		
		$codigointerno = $data['codigointerno'];
		$pagare = $data['pagare'];
		$linea = $data['linea'];
		$tasa = $data['tasa'];
		$monto = $data['monto'];
		$plazo = $data['plazo'];
		$ctas_pendientes = $data['ctas_pendientes'];
		$fcha_desembolso = $data['fcha_desembolso'];
		$fcha_proxpago = $data['fcha_proxpago'];
		$fecha_vence = $data['fecha_vence'];
		$cuota = $data['cuota'];
		$saldo_actual = $data['saldo_actual'];
		$diasmora = $data['diasmora'];
		$query = "UPDATE estadocuentamesa_cartera SET  codigointerno = '$codigointerno', pagare = '$pagare', linea = '$linea', tasa = '$tasa', monto = '$monto', plazo = '$plazo', ctas_pendientes = '$ctas_pendientes', fcha_desembolso = '$fcha_desembolso', fcha_proxpago = '$fcha_proxpago', fecha_vence = '$fecha_vence', cuota = '$cuota', saldo_actual = '$saldo_actual', diasmora = '$diasmora' WHERE id = '".$id."'";
		$res = $this->_conn->query($query);
	}

	public function vaciar(){
		$query = "truncate table estadocuentamesa_cartera";
		$res = $this->_conn->query($query);
	}
}
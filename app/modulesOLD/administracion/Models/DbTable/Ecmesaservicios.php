<?php 
/**
* clase que genera la insercion y edicion  de ecservicios en la base de datos
*/
class Administracion_Model_DbTable_Ecmesaservicios extends Db_Table
{
	/**
	 * [ nombre de la tabla actual]
	 * @var string
	 */
	protected $_name = 'estadocuentamesa_servicios';

	/**
	 * [ identificador de la tabla actual en la base de datos]
	 * @var string
	 */
	protected $_id = 'id';

	/**
	 * insert recibe la informacion de un ecservicios y la inserta en la base de datos
	 * @param  array Array array con la informacion con la cual se va a realizar la insercion en la base de datos
	 * @return integer      identificador del  registro que se inserto
	 */
	public function insert($data){
		$codigointerno = $data['codigointerno'];
		$contrato = $data['contrato'];
		$linea = $data['linea'];
		$tasa = $data['tasa'];
		$plazo = $data['plazo'];
		$ctas_pendientes = $data['ctas_pendientes'];
		$monto = $data['monto'];
		$fcha_desembolso = $data['fcha_desembolso'];
		$fcha_proxpago = $data['fcha_proxpago'];
		$fcha_vence = $data['fcha_vence'];
		$cuota = $data['cuota'];
		$saldo_actual = $data['saldo_actual'];
		$diasmora = $data['diasmora'];
		$fecha_cargue = $data['fecha_cargue'];
		$query = "INSERT INTO estadocuentamesa_servicios( codigointerno, contrato, linea, tasa, plazo, ctas_pendientes, monto, fcha_desembolso, fcha_proxpago, fcha_vence, cuota, saldo_actual, diasmora, fecha_cargue) VALUES ( '$codigointerno', '$contrato', '$linea', '$tasa', '$plazo', '$ctas_pendientes', '$monto', '$fcha_desembolso', '$fcha_proxpago', '$fcha_vence', '$cuota', '$saldo_actual', '$diasmora', '$fecha_cargue')";
		$res = $this->_conn->query($query);
        return mysqli_insert_id($this->_conn->getConnection());
	}

	/**
	 * update Recibe la informacion de un ecservicios  y actualiza la informacion en la base de datos
	 * @param  array Array Array con la informacion con la cual se va a realizar la actualizacion en la base de datos
	 * @param  integer    identificador al cual se le va a realizar la actualizacion
	 * @return void
	 */
	public function update($data,$id){
		
		$codigointerno = $data['codigointerno'];
		$contrato = $data['contrato'];
		$linea = $data['linea'];
		$tasa = $data['tasa'];
		$plazo = $data['plazo'];
		$ctas_pendientes = $data['ctas_pendientes'];
		$monto = $data['monto'];
		$fcha_desembolso = $data['fcha_desembolso'];
		$fcha_proxpago = $data['fcha_proxpago'];
		$fcha_vence = $data['fcha_vence'];
		$cuota = $data['cuota'];
		$saldo_actual = $data['saldo_actual'];
		$diasmora = $data['diasmora'];
		$query = "UPDATE estadocuentamesa_servicios SET  codigointerno = '$codigointerno', contrato = '$contrato', linea = '$linea', tasa = '$tasa', plazo = '$plazo', ctas_pendientes = '$ctas_pendientes', monto = '$monto', fcha_desembolso = '$fcha_desembolso', fcha_proxpago = '$fcha_proxpago', fcha_vence = '$fcha_vence', cuota = '$cuota', saldo_actual = '$saldo_actual', diasmora = '$diasmora' WHERE id = '".$id."'";
		$res = $this->_conn->query($query);
	}

	public function vaciar(){
		$query = "truncate table estadocuentamesa_servicios";
		$res = $this->_conn->query($query);
	}
}
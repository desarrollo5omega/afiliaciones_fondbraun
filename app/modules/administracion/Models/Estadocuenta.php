<?php 
/**
* clase que genera la insercion y edicion  de estados de cuenta en la base de datos
*/
class Administracion_Model_DbTable_Estadoscuenta extends Db_Table
{
	/**
	 * [ nombre de la tabla actual]
	 * @var string
	 */
	protected $_name = 'estados_cuenta';

	/**
	 * [ identificador de la tabla actual en la base de datos]
	 * @var string
	 */
	protected $_id = 'id';

	/**
	 * insert recibe la informacion de un cuenta y la inserta en la base de datos
	 * @param  array Array array con la informacion con la cual se va a realizar la insercion en la base de datos
	 * @return integer      identificador del  registro que se inserto
	 */
	public function insert($data){
		$nit = $data['nit'];
		$nombres = $data['nombres'];
		$direccion = $data['direccion'];
		$telefono = $data['telefono'];
		$celular = $data['celular'];
		$salario = $data['salario'];
		$fecha_corte = $data['fecha_corte'];
		$fecha_afiliacion = $data['fecha_afiliacion'];
		$saldo_aportes = $data['saldo_aportes'];
		$saldo_ahorro_perm = $data['saldo_ahorro_perm'];
		$saldo_cdats = $data['saldo_cdats'];
		$saldo_ahorro_programado = $data['saldo_ahorro_programado'];
		$cuota_apo_ahorro = $data['cuota_apo_ahorro'];
		$cuota_ahorro_programado = $data['cuota_ahorro_programado'];
		$linea_credito = $data['linea_credito'];
		$numero_cr = $data['numero_cr'];
		$cuotas_pagar = $data['cuotas_pagar'];
		$valor_cuota = $data['valor_cuota'];
		$saldo_capital = $data['saldo_capital'];
		$total_obligaciones = $data['total_obligaciones'];
		$query = "INSERT INTO estados_cuenta( nit, nombres, direccion, telefono, celular, salario, fecha_corte, fecha_afiliacion, saldo_aportes, saldo_ahorro_perm, saldo_cdats, saldo_ahorro_programado, cuota_apo_ahorro, cuota_ahorro_programado, linea_credito, numero_cr, cuotas_pagar, valor_cuota, saldo_capital, total_obligaciones) VALUES ( '$nit', '$nombres', '$direccion', '$telefono', '$celular', '$salario', '$fecha_corte', '$fecha_afiliacion', '$saldo_aportes', '$saldo_ahorro_perm', '$saldo_cdats', '$saldo_ahorro_programado', '$cuota_apo_ahorro', '$cuota_ahorro_programado', '$linea_credito', '$numero_cr', '$cuotas_pagar', '$valor_cuota', '$saldo_capital', '$total_obligaciones')";
		$res = $this->_conn->query($query);
        return mysqli_insert_id($this->_conn->getConnection());
	}

	/**
	 * update Recibe la informacion de un cuenta  y actualiza la informacion en la base de datos
	 * @param  array Array Array con la informacion con la cual se va a realizar la actualizacion en la base de datos
	 * @param  integer    identificador al cual se le va a realizar la actualizacion
	 * @return void
	 */
	public function update($data,$id){
		
		$nit = $data['nit'];
		$nombres = $data['nombres'];
		$direccion = $data['direccion'];
		$telefono = $data['telefono'];
		$celular = $data['celular'];
		$salario = $data['salario'];
		$fecha_corte = $data['fecha_corte'];
		$fecha_afiliacion = $data['fecha_afiliacion'];
		$saldo_aportes = $data['saldo_aportes'];
		$saldo_ahorro_perm = $data['saldo_ahorro_perm'];
		$saldo_cdats = $data['saldo_cdats'];
		$saldo_ahorro_programado = $data['saldo_ahorro_programado'];
		$cuota_apo_ahorro = $data['cuota_apo_ahorro'];
		$cuota_ahorro_programado = $data['cuota_ahorro_programado'];
		$linea_credito = $data['linea_credito'];
		$numero_cr = $data['numero_cr'];
		$cuotas_pagar = $data['cuotas_pagar'];
		$valor_cuota = $data['valor_cuota'];
		$saldo_capital = $data['saldo_capital'];
		$total_obligaciones = $data['total_obligaciones'];
		$query = "UPDATE estados_cuenta SET  nit = '$nit', nombres = '$nombres', direccion = '$direccion', telefono = '$telefono', celular = '$celular', salario = '$salario', fecha_corte = '$fecha_corte', fecha_afiliacion = '$fecha_afiliacion', saldo_aportes = '$saldo_aportes', saldo_ahorro_perm = '$saldo_ahorro_perm', saldo_cdats = '$saldo_cdats', saldo_ahorro_programado = '$saldo_ahorro_programado', cuota_apo_ahorro = '$cuota_apo_ahorro', cuota_ahorro_programado = '$cuota_ahorro_programado', linea_credito = '$linea_credito', numero_cr = '$numero_cr', cuotas_pagar = '$cuotas_pagar', valor_cuota = '$valor_cuota', saldo_capital = '$saldo_capital', total_obligaciones = '$total_obligaciones' WHERE id = '".$id."'";
		$res = $this->_conn->query($query);
	}
	public function vaciar(){
		$query = "truncate table estados_cuenta";
		$res = $this->_conn->query($query);
	}
}
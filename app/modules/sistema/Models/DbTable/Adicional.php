<?php 
/**
* clase que genera la insercion y edicion  de adicional en la base de datos
*/
class Sistema_Model_DbTable_Adicional extends Db_Table
{
	/**
	 * [ nombre de la tabla actual]
	 * @var string
	 */
	protected $_name = 'estadocuenta_informacionadicional';

	/**
	 * [ identificador de la tabla actual en la base de datos]
	 * @var string
	 */
	protected $_id = '';

	/**
	 * insert recibe la informacion de un adicional y la inserta en la base de datos
	 * @param  array Array array con la informacion con la cual se va a realizar la insercion en la base de datos
	 * @return integer      identificador del  registro que se inserto
	 */
	public function insert($data){
		$estadocuenta_informacionadicional_cedula = $data['estadocuenta_informacionadicional_cedula'];
		$estadocuenta_informacionadicional_mensaje = $data['estadocuenta_informacionadicional_mensaje'];
		$query = "INSERT INTO estadocuenta_informacionadicional( estadocuenta_informacionadicional_cedula, estadocuenta_informacionadicional_mensaje) VALUES ( '$estadocuenta_informacionadicional_cedula', '$estadocuenta_informacionadicional_mensaje')";
		$res = $this->_conn->query($query);
        return mysqli_insert_id($this->_conn->getConnection());
	}

	/**
	 * update Recibe la informacion de un adicional  y actualiza la informacion en la base de datos
	 * @param  array Array Array con la informacion con la cual se va a realizar la actualizacion en la base de datos
	 * @param  integer    identificador al cual se le va a realizar la actualizacion
	 * @return void
	 */
	public function update($data,$id){
		
		$estadocuenta_informacionadicional_cedula = $data['estadocuenta_informacionadicional_cedula'];
		$estadocuenta_informacionadicional_mensaje = $data['estadocuenta_informacionadicional_mensaje']; $query = "UPDATE estadocuenta_informacionadicional SET  estadocuenta_informacionadicional_cedula = '$estadocuenta_informacionadicional_cedula', estadocuenta_informacionadicional_mensaje = '$estadocuenta_informacionadicional_mensaje' WHERE  = '".$id."'";
		$res = $this->_conn->query($query);
	}
}
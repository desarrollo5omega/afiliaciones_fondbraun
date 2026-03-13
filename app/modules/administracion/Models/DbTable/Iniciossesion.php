<?php 
/**
* clase que genera la insercion y edicion  de inicios sesion en la base de datos
*/
class Administracion_Model_DbTable_Iniciossesion extends Db_Table
{
	/**
	 * [ nombre de la tabla actual]
	 * @var string
	 */
	protected $_name = 'inicios_sesion';

	/**
	 * [ identificador de la tabla actual en la base de datos]
	 * @var string
	 */
	protected $_id = 'inicios_sesion_id';

	/**
	 * insert recibe la informacion de un inicios sesion y la inserta en la base de datos
	 * @param  array Array array con la informacion con la cual se va a realizar la insercion en la base de datos
	 * @return integer      identificador del  registro que se inserto
	 */
	public function insert($data){
		$inicios_sesion_usuario = $data['inicios_sesion_usuario'];
		$inicios_sesion_fecha = $data['inicios_sesion_fecha'];
		$query = "INSERT INTO inicios_sesion( inicios_sesion_usuario, inicios_sesion_fecha) VALUES ( '$inicios_sesion_usuario', '$inicios_sesion_fecha')";
		$res = $this->_conn->query($query);
        return mysqli_insert_id($this->_conn->getConnection());
	}

	/**
	 * update Recibe la informacion de un inicios sesion  y actualiza la informacion en la base de datos
	 * @param  array Array Array con la informacion con la cual se va a realizar la actualizacion en la base de datos
	 * @param  integer    identificador al cual se le va a realizar la actualizacion
	 * @return void
	 */
	public function update($data,$id){
		
		$inicios_sesion_usuario = $data['inicios_sesion_usuario'];
		$inicios_sesion_fecha = $data['inicios_sesion_fecha'];
		$query = "UPDATE inicios_sesion SET  inicios_sesion_usuario = '$inicios_sesion_usuario', inicios_sesion_fecha = '$inicios_sesion_fecha' WHERE inicios_sesion_id = '".$id."'";
		$res = $this->_conn->query($query);
	}
}
<?php 
/**
* clase que genera la insercion y edicion  de usu en la base de datos
*/
class Administracion_Model_DbTable_Usu extends Db_Table
{
	/**
	 * [ nombre de la tabla actual]
	 * @var string
	 */
	protected $_name = 'usuario';

	/**
	 * [ identificador de la tabla actual en la base de datos]
	 * @var string
	 */
	protected $_id = 'cedula';

	/**
	 * insert recibe la informacion de un usu y la inserta en la base de datos
	 * @param  array Array array con la informacion con la cual se va a realizar la insercion en la base de datos
	 * @return integer      identificador del  registro que se inserto
	 */
	public function insert($data){
	    $cedula = $data['cedula'];
		$password = $data['password'];
		$correo = $data['correo'];
		$query = "INSERT INTO usuario( cedula,password, correo) VALUES ( '$cedula','$password', '$correo')";
		$res = $this->_conn->query($query);
        return mysqli_insert_id($this->_conn->getConnection());
	}

	/**
	 * update Recibe la informacion de un usu  y actualiza la informacion en la base de datos
	 * @param  array Array Array con la informacion con la cual se va a realizar la actualizacion en la base de datos
	 * @param  integer    identificador al cual se le va a realizar la actualizacion
	 * @return void
	 */
	public function update($data,$id){
		
		$password = $data['password'];
		$correo = $data['correo'];
		$query = "UPDATE usuario SET  password = '$password', correo = '$correo' WHERE cedula = '".$id."'";
		$res = $this->_conn->query($query);
	}
}
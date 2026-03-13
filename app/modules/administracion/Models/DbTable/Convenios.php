<?php 
/**
* clase que genera la insercion y edicion  de convenios en la base de datos
*/
class Administracion_Model_DbTable_Convenios extends Db_Table
{
	/**
	 * [ nombre de la tabla actual]
	 * @var string
	 */
	protected $_name = 'convenios';

	/**
	 * [ identificador de la tabla actual en la base de datos]
	 * @var string
	 */
	protected $_id = 'id';

	/**
	 * insert recibe la informacion de un convenio y la inserta en la base de datos
	 * @param  array Array array con la informacion con la cual se va a realizar la insercion en la base de datos
	 * @return integer      identificador del  registro que se inserto
	 */
	public function insert($data){
		$nombre = $data['nombre'];
		$descripcion = $data['descripcion'];
		$imagen = $data['imagen'];
		$categoria = $data['categoria'];
		$estado = $data['estado'];
		$query = "INSERT INTO convenios( nombre, descripcion, imagen, categoria, estado) VALUES ( '$nombre', '$descripcion', '$imagen', '$categoria', '$estado')";
		$res = $this->_conn->query($query);
        return mysqli_insert_id($this->_conn->getConnection());
	}

	/**
	 * update Recibe la informacion de un convenio  y actualiza la informacion en la base de datos
	 * @param  array Array Array con la informacion con la cual se va a realizar la actualizacion en la base de datos
	 * @param  integer    identificador al cual se le va a realizar la actualizacion
	 * @return void
	 */
	public function update($data,$id){
		
		$nombre = $data['nombre'];
		$descripcion = $data['descripcion'];
		$imagen = $data['imagen'];
		$categoria = $data['categoria'];
		$estado = $data['estado'];
		$query = "UPDATE convenios SET  nombre = '$nombre', descripcion = '$descripcion', imagen = '$imagen', categoria = '$categoria', estado = '$estado' WHERE id = '".$id."'";
		$res = $this->_conn->query($query);
	}
}
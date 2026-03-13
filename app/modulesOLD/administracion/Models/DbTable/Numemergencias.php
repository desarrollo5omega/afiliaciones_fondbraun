<?php 
/**
* clase que genera la insercion y edicion  de Numero en la base de datos
*/
class Administracion_Model_DbTable_Numemergencias extends Db_Table
{
	/**
	 * [ nombre de la tabla actual]
	 * @var string
	 */
	protected $_name = 'num_emergencias';

	/**
	 * [ identificador de la tabla actual en la base de datos]
	 * @var string
	 */
	protected $_id = 'em_id';

	/**
	 * insert recibe la informacion de un Numero y la inserta en la base de datos
	 * @param  array Array array con la informacion con la cual se va a realizar la insercion en la base de datos
	 * @return integer      identificador del  registro que se inserto
	 */
	public function insert($data){
		$em_titulo = $data['em_titulo'];
		$em_img = $data['em_img'];
		$em_descripcion = $data['em_descripcion'];
		$em_estado = $data['em_estado'];
		$query = "INSERT INTO num_emergencias( em_titulo, em_img, em_descripcion, em_estado) VALUES ( '$em_titulo', '$em_img', '$em_descripcion', '$em_estado')";
		$res = $this->_conn->query($query);
        return mysqli_insert_id($this->_conn->getConnection());
	}

	/**
	 * update Recibe la informacion de un Numero  y actualiza la informacion en la base de datos
	 * @param  array Array Array con la informacion con la cual se va a realizar la actualizacion en la base de datos
	 * @param  integer    identificador al cual se le va a realizar la actualizacion
	 * @return void
	 */
	public function update($data,$id){
		
		$em_titulo = $data['em_titulo'];
		$em_img = $data['em_img'];
		$em_descripcion = $data['em_descripcion'];
		$em_estado = $data['em_estado'];
		$query = "UPDATE num_emergencias SET  em_titulo = '$em_titulo', em_img = '$em_img', em_descripcion = '$em_descripcion', em_estado = '$em_estado' WHERE em_id = '".$id."'";
		$res = $this->_conn->query($query);
	}
}
<?php 
/**
* clase que genera la insercion y edicion  de empresa en la base de datos
*/
class Administracion_Model_DbTable_Empresas extends Db_Table
{
	/**
	 * [ nombre de la tabla actual]
	 * @var string
	 */
	protected $_name = 'empresas';

	/**
	 * [ identificador de la tabla actual en la base de datos]
	 * @var string
	 */
	protected $_id = 'empresa_id';

	/**
	 * insert recibe la informacion de un empresa y la inserta en la base de datos
	 * @param  array Array array con la informacion con la cual se va a realizar la insercion en la base de datos
	 * @return integer      identificador del  registro que se inserto
	 */
	public function insert($data){
		$empresa_nombre = $data['empresa_nombre'];
		$empresa_estado = $data['empresa_estado'];
		$query = "INSERT INTO empresas( empresa_nombre, empresa_estado) VALUES ( '$empresa_nombre', '$empresa_estado')";
		$res = $this->_conn->query($query);
        return mysqli_insert_id($this->_conn->getConnection());
	}

	/**
	 * update Recibe la informacion de un empresa  y actualiza la informacion en la base de datos
	 * @param  array Array Array con la informacion con la cual se va a realizar la actualizacion en la base de datos
	 * @param  integer    identificador al cual se le va a realizar la actualizacion
	 * @return void
	 */
	public function update($data,$id){
		
		$empresa_nombre = $data['empresa_nombre'];
		$empresa_estado = $data['empresa_estado'];
		$query = "UPDATE empresas SET  empresa_nombre = '$empresa_nombre', empresa_estado = '$empresa_estado' WHERE empresa_id = '".$id."'";
		$res = $this->_conn->query($query);
	}
}
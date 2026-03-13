<?php 
/**
* clase que genera la insercion y edicion  de ciudades en la base de datos
*/
class Administracion_Model_DbTable_Ciudad extends Db_Table
{
	/**
	 * [ nombre de la tabla actual]
	 * @var string
	 */
	protected $_name = 'ciudades';

	/**
	 * [ identificador de la tabla actual en la base de datos]
	 * @var string
	 */
	protected $_id = 'CityId';

	/**
	 * insert recibe la informacion de un ciudad y la inserta en la base de datos
	 * @param  array Array array con la informacion con la cual se va a realizar la insercion en la base de datos
	 * @return integer      identificador del  registro que se inserto
	 */
	public function insert($data){
		$Municipio = $data['Municipio'];
		$StateId = $data['StateId'];
		$Departamento = $data['Departamento'];
		$query = "INSERT INTO ciudades( Municipio, StateId, Departamento) VALUES ( '$Municipio', '$StateId', '$Departamento')";
		$res = $this->_conn->query($query);
        return mysqli_insert_id($this->_conn->getConnection());
	}

	/**
	 * update Recibe la informacion de un ciudad  y actualiza la informacion en la base de datos
	 * @param  array Array Array con la informacion con la cual se va a realizar la actualizacion en la base de datos
	 * @param  integer    identificador al cual se le va a realizar la actualizacion
	 * @return void
	 */
	public function update($data,$id){
		
		$Municipio = $data['Municipio'];
		$StateId = $data['StateId'];
		$Departamento = $data['Departamento'];
		$query = "UPDATE ciudades SET  Municipio = '$Municipio', StateId = '$StateId', Departamento = '$Departamento' WHERE CityId = '".$id."'";
		$res = $this->_conn->query($query);
	}
}
<?php 
/**
* clase que genera la insercion y edicion  de formarizonahigyene en la base de datos
*/
class Administracion_Model_DbTable_Formarizonahigyene extends Db_Table
{
	/**
	 * [ nombre de la tabla actual]
	 * @var string
	 */
	protected $_name = 'form_arizona_higyene';

	/**
	 * [ identificador de la tabla actual en la base de datos]
	 * @var string
	 */
	protected $_id = 'higyene_id';

	/**
	 * insert recibe la informacion de un formarizonahigyene y la inserta en la base de datos
	 * @param  array Array array con la informacion con la cual se va a realizar la insercion en la base de datos
	 * @return integer      identificador del  registro que se inserto
	 */
	public function insert($data){
		$higyene_id_resident = $data['higyene_id_resident'];
		$higyene_name = $data['higyene_name'];
		$higyene_desc1 = $data['higyene_desc1'];
		$higyene_desc2 = $data['higyene_desc2'];
		$higyene_row = $data['higyene_row'];
		$query = "INSERT INTO form_arizona_higyene( higyene_id_resident, higyene_name, higyene_desc1, higyene_desc2, higyene_row) VALUES ( '$higyene_id_resident', '$higyene_name', '$higyene_desc1', '$higyene_desc2', '$higyene_row')";
		$res = $this->_conn->query($query);
        return mysqli_insert_id($this->_conn->getConnection());
	}

	/**
	 * update Recibe la informacion de un formarizonahigyene  y actualiza la informacion en la base de datos
	 * @param  array Array Array con la informacion con la cual se va a realizar la actualizacion en la base de datos
	 * @param  integer    identificador al cual se le va a realizar la actualizacion
	 * @return void
	 */
	public function update($data,$id){
		
		$higyene_id_resident = $data['higyene_id_resident'];
		$higyene_name = $data['higyene_name'];
		$higyene_desc1 = $data['higyene_desc1'];
		$higyene_desc2 = $data['higyene_desc2'];
		$higyene_row = $data['higyene_row'];
		$query = "UPDATE form_arizona_higyene SET  higyene_id_resident = '$higyene_id_resident', higyene_name = '$higyene_name', higyene_desc1 = '$higyene_desc1', higyene_desc2 = '$higyene_desc2', higyene_row = '$higyene_row' WHERE higyene_id = '".$id."'";
		$res = $this->_conn->query($query);
	}
}
<?php 
/**
* clase que genera la insercion y edicion  de formarizonatoileting en la base de datos
*/
class Administracion_Model_DbTable_Formarizonatoileting extends Db_Table
{
	/**
	 * [ nombre de la tabla actual]
	 * @var string
	 */
	protected $_name = 'form_arizona_toileting';

	/**
	 * [ identificador de la tabla actual en la base de datos]
	 * @var string
	 */
	protected $_id = 'toileting_id';

	/**
	 * insert recibe la informacion de un formarizonatoileting y la inserta en la base de datos
	 * @param  array Array array con la informacion con la cual se va a realizar la insercion en la base de datos
	 * @return integer      identificador del  registro que se inserto
	 */
	public function insert($data){
		$toileting_id_resident = $data['toileting_id_resident'];
		$toileting_name = $data['toileting_name'];
		$toileting_descone = $data['toileting_descone'];
		$toileting_desctwo = $data['toileting_desctwo'];
		$toileting_row = $data['toileting_row'];
		$query = "INSERT INTO form_arizona_toileting( toileting_id_resident, toileting_name, toileting_descone, toileting_desctwo, toileting_row) VALUES ( '$toileting_id_resident', '$toileting_name', '$toileting_descone', '$toileting_desctwo', '$toileting_row')";
		$res = $this->_conn->query($query);
        return mysqli_insert_id($this->_conn->getConnection());
	}

	/**
	 * update Recibe la informacion de un formarizonatoileting  y actualiza la informacion en la base de datos
	 * @param  array Array Array con la informacion con la cual se va a realizar la actualizacion en la base de datos
	 * @param  integer    identificador al cual se le va a realizar la actualizacion
	 * @return void
	 */
	public function update($data,$id){
		
		$toileting_id_resident = $data['toileting_id_resident'];
		$toileting_name = $data['toileting_name'];
		$toileting_descone = $data['toileting_descone'];
		$toileting_desctwo = $data['toileting_desctwo'];
		$toileting_row = $data['toileting_row'];
		$query = "UPDATE form_arizona_toileting SET  toileting_id_resident = '$toileting_id_resident', toileting_name = '$toileting_name', toileting_descone = '$toileting_descone', toileting_desctwo = '$toileting_desctwo', toileting_row = '$toileting_row' WHERE toileting_id = '".$id."'";
		$res = $this->_conn->query($query);
	}
}
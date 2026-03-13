<?php 
/**
* clase que genera la insercion y edicion  de customfieldsreports en la base de datos
*/
class Administracion_Model_DbTable_Customfieldsreports extends Db_Table
{
	/**
	 * [ nombre de la tabla actual]
	 * @var string
	 */
	protected $_name = 'custom_fields_reports';

	/**
	 * [ identificador de la tabla actual en la base de datos]
	 * @var string
	 */
	protected $_id = 'custom_id';

	/**
	 * insert recibe la informacion de un customfieldsreports y la inserta en la base de datos
	 * @param  array Array array con la informacion con la cual se va a realizar la insercion en la base de datos
	 * @return integer      identificador del  registro que se inserto
	 */
	public function insert($data){
		$custom_resident = $data['custom_resident'];
		$custom_name = $data['custom_name'];
		$custom_value = $data['custom_value'];
		$custom_category = $data['custom_category'];
		$custom_status = $data['custom_status'];
		$query = "INSERT INTO custom_fields_reports( custom_resident, custom_name, custom_value, custom_category, custom_status) VALUES ( '$custom_resident', '$custom_name', '$custom_value', '$custom_category', '$custom_status')";
		$res = $this->_conn->query($query);
        return mysqli_insert_id($this->_conn->getConnection());
	}

	/**
	 * update Recibe la informacion de un customfieldsreports  y actualiza la informacion en la base de datos
	 * @param  array Array Array con la informacion con la cual se va a realizar la actualizacion en la base de datos
	 * @param  integer    identificador al cual se le va a realizar la actualizacion
	 * @return void
	 */
	public function update($data,$id){
		
		$custom_resident = $data['custom_resident'];
		$custom_name = $data['custom_name'];
		$custom_value = $data['custom_value'];
		$custom_category = $data['custom_category'];
		$custom_status = $data['custom_status'];
		$query = "UPDATE custom_fields_reports SET  custom_resident = '$custom_resident', custom_name = '$custom_name', custom_value = '$custom_value', custom_category = '$custom_category', custom_status = '$custom_status' WHERE custom_id = '".$id."'";
		$res = $this->_conn->query($query);
	}
}
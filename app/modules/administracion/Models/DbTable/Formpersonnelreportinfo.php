<?php 
/**
* clase que genera la insercion y edicion  de formpersonnelreportinfo en la base de datos
*/
class Administracion_Model_DbTable_Formpersonnelreportinfo extends Db_Table
{
	/**
	 * [ nombre de la tabla actual]
	 * @var string
	 */
	protected $_name = 'form_lic500_info';

	/**
	 * [ identificador de la tabla actual en la base de datos]
	 * @var string
	 */
	protected $_id = 'lic_info_id';

	/**
	 * insert recibe la informacion de un formpersonnelreportinfo y la inserta en la base de datos
	 * @param  array Array array con la informacion con la cual se va a realizar la insercion en la base de datos
	 * @return integer      identificador del  registro que se inserto
	 */
	public function insert($data){
		$lic_info_name_facility = $data['lic_info_name_facility'];
		$lic_info_facility_type = $data['lic_info_facility_type'];
		$lic_info_facility_number = $data['lic_info_facility_number'];
		$lic_info_prepared_number = $data['lic_info_prepared_number'];
		$lic_info_prepared_date = $data['lic_info_prepared_date'];
		$query = "INSERT INTO form_lic500_info( lic_info_name_facility, lic_info_facility_type, lic_info_facility_number, lic_info_prepared_number, lic_info_prepared_date) VALUES ( '$lic_info_name_facility', '$lic_info_facility_type', '$lic_info_facility_number', '$lic_info_prepared_number', '$lic_info_prepared_date')";
		$res = $this->_conn->query($query);
        return mysqli_insert_id($this->_conn->getConnection());
	}

	/**
	 * update Recibe la informacion de un formpersonnelreportinfo  y actualiza la informacion en la base de datos
	 * @param  array Array Array con la informacion con la cual se va a realizar la actualizacion en la base de datos
	 * @param  integer    identificador al cual se le va a realizar la actualizacion
	 * @return void
	 */
	public function update($data,$id){
		
		$lic_info_name_facility = $data['lic_info_name_facility'];
		$lic_info_facility_type = $data['lic_info_facility_type'];
		$lic_info_facility_number = $data['lic_info_facility_number'];
		$lic_info_prepared_number = $data['lic_info_prepared_number'];
		$lic_info_prepared_date = $data['lic_info_prepared_date'];
		$query = "UPDATE form_lic500_info SET  lic_info_name_facility = '$lic_info_name_facility', lic_info_facility_type = '$lic_info_facility_type', lic_info_facility_number = '$lic_info_facility_number', lic_info_prepared_number = '$lic_info_prepared_number', lic_info_prepared_date = '$lic_info_prepared_date' WHERE lic_info_id = '".$id."'";
		$res = $this->_conn->query($query);
	}
}
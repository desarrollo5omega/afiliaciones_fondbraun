<?php 
/**
* clase que genera la insercion y edicion  de formpersonnel en la base de datos
*/
class Administracion_Model_DbTable_Formpersonnelreportvtwo extends Db_Table
{
	/**
	 * [ nombre de la tabla actual]
	 * @var string
	 */
	protected $_name = 'form_lic500';

	/**
	 * [ identificador de la tabla actual en la base de datos]
	 * @var string
	 */
	protected $_id = 'lic_id';

	/**
	 * insert recibe la informacion de un formpersonnel y la inserta en la base de datos
	 * @param  array Array array con la informacion con la cual se va a realizar la insercion en la base de datos
	 * @return integer      identificador del  registro que se inserto
	 */
	public function insert($data){
		$lica_id_employee = $data['lica_id_employee'];
		$lica_name = $data['lica_name'];
		$lica_date = $data['lica_date'];
		$lica_job = $data['lica_job'];
		$lica_dutya_days = $data['lica_dutya_days'];
		$lica_dutya_from = $data['lica_dutya_from'];
		$lica_dutya_to = $data['lica_dutya_to'];
		$lica_dutyb_days = $data['lica_dutyb_days'];
		$lica_dutyb_from = $data['lica_dutyb_from'];
		$lica_dutyb_to = $data['lica_dutyb_to'];
		$lica_dutyc_days = $data['lica_dutyc_days'];
		$lica_dutyc_from = $data['lica_dutyc_from'];
		$lica_dutyc_to = $data['lica_dutyc_to'];
		$lica_file = $data['lica_file'];
		$licb_name = $data['licb_name'];
		$licb_date = $data['licb_date'];
		$licb_job = $data['licb_job'];
		$licb_dutya_days = $data['licb_dutya_days'];
		$licb_dutya_from = $data['licb_dutya_from'];
		$licb_dutya_to = $data['licb_dutya_to'];
		$licb_dutyb_days = $data['licb_dutyb_days'];
		$licb_dutyb_from = $data['licb_dutyb_from'];
		$licb_dutyb_to = $data['licb_dutyb_to'];
		$licb_dutyc_days = $data['licb_dutyc_days'];
		$licb_dutyc_from = $data['licb_dutyc_from'];
		$licb_dutyc_to = $data['licb_dutyc_to'];
		$licb_file = $data['licb_file'];
		$query = "INSERT INTO form_lic500( lica_id_employee, lica_name, lica_date, lica_job, lica_dutya_days, lica_dutya_from, lica_dutya_to, lica_dutyb_days, lica_dutyb_from, lica_dutyb_to, lica_dutyc_days, lica_dutyc_from, lica_dutyc_to, lica_file, licb_name, licb_date, licb_job, licb_dutya_days, licb_dutya_from, licb_dutya_to, licb_dutyb_days, licb_dutyb_from, licb_dutyb_to, licb_dutyc_days, licb_dutyc_from, licb_dutyc_to, licb_file) VALUES ( '$lica_id_employee', '$lica_name', '$lica_date', '$lica_job', '$lica_dutya_days', '$lica_dutya_from', '$lica_dutya_to', '$lica_dutyb_days', '$lica_dutyb_from', '$lica_dutyb_to', '$lica_dutyc_days', '$lica_dutyc_from', '$lica_dutyc_to', '$lica_file', '$licb_name', '$licb_date', '$licb_job', '$licb_dutya_days', '$licb_dutya_from', '$licb_dutya_to', '$licb_dutyb_days', '$licb_dutyb_from', '$licb_dutyb_to', '$licb_dutyc_days', '$licb_dutyc_from', '$licb_dutyc_to', '$licb_file')";
		$res = $this->_conn->query($query);
        return mysqli_insert_id($this->_conn->getConnection());
	}

	/**
	 * update Recibe la informacion de un formpersonnel  y actualiza la informacion en la base de datos
	 * @param  array Array Array con la informacion con la cual se va a realizar la actualizacion en la base de datos
	 * @param  integer    identificador al cual se le va a realizar la actualizacion
	 * @return void
	 */
	public function update($data,$id){
		
		$lica_id_employee = $data['lica_id_employee'];
		$lica_name = $data['lica_name'];
		$lica_date = $data['lica_date'];
		$lica_job = $data['lica_job'];
		$lica_dutya_days = $data['lica_dutya_days'];
		$lica_dutya_from = $data['lica_dutya_from'];
		$lica_dutya_to = $data['lica_dutya_to'];
		$lica_dutyb_days = $data['lica_dutyb_days'];
		$lica_dutyb_from = $data['lica_dutyb_from'];
		$lica_dutyb_to = $data['lica_dutyb_to'];
		$lica_dutyc_days = $data['lica_dutyc_days'];
		$lica_dutyc_from = $data['lica_dutyc_from'];
		$lica_dutyc_to = $data['lica_dutyc_to'];
		$lica_file = $data['lica_file'];
		$licb_name = $data['licb_name'];
		$licb_date = $data['licb_date'];
		$licb_job = $data['licb_job'];
		$licb_dutya_days = $data['licb_dutya_days'];
		$licb_dutya_from = $data['licb_dutya_from'];
		$licb_dutya_to = $data['licb_dutya_to'];
		$licb_dutyb_days = $data['licb_dutyb_days'];
		$licb_dutyb_from = $data['licb_dutyb_from'];
		$licb_dutyb_to = $data['licb_dutyb_to'];
		$licb_dutyc_days = $data['licb_dutyc_days'];
		$licb_dutyc_from = $data['licb_dutyc_from'];
		$licb_dutyc_to = $data['licb_dutyc_to'];
		$licb_file = $data['licb_file'];
		$query = "UPDATE form_lic500 SET  lica_id_employee = '$lica_id_employee', lica_name = '$lica_name', lica_date = '$lica_date', lica_job = '$lica_job', lica_dutya_days = '$lica_dutya_days', lica_dutya_from = '$lica_dutya_from', lica_dutya_to = '$lica_dutya_to', lica_dutyb_days = '$lica_dutyb_days', lica_dutyb_from = '$lica_dutyb_from', lica_dutyb_to = '$lica_dutyb_to', lica_dutyc_days = '$lica_dutyc_days', lica_dutyc_from = '$lica_dutyc_from', lica_dutyc_to = '$lica_dutyc_to', lica_file = '$lica_file', licb_name = '$licb_name', licb_date = '$licb_date', licb_job = '$licb_job', licb_dutya_days = '$licb_dutya_days', licb_dutya_from = '$licb_dutya_from', licb_dutya_to = '$licb_dutya_to', licb_dutyb_days = '$licb_dutyb_days', licb_dutyb_from = '$licb_dutyb_from', licb_dutyb_to = '$licb_dutyb_to', licb_dutyc_days = '$licb_dutyc_days', licb_dutyc_from = '$licb_dutyc_from', licb_dutyc_to = '$licb_dutyc_to', licb_file = '$licb_file' WHERE lic_id = '".$id."'";
		$res = $this->_conn->query($query);
	}
}
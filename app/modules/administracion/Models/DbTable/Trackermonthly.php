<?php 
/**
* clase que genera la insercion y edicion  de trackermonthly en la base de datos
*/
class Administracion_Model_DbTable_Trackermonthly extends Db_Table
{
	/**
	 * [ nombre de la tabla actual]
	 * @var string
	 */
	protected $_name = 'tracker_monthly';

	/**
	 * [ identificador de la tabla actual en la base de datos]
	 * @var string
	 */
	protected $_id = 'monthly_id';

	/**
	 * insert recibe la informacion de un trackermonthly y la inserta en la base de datos
	 * @param  array Array array con la informacion con la cual se va a realizar la insercion en la base de datos
	 * @return integer      identificador del  registro que se inserto
	 */
	public function insert($data){
		$monthly_date = $data['monthly_date'];
		$monthly_time = $data['monthly_time'];
		$monthly_resident = $data['monthly_resident'];
		$monthly_injury = $data['monthly_injury'];
		$monthly_reported = $data['monthly_reported'];
		$monthly_location = $data['monthly_location'];
		$monthly_location_other = $data['monthly_location_other'];
		$monthly_notes = $data['monthly_notes'];
		$query = "INSERT INTO tracker_monthly( monthly_date, monthly_time, monthly_resident, monthly_injury, monthly_reported, monthly_location, monthly_location_other, monthly_notes) VALUES ( '$monthly_date', '$monthly_time', '$monthly_resident', '$monthly_injury', '$monthly_reported', '$monthly_location', '$monthly_location_other', '$monthly_notes')";
		$res = $this->_conn->query($query);
        return mysqli_insert_id($this->_conn->getConnection());
	}

	/**
	 * update Recibe la informacion de un trackermonthly  y actualiza la informacion en la base de datos
	 * @param  array Array Array con la informacion con la cual se va a realizar la actualizacion en la base de datos
	 * @param  integer    identificador al cual se le va a realizar la actualizacion
	 * @return void
	 */
	public function update($data,$id){
		
		$monthly_date = $data['monthly_date'];
		$monthly_time = $data['monthly_time'];
		$monthly_resident = $data['monthly_resident'];
		$monthly_injury = $data['monthly_injury'];
		$monthly_reported = $data['monthly_reported'];
		$monthly_location = $data['monthly_location'];
		$monthly_location_other = $data['monthly_location_other'];
		$monthly_notes = $data['monthly_notes'];
		$query = "UPDATE tracker_monthly SET  monthly_date = '$monthly_date', monthly_time = '$monthly_time', monthly_resident = '$monthly_resident', monthly_injury = '$monthly_injury', monthly_reported = '$monthly_reported', monthly_location = '$monthly_location', monthly_location_other = '$monthly_location_other', monthly_notes = '$monthly_notes' WHERE monthly_id = '".$id."'";
		$res = $this->_conn->query($query);
	}
}
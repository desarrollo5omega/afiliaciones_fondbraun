<?php 
/**
* clase que genera la insercion y edicion  de Tracker Elopement en la base de datos
*/
class Administracion_Model_DbTable_Trackerelopement extends Db_Table
{
	/**
	 * [ nombre de la tabla actual]
	 * @var string
	 */
	protected $_name = 'tracker_elopement';

	/**
	 * [ identificador de la tabla actual en la base de datos]
	 * @var string
	 */
	protected $_id = 'tracker_elopement_id';

	/**
	 * insert recibe la informacion de un Tracker Elopement y la inserta en la base de datos
	 * @param  array Array array con la informacion con la cual se va a realizar la insercion en la base de datos
	 * @return integer      identificador del  registro que se inserto
	 */
	public function insert($data){
		$tracker_elopement_date = $data['tracker_elopement_date'];
		$tracker_elopement_time = $data['tracker_elopement_time'];
		$tracker_elopement_resident = $data['tracker_elopement_resident'];
		$tracker_elopement_admission = $data['tracker_elopement_admission'];
		$tracker_elopement_cognitive = $data['tracker_elopement_cognitive'];
		$tracker_elopement_history = $data['tracker_elopement_history'];
		$tracker_elopement_drugs = $data['tracker_elopement_drugs'];
		$tracker_elopement_change = $data['tracker_elopement_change'];
		$tracker_elopement_change_notes = $data['tracker_elopement_change_notes'];
		$tracker_elopement_reportedby = $data['tracker_elopement_reportedby'];
		$tracker_elopement_notes = $data['tracker_elopement_notes'];
		$query = "INSERT INTO tracker_elopement( tracker_elopement_date, tracker_elopement_time, tracker_elopement_resident, tracker_elopement_admission, tracker_elopement_cognitive, tracker_elopement_history, tracker_elopement_drugs, tracker_elopement_change, tracker_elopement_change_notes, tracker_elopement_reportedby, tracker_elopement_notes) VALUES ( '$tracker_elopement_date', '$tracker_elopement_time', '$tracker_elopement_resident', '$tracker_elopement_admission', '$tracker_elopement_cognitive', '$tracker_elopement_history', '$tracker_elopement_drugs', '$tracker_elopement_change', '$tracker_elopement_change_notes', '$tracker_elopement_reportedby', '$tracker_elopement_notes')";
		$res = $this->_conn->query($query);
        return mysqli_insert_id($this->_conn->getConnection());
	}

	/**
	 * update Recibe la informacion de un Tracker Elopement  y actualiza la informacion en la base de datos
	 * @param  array Array Array con la informacion con la cual se va a realizar la actualizacion en la base de datos
	 * @param  integer    identificador al cual se le va a realizar la actualizacion
	 * @return void
	 */
	public function update($data,$id){
		
		$tracker_elopement_date = $data['tracker_elopement_date'];
		$tracker_elopement_time = $data['tracker_elopement_time'];
		$tracker_elopement_resident = $data['tracker_elopement_resident'];
		$tracker_elopement_admission = $data['tracker_elopement_admission'];
		$tracker_elopement_cognitive = $data['tracker_elopement_cognitive'];
		$tracker_elopement_history = $data['tracker_elopement_history'];
		$tracker_elopement_drugs = $data['tracker_elopement_drugs'];
		$tracker_elopement_change = $data['tracker_elopement_change'];
		$tracker_elopement_change_notes = $data['tracker_elopement_change_notes'];
		$tracker_elopement_reportedby = $data['tracker_elopement_reportedby'];
		$tracker_elopement_notes = $data['tracker_elopement_notes'];
		$query = "UPDATE tracker_elopement SET  tracker_elopement_date = '$tracker_elopement_date', tracker_elopement_time = '$tracker_elopement_time', tracker_elopement_resident = '$tracker_elopement_resident', tracker_elopement_admission = '$tracker_elopement_admission', tracker_elopement_cognitive = '$tracker_elopement_cognitive', tracker_elopement_history = '$tracker_elopement_history', tracker_elopement_drugs = '$tracker_elopement_drugs', tracker_elopement_change = '$tracker_elopement_change', tracker_elopement_change_notes = '$tracker_elopement_change_notes', tracker_elopement_reportedby = '$tracker_elopement_reportedby', tracker_elopement_notes = '$tracker_elopement_notes' WHERE tracker_elopement_id = '".$id."'";
		$res = $this->_conn->query($query);
	}
}
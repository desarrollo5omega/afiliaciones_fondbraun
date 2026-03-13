<?php 
/**
* clase que genera la insercion y edicion  de Elopement en la base de datos
*/
class Administracion_Model_DbTable_Formelopement extends Db_Table
{
	/**
	 * [ nombre de la tabla actual]
	 * @var string
	 */
	protected $_name = 'form_resident_elopement';

	/**
	 * [ identificador de la tabla actual en la base de datos]
	 * @var string
	 */
	protected $_id = 'elopement_id';

	/**
	 * insert recibe la informacion de un Elopement y la inserta en la base de datos
	 * @param  array Array array con la informacion con la cual se va a realizar la insercion en la base de datos
	 * @return integer      identificador del  registro que se inserto
	 */
	public function insert($data){
		$elopement_resident = $data['elopement_resident'];
		$elopement_date_admission = $data['elopement_date_admission'];
		$elopement_anger = $data['elopement_anger'];
		$elopement_combativeness = $data['elopement_combativeness'];
		$elopement_verbally = $data['elopement_verbally'];
		$elopement_unsuccess = $data['elopement_unsuccess'];
		$elopement_success = $data['elopement_success'];
		$elopement_date_location = $data['elopement_date_location'];
		$elopement_repeated = $data['elopement_repeated'];
		$elopement_constant = $data['elopement_constant'];
		$elopement_wendering = $data['elopement_wendering'];
		$elopement_enviroment = $data['elopement_enviroment'];
		$elopement_recreation = $data['elopement_recreation'];
		$elopement_personalized = $data['elopement_personalized'];
		$elopement_staff = $data['elopement_staff'];
		$elopement_learning = $data['elopement_learning'];
		$elopement_utilizing = $data['elopement_utilizing'];
		$elopement_family = $data['elopement_family'];
		$elopement_medication = $data['elopement_medication'];
		$elopement_physician = $data['elopement_physician'];
		$elopement_other = $data['elopement_other'];
		$elopement_date_completion = $data['elopement_date_completion'];
		$elopement_signature = $data['elopement_signature'];
		$query = "INSERT INTO form_resident_elopement( elopement_resident, elopement_date_admission, elopement_anger, elopement_combativeness, elopement_verbally, elopement_unsuccess, elopement_success, elopement_date_location, elopement_repeated, elopement_constant, elopement_wendering, elopement_enviroment, elopement_recreation, elopement_personalized, elopement_staff, elopement_learning, elopement_utilizing, elopement_family, elopement_medication, elopement_physician, elopement_other, elopement_date_completion, elopement_signature) VALUES ( '$elopement_resident', '$elopement_date_admission', '$elopement_anger', '$elopement_combativeness', '$elopement_verbally', '$elopement_unsuccess', '$elopement_success', '$elopement_date_location', '$elopement_repeated', '$elopement_constant', '$elopement_wendering', '$elopement_enviroment', '$elopement_recreation', '$elopement_personalized', '$elopement_staff', '$elopement_learning', '$elopement_utilizing', '$elopement_family', '$elopement_medication', '$elopement_physician', '$elopement_other', '$elopement_date_completion', '$elopement_signature')";
		$res = $this->_conn->query($query);
        return mysqli_insert_id($this->_conn->getConnection());
	}

	/**
	 * update Recibe la informacion de un Elopement  y actualiza la informacion en la base de datos
	 * @param  array Array Array con la informacion con la cual se va a realizar la actualizacion en la base de datos
	 * @param  integer    identificador al cual se le va a realizar la actualizacion
	 * @return void
	 */
	public function update($data,$id){
		
		$elopement_resident = $data['elopement_resident'];
		$elopement_date_admission = $data['elopement_date_admission'];
		$elopement_anger = $data['elopement_anger'];
		$elopement_combativeness = $data['elopement_combativeness'];
		$elopement_verbally = $data['elopement_verbally'];
		$elopement_unsuccess = $data['elopement_unsuccess'];
		$elopement_success = $data['elopement_success'];
		$elopement_date_location = $data['elopement_date_location'];
		$elopement_repeated = $data['elopement_repeated'];
		$elopement_constant = $data['elopement_constant'];
		$elopement_wendering = $data['elopement_wendering'];
		$elopement_enviroment = $data['elopement_enviroment'];
		$elopement_recreation = $data['elopement_recreation'];
		$elopement_personalized = $data['elopement_personalized'];
		$elopement_staff = $data['elopement_staff'];
		$elopement_learning = $data['elopement_learning'];
		$elopement_utilizing = $data['elopement_utilizing'];
		$elopement_family = $data['elopement_family'];
		$elopement_medication = $data['elopement_medication'];
		$elopement_physician = $data['elopement_physician'];
		$elopement_other = $data['elopement_other'];
		$elopement_date_completion = $data['elopement_date_completion'];
		$elopement_signature = $data['elopement_signature'];
		$query = "UPDATE form_resident_elopement SET  elopement_resident = '$elopement_resident', elopement_date_admission = '$elopement_date_admission', elopement_anger = '$elopement_anger', elopement_combativeness = '$elopement_combativeness', elopement_verbally = '$elopement_verbally', elopement_unsuccess = '$elopement_unsuccess', elopement_success = '$elopement_success', elopement_date_location = '$elopement_date_location', elopement_repeated = '$elopement_repeated', elopement_constant = '$elopement_constant', elopement_wendering = '$elopement_wendering', elopement_enviroment = '$elopement_enviroment', elopement_recreation = '$elopement_recreation', elopement_personalized = '$elopement_personalized', elopement_staff = '$elopement_staff', elopement_learning = '$elopement_learning', elopement_utilizing = '$elopement_utilizing', elopement_family = '$elopement_family', elopement_medication = '$elopement_medication', elopement_physician = '$elopement_physician', elopement_other = '$elopement_other', elopement_date_completion = '$elopement_date_completion', elopement_signature = '$elopement_signature' WHERE elopement_id = '".$id."'";
		$res = $this->_conn->query($query);
	}
}
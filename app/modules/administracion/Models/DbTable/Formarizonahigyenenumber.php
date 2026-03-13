<?php 
/**
* clase que genera la insercion y edicion  de formarizonahigyenenumber en la base de datos
*/
class Administracion_Model_DbTable_Formarizonahigyenenumber extends Db_Table
{
	/**
	 * [ nombre de la tabla actual]
	 * @var string
	 */
	protected $_name = 'form_arizona_higyene_number';

	/**
	 * [ identificador de la tabla actual en la base de datos]
	 * @var string
	 */
	protected $_id = 'higyene_number_id';

	/**
	 * insert recibe la informacion de un formarizonahigyenenumber y la inserta en la base de datos
	 * @param  array Array array con la informacion con la cual se va a realizar la insercion en la base de datos
	 * @return integer      identificador del  registro que se inserto
	 */
	public function insert($data){
		$higyene_number_client = $data['higyene_number_client'];
		$higyene_number_amount = $data['higyene_number_amount'];
		$query = "INSERT INTO form_arizona_higyene_number( higyene_number_client, higyene_number_amount) VALUES ( '$higyene_number_client', '$higyene_number_amount')";
		$res = $this->_conn->query($query);
        return mysqli_insert_id($this->_conn->getConnection());
	}

	/**
	 * update Recibe la informacion de un formarizonahigyenenumber  y actualiza la informacion en la base de datos
	 * @param  array Array Array con la informacion con la cual se va a realizar la actualizacion en la base de datos
	 * @param  integer    identificador al cual se le va a realizar la actualizacion
	 * @return void
	 */
	public function update($data,$id){
		
		$higyene_number_client = $data['higyene_number_client'];
		$higyene_number_amount = $data['higyene_number_amount'];
		$query = "UPDATE form_arizona_higyene_number SET  higyene_number_client = '$higyene_number_client', higyene_number_amount = '$higyene_number_amount' WHERE higyene_number_id = '".$id."'";
		$res = $this->_conn->query($query);
	}
}
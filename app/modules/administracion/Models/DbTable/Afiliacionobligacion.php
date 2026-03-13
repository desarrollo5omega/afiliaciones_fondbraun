<?php 
/**
* clase que genera la insercion y edicion  de obligaciones en la base de datos
*/
class Administracion_Model_DbTable_Afiliacionobligacion extends Db_Table
{
	/**
	 * [ nombre de la tabla actual]
	 * @var string
	 */
	protected $_name = 'afiliacion_obligacion';

	/**
	 * [ identificador de la tabla actual en la base de datos]
	 * @var string
	 */
	protected $_id = 'af_obligacion_id';

	/**
	 * insert recibe la informacion de un banco y la inserta en la base de datos
	 * @param  array Array array con la informacion con la cual se va a realizar la insercion en la base de datos
	 * @return integer      identificador del  registro que se inserto
	 */
	public function insert($data){
		
		$af_obligacion_af = $data['af_obligacion_af'];
		$af_obligacion_nombre = $data['af_obligacion_nombre'];
		$af_obligacion_apellidos = $data['af_obligacion_apellidos'];
		$af_obligacion_valor = $data['af_obligacion_valor'];
		$af_obligacion_fecha = $data['af_obligacion_fecha'];
		
		$query = "INSERT INTO afiliacion_obligacion (af_obligacion_af, af_obligacion_nombre, af_obligacion_apellidos, af_obligacion_valor, af_obligacion_fecha) VALUES ('$af_obligacion_af', '$af_obligacion_nombre', '$af_obligacion_apellidos', '$af_obligacion_valor', '$af_obligacion_fecha')";
		$res = $this->_conn->query($query);
        return mysqli_insert_id($this->_conn->getConnection());

	}

	/**
	 * update Recibe la informacion de un banco  y actualiza la informacion en la base de datos
	 * @param  array Array Array con la informacion con la cual se va a realizar la actualizacion en la base de datos
	 * @param  integer    identificador al cual se le va a realizar la actualizacion
	 * @return void
	 */
	public function update($data,$id){
		
		$af_obligacion_af = $data['af_obligacion_af'];
		$af_obligacion_nombre = $data['af_obligacion_nombre'];
		$af_obligacion_apellidos = $data['af_obligacion_apellidos'];
		$af_obligacion_valor = $data['af_obligacion_valor'];
		$af_obligacion_fecha = $data['af_obligacion_fecha'];

		$query = "UPDATE afiliacion_obligacion SET  af_obligacion_af = '$af_obligacion_af', af_obligacion_nombre = '$af_obligacion_nombre', af_obligacion_apellidos = '$af_obligacion_apellidos', af_obligacion_valor = '$af_obligacion_valor', af_obligacion_fecha = '$af_obligacion_fecha' WHERE af_obligacion_id = '".$id."'";
		$res = $this->_conn->query($query);
	}
}
<?php 
/**
* clase que genera la insercion y edicion  de afiliacion beneficiarios en la base de datos
*/
class Administracion_Model_DbTable_Afiliacionbeneficiario extends Db_Table
{
	/**
	 * [ nombre de la tabla actual]
	 * @var string
	 */
	protected $_name = 'afiliacion_beneficiario';

	/**
	 * [ identificador de la tabla actual en la base de datos]
	 * @var string
	 */
	protected $_id = 'id';

	/**
	 * insert recibe la informacion de un afiliacion beneficiario y la inserta en la base de datos
	 * @param  array Array array con la informacion con la cual se va a realizar la insercion en la base de datos
	 * @return integer      identificador del  registro que se inserto
	 */
	public function insert($data){
		$afiliacion = $data['afiliacion'];
		$nombres_beneficiario = $data['nombres_beneficiario'];
		$documento_beneficiario = $data['documento_beneficiario'];
		$tipo_identificacion_beneficiario = $data['tipo_identificacion_beneficiario'];
		$parentesco_beneficiario = $data['parentesco_beneficiario'];
		$devolucion_beneficiario = $data['devolucion_beneficiario'];
		$query = "INSERT INTO afiliacion_beneficiario( afiliacion, nombres_beneficiario, documento_beneficiario, tipo_identificacion_beneficiario, parentesco_beneficiario, devolucion_beneficiario) VALUES ( '$afiliacion', '$nombres_beneficiario', '$documento_beneficiario', '$tipo_identificacion_beneficiario', '$parentesco_beneficiario', '$devolucion_beneficiario')";
		$res = $this->_conn->query($query);
        return mysqli_insert_id($this->_conn->getConnection());
	}

	/**
	 * update Recibe la informacion de un afiliacion beneficiario  y actualiza la informacion en la base de datos
	 * @param  array Array Array con la informacion con la cual se va a realizar la actualizacion en la base de datos
	 * @param  integer    identificador al cual se le va a realizar la actualizacion
	 * @return void
	 */
	public function update($data,$id){
		
		$afiliacion = $data['afiliacion'];
		$nombres_beneficiario = $data['nombres_beneficiario'];
		$documento_beneficiario = $data['documento_beneficiario'];
		$tipo_identificacion_beneficiario = $data['tipo_identificacion_beneficiario'];
		$parentesco_beneficiario = $data['parentesco_beneficiario'];
		$devolucion_beneficiario = $data['devolucion_beneficiario'];
		$query = "UPDATE afiliacion_beneficiario SET  afiliacion = '$afiliacion', nombres_beneficiario = '$nombres_beneficiario', documento_beneficiario = '$documento_beneficiario', tipo_identificacion_beneficiario = '$tipo_identificacion_beneficiario', parentesco_beneficiario = '$parentesco_beneficiario', devolucion_beneficiario = '$devolucion_beneficiario' WHERE id = '".$id."'";
		$res = $this->_conn->query($query);
	}
}
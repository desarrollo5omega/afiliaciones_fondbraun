<?php 
/**
* clase que genera la insercion y edicion  de Persona relacionada en la base de datos
*/
class Administracion_Model_DbTable_Personasrelacionadas extends Db_Table
{
	/**
	 * [ nombre de la tabla actual]
	 * @var string
	 */
	protected $_name = 'afiliacion_personasrelacionadas';

	/**
	 * [ identificador de la tabla actual en la base de datos]
	 * @var string
	 */
	protected $_id = 'id';

	/**
	 * insert recibe la informacion de un Persona relacionada y la inserta en la base de datos
	 * @param  array Array array con la informacion con la cual se va a realizar la insercion en la base de datos
	 * @return integer      identificador del  registro que se inserto
	 */
	public function insert($data){
		$afiliacion = $data['afiliacion'];
		$nombres_personasr = $data['nombres_personasr'];
		$documentos_personasr = $data['documentos_personasr'];
		$parentesco_personasr = $data['parentesco_personasr'];
		$telefono_personar = $data['telefono_personar'];
		$celular_personar = $data['celular_personar'];
		$query = "INSERT INTO afiliacion_personasrelacionadas( afiliacion, nombres_personasr, documentos_personasr, parentesco_personasr, telefono_personar, celular_personar) VALUES ( '$afiliacion', '$nombres_personasr', '$documentos_personasr', '$parentesco_personasr', '$telefono_personar', '$celular_personar')";
		$res = $this->_conn->query($query);
        return mysqli_insert_id($this->_conn->getConnection());
	}

	/**
	 * update Recibe la informacion de un Persona relacionada  y actualiza la informacion en la base de datos
	 * @param  array Array Array con la informacion con la cual se va a realizar la actualizacion en la base de datos
	 * @param  integer    identificador al cual se le va a realizar la actualizacion
	 * @return void
	 */
	public function update($data,$id){
		
		$afiliacion = $data['afiliacion'];
		$nombres_personasr = $data['nombres_personasr'];
		$documentos_personasr = $data['documentos_personasr'];
		$parentesco_personasr = $data['parentesco_personasr'];
		$telefono_personar = $data['telefono_personar'];
		$celular_personar = $data['celular_personar'];
		$query = "UPDATE afiliacion_personasrelacionadas SET  afiliacion = '$afiliacion', nombres_personasr = '$nombres_personasr', documentos_personasr = '$documentos_personasr', parentesco_personasr = '$parentesco_personasr', telefono_personar = '$telefono_personar', celular_personar = '$celular_personar' WHERE id = '".$id."'";
		$res = $this->_conn->query($query);
	}
}
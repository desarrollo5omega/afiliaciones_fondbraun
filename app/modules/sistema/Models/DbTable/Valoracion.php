<?php 

/**
* 
*/
class Sistema_Model_DbTable_Valoracion extends Db_Table{
	protected $_name = 'valoracion';
	protected $_id = 'valoracion_id';

	public function insert($usuario, $valoracion){
		$fecha = date('Y-m-d');
		$query = "INSERT INTO valoracion(valoracion_usuario, valoracion_puntuacion, valoracion_fecha) VALUES ('$usuario', '$valoracion', '$fecha')";
		$res = $this->_conn->query($query);
        return mysqli_insert_id($this->_conn->getConnection());
	}
	public function insertvaloracion($arrayusuarios){
		$usuario = $arrayusuarios['usuarioid'];
		$fecha = $arrayusuarios['fecha'];
		$valoracion = $arrayusuarios['valoracion'];
		$query = "INSERT INTO valoracion(valoracion_usuario, valoracion_puntuacion, valoracion_fecha) VALUES ('$usuario', '$valoracion', '$fecha')";
		$res = $this->_conn->query($query);
        return mysqli_insert_id($this->_conn->getConnection());
	}

	public function deletevaloracion(){
		$query = "DELETE FROM `valoracion` WHERE valoracion_usuario = 1";
		$res = $this->_conn->query($query);
        return mysqli_insert_id($this->_conn->getConnection());
	}
}
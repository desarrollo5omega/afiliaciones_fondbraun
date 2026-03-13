<?php 
/**
* clase que genera la insercion y edicion  de noticias en la base de datos
*/
class Administracion_Model_DbTable_Noticias extends Db_Table
{
	/**
	 * [ nombre de la tabla actual]
	 * @var string
	 */
	protected $_name = 'noticias';

	/**
	 * [ identificador de la tabla actual en la base de datos]
	 * @var string
	 */
	protected $_id = 'id';

	/**
	 * insert recibe la informacion de un noticia y la inserta en la base de datos
	 * @param  array Array array con la informacion con la cual se va a realizar la insercion en la base de datos
	 * @return integer      identificador del  registro que se inserto
	 */
	public function insert($data){
		$titulo = $data['titulo'];
		$introduccion = $data['introduccion'];
		$descripcion = $data['descripcion'];
		$imagen = $data['imagen'];
		$fecha = $data['fecha'];
		$importante = $data['importante'];
		$estado = $data['estado'];
		$query = "INSERT INTO noticias( titulo, introduccion, descripcion, imagen, fecha, importante, estado) VALUES ( '$titulo', '$introduccion', '$descripcion', '$imagen', '$fecha', '$importante', '$estado')";
		$res = $this->_conn->query($query);
        return mysqli_insert_id($this->_conn->getConnection());
	}

	/**
	 * update Recibe la informacion de un noticia  y actualiza la informacion en la base de datos
	 * @param  array Array Array con la informacion con la cual se va a realizar la actualizacion en la base de datos
	 * @param  integer    identificador al cual se le va a realizar la actualizacion
	 * @return void
	 */
	public function update($data,$id){
		
		$titulo = $data['titulo'];
		$introduccion = $data['introduccion'];
		$descripcion = $data['descripcion'];
		$imagen = $data['imagen'];
		$fecha = $data['fecha'];
		$importante = $data['importante'];
		$estado = $data['estado'];
		$query = "UPDATE noticias SET  titulo = '$titulo', introduccion = '$introduccion', descripcion = '$descripcion', imagen = '$imagen', fecha = '$fecha', importante = '$importante', estado = '$estado' WHERE id = '".$id."'";
		$res = $this->_conn->query($query);
	}
}
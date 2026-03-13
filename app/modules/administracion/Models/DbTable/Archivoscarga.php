<?php
/**
 * clase que genera la insercion y edicion  de archivoscarga en la base de datos
 */
class Administracion_Model_DbTable_Archivoscarga extends Db_Table
{
	/**
	 * [ nombre de la tabla actual]
	 * @var string
	 */
	protected $_name = 'archivos_carga';

	/**
	 * [ identificador de la tabla actual en la base de datos]
	 * @var string
	 */
	protected $_id = 'id';

	/**
	 * insert recibe la informacion de un archivoscarga y la inserta en la base de datos
	 * @param  array Array array con la informacion con la cual se va a realizar la insercion en la base de datos
	 * @return integer      identificador del  registro que se inserto
	 */
	public function insert($data)
	{
		$tipo_archivo = $data['tipo_archivo'];
		$periodo_tipo = $data['periodo_tipo'];
		$mes_periodo = $data['mes_periodo'];
		$fecha_carga = $data['fecha_carga'];
		$nombre_archivo = $data['nombre_archivo'];
		$usuario_id = $data['usuario_id'];
		$registros_procesados = $data['registros_procesados'];
		$estado = $data['estado'];
		$query = "INSERT INTO archivos_carga( tipo_archivo, periodo_tipo, mes_periodo, fecha_carga, nombre_archivo, usuario_id, registros_procesados, estado) VALUES ( '$tipo_archivo', '$periodo_tipo', '$mes_periodo', '$fecha_carga', '$nombre_archivo', '$usuario_id', '$registros_procesados', '$estado')";
		$res = $this->_conn->query($query);
		return mysqli_insert_id($this->_conn->getConnection());
	}

	/**
	 * update Recibe la informacion de un archivoscarga  y actualiza la informacion en la base de datos
	 * @param  array Array Array con la informacion con la cual se va a realizar la actualizacion en la base de datos
	 * @param  integer    identificador al cual se le va a realizar la actualizacion
	 * @return void
	 */
	public function update($data, $id)
	{

		$tipo_archivo = $data['tipo_archivo'];
		$periodo_tipo = $data['periodo_tipo'];
		$mes_periodo = $data['mes_periodo'];
		$fecha_carga = $data['fecha_carga'];
		$nombre_archivo = $data['nombre_archivo'];
		$usuario_id = $data['usuario_id'];
		$registros_procesados = $data['registros_procesados'];
		$estado = $data['estado'];
		$query = "UPDATE archivos_carga SET  tipo_archivo = '$tipo_archivo', periodo_tipo = '$periodo_tipo', mes_periodo = '$mes_periodo', fecha_carga = '$fecha_carga', nombre_archivo = '$nombre_archivo', usuario_id = '$usuario_id', registros_procesados = '$registros_procesados', estado = '$estado' WHERE id = '" . $id . "'";
		$res = $this->_conn->query($query);
	}

	public function getUltimaCarga($tipo, $periodoTipo)
	{
		$query = "SELECT * FROM {$this->_name} 
              WHERE tipo_archivo = '$tipo' AND periodo_tipo = '$periodoTipo' 
              ORDER BY fecha_carga DESC LIMIT 1";
		$res = $this->_conn->query($query)->fetchAsObject();
		return $res;
	}

	public function getCargasPorMes($mes)
	{
		$query = "SELECT * FROM {$this->_name} 
              WHERE mes_periodo = '$mes' 
              ORDER BY fecha_carga DESC";
		$res = $this->_conn->query($query)->fetchAsObject();
		return $res;
	}

	public function registrarCarga($tipo, $periodoTipo, $mes, $nombreArchivo, $registrosProcesados = 0)
	{
		$data = array(
			'tipo_archivo' => $tipo,
			'periodo_tipo' => $periodoTipo,
			'mes_periodo' => $mes,
			'fecha_carga' => date('Y-m-d H:i:s'),
			'nombre_archivo' => $nombreArchivo,
			'usuario_id' => Session::getInstance()->get('kt_login_id'),
			'registros_procesados' => $registrosProcesados,
			'estado' => 'completado'
		);
		return $this->insert($data);
	}

}
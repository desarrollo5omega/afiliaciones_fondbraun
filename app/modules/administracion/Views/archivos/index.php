<h1 class="titulo-principal"><i class="fas fa-cogs"></i> <?php echo $this->titlesection; ?></h1>
<div class="container-fluid">
	<form action="<?php echo $this->route; ?>" method="post">
        <div class="content-dashboard">
            <div class="row">
				<div class="col-3">
		            <label>archivo</label>
		            <label class="input-group">
							<div class="input-group-prepend">
								<span class="input-group-text input-icono fondo-cafe " ><i class="fas fa-pencil-alt"></i></span>
							</div>
		            <input type="text" class="form-control" name="archivo" value="<?php echo $this->getObjectVariable($this->filters, 'archivo') ?>"></input>
		            </label>
		        </div>
                <div class="col-3">
                    <label>&nbsp;</label>
                    <button type="submit" class="btn btn-block btn-azul"> <i class="fas fa-filter"></i> Filtrar</button>
                </div>
                <div class="col-3">
                    <label>&nbsp;</label>
                    <a class="btn btn-block btn-azul-claro " href="<?php echo $this->route; ?>?cleanfilter=1" > <i class="fas fa-eraser"></i> Limpiar Filtro</a>
                </div>
            </div>
        </div>
    </form>
    <div align="center">
		<ul class="pagination justify-content-center">
	    <?php
	    	$url = $this->route;
	        if ($this->totalpages > 1) {
	            if ($this->page != 1)
	                echo '<li class="page-item" ><a class="page-link"  href="'.$url.'?page='.($this->page-1).'"> &laquo; Anterior </a></li>';
	            for ($i=1;$i<=$this->totalpages;$i++) {
	                if ($this->page == $i)
	                    echo '<li class="active page-item"><a class="page-link">'.$this->page.'</a></li>';
	                else
	                    echo '<li class="page-item"><a class="page-link" href="'.$url.'?page='.$i.'">'.$i.'</a></li>  ';
	            }
	            if ($this->page != $this->totalpages)
	                echo '<li class="page-item"><a class="page-link" href="'.$url.'?page='.($this->page+1).'">Siguiente &raquo;</a></li>';
	        }
	  	?>
	  	</ul>
	</div>
	<div class="content-dashboard">
	    <div class="franja-paginas">
		    <div class="row">
		    	<div class="col-5">
		    		<div class="titulo-registro">Se encontraron <?php echo $this->register_number; ?> Registros</div>
		    	</div>
		    	<div class="col-3 text-right">
		    		<div class="texto-paginas">Registros por pagina:</div>
		    	</div>
		    	<div class="col-1">
		    		<select class="form-control form-control-sm selectpagination">
		    			<option value="20" <?php if($this->pages == 20){ echo 'selected'; } ?>>20</option>
		    			<option value="30" <?php if($this->pages == 30){ echo 'selected'; } ?>>30</option>
		    			<option value="50" <?php if($this->pages == 50){ echo 'selected'; } ?>>50</option>
		    			<option value="100" <?php if($this->pages == 100){ echo 'selected'; } ?>>100</option>
		    		</select>
		    	</div>
		    	<div class="col-3">
		    		<!--<div class="text-right"><a class="btn btn-sm btn-success" href="<?php echo $this->route."\manage"; ?>"> <i class="fas fa-plus-square"></i> Crear Nuevo</a></div>-->
		    	</div>
		    </div>
	    </div>
         <div class="row mt-4 ml-3">
			<div class="col-12 col-md-4">
				<label for="">Mes del estado de cuenta</label>
				<input type="month" class="form-control" name="info_pagina_mes" id="info_pagina_mes" value="<?php echo $this->mes_estado_cuenta ?>"></input>

				<!-- <select class="form-control" name="info_pagina_mes" id="info_pagina_mes">
					<option value="">Seleccione</option>
					<?php foreach ($this->meses as $key => $value) { ?>
						<option <?php if ($this->mes_estado_cuenta == $key) {
									echo "selected";
								} ?> value="<?php echo $key; ?>"> <?= $value; ?></option>
					<?php } ?>
				</select> -->
			</div>
		</div>
		<div class="content-table">
    
		<table class=" table table-striped  table-hover table-administrator text-left">
			<thead>
				<tr>
					<td>archivo</td>
					<td width="200"></td>
          <td>Fecha último cargue</td>
          <td>Mes que se cargó</td>
				</tr>
			</thead>
			<tbody>
				
				<tr>
					<td>Informacion Basica</td>
					<td><div class="text-right mr-2"><a class="btn btn-sm btn-warning text-white btn-modal" >  <i class="fas fa-plus-square"></i> Cargar</a></div></td>
          <td><?php echo $this->ultimaCargaActualUsuarios->fecha_carga; ?></td>
          <td>
            <input type="month" class="form-control" name="" id="" value="<?php echo $this->ultimaCargaActualUsuarios->mes_periodo ?>" readonly></input>
          </td>
				</tr>
				<tr>
					<td>Ahorros</td>
					<td><div class="text-right mr-2"><a class="btn btn-sm btn-warning text-white btn-modalahorros" >  <i class="fas fa-plus-square"></i> Cargar</a></div></td>
          <td><?php echo $this->ultimaCargaActualAhorros->fecha_carga; ?></td>
          <td>
            <input type="month" class="form-control" name="" id="" value="<?php echo $this->ultimaCargaActualAhorros->mes_periodo ?>" readonly></input>
          </td>
				</tr>
				<tr>
					<td>Aportes</td>
					<td><div class="text-right mr-2"><a class="btn btn-sm btn-warning text-white btn-modalaportes" >  <i class="fas fa-plus-square"></i> Cargar</a></div></td>
          <td><?php echo $this->ultimaCargaActualAportes->fecha_carga; ?></td>
          <td>
            <input type="month" class="form-control" name="" id="" value="<?php echo $this->ultimaCargaActualAportes->mes_periodo ?>" readonly></input>
          </td>
				</tr>
				<tr>
					<td>Cartera</td>
					<td><div class="text-right mr-2"><a class="btn btn-sm btn-warning text-white btn-modalcartera" >  <i class="fas fa-plus-square"></i> Cargar</a></div></td>
          <td><?php echo $this->ultimaCargaActualCartera->fecha_carga; ?></td>
          <td>
            <input type="month" class="form-control" name="" id="" value="<?php echo $this->ultimaCargaActualCartera->mes_periodo ?>" readonly></input>
          </td>
				</tr>
				<tr>
					<td>Servicios</td>
					<td><div class="text-right mr-2"><a class="btn btn-sm btn-warning text-white btn-modalservicios" >  <i class="fas fa-plus-square"></i> Cargar</a></div></td>
          <td><?php echo $this->ultimaCargaActualServicios->fecha_carga; ?></td> 
          <td> <input type="month" class="form-control" name="" id="" value="<?php echo $this->ultimaCargaActualServicios->mes_periodo ?>" readonly></input>   </td>
				</tr>
			</tbody>
		</table>
	</div>
	<input type="hidden" id="csrf" value="<?php echo $this->csrf ?>"><input type="hidden" id="page-route" value="<?php echo $this->route; ?>/changepage">
	</div>
	 <div align="center">
		<ul class="pagination justify-content-center">
	    <?php
	    	$url = $this->route;
	        if ($this->totalpages > 1) {
	            if ($this->page != 1)
	                echo '<li class="page-item"><a class="page-link" href="'.$url.'?page='.($this->page-1).'"> &laquo; Anterior </a></li>';
	            for ($i=1;$i<=$this->totalpages;$i++) {
	                if ($this->page == $i)
	                    echo '<li class="active page-item"><a class="page-link">'.$this->page.'</a></li>';
	                else
	                    echo '<li class="page-item"><a class="page-link" href="'.$url.'?page='.$i.'">'.$i.'</a></li>  ';
	            }
	            if ($this->page != $this->totalpages)
	                echo '<li class="page-item"><a class="page-link" href="'.$url.'?page='.($this->page+1).'">Siguiente &raquo;</a></li>';
	        }
	  	?>
	  	</ul>
	</div>
</div>


<div class="modal fade" id="modalCarga" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Cargar Estado Cuenta - Información Basica</h5>
        <button type="button" required class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form action="/administracion/archivos/carga" method="post" enctype="multipart/form-data" id="uploadArchive">
          <div class="custom-file">
            <input type="file" class="custom-file-input" name="upload_archive" id="upload_archive">
            <label class="custom-file-label" for="upload_certificates">Elegir archivo</label>
          </div>
          <div class="d-flex justify-content-center">
            <button type="submit" class="btn btn-warning text-white mx-auto my-3">Cargar</button>
          </div>
          <span id="showInfo" class="d-flex w-100 justify-content-center align-items-center"></span>
        </form>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="modalCargaAhorros" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Cargar Estado de Cuenta - Ahorros</h5>
        <button type="button" required class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form action="/administracion/archivos/cargaahorros" method="post" enctype="multipart/form-data" id="uploadArchiveAhorros">
          <div class="custom-file">
            <input type="file" class="custom-file-input" name="upload_archiveahorros" id="upload_archiveahorros">
            <label class="custom-file-label" for="upload_archiveahorros">Elegir archivo</label>
          </div>
          <div class="d-flex justify-content-center">
            <button type="submit" class="btn btn-warning text-white mx-auto my-3">Cargar</button>
          </div>
          <span id="showInfoAhorros" class="d-flex w-100 justify-content-center align-items-center"></span>
        </form>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="modalCargaAportes" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Cargar Estado de Cuenta - Aportes</h5>
        <button type="button" required class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form action="/administracion/archivos/cargaaportes" method="post" enctype="multipart/form-data" id="uploadArchiveAportes">
          <div class="custom-file">
            <input type="file" class="custom-file-input" name="upload_archiveaportes" id="upload_archiveaportes">
            <label class="custom-file-label" for="upload_archiveaportes">Elegir archivo</label>
          </div>
          <div class="d-flex justify-content-center">
            <button type="submit" class="btn btn-warning text-white mx-auto my-3">Cargar</button>
          </div>
          <span id="showInfoAportes" class="d-flex w-100 justify-content-center align-items-center"></span>
        </form>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="modalCargaCartera" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Cargar Estado de Cuenta - Cartera</h5>
        <button type="button" required class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form action="/administracion/archivos/cargacartera" method="post" enctype="multipart/form-data" id="uploadArchiveCartera">
          <div class="custom-file">
            <input type="file" class="custom-file-input" name="upload_archivecartera" id="upload_archivecartera">
            <label class="custom-file-label" for="upload_archivecartera">Elegir archivo</label>
          </div>
          <div class="d-flex justify-content-center">
            <button type="submit" class="btn btn-warning text-white mx-auto my-3">Cargar</button>
          </div>
          <span id="showInfoCartera" class="d-flex w-100 justify-content-center align-items-center"></span>
        </form>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="modalCargaServicios" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Cargar Estado de Cuenta - Servicios</h5>
        <button type="button" required class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form action="/administracion/archivos/cargaservicios" method="post" enctype="multipart/form-data" id="uploadArchiveServicios">
          <div class="custom-file">
            <input type="file" class="custom-file-input" name="upload_archiveservicios" id="upload_archiveservicios">
            <label class="custom-file-label" for="upload_archiveservicios">Elegir archivo</label>
          </div>
          <div class="d-flex justify-content-center">
            <button type="submit" class="btn btn-warning text-white mx-auto my-3">Cargar</button>
          </div>
          <span id="showInfoServicios" class="d-flex w-100 justify-content-center align-items-center"></span>
        </form>
      </div>
    </div>
  </div>
</div>
<h1 class="titulo-principal"><i class="fas fa-cogs"></i> <?php echo $this->titlesection; ?></h1>

<div class="container-fluid">

	<form action="<?php echo $this->route; ?>" method="post">

		<div class="content-dashboard">

			<div class="row">

				<div class="col-12 col-lg-3">

					<label>Número de afiliación</label>

					<label class="input-group">

						<div class="input-group-prepend">

							<span class="input-group-text input-icono fondo-cafe "><i class="fas fa-pencil-alt"></i></span>

						</div>

						<input type="text" class="form-control" name="afiliacion" value="<?php echo $this->getObjectVariable($this->filters, 'afiliacion') ?>"></input>

					</label>

				</div>

				<div class="col-12 col-lg-3">

					<label>Tipo de afiliación</label>

					<label class="input-group">

						<div class="input-group-prepend">

							<span class="input-group-text input-icono fondo-verde "><i class="fas fa-pencil-alt"></i></span>

						</div>

						<select class="form-control" id="tipo_solicitud" name="tipo_solicitud">

							<option value="">Seleccione...</option>

							<option value="Afiliacion" <?php if ($this->getObjectVariable($this->filters, 'tipo_solicitud') ==  "Afiliacion") {
															echo "selected";
														} ?>>Afiliacion</option>

							<option value="Actualizacion de datos" <?php if ($this->getObjectVariable($this->filters, 'tipo_solicitud') ==  "Actualizacion de datos") {
																		echo "selected";
																	} ?>>Actualizacion de datos</option>



						</select>

					</label>

				</div>
       

				<div class="col-12 col-lg-3">

					<label>Fecha de la firma</label>

					<label class="input-group">

						<div class="input-group-prepend">

							<span class="input-group-text input-icono fondo-azul "><i class="fas fa-pencil-alt"></i></span>

						</div>

						<input type="date" class="form-control" name="fecha_firma" value="<?php echo $this->getObjectVariable($this->filters, 'fecha_firma') ?>"></input>

					</label>

				</div>

				<div class="col-12 col-lg-3">

					<label>ip</label>

					<label class="input-group">

						<div class="input-group-prepend">

							<span class="input-group-text input-icono fondo-rojo-claro "><i class="fas fa-pencil-alt"></i></span>

						</div>

						<input type="text" class="form-control" name="ip" value="<?php echo $this->getObjectVariable($this->filters, 'ip') ?>"></input>

					</label>

				</div>

			<div class="col-12 col-lg-3">

					<label>Firma</label>

					<label class="input-group">

						<div class="input-group-prepend">

							<span class="input-group-text input-icono fondo-azul-claro "><i class="fas fa-pencil-alt"></i></span>

						</div>

						<input type="text" class="form-control" name="firma" value="<?php echo $this->getObjectVariable($this->filters, 'firma') ?>"></input>

					</label>

				</div>

				<div class="col-4 d-none">

					<label>Estado</label>

					<label class="input-group">

						<div class="input-group-prepend">

							<span class="input-group-text input-icono fondo-azul-claro "><i class="fas fa-pencil-alt"></i></span>

						</div>

						<select class="form-control" name="estado">

							<option value="">Seleccione...</option>

							<option value="2" <?php if ($this->getObjectVariable($this->filters, 'estado') ==  "2") {
													echo "selected";
												} ?>>En revisión</option>
							<option value="1" <?php if ($this->getObjectVariable($this->filters, 'estado') ==  "1") {
													echo "selected";
												} ?>>Aprobado</option>

							<option value="4" <?php if ($this->getObjectVariable($this->filters, 'estado') ==  "4") {
													echo "selected";
												} ?>>Rechazado</option>

							<option value="0" <?php if ($this->getObjectVariable($this->filters, 'estado') ==  "0") {
													echo "selected";
												} ?>>En estudio</option>

						</select>

					</label>

				</div>
				<div class="col-12 col-lg-3">

					<label>Cedula</label>

					<label class="input-group">

						<div class="input-group-prepend">

							<span class="input-group-text input-icono fondo-azul-claro "><i class="fas fa-pencil-alt"></i></span>

						</div>

						<input type="text" class="form-control" name="cedula" value="<?php echo $this->getObjectVariable($this->filters, 'cedula') ?>"></input>


					</label>

				</div>

				<div class="col-3">

					<label>&nbsp;</label>

					<button type="submit" class="btn btn-block btn-azul"> <i class="fas fa-filter"></i> Filtrar</button>

				</div>

				<div class="col-3">

					<label>&nbsp;</label>

					<a class="btn btn-block btn-azul-claro " href="<?php echo $this->route; ?>?cleanfilter=1"> <i class="fas fa-eraser"></i> Limpiar Filtro</a>

				</div>

				<div class="col-3">

					<label>&nbsp;</label>

					

				</div>



			</div>

		</div>

	</form>
	<div align="left">
		<?php
		$estilo = " margin-top:15px;  ";

		if ($_GET['i'] == "") {
			$estilo .= "background:#7CB33E; ";
		}
		?>
		<a class="btn btn-primary px-5 mx-2" style=" <?php echo $estilo; ?>" href="/administracion/firmas">Todas</a>
		<?php foreach ($this->estados_afiliacion as $key => $value) { ?>
			<?php
			$estilo = " margin-top:15px; ";

			if ($_GET['i'] == $key && $_GET['i'] != "") {
				$estilo .= "background:#7CB33E; ";
			}
			?>
			<a class="btn btn-primary px-5 mx-2" style=" <?php echo $estilo; ?>" href="/administracion/firmas?i=<?php echo $key ?>"><?php echo $value ?></a>
		<?php } ?>

	</div>
	<div align="center">

		<ul class="pagination justify-content-center">

			<?php

			$url = $this->route;

			if ($this->totalpages > 1) {

				if ($this->page != 1)

					echo '<li class="page-item" ><a class="page-link"  href="' . $url . '?page=' . ($this->page - 1) . '"> &laquo; Anterior </a></li>';

				for ($i = 1; $i <= $this->totalpages; $i++) {

					if ($this->page == $i)

						echo '<li class="active page-item"><a class="page-link">' . $this->page . '</a></li>';

					else

						echo '<li class="page-item"><a class="page-link" href="' . $url . '?page=' . $i . '">' . $i . '</a></li>  ';
				}

				if ($this->page != $this->totalpages)

					echo '<li class="page-item"><a class="page-link" href="' . $url . '?page=' . ($this->page + 1) . '">Siguiente &raquo;</a></li>';
			}

			?>

		</ul>

	</div>

	<div class="content-dashboard">

		<div class="franja-paginas">

			<div class="row">

				<div class="col-4">

					<div class="titulo-registro">Se encontraron <?php echo $this->register_number; ?> Registros</div>

				</div>

				<div class="col-3 text-right">

					<div class="texto-paginas">Registros por pagina:</div>

				</div>

				<div class="col-1">

					<select class="form-control form-control-sm selectpagination">

						<option value="20" <?php if ($this->pages == 20) {
												echo 'selected';
											} ?>>20</option>

						<option value="30" <?php if ($this->pages == 30) {
												echo 'selected';
											} ?>>30</option>

						<option value="50" <?php if ($this->pages == 50) {
												echo 'selected';
											} ?>>50</option>

						<option value="100" <?php if ($this->pages == 100) {
												echo 'selected';
											} ?>>100</option>

					</select>

				</div>
				<div class="col-4 d-flex justify-content-end">
					<div class="text-right mr-4"><a class="btn btn-sm btn-success" href="<?php echo $this->route . "\manage"; ?>"> <i class="fas fa-plus-square"></i> Crear Nuevo</a></div>
               	<div class="text-right mr-4">
               <a href="/administracion/firmas/exportar?excel=1" class="btn btn-block btn-rosado btn-sm "> <i class="fas fa-file-excel"></i> Exportar Excel</a>
               </div>
				</div>
			</div>
		</div>
		<div class="content-table">
			<table class=" table table-striped  table-hover table-administrator text-left">
				<thead>
					<tr>
						<td>afiliacion</td>
						<td>fecha firma</td>
						<td>ip</td>
						<td>firma</td>
						<td>Tipo</td>
						<td>Estado</td>
						<td width="270"></td>
					</tr>
				</thead>
				<tbody>
					<?php foreach ($this->lists as $content) { ?>

						<?php $id =  $content->id; ?>

						<tr>
							<td><?= $content->afiliacion; ?></td>
							<td><?= $content->fecha_firma; ?></td>
							<td><?= $content->ip; ?></td>
							<td><?= $content->firma; ?></td>
							<td><?= $content->af_tipo_solicitud; ?></td>
							<td><?php echo $this->estados_afiliacion[$content->af_estado]; ?></td>
							<td class="text-right">
								<div>
									<a class="btn btn-azul btn-sm d-none" href="<?php echo $this->route; ?>/manage2?id=<?= $content->afiliacion ?>" data-toggle="tooltip" data-placement="top" title="Editar"><i class="fas fa-pen-alt"></i></a>      
                                                
									<a class="btn btn-azul btn-sm" href="<?php echo $this->route; ?>/manage?id=<?= $content->afiliacion ?>" data-toggle="tooltip" data-placement="top" title="Ver"><i class="fas fa-eye"></i></a>
								
                     
                     
                     
                 <?php if($this->getObjectVariable($this->filters, 'tipo_solicitud')!=='Actualizacion de datos'){?>
                
                	<a class="btn <?php if ($content->af_estado >= 1) {
														echo " btn-verde ";
													} else {
														echo " btn-morado ";
													} ?>btn-sm" href="<?php echo $this->route; ?>/enviaragerencia/?id=<?= $content->afiliacion ?>&csrf=<?= $this->csrf; ?>" data-toggle="tooltip" data-placement="top" title="Enviar a Gerencia"><i class="fas fa-user-friends"></i></a>
									<!-- <a class="btn btn-success btn-sm" href="<?php echo $this->route; ?>/enviarageneral/?id=<?= $id ?>" data-toggle="tooltip" data-placement="top" title="Enviar a Asesor"><i class="fas fa-users"></i></a> -->
									<!-- <a class="btn btn-primary btn-sm" href="<?php echo $this->route; ?>/enviaragerencia/?id=<?= $id ?>" data-toggle="tooltip" data-placement="top" title="Enviar a gerencia"><i class="fas fa-users"></i></a> -->
									<a class="btn <?php if ($content->af_estado >= 2) {
														echo "btn-verde";
													} else {
														echo "btn-cafe";
													} ?> btn-sm" href="<?php echo $this->route; ?>/enviarageneral3/?id=<?= $content->afiliacion ?>" data-toggle="tooltip" data-placement="top" title="Enviar a asistencia"><i class="fas fa-people-arrows"></i></a>
									<a class="btn <?php if ($content->af_estado >= 3) {
														echo "btn-verde";
													} else {
														echo "btn-warning";
													} ?> btn-sm" href="<?php echo $this->route; ?>/enviarageneral2/?id=<?= $content->afiliacion ?>" data-toggle="tooltip" data-placement="top" title="Enviar a presidencia"><i class="fas fa-user-tie"></i></a>


                      <?php }?>




									<?php if ($_SESSION["kt_login_level"] == 1) { ?><span data-toggle="tooltip" data-placement="top" title="Eliminar"><a class="btn btn-rojo btn-sm" data-toggle="modal" data-target="#modal<?= $id ?>"><i class="fas fa-trash-alt"></i></a></span><?php } ?>
									<!--<span data-toggle="tooltip" data-placement="top" title="Eliminar"><a class="btn btn-rojo btn-sm" data-toggle="modal" data-target="#modal<?= $id ?>"  ><i class="fas fa-trash-alt" ></i></a></span>-->
								</div>

								<!-- Modal -->

								<div class="modal fade text-left" id="modal<?= $id ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">

									<div class="modal-dialog" role="document">

										<div class="modal-content">

											<div class="modal-header">

												<h4 class="modal-title" id="myModalLabel">Eliminar Registro</h4>

												<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>

											</div>

											<div class="modal-body">

												<div class="">¿Esta seguro de eliminar este registro?</div>

											</div>

											<div class="modal-footer">

												<button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>

												<a class="btn btn-danger" href="<?php echo $this->route; ?>/delete?id=<?= $id ?>&csrf=<?= $this->csrf; ?><?php echo ''; ?>">Eliminar</a>

											</div>

										</div>

									</div>

								</div>

							</td>

						</tr>

					<?php } ?>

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

					echo '<li class="page-item"><a class="page-link" href="' . $url . '?page=' . ($this->page - 1) . '"> &laquo; Anterior </a></li>';

				for ($i = 1; $i <= $this->totalpages; $i++) {

					if ($this->page == $i)

						echo '<li class="active page-item"><a class="page-link">' . $this->page . '</a></li>';

					else

						echo '<li class="page-item"><a class="page-link" href="' . $url . '?page=' . $i . '">' . $i . '</a></li>  ';
				}

				if ($this->page != $this->totalpages)

					echo '<li class="page-item"><a class="page-link" href="' . $url . '?page=' . ($this->page + 1) . '">Siguiente &raquo;</a></li>';
			}

			?>

		</ul>

	</div>

</div>
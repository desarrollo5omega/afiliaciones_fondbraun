<h1 class="titulo-principal"><i class="fas fa-cogs"></i> <?php echo $this->titlesection; ?></h1>
<div class="container-fluid">
	<form class="text-left" enctype="multipart/form-data" method="post" action="<?php echo $this->routeform;?>" data-toggle="validator">
		<div class="content-dashboard">
			<input type="hidden" name="csrf" id="csrf" value="<?php echo $this->csrf ?>">
			<input type="hidden" name="csrf_section" id="csrf_section" value="<?php echo $this->csrf_section ?>">
			<?php if ($this->content->estadocuenta_informacionbasica_cedula) { ?>
				<input type="hidden" name="id" id="id" value="<?= $this->content->estadocuenta_informacionbasica_cedula; ?>" />
			<?php }?>
			<div class="row">
				<div class="col-12 form-group">
					<label for="estadocuenta_informacionbasica_nombre"  class="control-label">estadocuenta_informacionbasica_nombre</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-azul-claro " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->estadocuenta_informacionbasica_nombre; ?>" name="estadocuenta_informacionbasica_nombre" id="estadocuenta_informacionbasica_nombre" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="estadocuenta_informacionbasica_empresa"  class="control-label">estadocuenta_informacionbasica_empresa</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-verde-claro " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->estadocuenta_informacionbasica_empresa; ?>" name="estadocuenta_informacionbasica_empresa" id="estadocuenta_informacionbasica_empresa" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="estadocuenta_informacionbasica_cencos"  class="control-label">estadocuenta_informacionbasica_cencos</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-azul " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->estadocuenta_informacionbasica_cencos; ?>" name="estadocuenta_informacionbasica_cencos" id="estadocuenta_informacionbasica_cencos" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="estadocuenta_informacionbasica_codigo"  class="control-label">estadocuenta_informacionbasica_codigo</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-cafe " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->estadocuenta_informacionbasica_codigo; ?>" name="estadocuenta_informacionbasica_codigo" id="estadocuenta_informacionbasica_codigo" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="estadocuenta_informacionbasica_fafiliacion"  class="control-label">estadocuenta_informacionbasica_fafiliacion</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-morado " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->estadocuenta_informacionbasica_fafiliacion; ?>" name="estadocuenta_informacionbasica_fafiliacion" id="estadocuenta_informacionbasica_fafiliacion" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="estadocuenta_informacionbasica_fingreso"  class="control-label">estadocuenta_informacionbasica_fingreso</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-verde " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->estadocuenta_informacionbasica_fingreso; ?>" name="estadocuenta_informacionbasica_fingreso" id="estadocuenta_informacionbasica_fingreso" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="estadocuenta_informacionbasica_fsaldo"  class="control-label">estadocuenta_informacionbasica_fsaldo</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-rosado " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->estadocuenta_informacionbasica_fsaldo; ?>" name="estadocuenta_informacionbasica_fsaldo" id="estadocuenta_informacionbasica_fsaldo" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="estadocuenta_informacionbasica_ahorrop"  class="control-label">estadocuenta_informacionbasica_ahorrop</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-rojo-claro " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->estadocuenta_informacionbasica_ahorrop; ?>" name="estadocuenta_informacionbasica_ahorrop" id="estadocuenta_informacionbasica_ahorrop" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="estadocuenta_informacionbasica_ahorrov"  class="control-label">estadocuenta_informacionbasica_ahorrov</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-rosado " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->estadocuenta_informacionbasica_ahorrov; ?>" name="estadocuenta_informacionbasica_ahorrov" id="estadocuenta_informacionbasica_ahorrov" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="estadocuenta_informacionbasica_aportes"  class="control-label">estadocuenta_informacionbasica_aportes</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-verde " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->estadocuenta_informacionbasica_aportes; ?>" name="estadocuenta_informacionbasica_aportes" id="estadocuenta_informacionbasica_aportes" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="estadocuenta_informacionbasica_saldos"  class="control-label">estadocuenta_informacionbasica_saldos</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-azul " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->estadocuenta_informacionbasica_saldos; ?>" name="estadocuenta_informacionbasica_saldos" id="estadocuenta_informacionbasica_saldos" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="estadocuenta_informacionbasica_cuota"  class="control-label">estadocuenta_informacionbasica_cuota</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-morado " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->estadocuenta_informacionbasica_cuota; ?>" name="estadocuenta_informacionbasica_cuota" id="estadocuenta_informacionbasica_cuota" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="estadocuenta_informacionbasica_mora"  class="control-label">estadocuenta_informacionbasica_mora</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-rojo-claro " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->estadocuenta_informacionbasica_mora; ?>" name="estadocuenta_informacionbasica_mora" id="estadocuenta_informacionbasica_mora" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
			</div>
		</div>
		<div class="botones-acciones">
			<button class="btn btn-guardar" type="submit">Guardar</button>
			<a href="<?php echo $this->route; ?>" class="btn btn-cancelar">Cancelar</a>
		</div>
	</form>
</div>
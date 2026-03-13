<h1 class="titulo-principal"><i class="fas fa-cogs"></i> <?php echo $this->titlesection; ?></h1>
<div class="container-fluid">
	<form class="text-left" enctype="multipart/form-data" method="post" action="<?php echo $this->routeform;?>" data-toggle="validator">
		<div class="content-dashboard">
			<input type="hidden" name="csrf" id="csrf" value="<?php echo $this->csrf ?>">
			<input type="hidden" name="csrf_section" id="csrf_section" value="<?php echo $this->csrf_section ?>">
			<?php if ($this->content->elopement_id) { ?>
				<input type="hidden" name="id" id="id" value="<?= $this->content->elopement_id; ?>" />
			<?php }?>
			<div class="row">
				<div class="col-12 form-group">
					<label for="elopement_resident"  class="control-label">elopement_resident</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-verde " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->elopement_resident; ?>" name="elopement_resident" id="elopement_resident" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="elopement_date_admission"  class="control-label">elopement_date_admission</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-morado " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->elopement_date_admission; ?>" name="elopement_date_admission" id="elopement_date_admission" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
		<div class="col-12 form-group">
			<label   class="control-label">elopement_anger</label>
				<input type="checkbox" name="elopement_anger" value="1" class="form-control switch-form " <?php if ($this->getObjectVariable($this->content, 'elopement_anger') == 1) { echo "checked";} ?>   ></input>
				<div class="help-block with-errors"></div>
		</div>
		<div class="col-12 form-group">
			<label   class="control-label">elopement_combativeness</label>
				<input type="checkbox" name="elopement_combativeness" value="1" class="form-control switch-form " <?php if ($this->getObjectVariable($this->content, 'elopement_combativeness') == 1) { echo "checked";} ?>   ></input>
				<div class="help-block with-errors"></div>
		</div>
		<div class="col-12 form-group">
			<label   class="control-label">elopement_verbally</label>
				<input type="checkbox" name="elopement_verbally" value="1" class="form-control switch-form " <?php if ($this->getObjectVariable($this->content, 'elopement_verbally') == 1) { echo "checked";} ?>   ></input>
				<div class="help-block with-errors"></div>
		</div>
		<div class="col-12 form-group">
			<label   class="control-label">elopement_unsuccess</label>
				<input type="checkbox" name="elopement_unsuccess" value="1" class="form-control switch-form " <?php if ($this->getObjectVariable($this->content, 'elopement_unsuccess') == 1) { echo "checked";} ?>   ></input>
				<div class="help-block with-errors"></div>
		</div>
		<div class="col-12 form-group">
			<label   class="control-label">elopement_success</label>
				<input type="checkbox" name="elopement_success" value="1" class="form-control switch-form " <?php if ($this->getObjectVariable($this->content, 'elopement_success') == 1) { echo "checked";} ?>   ></input>
				<div class="help-block with-errors"></div>
		</div>
				<div class="col-12 form-group">
					<label for="elopement_date_location"  class="control-label">elopement_date_location</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-rojo-claro " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->elopement_date_location; ?>" name="elopement_date_location" id="elopement_date_location" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
		<div class="col-12 form-group">
			<label   class="control-label">elopement_repeated</label>
				<input type="checkbox" name="elopement_repeated" value="1" class="form-control switch-form " <?php if ($this->getObjectVariable($this->content, 'elopement_repeated') == 1) { echo "checked";} ?>   ></input>
				<div class="help-block with-errors"></div>
		</div>
		<div class="col-12 form-group">
			<label   class="control-label">elopement_constant</label>
				<input type="checkbox" name="elopement_constant" value="1" class="form-control switch-form " <?php if ($this->getObjectVariable($this->content, 'elopement_constant') == 1) { echo "checked";} ?>   ></input>
				<div class="help-block with-errors"></div>
		</div>
		<div class="col-12 form-group">
			<label   class="control-label">elopement_wendering</label>
				<input type="checkbox" name="elopement_wendering" value="1" class="form-control switch-form " <?php if ($this->getObjectVariable($this->content, 'elopement_wendering') == 1) { echo "checked";} ?>   ></input>
				<div class="help-block with-errors"></div>
		</div>
		<div class="col-12 form-group">
			<label   class="control-label">elopement_enviroment</label>
				<input type="checkbox" name="elopement_enviroment" value="1" class="form-control switch-form " <?php if ($this->getObjectVariable($this->content, 'elopement_enviroment') == 1) { echo "checked";} ?>   ></input>
				<div class="help-block with-errors"></div>
		</div>
		<div class="col-12 form-group">
			<label   class="control-label">elopement_recreation</label>
				<input type="checkbox" name="elopement_recreation" value="1" class="form-control switch-form " <?php if ($this->getObjectVariable($this->content, 'elopement_recreation') == 1) { echo "checked";} ?>   ></input>
				<div class="help-block with-errors"></div>
		</div>
		<div class="col-12 form-group">
			<label   class="control-label">elopement_personalized</label>
				<input type="checkbox" name="elopement_personalized" value="1" class="form-control switch-form " <?php if ($this->getObjectVariable($this->content, 'elopement_personalized') == 1) { echo "checked";} ?>   ></input>
				<div class="help-block with-errors"></div>
		</div>
		<div class="col-12 form-group">
			<label   class="control-label">elopement_staff</label>
				<input type="checkbox" name="elopement_staff" value="1" class="form-control switch-form " <?php if ($this->getObjectVariable($this->content, 'elopement_staff') == 1) { echo "checked";} ?>   ></input>
				<div class="help-block with-errors"></div>
		</div>
		<div class="col-12 form-group">
			<label   class="control-label">elopement_learning</label>
				<input type="checkbox" name="elopement_learning" value="1" class="form-control switch-form " <?php if ($this->getObjectVariable($this->content, 'elopement_learning') == 1) { echo "checked";} ?>   ></input>
				<div class="help-block with-errors"></div>
		</div>
		<div class="col-12 form-group">
			<label   class="control-label">elopement_utilizing</label>
				<input type="checkbox" name="elopement_utilizing" value="1" class="form-control switch-form " <?php if ($this->getObjectVariable($this->content, 'elopement_utilizing') == 1) { echo "checked";} ?>   ></input>
				<div class="help-block with-errors"></div>
		</div>
		<div class="col-12 form-group">
			<label   class="control-label">elopement_family</label>
				<input type="checkbox" name="elopement_family" value="1" class="form-control switch-form " <?php if ($this->getObjectVariable($this->content, 'elopement_family') == 1) { echo "checked";} ?>   ></input>
				<div class="help-block with-errors"></div>
		</div>
		<div class="col-12 form-group">
			<label   class="control-label">elopement_medication</label>
				<input type="checkbox" name="elopement_medication" value="1" class="form-control switch-form " <?php if ($this->getObjectVariable($this->content, 'elopement_medication') == 1) { echo "checked";} ?>   ></input>
				<div class="help-block with-errors"></div>
		</div>
		<div class="col-12 form-group">
			<label   class="control-label">elopement_physician</label>
				<input type="checkbox" name="elopement_physician" value="1" class="form-control switch-form " <?php if ($this->getObjectVariable($this->content, 'elopement_physician') == 1) { echo "checked";} ?>   ></input>
				<div class="help-block with-errors"></div>
		</div>
		<div class="col-12 form-group">
			<label   class="control-label">elopement_other</label>
				<input type="checkbox" name="elopement_other" value="1" class="form-control switch-form " <?php if ($this->getObjectVariable($this->content, 'elopement_other') == 1) { echo "checked";} ?>   ></input>
				<div class="help-block with-errors"></div>
		</div>
				<div class="col-12 form-group">
					<label for="elopement_date_completion"  class="control-label">elopement_date_completion</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-azul " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->elopement_date_completion; ?>" name="elopement_date_completion" id="elopement_date_completion" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="elopement_signature"  class="control-label">elopement_signature</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-cafe " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->elopement_signature; ?>" name="elopement_signature" id="elopement_signature" class="form-control"   >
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
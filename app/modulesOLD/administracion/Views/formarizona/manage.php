<h1 class="titulo-principal"><i class="fas fa-cogs"></i> <?php echo $this->titlesection; ?></h1>
<div class="container-fluid">
	<form class="text-left" enctype="multipart/form-data" method="post" action="<?php echo $this->routeform;?>" data-toggle="validator">
		<div class="content-dashboard">
			<input type="hidden" name="csrf" id="csrf" value="<?php echo $this->csrf ?>">
			<input type="hidden" name="csrf_section" id="csrf_section" value="<?php echo $this->csrf_section ?>">
			<?php if ($this->content->arizona_id) { ?>
				<input type="hidden" name="id" id="id" value="<?= $this->content->arizona_id; ?>" />
			<?php }?>
			<div class="row">
				<div class=" form-group">
					<label for="arizona_ambulatory"  class="control-label"></label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-verde-claro " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_ambulatory; ?>" name="arizona_ambulatory" id="arizona_ambulatory" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class=" form-group">
					<label for="arizona_behavorial"  class="control-label"></label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-azul-claro " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_behavorial; ?>" name="arizona_behavorial" id="arizona_behavorial" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class=" form-group">
					<label for="arizona_brising"  class="control-label"></label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-azul " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_brising; ?>" name="arizona_brising" id="arizona_brising" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class=" form-group">
					<label for="arizona_cane"  class="control-label"></label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-rojo-claro " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_cane; ?>" name="arizona_cane" id="arizona_cane" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class=" form-group">
					<label for="arizona_cog_bed"  class="control-label"></label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-verde " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_cog_bed; ?>" name="arizona_cog_bed" id="arizona_cog_bed" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class=" form-group">
					<label for="arizona_cog_dressing"  class="control-label"></label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-rosado " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_cog_dressing; ?>" name="arizona_cog_dressing" id="arizona_cog_dressing" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class=" form-group">
					<label for="arizona_cog_glasses"  class="control-label"></label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-morado " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_cog_glasses; ?>" name="arizona_cog_glasses" id="arizona_cog_glasses" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class=" form-group">
					<label for="arizona_cog_hearing"  class="control-label"></label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-cafe " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_cog_hearing; ?>" name="arizona_cog_hearing" id="arizona_cog_hearing" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class=" form-group">
					<label for="arizona_cog_laundry"  class="control-label"></label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-verde-claro " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_cog_laundry; ?>" name="arizona_cog_laundry" id="arizona_cog_laundry" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class=" form-group">
					<label for="arizona_cog_other_two"  class="control-label"></label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-cafe " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_cog_other_two; ?>" name="arizona_cog_other_two" id="arizona_cog_other_two" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class=" form-group">
					<label for="arizona_cog_shoes"  class="control-label"></label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-azul " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_cog_shoes; ?>" name="arizona_cog_shoes" id="arizona_cog_shoes" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class=" form-group">
					<label for="arizona_cog_writing"  class="control-label">arizona_cog_writing</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-rojo-claro " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_cog_writing; ?>" name="arizona_cog_writing" id="arizona_cog_writing" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class=" form-group">
					<label for="arizona_diagnoses"  class="control-label"></label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-azul-claro " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_diagnoses; ?>" name="arizona_diagnoses" id="arizona_diagnoses" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class=" form-group">
					<label for="arizona_form_date"  class="control-label"></label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-verde " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_form_date; ?>" name="arizona_form_date" id="arizona_form_date" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class=" form-group">
					<label for="arizona_hours"  class="control-label"></label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-rosado " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_hours; ?>" name="arizona_hours" id="arizona_hours" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class=" form-group">
					<label for="arizona_hoyer"  class="control-label"></label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-morado " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_hoyer; ?>" name="arizona_hoyer" id="arizona_hoyer" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class=" form-group">
					<label for="arizona_medication"  class="control-label"></label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-azul " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_medication; ?>" name="arizona_medication" id="arizona_medication" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class=" form-group">
					<label for="arizona_physchological"  class="control-label"></label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-verde-claro " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_physchological; ?>" name="arizona_physchological" id="arizona_physchological" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class=" form-group">
					<label for="arizona_planned"  class="control-label"></label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-rojo-claro " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_planned; ?>" name="arizona_planned" id="arizona_planned" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class=" form-group">
					<label for="arizona_request"  class="control-label"></label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-cafe " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_request; ?>" name="arizona_request" id="arizona_request" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class=" form-group">
					<label for="arizona_skincheck_coordinates"  class="control-label"></label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-rosado " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_skincheck_coordinates; ?>" name="arizona_skincheck_coordinates" id="arizona_skincheck_coordinates" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class=" form-group">
					<label for="arizona_skincheck_date"  class="control-label"></label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-verde " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_skincheck_date; ?>" name="arizona_skincheck_date" id="arizona_skincheck_date" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class=" form-group">
					<label for="arizona_skincheck_date_input"  class="control-label"></label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-azul-claro " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_skincheck_date_input; ?>" name="arizona_skincheck_date_input" id="arizona_skincheck_date_input" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class=" form-group">
					<label for="arizona_skincheck_details"  class="control-label"></label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-morado " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_skincheck_details; ?>" name="arizona_skincheck_details" id="arizona_skincheck_details" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class=" form-group">
					<label for="arizona_skincheck_image"  class="control-label"></label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-verde-claro " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_skincheck_image; ?>" name="arizona_skincheck_image" id="arizona_skincheck_image" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class=" form-group">
					<label for="arizona_skincheckcode"  class="control-label"></label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-rojo-claro " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_skincheckcode; ?>" name="arizona_skincheckcode" id="arizona_skincheckcode" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class=" form-group">
					<label for="arizona_skincheckcolor"  class="control-label"></label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-verde " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_skincheckcolor; ?>" name="arizona_skincheckcolor" id="arizona_skincheckcolor" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class=" form-group">
					<label for="arizona_skincheckmoisure"  class="control-label"></label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-morado " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_skincheckmoisure; ?>" name="arizona_skincheckmoisure" id="arizona_skincheckmoisure" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class=" form-group">
					<label for="arizona_skinchecktemperature"  class="control-label"></label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-rosado " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_skinchecktemperature; ?>" name="arizona_skinchecktemperature" id="arizona_skinchecktemperature" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class=" form-group">
					<label for="arizona_skincheckturgor"  class="control-label"></label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-azul-claro " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_skincheckturgor; ?>" name="arizona_skincheckturgor" id="arizona_skincheckturgor" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class=" form-group">
					<label for="arizona_skincheckurl"  class="control-label"></label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-azul " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_skincheckurl; ?>" name="arizona_skincheckurl" id="arizona_skincheckurl" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class=" form-group">
					<label for="arizona_sugeries"  class="control-label"></label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-cafe " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_sugeries; ?>" name="arizona_sugeries" id="arizona_sugeries" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class=" form-group">
					<label for="arizona_text_cane"  class="control-label"></label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-morado " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_text_cane; ?>" name="arizona_text_cane" id="arizona_text_cane" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class=" form-group">
					<label for="arizona_text_hoyer"  class="control-label"></label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-rosado " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_text_hoyer; ?>" name="arizona_text_hoyer" id="arizona_text_hoyer" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class=" form-group">
					<label for="arizona_text_walker"  class="control-label"></label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-azul-claro " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_text_walker; ?>" name="arizona_text_walker" id="arizona_text_walker" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class=" form-group">
					<label for="arizona_text_wheel"  class="control-label"></label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-azul " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_text_wheel; ?>" name="arizona_text_wheel" id="arizona_text_wheel" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class=" form-group">
					<label for="arizona_treatment"  class="control-label"></label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-cafe " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_treatment; ?>" name="arizona_treatment" id="arizona_treatment" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class=" form-group">
					<label for="arizona_walker"  class="control-label"></label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-verde-claro " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_walker; ?>" name="arizona_walker" id="arizona_walker" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class=" form-group">
					<label for="arizona_wheel"  class="control-label"></label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-verde " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_wheel; ?>" name="arizona_wheel" id="arizona_wheel" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="arizona_resident_id"  class="control-label">arizona_resident_id</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-rojo-claro " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_resident_id; ?>" name="arizona_resident_id" id="arizona_resident_id" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="arizona_service_date"  class="control-label">arizona_service_date</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-azul " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_service_date; ?>" name="arizona_service_date" id="arizona_service_date" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="arizona_dob"  class="control-label">arizona_dob</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-rosado " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_dob; ?>" name="arizona_dob" id="arizona_dob" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="arizona_date_admission"  class="control-label">arizona_date_admission</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-verde-claro " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_date_admission; ?>" name="arizona_date_admission" id="arizona_date_admission" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="arizona_assessment"  class="control-label">arizona_assessment</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-cafe " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_assessment; ?>" name="arizona_assessment" id="arizona_assessment" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="arizona_pcp"  class="control-label">arizona_pcp</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-verde " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_pcp; ?>" name="arizona_pcp" id="arizona_pcp" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="arizona_address"  class="control-label">arizona_address</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-morado " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_address; ?>" name="arizona_address" id="arizona_address" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="arizona_phone"  class="control-label">arizona_phone</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-rojo-claro " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_phone; ?>" name="arizona_phone" id="arizona_phone" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="arizona_food_allergies"  class="control-label">arizona_food_allergies</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-azul-claro " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_food_allergies; ?>" name="arizona_food_allergies" id="arizona_food_allergies" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="arizona_drugs_allergies"  class="control-label">arizona_drugs_allergies</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-morado " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_drugs_allergies; ?>" name="arizona_drugs_allergies" id="arizona_drugs_allergies" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="arizona_level_care"  class="control-label">arizona_level_care</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-cafe " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_level_care; ?>" name="arizona_level_care" id="arizona_level_care" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="arizona_text_level_care"  class="control-label">arizona_text_level_care</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-azul " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_text_level_care; ?>" name="arizona_text_level_care" id="arizona_text_level_care" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="arizona_weight"  class="control-label">arizona_weight</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-rosado " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_weight; ?>" name="arizona_weight" id="arizona_weight" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="arizona_height"  class="control-label">arizona_height</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-verde-claro " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_height; ?>" name="arizona_height" id="arizona_height" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="arizona_hp"  class="control-label">arizona_hp</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-verde " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_hp; ?>" name="arizona_hp" id="arizona_hp" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="arizona_pulse"  class="control-label">arizona_pulse</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-azul-claro " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_pulse; ?>" name="arizona_pulse" id="arizona_pulse" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="arizona_resp"  class="control-label">arizona_resp</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-rojo-claro " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_resp; ?>" name="arizona_resp" id="arizona_resp" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="arizona_oxy"  class="control-label">arizona_oxy</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-cafe " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_oxy; ?>" name="arizona_oxy" id="arizona_oxy" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="arizona_temp"  class="control-label">arizona_temp</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-verde-claro " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_temp; ?>" name="arizona_temp" id="arizona_temp" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="arizona_level_adl"  class="control-label">arizona_level_adl</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-morado " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_level_adl; ?>" name="arizona_level_adl" id="arizona_level_adl" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="arizona_text_level_adl"  class="control-label">arizona_text_level_adl</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-rosado " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_text_level_adl; ?>" name="arizona_text_level_adl" id="arizona_text_level_adl" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="arizona_full_shower"  class="control-label">arizona_full_shower</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-azul " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_full_shower; ?>" name="arizona_full_shower" id="arizona_full_shower" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="arizona_text_full_shower"  class="control-label">arizona_text_full_shower</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-verde " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_text_full_shower; ?>" name="arizona_text_full_shower" id="arizona_text_full_shower" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="arizona_daily_bed"  class="control-label">arizona_daily_bed</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-azul-claro " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_daily_bed; ?>" name="arizona_daily_bed" id="arizona_daily_bed" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="arizona_text_daily_bed"  class="control-label">arizona_text_daily_bed</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-rojo-claro " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_text_daily_bed; ?>" name="arizona_text_daily_bed" id="arizona_text_daily_bed" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="arizona_shampoo"  class="control-label">arizona_shampoo</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-rosado " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_shampoo; ?>" name="arizona_shampoo" id="arizona_shampoo" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="arizona_text_shampoo"  class="control-label">arizona_text_shampoo</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-morado " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_text_shampoo; ?>" name="arizona_text_shampoo" id="arizona_text_shampoo" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="arizona_hy_dental"  class="control-label">arizona_hy_dental</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-azul-claro " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_hy_dental; ?>" name="arizona_hy_dental" id="arizona_hy_dental" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="arizona_text_hy_dental"  class="control-label">arizona_text_hy_dental</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-azul " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_text_hy_dental; ?>" name="arizona_text_hy_dental" id="arizona_text_hy_dental" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="arizona_nail_clean"  class="control-label">arizona_nail_clean</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-rojo-claro " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_nail_clean; ?>" name="arizona_nail_clean" id="arizona_nail_clean" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="arizona_nail_cut"  class="control-label">arizona_nail_cut</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-verde " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_nail_cut; ?>" name="arizona_nail_cut" id="arizona_nail_cut" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="arizona_nail_paint"  class="control-label">arizona_nail_paint</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-cafe " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_nail_paint; ?>" name="arizona_nail_paint" id="arizona_nail_paint" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="arizona_text_dental"  class="control-label">arizona_text_dental</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-verde-claro " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_text_dental; ?>" name="arizona_text_dental" id="arizona_text_dental" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="arizona_facial_plucking"  class="control-label">arizona_facial_plucking</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-verde " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_facial_plucking; ?>" name="arizona_facial_plucking" id="arizona_facial_plucking" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="arizona_facial_shaving"  class="control-label">arizona_facial_shaving</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-cafe " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_facial_shaving; ?>" name="arizona_facial_shaving" id="arizona_facial_shaving" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="arizona_text_facial"  class="control-label">arizona_text_facial</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-rosado " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_text_facial; ?>" name="arizona_text_facial" id="arizona_text_facial" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="arizona_level_toileting"  class="control-label">arizona_level_toileting</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-morado " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_level_toileting; ?>" name="arizona_level_toileting" id="arizona_level_toileting" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="arizona_text_level_toileting"  class="control-label">arizona_text_level_toileting</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-verde-claro " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_text_level_toileting; ?>" name="arizona_text_level_toileting" id="arizona_text_level_toileting" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="arizona_device_toileting"  class="control-label">arizona_device_toileting</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-rojo-claro " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_device_toileting; ?>" name="arizona_device_toileting" id="arizona_device_toileting" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="arizona_text_device_toileting"  class="control-label">arizona_text_device_toileting</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-azul " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_text_device_toileting; ?>" name="arizona_text_device_toileting" id="arizona_text_device_toileting" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="arizona_bladder"  class="control-label">arizona_bladder</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-azul-claro " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_bladder; ?>" name="arizona_bladder" id="arizona_bladder" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="arizona_text_bladder"  class="control-label">arizona_text_bladder</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-rojo-claro " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_text_bladder; ?>" name="arizona_text_bladder" id="arizona_text_bladder" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="arizona_garmet"  class="control-label">arizona_garmet</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-verde-claro " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_garmet; ?>" name="arizona_garmet" id="arizona_garmet" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="arizona_garmet_brief"  class="control-label">arizona_garmet_brief</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-morado " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_garmet_brief; ?>" name="arizona_garmet_brief" id="arizona_garmet_brief" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="arizona_garmet_tabbed"  class="control-label">arizona_garmet_tabbed</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-rosado " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_garmet_tabbed; ?>" name="arizona_garmet_tabbed" id="arizona_garmet_tabbed" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="arizona_text_garmet"  class="control-label">arizona_text_garmet</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-azul-claro " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_text_garmet; ?>" name="arizona_text_garmet" id="arizona_text_garmet" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="arizona_bowel"  class="control-label">arizona_bowel</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-cafe " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_bowel; ?>" name="arizona_bowel" id="arizona_bowel" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="arizona_text_bowel"  class="control-label">arizona_text_bowel</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-verde " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_text_bowel; ?>" name="arizona_text_bowel" id="arizona_text_bowel" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="arizona_checks"  class="control-label">arizona_checks</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-azul " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_checks; ?>" name="arizona_checks" id="arizona_checks" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="arizona_text_checks"  class="control-label">arizona_text_checks</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-azul " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_text_checks; ?>" name="arizona_text_checks" id="arizona_text_checks" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="arizona_type_diet"  class="control-label">arizona_type_diet</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-rojo-claro " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_type_diet; ?>" name="arizona_type_diet" id="arizona_type_diet" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="arizona_dhysphagia"  class="control-label">arizona_dhysphagia</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-azul-claro " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_dhysphagia; ?>" name="arizona_dhysphagia" id="arizona_dhysphagia" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="arizona_mechanical"  class="control-label">arizona_mechanical</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-verde-claro " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_mechanical; ?>" name="arizona_mechanical" id="arizona_mechanical" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="arizona_encourage"  class="control-label">arizona_encourage</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-morado " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_encourage; ?>" name="arizona_encourage" id="arizona_encourage" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="arizona_day_monday"  class="control-label">arizona_day_monday</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-rosado " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_day_monday; ?>" name="arizona_day_monday" id="arizona_day_monday" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="arizona_day_tuesday"  class="control-label">arizona_day_tuesday</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-cafe " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_day_tuesday; ?>" name="arizona_day_tuesday" id="arizona_day_tuesday" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="arizona_day_wednesday"  class="control-label">arizona_day_wednesday</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-verde " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_day_wednesday; ?>" name="arizona_day_wednesday" id="arizona_day_wednesday" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="arizona_day_thursday"  class="control-label">arizona_day_thursday</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-cafe " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_day_thursday; ?>" name="arizona_day_thursday" id="arizona_day_thursday" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="arizona_day_friday"  class="control-label">arizona_day_friday</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-morado " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_day_friday; ?>" name="arizona_day_friday" id="arizona_day_friday" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="arizona_day_saturday"  class="control-label">arizona_day_saturday</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-azul " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_day_saturday; ?>" name="arizona_day_saturday" id="arizona_day_saturday" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="arizona_day_sunday"  class="control-label">arizona_day_sunday</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-verde-claro " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_day_sunday; ?>" name="arizona_day_sunday" id="arizona_day_sunday" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="arizona_following_easily"  class="control-label">arizona_following_easily</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-azul-claro " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_following_easily; ?>" name="arizona_following_easily" id="arizona_following_easily" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="arizona_following_thin"  class="control-label">arizona_following_thin</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-verde " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_following_thin; ?>" name="arizona_following_thin" id="arizona_following_thin" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="arizona_following_eczema"  class="control-label">arizona_following_eczema</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-rojo-claro " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_following_eczema; ?>" name="arizona_following_eczema" id="arizona_following_eczema" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="arizona_following_psoriasis"  class="control-label">arizona_following_psoriasis</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-rosado " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_following_psoriasis; ?>" name="arizona_following_psoriasis" id="arizona_following_psoriasis" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="arizona_following_rosacea"  class="control-label">arizona_following_rosacea</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-verde-claro " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_following_rosacea; ?>" name="arizona_following_rosacea" id="arizona_following_rosacea" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="arizona_text_following"  class="control-label">arizona_text_following</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-azul-claro " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_text_following; ?>" name="arizona_text_following" id="arizona_text_following" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="arizona_prescription"  class="control-label">arizona_prescription</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-rosado " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_prescription; ?>" name="arizona_prescription" id="arizona_prescription" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="arizona_glasses"  class="control-label">arizona_glasses</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-cafe " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_glasses; ?>" name="arizona_glasses" id="arizona_glasses" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="arizona_text_glasses"  class="control-label">arizona_text_glasses</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-verde " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_text_glasses; ?>" name="arizona_text_glasses" id="arizona_text_glasses" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="arizona_hearing"  class="control-label">arizona_hearing</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-azul " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_hearing; ?>" name="arizona_hearing" id="arizona_hearing" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="arizona_text_hearing"  class="control-label">arizona_text_hearing</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-morado " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_text_hearing; ?>" name="arizona_text_hearing" id="arizona_text_hearing" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="arizona_ms_days"  class="control-label">arizona_ms_days</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-rojo-claro " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_ms_days; ?>" name="arizona_ms_days" id="arizona_ms_days" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="arizona_ms_ambulation"  class="control-label">arizona_ms_ambulation</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-verde-claro " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_ms_ambulation; ?>" name="arizona_ms_ambulation" id="arizona_ms_ambulation" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="arizona_ms_balance"  class="control-label">arizona_ms_balance</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-verde " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_ms_balance; ?>" name="arizona_ms_balance" id="arizona_ms_balance" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="arizona_ms_streching"  class="control-label">arizona_ms_streching</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-cafe " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_ms_streching; ?>" name="arizona_ms_streching" id="arizona_ms_streching" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="arizona_ms_strenghtening"  class="control-label">arizona_ms_strenghtening</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-rojo-claro " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_ms_strenghtening; ?>" name="arizona_ms_strenghtening" id="arizona_ms_strenghtening" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="arizona_ms_other"  class="control-label">arizona_ms_other</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-azul " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_ms_other; ?>" name="arizona_ms_other" id="arizona_ms_other" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="arizona_cog_days"  class="control-label">arizona_cog_days</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-morado " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_cog_days; ?>" name="arizona_cog_days" id="arizona_cog_days" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="arizona_cog_photo"  class="control-label">arizona_cog_photo</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-rosado " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_cog_photo; ?>" name="arizona_cog_photo" id="arizona_cog_photo" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="arizona_cog_reminicsing"  class="control-label">arizona_cog_reminicsing</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-azul-claro " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_cog_reminicsing; ?>" name="arizona_cog_reminicsing" id="arizona_cog_reminicsing" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="arizona_cog_craft"  class="control-label">arizona_cog_craft</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-azul-claro " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_cog_craft; ?>" name="arizona_cog_craft" id="arizona_cog_craft" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="arizona_cog_puzzles"  class="control-label">arizona_cog_puzzles</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-rojo-claro " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_cog_puzzles; ?>" name="arizona_cog_puzzles" id="arizona_cog_puzzles" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="arizona_cog_music"  class="control-label">arizona_cog_music</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-azul " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_cog_music; ?>" name="arizona_cog_music" id="arizona_cog_music" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="arizona_cog_tv"  class="control-label">arizona_cog_tv</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-verde " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_cog_tv; ?>" name="arizona_cog_tv" id="arizona_cog_tv" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="arizona_cog_affairs"  class="control-label">arizona_cog_affairs</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-morado " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_cog_affairs; ?>" name="arizona_cog_affairs" id="arizona_cog_affairs" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="arizona_cog_games"  class="control-label">arizona_cog_games</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-verde-claro " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_cog_games; ?>" name="arizona_cog_games" id="arizona_cog_games" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="arizona_cog_other_one"  class="control-label">arizona_cog_other_one</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-rosado " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_cog_other_one; ?>" name="arizona_cog_other_one" id="arizona_cog_other_one" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="arizona_cog_telephone"  class="control-label">arizona_cog_telephone</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-cafe " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_cog_telephone; ?>" name="arizona_cog_telephone" id="arizona_cog_telephone" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="arizona_cog_reading"  class="control-label">arizona_cog_reading</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-azul-claro " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->arizona_cog_reading; ?>" name="arizona_cog_reading" id="arizona_cog_reading" class="form-control"   >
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
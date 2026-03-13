<h1 class="titulo-principal"><i class="fas fa-cogs"></i> <?php echo $this->titlesection; ?></h1>
<div class="container-fluid">
	<form class="text-left" enctype="multipart/form-data" method="post" action="<?php echo $this->routeform;?>" data-toggle="validator">
		<div class="content-dashboard">
			<input type="hidden" name="csrf" id="csrf" value="<?php echo $this->csrf ?>">
			<input type="hidden" name="csrf_section" id="csrf_section" value="<?php echo $this->csrf_section ?>">
			<?php if ($this->content->em_id) { ?>
				<input type="hidden" name="id" id="id" value="<?= $this->content->em_id; ?>" />
			<?php }?>
			<div class="row">
				<div class="col-12 form-group">
					<label for="em_titulo"  class="control-label">N&uacute;mero</label>
					<label class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text input-icono  fondo-rojo-claro " ><i class="fas fa-pencil-alt"></i></span>
						</div>
						<input type="text" value="<?= $this->content->em_titulo; ?>" name="em_titulo" id="em_titulo" class="form-control"   >
					</label>
					<div class="help-block with-errors"></div>
				</div>
				<div class="col-12 form-group">
					<label for="em_img" >Imagen</label>
					<input type="file" name="em_img" id="em_img" class="form-control  file-image" data-buttonName="btn-primary" accept="image/gif, image/jpg, image/jpeg, image/png"  >
					<div class="help-block with-errors"></div>
					<?php if($this->content->em_img) { ?>
						<div id="imagen_em_img">
							<img src="/images/<?= $this->content->em_img; ?>"  class="img-thumbnail thumbnail-administrator" />
							<div><button class="btn btn-danger btn-sm" type="button" onclick="eliminarImagen('em_img','<?php echo $this->route."/deleteimage"; ?>')"><i class="glyphicon glyphicon-remove" ></i> Eliminar Imagen</button></div>
						</div>
					<?php } ?>
				</div>
				<div class="col-12 form-group">
					<label for="em_descripcion" class="form-label" >Descripcion</label>
					<textarea name="em_descripcion" id="em_descripcion"   class="form-control tinyeditor" rows="10"   ><?= $this->content->em_descripcion; ?></textarea>
					<div class="help-block with-errors"></div>
				</div>
		<div class="col-12 form-group">
			<label   class="control-label">Estado</label>
				<input type="checkbox" name="em_estado" value="1" class="form-control switch-form " <?php if ($this->getObjectVariable($this->content, 'em_estado') == 1) { echo "checked";} ?>   ></input>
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
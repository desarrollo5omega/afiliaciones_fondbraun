<h1 class="titulo-seccion titulo-morado">
	<div class="container ">Editar Perfil</div>
</h1>
<div class="separador-subtitulos"></div>
<?php echo $this->getRoutPHP('modules/page/Views/partials/botonessistema.php'); ?>
<div class="container">
	<div class="caja-perfil">
		<div class="row">
			<div class="col-sm-8 form-group">
				<form action="/sistema/perfil/actualizar"   method="post"  enctype="multipart/form-data" >
					<div class="row">
						<div class="col-md-6 form-group">
							<label class="label_perfil control-label">Nombres</label>
							<input value="<?php echo $this->user->user_names; ?>" type="text" name="names" class="form-control" readonly required>
						</div>
						<div class="col-md-6 form-group d-none">
							<label class="label_perfil control-label">Apellidos</label>
							<input value="<?php echo $this->user->user_lastnames; ?>" type="text" name="lastnames" class="form-control" readonly>
						</div>
						<div class="col-md-6  form-group">
							<label class="label_perfil control-label">Identificación</label>
							<input value="<?php echo $this->user->user_cedula; ?>" type="text" name="idnumber" class="form-control" readonly required>
						</div>
					</div>
					<div class="row">
						<div class="col-md-6 form-group">
							<label class="label_perfil control-label">Correo</label>
							<input value="<?php echo $this->user->user_email; ?>" type="email" name="email" class="form-control" required>
						</div>
						<div class="col-md-6 form-group">
							<label class="label_perfil control-label">Celular</label>
							<input value="<?php echo $this->user->user_telefono; ?>" type="text" name="phone" class="form-control" required>
						</div>
					</div>
					<div class="row">
						<div class="col-md-6 form-group">
							<label class="label_perfil control-label">Teléfono Oficina</label>
							<input value="<?php echo $this->user->user_telefono_oficina; ?>" type="text" name="telefono_oficina" class="form-control">
						</div>
						<div class="col-md-6 form-group">
							<label class="label_perfil control-label">Teléfono Casa</label>
							<input value="<?php echo $this->user->user_telefono_casa; ?>" type="text" name="telefono_casa" class="form-control">
						</div>
					</div>
                <input value="<?php echo $this->user->current_user; ?>" type="hidden" name="current_user">
					<div class="row">
						<div class="col-md-6 form-group">
							<label class="label_perfil control-label">Direccion</label>
							<input value="<?php echo $this->user->user_address; ?>" type="text" name="address" class="form-control" required >
						</div>
						<div class="col-md-3 form-group">
							<label class="label_perfil control-label">Ciudad</label>
							<input value="<?php echo $this->user->user_city; ?>" type="text" name="city" class="form-control" required>
						</div>
						<div class="col-md-3 form-group">
							<label class="label_perfil control-label">Pais</label>
							<input value="<?php echo $this->user->user_country; ?>" type="text" name="country" class="form-control" required>
						</div>
						<div class="col-md-8 form-group">
							<label for="photo" >Fotografia</label>
							<input type="file"  name="photo" id="photo" class="form-control file-image" placeholder="Fotografia" accept="image/gif, image/jpg, image/jpeg, image/png" >
						</div>
						<div class="col-md-4 form-group d-none">
							<label for="photo" >Cargo</label>
							<select name="position" class="form-control">
								<option value="">Seleccione...</option>
								<?php foreach ($this->cargos as $key => $cargo): ?>
									<option value="<?php echo $cargo->cargo_nombre; ?>" <?php if ($cargo->cargo_nombre == $this->user->user_position ): ?> selected <?php endif ?>><?php echo $cargo->cargo_nombre; ?></option>
								<?php endforeach ?>
							</select>
						</div>
					</div>

					<div class="row">
						<div class="col-sm-6 form-group">
							<button class="btn btn-block btn-perfil" type="submit">Actualizar</button>
						</div>
						<div class="col-sm-6 form-group">
							<a href="/sistema/perfil" class="btn btn-block   btn-primary" >Cancelar</a>
						</div>
					</div>
				</form>
			</div>
			<div class="col-sm-4 form-group">
				<br>
				<?php if($this->user->user_photo){  ?>
				<img src="/images/<?php echo $this->user->user_photo; ?>" style="width: 100%;" />
				<?php } else { ?>
				<img src="/skins/sistema/images/imagen-perfil.jpg" style="width: 100%;" />
				<?php } ?>
			</div>
		</div>
	</div>
</div>
<style>
.input-group-append{
      background: var(--verde-claro);
    color: #FFF;
    border: 1px solid var(--verde-claro);
    cursor:pointer;
}
</style>
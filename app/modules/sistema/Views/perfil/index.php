<h1 class="titulo-seccion titulo-morado">
	<div class="container">Perfil</div>
</h1>
<div class="separador-subtitulos"></div>
<?php echo $this->getRoutPHP('modules/page/Views/partials/botonessistema.php'); ?>
<div class="container">
	<div class="caja-perfil">
		<div class="row">
			<div class="col-sm-8">
				<?php if($this->actualizo == 1){ ?>
				<div class="text-center mensaje-perfil"> Tu perfíl se ha actualizado correctamente.</div>
				<?php }?>
				<?php if($this->actualizo == 2){ ?>
				<div class="text-center mensaje-perfil"> Tu contraseña se ha actualizado correctamente.</div>
				<?php }?>
				<br>
				<div class="text-left">
					<a class="btn btn-perfil" href="/sistema/perfil/editar"> <i class="glyphicon glyphicon-pencil"></i> Editar Perfíl</a>
					<a class="btn btn-perfil" href="/sistema/perfil/password"> <i class="glyphicon glyphicon-lock"></i> Cambiar Contraseña </a>
				</div>
				<br>
				<div class="row">
					<div class="col-md-6 form-group">
						<label class="label_perfil">Nombres</label>
						<div class="campo-perfil"><?php echo $this->user->user_names; ?> <?php echo $this->user->user_lastnames; ?></div>
					</div>
					<div class="col-md-6 form-group">
						<label class="label_perfil">Identificación</label>
						<div class="campo-perfil"><?php echo $this->user->user_cedula; ?></div>
					</div>
					<div class="col-md-6 form-group d-none">
						<label class="label_perfil">Cargo</label>
						<div class="campo-perfil"><?php echo $this->user->user_position; ?></div>
					</div>
				</div>
				<div class="row">
					<div class="col-md-6 form-group">
						<label class="label_perfil">Correo</label>
						<div class="campo-perfil"><?php echo $this->user->user_email; ?></div>
					</div>
					<div class="col-md-6 form-group">
						<label class="label_perfil">Celular</label>
						<div class="campo-perfil"><?php echo $this->user->user_telefono; ?></div>
					</div>
					<div class="col-md-6 form-group d-none">
						<label class="label_perfil">Fecha de Nacimiento</label>
						<div class="campo-perfil"><?php echo $this->user->user_date; ?></div>
					</div>
				</div>
				<div class="row">
					<div class="col-sm-6 form-group">
						<label class="label_perfil">Teléfono Casa</label>
						<div class="campo-perfil"><?php echo $this->user->user_telefono_casa; ?></div>
					</div>
					<div class="col-sm-6 form-group">
						<label class="label_perfil">Teléfono Oficina</label>
						<div class="campo-perfil"><?php echo $this->user->user_telefono_oficina; ?></div>
					</div>
				</div>
				<div class="row">
					<div class="col-sm-4 form-group">
						<label class="label_perfil">Dirección</label>
						<div class="campo-perfil"><?php echo $this->user->user_address; ?></div>
					</div>
					<div class="col-sm-4 form-group">
						<label class="label_perfil">Ciudad</label>
						<div class="campo-perfil"><?php echo $this->user->user_city; ?></div>
					</div>
					<div class="col-sm-4 form-group">
						<label class="label_perfil">País</label>
						<div class="campo-perfil"><?php echo $this->user->user_country; ?></div>
					</div>
				</div>
			</div>
			<div class="col-sm-4 d-block m-auto">
				<?php if($this->user->user_photo){  ?>
				<img src="/images/<?php echo $this->user->user_photo; ?>" style="width: 100%;" />
				<?php } else { ?>
				<img src="/skins/sistema/images/imagen-perfil.jpg" style="width: 100%;" />
				<?php } ?>
			</div>
		</div>
	</div>
</div>

<?php if ($this->actualizo == 1) { ?>
	<script>
        Swal.fire({
             icon: "success",
             text: 'Perfil editado de manera correcta',
           title:  'Listo',
             confirmButtonText:'Continuar',
             confirmButtonColor: "#1C542A",
        })
    </script>
<?php } ?>
<?php if ($this->actualizo == 2) { ?>
	<script>
        Swal.fire({
             icon: "success",
             text: 'La contraseña fue cambiada de manera correcta.',
           title:  'Listo',
             confirmButtonText:'Continuar',
             confirmButtonColor: "#1C542A",
        })
    </script>
<?php } ?>
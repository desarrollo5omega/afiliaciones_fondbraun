<h1 class="titulo-seccion titulo-morado">
	<div class="container">Cambiar Contraseña</div>
</h1>
<div class="separador-subtitulos"></div>
<?php echo $this->getRoutPHP('modules/page/Views/partials/botonessistema.php'); ?>
<div class="container">
	<div >
		<div class="caja-perfil">
		<div class="row">
			<div class="col-sm-12 form-group">
				<br>
				<?php if($this->error == 1){ ?>
					<div class="text-center mensaje-perfil"> La contraseña Actual no es correcta.</div>
				<?php } else if($this->error!='') {?>
					<div class="text-center mensaje-perfil"><?php echo $this->error ;?></div>
				<?php } ?>
				<form action="/sistema/perfil/changepassword" data-toggle="validator"  method="post" >
					<div class="row">
						<div class="col-sm-4 form-group">
							<label class="label_perfil control-label">Contraseña Actual</label>
							<input  type="password" name="current_password" class="form-control" required>
						</div>
						<div class="col-sm-4 form-group">
							<label class="label_perfil control-label">Nueva Contraseña</label>
							<input  type="password" name="password" id="password" class="form-control" data-remote="/core/user/validarclave1" required>
							<div class="help-block with-errors"></div>
						</div>
						<div class="col-sm-4 form-group">
							<label class="label_perfil control-label">Repita Contraseña</label>
							<input  type="password" name="re-password" class="form-control" required data-match="#password" data-match-error="Las dos contraseñas no son iguales">
							<div class="help-block with-errors"></div>
						</div>
					</div>
					<div class="row">
						<div class="col-sm-6 form-group">
							<button class="btn btn-block btn-perfil" type="submit">Actualizar</button>
						</div>
						<div class="col-sm-6 form-group">
							<a href="/sistema/perfil" class="btn btn-danger w-100" >Cancelar</a>
						</div>
					</div>
				</form>
			</div>
		</div>
		</div>
	</div>
</div>

<?php if ($this->error == 1) { ?>
	<script>
        Swal.fire({
             icon: "error",
             text: 'La contraseña actual no es correcta.',
           title:  'error',
             confirmButtonText:'Continuar',
             confirmButtonColor: "#1C542A",
        })
    </script>
<?php } ?>

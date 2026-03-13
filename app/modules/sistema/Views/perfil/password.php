<h1 class="titulo-seccion titulo-morado">
	<div class="container">Cambiar Contraseña</div>
</h1>
<div class="separador-subtitulos"></div>


<?php echo $this->getRoutPHP('modules/page/Views/partials/botonessistema.php'); ?>



<div class="container">
	<div>
		<?php if ($_GET['first'] == 1) { ?>
			<style>
				.descripcion,
				.botones-secundarios
				{
					display: none;
				}
			</style>
			<div class="alert alert-warning mt-2" role="alert">
				<strong>Atención!</strong> Debes cambiar tu contraseña para continuar.
			</div>
		<?php } ?>
		<div class="caja-perfil">
			<div class="row">
				<div class="col-sm-12 form-group">

					<br>
					<?php if ($this->error == 1) { ?>
						<div class="text-center mensaje-perfil"> La contraseña Actual no es correcta.</div>
					<?php } else if ($this->error != '') { ?>
							<div class="text-center mensaje-perfil"><?php echo $this->error; ?></div>
					<?php } ?>

					<form action="/sistema/perfil/changepassword" data-toggle="validator" method="post">
						<?php if ($_GET['first'] == 1) { ?>
							<input type="hidden" name="first" value="1">
						<?php } ?>
						<div class="row">

							<div class="col-sm-4 form-group">
								<label class="label_perfil control-label">Contraseña Actual</label>
								<input type="password" name="current_password" class="form-control" required>
							</div>
							<div class="col-sm-4 form-group">
								<label class="label_perfil control-label">Nueva Contraseña</label>
								<input type="password" name="password" id="password" class="form-control"
									data-remote="/core/user/validarclave1" required>
								<div class="help-block with-errors"></div>
								<div id="password-requirements" class="small" style="margin-top:6px;">
									<div><strong>La contraseña debe tener:</strong></div>
									<ul class="list-unstyled" style="margin:0;">
										<li id="req-length" class="text-danger">• Mínimo 8 caracteres</li>
										<li id="req-upper" class="text-danger">• Al menos 1 mayúscula</li>
										<li id="req-number" class="text-danger">• Al menos 1 número</li>
										<li id="req-special" class="text-danger">• Al menos 1 caracter especial</li>
									</ul>
								</div>
							</div>
							<div class="col-sm-4 form-group">
								<label class="label_perfil control-label">Repita Contraseña</label>
								<input type="password" name="re-password" class="form-control" required data-match="#password"
									data-match-error="Las dos contraseñas no son iguales">
								<div class="help-block with-errors"></div>
							</div>
						</div>
						<div class="row">
							<div class="col-sm-6 form-group">
								<button id="btnActualizarPassword" class="btn btn-block btn-perfil" type="submit"
									disabled>Actualizar</button>
							</div>
							<div class="col-sm-6 form-group">
								<a href="/sistema/perfil" class="btn btn-danger w-100">Cancelar</a>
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
			title: 'error',
			confirmButtonText: 'Continuar',
			confirmButtonColor: "#1C542A",
		})
	</script>
<?php } ?>

<script>
		(function () {
			function setRequirementState (elementId, ok) {
				var el = document.getElementById(elementId);
				if (!el) return;
				el.classList.remove('text-danger', 'text-success');
				el.classList.add(ok ? 'text-success' : 'text-danger');
			}

			function validatePasswordRules (value) {
				value = value || '';
				return {
					length: value.length >= 8,
					upper: /[A-Z]/.test(value),
					number: /\d/.test(value),
					special: /[^A-Za-z0-9]/.test(value)
				};
			}

			var form = document.querySelector('form[action="/sistema/perfil/changepassword"]');
			var passwordInput = document.getElementById('password');
			var submitBtn = document.getElementById('btnActualizarPassword');
			if (!form || !passwordInput || !submitBtn) return;

			function updateUI () {
				var rules = validatePasswordRules(passwordInput.value);
				setRequirementState('req-length', rules.length);
				setRequirementState('req-upper', rules.upper);
				setRequirementState('req-number', rules.number);
				setRequirementState('req-special', rules.special);

				var allOk = rules.length && rules.upper && rules.number && rules.special;
				submitBtn.disabled = !allOk;

				// Integra con validación HTML5 / bootstrap-validator.
				passwordInput.setCustomValidity(allOk ? '' : 'La contraseña no cumple los requisitos de seguridad.');
			}

			passwordInput.addEventListener('input', updateUI);
			passwordInput.addEventListener('blur', updateUI);

			form.addEventListener('submit', function (e) {
				updateUI();
				if (submitBtn.disabled) {
					e.preventDefault();
					e.stopPropagation();
				}
			});

			// Estado inicial
			updateUI();
		})();
</script>

<style>
	.contenedor-general {
		min-height: calc(100dvh - 237px);

	}
	
</style>
<style>
	.botones-secundarios .boton-secundario {
		float: left;
		width: 30%;
	}
</style>

<div class="content-sistema">
	<div class="container">
		<div class="text-right mb-4 " style="color: #43A135; font-weight: 600">
			<i class="fas fa-user"></i>
			<span>Hola,</span> <?php echo $this->user->user_names; ?>
			<!-- <?php echo $this->nosotros; ?> -->
		</div>
		<div class="text-right"><a href="/sistema/perfil" class="btn btn-perfil btn-sm">Perfil <i
					class="glyphicon glyphicon-user"></i> </a> <a href="/sistema/login/logout" class="btn btn-danger btn-sm">Salir
				<i class="glyphicon glyphicon-remove-sign"></i> </a></div>

	</div>
	<?php if ($this->bannerprincipaloficina) { ?>
		<div class="banner-internas mt-3">
			<?php echo $this->bannerprincipaloficina; ?>
		</div>
	<?php } ?>
	<div class="container">

		<div class="descripcion">Los servicios en línea son exclusivos para asociados de <b>FONDEBRAUN</b> Aquí puedes
			acceder a la siguiente información.</div>
		<div class="botones-secundarios">

			<a class="boton-secundario" href="/sistema/estadocuenta#estado-cuenta">
				<div class="imagen" style="background-image: url(/skins/page/images/estados.jpg)">
					<div class="caption" style="background-image: url(/skins/page/images/Estados-de-cuenta.png)"></div>
				</div>
				<h2>Estados de<br>cuenta</h2>
			</a>

			<a class="boton-secundario" href="//zonaprivada.fondebraun.com" target="_blank">
				<div class="imagen" style="background-image: url(/skins/page/images/simulador.jpg)">
					<div class="caption" style="background-image: url(/skins/page/images/Simulador_de-Credito.png)"></div>
				</div>
				<h2>Solicitud<br>de Crédito</h2>
			</a>

			<!--
				<a class="boton-secundario" href="/sistema/actualizacion" >
					<div class="imagen" style="background-image: url(/skins/page/images/fondo_solicitud.jpg)" >
						<div class="caption" style="background-image: url(/skins/page/images/Solicita_tu-Credito.png)" ></div>
					</div>
					<h2>Actualiza<br>tus Datos</h2>
				</a>
				-->


			<a class="boton-secundario" href="/sistema/reglamentos">
				<div class="imagen" style="background-image: url(/skins/page/images/formularios.jpg)">
					<div class="caption" style="background-image: url(/skins/page/images/Formularios.png)"></div>
				</div>
				<h2>Reglamentos y Formatos</h2>
			</a>
			<a class="boton-secundario" href="/sistema/asambleas">
				<div class="imagen" style="background-image: url(/skins/page/images/asamblea.jpg)">
					<div class="caption" style="background-image: url(/skins/page/images/Formularios.png)"></div>
				</div>
				<h2>Asambleas</h2>
			</a>

			<!--
				<a class="boton-secundario" href="/sistema/reglamentos" >
					<div class="imagen" style="background-image: url(/skins/page/images/reglamento.jpg)" >
						<div class="caption" style="background-image: url(/skins/page/images/Reglamentos.png)" ></div>
					</div>
					<h2>Reglamentos</h2>
				</a>
				-->
			<div style="clear: both;"></div>
		</div>
	</div>
</div>
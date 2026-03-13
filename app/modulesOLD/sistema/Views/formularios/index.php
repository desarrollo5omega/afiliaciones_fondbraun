<h1 class="titulo-seccion titulo-morado">
	<div class="container">Formatos</div>
</h1>
<?php echo $this->getRoutPHP('modules/page/Views/partials/botonessistema.php'); ?>
<div class="container">
	<div class="padding-content" style="padding-top: 30px;padding-bottom: 50px;">
		<div class="row">
			<?php foreach ($this->formatos as $key => $formato): ?>
				<div class="col-sm-4">
					<a href="/files/<?php echo $formato->formatos_archivo ?>" class="boton-formato" target="_blank"><?php echo $formato->formatos_nombre; ?> <i class="glyphicon glyphicon-download-alt"></i></a>
				</div>
			<?php endforeach ?>
				<div class="col-sm-4">
					<a href="http://creditos.fendesa.com/page/sarlaft/" class="boton-formato" target="_blank">FORMATO SARLAFT DIGITAL <i class="glyphicon glyphicon-download-alt"></i></a>
				</div>
		</div>
	</div>
</div>
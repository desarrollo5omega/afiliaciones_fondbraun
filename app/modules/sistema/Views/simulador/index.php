<h1 class="titulo-seccion titulo-morado">
	<div class="container">Simulador de Crédito</div>
</h1>
<?php echo $this->getRoutPHP('modules/page/Views/partials/botonessistema.php'); ?>
<div class="container">
	<div class="padding-content" style="padding-top: 30px;padding-bottom: 50px; min-height: 600px;">
		<div >
			<div class="descripcion"><?php echo $this->intro->content_description; ?></div>
			<div class="caja-simulador">
				<form id="simulador" data-toggle="validator" role="form">
					<div class="row ">
						<div class="form-group col-sm-12 col-md-6">
							<label class="control-label">Línea de crédito</label>
							<select class="form-control" name="linea" id="lineacredito" required>
								<option value="">Seleccione...</option>
								<?php foreach ($this->lineas as $key => $linea): ?>
									<option value="<?php echo $linea->linea_credito_id; ?>"><?php echo $linea->linea_credito_nombre; ?></option>
								<?php endforeach ?>
							</select>
						</div>
						<div class="form-group col-sm-6 col-md-3">
							<label class="control-label">Valor prestamo</label>
							<input type="number" name="valor" id="valor" max="" min="0" class="form-control" placeholder="" required>
						</div>
						<div class="form-group col-sm-6 col-md-3">
							<label class="control-label">Cuotas</label>
							<input type="number" name="cuotas" id="cuotas" max="" min="0" class="form-control"  placeholder="" required>
						</div>
					</div>
					<div class="row">
						<div class="form-group col-sm-6 col-md-3">
							<label class="control-label">Tasa Efectiva Anual</label>
							<div id="tasa-anual">0%</div>
						</div>
						<div class="form-group col-sm-6 col-md-3">
							<label class="control-label">Tipo de Crédito</label>
							<select class="form-control" id="tipocredito" name="tipocredito">
								<option value="">Seleccione una linea de crédito</option>
							</select>
						</div>
						<div class="form-group col-sm-6 col-md-3">
							<label class="control-label">Cuotas Extraordinarias</label>
							<select class="form-control" id="cuotasext" name="cuotasext">
								<option value="">Ninguna</option>
							</select>
						</div>
						<div class="form-group col-sm-6 col-md-3">
							<label class="control-label">Valor Cuota Extraordinaria</label>
							<input type="number" name="valorex" id="valorex" max="10000000" min="0" class="form-control" placeholder="">
						</div>
						<div class="form-group col-md-12">
						<h5>Descripción Linea de Crédito </h5>
							<div class="descripcion" id="descripcion-simulador"></div>
							<div class="notas" id="notas-simulador"></div>
						</div>
						<div class="col-md-12">
							<button type="button" onclick="generarsimulacion();" class="btn btn-block btn-success"> <i class="glyphicon glyphicon-piggy-bank"></i> Calcular</button>
						</div>
					</div>
				</form>
			</div>
			<div id="cajasimulacion">
			</div>
		</div>
	</div>
</div>
<script type="text/javascript">
webshims.setOptions('forms-ext', {
    replaceUI: 'auto',
    types: 'number'
});
webshims.polyfill('forms forms-ext');
</script>
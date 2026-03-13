<style>
	html {
		scroll-behavior: smooth;
		scroll-padding-top: 100px;
		/* Ajusta según necesites */
	}

	h3 {
		color: #1C542A;
		font-weight: bolder;
	}
</style>
<h1 class="titulo-seccion titulo-morado">
	<div class="container">Estados de Cuenta</div>
</h1>
<div class="separador-subtitulos"></div>
<?php echo $this->getRoutPHP('modules/page/Views/partials/botonessistema.php'); ?>
<div class="container mb-5" id="estado-cuenta">
	<h3> Estado de cuenta del mes <?= $this->mes ?></h3>
	<div class="text-right">

		<a href="/sistema/estadocuentalast#estado-cuenta" class="btn btn-warning" target="_blank" title="Ver Estado de Cuenta del Mes Anterior (<?= $this->mesAnterior ?>)"> <i
				class="glyphicon glyphicon-print"></i> Ver mes anterior</a>

		<a href="/sistema/estadocuenta/impresion?mesImprimir=1" class="btn btn-success" target="_blank"> <i
				class="glyphicon glyphicon-print"></i> Imprimir</a>
	</div>
	<br>
	<div class="caja-estado-basica mb-5">
		<div class="row">
			<div class="col-md-6">
				<div class="fila-basica"><strong>NOMBRE:</strong>
					<?php echo $this->user->user_names; ?></div>
				<div class="fila-basica"><strong>CÉDULA:</strong>
					<?php echo $this->user->user_cedula; ?></div>
				<div class="fila-basica"><strong>FECHA:</strong>
					<?php echo date('d-m-Y'); ?></div>
			</div>
			<div class="col-md-6">

				<div class="fila-basica"><strong>EMPRESA:</strong>
					<?php echo $this->user->user_empresa; ?></div>
				<div class="fila-basica"><strong>FECHA DE AFILIACIÓN: </strong>
					<?php echo $this->user->user_fecha_afiliacion; ?></div>
			</div>
			<!-- <?php print_r($this->user) ?> -->
		</div>
	</div>
	<div class="row">
		<div class="col-md-12 mb-4 mt-4 p-0 d-none">
			<a class="btn btn-warning w-100" href="/sistema/estadocuentalast#estado-cuenta" role="button">
				Ver Estado de Cuenta del Mes Anterior (<?= $this->mesAnterior ?>)
			</a>
		</div>
		<div class="col-md-12">
			<table class="table">
				<thead class="thead-dark">
					<tr>
						<th scope="col" colspan=10>
							<h4 class="m-0 text-center">INFORMACIÓN DE AHORROS</h4>
						</th>
					</tr>
					<thead>
						<tr>
							<th scope="col" style="font-size: 16px">Codigo de Ahorro</th>
							<th scope="col" style="font-size: 16px">Ahorro</th>
							<th scope="col" style="font-size: 16px">Fecha inicial</th>
							<th scope="col" style="font-size: 16px">Fecha Vencimiento</th>
							<th scope="col" style="font-size: 16px">Plazo</th>
							<th scope="col" style="font-size: 16px">Interes</th>
							<th scope="col" style="font-size: 16px">Cuota</th>
							<th scope="col" style="font-size: 16px">Capital</th>
							<th scope="col" style="font-size: 16px">Rendimiento</th>
							<th scope="col" style="font-size: 16px">Saldo Total</th>
						</tr>
					</thead>
				</thead>
				<tbody>
					<?php $saldo = 0; ?>

					<?php foreach ($this->ahorros as $key => $value) { ?>
						<tr align="center">
							<td><?php echo $value->ahorro ?></td>
							<td><?php echo $value->descripcion ?></td>
							<td><?php echo $value->fecha_inicial ?></td>
							<td><?php echo $value->fecha_vence ?></td>
							<td><?php echo $value->plazo ?></td>
							<td><?php if ($value->interes != 0) {
								echo $value->interes . "%";
							} ?></td>
							<td><?php if ($value->cuota != 0) {
								echo "$" . number_format((double) $value->cuota);
							} ?></td>
							<td><?php if ($value->capital != 0) {
								echo "$" . number_format((double) $value->capital);
							} ?></td>
							<td><?php if ($value->rendimiento != 0) {
								echo "$" . number_format((double) $value->rendimiento);
							} ?></td>
							<td><?php if ($value->saldo_total != "") {
								echo "$" . number_format((double) $value->saldo_total);
							} ?></td>
						</tr>
						<?php $saldo = $saldo + $value->saldo_total ?>
					<?php } ?>
					<tr align="center">
						<td> <strong>Total</strong></td>
						<td></td>
						<td></td>
						<td></td>
						<td></td>
						<td></td>
						<td></td>
						<td></td>
						<td></td>
						<td><?php if ($saldo != 0) {
							echo "$" . number_format((double) ($saldo));
						} ?></td>
					</tr>
				</tbody>
			</table>
		</div>

		<div class="col-md-12">
			<table class="table">
				<thead class="thead-dark">
					<tr>
						<th scope="col" colspan=6>
							<h4 class="m-0 text-center">INFORMACIÓN DE APORTES</h4>
						</th>
					</tr>
					<thead>
						<tr>
							<th scope="col" style="font-size: 16px">Cuota mes</th>
							<th scope="col" style="font-size: 16px">Saldo aporte</th>
							<th scope="col" style="font-size: 16px">Saldo ahorro</th>
							<th scope="col" style="font-size: 16px">Revalorización</th>
							<th scope="col" style="font-size: 16px">Int. Ahorro</th>
							<th scope="col" style="font-size: 16px">Saldo total</th>

						</tr>
					</thead>
				</thead>
				<tbody>
					<?php $saldo = 0; ?>

					<?php foreach ($this->aportes as $key => $value) { ?>
						<tr align="center">

							<td><?php if ($value->cuota_mes != 0) {
								echo "$" . number_format((double) $value->cuota_mes);
							} ?></td>
							<td><?php if ($value->sal_aportes != 0) {
								echo "$" . number_format((double) $value->sal_aportes);
							} ?></td>
							<td><?php if ($value->sal_ahop != 0) {
								echo "$" . number_format((double) $value->sal_ahop);
							} ?></td>
							<td><?php if ($value->revalorizacion != 0) {
								echo "$" . number_format((double) $value->revalorizacion);
							} ?></td>
							<td><?php if ($value->int_ahorro != 0) {
								echo "$" . number_format((double) $value->int_ahorro);
							} ?></td>
							<td><?php if ($value->saldo_total != "") {
								echo "$" . number_format((double) $value->saldo_total);
							} ?></td>
						</tr>
						<?php $saldo = $saldo + $value->saldo_total ?>
					<?php } ?>
					<tr align="center">
						<td> <strong>Total</strong></td>
						<td></td>
						<td></td>
						<td></td>
						<td></td>
						<td><?php if ($saldo != "") {
							echo "$" . number_format((double) ($saldo));
						} ?></td>
					</tr>
				</tbody>
			</table>
		</div>


		<div class="col-md-12">
			<table class="table">
				<thead class="thead-dark">
					<tr>
						<th scope="col" colspan="12">
							<h4 class="m-0 text-center">INFORMACIÓN DE CARTERA</h4>
						</th>
					</tr>
					<thead>
						<tr>
							<th scope="col" style="font-size: 16px">Pagare</th>
							<th scope="col" style="font-size: 16px">Línea</th>
							<th scope="col" style="font-size: 16px">Tasa</th>
							<th scope="col" style="font-size: 16px">Monto</th>
							<th scope="col" style="font-size: 16px">Plazo</th>
							<th scope="col" style="font-size: 16px">Ctas pendientes</th>
							<th scope="col" style="font-size: 16px">Fecha desembolso</th>
							<th scope="col" style="font-size: 16px">Fecha prox pago</th>
							<th scope="col" style="font-size: 16px">Fecha vence</th>
							<th scope="col" style="font-size: 16px">Cuota</th>
							<th scope="col" style="font-size: 16px">Saldo actual</th>
							<th scope="col" style="font-size: 16px">Dias de mora</th>
						</tr>
					</thead>
				</thead>
				<tbody>
					<?php $cuota = 0; ?>
					<?php $saldocapital = 0; ?>
					<?php $saldototal = 0; ?>


					<?php foreach ($this->cartera as $key => $value) { ?>
						<tr align="center">
							<td><?php echo $value->pagare ?></td>
							<td><?php echo $value->linea ?></td>
							<td><?php if ($value->tasa != 0) {
								echo $value->tasa . "%";
							} ?></td>
							<td><?php if ($value->monto != 0) {
								echo "$" . number_format((double) $value->monto);
							} ?></td>
							<td><?php echo $value->plazo ?></td>
							<td><?php echo $value->plazo-$value->ctas_pendientes ?></td>
							<td><?php echo $value->fcha_desembolso ?></td>
							<td><?php echo $value->fcha_proxpago ?></td>
							<td><?php echo $value->fecha_vence ?></td>
							<td><?php if ($value->cuota != 0) {
								echo "$" . number_format((double) $value->cuota);
							} ?></td>
							<td><?php if ($value->saldo_actual != 0) {
								echo "$" . number_format((double) $value->saldo_actual);
							} ?></td>
							<td>
								<?php if ($value->diasmora != 0) {
									echo "$" . number_format((double) $value->diasmora);
								} else {
									echo "0";
								} ?>
							</td>
						</tr>
						<?php $cuota = $cuota + $value->cuota ?>
						<?php $saldocapital = $saldocapital + $value->saldocapital ?>
						<?php $saldototal = $saldototal + (double) $value->saldo_actual ?>
					<?php } ?>

					<?php if (count($this->cartera) > 0) { ?>
						<tr>
							<td> <strong>Total</strong></td>
							<td></td>
							<td></td>
							<td></td>
							<td></td>
							<td></td>
							<td></td>
							<td></td>
							<td></td>
							<td></td>
							<td><?php
							echo $saldototal > 0 ? "$" . number_format((double) ($saldototal)) : "";
							?></td>
							<td></td>

						</tr>
					<?php } ?>

				</tbody>
			</table>
		</div>

		<div class="col-md-12">
			<table class="table">
				<thead class="thead-dark">
					<tr>
						<th scope="col" colspan=12>
							<h4 class="m-0 text-center">INFORMACIÓN DE SERVICIOS</h4>
						</th>
					</tr>
				</thead>
				<thead>
					<tr>
						<th scope="col" style="font-size: 16px">Contrato</th>
						<th scope="col" style="font-size: 16px">Linea</th>
						<th scope="col" style="font-size: 16px">Plazo</th>
						<th scope="col" style="font-size: 16px">Cuotas pendientes</th>
						<th scope="col" style="font-size: 16px">Monto</th>
						<th scope="col" style="font-size: 16px">Fecha desembolso</th>
						<th scope="col" style="font-size: 16px">Fecha prox pago</th>
						<th scope="col" style="font-size: 16px">Fecha vence</th>
						<th scope="col" style="font-size: 16px">Cuota</th>
						<th scope="col" style="font-size: 16px">Saldo actual</th>
						<th scope="col" style="font-size: 16px">Días mora</th>
					</tr>
				</thead>

				<tbody>
					<?php $saldoservicios = 0 ?>
					<?php foreach ($this->servicios as $key => $value) { ?>
						<tr align="center">
							<td><?php echo $value->contrato ?></td>
							<td><?php echo $value->linea ?></td>
							<td><?php echo $value->plazo ?></td>
							<td><?php echo $value->plazo-$value->ctas_pendientes ?></td>
							<td><?php if ($value->monto != "") {
								echo "$" . number_format((double) $value->monto);
							} ?></td>
							<td><?php echo $value->fcha_desembolso ?></td>
							<td><?php echo $value->fcha_proxpago ?></td>
							<td><?php echo $value->fcha_vence ?></td>
							<td><?php if ($value->cuota != 0) {
								echo "$" . number_format((double) $value->cuota);
							} ?></td>
							<td><?php if ($value->saldo_actual != 0) {
								echo "$" . number_format((double) $value->saldo_actual);
							} ?></td>
							<td>
								<?php if ($value->diasmora != 0) {
									echo "$" . number_format((double) $value->diasmora);
								} else {
									echo "0";
								} ?>
							</td>


							<?php $saldoservicios = $saldoservicios + $value->saldo ?>
						<tr>
						<?php } ?>
						<!--
						<tr>
							<td> <strong>Total</strong></td>
							<td></td>
							<td></td>
							<td></td>
							<td><?php if ($saldoservicios != 0) {
								echo "$" . number_format((double) ($saldoservicios));
							} ?></td>
						</tr>
						-->
				</tbody>
			</table>
		</div>
		<div class="col-md-12 mb-4 mt-4 p-0">
			<a class="btn btn-warning w-100" href="/sistema/estadocuentalast" role="button">
				Ver Estado de Cuenta del Mes Anterior
			</a>
		</div>
	</div>
</div>
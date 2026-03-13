<div>
	<table>
		<tr>
			<td>
				<img src="/skins/page/images/logo.png" height="60">
			</td>
			<td>
				<div align="right">
					<strong>
						<br><br>
						Fondo de empleados de<br>
						Braun Medical<br>
					</strong>
				</div>
			</td>
		</tr>
	</table>
</div>

<h3> Estado de cuenta del mes <?= $this->mesImprimir == 1 ? $this->mes : $this->mesAnterior ?></h3>
<div style="border-top:1px solid #000000;">
	<br>
	<table cellpadding="0" border="0" width="100%">
		<tr>
			<td>
				<div><strong>NOMBRE:</strong> <?php echo $this->user->user_names; ?></div>
				<div><strong>CEDULA:</strong> <?php echo $this->user->user_cedula; ?></div>
				<div><strong>FECHA:</strong> <?php echo date('d-m-Y'); ?></div>
			</td>
			<td>
				<div><strong>EMPRESA:</strong> <?php echo $this->user->user_empresa; ?></div>
				<div><strong>FECHA DE AFILIACIÓN:</strong> <?php echo $this->user->user_fecha_afiliacion; ?></div>
			</td>
		</tr>
	</table>
</div>
<table class="tabla" cellpadding="0" cellspacing="1.3" align="center" border="0" width="100%"
	style="border-color: #ffffff; font-size:7px">
	<tr>
		<th colspan="10" style="background-color:#1C542A; color: #ffffff; font-size:8px;" align="center">
			<b><br>INFORMACION DE AHORROS<br></b>
		</th>
	</tr>


	<tr style="background-color:#DCDCDC; color: #000000; font-size:8px; " width="100%">
		<th width="10%">
			<div><br><strong>Codigo de Ahorro</strong><br></div>
		</th>
		<th width="10%">
			<div><br><strong>Ahorro</strong><br></div>
		</th>
		<th width="10%">
			<div><br><strong>Fecha inicial</strong><br></div>
		</th>
		<th width="10%">
			<div><br><strong>Fecha Vencimiento</strong><br></div>
		</th>
		<th width="10%">
			<div><br><strong>Plazo</strong><br></div>
		</th>
		<th width="10%">
			<div><br><strong>Interes</strong><br></div>
		</th>
		<th width="10%">
			<div><br><strong>Cuota</strong><br></div>
		</th>
		<th width="10%">
			<div><br><strong>Capital</strong><br></div>
		</th>
		<th width="10%">
			<div><br><strong>Rendimiento</strong><br></div>
		</th>
		<th width="10%">
			<div><br><strong>Saldo Total</strong><br></div>
		</th>
	</tr>

	<tbody>
		<?php $saldo = 0; ?>
		<?php foreach ($this->ahorros as $key => $value) { ?>
			<tr cellpadding="3" style="background-color: #E9E9E9; color: #000; font-size:6px;">
				<td>
					<div><br><?php echo $value->ahorro ?><br></div>
				</td>
				<td>
					<div><br><?php echo $value->descripcion ?><br></div>
				</td>
				<td>
					<div><br><?php echo $value->fecha_inicial ?><br></div>
				</td>
				<td>
					<div><br><?php echo $value->fecha_vence ?><br></div>
				</td>
				<td>
					<div><br><?php echo $value->plazo ?><br></div>
				</td>
				<td>
					<div><br><?php if ($value->interes != 0) {
											echo "$" . number_format((float) $value->interes);
										} ?><br></div>
				</td>
				<td>
					<div><br><?php if ($value->cuota != 0) {
											echo "$" . number_format((float) $value->cuota);
										} ?><br></div>
				</td>
				<td>
					<div><br><?php if ($value->capital != 0) {
											echo "$" . number_format((float) $value->capital);
										} ?><br></div>
				</td>
				<td>
					<div><br><?php if ($value->rendimiento != 0) {
											echo "$" . number_format((float) $value->rendimiento);
										} ?><br></div>
				</td>
				<td>
					<div><br><?php if ($value->saldo_total != 0) {
											echo "$" . number_format((float) $value->saldo_total);
										} ?><br></div>
				</td>
			</tr>
			<?php $saldo = $saldo + $value->saldo_total ?>
		<?php } ?>
		<tr cellpadding="3" style="background-color: #E9E9E9; color: #000; font-size:6px;">
			<td>
				<div><br><strong>Total</strong><br></div>
			</td>
			<td>
				<div><br><strong></strong><br></div>
			</td>
			<td>
				<div><br><strong></strong><br></div>
			</td>
			<td>
				<div><br><strong></strong><br></div>
			</td>
			<td>
				<div><br><strong></strong><br></div>
			</td>
			<td>
				<div><br><strong></strong><br></div>
			</td>
			<td>
				<div><br><strong></strong><br></div>
			</td>
			<td>
				<div><br><strong></strong><br></div>
			</td>
			<td>
				<div><br><strong></strong><br></div>
			</td>
			<!--
			<td>
				<div><br><strong></strong><br></div>
			</td>
			-->
			<td>
				<div><br><strong><?php if ($saldo != 0) {
														echo "$" . number_format((float) ($saldo));
													} ?></strong><br></div>
			</td>
		</tr>
	</tbody>
</table>

<table>
	<tr>
		<td>
		</td>
	</tr>
</table>

<table class="tabla" cellpadding="0" cellspacing="1.3" align="center" border="0" width="100%"
	style="border-color: #ffffff; font-size:7px">
	<tr>
		<th colspan="6" style="background-color:#1C542A; color: #ffffff; font-size:8px;" align="center">
			<b><br>INFORMACION DE APORTES<br></b>
		</th>
	</tr>


	<tr style="background-color:#DCDCDC; color: #000000; font-size:8px; " width="100%">
		<th width="16.6%">
			<div><br><strong>Cuota mes</strong><br></div>
		</th>
		<th width="16.6%">
			<div><br><strong>Saldo aporte</strong><br></div>
		</th>
		<th width="16.6%">
			<div><br><strong>Saldo ahorro</strong><br></div>
		</th>
		<th width="16.6%">
			<div><br><strong>Revalorización</strong><br></div>
		</th>
		<th width="16.6%">
			<div><br><strong>Int. Ahorro</strong><br></div>
		</th>
		<th width="16.6%">
			<div><br><strong>Saldo total</strong><br></div>
		</th>
	</tr>

	<tbody>
		<?php $saldo = 0; ?>
		<?php foreach ($this->aportes as $key => $value) { ?>
			<tr cellpadding="3" style="background-color: #E9E9E9; color: #000; font-size:6px;">
				<td>
					<div><br><?php if ($value->cuota_mes != 0) {
											echo "$" . number_format((float) $value->cuota_mes);
										} ?><br></div>
				</td>
				<td>
					<div><br><?php if ($value->sal_aportes != 0) {
											echo "$" . number_format((float) $value->sal_aportes);
										} ?><br></div>
				</td>
				<td>
					<div><br><?php if ($value->sal_ahop != 0) {
											echo "$" . number_format((float) $value->sal_ahop);
										} ?><br></div>
				</td>
				<td>
					<div><br><?php if ($value->revalorizacion != 0) {
											echo "$" . number_format((float) $value->revalorizacion);
										} ?><br></div>
				</td>
				<td>
					<div><br><?php if ($value->int_ahorro != 0) {
											echo "$" . number_format((float) $value->int_ahorro);
										} ?><br></div>
				</td>
				<td>
					<div><br><?php if ($value->saldo_total != 0) {
											echo "$" . number_format((float) $value->saldo_total);
										} ?><br></div>
				</td>
			</tr>
			<?php $saldo = $saldo + $value->saldo_total ?>
		<?php } ?>
		<tr cellpadding="3" style="background-color: #E9E9E9; color: #000; font-size:6px;">
			<td>
				<div><br><strong>Total</strong><br></div>
			</td>
			<td>
				<div><br><strong></strong><br></div>
			</td>
			<td>
				<div><br><strong></strong><br></div>
			</td>
			<td>
				<div><br><strong></strong><br></div>
			</td>
			<td>
				<div><br><strong></strong><br></div>
			</td>
			<td>
				<div><br><strong><?php if ($saldo != 0) {
														echo "$" . number_format((float) ($saldo));
													} ?></strong><br></div>
			</td>
		</tr>
	</tbody>
</table>

<table>
	<tr>
		<td>
		</td>
	</tr>
</table>

<table class="tabla" cellpadding="0" cellspacing="1.3" align="center" border="0" width="100%"
	style="border-color: #ffffff; font-size:7px">
	<tr>
		<th colspan="12" style="background-color:#1C542A; color: #ffffff; font-size:8px;" align="center">
			<b><br>INFORMACION CARTERA<br></b>
		</th>
	</tr>


	<tr style="background-color:#DCDCDC; color: #000000; font-size:8px; " width="100%">
		<th width="8.3%">
			<div><br><strong>Pagare</strong><br></div>
		</th>
		<th width="8.3%">
			<div><br><strong>Línea</strong><br></div>
		</th>
		<th width="8.3%">
			<div><br><strong>Tasa</strong><br></div>
		</th>
		<th width="8.3%">
			<div><br><strong>Monto</strong><br></div>
		</th>
		<th width="8.3%">
			<div><br><strong>Plazo</strong><br></div>
		</th>
		<th width="8.3%">
			<div><br><strong>Ctas pendientes</strong><br></div>
		</th>
		<th width="8.3%">
			<div><br><strong>Fecha desembolso</strong><br></div>
		</th>
		<th width="8.3%">
			<div><br><strong>Fecha prox pago</strong><br></div>
		</th>
		<th width="8.3%">
			<div><br><strong>Fecha vence</strong><br></div>
		</th>
		<th width="8.3%">
			<div><br><strong>Cuota</strong><br></div>
		</th>
		<th width="8.3%">
			<div><br><strong>Saldo actual</strong><br></div>
		</th>
		<th width="8.3%">
			<div><br><strong>Dias de mora</strong><br></div>
		</th>
	</tr>

	<tbody>
		<?php $cuota = 0; ?>
		<?php $saldocapital = 0; ?>
		<?php $saldototal = 0; ?>
		<?php foreach ($this->cartera as $key => $value) { ?>
			<tr cellpadding="3" style="background-color: #E9E9E9; color: #000; font-size:6px;">
				<td>
					<div><br><?php echo $value->pagare ?><br></div>
				</td>
				<td>
					<div><br><?php echo $value->linea ?><br></div>
				</td>
				<td>
					<div><br><?php if ($value->tasa != 0) {
											echo "$" . number_format((float) $value->tasa);
										} ?><br></div>
				</td>
				<td>
					<div><br><?php if ($value->monto != 0) {
											echo "$" . number_format((float) $value->monto);
										} ?><br></div>
				</td>
				<td>
					<div><br><?php echo $value->plazo ?><br></div>
				</td>
				<td>
					<div><br><?php echo $value->ctas_pendientes ?><br></div>
				</td>
				<td>
					<div><br><?php echo $value->fcha_desembolso ?><br></div>
				</td>
				<td>
					<div><br><?php echo $value->fcha_proxpago ?><br></div>
				</td>
				<td>
					<div><br><?php echo $value->fecha_vence ?><br></div>
				</td>
				<td>
					<div><br><?php if ($value->cuota != 0) {
											echo "$" . number_format((float) $value->cuota);
										} ?><br></div>
				</td>

				<td>
					<div><br><?php if ($value->saldo_actual != 0) {
											echo "$" . number_format((float) $value->saldo_actual);
										} ?><br></div>
				</td>

				<td>
					<div><br><?php if ($value->diasmora != 0) {
											echo "$" . number_format((float) $value->diasmora);
										} ?><br></div>
				</td>

			</tr>
			<?php $cuota = $cuota + $value->cuota ?>
			<?php $saldocapital = $saldocapital + $value->saldocapital ?>
			<?php $saldototal = $saldototal + $value->saldototal ?>
		<?php } ?>
		<!--
		<tr cellpadding="3" style="background-color: #E9E9E9; color: #000; font-size:6px;">
			<td>
				<div><br><strong>Total</strong><br></div>
			</td>
			<td>
				<div><br><strong></strong><br></div>
			</td>
			<td>
				<div><br><strong></strong><br></div>
			</td>
			<td>
				<div><br><strong><?php if ($cuota != 0) {
														echo "$" . number_format((float) ($cuota));
													} ?></strong><br></div>
			</td>
			<td>
				<div><br><strong></strong><br></div>
			</td>
			<td>
				<div><br><strong></strong><br></div>
			</td>
			<td>
				<div><br><strong></strong><br></div>
			</td>
			<td>
				<div><br><strong></strong><br></div>
			</td>
			<td>
				<div><br><strong><?php if ($saldocapital != 0) {
														echo "$" . number_format((float) ($saldocapital));
													} ?></strong><br></div>
			</td>
			
			<td>
				<div><br><strong><?php if ($saldototal != 0) {
														echo "$" . number_format((float) ($saldototal));
													} ?></strong><br></div>
			</td>
			
		</tr>
		-->
	</tbody>
</table>

<table>
	<tr>
		<td>
		</td>
	</tr>
</table>

<table class="tabla" cellpadding="0" cellspacing="1.3" align="center" border="0" width="100%"
	style="border-color: #ffffff; font-size:7px">
	<tr width="100%">
		<th colspan="7" style="background-color:#1C542A; color: #ffffff; font-size:8px;" align="center">
			<b><br>INFORMACIÓN DE SERVICIOS<br></b>
		</th>
	</tr>


	<tr style="background-color:#DCDCDC; color: #000000; font-size:8px; " width="100%">
		<th width="8.3%">
			<div><br><strong>Contrato</strong><br></div>
		</th>
		<th width="8.3%">
			<div><br><strong>Linea</strong><br></div>
		</th>
		<th width="8.3%">
			<div><br><strong>Tasa</strong><br></div>
		</th>
		<th width="8.3%">
			<div><br><strong>Plazo</strong><br></div>
		</th>
		<th width="8.3%">
			<div><br><strong>Cuotas pendientes</strong><br></div>
		</th>
		<th width="8.3%">
			<div><br><strong>Monto</strong><br></div>
		</th>
		<th width="8.3%">
			<div><br><strong>Fecha desembolso</strong><br></div>
		</th>
		<th width="8.3%">
			<div><br><strong>Fecha prox pago</strong><br></div>
		</th>
		<th width="8.3%">
			<div><br><strong>Fecha vence</strong><br></div>
		</th>
		<th width="8.3%">
			<div><br><strong>Cuota</strong><br></div>
		</th>
		<th width="8.3%">
			<div><br><strong>Saldo actual</strong><br></div>
		</th>
		<th width="8.3%">
			<div><br><strong>Días mora</strong><br></div>
		</th>
	</tr>

	<tbody>
		<?php foreach ($this->servicios as $key => $value) { ?>
			<tr cellpadding="3" style="background-color: #E9E9E9; color: #000; font-size:6px; "  width="100%">
				<td>
					<div><br><?php echo $value->contrato ?><br></div>
				</td>
				<td>
					<div><br><?php echo $value->linea ?><br></div>
				</td>
				<td>
					<div><br><?php echo $value->tasa != 0 ? $value->tasa."%" : "0" ?><br></div>
				</td>
				<td>
					<div><br><?php echo $value->plazo ?><br></div>
				</td>
				<td>
					<div><br><?php echo $value->ctas_pendientes ?><br></div>
				</td>
				<td>
					<div><br><?php if ($value->monto != 0) {
											echo "$" . number_format((float) $value->monto);
										} ?><br></div>
				</td>
				<td>
					<div><br><?php echo $value->fcha_desembolso ?><br></div>
				</td>
				<td>
					<div><br><?php echo $value->fcha_proxpago ?><br></div>
				</td>
				<td>
					<div><br><?php echo $value->fcha_vence ?><br></div>
				</td>
				<td>
					<div><br><?php if ($value->cuota != 0) {
											echo "$" . number_format((float) $value->cuota);
										} ?><br></div>
				</td>
				<td>
					<div><br><?php if ($value->saldo_actual != 0) {
											echo "$" . number_format((float) $value->cuota);
										} ?><br></div>
				</td>
				<td>
					<div><br><?php echo $value->diasmora ?><br></div>
				</td>
			</tr>
		<?php } ?>
	</tbody>
</table>
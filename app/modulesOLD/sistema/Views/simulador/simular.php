<h2 class="titulo-azul-pequenio">Resultado Simulación de Credito <?php if ($this->tipo == 1) { echo "Amortizacion Cuota Fija";} else { echo "Amortizacion Cuota Variable";}?></h2>
<div class="simulador">
    <div class="row descripcion">
        <div class="col-sm-4 col-md-2">
            <div align="center"><strong>Fecha de Inicio</strong></div>
            <div align="center"><?php echo $this->fecha; ?></div>
        </div>
        <div class="col-sm-4 col-md-2">
            <div align="center"><strong>Linea</strong></div>
            <div align="center"><?php echo $this->linea; ?></div>
        </div>
        <div class="col-sm-4 col-md-2">
            <div align="center"><strong><?php if ($this->tipo == 1) { echo "Valor Cuotas";} else { echo "Valor Primera Cuota";}?></strong> </div>
            <div align="center">$<?php echo  number_format($this->cuotas['valor_cuota']); ?></div>
        </div>
        <div class="col-sm-4 col-md-2">
            <div align="center"><strong>Interes</strong></div>
            <div align="center"><?php echo $this->interes; ?>%</div>
        </div>
        <div class="col-sm-4 col-md-2">
            <div align="center"><strong>Valor Solicitado</strong></div>
            <div align="center">$<?php echo number_format($this->valor); ?></div>
        </div>
        <div class="col-sm-4 col-md-2">
            <div align="center"><strong>Plazo</strong></div>
            <div align="center"><?php echo $this->plazo; ?> <?php if($this->plazo>1){ ?>Meses <?php } else { ?> Mes <?php } ?></div>
        </div>
    </div>
    <?php if ($this->extraordinarias): ?>
        <div class="titulo-simulador" align="left">Cuotas Extraordinarias</div>
        <table align="center" width="100%" cellspacing="1" cellpadding="4" class="table table-bordered table-hover tabla-simulador table-striped">
            <thead>
                <tr class="text-center">
                    <td>No.</td>
                    <td>Mes</td>
                    <td>Valor</td>
                    <td>Fecha</td>
                    <td>Valor Presente</td>
                </tr>
            </thead>
            <tbody>
                <?php $count=1; ?>
                <?php foreach ($this->extraordinarias['cuotas'] as $key => $value): ?>
                    <tr>
                        <td class="text-center"><?php echo $count; ?></td>
                        <td class="text-center"><?php echo $key; ?></td>
                        <td class="text-right">$<?php echo number_format($value['valor']); ?></td>
                        <td class="text-center"><?php echo $value['fecha']; ?></td>
                        <td class="text-right">$<?php echo number_format($value['valor_presente']); ?></td>
                    </tr>
                    <?php $count++; ?>
                <?php endforeach ?>
            </tbody>
        </table>
    <?php endif ?>
    <div class="titulo-simulador" align="left">Plan de Amortización</div>
     <table align="center" width="100%" cellspacing="1" cellpadding="4" class="table table-bordered table-hover tabla-simulador table-striped">
        <thead>
            <tr class="text-center">
                <td>No.</td>
                <td>Fecha</td>
                <td>Intereses</td>
                <td>Abono Capital</td>
                <td>Abono Extraordinario</td>
                <td>Cuota</td>
                <td>Saldo</td>
            </tr>
        </thead>
        <tbody>
            <?php $count=1; ?>
            <?php foreach ($this->cuotas['cuotas'] as $key => $value): ?>
                <tr class="text-center">
                    <td><?php echo $count; ?></td>
                    <td><?php echo $value['fecha']; ?></td>
                    <td class="text-right">$<?php echo number_format($value['interes']); ?></td>
                    <td class="text-right">$<?php echo number_format($value['abono']); ?></td>
                    <td class="text-right">$<?php echo number_format($value['abonoextra']); ?></td>
                    <td class="text-right">$<?php echo number_format($value['cuota']); ?></td>
                    <td class="text-right">$<?php echo number_format($value['saldo']); ?></td>
                </tr>
                <?php $count++; ?>
            <?php endforeach ?>
        </tbody>
    </table>
 </div>
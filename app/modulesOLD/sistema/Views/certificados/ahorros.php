<div>
    <table>
        <tr>
            <td>
                <br>
                <br>
                <br>NIT: XXX.XXX.XXX-X<br>Teléfono: (+57)320 8320 ext 3031/3032/<br>Transversal 5 No 42A - 65 2 piso,
                edificio Iemanya<br>www.fej.com.co
            </td>
            <td>
                <div align="right">
                    <img src="/skins/page/images/logo.png" height="50">

                </div>
            </td>
        </tr>
    </table>
</div>

<div>
    <br>
    <br>
    <table cellpadding="0" border="0" width="100%" align="center">
        <h2>EL FONDO DE EMPLEADOS DE LA PONTIFICA DE LA UNIVERSIDAD JAVERIANA<br>NIT. XXX.XXX.XXX-X<br><br>CERTIFICA
        </h2>

    </table>
    <table cellpadding="0" border="0" width="100%" align="justify" style="font-size:13px">
        <p>Que el señor (a) <?php echo $_POST["asociado"]?>, identificado(a) con cédula de ciudadanía No.
            <?php echo $this->ibasica->cedula; ?>, se
            encuentra asociado a nuestra entidad y actualmente presenta el siguiente saldo de ahorro:
        </p>

        <table style="width:100%" border="1" cellpadding="4">
            <tr style="font-weight:bold; text-align:center">
                <th>Modalidad</th>
                <th>Saldo</th>
            </tr>
            <?php $saldoahorros=0 ?>
            <?php foreach($this->ahorros as $key => $value){?>
            <tr>
            
                <td><?php echo $value->tipoahorro ?></td>
                
                <td><span><?php echo $value->saldo2 ?> </span> ($ <?php echo number_format($value->saldo,0,",",".") ?>)</td>
                <?php $saldoahorros=$saldoahorros+$value->saldo ?>
            </tr>
            <?php } ?>
            <tr>
                <td>Saldo Total</td>
                <td colspan="2" align="center"><div><span><?php echo $value->total ?> </span>($ <?php echo number_format((double) ($saldoahorros)) ?>)</div></td>
            </tr>
        </table>

        <p>La presente se expide a solicitud del interesado(a) y en constancia se firma en la ciudad de Bogotá D.C., a
            los
            <?php echo date('d');?> días del mes de <?php 
			setlocale(LC_TIME, "spanish");
			echo strftime("%B");?> de <?php echo date("Y"); ?>
        </p>
        <tr>
            <td>

            </td>
        </tr>
        <tr>
            <td>

            </td>
        </tr>





    </table>
    <table cellpadding="0" border="0" width="100%" align="justify" style="font-size:13px">
        <span>Cordialmente,</span>
        <br>
        <br>
        <br>
        <br>
        <br>
        <br>
        <br>
        <br>
        <strong>Nombre</strong><br>
        <span>Gerente Fondo de Empleados FEJ</span>
    </table>

</div>
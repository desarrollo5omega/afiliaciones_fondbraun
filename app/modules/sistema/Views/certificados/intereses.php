<div>
    <table>
        <tr>
            <td>
                <br>
                <br>
                <br>NIT: 860.516.532-2<br>Teléfono: (+57)320 8320 ext 3031/3032/<br>Transversal 5 No 42A - 65 2 piso,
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
        <h2>EL FONDO DE EMPLEADOS DE LA PONTIFICA DE LA UNIVERSIDAD JAVERIANA<br>NIT. 860.516.532-2<br><br>CERTIFICA
        </h2>

    </table>
    <table cellpadding="0" border="0" width="100%" align="justify" style="font-size:13px">
        <p>Que el señor (a) <?php echo $_POST["asociado"]?>, identificado(a) con cédula de ciudadanía No.
            <?php echo $this->ibasica->cedula; ?>, se
            encuentra asociado a nuestra entidad y actualmente presenta los siguientes intereses sobre los ahorros:
        </p>

        <table class="tabla" cellpadding="0" cellspacing="1.3" align="center" border="0" width="100%"
        style="border-color: #ffffff; font-size:7px">
        <tr>
            <th colspan="3" style="background-color:#1D266C; color: #ffffff; font-size:8px;" align="center">
                <b><br>Información de Intereses <br></b>
            </th>
        </tr>


        <tr style="background-color:#DCDCDC; color: #000000; font-size:6px; " width="100%">
            <th width="33.3%">
                <div><strong>Modalidad</strong><br></div>
            </th>
            <th width="33.3%">
                <?php $mes = date('n'); ?>
                <div><strong>Rendimientos 
                    <?php 
                        if($mes == 10 || $mes == 11 || $mes == 12){
                            echo "Septiembre";
                        } else if ($mes == 1 || $mes == 2 || $mes == 3){
                            echo "Diciembre";
                        } else if ($mes == 4 || $mes == 5 || $mes == 6){
                            echo "Marzo";
                        } else if ($mes == 7 || $mes == 8 || $mes == 9){
                            echo "Junio";
                        }
                    ?>
                </strong><br></div>
            </th>
            <th width="33.3%">
                <div><strong>Acumulado</strong><br></div>
            </th>
        </tr>

        <tbody>
            

            <?php foreach ($this->bf as $key => $value) { ?>
            <tr cellpadding="3" style="background-color: #E9E9E9; color: #000; font-size:6px;">
                <td>
                    <div>Beneficios Flexibles<br></div>
                </td>
                <td>
                    <div>
                        <?php if($value->corte != 0){ echo "$".number_format((double) $value->acumulado); }?><br>
                    </div>
                </td>
                <td>
                    <div>
                        <?php if($value->acumulado != 0){ echo "$".number_format((double) $value->acumulado); }?><br>
                    </div>
                </td>
            </tr>
            <?php } ?>


            <?php foreach ($this->fj as $key => $value) { ?>
            <?php if($value->retencionahorros != 0){ ?>
            <tr cellpadding="3" style="background-color: #E9E9E9; color: #000; font-size:6px;">
                <td>
                    <div>Fondo de Empleados<br></div>
                </td>
                <td>
                    <div>
                        <?php if($value->corte != 0){ echo "$".number_format((double) $value->corte); }?><br>
                    </div>
                </td>
                <td>
                    <div>
                        <?php if($value->acumulado != 0){ echo "$".number_format((double) $value->acumulado); }?><br>
                    </div>
                </td>
            </tr>
            <?php } ?>
            <?php } ?>
            
            
            

            <?php foreach ($this->fv as $key => $value) { ?>
            
            <tr cellpadding="3" style="background-color: #E9E9E9; color: #000; font-size:6px;">
                <td>
                    <div>Fonvivienda<br></div>
                </td>
                <td>
                    <div>
                        <?php if($value->corte != 0){ echo "$".number_format((double) $value->corte); }?><br>
                    </div>
                </td>
                <td>
                    <div>
                        <?php if($value->acumulado != 0){ echo "$".number_format((double) $value->acumulado); }?><br>
                    </div>
                </td>
            </tr>
            <?php } ?>
            
        </tbody>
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
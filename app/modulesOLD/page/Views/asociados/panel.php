<div class="container py-5">

    <div class="row">
        <div class="col-md-9">
            <h2 class="texto-azul mb-4">REVALORIZACIÓN DE APORTES</h2>
        </div>
        <div class="col-md-3 text-right"><a href="/page/login/logout" class="btn btn-azul"><i
                    class="fa fa-arrow-left mr-2" aria-hidden="true"></i>Salir</a></div>

        <div class="col-md-12">
            <p>
                Señor (a) Asociado (a) <?= $this->rendimientos->nombre;?> el valor de su revalorización de aportes autorizado por asamblea correspondiente al año:
                <br>
                2019 es de $<?= number_format($this->rendimientos->revalorizacion_2019);?><br>
                2020 es de $<?= number_format($this->rendimientos->revalorizacion_2020);?><br>
                <?php $total_revalorizacion=$this->rendimientos->revalorizacion_2020+$this->rendimientos->revalorizacion_2019;?>
                <strong>Total de la revalorizacion:</strong> $<?= number_format($total_revalorizacion);?>


            </p>
            <p>Solo se realizaran abonos en cuenta por valores superiores a $50.000</p>
            <p> Por favor seleccione una de las siguientes opciones:</p>
            <form action="/page/asociados/enviorendimientos" class="my-4" id="rendimiento" method="post">
            <?php if($total_revalorizacion>=40000){?>
            <div class="form-check my-2">
                <input class="form-check-input" onchange="cradio(this)" type="radio" name="op" id="revalorizacion" value="1"  <?php if($this->rendimientos->valor_revalorizacion>=40000){ echo "required";}?>  >
                <label class="form-check-label" for="flexRadioDefault1">
                Giro de
                        Revalorización a su cuenta terminada en
                        <?= substr($this->rendimientos->cuenta_bancaria,-4);?>
                </label>
            </div>
            <?php } ?>
            <div class="form-check my-2 row d-flex">
            <div class="col-md-9">
                <input class="form-check-input" onchange="cradio(this)" type="radio" name="op" value="2" id="obligacion" <?php if($this->rendimientos->valor_revalorizacion<40000){ echo "required";}?>>
                <label class="form-check-label" for="flexRadioDefault2">
                Abonos a las
                        obligaciones de FEJ (Mencione el No de obligación a la cual desea que este recurso
                        sea abonado)
                </label>
                </div>
                <div class="col-md-3">
                <input type="number" id="num_obligacion" name="num_obligacion" class="form-control" placeholder="Número de obligacion">
                </div>
            </div>
            <div class="form-check my-2">
                <input class="form-check-input" onchange="cradio(this)" type="radio" name="op" id="abono" value=3>
                <label class="form-check-label" for="flexRadioDefault2">
                Abono a ahorros permanente
                </label>
            </div>
            <div>
            <input type="hidden" value="<?php echo $this->rendimientos->id?>" name="id">
            <button type="submit" class="btn btn-azul">Enviar</button>
            </div>
            </form>
            <p>
                Si realiza el proceso antes de las 12m su solicitud será procesada el mismo día, en caso contrario el
                valor de los recursos serán abonados al día siguiente hábil.
                <br>
                Cualquier inquietud puede resolverla al correo <a href="mailto:desarrollo1@omegawebsystems.com"
                    target="_blank">desarrollo1@omegawebsystems.com</a> o al celular <a
                    href="https://api.whatsapp.com/send?phone=573058907550">3058907550</a>.
            </p>
        </div>


    </div>
</div>
<div class="modal fade" id="error" tabindex="-1" role="dialog" aria-labelledby="firmaLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">

            <div class="modal-body text-center">
                <?php if($_GET['error'] ==0){?>
                La solicitud ha sido enviada correctamente.
                <?php }else{ ?>
                <span>Ha ocurrido un error al enviar la solicitud, intentelo de nuevo.</span>
                <?php }?>
            </div>

        </div>
    </div>
</div>
<script>
<?php if ($_GET['error']!="") {?>
$('#error').modal('show');
<?php } ?>
function cradio(a){
var id=a.id;
if(id=="obligacion"){
    $('#num_obligacion').prop('required',true);
}else{
    $('#num_obligacion').prop('required',false);
}

}
</script>
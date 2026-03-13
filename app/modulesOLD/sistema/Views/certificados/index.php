<div class="container solicitudcertificado py-5">
    <div class="row py-3">
    <div class="col-12 d-flex mb-3">
            <a href="/sistema/panel" class="btn-naranja"><i class="fa fa-arrow-left mr-2" aria-hidden="true"></i>Volver</a>
        </div>
        <div class="col-12">
            <div class="alert alert-primary" role="alert">
                Por favor completa el siguiente formulario.
            </div>
        </div>
        <form action="/sistema/certificados/insertSolicitudCertificado" method="post" enctype="multipart/form-data" data-toggle="validator" id="" class="m-auto">
        <table class="table table-striped table-hover tabla-res mx-auto table-bordered" style="width: 700px;">
            <thead>
                <tr>
                    <th scope="col" colspan=2>
                        <h4 class="m-0">Solicitud de certificados</h4>
                    </th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td> <strong>NOMBRE</strong></td>
                    <td><?php echo $_SESSION['kt_login_name'];?></td>
                    <input type="hidden" name="asociado" value="<?php echo $_SESSION['kt_login_name'];?>">
                </tr>
                <tr>
                    <td> <strong>TIPO CERTIFICADO</strong></td>
                    <td>
                    <div class="form-group">
                        <select class="form-control form-control-sm" name="certificado" id="certificado" required>
                            <option value="">Seleccione...</option>
                            <option value="1">Certificado de afiliación</option>
                            <option value="2">Certificado Tributario</option>
                            <option value="3">Certificado de Intereses</option>
                            <option value="4">Certificado de Ahorros y Aportes</option>
                        </select>
                        <div class="help-block with-errors"></div>
                    </div>
                    </td>
                </tr>

                <tr>
                    <td colspan="2">
                        <div class="d-flex justify-content-center align-items-center">
                            <button type="submit" name="enviar" id="enviar" class="btn btn-primary">ENVIAR</button>
                            <!-- <a href="/page/asociados/certificadoafiliacionpdf"  id="afiliacion" class="btn btn-primary d-none">DESCARGAR CERIFICADO</a> -->
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
        </form>
    </div>
</div>

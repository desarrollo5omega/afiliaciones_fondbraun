<div style="background: #77A53D; padding:50px;" align="center">
    <table  style="background: #FFFFFF;color:#00000; font-size:12px; font-family:Arial; padding:20px;" whitd="500">
        
        <tbody  align="left">
            <tr>
                <td colspan="2" align="center"><img src="http://<?php echo $_SERVER['HTTP_HOST']; ?>/skins/page/images/logo.png" alt=""> <br> </td>
            </tr>
            <tr>
            <tr>
                <th scope="row">Para ver la solucitud de crediagil en formato pdf, por favor hacer click <a href="https://www.crediciti.coop/page/crediagil/pdf?id=<?php echo $this->crediagil ?>">Aquí</a></th>
            </tr>
            <tr>
                <th scope="row">Fecha:</th>
                <td><?php echo $this->data["fecha"]; ?> </td>
            </tr>
            <tr>
                <th scope="row">Monto:</th>
                <td><?php echo $this->data["monto"]; ?> </td>
            </tr>
            <tr>
                <th scope="row">Extensión:</th>
                <td colspan="2">  <?php echo $this->data["extension"]; ?></td>
            </tr>
            <tr>
                <th scope="row">Plazo:</th>
                <td colspan="2"><?php echo $this->data["plazo"]; ?></td>
            </tr>
            <tr>
                <th scope="row">Nombre Completo:</th>
                <td colspan="2"><?php echo $this->data["nombre1"]; ?></td>
            </tr>
            <tr>
                <th scope="row" >Ubicación:</th>
                <td colspan="2"><?php echo $this->data["ubicacion"]; ?></td>
            </tr>
            <tr>
                <th scope="row" >Código de Nómina:</th>
                <td colspan="2"><?php echo $this->data["codigonomina"]; ?></td>
            </tr>
            <tr>
                <th scope="row" >Nombre</th>
                <td colspan="2"><?php echo $this->data["nombre2"]; ?></td>
            </tr>
            <tr>
                <th scope="row" >Cuenta:</th>
                <td colspan="2"><?php echo $this->data["cuenta"]; ?></td>
            </tr>
            <tr>
                <th scope="row" >Cédula:</th>
                <td colspan="2"><?php echo $this->data["cedula"]; ?></td>
            </tr>
            <tr>
                <th scope="row" >Autorización de Consulta y Reporte:</th>
                <td colspan="2"><?php echo $this->data["acepto"]; ?></td>
                <td colspan="2"><?php echo $this->data["noacepto"]; ?></td>
            </tr>
        </tbody>
    </table>
</div>
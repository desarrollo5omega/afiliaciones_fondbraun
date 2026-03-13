<div style="background: #77A53D; padding:50px;" align="center">
    <table  style="background: #FFFFFF;color:#00000; font-size:12px; font-family:Arial; padding:20px;" whitd="500">
        
        <tbody  align="left">
            <tr>
                <td colspan="2" align="center"><img src="http://<?php echo $_SERVER['HTTP_HOST']; ?>/skins/page/images/logo.png" alt=""> <br> </td>
            </tr>
            <tr>
            <tr>
                <th scope="row">Tipo de solicitud:</th>
                <td><?php echo $this->data["modificacionaportes_solicitud"]; ?> </td>
            </tr>
            <tr>
                <th scope="row">Ciudad:</th>
                <td><?php echo $this->data["modificacionaportes_ciudad"]; ?> </td>
            </tr>
            <tr>
                <th scope="row">Fecha:</th>
                <td colspan="2">  <?php echo $this->data["modificacionaportes_fecha"]; ?></td>
            </tr>
            <tr>
                <th scope="row">Aporte:</th>
                <td colspan="2"><?php echo $this->data["modificacionaportes_aporte"]; ?></td>
            </tr>
            <tr>
                <th scope="row" >Cédula:</th>
                <td colspan="2"><?php echo $this->data["modificacionaportes_documento"]; ?></td>
            </tr>
            <tr>
                <th scope="row" >Nombre:</th>
                <td colspan="2"><?php echo $this->data["modificacionaportes_nombre"]; ?></td>
            </tr>
            <tr>
                <th scope="row">Correo:</th>
                <td colspan="2"><?php echo $this->data["modificacionaportes_correo"]; ?></td>
            </tr>
            <tr>
                <th scope="row">Teléfono:</th>
                <td colspan="2"><?php echo $this->data["modificacionaportes_telefono"]; ?></td>
            </tr>
        </tbody>
    </table>
</div>
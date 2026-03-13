<div style="background: #77A53D; padding:50px;" align="center">
    <table  style="background: #FFFFFF;color:#00000; font-size:12px; font-family:Arial; padding:20px;" whitd="500">
        
        <tbody  align="left">
            <tr>
                <td colspan="2" align="center"><img src="http://<?php echo $_SERVER['HTTP_HOST']; ?>/skins/page/images/logo.png" alt=""> <br> </td>
            </tr>
            <tr>
            <tr>
                <th scope="row">Nombre:</th>
                <td><?php echo $this->data["inscripcionboleteria_nombre"]; ?> </td>
            </tr>
            <tr>
                <th scope="row">Documento:</th>
                <td><?php echo $this->data["inscripcionboleteria_documento"]; ?> </td>
            </tr>
            <tr>
                <th scope="row">Correo:</th>
                <td colspan="2">  <?php echo $this->data["inscripcionboleteria_correo"]; ?></td>
            </tr>
            <tr>
                <th scope="row">Teléfono:</th>
                <td colspan="2"><?php echo $this->data["inscripcionboleteria_telefono"]; ?></td>
            </tr>
            <tr> 
                <th scope="row" >Evento:</th>
                <td colspan="2"><?php echo $this->evento[$this->data["inscripcionboleteria_evento"]] ; ?></td>
            </tr>
            <tr>
                <th scope="row" >Tipo de Boletas:</th>
                <td colspan="2"><?php echo $this->boleta[$this->data["inscripcionboleteria_tipoboleta"]] ; ?></td>
            </tr>
            <tr>
                <th scope="row">Cantidad de Boletas:</th>
                <td colspan="2"><?php echo $this->data["inscripcionboleteria_cantidad"]; ?></td>
            </tr>
            <tr>
                <th scope="row">Sitio de Entrega:</th>
                <td colspan="2"><?php echo $this->data["inscripcionboleteria_direccion"]; ?></td>
            </tr>
        </tbody>
    </table>
</div>
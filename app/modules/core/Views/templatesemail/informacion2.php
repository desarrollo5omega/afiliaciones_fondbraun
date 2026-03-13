<div style="background: #77A53D; padding:50px;" align="center">
    <table  style="background: #FFFFFF;color:#00000; font-size:12px; font-family:Arial; padding:20px;" whitd="500">
        
        <tbody  align="left">
            <tr>
                <td colspan="2" align="center"><img src="http://<?php echo $_SERVER['HTTP_HOST']; ?>/skins/page/images/logo.png" alt=""> <br> </td>
            </tr>
            <tr>
            <tr>
                <th scope="row">Fecha:</th>
                <td><?php echo $this->data["fecha"]; ?> </td>
            </tr>
            <tr>
                <th scope="row">Nombres:</th>
                <td><?php echo $this->data["nombre"]; ?> </td>
            </tr>
            <tr>
                <th scope="row">Dirección:</th>
                <td colspan="2">  <?php echo $this->data["direccion"]; ?></td>
            </tr>
            <tr>
                <th scope="row">Telefono:</th>
                <td colspan="2"><?php echo $this->data["telefono"]; ?></td>
            </tr>
            <tr>
                <th scope="row">Celular:</th>
                <td colspan="2"><?php echo $this->data["celular"]; ?></td>
            </tr>
            <tr>
                <th scope="row" >Área:</th>
                <td colspan="2"><?php echo $this->data["area"]; ?></td>
            </tr>
            <tr>
                <th scope="row" >E-mail:</th>
                <td colspan="2"><?php echo $this->data["email"]; ?></td>
            </tr>
            <tr>
                <th scope="row" >Motivo</th>
                <td colspan="2"><?php echo $this->data["motivo"]; ?></td>
            </tr>
            <tr>
                <th scope="row" >Descripción:</th>
                <td colspan="2"><?php echo $this->data["descripcion"]; ?></td>
            </tr>
            <tr>
                <th scope="row" >Califique el Servicio:</th>
                <td colspan="2"><?php echo $this->data["excelente"]; ?></td>
                <td colspan="2"><?php echo $this->data["bueno"]; ?></td>
                <td colspan="2"><?php echo $this->data["regular"]; ?></td>
            </tr>
        </tbody>
    </table>
</div>
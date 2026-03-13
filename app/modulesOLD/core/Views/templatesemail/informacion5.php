<div style="background: #77A53D; padding:50px;" align="center">
    <table  style="background: #FFFFFF;color:#00000; font-size:12px; font-family:Arial; padding:20px;" whitd="500">
        
        <tbody  align="left">
            <tr>
                <th scope="row">Nombre:</th>
                <td><?php echo $this->data["inscripciones_nombre"]; ?> </td>
            </tr>
            <tr>
                <th scope="row">Documento:</th>
                <td><?php echo $this->data["inscripcion_documento"]; ?> </td>
            </tr>
            <tr>
                <th scope="row">Correo:</th>
                <td colspan="2">  <?php echo $this->data["inscripciones_correo"]; ?></td>
            </tr>
            <tr>
                <th scope="row">Teléfono:</th>
                <td colspan="2"><?php echo $this->data["inscripciones_telefono"]; ?></td>
            </tr>
            <tr>
                <th scope="row" >Evento:</th>
                <td colspan="2"><?php echo $this->evento[$this->data["inscripciones_evento"]] ; ?></td>
            </tr>
        </tbody>
    </table>
</div>
<div style="background: #43A135; padding:10px 10px;" align="center">
    
    <table  style="background: #FFFFFF;color:#000000;  font-size:12px; font-family:Arial; padding: 20px 114px;" width="100%">
            
            <tr>
                <th></th>
                <th></th>
                <th></th>
            </tr>
            
            <tr>
                <td style="color: #000; font-size: 20px; width: 1px;"><strong>Información:</strong><br>
                <span style="white-space: nowrap;"><?php echo $this->data["asunto"]; ?></span></td>
                <td></td>
                <td style="text-align: right;"><img src="https://<?php echo $_SERVER['HTTP_HOST']; ?>/images/logo7.png" alt="imagen-correo" width="170"></td>
            </tr>
            <tr>
                <td style="color: #000; font-size: 18px; width: 1px;"><strong>Nombre:</strong>
                <label style="color: #003144; font-size: 18px;"><?php echo $this->data["nombre"]; ?></label></td>
                <td>  </td>
            </tr>
            <tr>
                <td style="color: #000; font-size: 18px; width: 1px;"><strong>Teléfono:</strong>
                <label style="color: #003144; font-size: 18px;"><?php echo $this->data["telefono"]; ?></label></td>
                <td></td>
            </tr>
            <tr>
                <td style="color: #000;font-size: 18px; width: 1px;"><strong>E-mail:</strong>
                <label style="color: #003144; font-size: 18px;"><?php echo $this->data["correo"]; ?></label></td>
                <td></td>
            </tr>
            <tr>
                <td style="color: #000;font-size: 18px; width: 1px;"><strong>Mensaje:</strong>
                <label style="color: #003144; font-size: 18px;"><?php echo $this->data["mensaje"]; ?></label></td>
                <td></td>
            </tr>
            <tr>
                <td colspan="3" style="color: #000;font-size: 20px; width: 1px; text-align: center; padding-top: 30px;"><strong>Más Información:</strong></td>
            </tr>
    </table>
            <div style="color:#fff; background: #43A135; font-size: 15px; padding: 10px 0px;"> <strong><label style="margin: 0px 24px; color: #ffffff"><a href="mailto:contacto@fondebraun.com" taget="_blank" style="color: #fff">contacto@fondebraun.com</a></label>   |   <label style="margin: 0px 24px;">310 3231658 - 310 2114616</label>   |   <label style="margin: 0px 24px;"> Carrera 9 Nº 43 - 12, Bogotá - Colombia</label></strong> </div>
            <div style="color: #003144; background: #fff; font-size: 15px; padding: 10px 0px;"> <strong>Entra a nuestra web https://www.fondebraun.com </strong></div>
</div>

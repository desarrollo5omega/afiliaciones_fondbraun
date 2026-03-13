<div style="background: #1D266C; padding:10px 10px;" align="center">
    
    <table  style="background: #FFFFFF;color:#000000;  font-size:12px; font-family:Arial; padding: 20px 114px;" width="100%">
            
            <tr>
                <th></th>
            </tr>
            
            <tr>
                <td style="color: #000; font-size: 20px; width: 1px;"><strong>Información Modifica tu Aporte:</strong><br>
            </tr>
            <tr>
                <td style="text-align: right;"><img src="https://<?php echo $_SERVER['HTTP_HOST']; ?>/skins/page/images/logo.png" alt="imagen-fej" width="170"></td>  
            </tr>
            <tr>
                <td>
                <p>
                Bogotá D.C. <strong><?php echo $this->data["fecha"]; ?></strong> <br>
                </p>
                <p>
                Mediante el presente documento autorizo a la Pontificia Universidad Javeriana o entidad vinculada 
                para que descuenten del sueldo que me corresponde como trabajador de la misma, el equivalente al 
                <strong><?php echo $this->data["descuento"]; ?></strong> % de mi salario, como aporte para el Fondo de Empleados y el 
                <strong><?php echo $this->data["aporte"]; ?></strong>  % como aporte para el Fondo de Capitalización de Vivienda o Retiro, valor que deberá ser entregado 
                al Fondo de Empleados de la Pontificia Universidad Javeriana, por el tiempo que mantenga esa condición 
                y de acuerdo con los Estatutos del Fondo y el reglamento interno de capitalización para Vivienda y 
                Retiro.
                </p>
                </td>
            </tr>
            <tr>
                <td style="color: #000; font-size: 18px; width: 1px;"><strong>Nombre:</strong>
                <label style="color: #003144; font-size: 18px;"><?php echo $this->data["nombre"]; ?></label></td>
                
            </tr>
            <tr>
                <td style="color: #000; font-size: 18px; width: 1px;"><strong>Tipo de Documento:</strong>
                <label style="color: #003144; font-size: 18px;"><?php echo $this->data["cc"]; ?></label></td>
               
            </tr>
            <tr>
                <td style="color: #000;font-size: 18px; width: 1px;"><strong># de Documento:</strong>
                <label style="color: #003144; font-size: 18px;"><?php echo $this->data["documento"]; ?></label></td>
                
            </tr>
            <tr>
                <td style="color: #000;font-size: 18px; width: 1px;"><strong>Dependencia:</strong>
                <label style="color: #003144; font-size: 18px;"><?php echo $this->data["dependencia"]; ?></label></td>
                
            </tr>
            <tr>
                <td style="color: #000;font-size: 18px; width: 1px;"><strong>Cargo:</strong>
                <label style="color: #003144; font-size: 18px;"><?php echo $this->data["cargo"]; ?></label></td>
                
            </tr>
            <tr>
                <td style="color: #000;font-size: 18px; width: 1px;"><strong>Sueldo:</strong>
                <label style="color: #003144; font-size: 18px;"><?php echo $this->data["sueldo"]; ?></label></td>
                
            </tr>
            <tr>
                <td colspan="3" style="color: #000;font-size: 20px; width: 1px; text-align: center; padding-top: 30px;"><strong>Más Información:</strong></td>
            </tr>
    </table>
            <div style="color:#fff; background: #1D266C; font-size: 15px; padding: 10px 0px;"> <strong><label style="margin: 0px 24px; color: #ffffff"><a href="fondo@fondojaveriana.edu.co" taget="_blank" style="color: #fff"></a></label>   |   <label style="margin: 0px 24px;">310 8320 EXT 3031 - 3032</label>   |   <label style="margin: 0px 24px;"> Transversal 5 No 42A - 65 2 piso, edificio Iemanya Bogotá - Colombia</label></strong> </div>
            <div style="color: #003144; background: #fff; font-size: 15px; padding: 10px 0px;"> <strong>Entra a nuestra web https://www.fej.com.co </strong></div>
</div>

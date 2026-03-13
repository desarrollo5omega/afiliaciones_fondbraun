<!-- <?php print_r($this->afiliacion) ?> -->
<?php
$fechaactual = date('Y-m-d');
$nuevafecha = date('Y-m-d', strtotime('-18 year', strtotime($fechaactual)));

$fechaNacimiento = ($this->afiliacion->af_fecha_nacimiento !== null && $this->afiliacion->af_fecha_nacimiento !== "")
    ? $this->afiliacion->af_fecha_nacimiento
    : $nuevafecha;

$fechaExpedicion = ($this->afiliacion->af_fecha_expedicion !== null && $this->afiliacion->af_fecha_expedicion !== "")
    ? $this->afiliacion->af_fecha_expedicion
    : $fechaactual;

$af_fecha_ingreso = ($this->afiliacion->af_fecha_ingreso !== null && $this->afiliacion->af_fecha_ingreso !== "")
    ? $this->afiliacion->af_fecha_ingreso
    : $fechaactual;



?>
<div class="container afiliaciones pb-5">
    <div class="text-center color-verde mb-5 d-flex justify-content-between">
    <span></span>
        <h3 class="font-weight-bold">
        <?php if ($this->tipo || $this->idSesion) { ?>
        Formato actualización de datos
          <?php }  else {?>
        Formato vinculación de asociados
            <?php }  ?>
        </h3>
        <a type="button" href="<?= $this->tipo || $this->idSesion ? '/sistema/' : '/' ?>" class="btn btn-outline-danger">Volver</a>


    </div>
<?php 
echo "<div class='d-flex mb-3'>El salario mínimo de Colombia es: $" .  number_format($this->salarioMinimo) . "</div>";
?>
    <form action="/page/afiliacion/insert" method="post" enctype="multipart/form-data" onsubmit="" id="form" autocomplete="off">

        <!-- SI SE ESTÁ ACTUALIZANDO -->
        <?php if ($this->tipo || $this->idSesion) { ?>
            <input type="hidden" name="tipo" value="<?php echo $this->tipo ?>">
            <input type="hidden" name="idSesion" value="<?php echo $this->idSesion ?>">
        <?php }  ?>

<input type="hidden" name="salariominimo" id="salariominimo" value="<?=$this->salarioMinimo?>" > 

        <div class="col-md-12 mb-3 align-self-end">
            <label for="tipo_solicitud">Tipo de solicitud</label>
            <select class="form-control" onchange="valerrores();" id="af_tipo_solicitud" name="af_tipo_solicitud" required>
                <option value="" disabled>Seleccione...</option>
                  <?php if ($this->tipo || $this->idSesion) { ?>
                      <option selected value="Actualizacion de datos">Actualización de datos</option>
                  <?php }  else {?>
                      <option selected value="Afiliacion">Vinculación 1º Vez </option>
                  <?php }  ?>
        </h3>
                
                
            </select>
        </div>
        <div class="row">
            <div class="fondo-azul-claro p-3 text-center w-100 rounded-pill">
                <h4 class="m-0"> <strong>DATOS E INFORMACIÓN DEL SOLICITANTE</strong> </h4>
            </div>
        </div>
        <div class="row my-4 py-4 px-2 caja-form">
            <div class="col-md-6 mb-3 align-self-end">
                <label for="af_nombres">Nombres</label>
                <input type="text" class="form-control solotexto" id="af_nombres" name="af_nombres" value="<?php echo $this->afiliacion->af_nombres ?>" required>
                <div class="help-block with-errors"></div>
            </div>

            <div class="col-md-6 mb-3 align-self-end">
                <label for="af_apellidos">Apellidos</label>
                <input type="text" class="form-control solotexto" id="af_apellidos" name="af_apellidos" value="<?php echo $this->afiliacion->af_apellidos ?>" required>
            </div>
            
            <div class="col-md-3 mb-3 align-self-end">
                <label for="af_fecha_nacimiento">Fecha de nacimiento</label>
                <input 
                    type="date"
                    min="1950-01-01"
                    max="<?php echo (date("Y") - 18) . date("-m-d"); ?>"
                    placeholder="yyyy-mm-dd"
                    pattern="(?:19|20)[0-9]{2}-(?:(?:0[1-9]|1[0-2])-(?:0[1-9]|1[0-9]|2[0-9])|(?:(?!02)(?:0[1-9]|1[0-2])-(?:30))|(?:(?:0[13578]|1[02])-31))"
                    class="form-control"
                    id="af_fecha_nacimiento"
                    name="af_fecha_nacimiento"
                    value="<?php echo $fechaNacimiento; ?>"
                    required
                >

            </div>

            <div class="col-md-3 mb-3 align-self-end">
                <label for="af_tipo_documento">Tipo de identificación</label>
                <select class="form-control" id="af_tipo_documento" name="af_tipo_documento" required>
                    <option value="" selected>Seleccione</option>
                    <option <?php if ($this->afiliacion->af_tipo_documento == "CC") {
                                echo " selected ";
                            } ?> value="CC">CC</option>
                    <option <?php if ($this->afiliacion->af_tipo_documento == "CE") {
                                echo " selected ";
                            } ?> value="CE">CE</option>
                </select>
            </div>
            <div class="col-md-3 mb-3 align-self-end">
                <label for="af_num_documento">No. Documento</label>
                <input type="text" maxlength="14" class="form-control" id="af_num_documento" name="af_num_documento" onkeypress="return soloNumeros(event)" onkeyup="valerrores(this);" value="<?php echo $this->afiliacion->af_num_documento ?>" required  <?php if ($this->tipo || $this->idSesion) { ?> readonly <?php }?>>
                <small class="message-user"></small>
                <small id="" class="errorusuario text-danger d-none pt-2" role="alert">Usted ya ha realizado una
                    solicitud con este número de documento
                </small>
            </div>

            <div class="col-md-3 mb-3 align-self-end">
                <label for="af_fecha_expedicion">Fecha de expedición</label>
                <input 
                    type="date"
                    min="1950-01-01"
                    max="<?php echo $fechaactual; ?>"
                    class="form-control"
                    placeholder="yyyy-mm-dd"
                    pattern="(?:19|20)[0-9]{2}-(?:(?:0[1-9]|1[0-2])-(?:0[1-9]|1[0-9]|2[0-9])|(?:(?!02)(?:0[1-9]|1[0-2])-(?:30))|(?:(?:0[13578]|1[02])-31))"
                    id="af_fecha_expedicion"
                    name="af_fecha_expedicion"
                    value="<?php echo $fechaExpedicion; ?>"
                    required
                >

            </div>
            <div class="col-md-3 mb-3 align-self-end">
                <label for="af_lugar_expedicion">Lugar de expedición</label>
                <select class="form-control" id="af_lugar_expedicion" name="af_lugar_expedicion" required>
                    <option value="" selected>Seleccione...</option>
                    <?php foreach ($this->ciudades as $ciudad) : ?>
                        <option value="<?php echo $ciudad->CityId; ?>" <?php if ($this->afiliacion->af_lugar_expedicion == $ciudad->CityId) {echo 'selected';} ?>>
                            <?php echo  utf8_encode($ciudad->Municipio) . " (" . utf8_encode($ciudad->Departamento) . ")"; ?>
                        </option>
                    <?php endforeach ?>
                </select>
            </div>


            <div class="col-md-3 mb-3 align-self-end">
                <label for="af_departamento">Departamento de domicilio</label>
                <select id="af_departamento" class="form-control" name="af_departamento" onchange='cambiar_datos2();' required>
                    <option value="" selected>Departamento</option>
                    <?php foreach ($this->departamentos as $key => $value) { ?>
                        <option value="<?php echo $value->StateId ?>" <?php if ($this->afiliacion->af_departamento == $value->StateId) {echo " selected ";} ?>>
                        <?php echo $value->Description ?></option>
                    <?php } ?>
                </select>
            </div>

            <div class="col-md-3 mb-3 align-self-end">
                <label for="af_lugar_domicilio">Lugar de domicilio</label>
                <select class="form-control" id="af_lugar_domicilio" name="af_lugar_domicilio" required>
                    <option value="" selected>Seleccione...</option>
                    <?php foreach ($this->ciudades as $ciudad) : ?>
                        <option value="<?php echo $ciudad->CityId; ?>" <?php if ($this->afiliacion->af_lugar_domicilio == $ciudad->CityId) {echo 'selected';} ?>>
                            <?php echo  utf8_encode($ciudad->Municipio) . " (" . utf8_encode($ciudad->Departamento) . ")"; ?>
                        </option>
                    <?php endforeach ?>
                </select>
            </div>

            <div class="col-md-3 mb-3 align-self-end">
                <label for="af_direccion_domicilio">Dirección de domicilio</label>
                <input type="text" class="form-control" id="af_direccion_domicilio" name="af_direccion_domicilio" required value="<?=  $this->afiliacion->af_direccion_domicilio ?>">
            </div>



            <div class="col-md-3 mb-3 align-self-end">
                <label for="af_nivel_escolaridad">Nivel de estudios</label>
                <select class="form-control" id="af_nivel_escolaridad" name="af_nivel_escolaridad" required>
                    <option value="" selected>Seleccione...</option>
                    <option value="Ninguno" <?php if ($this->afiliacion->af_nivel_escolaridad == "Ninguno") {echo 'selected';} ?>>Ninguno</option>
                    <option value="Primaria" <?php if ($this->afiliacion->af_nivel_escolaridad == "Primaria") {echo 'selected';} ?>>Primaria</option>
                    <option value="Secundaria" <?php if ($this->afiliacion->af_nivel_escolaridad == "Secundaria") {echo 'selected';} ?>>secundaria</option>
                    <option value="Bachillerato" <?php if ($this->afiliacion->af_nivel_escolaridad == "Bachillerato") {echo 'selected';} ?>>Bachillerato</option>
                    <option value="Técnico" <?php if ($this->afiliacion->af_nivel_escolaridad == "Técnico") {echo 'selected';} ?>>Técnico</option>
                    <option value="Tecnólogo" <?php if ($this->afiliacion->af_nivel_escolaridad == "Tecnólogo") {echo 'selected';} ?>>Tecnólogo</option>
                    <option value="Pregrado" <?php if ($this->afiliacion->af_nivel_escolaridad == "Pregrado") {echo 'selected';} ?>>Pregrado</option>
                    <option value="Posgrado" <?php if ($this->afiliacion->af_nivel_escolaridad == "Posgrado") {echo 'selected';} ?>>Posgrado</option>
                    <option value="Especialización" <?php if ($this->afiliacion->af_nivel_escolaridad == "Especialización") {echo 'selected';} ?>>Especialización</option>
                    <option value="Maestría" <?php if ($this->afiliacion->af_nivel_escolaridad == "Maestría") {echo 'selected';} ?>>Maestría</option>
                    <option value="Doctorado" <?php if ($this->afiliacion->af_nivel_escolaridad == "Doctorado") {echo 'selected';} ?>>Doctorado</option>
                </select>
            </div>

            <div class="col-md-3 mb-3 align-self-end">
                <label for="af_profesion">Profesión</label>
                <input type="text" class="form-control" id="af_profesion" name="af_profesion" required value="<?=  $this->afiliacion->af_profesion ?>">
            </div>

            

            <div class="col-md-3 mb-3 align-self-end">
                <label for="af_dep_nacimiento">Departamento de nacimiento</label>
                <select id="af_dep_nacimiento" class="form-control" name="af_dep_nacimiento" onchange='cambiar_datos();' required>
                    <option value="" selected>Departamento</option>
                    <?php foreach ($this->departamentos as $key => $value) { ?>
                        <option <?php if ($this->afiliacion->af_dep_nacimiento == $value->StateId) {echo 'selected';} ?> value="<?php echo $value->StateId ?>">
                            <?php echo $value->Description ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <div class="col-md-3 mb-3 align-self-end">
                <label for="af_lugar_nacimiento">Lugar de nacimiento</label>
                <select class="form-control" id="af_lugar_nacimiento" name="af_lugar_nacimiento" required>
                    <option value="" selected>Seleccione...</option>
                    <?php foreach ($this->ciudades as $ciudad) : ?>
                        <option <?php if ($this->afiliacion->af_lugar_nacimiento == $ciudad->CityId) {
                                    echo 'selected';
                                } ?> value="<?php echo $ciudad->CityId; ?>" <?php if ($this->af_lugar_nacimiento == $ciudad->CityId) {
                                                                                echo 'selected';
                                                                            } ?>>
                            <?php echo  utf8_encode($ciudad->Municipio) . " (" . utf8_encode($ciudad->Departamento) . ")"; ?>
                        </option>
                    <?php endforeach ?>
                </select>
            </div>

            <div class="col-md-3 mb-3 align-self-end">
                <label for="af_celular">Celular</label>
                <input type="text" class="form-control" onkeypress="return soloNumeros(event)" id="af_celular" maxlength="10" minlength="10" pattern="^\d+$" name="af_celular" placeholder="Ingrese un número de 10 dígitos" required value="<?=  $this->afiliacion->af_celular ?>">
            </div>

            <div class="col-md-3 mb-3 align-self-end">
                <label for="af_telefono_fijo">Teléfono Fijo <span style="font-size:16px"> (Ingrese el prefijo más número de telefono)</span> </label>
                <input type="text" class="form-control" id="af_telefono_fijo" onkeypress="return soloNumeros(event)" minlength="10" maxlength="10" name="af_telefono_fijo"  placeholder="Ingrese un número de 10 dígitos más el prefijo" required value="<?=  $this->afiliacion->af_telefono_fijo ?>">
            </div>

            <div class="col-md-3 mb-3 align-self-end">
                <label for="af_estrato">Estrato</label>
                <select class="form-control" id="af_estrato" name="af_estrato">
                    <option value="" selected>Seleccione...</option>
                    <option value="1" <?php if ($this->afiliacion->af_estrato == "1") {echo 'selected';} ?> >1</option>
                    <option value="2" <?php if ($this->afiliacion->af_estrato == "2") {echo 'selected';} ?> >2</option>
                    <option value="3" <?php if ($this->afiliacion->af_estrato == "3") {echo 'selected';} ?> >3</option>
                    <option value="4" <?php if ($this->afiliacion->af_estrato == "4") {echo 'selected';} ?> >4</option>
                    <option value="5" <?php if ($this->afiliacion->af_estrato == "5") {echo 'selected';} ?> >5</option>
                    <option value="6" <?php if ($this->afiliacion->af_estrato == "6") {echo 'selected';} ?> >6</option>
                </select>
            </div>

            <div class="col-md-3 mb-3 align-self-end">
                <label for="af_cafebeza_familia">Es usted cabeza de Familia ?</label>
                <select class="form-control" id="af_cafebeza_familia" name="af_cafebeza_familia" required>
                    <option value="" selected>Seleccione...</option>
                    <option value="Si" <?php if ($this->afiliacion->af_cafebeza_familia == "Si") {echo 'selected';} ?>>Si</option>
                    <option value="No" <?php if ($this->afiliacion->af_cafebeza_familia == "No") {echo 'selected';} ?>>No</option>
                </select>
            </div>

            <div class="col-md-3 mb-3 align-self-end">
                <label for="af_barrio">Barrio</label>
                <input type="text" class="form-control" id="af_barrio" name="af_barrio" required value="<?=  $this->afiliacion->af_barrio ?>">
            </div>

            <div class="col-md-3 mb-3 align-self-end">
                <label for="af_nacionalidad">Nacionalidad</label>
                <input type="text" class="form-control solotexto" id="af_nacionalidad" value="<?php echo $this->afiliacion->af_nacionalidad ?>" name="af_nacionalidad" required>
            </div>



            <div class="col-md-3 mb-3 align-self-end">
                <label for="af_estado_civil">Estado civil</label>
                <select class="form-control" id="af_estado_civil" name="af_estado_civil" required>
                    <option value="" selected>Seleccione...</option>
                    <option value="SOLTERO" <?php if ($this->afiliacion->af_estado_civil == "SOLTERO") {echo 'selected';} ?>>Soltero(a)</option>
                    <option value="CASADO" <?php if ($this->afiliacion->af_estado_civil == "CASADO") {echo 'selected';} ?>>Casado(a)</option>
                    <option value="DIVORCIADO" <?php if ($this->afiliacion->af_estado_civil == "DIVORCIADO") {echo 'selected';} ?>>Separado(a)</option>
                    <option value="VIUDO" <?php if ($this->afiliacion->af_estado_civil == "VIUDO") {echo 'selected';} ?>>Viudo(a)</option>
                    <option value="UNION LIBRE" <?php if ($this->afiliacion->af_estado_civil == "UNION LIBRE") {echo 'selected';} ?>>Unión libre</option>
                </select>
            </div>

            <div class="col-md-3 mb-3 align-self-end">
                <label for="af_genero">Género</label>
                <select class="form-control" id="af_genero" name="af_genero" required>
                    <option value="" selected>Seleccione...</option>
                    <option value="F" <?php if ($this->afiliacion->af_genero == "F") {echo 'selected';} ?>>Femenino</option>
                    <option value="M" <?php if ($this->afiliacion->af_genero == "M") {echo 'selected';} ?>>Masculino</option>
                </select>
            </div>


            <div class="col-md-6 mb-3 align-self-start">
                <label for="af_correo_personal">Correo electrónico personal</label>
                <input type="email" class="form-control validmail"pattern="[^\s@]+@[^\s@]+\.[^\s@]+"  id="correo" name="af_correo_personal" required value="<?=  $this->afiliacion->af_correo_personal ?>">
                <small id="errorcorreo" class=" text-danger pt-2" role="alert"></small>
            </div>
            <div class="col-md-6 mb-3 align-self-end">
                <label for="correo2">Confirme su correo electrónico personal</label>
                <input type="email" class="form-control validmail" pattern="[^\s@]+@[^\s@]+\.[^\s@]+"  id="correo2" name="correo2" required value="<?=  $this->afiliacion->af_correo_personal ?>">
                <small id="errorcorreo" class=" text-danger pt-2" role="alert"></small>
            </div>
            <div class="col-md-12 alert-email" style="display:none;"></div>
           

        </div>

        <div class="row">
            <div class="fondo-azul-claro p-3 text-center w-100 rounded-pill">
                <h4 class="m-0"> <strong>VÍNCULO DEL ASOCIADO</strong> </h4>
            </div>
        </div>
        <div class="row my-4 py-4 px-2 caja-form">
            <div class="col-md-8 mb-3 align-self-end">
                <label for="af_nombre_empresa">Nombre de la empresa</label>
                
                <!--<input type="text" class="form-control" id="af_nombre_empresa" name="af_nombre_empresa" required>-->
                
                <select class="form-control" id="af_nombre_empresa" name="af_nombre_empresa" required>
                 <option value="" disabled selected>Seleccione</option>
                 <?php foreach($this->empresas as $empresa){?>
                  <option value="<?= $empresa->empresa_nombre ?>" <?php if ($this->afiliacion->af_nombre_empresa == $empresa->empresa_nombre) {echo 'selected';} ?>><?= $empresa->empresa_nombre ?></option>
                 <?php } ?>
                </select>
            </div>

            <div class="col-md-4 mb-3 align-self-end">
                <label for="af_fecha_ingreso">Fecha de ingreso a la entidad</label>
                <input 
                    type="date"
                    min="1950-01-01"
                    max="<?php echo $fechaactual; ?>"
                    class="form-control"
                    placeholder="yyyy-mm-dd"
                    pattern="(?:19|20)[0-9]{2}-(?:(?:0[1-9]|1[0-2])-(?:0[1-9]|1[0-9]|2[0-9])|(?:(?!02)(?:0[1-9]|1[0-2])-(?:30))|(?:(?:0[13578]|1[02])-31))"
                    id="af_fecha_ingreso"
                    name="af_fecha_ingreso"
                    value="<?php echo $af_fecha_ingreso; ?>"
                    required
                >
            </div>

            <div class="col-md-4 mb-3 align-self-end">
                <label for="af_direccion_empresa">Dirección de trabajo</label>
                <input type="text" class="form-control" id="af_direccion_empresa" name="af_direccion_empresa" required value="<?=  $this->afiliacion->af_direccion_empresa ?>">
            </div>

            <div class="col-md-4 mb-3 align-self-end">
                <label for="af_correo_empresa">Correo electrónico</label>
                <input type="email" class="form-control" pattern="[^\s@]+@[^\s@]+\.[^\s@]+"  id="af_correo_empresa" name="af_correo_empresa" required value="<?=  $this->afiliacion->af_correo_empresa ?>">
            </div>

            <div class="col-md-4 mb-3 align-self-end ">
                <label for="af_telefono_empresa">Teléfono de la empresa <span style="font-size:16px"> (Ingrese el prefijo más número de telefono)</span></label>
                <input type="text" onkeypress="return soloNumeros(event)" minlength="10" maxlength="10" class="form-control" id="af_telefono_empresa" name="af_telefono_empresa"  placeholder="Ingrese un número de 10 dígitos más el prefijo" required value="<?=  $this->afiliacion->af_telefono_empresa ?>">
            </div>

            <div class="col-md-4 mb-3 align-self-end">
                <label for="af_cargo">Cargo</label>
                <input type="text" class="form-control" id="af_cargo" name="af_cargo" required value="<?=  $this->afiliacion->af_cargo ?>">
            </div>

            <div class="col-md-4 mb-3 align-self-end">
                <label for="af_tipo_contrato">Tipo de contrato</label>
                <select class="form-control" id="af_tipo_contrato" name="af_tipo_contrato" required>
                    <option value="" selected>Seleccione</option>
                    <option value="Indefinido" <?php if ($this->afiliacion->af_tipo_contrato == "Indefinido") {echo 'selected';} ?>>Indefinido</option>
                    <option value="Término fijo" <?php if ($this->afiliacion->af_tipo_contrato == "Término fijo") {echo 'selected';} ?>>Término fijo</option>
                    <option value="Prestación de servicios" <?php if ($this->afiliacion->af_tipo_contrato == "Prestación de servicios") {echo 'selected';} ?>>Prestación de servicios</option>
                    <option value="Obra o labor" <?php if ($this->afiliacion->af_tipo_contrato == "Obra o labor") {echo 'selected';} ?>>Obra o labor</option>
                     <option value="Independiente" <?php if ($this->afiliacion->af_tipo_contrato == "Independiente") {echo 'selected';} ?>>Independiente</option>
                      <option value="Pensionado" <?php if ($this->afiliacion->af_tipo_contrato == "Pensionado") {echo 'selected';} ?>>Pensionado</option>
                </select>
            </div>
        </div>

        <div class="row">
            <div class="fondo-azul-claro p-3 text-center w-100 rounded-pill mt-5">
                <h4 class="m-0"> <strong>INFORMACIÓN FAMILIAR</strong> </h4>
            </div>
        </div>
        <div class="row my-4 py-4 px-2 caja-form">
            <div class="col-md-6 mb-3 align-self-end">
                <label for="nombres_familia">Nombres</label>
                <input type="text " class="form-control solotexto" id="nombres_familia" name="familia[nombres_familia][]" required>
            </div>

            <div class="col-md-6 mb-3 align-self-end">
                <label for="apellidos_familia">Apellidos</label>
                <input type="text " class="form-control solotexto" id="apellidos_familia" name="familia[apellidos_familia][]" required>
            </div>

            <div class="col-md-3 mb-3 align-self-end">
                <label for="fecha_nacimiento_familia">Fecha de nacimiento</label>
                <input type="date" min="1930-01-01" max="<?php echo $fechaactual ?>" placeholder="yyyy-mm-dd" pattern="(?:19|20)[0-9]{2}-(?:(?:0[1-9]|1[0-2])-(?:0[1-9]|1[0-9]|2[0-9])|(?:(?!02)(?:0[1-9]|1[0-2])-(?:30))|(?:(?:0[13578]|1[02])-31))" class="form-control" id="fecha_nacimiento_familia" name="familia[fecha_nacimiento_familia][]" required>
            </div>

            <div class="col-md-3 mb-3 align-self-end">
                <label for="documento_familia">Documento</label>
                <input type="text" maxlength="14" onkeypress="return soloNumeros(event)" class="form-control" id="documento_familia" name="familia[documento_familia][]" required>
            </div>

            <div class="col-md-3 mb-3 align-self-end">
                <label for="tipo_identificacion_familia">Tipo de identificación</label>
                <select class="form-control" id="tipo_identificacion_familia" name="familia[tipo_identificacion_familia][]" required>
                    <option value="" selected>Seleccione</option>
                    <option value="RC">RC</option>
                    <option value="TI">TI</option>
                    <option value="CC">CC</option>
                    <option value="CE">CE</option>
                    <option value="Pasaporte">Pasaporte</option>
                    <option value="Otro">Otro</option>
                </select>
            </div>

            <div class="col-md-3 mb-3 align-self-end">
                <label for="parentesco_familia">Parentesco</label>
                <input type="text " class="form-control solotexto" id="parentesco_familia" name="familia[parentesco_familia][]" required>
            </div>

            <div id="campos" class="row col-12"></div>
            <div class="col-md-6 mb-3 align-self-end text-center">
                <span><a href="#campos" onclick="AgregarCampos()" class="texto-azul2">Incluir más personas clic
                        aquí</a></span><br>
            </div>
            <div class="col-md-6 mb-3 align-self-end text-center">
                <span><a href="#campos" onclick="EliminarCamposF()" class="texto-azul2">Eliminar campos</a></span>
            </div>
        </div>

        <div class="row">
            <div class="fondo-azul-claro p-3 text-center w-100 rounded-pill mt-5">
                <h4 class="m-0"> <strong>INFORMACIÓN SARLAFT</strong> </h4>
            </div>
        </div>
        <div class="row my-4 py-4 px-2 caja-form">
            <div class="col-md-12 mb-3 align-self-end">
                <div class="alert alert-info" role="alert" style="background-color: #469C2E !important;color: white;opacity: .9;">
                    PEP´S "Personaje expuesto públicamente"
                </div>
            </div>
            <div class="col-md-6 mb-3 align-self-end">
                <label for="af_pep_expuesta">¿Es usted Persona Expuesta Públicamente(PEP)?</label>
                <select class="form-control" id="af_pep_expuesta" name="af_pep_expuesta" required>
                    <option value="">Seleccione..</option>
                    <option value="SI" <?php if ($this->afiliacion->af_pep_expuesta == "SI") {echo 'selected';} ?>>SI</option>
                    <option value="NO" <?php if ($this->afiliacion->af_pep_expuesta == "NO") {echo 'selected';} ?>>NO</option>
                </select>
            </div>
            <div class="col-md-6 mb-3 align-self-end">
                <label for="af_pep_recursos">Administra recursos públicos?</label>
                <select class="form-control" id="af_pep_recursos" name="af_pep_recursos" required>
                    <option value="">Seleccione..</option>
                    <option value="SI" <?php if ($this->afiliacion->af_pep_recursos == "SI") {echo 'selected';} ?>>SI</option>
                    <option value="NO" <?php if ($this->afiliacion->af_pep_recursos == "NO") {echo 'selected';} ?>>NO</option>
                </select>
            </div>

            <div class="col-md-6 mb-3 align-self-end">
                <label for="af_pep_familiares">¿Tiene familiares expuestos publicamente(PEP)?</label>
                <select class="form-control" onchange="agregarRequiredPP()" id="af_pep_familiares" name="af_pep_familiares" required>
                    <option value="">Seleccione..</option>
                    <option value="SI" <?php if ($this->afiliacion->af_pep_familiares == "SI") {echo 'selected';} ?>>SI</option>
                    <option value="NO" <?php if ($this->afiliacion->af_pep_familiares == "NO") {echo 'selected';} ?>>NO</option>
                </select>
            </div>

            <div class="col-md-12 mb-3 align-self-end">
                <label for="af_pep_descripcion">Si contesto afirmativamente a alguna de las preguntas anteriores, por favor especifique</label>
                <input type="text" class="form-control" id="af_pep_descripcion" name="af_pep_descripcion" value="<?=  $this->afiliacion->af_pep_descripcion ?>">
            </div>
        </div>

        <div class="row">
            <div class="fondo-azul-claro p-3 text-center w-100 rounded-pill mt-5">
                <h4 class="m-0"> <strong>INFORMACIÓN FINANCIERA</strong> </h4>
            </div>
        </div>

        <div class="row my-4 py-4 px-2 caja-form">
            <div class="col-md-4 mb-3 align-self-end">
                <label for="af_banco_nomina">Nombre banco nómina</label>
                <select name="af_banco_nomina" id="af_banco_nomina" class="form-control" required>
                    <option value=""></option>
                    <?php foreach ($this->bancos as $key => $value) : ?>
                        <option value="<?php echo $value->nombre; ?>" <?php if ($this->afiliacion->af_banco_nomina == $value->nombre) {
                                                                            echo 'selected';
                                                                        } ?>>
                            <?php echo $value->nombre; ?></option>
                    <?php endforeach ?>
                </select>
            </div>

            <div class="col-md-4 mb-3 align-self-end">
                <label for="af_tipo_nomina">Tipo de cuenta</label>
                <select class="form-control" id="af_tipo_nomina" name="af_tipo_nomina" required>
                    <option value="" selected>Seleccione..</option>
                    <option value="AHORROS" <?php if ($this->afiliacion->af_tipo_nomina == "AHORROS") {echo 'selected';} ?>>AHORROS</option>
                    <option value="CORRIENTE" <?php if ($this->afiliacion->af_tipo_nomina == "CORRIENTE") {echo 'selected';} ?>>CORRIENTE</option>
                </select>
            </div>

            <div class="col-md-4 mb-3 align-self-end">
                <label for="af_num_nomina">Número de cuenta</label>
                <input type="text" class="form-control"  onkeypress="return soloNumeros(event)"  id="af_num_nomina" name="af_num_nomina" required value="<?=  $this->afiliacion->af_num_nomina ?>">
            </div>

            <div class="col-md-4 mb-3 align-self-end">
                <label for="af_salario_basico">Salario básico  <span style="font-size:16px"> (Lo que ganas o tu pensión)</span></label>
                <input type="text" class="form-control"  id="af_salario_basico" name="af_salario_basico" onkeyup="puntitos(this);  calcularDescuento()" required value="<?=  $this->afiliacion->af_salario_basico ?>">
            </div>

            <div class="col-md-4 mb-3 align-self-end">
                <label for="af_adicional_basico">Adicional al básico</label>
                <input type="text" class="form-control" id="af_adicional_basico" name="af_adicional_basico" onkeyup="puntitos(this);" required value="<?=  $this->afiliacion->af_adicional_basico ?>">
            </div>

            <div class="col-md-4 mb-3 align-self-end">
                <label for="af_salario_promedio">Salario promedio<span style="font-size:16px"> (Suma de lo que ganas o tu pensión más el adicional al básico)</span></label>
                <input type="text" class="form-control" id="af_salario_promedio" name="af_salario_promedio" min="0" onkeyup="puntitos(this);" required value="<?=  $this->afiliacion->af_salario_promedio ?>">
            </div>


            <div class="col-md-4 mb-3 align-self-end">
                <label for="af_otros_ingresos">Otros ingresos <span style="font-size:16px"> (Dinero extra que ganas)</span></label>
                <input type="text" class="form-control" id="af_otros_ingresos" name="af_otros_ingresos" onkeyup="puntitos(this);" required value="<?=  $this->afiliacion->af_otros_ingresos ?>">
            </div>

            <div class="col-md-12 mb-3 align-self-end">
                <label for="af_otro_descripcion">Detalle de los ingresos <span style="font-size:16px"> (Desglose de tus ingresos)</span></label>
                <input type="text" class="form-control" id="af_otro_descripcion" name="af_otro_descripcion" required value="<?=  $this->afiliacion->af_otro_descripcion ?>">
            </div>

            <div class="col-md-4 mb-3 align-self-end">
                <label for="af_activos">Total activos  <span style="font-size:16px"> (Todo lo que posees)</span></label>
                <input type="text" class="form-control" id="af_activos" name="af_activos" onkeyup="puntitos(this);" required value="<?=  $this->afiliacion->af_activos ?>">
            </div>

            <div class="col-md-4 mb-3 align-self-end">
                <label for="af_pasivos">Total pasivos <span style="font-size:16px"> (Todas tus deudas)</span></label>
                <input type="text" class="form-control" id="af_pasivos" name="af_pasivos" onkeyup="puntitos(this);" required value="<?=  $this->afiliacion->af_pasivos ?>">
            </div>

            <div class="col-md-4 mb-3 align-self-end">
                <label for="af_patrimonio">Total patrimonio <span style="font-size:16px"> (Tus ahorros después de tus deudas)</span></label>
                <input type="text" class="form-control" id="af_patrimonio" name="af_patrimonio" onkeyup="puntitos(this);" required value="<?=  $this->afiliacion->af_patrimonio ?>">
            </div>

            <div class="col-md-4 mb-3 align-self-end">
                <label for="af_moneda_extranjera">¿Realiza operación en moneda extranjera?</label>
                <select class="form-control" id="af_moneda_extranjera" onchange="pepsmoneda();" name="af_moneda_extranjera" required>
                    <option value="" selected>Seleccione...</option>
                    <option value="SI" <?php if ($this->afiliacion->af_moneda_extranjera == "SI") {echo 'selected';} ?>>SI</option>
                    <option value="NO" <?php if ($this->afiliacion->af_moneda_extranjera == "NO") {echo 'selected';} ?>>NO</option>
                </select>
            </div>

            <div class="col-md-8 mb-3 align-self-end pepsmonedahide">
                <label for="af_me_cuales">¿Cuales?</label>
                <input type="text" class="form-control" id="af_me_cuales" name="af_me_cuales">
            </div>

            <div class="col-md-6 mb-3 align-self-end">
                <label for="af_cuenta_extranjera">¿Posee cuentas en moneda extranjera?</label>
                <select class="form-control" id="af_cuenta_extranjera" onchange="pepsocultar();" name="af_cuenta_extranjera" required>
                    <option value="">Seleccione..</option>
                    <option value="SI" <?php if ($this->afiliacion->af_cuenta_extranjera == "SI") {echo 'selected';} ?>>SI</option>
                    <option value="NO" <?php if ($this->afiliacion->af_cuenta_extranjera == "NO") {echo 'selected';} ?>>NO</option>
                </select>
            </div>

            <div class="col-md-3 mb-3 align-self-end pepshide">
                <label for="af_ext_banco">Banco</label>
                <input type="text" class="form-control" id="af_ext_banco" name="af_ext_banco" value="<?=  $this->afiliacion->af_ext_banco ?>">
            </div>

            <div class="col-md-3 mb-3 align-self-end pepshide">
                <label for="af_ext_numcuenta">Nº de cuenta</label>
                <input type="text" class="form-control"  onkeypress="return soloNumeros(event)"  id="af_ext_numcuenta" name="af_ext_numcuenta" value="<?=  $this->afiliacion->af_ext_numcuenta ?>">
            </div>

            <div class="col-md-3 mb-3 align-self-end pepshide">
                <label for="af_ext_moneda">Moneda</label>
                <input type="text" class="form-control" id="af_ext_moneda" name="af_ext_moneda" value="<?=  $this->afiliacion->af_ext_moneda ?>">
            </div>

            <div class="col-md-3 mb-3 align-self-end pepshide">
                <label for="af_ext_ciudad">Ciudad</label>
                <input type="text" class="form-control" id="af_ext_ciudad" name="af_ext_ciudad" value="<?=  $this->afiliacion->af_ext_ciudad ?>">
            </div>

            <div class="col-md-3 mb-3 align-self-end pepshide">
                <label for="af_ext_pais">País</label>
                <input type="text" class="form-control" id="af_ext_pais" name="af_ext_pais" value="<?=  $this->afiliacion->af_ext_pais ?>">
            </div>

        </div>

        <div class="row">
            <div class="fondo-azul-claro p-3 text-center w-100 rounded-pill mt-5">
                <h4 class="m-0"> <strong>INFORMACIÓN OBLIGATORIA</strong> </h4>
            </div>
        </div>
        
        <div class="row my-4 py-4 px-2 caja-form">

            <div class="col-12">
                <div class="row">

                    <div class="col-12 text-center">¿Tiene usted obligaciones o préstamos con personas naturales?</div>

                    <div class="col-12 azul text-center">
                        <label class="mr-3">
                            SI
                            <input type="radio" name="af_obligaciones_personas" value="SI" onchange="toggleObligaciones()">
                        </label>
                        <label>
                            NO
                            <input type="radio" name="af_obligaciones_personas" value="NO" checked onchange="toggleObligaciones()">
                        </label>
                    </div>

                    <div class="col-12 mb-2">Si su respuesta es sí por favor indique claramente el nombre de las personas naturales con las que tiene obligaciones o préstamos.</div>

                    <div class="col-12">
                        <table width="100%" border="0" class="table">
                            <tr>
                                <td class="text-center">Nombres</td>
                                <td class="text-center">Apellidos</td>
                                <td class="text-center">Valor obligación</td>
                                <td class="text-center">Fecha vencimiento</td>
                            </tr>
                            <?php for($i=0;$i<4;$i++){ ?>
                            <tr>
                                <td><input class="form-control obligacion_field" type="text" name="af_obligacion_nombre<?php echo $i; ?>"></td>
                                <td><input class="form-control obligacion_field" type="text" name="af_obligacion_apellidos<?php echo $i; ?>"></td>
                                <td><input class="form-control obligacion_field" type="text" name="af_obligacion_valor<?php echo $i; ?>" onkeyup="puntitos(this)"></td>
                                <td><input class="form-control obligacion_field" type="date" name="af_obligacion_fecha<?php echo $i; ?>"></td>
                            </tr>
                            <?php } ?>
                        </table>
                    </div>

                </div>
            </div>
        </div>

        <?php
            if ($this->tipo || $this->idSesion) {
                $dnone = "d-none";
                $required = "";
            } else {
                $dnone = "";
                $required = "required";
            }
        ?>

        <div class="row <?=  $dnone ?>">
            <div class="fondo-azul-claro p-3 text-center w-100 rounded-pill mt-5">
                <h4 class="m-0"> <strong>AUTORIZACIÓN DE DESCUENTOS</strong> </h4>
            </div>
        </div>
        <div class="row my-4 py-4 px-2 caja-form <?=  $dnone ?>">

            <?php $date = date('Y-m');

            $maxDate = strtotime('+1 year', strtotime($date));
            $maxDate = date('Y-m', $maxDate); ?>


            <div class="col-md-12 mb-3 align-self-end row no-gutters align-items-center mt-2">
                <span class="texto-azul2">Por la presente solicito se me admita como asociado Fondebraun y declaro que me someto
                    a sus estatutos y autorizo expresamente al pagador de que para mi salario me descuenten como donación o como gastos de
                    papelería y manejo, por una vez, la suma de $59.000 y mensualmente como aportes la suma de </span>
            </div>
            <div class="col-md-12 col-lg-4 d-flex justify-content-center mt-3 mb-3">

                <input type="text"  onkeypress="return soloNumeros(event)" class="form-control  mx-2 col-12 " id="af_desc_mensual" name="af_desc_mensual" onchange="agregarRequiredAD(); calcularDescuentoAutorizacion() " onkeyup="puntitos(this); " <?=  $required ?>>
                <span id="tooltip"></span>

            </div>


            <div class="col-md-12 col-lg-4 d-flex justify-content-center mt-3 mb-3">


                <span class="texto-azul2">a partir del día <span id="lastDay"></span> del mes </span>
            </div>

            <div class="col-md-12 col-lg-4 d-flex justify-content-center mt-3 mb-3">
                <input type="month" min="<?php echo $date ?>" onchange="validarFechaDescuento()" max="<?php echo $maxDate ?>" onclick="changeInputType()" class="form-control  mx-2 col-12 " name="af_desc_fecha" id="af_desc_fecha"<?=  $required ?>>
            </div>
            <span>cuota que será descontada permanentemente y reajustada automáticamente en la misma proporción de cada incremento de mi salario.</span>
        </div>
        


        <div class="row">
            <div class="fondo-azul-claro p-3 text-center w-100 rounded-pill mt-5">
                <h4 class="m-0"> <strong>AUTORIZACIÓN</strong> </h4>
            </div>
        </div>
        <div class="row my-4 py-4 px-2 caja-form">
            <div class="col-md-12 mb-3 text-justify">
                <span class="texto-azul2 ">Desde ahora autorizo irrevocablemente a mi empleador para descontar de mi
                    salario y demás emolumentos a mi favor y pagar a favor de FONDEBRAUN las sumas que mensualmente se
                    causen como consecuencia de obligaciones económicas adquiridas, dentro de los límites legales
                    autorizados. De la misma forma autorizo para que con fines de control de mi capacidad de pago y
                    tratamiento de datos personales, mi empleador o entidad pagadora y FONDEBRAUN se compartan entre sí la
                    información relativa a mi salario, honorarios, devengos, créditos, descuentos y datos personales. La
                    presente autorización se extiende en el evento que llegare a cambiar de empleador o entidad pagadora
                    en los términos del artículo 7° de la Ley 1527 de 2012, permitiendo a FONDEBRAUN exigir al nuevo
                    empleador o entidad pagadora el descuento de los dineros que se causen a mi favor, pudiendo
                    descontarse hasta el 50% de mi salario, pensión u honorarios, en los términos que dan cuenta el
                    artículo 55° del Decreto 1481de1989, con el fin de pagar los saldos insolutos a mi cargo.
                    También autorizo para que descuente de mi salario en forma mensual o quincenal de manera
                    proporcional según mi contrato de trabajo, los valores correspondientes a los siguientes conceptos a
                    favor de FONDEBRAUN:
                    1) Aportes, el cual no podrá exceder el10% del salario básico según el artículo16 del Título
                    Capítulo IV del Decreto1481de1989. 2 Fondo de solidaridad, si lo hubiere
                    3) Ahorros voluntarios si los hubiere 4) Y demás obligaciones que adquiera a través de FONDEBRAUN,
                    Igualmente, Autorizo a FONDEBRAUN: (I) Consultar, reportar y procesar mi comportamiento crediticio,
                    financiero o comercial ante las Centrales de Información Financiera legalmente constituidas, ya sean
                    nacionales o extranjeras, así como ante cualquier entidad que administre o maneje bases de datos. En
                    general, la presente autorización comprende la facultad para realizar cualquier tratamiento lícito
                    de mis datos personales, comerciales y financieros. (II) En el evento de la terminación de mi
                    contrato de trabajo, se retenga de la liquidación definitiva de la relación laboral, las sumas
                    correspondientes al saldo insoluto de la obligación a mi cargo, en los términos que dan cuenta el
                    artículo 56° del Decreto1481 de 1989. (III) Compensar contra mis aportes el saldo insoluto de la
                    obligación en el evento de retiro de FONDEBRAUN por cualquier causa.</span>
            </div>
            <div class="form-check checkbox col-md-12  mb-3 d-flex justify-content-center mt-2">
                <label>Autorizo&nbsp;</label>
                <label class="container-radio">
                    <input type="checkbox" class="" name="autorizaciones" value="0" id="autorizaciones" required>
                    <span class="checkmark"></span>
                </label>
            </div>
        </div>
        <div class="row">
            <div class="fondo-azul-claro p-3 text-center w-100 rounded-pill mt-5">
                <h4 class="m-0"> <strong>TRATAMIENTO DE DATOS PERSONALES </strong> </h4>
            </div>
        </div>
        <div class="row my-4 py-4 px-2 caja-form">
            <div class="col-md-12 mb-3 text-justify">
                <span class="texto-azul2 ">Declaro que he sido informado:<br>
                    1. Que EL FONDO DE EMPLEADOS DE B. BRAUN MEDICAL, cuya sigla es “FONDEBRAUN”,
                    identificado con el NIT 800.104.873-2, domiciliado en la Carrera 9 No. 43 - 12 oficina 101 de la ciudad de
                    Bogotá D.C., Colombia, actuará como el responsable del Tratamiento de mis datos personales y ha puesto
                    a mi disposición la línea de atención al asociado 3384898, la oficina ubicada en la Carrera 9 No. 43 -
                    12 oficina 101 de la ciudad de Bogotá D.C., disponibles de lunes a viernes de 11:00 a.m. a 5:00 p.m., y la
                    página web www.fondebraun.com., para la atención de requerimientos relacionados con el tratamiento de
                    mis datos personales y el ejercicio de los derechos mencionados en esta autorización.<br>
                    2. Mis datos serán tratados para fines asociativos, estatutarios, contractuales, comerciales, de atención al
                    asociado y marketing.<br>
                    3. Mis derechos como titular del dato son los previstos en la Constitución y la ley, especialmente el derecho
                    a conocer, actualizar, rectificar y suprimir mi información personal; así como el derecho a revocar el
                    consentimiento otorgado para el tratamiento de datos personales. Estos los puedo ejercer a través de los
                    canales dispuestos por FONDEBRAUN y observando la Política de Tratamiento de Información de
                    FONDEBRAUN disponible en www.fondebraun.com.<br>
                    4. Es voluntario responder preguntas que eventualmente me sean hechas sobre datos sensibles o datos
                    de menores de edad, y que éstos últimos serán tratados respetando sus derechos fundamentales e
                    intereses superiores. Son datos sensibles, aquellos que afectan la intimidad del Titular o cuyo uso indebido
                    puede generar discriminación, por ejemplo la orientación política, las convicciones religiosas o filosóficas,
                    de derechos humanos así como los datos relativos a la salud, a la vida sexual y los datos biométricos.
                    Teniendo en cuenta lo anterior, autorizo de manera voluntaria, previa, explícita, informada e inequívoca a
                    FONDEBRAUN, para tratar mis datos personales, con la finalidad principal de desarrollar el objeto social
                    y el vínculo de asociación, contratación, ejecución y comercialización de los bienes y servicios del
                    Responsable del Tratamiento, así como el contacto a través de medios telefónicos, electrónicos (SMS,
                    chat, correo electrónico y demás medios considerados electrónicos) físicos y/o personales.<br>
                    FONDEBRAUN podrá usar mi información para los siguientes fines:<br>
                    1. El desarrollo del objeto social de FONDEBRAUN, de la relación asociativa, comercial, laboral o vínculo
                    existente con el titular.<br>
                    2. El desarrollo de todas aquellas actividades establecidas en el Estatuto de FONDEBRAUN, en especial
                    las de ahorro, crédito, servicios complementarios, sociales, culturales o ambientales.
                    3. Conocer mis datos que reposen en operadores de bancos de datos de información financiera de que
                    trata la Ley 1266 de 2008 o las normas que la modifiquen o sustituyan y proporcionarles mi información a
                    los mismos.<br>
                    4. Efectuar las gestiones pertinentes para el desarrollo de la etapa precontractual, contractual y pos
                    contractual con FONDEBRAUN, respecto de cualquiera de los productos o servicios ofrecidos por ella que
                    haya o no adquirido, así como dar cumplimiento a la ley y las órdenes de autoridades judiciales o
                    administrativas.<br>
                    5. Realizar invitaciones a eventos, informar sobre mejoras de productos y servicios o cambios en los
                    mismos, informar u ofertar nuevos productos y servicios, y todas aquellas actividades asociadas a la
                    relación asociativa, comercial o vínculo existente con FONDEBRAUN, o aquel que llegare a tener.<br>
                    6. La realización de análisis de riesgo.<br>
                    7. La realización de actividades de cobranza.<br>
                    8. Dar cumplimiento a obligaciones contraídas con nuestros asociados, contratistas, proveedores y
                    empleados.<br>
                    9. Evaluar la calidad de los productos y servicios.<br>
                    10. Realizar estudios internos sobre las necesidades de los asociados y sus hábitos de consumo de los
                    productos y servicios.<br>
                    11. Lograr una eficiente comunicación relacionada con nuestros productos y servicios y las demás
                    actividades relacionadas con las funciones propias del objeto social como Fondo de Empleados, con las
                    empresas que generan el vínculo común de asociación para facilitarle el acceso a la información de
                    nuestros asociados.<br>
                    12. Atender adecuadamente sus peticiones, solicitudes y reclamos. 13. La generación de extractos.<br>
                    14. La administración de los productos o servicios prestados directamente o comercializados a través de
                    FONDEBRAUN.<br>
                    15. Suministrar información de contacto y documentos pertinentes a la fuerza comercial y/o red de
                    distribución, tele mercadeo, a cualquier tercero con el cual FONDEBRAUN posea un vínculo contractual
                    de cualquier índole;<br>
                    16. Acceder y consultar mis datos personales que reposen o estén contenidos en bases de datos o archivos
                    de cualquier Entidad Privada o Pública como entre otros, los Ministerios, los Departamentos
                    Administrativos, las Superintendencias, la DIAN, la Fiscalía, los Juzgados, tribunales y altas Cortes.
                    17. Consultar a cualquier médico, hospital, compañía de seguros, compañía de medicina prepagada o
                    entidad promotoras de salud (EPS) para que en cualquier momento, ya sea en vida mía o ya habiendo
                    sucedido mi muerte, para que pueda acceder a la información sobre mi estado de salud; en consecuencia
                    autorizo a dichas entidades para que entreguen a FONDEBRAUN copia de toda la información que sea
                    requerida.<br>
                    18. Crear bases de datos para los fines descritos en la presente autorización. Otorgo mi consentimiento a
                    FONDEBRAUN para tratar mi información personal, de acuerdo con la política de tratamiento de datos
                    personales, y por tanto me comprometo a leer el aviso de privacidad y la política mencionada disponible
                    en: www.fondebraun.com. Autorizo a FONDEBRAUN a modificar o actualizar su contenido, a fin de atender
                    reformas legislativas, políticas internas o nuevos requerimientos para la prestación u ofrecimiento de
                    servicios o productos, dando aviso previo por medio de la página web del Fondo de empleados y/o del
                    correo electrónico. La información del formato del cual forma parte la presente autorización la he
                    suministrado de forma voluntaria y es verídica, así mismo reconozco que los datos suministrados en la
                    solicitud son ciertos y que no ha sido omitida o alterada ninguna información, quedando informado que la
                    falsedad u omisión de algún dato supondrá la imposibilidad de prestar correctamente los servicios
                    solicitados.<br>
                    Esta autorización permanecerá vigente, hasta tanto sea revocada y podrá ser revocada en los eventos
                    previstos en la ley, y siempre y cuando no exista ningún tipo de relación con FONDEBRAUN.
                </span>
            </div>
            <div class="form-check checkbox col-md-12  mb-3 d-flex justify-content-center mt-2">
                <label>Autorizo&nbsp;</label>
                <label class="container-radio">
                    <input type="checkbox" class="" name="autorizaciones" value="0" id="autorizaciones" required>
                    <span class="checkmark"></span>
                </label>
            </div>
        </div>
        <div class="row">
            <div class="fondo-azul-claro p-3 text-center w-100 rounded-pill mt-5">
                <h4 class="m-0"> <strong>DECLARACIÓN DE BIENES Y FONDOS</strong> </h4>
            </div>
        </div>
        <div class="row my-4 py-4 px-2 caja-form">
            <div class="col-md-12 mb-3 text-justify">
                <span class="texto-azul2">En nombre propio de manera voluntaria y dando
                    certeza que todo lo aquí consignado es cierto, realizo la siguiente declaración de
                    proveniencia de los recursos, con el propósito que se pueda dar cumplimiento a lo
                    señalado al respecto en la circular externa 006 de 2014 expedida por la
                    Superintendencia de Economía Solidaria relacionada con el control sobre el riesgo
                    de Lavado de Activos y financiación del terrorismo, y demás normas legales
                    concordante para apertura y manejo de cuentas de ahorros, certificados de depósito a
                    término y certificados de ahorros a termino <br>
                    1. Los recursos que entrego en depósito provienen de las siguientes fuentes:</span><br>
                <input type="text" name="af_auto_bienes" class="form-control d-inline shadow mt-3 mb-3 border border-success" style="width:100%" required>
                <span>2. Declaro que mi patrimonio personal y familiar, muebles, inmuebles,
                    establecimiento de comercio y los recursos que entrego a FONDEBRAUN como
                    ahorros no provienen de ninguna actividad ilícita de las contempladas en e
                    Código Penal Colombiano o en cualquier norma que lo modifique o adicione.<br>
                    3. No admitiré que terceros efectúen depósitos a mis cuentas con fondos
                    provenientes de las actividades ilícitas contempladas en el Código Pena
                    Colombiano o en cualquier norma que lo modifique o adicione, ni efectuare
                    transacciones destinada a tales actividades o a favor de personas relacionadas
                    con la misma<br>
                    4. Autorizo a saldar la cuentas y depósitos que mantenga en esta institución, en e
                    caso de infracción de cualquiera de los numerales contenidos en este
                    documento, eximiendo a la entidad de toda responsabilidad que se derive pol
                    información errónea, falsa o inexacta que yo hubiere proporcionado en este
                    documento o de la violación del mismo
                </span>
            </div>
            <div class="form-check checkbox col-md-12  mb-3 d-flex justify-content-center mt-2">
                <label>Autorizo&nbsp;</label>
                <label class="container-radio">
                    <input type="checkbox" class="" name="declaracion" value="0" id="declaracion" required>
                    <span class="checkmark"></span>
                </label>
            </div>
        </div>
        <div class="row my-4 py-4 px-2 caja-form">
            <div class="col-12">
                <p class="color-verde">Como constancia de haber leído y aceptado lo anterior, declaro que la información
                    que he suministrado es exacta en todas sus partes y me obligo a confirmar los datos suministrados y
                    actualizarlo anualmente</p>
            </div>
            <div class="col-md-6 mb-3 align-self-end">
                <label for="autorizacion_nombres">Nombre completo</label>
                <input type="text" class="form-control solotexto" id="autorizacion_nombres" value="<?php echo $this->afiliacion->af_nombres." ".$this->afiliacion->af_apellidos ?>" name="autorizacion_nombres" required>
            </div>
            <div class="col-md-6 mb-3 align-self-end">
                <label for="autorizacion_cedula">CC</label>
                <input type="text" class="form-control" id="autorizacion_cedula" name="autorizacion_cedula" value="<?php echo $this->afiliacion->af_num_documento ?>" required>
            </div>

            <div class="form-check checkbox col-md-12  mb-3 d-flex justify-content-center mt-2">
                <label>Autorizo&nbsp;</label>
                <label class="container-radio">
                    <input type="checkbox" class="" name="declaracion" value="0" id="declaracion" required>
                    <span class="checkmark"></span>
                </label>
            </div>
        </div>
        <div class="row">
            <div class="fondo-azul-claro p-3 text-center w-100 rounded-pill mt-5">
                <h4 class="m-0"> <strong>DOCUMENTOS ADJUNTOS</strong> </h4>
            </div>
        </div>
        <div class="row my-4 py-4 px-2 caja-form">

            <div class="col-md-1 mb-3 align-self-start">
                <span class="color-verde">Requisítos:</span>
            </div>
            <div class="col-md-11 pl-4 mb-3 align-self-end">
                <div class="col-12">
                    <p class="color-verde">Fotocopia de cédula legible, certificación bancaria, certificación laboral.
                    </p>
                </div>
                <div class="row col-12 mb-3">
                    <div class="col-md-3 align-self-center">
                        <label for="af_archivo_cedula" class="color-verde">Cédula</label>
                    </div>
                    <div class="col-md-9" id="">
                        <input type="file" name="af_archivo_cedula" id="af_archivo_cedula" class="form-control  file-document" data-buttonName="btn-primary" accept="application/msword, application/vnd.ms-excel, application/vnd.ms-powerpoint, text/plain, application/pdf" required>
                        <div class="help-block with-errors"></div>
                    </div>
                </div>
                <div class="row col-12 mb-3">
                    <div class="col-md-3 align-self-center">
                        <label for="af_archivo_bancaria" class="color-verde">Certificación Bancaria</label>
                    </div>
                    <div class="col-md-9" id="">
                        <input type="file" name="af_archivo_bancaria" id="af_archivo_bancaria" class="form-control  file-document" data-buttonName="btn-primary" accept="application/msword, application/vnd.ms-excel, application/vnd.ms-powerpoint, text/plain, application/pdf,image/png, image/jpeg" required>
                        <div class="help-block with-errors"></div>
                    </div>
                </div>
                <div class="row col-12 mb-3">
                    <div class="col-md-3 align-self-center">
                        <label for="af_archivo_laboral" class="color-verde">Certificación Laboral</label>
                    </div>
                    <div class="col-md-9" id="">
                        <input type="file" name="af_archivo_laboral" id="af_archivo_laboral" class="form-control  file-document" data-buttonName="btn-primary" accept="application/msword, application/vnd.ms-excel, application/vnd.ms-powerpoint, text/plain, application/pdf,image/png, image/jpeg" required>
                        <div class="help-block with-errors"></div>
                    </div>
                </div>
                <!--                 <div class="row col-12 mb-3">
                    <div class="col-md-3 align-self-center">
                        <label for="af_archivo_menores" class="color-verde">Registro(s) Civil(es) de hijos menores de 18 años</label>
                    </div>
                    <div class="col-md-9" id="">
                        <input type="file" name="af_archivo_menores" id="af_archivo_menores" class="form-control  file-document" data-buttonName="btn-primary" accept="application/msword, application/vnd.ms-excel, application/vnd.ms-powerpoint, text/plain, application/pdf,image/png, image/jpeg">
                        <div class="help-block with-errors"></div>
                    </div>
                </div> -->
            </div>
   <input type="hidden" name="company_cc">
                <input type="hidden" name="company_date">
                <input type="hidden" name="company_hash" value="<?= $this->hash ?>">
        </div>
        <div id="" class="errorusuario alert alert-danger d-none py-2 mt-3 text-left" role="alert">Usted ya ha
            realizado una solicitud con este número de documento
        </div>
        <div class="col-12 d-none" id="error-correo-gmail">
            <div class="alert alert-danger" role="alert">

            </div>
        </div>
        <div class="row justify-content-center">
            <button type="submit" value="submit" id="boton-firma" class="btn btn-warning"><?= $this->tipo || $this->idSesion ? 'ENVIAR' : 'SOLICITAR FIRMA' ?></button>

        </div>

    </form>
</div>
<style>
    .modal-confirm .modal-header {
        background: #ffff;
        border-bottom: none;
        position: relative;
        text-align: center;
        border-radius: 5px 5px 0 0;
        padding: 35px;
    }
</style>

<div id="envio" class="modal fade">
    <div class="modal-dialog modal-confirm">
        <div class="modal-content">
            <div class="modal-header justify-content-center">
                <img src="/skins/page/images/logo.png" class="logo">
            </div>
            <div class="modal-body text-center">
                <br>
                <?php if ($_GET['envio'] == 1) { ?>
                    Hola <b><?php echo $_GET['nombres']; ?></b>, Gracias por diligenciar el formulario en instantes llegará un email a tu correo electrónico: <span style="font-weight: bold;"><?php echo $_GET['correo']; ?></span style="font-weight: bold;"> para
                    firmar el documento.
                    <?php if ($this->volver) { ?>
                        <br>
                        <a class="btn btn-vinculaciones mt-4" href="/sistema/panel" style="background-color: #43A135; color:#FFF;">Ir a la oficina virtual</a>
                    <?php } ?>

                <?php } else { ?>
                    <span>Ha ocurrido un error al enviar el correo intentelo de nuevo</span>
                <?php } ?>
                <br><br><br>

            </div>
            <div class="modal-footer">
                <div style="text-align: right;float: right;font-size: 12px;">
                    <label>FONDO DE EMPLEADOS BRAUN MEDICAL</label><br>
                    <label>CARRERA 9 Nº 43 - 12</label><br>
                    <label>TELEFAX: 338 4898 CELULAR: 300-268 3180</label>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="firma" tabindex="-1" role="dialog" aria-labelledby="firmaLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">

            <div class="modal-body text-center">
                <?php if ($_GET['firma'] == 1) { ?>
                    El formulario ha sido firmado y diligenciado correctamente.
                <?php } else { ?>
                    <span>Ha ocurrido un error al firmar el formato intentelo de nuevo</span>
                <?php } ?>
            </div>

        </div>
    </div>
</div>
<div class="modal fade " id="ventana" tabindex="-1" role="dialog" aria-labelledby="ventanaLabel" data-backdrop="static" data-keyboard="false" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content afiliaciones" style="font-size: 17px !important;">
            <div class="modal-header">
                

                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="row">
                    <div class="col-lg-3">
                        <img src="/skins/page/images/logo.png" class="logo">
                    </div>
                    <div class="col-lg-12" style="text-align: center;">
                        <label class="modal-title text-center fw-bold" id="ventanaLabel" align="center">Importante</label>
                    </div>
                </div>
            <div class="modal-body">
                <?php if ($this->tipo) { ?>
                    <label class="modal-title text-center" id="ventanaLabel" align="center" style="color:red; font-size:21px; font-weight:600;">Importante, para continuar debes actualizar tus datos</label>
                <?php } ?>

                <p>Favor preparar y escanear los documentos requeridos en la solicitud de afiliación en formato PDF, para ser adjuntos al final de esta solicitud.</p>
                <ul>
                    Anexar:
                    <li> Fotocopia del documento de Identificación.</li>
                    <li> Certificación bancaria vigente</li>
                    <li> Certificación laboral vigente</li>
                </ul>
            </div>

        </div>
    </div>
</div>
<div class="flotantes2 d-none">

    <a href="https://api.whatsapp.com/send?phone=573188616438" target="_blank" data-toggle="tooltip" data-placement="left" title="Whatsapp"><i class="fab fa-whatsapp" aria-hidden="true"></i></a>

</div>
<script type="text/javascript">
    <?php
    if ($_GET['firma'] == "" && $_GET['envio'] == "") {
    ?>
        $('#ventana').modal('show');
    <?php
    } ?>
    <?php
    if ($_GET['envio'] != "") {
    ?>
        $('#envio').modal('show');
    <?php
    } ?>
    <?php
    if ($_GET['firma'] != "") {
    ?>
        $('#firma').modal('show');
    <?php
    } ?>
</script>

<script>
    function AgregarCampos() {
        var campo = '<div class="col-md-12"></div><div class="col-md-6 mb-3 align-self-end"> <label for="nombres_familia">Nombres</label> \n' +
            '<input type="text" class="form-control solotexto" id="nombres_familia" name="familia[nombres_familia][]"  required>\n' +
            '</div>\n' +
            '<div class="col-md-6 mb-3 align-self-end">\n' +
            '<label for="apellidos_familia">Apellidos</label>\n' +
            '<input type="text" class="form-control solotexto" id="apellidos_familia" name="familia[apellidos_familia][]"  required>\n' +
            '</div>\n' +
            '<div class="col-md-3 mb-3 align-self-end">\n' +
            '<label for="fecha_nacimiento_familia">Fecha de nacimiento</label>\n' +
            '<input type="date" min="1950-01-01"  max="<?php echo $fechaactual ?>"  placeholder="yyyy-mm-dd" pattern="(?:19|20)[0-9]{2}-(?:(?:0[1-9]|1[0-2])-(?:0[1-9]|1[0-9]|2[0-9])|(?:(?!02)(?:0[1-9]|1[0-2])-(?:30))|(?:(?:0[13578]|1[02])-31))" class="form-control" id="fecha_nacimiento_familia" name="familia[fecha_nacimiento_familia][]"\n' +
            ' required>\n' +
            '</div>\n' +
            '<div class="col-md-3 mb-3 align-self-end">\n' +
            '<label for="documento_familia">Documento</label>\n' +
            '<input  type="text" onkeypress="return soloNumeros(event)" maxlength="14" class="form-control" id="documento_familia" name="familia[documento_familia][]"  required>\n' +
            ' </div>\n' +
            '<div class="col-md-3 mb-3 align-self-end">\n' +
            '<label for="tipo_identificacion_familia">Tipo de identificación</label>\n' +
            '<select class="form-control" id="tipo_identificacion_familia" name="familia[tipo_identificacion_familia][]">\n' +
            '<option value="" selected>Seleccione</option>\n' +
            '<option value="RC">RC</option>\n' +
            '<option value="TI">TI</option>\n' +
            '<option value="CC">CC</option>\n' +
            '<option value="CE">CE</option>\n' +
            '<option value="Pasaporte">Pasaporte</option>\n' +
            '<option value="Otro">Otro</option>\n' +
            '</select>\n' +
            ' </div>\n' +
            '<div class="col-md-3 mb-3 align-self-end">\n' +
            '<label for="parentesco_familia">Parentesco</label>\n' +
            '<input type="text" class="form-control solotexto" id="parentesco_familia" name="familia[parentesco_familia][]"  required>\n' +
            '</div>';
        $("#campos").append(campo);
    }
</script>

<script>
    function EliminarCamposF() {
        $("#campos div").remove();
    }

    function pepsocultar() {
        var valsal = $("#af_cuenta_extranjera").val();
        if (valsal == "NO") {
            $(".pepshide").hide();
            $('#af_ext_banco').prop('required', false);
            $('#af_ext_numcuenta').prop('required', false);
            $('#af_ext_moneda').prop('required', false);
            $('#af_ext_ciudad').prop('required', false);
            $('#af_ext_pais').prop('required', false);
        } else {
            $(".pepshide").show();
            $('#af_ext_banco').prop('required', true);
            $('#af_ext_numcuenta').prop('required', true);
            $('#af_ext_moneda').prop('required', true);
            $('#af_ext_ciudad').prop('required', true);
            $('#af_ext_pais').prop('required', true);
        }
    }

    function pepsmoneda() {
        var valsal = $("#af_moneda_extranjera").val();
        if (valsal == "NO") {
            $(".pepsmonedahide").hide();
            $('#af_me_cuales').prop('required', false);
        } else {
            $(".pepsmonedahide").show();
            $('#af_me_cuales').prop('required', true);
        }

    }

    function agregarRequiredPP() {
        let af_pep_familiares = document.getElementById('af_pep_familiares')
        let af_pep_descripcion = document.getElementById('af_pep_descripcion')


        if (af_pep_familiares.value === 'SI') {
            af_pep_descripcion.required = true;
        } else {
            af_pep_descripcion.required = false;

        }
    }

    function agregarRequiredAD() {
        let af_desc_mensual = document.getElementById('af_desc_mensual')
        let af_desc_fecha = document.getElementById('af_desc_fecha')
        if (af_desc_mensual.value >= 1) {
            af_desc_fecha.required = true
        } else if (af_desc_mensual.value <= 0) {
            af_desc_fecha.required = false

        }
    }

    function soloNumeros(event) {
        const charCode = event.keyCode ? event.keyCode : event.which;
        if (charCode > 31 && (charCode < 48 || charCode > 57)) {
            event.preventDefault();
            return false;
        }
        return true;
    }
    document.addEventListener('DOMContentLoaded', () => {
    const nombresInput = document.getElementById('af_nombres');
    const apellidosInput = document.getElementById('af_apellidos');
    const documentoInput = document.getElementById('af_num_documento');
    const autorizacionNombresInput = document.getElementById('autorizacion_nombres');
    const autorizacionCedulaInput = document.getElementById('autorizacion_cedula');

    nombresInput.addEventListener('input', actualizarAutorizacion);
    apellidosInput.addEventListener('input', actualizarAutorizacion);
    documentoInput.addEventListener('input', () => {
        autorizacionCedulaInput.value = documentoInput.value;
    });

    function actualizarAutorizacion() {
        autorizacionNombresInput.value = `${nombresInput.value} ${apellidosInput.value}`.trim();
    }
    
     
    document.getElementById('af_fecha_nacimiento').addEventListener('change', function() {
        var fechaNacimiento = new Date(this.value);
        var fechaExpedicionMin = new Date(fechaNacimiento.setFullYear(fechaNacimiento.getFullYear() + 18)).toISOString().split('T')[0];
        document.getElementById('af_fecha_expedicion').setAttribute('min', fechaExpedicionMin);
    });
    
});

function toggleObligaciones() {
    const si = document.querySelector('input[name="af_obligaciones_personas"][value="SI"]').checked;
    const inputs = document.querySelectorAll('.obligacion_field');

    if (!si) {
        // NO seleccionado → quitar required y limpiar campos
        inputs.forEach(i => {
            i.removeAttribute("required");
            i.value = ""; // limpiar
            i.classList.remove('obligatorio-fila0');
        });
        return;
    }

    // SI seleccionado → hacer obligatoria solo la primera fila
    const primeros = [
        document.getElementsByName("af_obligacion_nombre0")[0],
        document.getElementsByName("af_obligacion_apellidos0")[0],
        document.getElementsByName("af_obligacion_valor0")[0],
        document.getElementsByName("af_obligacion_fecha0")[0]
    ];

    // Limpiar required de todos
    inputs.forEach(i => i.removeAttribute("required"));

    // Poner required a los de la primera fila
    primeros.forEach(el => {
        if (el) el.setAttribute("required", "required");
        if (el) el.classList.add('obligatorio-fila0');
    });
}


document.addEventListener('DOMContentLoaded', function () {
    toggleObligaciones(); // deja el estado inicial (NO checked -> sin required)
});

document.addEventListener("DOMContentLoaded", function () {
    const campos = [
        "af_salario_basico",
        "af_adicional_basico",
        "af_salario_promedio",
        "af_activos",
        "af_pasivos",
        "af_patrimonio"
    ];

    campos.forEach(id => {
        const input = document.getElementById(id);

        if (input && input.value.trim() !== "") {
            puntitos(input);
        }
    });

    pepsmoneda();
    pepsocultar();
});




</script>
<style>
    #tooltip {
        display: none;
        position: absolute;
        background-color: red;
        color: #fff;
        padding: 5px;
        font-size: 17px;
        bottom: 39px;
        transition: all 300ms;
    }
</style>
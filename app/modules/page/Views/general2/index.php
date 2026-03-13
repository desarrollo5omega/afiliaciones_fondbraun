<?php
//print_r($this->aprobador);
?>
<?php if (!count($this->existe) == 0 ) { ?>
    <?php if ($this->aprobador->user_level == 14) { ?>
        <div class="alert alert-warning text-center" role="alert">
            <h4 class=" text-center"> Usted ya dio su opinión respecto a esta solicitud.</h4>
        </div>
    <?php } ?>
<?php } ?>

<?php if ($this->aprobador && $this->aprobador->user_id > 0 && $this->afiliacion->af_validacion <= 2) { ?>
    <div class="container afiliaciones">
        <div class="col-md-12 mb-3 align-self-end">
            <label for="tipo_solicitud">Tipo de solicitud</label>
            <select class="form-control" id="tipo_solicitud" name="tipo_solicitud" disabled>
                <option value="" selected>Seleccione...</option>
                <option <?php if ($this->afiliacion->af_tipo_solicitud == "Afiliacion") {
                            echo " selected ";
                        } ?> value="Afiliacion">Afiliación</option>
                <option <?php if ($this->afiliacion->af_tipo_solicitud == "Reingreso") {
                            echo " selected ";
                        } ?> value="Reingreso">Reingreso</option>
                <option <?php if ($this->afiliacion->af_tipo_solicitud == "Actualizacion de datos") {
                            echo " selected ";
                        } ?> value="Actualizacion de datos">Actualización de datos</option>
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
                <input disabled type="text" class="form-control solotexto" id="af_nombres" name="af_nombres" value="<?php echo $this->afiliacion->af_nombres ?>">
                <div class="help-block with-errors"></div>
            </div>

            <div class="col-md-6 mb-3 align-self-end">
                <label for="af_apellidos">Apellidos</label>
                <input disabled type="text" class="form-control solotexto" id="af_apellidos" name="af_apellidos" value="<?php echo $this->afiliacion->af_apellidos ?>">
            </div>

            <div class="col-md-3 mb-3 align-self-end">
                <label for="af_tipo_documento">Tipo de identificación</label>
                <input disabled type="text" class="form-control solotexto" id="af_tipo_documento" name="af_tipo_documento" value="<?php echo $this->afiliacion->af_tipo_documento ?>">
            </div>
            <div class="col-md-3 mb-3 align-self-end">
                <label for="af_num_documento">No Documento</label>
                <input disabled type="text" class="form-control solotexto" id="af_num_documento" name="af_num_documento" value="<?php echo $this->afiliacion->af_num_documento ?>">
            </div>

            <div class="col-md-3 mb-3 align-self-end">
                <label for="af_fecha_nacimiento">Fecha de expedición</label>
                <input disabled type="text" class="form-control" id="af_fecha_nacimiento" name="af_fecha_nacimiento" value="<?php echo $this->afiliacion->af_fecha_nacimiento ?>">
            </div>

            <div class="col-md-3 mb-3 align-self-end">
                <label for="af_lugar_expedicion">Lugar de expedición</label>
                <select disabled class="form-control" id="af_lugar_expedicion" name="af_lugar_expedicion">
                    <?php foreach ($this->ciudades as $ciudad) : ?>
                        <?php if ($this->afiliacion->af_lugar_expedicion == $ciudad->CityId) { ?> <option selected value="<?php echo $ciudad->CityId; ?>" <?php if ($this->af_lugar_expedicion == $ciudad->CityId) {
                                                                                                                                                            echo 'selected';
                                                                                                                                                        } ?>>
                                <?php echo  utf8_encode($ciudad->Municipio) . " (" . utf8_encode($ciudad->Departamento) . ")"; ?></option>
                        <?php } ?>
                    <?php endforeach ?>
                </select>
            </div>

            <div class="col-md-3 mb-3 align-self-end">
                <label for="af_fecha_nacimiento">Fecha de nacimiento</label>
                <input disabled type="text" class="form-control solotexto" id="af_fecha_nacimiento" name="af_fecha_nacimiento" value="<?php echo $this->afiliacion->af_fecha_nacimiento ?>">
            </div>

            <div class="col-md-3 mb-3 align-self-end">
                <label for="af_direccion_domicilio">Dirección de domicilio</label>
                <input disabled type="text" class="form-control" id="af_direccion_domicilio" name="af_direccion_domicilio" value="<?php echo $this->afiliacion->af_direccion_domicilio ?>">
            </div>

            <div class="col-md-3 mb-3 align-self-end">
                <label for="af_lugar_domicilio">Lugar de domicilio</label>
                <!--<input disabled type="text" class="form-control" id="af_lugar_domicilio" name="af_lugar_domicilio"  value="<?php echo $this->afiliacion->af_lugar_domicilio ?>">-->
                <select class="form-control" id="af_lugar_domicilio" name="af_lugar_domicilio" readonly disabled>
                    <option value="" selected>Seleccione...</option>
                    <?php foreach ($this->ciudades as $ciudad) : ?>
                        <option value="
                       
                        <?php echo $ciudad->CityId; ?>" <?php if ($this->afiliacion->af_lugar_domicilio == $ciudad->CityId) {
                                                            echo 'selected';
                                                        } ?>>
                            <?php echo  utf8_encode($ciudad->Municipio) . " (" . utf8_encode($ciudad->Departamento) . ")"; ?>
                        </option>
                    <?php endforeach ?>
                </select>
            </div>

            <div class="col-md-3 mb-3 align-self-end">
                <label for="af_nivel_escolaridad">Nivel de estudios</label>
                <input disabled type="text" class="form-control" id="af_nivel_escolaridad" name="af_nivel_escolaridad" value="<?php echo $this->afiliacion->af_nivel_escolaridad ?>">
            </div>

            <div class="col-md-3 mb-3 align-self-end">
                <label for="af_profesion">Profesión</label>
                <input disabled type="text" class="form-control" id="af_profesion" name="af_profesion" value="<?php echo $this->afiliacion->af_profesion ?>">
            </div>

            <div class="col-md-3 mb-3 align-self-end">
                <label for="af_lugar_nacimiento">Lugar de nacimiento</label>
                <select disabled class="form-control" id="af_lugar_nacimiento" name="af_lugar_nacimiento">
                    <?php foreach ($this->ciudades as $ciudad) : ?>
                        <?php if ($this->afiliacion->af_lugar_nacimiento == $ciudad->CityId) { ?> <option selected value="<?php echo $ciudad->CityId; ?>" <?php if ($this->af_lugar_nacimiento == $ciudad->CityId) {
                                                                                                                                                            echo 'selected';
                                                                                                                                                        } ?>>
                                <?php echo  utf8_encode($ciudad->Municipio) . " (" . utf8_encode($ciudad->Departamento) . ")"; ?></option>
                        <?php } ?>
                    <?php endforeach ?>
                </select>
            </div>

            <div class="col-md-3 mb-3 align-self-end">
                <label for="af_departamento">Departamento </label>
                <select disabled id="af_departamento" class="form-control" name="af_departamento">
                    <?php foreach ($this->departamentos as $key => $value) : ?>
                        <?php if ($this->afiliacion->af_departamento == $value->StateId) { ?> <option selected value="<?php echo $value->StateId ?>" <?php if ($this->afiliacion->af_departamento == $value->StateId) {
                                                                                                                                                    echo 'selected';
                                                                                                                                                } ?>>
                                <?php echo  utf8_encode($value->Description) ?></option>
                        <?php } ?>
                    <?php endforeach ?>
                </select>
            </div>

            <div class="col-md-3 mb-3 align-self-end">
                <label for="af_estrato">Estrato</label>
                <input disabled type="text" class="form-control" id="af_estrato" name="af_estrato" value="<?php echo $this->afiliacion->af_estrato ?>">
            </div>

            <div class="col-md-3 mb-3 align-self-end">
                <label for="af_cafebeza_familia">Es usted cabeza de Familia ?</label>
                <input disabled type="text" class="form-control" id="af_cafebeza_familia" name="af_cafebeza_familia" value="<?php echo $this->afiliacion->af_cafebeza_familia ?>">
            </div>

            <div class="col-md-3 mb-3 align-self-end">
                <label for="af_barrio">Barrio</label>
                <input disabled type="text" class="form-control" id="af_barrio" name="af_barrio" value="<?php echo $this->afiliacion->af_barrio ?>">
            </div>

            <div class="col-md-3 mb-3 align-self-end">
                <label for="af_nacionalidad">Nacionalidad</label>
                <input disabled type="text" class="form-control solotexto" id="af_nacionalidad" name="af_nacionalidad" value="<?php echo $this->afiliacion->af_nacionalidad ?>">
            </div>

            <div class="col-md-3 mb-3 align-self-end">
                <label for="af_celular">Celular</label>
                <input disabled type="text" class="form-control" id="af_celular" name="af_celular" value="<?php echo $this->afiliacion->af_celular ?>">
            </div>

            <div class="col-md-3 mb-3 align-self-end">
                <label for="af_estado_civil">Estado civil</label>
                <input disabled type="text" class="form-control" id="af_estado_civil" name="af_estado_civil" value="<?php echo $this->afiliacion->af_estado_civil ?>">
            </div>

            <div class="col-md-3 mb-3 align-self-end">
                <label for="af_genero">Género</label>
                <input disabled type="text" class="form-control" id="af_genero" name="af_genero" value="<?php echo $this->afiliacion->af_genero ?>">
            </div>

            <div class="col-md-3 mb-3 align-self-end">
                <label for="af_telefono_fijo">Teléfono Fijo</label>
                <input disabled type="text" class="form-control" id="af_telefono_fijo" name="af_telefono_fijo" value="<?php echo $this->afiliacion->af_telefono_fijo ?>">
            </div>

            <div class="col-md-6 mb-3 align-self-start">
                <label for="af_correo_personal">Correo electrónico personal</label>
                <input disabled type="email" class="form-control" id="correo" name="af_correo_personal" value="<?php echo $this->afiliacion->af_correo_personal ?>">
            </div>
        </div>

        <div class="row">
            <div class="fondo-azul-claro p-3 text-center w-100 rounded-pill">
                <h4 class="m-0"> <strong>VÍNCULO DEL ASOCIADO</strong> </h4>
            </div>
        </div>
        <div class="row my-4 py-4 px-2 caja-form">
            <div class="col-md-8 mb-3 align-self-end">
                <label for="af_nombre_empresa">Nombre de la empresa</label>
                <input disabled type="text" class="form-control" id="af_nombre_empresa" name="af_nombre_empresa" value="<?php echo $this->afiliacion->af_nombre_empresa ?>">
            </div>

            <div class="col-md-4 mb-3 align-self-end">
                <label for="af_fecha_ingreso">Fecha de ingreso a la entidad</label>
                <input disabled type="text" class="form-control" id="af_fecha_ingreso" name="af_fecha_ingreso" value="<?php echo $this->afiliacion->af_fecha_ingreso ?>">
            </div>

            <div class="col-md-4 mb-3 align-self-end">
                <label for="af_direccion_empresa">Dirección de trabajo</label>
                <input disabled type="text" class="form-control" id="af_direccion_empresa" name="af_direccion_empresa" value="<?php echo $this->afiliacion->af_direccion_empresa ?>">
            </div>

            <div class="col-md-4 mb-3 align-self-end">
                <label for="af_correo_empresa">Correo electrónico</label>
                <input disabled type="email" class="form-control" id="af_correo_empresa" name="af_correo_empresa" value="<?php echo $this->afiliacion->af_correo_empresa ?>">
            </div>

            <div class="col-md-4 mb-3 align-self-end ">
                <label for="af_telefono_empresa">Teléfono de la empresa</label>
                <input disabled type="text" class="form-control" id="af_telefono_empresa" name="af_telefono_empresa" value="<?php echo $this->afiliacion->af_telefono_empresa ?>">
            </div>

            <div class="col-md-4 mb-3 align-self-end">
                <label for="af_cargo">Cargo</label>
                <input disabled type="text" class="form-control" id="af_cargo" name="af_cargo" value="<?php echo $this->afiliacion->af_cargo ?>">
            </div>

            <div class="col-md-4 mb-3 align-self-end">
                <label for="af_tipo_contrato">Tipo de contrato</label>
                <input disabled type="text" class="form-control" id="af_tipo_contrato" name="af_tipo_contrato" value="<?php echo $this->afiliacion->af_tipo_contrato ?>">
            </div>
        </div>

        <div class="row">
            <div class="fondo-azul-claro p-3 text-center w-100 rounded-pill mt-5">
                <h4 class="m-0"> <strong>DESCRIPCIÓN DEL GRUPO FAMILIAR</strong> </h4>
            </div>
        </div>
        <?php foreach ($this->afiliacionGf as $key => $value) { ?>
            <div class="row my-4 py-4 px-2 caja-form">
                <div class="col-md-6 mb-3 align-self-end">
                    <label for="nombres_familia">Nombres</label>
                    <input disabled type="text" class="form-control" id="nombres_familia" name="nombres_familia" value="<?php echo $value->nombres_familia ?>">
                </div>

                <div class="col-md-6 mb-3 align-self-end">
                    <label for="apellidos_familia">Apellidos</label>
                    <input disabled type="text" class="form-control" id="apellidos_familia" name="apellidos_familia" value="<?php echo $value->apellidos_familia ?>">
                </div>
                <div class="col-md-4 mb-3 align-self-end">
                    <label for="fecha_nacimiento_familia">Fecha de nacimiento</label>
                    <input disabled type="date" class="form-control" id="fecha_nacimiento_familia" name="fecha_nacimiento_familia" value="<?php echo $value->fecha_nacimiento_familia ?>">
                </div>

                <div class="col-md-4 mb-3 align-self-end">
                    <label for="documento_familia">Documento</label>
                    <input disabled type="text" class="form-control" id="documento_familia" name="documento_familia" value="<?php echo $value->documento_familia ?>">
                </div>
                <div class="col-md-4 mb-3 align-self-end">
                    <label for="tipo_identificacion_familia">Tipo de identificación</label>
                    <select disabled class="form-control" id="tipo_identificacion_familia" name="tipo_identificacion_familia">
                        <option value="<?php echo $value->tipo_identificacion_familia ?>">
                            <?php echo $value->tipo_identificacion_familia ?></option>

                    </select>
                </div>
            </div>
        <?php } ?>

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
                <input disabled type="text" class="form-control" id="af_pep_expuesta" name="af_pep_expuesta" value="<?php echo $this->afiliacion->af_pep_expuesta ?>">
            </div>
            <div class="col-md-6 mb-3 align-self-end">
                <label for="af_pep_recursos">Administra recursos públicos?</label>
                <input disabled type="text" class="form-control" id="af_pep_recursos" name="af_pep_recursos" value="<?php echo $this->afiliacion->af_pep_recursos ?>">
            </div>

            <div class="col-md-6 mb-3 align-self-end">
                <label for="af_pep_familiares">¿Tiene familiares expuestos publicamente(PEP)?</label>
                <input disabled type="text" class="form-control" id="af_pep_familiares" name="af_pep_familiares" value="<?php echo $this->afiliacion->af_pep_familiares ?>">

            </div>

            <div class="col-md-12 mb-3 align-self-end">
                <label for="af_pep_descripcion">Si contesto afirmativamente a alguna de las preguntas anteriores, por favor especifique</label>
                <input disabled type="text" class="form-control" id="af_pep_descripcion" name="af_pep_descripcion" value="<?php echo $this->afiliacion->af_pep_descripcion ?>">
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
                <input disabled type="text" class="form-control" id="af_banco_nomina" name="af_banco_nomina" value="<?php echo $this->afiliacion->af_banco_nomina ?>">
            </div>

            <div class="col-md-4 mb-3 align-self-end">
                <label for="af_tipo_nomina	">Tipo de cuenta</label>
                <input disabled type="text" class="form-control" id="af_tipo_nomina" name="af_tipo_nomina" value="<?php echo $this->afiliacion->af_tipo_nomina ?>">

            </div>

            <div class="col-md-4 mb-3 align-self-end">
                <label for="af_num_nomina">Número de cuenta</label>
                <input disabled type="text" class="form-control" id="af_num_nomina" name="af_num_nomina" value="<?php echo $this->afiliacion->af_num_nomina ?>">
            </div>

            <div class="col-md-4 mb-3 align-self-end">
                <label for="af_salario_basico">Salario básico</label>
                <input disabled type="text" class="form-control" id="af_salario_basico" name="af_salario_basico" value="<?php echo $this->afiliacion->af_salario_basico ?>">
            </div>

            <div class="col-md-4 mb-3 align-self-end">
                <label for="af_adicional_basico">Adicional al básico</label>
                <input disabled type="text" class="form-control" id="af_adicional_basico" name="af_adicional_basico" value="<?php echo $this->afiliacion->af_adicional_basico ?>">
            </div>

            <div class="col-md-4 mb-3 align-self-end">
                <label for="af_salario_promedio">Salario promedio</label>
                <input disabled type="text" class="form-control" id="af_salario_promedio" name="af_salario_promedio" value="<?php echo $this->afiliacion->af_salario_promedio ?>">
            </div>


            <div class="col-md-4 mb-3 align-self-end">
                <label for="af_otros_ingresos">Otros ingresos</label>
                <input disabled type="text" class="form-control" id="af_otros_ingresos" name="af_otros_ingresos" value="<?php echo $this->afiliacion->af_otros_ingresos ?>">
            </div>

            <div class="col-md-12 mb-3 align-self-end">
                <label for="af_otro_descripcion">Detalle de los ingresos</label>
                <input disabled type="text" class="form-control" id="af_otro_descripcion" name="af_otro_descripcion" value="<?php echo $this->afiliacion->af_otro_descripcion ?>">
            </div>

            <div class="col-md-4 mb-3 align-self-end">
                <label for="af_activos">Total activos</label>
                <input disabled type="text" class="form-control" id="af_activos" name="af_activos" value="<?php echo $this->afiliacion->af_activos ?>">
            </div>

            <div class="col-md-4 mb-3 align-self-end">
                <label for="af_pasivos	">Total pasivos</label>
                <input disabled type="text" class="form-control" id="af_pasivos	" name="af_pasivos" value="<?php echo $this->afiliacion->af_pasivos ?>">
            </div>

            <div class="col-md-4 mb-3 align-self-end">
                <label for="af_patrimonio">Total patrimonio</label>
                <input disabled type="text" class="form-control" id="af_patrimonio" name="af_patrimonio" value="<?php echo $this->afiliacion->af_patrimonio ?>">
            </div>

            <div class="col-md-4 mb-3 align-self-end">
                <label for="af_moneda_extranjera">¿Realiza operación en moneda extranjera?</label>
                <input disabled type="text" class="form-control" id="af_patrimonio" name="af_patrimonio" value="<?php echo $this->afiliacion->af_moneda_extranjera ?>">
            </div>

            <div class="col-md-8 mb-3 align-self-end">
                <label for="af_me_cuales">¿Cuales?</label>
                <input disabled type="text" class="form-control" id="af_me_cuales" name="af_me_cuales" value="<?php echo $this->afiliacion->af_me_cuales ?>">
            </div>

            <div class="col-md-6 mb-3 align-self-end">
                <label for="af_cuenta_extranjera">¿Posee cuentas en moneda extranjera?</label>
                <input disabled type="text" class="form-control" id="af_cuenta_extranjera" name="af_cuenta_extranjera" value="<?php echo $this->afiliacion->af_cuenta_extranjera ?>">
            </div>

            <div class="col-md-3 mb-3 align-self-end">
                <label for="af_ext_banco">Banco</label>
                <input disabled type="text" class="form-control" id="af_ext_banco" name="af_ext_banco" value="<?php echo $this->afiliacion->af_ext_banco ?>">
            </div>

            <div class="col-md-3 mb-3 align-self-end">
                <label for="af_ext_numcuenta">Nº de cuenta</label>
                <input disabled type="text" class="form-control" id="af_ext_numcuenta" name="af_ext_numcuenta" value="<?php echo $this->afiliacion->af_ext_numcuenta ?>">
            </div>

            <div class="col-md-3 mb-3 align-self-end">
                <label for="af_ext_moneda">Moneda</label>
                <input disabled type="text" class="form-control" id="af_ext_moneda" name="af_ext_moneda" value="<?php echo $this->afiliacion->af_ext_moneda ?>">
            </div>

            <div class="col-md-3 mb-3 align-self-end">
                <label for="af_ext_ciudad">Ciudad</label>
                <input disabled type="text" class="form-control" id="af_ext_ciudad" name="af_ext_ciudad" value="<?php echo $this->afiliacion->af_ext_ciudad ?>">
            </div>

            <div class="col-md-3 mb-3 align-self-end">
                <label for="af_ext_pais">País</label>
                <input disabled type="text" class="form-control" id="af_ext_pais" name="af_ext_pais" value="<?php echo $this->afiliacion->af_ext_pais ?>">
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
                            <input type="radio" name="af_obligaciones_personas" value="SI" <?php if ($this->afiliacion->af_obligaciones_personas == "SI") { echo "checked"; } ?> disabled>
                        </label>
                        <label>
                            NO
                            <input type="radio" name="af_obligaciones_personas" value="NO" <?php if ($this->afiliacion->af_obligaciones_personas == "NO") { echo "checked"; } ?> disabled>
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
                            <?php foreach ($this->afiliacionOb as $value) { ?>
                                <tr>
                                    <td><input class="form-control obligacion_field" type="text" value="<?=  $value->af_obligacion_nombre ?>" readonly></td>
                                    <td><input class="form-control obligacion_field" type="text" value="<?=  $value->af_obligacion_apellidos ?>" readonly></td>
                                    <td><input class="form-control obligacion_field" type="text" value="<?=  $value->af_obligacion_valor ?>" readonly></td>
                                    <td><input class="form-control obligacion_field" type="date" value="<?=  $value->af_obligacion_fecha ?>" readonly></td>
                                </tr>
                            <?php } ?>
                        </table>
                    </div>

                </div>
            </div>
        </div>

        <div class="row">
            <div class="fondo-azul-claro p-3 text-center w-100 rounded-pill mt-5">
                <h4 class="m-0"> <strong>AUTORIZACIÓN DE DESCUENTOS</strong> </h4>
            </div>
        </div>
        <div class="row my-4 py-4 px-2 caja-form">
            <div class="col-md-12 mb-3 align-self-end row no-gutters align-items-center mt-2">
                <span class="texto-azul2">Por la presente solicito se me admita como asociado Fondebraun y declaro que me someto
                    a sus estatutos y autorizo expresamente al pagador de que para mi salario me descuenten como donación o como gastos de
                    papelería y manejo, por una vez, la suma de 34.000 y mensualmente como aportes la suma de </span>
                <div class="col-md-12 d-flex justify-content-center mt-3 mb-3">
                    <input disabled type="number" class="form-control  mx-2 col-md-2" id="af_desc_mensual" name="af_desc_mensual" value="<?php echo $this->afiliacion->af_desc_mensual ?>">
                    <span class="texto-azul2">a partir del</span> <input disabled type="date" class="form-control  mx-2 col-md-2" name="af_desc_fecha" id="af_desc_fecha" value="<?php echo $this->afiliacion->af_desc_fecha ?>">
                </div>
                <span>cuota que será descontada permanentemente y reajustada automáticamente en la misma proporción de cada incremento de mi salario</span>
            </div>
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
                    <input type="checkbox" checked disabled class="" name="autorizaciones" value="0" id="autorizaciones">
                    <span class="checkmark"></span>
                </label>
            </div>
        </div>

        <div class="row">
            <div class="fondo-azul-claro p-3 text-center w-100 rounded-pill mt-5">
                <h4 class="m-0"> <strong>TRATAMIENTO DE DATOS PERSONALES</strong> </h4>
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
                    <input type="checkbox" checked disabled class="" name="autorizaciones" value="0" id="autorizaciones">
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
                <input type="text" name="af_auto_bienes" class="form-control d-inline" style="width:100%" value="<?php echo $this->afiliacion->af_auto_bienes ?>">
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
                    <input type="checkbox" class="" checked disabled name="declaracion" value="0" id="declaracion">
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
                    <p class="color-verde">Fotocopia de cédula legible y documento de constancia de ingresos.
                    </p>
                </div>
                <?php if ($this->afiliacion->af_archivo_cedula != "") { ?>
                    <div class="row col-12 mb-3">
                        <div class="col-md-3 align-self-center">
                            <span class="color-verde">Cédula</span>
                        </div>
                        <div class="col-md-9" id="">
                            <a class="btn btn-primary" href="/files/<?php echo $this->afiliacion->af_archivo_cedula ?>" target="_blank">Clic para ver el documento</a>
                        </div>
                    </div>
                <?php } ?>
                <?php if ($this->afiliacion->af_archivo_constancia != "") { ?>
                    <div class="row col-12 mb-3">
                        <div class="col-md-3 align-self-center">
                            <span class="color-verde">Archivo constancia de ingresos</span>
                        </div>
                        <div class="col-md-9" id="">
                            <a class="btn btn-primary" href="/files/<?php echo $this->afiliacion->af_archivo_constancia ?>" target="_blank">Clic para ver el documento</a>
                        </div>
                    </div>
                <?php } ?>
                <?php if ($this->afiliacion->af_archivo_bancaria != "") { ?>
                    <div class="row col-12 mb-3">
                        <div class="col-md-3 align-self-center">
                            <span class="color-verde">Archivo constancia de ingresos</span>
                        </div>
                        <div class="col-md-9" id="">
                            <a class="btn btn-primary" href="/files/<?php echo $this->afiliacion->af_archivo_bancaria ?>" target="_blank">Clic para ver el documento</a>
                        </div>
                    </div>
                <?php } ?>
                <?php if ($this->afiliacion->af_archivo_laboral != "") { ?>
                    <div class="row col-12 mb-3">
                        <div class="col-md-3 align-self-center">
                            <span class="color-verde">Archivo de certificación laboral</span>
                        </div>
                        <div class="col-md-9" id="">
                            <a class="btn btn-primary" href="/files/<?php echo $this->afiliacion->af_archivo_laboral ?>" target="_blank">Clic para ver el documento</a>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>

        <?php if (count($this->existe) == 0) { ?>
            <div class="container">
                <div class="row">
                    <form class="mt-4 col-md-12" method="post" action="/page/general2/guardar">
                        <?php if ($this->aprobador->user_level == 14) { ?>
                            <div id="signatureShow" class="d-flex align-items-baseline col-md-12">
                                <span class="mr-2 font-weight-bold">Firma: </span>
                                <h1 id="default"></h1>
                            </div>
                            <div class="fecha_firma mb-3 col-md-12">
                                <span class="font-weight-bold">Fecha: </span><span> <?php echo date("Y-m-d");  ?></span>
                            </div>
                            <div class="form-group align-items-center col-md-12 d-flex">
                                <label for="signature" class="mb-0 mr-2">Nombre</label>
                                <input type="text" class="form-control col-md-4" name="firma" id="signature" placeholder="Ingrese su nombre" onkeyup="showSignature()" required>
                                <a href="#" class="col-md-3 btn btn-success" data-toggle="modal" data-target="#exampleModal">Escoja el estilo de la firma</a>
                            </div>

                            <div class="col-lg-12"><label>Aprobado</label>
                                <select name="aprobacion" class="form-control" required>
                                    <option value="" <?php if ($this->aprobacion == "") {
                                                            echo 'selected';
                                                        } ?>></option>
                                    <option value="1" <?php if ($this->aprobacion == "1") {
                                                            echo 'selected';
                                                        } ?>>SI</option>
                                    <option value="2" <?php if ($this->aprobacion == "2") {
                                                            echo 'selected';
                                                        } ?>>NO</option>
                                </select>
                            </div>

                            <div class="col-md-12 col-lg-12">
                                <label>Observación</label> <input type="text" name="observacion" id="observacion" value="" class="form-control" />
                            </div>

                        <?php } ?>
                        <input type="hidden" name="font" id="font-input" value="default">
                        <input type="hidden" name="id" value="<?php echo $_GET["id"] ?>">
                        <input type="hidden" name="f" value="<?php echo $_GET["f"] ?>">
                        <input name="fecha" type="hidden" value="<?php echo date("Y-m-d H:i:s") ?>" />
                        <input name="usuario" type="hidden" value="<?php echo $this->aprobador->user_id; ?>" />
                        <div class="col-md-12 text-center my-5">
                            <button type="submit" name="submit" value="aprobar" class="btn btn-warning">Enviar</button>
                        </div>
                    </form>
                </div>
            </div>
        <?php } else { ?>


            <div class="alert alert-warning text-center" role="alert">
                <h4 class=" text-center"> Usted ya dio su opinión respecto a esta solicitud.</h4>
                <!--<b><?php print_r($this->afiliacion) ?></b>-->
            </div>

            <?php if ($this->afiliacion->af_validacion == "3") { ?>
                <div class="col-lg-12">

                    <div align="center"><?php echo $this->tabla; ?></div>
                    <br>
                    <p align="center">La solicitud cambió de estado a:
                        <b><?php echo $this->validaciones[$this->afiliacion->af_validacion]; ?></b> el
                        <b><?php echo $this->afiliacion->af_fecha_validacion; ?></b>
                    </p>
                </div>
            <?php } ?>

        <?php } ?>

    <?php } else { ?>
        <div class="col-lg-12">


            <br>
            <p align="center">La solicitud cambió de estado a:
                <b><?php echo $this->validaciones[$this->afiliacion->af_validacion]; ?></b> el
                <b><?php echo $this->afiliacion->af_fecha_validacion; ?></b>
            </p>
        </div>

    <?php } ?>
    </div>
    <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Font</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body radios">
                    <div class="row no-gutters">
                        <div class="col-md-4 text-center d-flex justify-content-center align-items-center">
                            <label>
                                <input type="radio" name="font-radio" value="default" id="font1" checked>
                                <h4 id="default">Default</h4>
                            </label>
                        </div>
                        <div class="col-md-4 text-center d-flex justify-content-center align-items-center">
                            <label>
                                <input type="radio" name="font-radio" value="font-2r" id="font2">
                                <h4 id="font-2">Firma</h4>
                            </label>
                        </div>
                        <div class="col-md-4 text-center d-flex justify-content-center align-items-center">
                            <label>
                                <input type="radio" name="font-radio" value="font-3r" id="font3">
                                <h4 id="font-3">Firma</h4>
                            </label>
                        </div>
                        <div class="col-md-4 text-center d-flex justify-content-center align-items-center">
                            <label>
                                <input type="radio" name="font-radio" value="font-4r" id="font4">
                                <h4 id="font-4">Firma</h4>
                            </label>
                        </div>
                        <div class="col-md-4 text-center d-flex justify-content-center align-items-center">
                            <label>
                                <input type="radio" name="font-radio" value="font-5r" id="font5">
                                <h4 id="font-5">Firma</h4>
                            </label>
                        </div>
                        <div class="col-md-4 text-center d-flex justify-content-center align-items-center">
                            <label>
                                <input type="radio" name="font-radio" value="font-6r" id="font6">
                                <h4 id="font-6">Firma</h4>
                            </label>
                        </div>
                    </div>
                    <div class="modal-footer d-flex justify-content-center">
                        <button type="button" class="btn btn-primary" data-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function showSignature() {
            var signature = $("#signature").val();
            $("#signatureShow h1").text(signature);
        }
    </script>
    <script type="text/javascript">
        $(document).ready(function() {
            $("input[name=font-radio]").click(function() {
                $("#signatureShow h1").attr('id', $(this).val());
                $("#font-input").val($(this).val());
            });
        });
    </script>
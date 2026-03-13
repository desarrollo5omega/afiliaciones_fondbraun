<form action="/administracion/firmas/update" method="post" enctype="multipart/form-data">
    <div class="container afiliaciones py-5">
        <div class="row">
            <div class="fondo-azul-claro p-3 text-center w-100 rounded-pill">
                <h4 class="m-0"> <strong>DATOS E INFORMACIÓN DEL SOLICITANTE</strong> </h4>
            </div>
        </div>
        <div class="row my-4 py-4 px-2 caja-form">
            <div class="col-md-12 mb-3 align-self-end">
                <label for="tipo_solicitud">Tipo de solicitud</label>
                <select class="form-control" id="tipo_solicitud" name="tipo_solicitud">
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
            <?php print_r($this->afiliacion) ?>
            <div class="col-md-6 mb-3 align-self-end">
                <label for="nombres">Nombres</label>
                <input type="text" class="form-control" id="nombres" name="nombres" value="<?php echo $this->afiliacion->af_nombres ?>">
            </div>
            <div class="col-md-6 mb-3 align-self-end">
                <label for="apellidos">Apellidos</label>
                <input type="text" class="form-control" id="apellidos" name="apellidos" value="<?php echo $this->afiliacion->af_apellidos ?>">
            </div>

            <div class="col-md-3 mb-3 align-self-end">
                <label for="tipo_identificacion">Tipo de identificación</label>
                <select class="form-control" id="tipo_identificacion" name="tipo_identificacion" required>
                    <option value="<?php echo $this->afiliacion->af_tipo_identificacion ?>">
                        <?php echo $this->afiliacion->af_tipo_identificacion ?></option>
                </select>
            </div>
            <div class="col-md-3 mb-3 align-self-end">
                <label for="documento">Documento</label>
                <input type="text" class="form-control" id="documento" name="documento" value="<?php echo $this->afiliacion->af_num_documento ?>">
            </div>
            <div class="col-md-4 mb-3 align-self-end">
                <label for="fecha_expedicion">Fecha de expedición</label>
                <input type="text" class="form-control" id="fecha_expedicion" name="fecha_expedicion" value="<?php echo $this->afiliacion->af_fecha_expedicion ?>" required>
            </div>
            <div class="col-md-4 mb-3 align-self-end">
                <label for="autorizacion_expedicion">Lugar de expedición</label>
                <input type="text" class="form-control" id="autorizacion_expedicion" name="autorizacion_expedicion" value="<?php echo $this->afiliacion->af_lugar_expedicion ?>" required>
            </div>
            <div class="col-md-3 mb-3 align-self-end">
                <label for="nacionalidad">Nacionalidad</label>
                <input type="text" class="form-control" id="nacionalidad" name="nacionalidad" value="<?php echo $this->afiliacion->af_nacionalidad ?>" required>
            </div>
            <div class="col-md-3 mb-3 align-self-end">
                <label for="genero">Género</label>
                <select class="form-control" id="genero" name="genero" required>
                    <option value="<?php echo $this->afiliacion->af_genero ?>">
                        <?php if ($this->afiliacion->af_genero == "M") {
                            echo "Masculino";
                        } else {
                            echo "Femenino";
                        } ?></option>

                </select>
            </div>
            <div class="col-md-3 mb-3 align-self-end">
                <label for="fecha_nacimiento">Fecha de nacimiento</label>
                <input type="date" class="form-control" id="fecha_nacimiento" name="fecha_nacimiento" max="<?php echo (date("Y") - 18) . date("-m-d"); ?>" value="<?php echo $this->afiliacion->af_fecha_nacimiento ?>">
            </div>

            <div class="col-md-3 mb-3 align-self-end">
                <label for="lugar_nacimiento">Lugar de nacimiento</label>
                <select class="form-control" id="lugar_nacimiento" name="lugar_nacimiento">
                    <?php foreach ($this->ciudades as $ciudad) : ?>
                        <option value="<?php echo $ciudad->CityId; ?>" <?php if ($this->afiliacion->af_lugar_nacimiento == $ciudad->CityId) {
                                                                            echo 'selected';
                                                                        } ?>>
                            <?php echo  utf8_encode($ciudad->Municipio) . " (" . utf8_encode($ciudad->Departamento) . ")"; ?></option>

                    <?php endforeach ?>
                </select>
            </div>



            <div class="col-md-3 mb-3 align-self-end">
                <label for="estado_civil">Estado civil</label>
                <select class="form-control" id="estado_civil" name="estado_civil" required>
                    <option value="<?php echo $this->afiliacion->af_estado_civil ?>">
                        <?php echo $this->afiliacion->af_estado_civil ?></option>

                </select>
            </div>

            <div class="col-md-3 mb-3 align-self-end">
                <label for="personas_cargo">personas a cargo</label>
                <input type="number" class="form-control" id="personas_cargo" name="personas_cargo" value="<?php echo $this->afiliacion->af_personas_cargo ?>">
            </div>
            <div class="col-md-3 mb-3 align-self-end d-none">
                <label for="poder_publico">¿Es usted Persona Expuesta Públicamente(PEP)?</label>
                <input type="text" class="form-control" id="poder_publico" name="poder_publico" value="<?php echo $this->afiliacion->af_poder_publico ?>">
            </div>
            <div class="col-md-3 mb-3 align-self-end">
                <label for="recursos_publicos">Administra recursos públicos?</label>
                <input type="text" class="form-control" id="recursos_publicos" name="recursos_publicos" value="<?php echo $this->afiliacion->af_recursos_publicos ?>">
            </div>
            <div class="col-md-3 mb-3 align-self-end d-none">
                <label for="numero_hijos">Nº de Hijos</label>
                <input type="number" class="form-control" id="numero_hijos" name="numero_hijos" min="0" value=0 value="<?php echo $this->afiliacion->af_numero_hijos ?>">
            </div>
            <div class="col-md-3 mb-3 align-self-end">
                <label for="nivel_estudios">Nivel de estudios</label>
                <select class="form-control" id="nivel_estudios" name="nivel_estudios">
                    <option value="<?php echo $this->afiliacion->af_nivel_estudios ?>">
                        <?php echo $this->afiliacion->af_nivel_estudios ?></option>

                </select>
            </div>
            <div class="col-md-4 mb-3 align-self-end">
                <label for="profesion">Profesión</label>
                <input type="text" class="form-control" id="profesion" name="profesion" value="<?php echo $this->afiliacion->af_profesion ?>">
            </div>
            <div class="col-md-4 mb-3 align-self-end d-none">
                <label for="cooperativismo">¿Ha realizado cursos de cooperativismo?</label>
                <input type="text" class="form-control" id="cooperativismo" name="cooperativismo" value="<?php echo $this->afiliacion->af_cooperativismo ?>">
            </div>
            <div class="col-md-4 mb-3 align-self-end">
                <label for="direccion_residencia">Dirección de residencia</label>
                <input type="text" class="form-control" id="direccion_residencia" name="direccion_residencia" value="<?php echo $this->afiliacion->af_direccion_residencia ?>">
            </div>
            <div class="col-md-4 mb-3 align-self-end">
                <label for="barrio">Barrio</label>
                <input type="text" class="form-control" id="barrio" name="barrio" value="<?php echo $this->afiliacion->af_barrio ?>">
            </div>
            <div class="col-md-4 mb-3 align-self-end">
                <label for="localidad">localidad</label>
                <input type="text" class="form-control" id="localidad" name="localidad" value="<?php echo $this->afiliacion->af_localidad ?>">
            </div>
            <div class="col-md-3 mb-3 align-self-end">
                <label for="estrato">Estrato</label>
                <select class="form-control" id="estrato" name="estrato">
                    <option value="<?php echo $this->afiliacion->af_estrato ?>"><?php echo $this->afiliacion->af_estrato ?></option>

                </select>
            </div>
            <div class="col-md-3 mb-3 align-self-end">
                <label for="reside_vivienda">Vivienda</label>
                <select class="form-control" id="reside_vivienda" name="reside_vivienda">
                    <option value="<?php echo $this->afiliacion->af_reside_vivienda ?>">
                        <?php echo $this->afiliacion->af_reside_vivienda ?></option>

                </select>
            </div>
            <div class="col-md-3 mb-3 align-self-end">
                <label for="telefono_personal">Teléfono Fijo</label>
                <input type="text" class="form-control" id="telefono_personal" name="telefono_personal" value="<?php echo $this->afiliacion->af_telefono_personal ?>">
            </div>
            <div class="col-md-3 mb-3 align-self-end">
                <label for="celular">Celular</label>
                <input type="text" class="form-control" id="celular" name="celular" value="<?php echo $this->afiliacion->af_celular ?>">
            </div>
            <div class="col-md-3 mb-3 align-self-end">
                <label for="depto">Departamento</label>
                <select id="depto" class="form-control" name="depto">
                    <?php foreach ($this->departamentos as $key => $value) : ?>
                        <?php if ($this->afiliacion->af_depto == $value->StateId) { ?> <option selected value="<?php echo $value->StateId ?>" <?php if ($this->afiliacion->af_depto == $value->StateId) {
                                                                                                                                                echo 'selected';
                                                                                                                                            } ?>>
                                <?php echo  utf8_encode($value->Description) ?></option>
                        <?php } ?>
                    <?php endforeach ?>
                    <select>
            </div>
            <div class="col-md-3 mb-3 align-self-end">
                <label for="residencia_ciudad">Ciudad</label>
                <select class="form-control" id="residencia_ciudad" name="residencia_ciudad">
                    <?php foreach ($this->ciudades as $ciudad) : ?>
                        <?php if ($this->afiliacion->af_residencia_ciudad == $ciudad->CityId) { ?> <option selected value="<?php echo $ciudad->CityId; ?>" <?php if ($this->residencia_ciudad == $ciudad->CityId) {
                                                                                                                                                            echo 'selected';
                                                                                                                                                        } ?>>
                                <?php echo  utf8_encode($ciudad->Municipio) . " (" . utf8_encode($ciudad->Departamento) . ")"; ?></option>
                        <?php } ?>
                    <?php endforeach ?>
                </select>
            </div>






            <div class="col-md-4 mb-3 align-self-end">
                <label for="correo">Correo electrónico personal</label>
                <input type="email" class="form-control" id="correo" name="correo" value="<?php echo $this->afiliacion->af_correo ?>">
            </div>
            <div class="col-md-3 mb-3 align-self-end">
                <label for="familiares_vinculados">¿Tiene familiares vinculados a FONKOBA?</label>
                <input type="text" class="form-control" id="familiares_vinculados" name="familiares_vinculados" value="<?php echo $this->afiliacion->af_familiares_vinculados ?>">
            </div>
            <div class="col-md-3 mb-3 align-self-end">
                <label for="nombre_vinculados">Nombres y apellidos</label>
                <input type="text" class="form-control" id="nombre_vinculados" name="nombre_vinculados" value="<?php echo $this->afiliacion->af_nombre_vinculados ?>">
            </div>
            <div class="col-md-3 mb-3 align-self-end">
                <label for="parentesco_vinculados">Parentesco</label>
                <input type="text" class="form-control" id="parentesco_vinculados" name="parentesco_vinculados" value="<?php echo $this->afiliacion->af_parentesco_vinculados ?>">
            </div>

        </div>
        <div class="row">
            <div class="fondo-azul-claro p-3 text-center w-100 rounded-pill mt-5">
                <h4 class="m-0"> <strong>INFORMACIÓN LABORAL</strong> </h4>
            </div>
        </div>
        <div class="row my-4 py-4 px-2 caja-form">

            <div class="col-md-3 mb-3 align-self-end d-none">
                <label for="tipo_vinculacion">Ocupación</label>
                <select class="form-control" id="tipo_vinculacion" name="tipo_vinculacion">
                    <option value="<?php echo $this->afiliacion->af_tipo_vinculacion ?>">
                        <?php echo $this->afiliacion->af_tipo_vinculacion ?></option>

                </select>

            </div>
            <div class="col-md-3 mb-3 align-self-start">
                <label for="empresa">Nombre de la empresa</label>
                <input type="text" class="form-control" id="empresa" name="empresa" value="<?php echo $this->afiliacion->af_empresa ?>">
            </div>
            <div class="col-md-3 mb-3 align-self-start">
                <label for="sede_laboral">Regional en la que labora</label>
                <select name="sede_laboral" id="sede_laboral" required class="form-control">
                    <option value="" <?php if ($this->afiliacion->af_sede_laboral == "") {
                                            echo 'selected';
                                        } ?>>Seleccione...
                    </option>
                    <?php foreach ($this->regional as $key => $value) : ?>
                        <option value="<?php echo $value->id; ?>" <?php if ($this->afiliacion->af_sede_laboral == $value->id) {
                                                                        echo 'selected';
                                                                    } ?>>
                            <?php echo $value->nombre; ?></option>
                    <?php endforeach ?>
                </select>
            </div>
            <div class="col-md-3 mb-3 align-self-start">
                <label for="fecha_ingreso">Fecha de ingreso a la entidad</label>
                <input type="date" class="form-control" id="fecha_ingreso" name="fecha_ingreso" value="<?php echo $this->afiliacion->af_fecha_ingreso ?>">
            </div>
            <div class="col-md-3 mb-3 align-self-start">
                <label for="tipo_contrato">Tipo de contrato</label>
                <input type="text" class="form-control" id="tipo_contrato" name="tipo_contrato" value="<?php echo $this->afiliacion->af_tipo_contrato ?>">
            </div>
            <div class="col-md-3 mb-3 align-self-start d-none">
                <label for="actividad_economica">Actividad económica CIUU</label>
                <input type="text" class="form-control" id="actividad_economica" name="actividad_economica" value="<?php echo $this->afiliacion->af_actividad_economica ?>">
            </div>

            <div class="col-md-3 mb-3 align-self-end">
                <label for="cargo">Cargo</label>
                <select class="form-control" id="cargo" name="cargo">
                    <option value="<?php echo $this->afiliacion->af_cargo ?>"><?php echo $this->afiliacion->af_cargo ?></option>

                </select>
            </div>

            <div class="col-md-3 mb-3 align-self-start">
                <label for="modalidad_contrato">Modalidad de contrato</label>
                <input type="text" class="form-control" id="modalidad_contrato" name="modalidad_contrato" value="<?php echo $this->afiliacion->af_modalidad_contrato ?>">
            </div>
            <div class="col-md-3 mb-3 align-self-end">
                <label for="departamento_empresa">Departamento </label>
                <select id="departamento_empresa" class="form-control" name="departamento_empresa" onchange='cambiar_datos2();'>
                    <?php foreach ($this->departamentos as $key => $value) : ?>
                        <?php if ($this->afiliacion->af_departamento_empresa == $value->StateId) { ?> <option selected value="<?php echo $value->StateId ?>" <?php if ($this->afiliacion->af_departamento_empresa == $value->StateId) {
                                                                                                                                                            echo 'selected';
                                                                                                                                                        } ?>>
                                <?php echo  utf8_encode($value->Description) ?></option>
                        <?php } ?>
                    <?php endforeach ?>
                </select>
            </div>
            <div class="col-md-3 mb-3 align-self-end">
                <label for="ciudad_empresa">Ciudad</label>
                <select class="form-control" id="ciudad_empresa" name="ciudad_empresa" oninvalid="console.log(this.name);">
                    <?php foreach ($this->ciudades as $ciudad) : ?>
                        <?php if ($this->afiliacion->af_ciudad_empresa == $ciudad->CityId) { ?> <option selected value="<?php echo $ciudad->CityId; ?>" <?php if ($this->ciudad_empresa == $ciudad->CityId) {
                                                                                                                                                        echo 'selected';
                                                                                                                                                    } ?>>
                                <?php echo  utf8_encode($ciudad->Municipio) . " (" . utf8_encode($ciudad->Departamento) . ")"; ?></option>
                        <?php } ?>
                    <?php endforeach ?>
                </select>
            </div>




            <div class="col-md-3 mb-3 align-self-end">
                <label for="telefono">Teléfono Fijo</label>
                <input type="number" class="form-control" id="telefono" name="telefono" value="<?php echo $this->afiliacion->af_telefono ?>">
            </div>
            <div class="col-md-3 mb-3 align-self-end">
                <label for="ext">Ext</label>
                <input type="number" class="form-control" id="ext" name="ext" value="<?php echo $this->afiliacion->af_ext ?>">
            </div>
            <div class="col-md-3 mb-3 align-self-end">
                <label for="correo_laboral">Correo electrónico</label>
                <input type="email" class="form-control" id="correo_laboral" name="correo_laboral" value="<?php echo $this->afiliacion->af_correo_laboral ?>">
            </div>
        </div>

        <div class="row d-none">
            <div class="fondo-azul-claro p-3 text-center w-100 rounded-pill mt-5">
                <h4 class="m-0"> <strong>APORTE Y AHORRO MENSUAL </strong> </h4>
            </div>
        </div>
        <div class="row my-4 py-4 px-2 caja-form d-none">


            <div class="col-md-12 mb-3 align-self-end row no-gutters align-items-center mt-2">
                <span class="texto-azul2">Autorizo al pagador de la Entidad en la que presto mis servicios y/o soy
                    pensionado, para que descuente el</span><input type="number" class="form-control  mx-2 col-md-2" id="porcentaje_aporteahorro" name="porcentaje_aporteahorro" value="<?php echo $this->afiliacion->af_porcentaje_aporteahorro ?>" value="0" min="0"> <span class="texto-azul2">% (mínimo el 5% y máximo el 10%), sobre mi
                    sueldo para ahorros y aportes con destino a FEDIMEL:

            </div>
        </div>


        <div class="row d-none">
            <div class="fondo-azul-claro p-3 text-center w-100 rounded-pill mt-5">
                <h4 class="m-0"> <strong>REGISTRO CUENTA DÉBITO AUTOMÁTICO</strong> </h4>
            </div>
        </div>
        <div class="row my-4 py-4 px-2 caja-form d-none">
            <div class="col-md-4 mb-3 align-self-end">
                <label for="cuenta_nomina">Cuenta de nómina Nº</label>
                <input type="text" class="form-control" id="cuenta_nomina" name="cuenta_nomina" value="<?php echo $this->afiliacion->af_cuenta_nomina ?>">
            </div>

            <div class="col-md-4 mb-3 align-self-end">
                <label for="banco">Banco</label>
                <input type="text" class="form-control" id="banco" name="banco" value="<?php echo $this->afiliacion->af_banco ?>">
            </div>
            <div class="col-md-4 mb-3 align-self-end">
                <label for="tipo_cuenta">Tipo de cuenta</label>
                <select class="form-control" id="tipo_cuenta" name="tipo_cuenta">
                    <option value="<?php echo $this->afiliacion->af_tipo_cuenta ?>">
                        <?php echo $this->afiliacion->af_tipo_cuenta ?>
                    </option>

                </select>
            </div>
        </div>
        <div class="row">
            <div class="fondo-azul-claro p-3 text-center w-100 rounded-pill mt-5">
                <h4 class="m-0"> <strong>INFORMACIÓN FINANCIERA</strong> </h4>
            </div>
        </div>
        <div class="row my-4 py-4 px-2 caja-form">
            <!-- <div class="col-md-6 mb-3 text-center align-self-end">
            <h4>Ingresos Mensuales</h4>
        </div>
        <div class="col-md-6 text-center  mb-3 align-self-end">
            <h4>Activos</h4>
        </div> -->
            <div class="col-md-6 mb-3 align-self-end">
                <label for="sueldo_pension">Sueldo o pensión</label>
                <input type="text" class="form-control" id="sueldo_pension" name="sueldo_pension" onkeyup="puntitos(this);" value="<?= number_format($this->afiliacion->af_sueldo_pension, 0, ",", "."); ?>">
            </div>
            <div class="col-md-6 mb-3 align-self-end d-none">
                <label for="inmuebles">Inmuebles</label>
                <input type="text" class="form-control" id="inmuebles" name="inmuebles" onkeyup="puntitos(this);" value="<?= $this->afiliacion->af_inmuebles; ?>">
            </div>
            <div class="col-md-6 mb-3 align-self-end d-none">
                <label for="honorarios">Honorarios</label>
                <input type="text" class="form-control" id="honorarios" name="honorarios" onkeyup="puntitos(this);" value="<?= $this->afiliacion->af_honorarios; ?>">
            </div>
            <div class="col-md-6 mb-3 align-self-end d-none">
                <label for="vehiculos">Vehículos</label>
                <input type="text" class="form-control" id="vehiculos" name="vehiculos" onkeyup="puntitos(this);" value="<?= $this->afiliacion->af_vehiculos; ?>">
            </div>
            <div class="col-md-6 mb-3 align-self-end">
                <label for="ingresos_mensuales">Ingresos mensuales</label>
                <input type="text" class="form-control" id="ingresos_mensuales" name="ingresos_mensuales" value="<?= number_format($this->afiliacion->af_ingresos_mensuales, 0, ",", "."); ?>" onkeyup="puntitos(this);">
            </div>
            <div class="col-md-6 mb-3 align-self-end">
                <label for="egresos_mensuales">Egresos (Gastos) mensuales</label>
                <input type="text" class="form-control" id="egresos_mensuales" name="egresos_mensuales" value="<?= number_format($this->afiliacion->af_egresos_mensuales, 0, ",", "."); ?>" onkeyup="puntitos(this);">
            </div>
            <div class="col-md-6 mb-3 align-self-end">
                <label for="total_pasivos">Total pasivos</label>
                <input type="text" class="form-control" id="total_pasivos" name="total_pasivos" value="<?= number_format($this->afiliacion->af_total_pasivos, 0, ",", "."); ?>" onkeyup="puntitos(this);">
            </div>
            <div class="col-md-6 mb-3 align-self-end">
                <label for="total_activos">Total activos</label>
                <input type="text" class="form-control" id="total_activos" name="total_activos" value="<?= number_format($this->afiliacion->af_total_activos, 0, ",", "."); ?>" onkeyup="puntitos(this);">
            </div>
            <div class="col-md-6 mb-3 align-self-end">
                <label for="total_patrimonio">Total patrimonio</label>
                <input type="text" class="form-control" id="total_patrimonio" name="total_patrimonio" value="<?= number_format($this->afiliacion->af_total_patrimonio, 0, ",", "."); ?>" onkeyup="puntitos(this);">
            </div>
            <div class="col-md-6 mb-3 align-self-end">
                <label for="otros_ingresos">Otros Ingresos</label>
                <input type="text" class="form-control" id="otros_ingresos" name="otros_ingresos" value="<?= number_format($this->afiliacion->af_otros_ingresos, 0, ",", "."); ?>" onkeyup="puntitos(this);">
            </div>
            <div class="col-md-6 mb-3 align-self-end d-none">
                <label for="otros_activos">Otros</label>
                <input type="text" class="form-control" id="otros_activos" name="otros_activos" value="<?= number_format($this->afiliacion->af_otros_activos, 0, ",", "."); ?>" onkeyup="puntitos(this);">
            </div>











            <div class="col-md-6  mb-3 align-self-end">
                <label for="descripcion_otros_ingresos">Detalle de los ingresos</label>
                <input type="text" class="form-control" id="descripcion_otros_ingresos" value="<?= $this->afiliacion->af_descripcion_otros_ingresos; ?>" name="descripcion_otros_ingresos">
            </div>
            <div class="col-md-3  mb-3 align-self-end">
                <label for="declara_renta">¿declara renta?</label>
                <input type="text" class="form-control" id="declara_renta" value="<?= $this->afiliacion->af_declara_renta; ?>" name="declara_renta">
            </div>


            <div class="col-md-3  mb-3 align-self-end d-none">
                <label for="suma_aporte">Valor aporte mensual a FONKOBA</label>
                <input type="text" class="form-control" id="suma_aporte" value="<?= $this->afiliacion->af_suma_aporte; ?>" name="suma_aporte">
            </div>


        </div>
        <div class="row">
            <div class="fondo-azul-claro p-3 text-center w-100 rounded-pill mt-5">
                <h4 class="m-0"> <strong>PORCENTAJE A APORTAR SOBRE SU SALARIO BASICO</strong> </h4>
            </div>
        </div>
        <div class="row my-4 py-4 px-2 caja-form ">
            <div class="col-md-9 mb-3 align-self-end">
                <label for="porcentaje_aporteahorro">Porcentaje a aportar sobre su salario básico</label>
                <input type="text" class="form-control" id="porcentaje_aporteahorro" value="<?= $this->afiliacion->af_porcentaje_aporteahorro; ?>" name="porcentaje_aporteahorro">
            </div>
            <div class="col-md-3  mb-3 align-self-end">
                <label for="sistema_pago">Sistema de pago</label>
                <input type="text" class="form-control" id="sistema_pago" value="<?= $this->afiliacion->af_sistema_pago; ?>" name="sistema_pago">
            </div>
            <div class="col-md-4 mb-3 align-self-end">
                <label for="entidad_bancaria">Porcentaje a aportar sobre su salario básico</label>
                <input type="text" class="form-control" id="entidad_bancaria" value="<?= $this->afiliacion->af_entidad_bancaria; ?>" name="entidad_bancaria">
            </div>
            <div class="col-md-4 mb-3 align-self-end">
                <label for="cuenta_tipo_banco">Porcentaje a aportar sobre su salario básico</label>
                <input type="text" class="form-control" id="cuenta_tipo_banco" value="<?= $this->afiliacion->af_cuenta_tipo_banco; ?>" name="cuenta_tipo_banco">
            </div>
            <div class="col-md-4 mb-3 align-self-end">
                <label for="cuenta_numero">Porcentaje a aportar sobre su salario básico</label>
                <input type="text" class="form-control" id="cuenta_numero" value="<?= $this->afiliacion->af_cuenta_numero; ?>" name="cuenta_numero">
            </div>
        </div>
        <div class="row">
            <div class="fondo-azul-claro p-3 text-center w-100 rounded-pill mt-5">
                <h4 class="m-0"> <strong>BIENES RAICES</strong> </h4>
            </div>
        </div>
        <div class="row my-4 py-4 px-2 caja-form">
            <div class="col-md-3 mb-3 align-self-end">
                <label for="tipo_vivienda">Tipo de vivienda</label>
                <input type="text" class="form-control" id="tipo_vivienda" value="<?= $this->afiliacion->af_tipo_vivienda; ?>" name="tipo_vivienda">
            </div>
            <div class="col-md-3 mb-3 align-self-end">
                <label for="matricula_vivienda">No. Matrícula</label>
                <input type="text" class="form-control" id="matricula_vivienda" value="<?= $this->afiliacion->af_matricula_vivienda; ?>" name="matricula_vivienda">
            </div>
            <div class="col-md-3 mb-3 align-self-end">
                <label for="direccion_vivienda">Dirección</label>
                <input type="text" class="form-control" id="direccion_vivienda" value="<?= $this->afiliacion->af_direccion_vivienda; ?>" name="direccion_vivienda">
            </div>
            <div class="col-md-3 mb-3 align-self-end">
                <label for="ciudad_vivienda">Ciudad</label>
                <select class="form-control" id="ciudad_vivienda" name="ciudad_vivienda">
                    <?php foreach ($this->ciudades as $ciudad) : ?>
                        <?php if ($this->afiliacion->af_ciudad_vivienda == $ciudad->CityId) { ?> <option selected value="<?php echo $ciudad->CityId; ?>" <?php if ($this->ciudad_vivienda == $ciudad->CityId) {
                                                                                                                                                        echo 'selected';
                                                                                                                                                    } ?>>
                                <?php echo  utf8_encode($ciudad->Municipio) . " (" . utf8_encode($ciudad->Departamento) . ")"; ?></option>
                        <?php } ?>
                    <?php endforeach ?>
                </select>
            </div>
            <div class="col-md-4 mb-3 align-self-end">
                <label for="vivienda_valor_comercial">Valor comercial</label>
                <input type="text" class="form-control" id="vivienda_valor_comercial" name="vivienda_valor_comercial" onkeyup="puntitos(this);" value="<?= number_format($this->afiliacion->af_vivienda_valor_comercial, 0, ",", "."); ?>">
            </div>
            <div class="col-md-4 mb-3 align-self-end">
                <label for="hipoteca">Hipoteca</label>
                <input type="text" class="form-control" id="hipoteca" value="<?= $this->afiliacion->af_hipoteca; ?>" name="hipoteca">
            </div>
            <div class="col-md-3 mb-3 align-self-end">
                <label for="saldo_hipoteca">Saldo Deuda</label>
                <input type="text" class="form-control" id="saldo_hipoteca" name="saldo_hipoteca" onkeyup="puntitos(this);" value="<?= number_format($this->afiliacion->af_saldo_hipoteca, 0, ",", "."); ?>">
            </div>
            <div class="col-md-12 d-flex mb-3 align-self-end">
                <label for="vivienda_afavor" class="col-3">A favor de</label>
                <input type="text" class="form-control" id="vivienda_afavor" value="<?= $this->afiliacion->af_vivienda_afavor; ?>" name="vivienda_afavor">
            </div>

        </div>
        <div class="row">
            <div class="fondo-azul-claro p-3 text-center w-100 rounded-pill mt-5">
                <h4 class="m-0"> <strong>VEHÍCULO</strong> </h4>
            </div>
        </div>
        <div class="row my-4 py-4 px-2 caja-form">

            <div class="col-md-6 mb-3 align-self-end">
                <label for="posee_vehiculo">¿Posee vehículo?</label>
                <input type="text" class="form-control" id="posee_vehiculo" value="<?= $this->afiliacion->af_posee_vehiculo; ?>" name="posee_vehiculo">
            </div>
            <div class="col-md-6 mb-3 align-self-end">
                <label for="vehiculo_marca">Marca</label>
                <input type="text" class="form-control" id="vehiculo_marca" value="<?= $this->afiliacion->af_vehiculo_marca; ?>" name="vehiculo_marca">
            </div>
            <div class="col-md-3 mb-3 align-self-end">
                <label for="vehiculo_modelo">Modelo</label>
                <input type="text" class="form-control" id="vehiculo_modelo" value="<?= $this->afiliacion->af_vehiculo_modelo; ?>" name="vehiculo_modelo">
            </div>
            <div class="col-md-3 mb-3 align-self-end">
                <label for="vehiculo_placa">Placa</label>
                <input type="text" class="form-control" id="vehiculo_placa" value="<?= $this->afiliacion->af_vehiculo_placa; ?>" name="vehiculo_placa">
            </div>
            <div class="col-md-3 mb-3 align-self-end d-none">
                <label for="vehiculo_tipo">Tipo</label>
                <input type="text" class="form-control" id="vehiculo_tipo" value="<?= $this->afiliacion->af_vehiculo_tipo; ?>" name="vehiculo_tipo">
            </div>
            <div class="col-md-3 mb-3 align-self-end">
                <label for="saldo_prenda">Saldo deuda</label>
                <input type="text" class="form-control" id="saldo_prenda" value="<?= number_format($this->afiliacion->af_saldo_prenda, 0, ",", "."); ?>" name="saldo_prenda" onkeyup="puntitos(this);">
            </div>
            <div class="col-md-3 mb-3 align-self-end">
                <label for="prenda">Prenda</label>
                <input type="text" class="form-control" id="prenda" value="<?= $this->afiliacion->af_prenda; ?>" name="prenda">

            </div>
            <div class="col-md-6 mb-3 align-self-end">
                <label for="prenda_valor_comercial">Valor comercial</label>
                <input type="text" class="form-control" id="prenda_valor_comercial" value="<?= number_format($this->afiliacion->af_prenda_valor_comercial, 0, ",", "."); ?>" name="prenda_valor_comercial" onkeyup="puntitos(this);">
            </div>
            <div class="col-md-6  mb-3 align-self-end">
                <label for="prenda_afavor">A favor de</label>
                <input type="text" class="form-control" value="<?= $this->afiliacion->af_prenda_afavor; ?>" id="prenda_afavor" name="prenda_afavor">
            </div>

        </div>
        <div class="row d-none">
            <div class="fondo-azul-claro p-3 text-center w-100 rounded-pill mt-5">
                <h4 class="m-0"> <strong>ENVÍO ESTADO DE CUENTA</strong> </h4>
            </div>
        </div>
        <div class="row my-4 py-4 px-2 caja-form d-none">
            <div class="col-md-12 mb-3 align-self-end ">
                <label for="prenda_afavor">Dirección envio correspondencia</label>
                <input type="text" class="form-control" value="<?= $this->afiliacion->af_envio_correspondencia; ?>" id="envio_correspondencia" name="envio_correspondencia">

            </div>
        </div>
        <div class="row">
            <div class="fondo-azul-claro p-3 text-center w-100 rounded-pill mt-5">
                <h4 class="m-0"> <strong>PEP'S Y OPERACIONES EN MONEDA EXTRANJERA</strong> </h4>
            </div>
        </div>
        <div class="row my-4 py-4 px-2 caja-form">
            <div class="col-md-12 mb-3 align-self-end">
                <div class="alert alert-info" role="alert">
                    PEP´S "Personaje expuesto públicamente"
                </div>
            </div>
            <div class="col-md-6 mb-3 align-self-end">
                <label for="poder_publico">¿Es usted Persona Expuesta Públicamente(PEP)?</label>
                <select class="form-control" id="poder_publico" name="poder_publico" onchange="pep(this)" required oninvalid="console.log(this.name);">
                    <option value="<?= $this->afiliacion->af_poder_publico; ?>"><?= $this->afiliacion->af_poder_publico; ?></option>
                </select>
            </div>
            <div class="col-md-6 mb-3 align-self-end">
                <label for="recursos_publicos">Administra recursos públicos?</label>
                <select class="form-control" id="recursos_publicos" name="recursos_publicos" required oninvalid="console.log(this.name);">
                    <option value="<?= $this->afiliacion->af_recursos_publicos; ?>"><?= $this->afiliacion->af_recursos_publicos; ?></option>
                </select>
            </div>
            <div class="col-md-6 mb-3 align-self-end align-self-end d-none">
                <label for="reconocimiento_publico">¿Goza de reconocimiento público?</label>
                <select class="form-control" id="reconocimiento_publico" name="reconocimiento_publico">
                    <option value="<?= $this->afiliacion->af_reconocimiento_publico; ?>"><?= $this->afiliacion->af_reconocimiento_publico; ?></option>
                </select>
            </div>
            <div class="col-md-6 mb-3 align-self-end d-none">
                <label for="familiares">¿Tiene familiares hasta el segundo grado de consanguinidad y afinidad que
                    encajen
                    en los escenarios descritos previamente?</label>
                <select class="form-control" id="familiares" name="familiares">
                    <option value="">Seleccione..</option>
                    <option value="SI">SI</option>
                    <option value="NO">NO</option>
                </select>
            </div>
            <div class="col-md-6 mb-3 align-self-end">
                <label for="operaciones_moneda_extranjera">¿Realiza operaciones en moneda extranjera?</label>
                <select class="form-control" id="operaciones_moneda_extranjera" name="operaciones_moneda_extranjera" required oninvalid="console.log(this.name);">
                    <option value="<?= $this->afiliacion->af_operaciones_moneda_extranjera; ?>"><?= $this->afiliacion->af_operaciones_moneda_extranjera; ?></option>
                </select>
            </div>
            <div class="col-md-6 mb-3 align-self-end">
                <label for="cuentas_moneda_extranjera">¿Posee cuentas en moneda extranjera?</label>
                <select class="form-control" id="cuentas_moneda_extranjera" name="cuentas_moneda_extranjera" required oninvalid="console.log(this.name);">
                    <option value="<?= $this->afiliacion->af_cuentas_moneda_extranjera; ?>"><?= $this->afiliacion->af_cuentas_moneda_extranjera; ?></option>
                </select>
            </div>
            <div class="col-md-12 mb-3 align-self-end ">
                <label for="tipo_transaccion">Tipo de transaccion</label>
                <select class="form-control" id="tipo_transaccion" name="tipo_transaccion">
                    <option value="<?= $this->afiliacion->af_tipo_transaccion; ?>"><?= $this->afiliacion->af_tipo_transaccion; ?></option>
                </select>
            </div>
            <div class="col-md-p mb-3 align-self-end">
                <label for="banco_pep">Banco</label>
                <input value="<?= $this->afiliacion->af_banco_pep; ?>" type="text" class="form-control" id="banco_pep" name="banco_pep">
            </div>
            <div class="col-md-p mb-3 align-self-end">
                <label for="cuenta_pep">Nº de cuenta</label>
                <input value="<?= $this->afiliacion->af_cuenta_pep; ?>" type="text" class="form-control" id="cuenta_pep" name="cuenta_pep">
            </div>
            <div class="col-md-p mb-3 align-self-end">
                <label for="moneda">Moneda</label>
                <input value="<?= $this->afiliacion->af_moneda; ?>" type="text" class="form-control" id="moneda" name="moneda">
            </div>
            <div class="col-md-p mb-3 align-self-end">
                <label for="ciudad_pep">Ciudad</label>
                <input value="<?= $this->afiliacion->af_ciudad_pep; ?>" type="text" class="form-control" id="ciudad_pep" name="ciudad_pep">
            </div>
            <div class="col-md-p mb-3 align-self-end">
                <label for="pais">País</label>
                <input value="<?= $this->afiliacion->af_pais_pep; ?>" type="text" class="form-control" id="pais_pep" name="pais_pep">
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
                    <input type="text" class="form-control" id="nombres_familia" name="nombres_familia" value="<?php echo $value->nombres_familia ?>">
                </div>

                <div class="col-md-6 mb-3 align-self-end">
                    <label for="apellidos_familia">Apellidos</label>
                    <input type="text" class="form-control" id="apellidos_familia" name="apellidos_familia" value="<?php echo $value->apellidos_familia ?>">
                </div>
                <div class="col-md-3 mb-3 align-self-end">
                    <label for="fecha_nacimiento_familia">Fecha de nacimiento</label>
                    <input type="date" class="form-control" id="fecha_nacimiento_familia" name="fecha_nacimiento_familia" value="<?php echo $value->fecha_nacimiento_familia ?>">
                </div>
                <div class="col-md-3 mb-3 align-self-end">
                    <label for="lugar_nacimiento_familia">Lugar de nacimiento</label>
                    <select class="form-control" id="lugar_nacimiento_familia" name="lugar_nacimiento_familia">
                        <option value="">Seleccione...</option>
                        <?php foreach ($this->ciudades as $ciudad) : ?>
                            <option value="<?php echo $ciudad->codigo; ?>" <?php if ($value->lugar_nacimiento_familia == $ciudad->CityId) {
                                                                                echo 'selected';
                                                                            } ?>>
                                <?php echo  utf8_encode($ciudad->Municipio) . " (" . utf8_encode($ciudad->Departamento) . ")"; ?>
                            </option>

                        <?php endforeach ?>
                    </select>
                </div>

                <div class="col-md-3 mb-3 align-self-end">
                    <label for="documento_familia">Documento</label>
                    <input type="text" class="form-control" id="documento_familia" name="documento_familia" value="<?php echo $value->documento_familia ?>">
                </div>
                <div class="col-md-3 mb-3 align-self-end">
                    <label for="tipo_identificacion_familia">Tipo de identificación</label>
                    <select class="form-control" id="tipo_identificacion_familia" name="tipo_identificacion_familia">
                        <option value="<?php echo $value->tipo_identificacion_familia ?>">
                            <?php echo $value->tipo_identificacion_familia ?></option>

                    </select>
                </div>
                <div class="col-md-3 mb-3 align-self-end">
                    <label for="parentesco_familia">Parentesco</label>
                    <input type="text" class="form-control" id="parentesco_familia" name="parentesco_familia" value="<?php echo $value->parentesco_familia ?>">
                </div>
                <div class="col-md-5 mb-3 align-self-end d-none">
                    <label for="devolucion_fallecimiento">% devolución aportes y ahorro en caso de fallecimiento</label>
                    <input type="number" class="form-control" id="devolucion_fallecimiento" name="devolucion_fallecimiento" value="<?php echo $value->devolucion_fallecimiento ?>">
                </div>

            </div>
        <?php } ?>
        <div class="row">
            <div class="fondo-azul-claro p-3 text-center w-100 rounded-pill mt-5">
                <h4 class="m-0"> <strong>DATOS BENEFICIARIO</strong> </h4>
            </div>
        </div>
        <?php foreach ($this->afiliacionB as $key => $value) { ?>
            <div class="row my-4 py-4 px-2 caja-form">
                <div class="col-md-6 mb-3 align-self-end">
                    <label for="nombres_beneficiario">Nombres</label>
                    <input type="text" class="form-control" id="nombres_beneficiario" name="nombres_beneficiario" value="<?php echo $value->nombres_beneficiario ?>">
                </div>

                <div class="col-md-3 mb-3 align-self-end">
                    <label for="documento_beneficiario">Documento</label>
                    <input type="text" class="form-control" id="documento_beneficiario" name="documento_beneficiario" value="<?php echo $value->documento_beneficiario ?>">
                </div>
                <div class="col-md-3 mb-3 align-self-end">
                    <label for="tipo_identificacion_beneficiario">Tipo de identificación</label>
                    <select class="form-control" id="tipo_identificacion_beneficiario" name="tipo_identificacion_beneficiario">
                        <option value="<?php echo $value->tipo_identificacion_beneficiario ?>">
                            <?php echo $value->tipo_identificacion_beneficiario ?></option>

                    </select>
                </div>
                <div class="col-md-3 mb-3 align-self-end">
                    <label for="parentesco_beneficiario">Parentesco</label>
                    <input type="text" class="form-control" id="parentesco_beneficiario" name="parentesco_beneficiario" value="<?php echo $value->parentesco_beneficiario ?>">
                </div>
                <div class="col-md-5 mb-3 align-self-end ">
                    <label for="devolucion_beneficiario">% devolución aportes y ahorro en caso de fallecimiento</label>
                    <input type="number" class="form-control" id="devolucion_beneficiario" name="devolucion_beneficiario" value="<?php echo $value->devolucion_beneficiario ?>">
                </div>

            </div>
        <?php } ?>
        <div class="row">
            <div class="fondo-azul-claro p-3 text-center w-100 rounded-pill mt-5">
                <h4 class="m-0"> <strong>REFERENCIAS FAMILIARES</strong> </h4>
            </div>
        </div>
        <div class="row my-4 py-4 px-2 caja-form">
            <div class="col-md-6 mb-3 align-self-end">
                <label for="nombres_referencias_familiares">Nombres</label>
                <input type="text" class="form-control" id="nombres_referencias_familiares" name="nombres_referencias_familiares" value="<?php echo $this->afiliacion->af_nombres_referencias_familiares ?>">
            </div>
            <div class="col-md-6 mb-3 align-self-end">
                <label for="apellidos_referencias_familiares">Apellidos</label>
                <input type="text" class="form-control" id="apellidos_referencias_familiares" name="apellidos_referencias_familiares" value="<?php echo $this->afiliacion->af_apellidos_referencias_familiares ?>">
            </div>
            <div class="col-md-6 mb-3 align-self-end">
                <label for="celular_referencias_familiares">Celular</label>
                <input type="text" class="form-control" id="celular_referencias_familiares" name="celular_referencias_familiares" value="<?php echo $this->afiliacion->af_celular_referencias_familiares ?>">
            </div>
            <div class="col-md-6 mb-3 align-self-end">
                <label for="parentesco_referencias_familiares">Parentesco</label>
                <input type="text" class="form-control" id="parentesco_referencias_familiares" name="parentesco_referencias_familiares" value="<?php echo $this->afiliacion->af_parentesco_referencias_familiares ?>">
            </div>
        </div>
        <div class="row">
            <div class="fondo-azul-claro p-3 text-center w-100 rounded-pill mt-5">
                <h4 class="m-0"> <strong>REFERENCIAS PERSONALES</strong> </h4>
            </div>
        </div>
        <div class="row my-4 py-4 px-2 caja-form">
            <div class="col-md-6 mb-3 align-self-end">
                <label for="nombres_referencias_personales">Nombres</label>
                <input type="text" class="form-control" id="nombres_referencias_personales" name="nombres_referencias_personales" value="<?php echo $this->afiliacion->af_nombres_referencias_personales ?>">
            </div>
            <div class="col-md-6 mb-3 align-self-end">
                <label for="apellidos_referencias_personales">Apellidos</label>
                <input type="text" class="form-control" id="apellidos_referencias_personales" name="apellidos_referencias_personales" value="<?php echo $this->afiliacion->af_apellidos_referencias_personales ?>">
            </div>
            <div class="col-md-6 mb-3 align-self-end">
                <label for="celular_referencias_personales">Celular</label>
                <input type="text" class="form-control" id="celular_referencias_personales" name="celular_referencias_personales" value="<?php echo $this->afiliacion->af_celular_referencias_personales ?>">
            </div>
            <div class="col-md-6 mb-3 align-self-end">
                <label for="parentesco_referencias_personales">Parentesco</label>
                <input type="text" class="form-control" id="parentesco_referencias_personales" name="parentesco_referencias_personales" value="<?php echo $this->afiliacion->af_parentesco_referencias_personales ?>">
            </div>
        </div>


        <div class="row my-4 py-4 px-2 caja-form">
            <div class="col-md-12 mb-3 text-justify">
                <span class="texto-azul2">Manifiesto que la procedencia de los recursos con los que efectúo el (los)
                    pagos, abonos, consignaciones o cualquier tipo de transacción objetos de la presente solicitud, son
                    de origen lícito y corresponden a <input type="text" value="<?= $this->afiliacion->af_declaracion_origen; ?>" name="declaracion_origen" class="form-control d-inline" required style="width:200px"> adicionalmente bajo la
                    gravedad de juramento y de conformidad con lo establecido con el Estatuto Orgánico del Sistema
                    Financiero (decreto 663 de 1993), Ley 90 de 1995, la Circular Básica Jurídica de la Superintendencia
                    de la Economía Solidaria, la Circular Externa 004 de 2017 de la Superintendencia de la Economía
                    Solidaria y las demás normas legales concordantes sobre prevención de lavado de activos, declaro que
                    los recursos que hagan con ocasión de la presente solicitud son bien habidos y adquiridos por medios
                    lícitos y fueron adquiridos con recursos que no provienen de ninguna actividad ilícita de las
                    contempladas en el Código Penal Colombiano o en cualquier norma que lo modifique o adicione. No
                    admitiré y me cercioraré que terceros no efectúen depósitos o abonos en mis productos con recursos
                    provenientes del lavado de activos o actividades ilegales, ni efectuaré transacciones destinadas a
                    tales actividades o en favor de personas relacionadas con asuntos de esta naturaleza. Que mi nombre
                    no está incluido en la oficina de control de activos en el exterior (OFAC), o en cualquier lista de
                    similar naturaleza, o en alguna de carácter nacional y/o internacional; en las que se publiquen los
                    datos de las personas a quienes se les haya iniciado proceso judicial, actuación administrativa o
                    que hayan sido sancionadas y/o condenadas por las autoridades nacionales o internacionales, de
                    manera directa o indirecta, con actividades ilegales tales como narcotráfico, terrorismo o su
                    financiación, lavado de activos, tráfico de estupefacientes, secuestro extorsivo y trata de
                    personas, corrupción, peculado por apropiación, entre otras. Autorizo a FONKOBA a cancelar
                    unilateralmente y de manera inmediata, el o los contratos a que haya lugar, de comprobarse que tengo
                    vínculos comerciales o personales, con empresas o personas incursas en investigaciones judiciales o
                    listas públicas relacionadas con actividades ilícitas o que cometieron delitos y están requeridas
                    por la ley.
                    Si por cualquier motivo o por cualquier circunstancia el (los) dineros objetos de la presente
                    solicitud y/o contrato resulta(n) perseguidos judicialmente por cualquier autoridad nacional o
                    extranjera, es objeto de cualquier medida cautelar, de congelación o cualquier otra o es sujeto de
                    alguna investigación de carácter administrativa y/o judicial proveniente de cualquier acción
                    judicial o extrajudicial, y que se adelante con ocasión del origen de dicho dinero me (nos)
                    comprometo (comprometemos), expresa e irrevocablemente por medio del presente documento a favor de
                    FONKOBA a asumir los costos, gastos judiciales, incluidos los honorarios en que se incurran para la
                    defensa de dicho(s) dinero(s) con ocasión de cualquier actuación de cualquier naturaleza relacionada
                    y que se adelante con ocasión del origen de dicho dinero(s) ya sea judicial o extrajudicial y/o
                    administrativa y a indemnizar a FONKOBA por los daños y perjuicios que se generen con ocasión de
                    dicha actuación, de tal suerte que resulte indemne por cualquiera de tales conceptos.</span>
            </div>
            <div class="col-md-6 mb-3 align-self-end">
                <label for="autorizo_correo">Autoriza recibir información a través de su correo electrónico </label>
                <input type="text" class="form-control" id="autorizo_correo" value="<?= $this->afiliacion->af_autorizo_correo; ?>" name="autorizo_correo">
            </div>
            <div class="col-md-6 mb-3 align-self-end">
                <label for="autorizo_celular">Autoriza recibir información a través de mensajes de texto a su celular
                </label>
                <input type="text" class="form-control" id="autorizo_celular" value="<?= $this->afiliacion->af_autorizo_celular; ?>" name="autorizo_celular">
            </div>
            <div class="col-md-6 mb-3 align-self-end">
                <label for="plan_exequial">Desea adquirir información para un plan de previsión exequial? </label>
                <input type="text" class="form-control" id="plan_exequial" value="<?= $this->afiliacion->af_plan_exequial; ?>" name="plan_exequial">
            </div>
            <div class="col-md-6 mb-3 align-self-end">
                <label for="seguro_vida">Desea adquirir información sobre seguros de vida? </label>
                <input type="text" class="form-control" id="seguro_vida" value="<?= $this->afiliacion->af_seguro_vida; ?>" name="seguro_vida">
            </div>
            <div class="col-12">
                <p class="color-verde">Como constancia de haber leído y aceptado lo anterior, declaro que la informacion
                    que he suministrado es exacta en todas sus partes y me obligo a confirmar los datos suministrados y
                    actualizarlo anualmente</p>
            </div>
            <div class="col-md-6 mb-3 align-self-end">
                <label for="autorizacion_nombres">Nombres</label>
                <input type="text" class="form-control" id="autorizacion_nombres" name="autorizacion_nombres" value="<?php echo $this->afiliacion->af_autorizacion_nombres ?>" required>
            </div>
            <div class="col-md-6 mb-3 align-self-end">
                <label for="autorizacion_cedula">CC</label>
                <input type="text" class="form-control" id="autorizacion_cedula" name="autorizacion_cedula" value="<?php echo $this->afiliacion->af_autorizacion_cedula ?>" required>
            </div>


            <div class="form-check checkbox col-md-4 d-flex mb-3 justify-content-end mt-2 align-self-end">

                <label class="container-radio">Autorizo
                    <input checked type="checkbox" class="form-check-input" name="declaracion" value="0" id="declaracion" required>
                    <span class="checkmark"></span>
                </label>
            </div>
        </div>
        <div class="row">
            <div class="fondo-azul-claro p-3 text-center w-100 rounded-pill mt-5">
                <h4 class="m-0"> <strong>DOCUMENTOS</strong> </h4>
            </div>
        </div>
        <div class="row my-4 py-4 px-2 caja-form">

            <div class="col-md-1 mb-3 align-self-start">
                <span class="color-verde">Requisitos:</span>
            </div>
            <div class="col-md-11 pl-4 mb-3 align-self-end">
                <div class="col-12">
                    <p class="color-verde"> Fotocopia de cédula legible al 150% y certificado laboral.
                    </p>
                </div>
                <?php if ($this->afiliacion->af_archivo_cedula != "") { ?>
                    <div class="row col-12 mb-3">
                        <div class="col-md-3 align-self-center">
                            <span class="color-verde">Cédula</span>
                        </div>
                        <div class="col-md-9" id="">
                            <a class="btn btn-azul" href="/files/<?php echo $this->afiliacion->af_archivo_cedula ?>" target="_blank">Clic para ver el documento</a>
                        </div>
                    </div>
                <?php } ?>
                <?php if ($this->afiliacion->af_archivo_desprendible != "") { ?>
                    <div class="row col-12 mb-3">
                        <div class="col-md-3 align-self-center">
                            <span class="color-verde">Certificado Laboral</span>
                        </div>
                        <div class="col-md-9" id="">
                            <a class="btn btn-azul" href="/files/<?php echo $this->afiliacion->af_archivo_desprendible ?>" target="_blank">Clic para ver el documento</a>
                        </div>
                    </div>
                <?php } ?>
                <?php if ($this->afiliacion->af_archivo_contrato != "") { ?>
                    <div class="row col-12 mb-3">
                        <div class="col-md-3 align-self-center">
                            <span class="color-verde">Acta de inicio y/o contrato</span>
                        </div>
                        <div class="col-md-9" id="">
                            <a class="btn btn-azul" href="/files/<?php echo $this->afiliacion->af_archivo_contrato ?>" target="_blank">Clic para ver el documento</a>

                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>
        <input type="hidden" name="fecha_solicitud" value="<?php echo $this->afiliacion->af_fecha_solicitud ?>">
        <input type="hidden" name="validacion" value="<?php echo $this->afiliacion->af_validacion ?>">
        <input type="hidden" name="fecha_validacion" value="<?php echo $this->afiliacion->af_fecha_validacion ?>">

        <input type="hidden" name="id" value="<?php echo $this->afiliacion->af_id ?>">
        <div class="col-12 text-center mb-4">
            <button type="submit" class="btn btn-verde" target="_blank">Actualizar</button>
        </div>

</form>
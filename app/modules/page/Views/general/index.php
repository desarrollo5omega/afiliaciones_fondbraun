<?php echo $this->afiliacion->validacion ?>
<?php if(($this->aprobador->user_id>0) ){ ?>
<div class="container afiliaciones">
<div class="row">
        <div class="fondo-azul-claro p-3 text-center w-100 rounded-pill">
            <h4 class="m-0"> <strong>DATOS E INFORMACIÓN DEL SOLICITANTE</strong> </h4>
        </div>
    </div>
    <div class="row my-4 py-4 px-2 caja-form">
    <div class="col-md-12 mb-3 align-self-end">
                <label for="tipo_solicitud">Tipo de solicitud</label>
                <select class="form-control" id="tipo_solicitud" name="tipo_solicitud" disabled >
                    <option value="" selected >Seleccione...</option>
                    <option <?php if($this->afiliacion->tipo_solicitud =="Afiliacion"){echo " selected ";}?> value="Afiliacion">Afiliación</option>
					  <option <?php if($this->afiliacion->tipo_solicitud =="Reingreso"){echo " selected ";}?> value="Reingreso">Reingreso</option>
                    <option <?php if($this->afiliacion->tipo_solicitud =="Actualizacion de datos"){echo " selected ";}?> value="Actualizacion de datos">Actualización de datos</option>
                </select>
            </div>
        <div class="col-md-6 mb-3 align-self-end">
            <label for="nombres">Nombres</label>
            <input disabled type="text" class="form-control" id="nombres" name="nombres"
                value="<?php echo $this->afiliacion->nombres?>">
        </div>
        <div class="col-md-6 mb-3 align-self-end">
            <label for="apellidos">Apellidos</label>
            <input disabled type="text" class="form-control" id="apellidos" name="apellidos"
                value="<?php echo $this->afiliacion->apellidos?>">
        </div>

        <div class="col-md-3 mb-3 align-self-end">
            <label for="tipo_identificacion">Tipo de identificación</label>
            <select disabled class="form-control" id="tipo_identificacion" name="tipo_identificacion" required>
                <option value="<?php echo $this->afiliacion->tipo_identificacion?>">
                    <?php echo $this->afiliacion->tipo_identificacion?></option>
            </select>
        </div>
        <div class="col-md-3 mb-3 align-self-end">
            <label for="documento">Documento</label>
            <input disabled type="text" class="form-control" id="documento" name="documento"
                value="<?php echo $this->afiliacion->documento?>">
        </div>
        <div class="col-md-4 mb-3 align-self-end">
            <label for="fecha_expedicion">Fecha de expedición</label>
            <input disabled type="text" class="form-control" id="fecha_expedicion" name="fecha_expedicion"
                value="<?php echo $this->afiliacion->fecha_expedicion?>" required>
        </div>
        <div class="col-md-4 mb-3 align-self-end">
            <label for="autorizacion_expedicion">Lugar de expedición</label>
            <input disabled type="text" class="form-control" id="autorizacion_expedicion" name="autorizacion_expedicion"
                value="<?php echo $this->afiliacion->autorizacion_expedicion?>" required>
        </div>
        <div class="col-md-3 mb-3 align-self-end">
            <label for="nacionalidad">Nacionalidad</label>
            <input type="text" class="form-control" id="nacionalidad" name="nacionalidad"
                value="<?php echo $this->afiliacion->nacionalidad?>" disabled required>
        </div>
        <div class="col-md-3 mb-3 align-self-end">
            <label for="genero">Género</label>
            <select disabled class="form-control" id="genero" name="genero" required>
                <option value="<?php echo $this->afiliacion->genero?>">
                    <?php if($this->afiliacion->genero=="M"){echo "Masculino";}else{ echo "Femenino";}?></option>

            </select>
        </div>
        <div class="col-md-3 mb-3 align-self-end">
            <label for="fecha_nacimiento">Fecha de nacimiento</label>
            <input disabled type="date" class="form-control" id="fecha_nacimiento" name="fecha_nacimiento"
                max="<?php echo (date("Y")-18).date("-m-d"); ?>"
                value="<?php echo $this->afiliacion->fecha_nacimiento?>">
        </div>

        <div class="col-md-3 mb-3 align-self-end">
            <label for="lugar_nacimiento">Lugar de nacimiento</label>
            <select disabled class="form-control" id="lugar_nacimiento" name="lugar_nacimiento">
                <?php foreach ($this->ciudades as $ciudad): ?>
                <?php if($this->afiliacion->lugar_nacimiento==$ciudad->CityId){?> <option selected
                    value="<?php echo $ciudad->CityId; ?>"
                    <?php if($this->lugar_nacimiento==$ciudad->CityId){ echo 'selected'; } ?>>
                    <?php echo  utf8_encode($ciudad->Municipio)." (".utf8_encode($ciudad->Departamento).")"; ?></option>
                <?php }?>
                <?php endforeach ?>
            </select>
        </div>



        <div class="col-md-3 mb-3 align-self-end">
            <label for="estado_civil">Estado civil</label>
            <select disabled class="form-control" id="estado_civil" name="estado_civil" required>
                <option value="<?php echo $this->afiliacion->estado_civil?>">
                    <?php echo $this->afiliacion->estado_civil?></option>

            </select>
        </div>

        <div class="col-md-3 mb-3 align-self-end">
            <label for="personas_cargo">personas a cargo</label>
            <input disabled type="number" class="form-control" id="personas_cargo" name="personas_cargo"
                value="<?php echo $this->afiliacion->personas_cargo?>">
        </div>
        <div class="col-md-3 mb-3 align-self-end d-none">
            <label for="poder_publico">¿Es usted Persona Expuesta Públicamente(PEP)?</label>
            <input disabled type="text" class="form-control" id="poder_publico" name="poder_publico"
                value="<?php echo $this->afiliacion->poder_publico?>">
        </div>
        <div class="col-md-3 mb-3 align-self-end">
            <label for="recursos_publicos">Administra recursos públicos?</label>
            <input disabled type="text" class="form-control" id="recursos_publicos" name="recursos_publicos"
                value="<?php echo $this->afiliacion->recursos_publicos?>">
        </div>
        <div class="col-md-3 mb-3 align-self-end d-none">
            <label for="numero_hijos">Nº de Hijos</label>
            <input type="number" class="form-control" id="numero_hijos" name="numero_hijos" min="0" value=0 disabled
                value="<?php echo $this->afiliacion->numero_hijos?>">
        </div>
        <div class="col-md-3 mb-3 align-self-end">
            <label for="nivel_estudios">Nivel de estudios</label>
            <select disabled class="form-control" id="nivel_estudios" name="nivel_estudios">
                <option value="<?php echo $this->afiliacion->nivel_estudios?>">
                    <?php echo $this->afiliacion->nivel_estudios?></option>

            </select>
        </div>
        <div class="col-md-4 mb-3 align-self-end">
            <label for="profesion">Profesión</label>
            <input disabled type="text" class="form-control" id="profesion" name="profesion"
                value="<?php echo $this->afiliacion->profesion?>">
        </div>
        <div class="col-md-4 mb-3 align-self-end d-none">
            <label for="cooperativismo">¿Ha realizado cursos de cooperativismo?</label>
            <input disabled type="text" class="form-control" id="cooperativismo" name="cooperativismo"
                value="<?php echo $this->afiliacion->cooperativismo?>">
        </div>
        <div class="col-md-4 mb-3 align-self-end">
            <label for="direccion_residencia">Dirección de residencia</label>
            <input disabled type="text" class="form-control" id="direccion_residencia" name="direccion_residencia"
                value="<?php echo $this->afiliacion->direccion_residencia?>">
        </div>
        <div class="col-md-4 mb-3 align-self-end">
            <label for="barrio">Barrio</label>
            <input disabled type="text" class="form-control" id="barrio" name="barrio"
                value="<?php echo $this->afiliacion->barrio?>">
        </div>
        <div class="col-md-4 mb-3 align-self-end">
            <label for="localidad">localidad</label>
            <input disabled type="text" class="form-control" id="localidad" name="localidad"
                value="<?php echo $this->afiliacion->localidad?>">
        </div>
        <div class="col-md-3 mb-3 align-self-end">
            <label for="estrato">Estrato</label>
            <select disabled class="form-control" id="estrato" name="estrato">
                <option value="<?php echo $this->afiliacion->estrato?>"><?php echo $this->afiliacion->estrato?></option>

            </select>
        </div>
        <div class="col-md-3 mb-3 align-self-end">
            <label for="reside_vivienda">Vivienda</label>
            <select disabled class="form-control" id="reside_vivienda" name="reside_vivienda">
                <option value="<?php echo $this->afiliacion->reside_vivienda?>">
                    <?php echo $this->afiliacion->reside_vivienda?></option>

            </select>
        </div>
        <div class="col-md-3 mb-3 align-self-end">
            <label for="telefono_personal">Teléfono Fijo</label>
            <input disabled type="text" class="form-control" id="telefono_personal" name="telefono_personal"
                value="<?php echo $this->afiliacion->telefono_personal?>">
        </div>
        <div class="col-md-3 mb-3 align-self-end">
            <label for="celular">Celular</label>
            <input disabled type="text" class="form-control" id="celular" name="celular"
                value="<?php echo $this->afiliacion->celular?>">
        </div>
        <div class="col-md-3 mb-3 align-self-end">
            <label for="depto">Departamento</label>
            <select id="depto" class="form-control" name="depto" disabled>
                <?php foreach ($this->departamentos as $key => $value): ?>
                <?php if($this->afiliacion->depto==$value->StateId){?> <option selected
                    value="<?php echo $value->StateId ?>"
                    <?php if($this->afiliacion->depto==$value->StateId){ echo 'selected'; } ?>>
                    <?php echo  utf8_encode($value->Description) ?></option>
                <?php }?>
                <?php endforeach ?>
                <select>
        </div>
        <div class="col-md-3 mb-3 align-self-end">
            <label for="residencia_ciudad">Ciudad</label>
            <select disabled class="form-control" id="residencia_ciudad" name="residencia_ciudad">
                <?php foreach ($this->ciudades as $ciudad): ?>
                <?php if($this->afiliacion->residencia_ciudad==$ciudad->CityId){?> <option selected
                    value="<?php echo $ciudad->CityId; ?>"
                    <?php if($this->residencia_ciudad==$ciudad->CityId){ echo 'selected'; } ?>>
                    <?php echo  utf8_encode($ciudad->Municipio)." (".utf8_encode($ciudad->Departamento).")"; ?></option>
                <?php }?>
                <?php endforeach ?>
            </select>
        </div>






        <div class="col-md-4 mb-3 align-self-end">
            <label for="correo">Correo electrónico personal</label>
            <input disabled type="email" class="form-control" id="correo" name="correo"
                value="<?php echo $this->afiliacion->correo?>">
        </div>
        <div class="col-md-3 mb-3 align-self-end">
            <label for="familiares_vinculados">¿Tiene familiares vinculados a FONKOBA?</label>
            <input disabled type="text" class="form-control" id="familiares_vinculados" name="familiares_vinculados"
                value="<?php echo $this->afiliacion->familiares_vinculados?>">
        </div>
        <div class="col-md-3 mb-3 align-self-end">
            <label for="nombre_vinculados">Nombres y apellidos</label>
            <input disabled type="text" class="form-control" id="nombre_vinculados" name="nombre_vinculados"
                value="<?php echo $this->afiliacion->nombre_vinculados?>">
        </div>
        <div class="col-md-3 mb-3 align-self-end">
            <label for="parentesco_vinculados">Parentesco</label>
            <input disabled type="text" class="form-control" id="parentesco_vinculados" name="parentesco_vinculados"
                value="<?php echo $this->afiliacion->parentesco_vinculados?>">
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
            <select disabled class="form-control" id="tipo_vinculacion" name="tipo_vinculacion">
                <option value="<?php echo $this->afiliacion->tipo_vinculacion?>">
                    <?php echo $this->afiliacion->tipo_vinculacion?></option>

            </select>

        </div>
        <div class="col-md-3 mb-3 align-self-start">
            <label for="empresa">Nombre de la empresa</label>
            <input type="text" class="form-control" id="empresa" name="empresa"
                value="<?php echo $this->afiliacion->empresa?>" disabled>
        </div>
        <div class="col-md-3 mb-3 align-self-start">
            <label for="sede_laboral">Regional en la que labora</label>
            <select name="sede_laboral" id="sede_laboral" required class="form-control" disabled>
                <option value="" <?php if($this->afiliacion->sede_laboral==""){ echo 'selected'; } ?>>Seleccione...
                </option>
                <?php foreach ($this->regional as $key => $value): ?>
                <option value="<?php echo $value->id; ?>"
                    <?php if($this->afiliacion->sede_laboral==$value->id){ echo 'selected';} ?>>
                    <?php echo $value->nombre; ?></option>
                <?php endforeach ?>
            </select>
        </div>
        <div class="col-md-3 mb-3 align-self-start">
            <label for="fecha_ingreso">Fecha de ingreso a la entidad</label>
            <input disabled type="date" class="form-control" id="fecha_ingreso" name="fecha_ingreso"
                value="<?php echo $this->afiliacion->fecha_ingreso?>">
        </div>
        <div class="col-md-3 mb-3 align-self-start">
            <label for="tipo_contrato">Tipo de contrato</label>
            <input type="text" class="form-control" id="tipo_contrato" name="tipo_contrato" disabled
                value="<?php echo $this->afiliacion->tipo_contrato?>">
        </div>
        <div class="col-md-3 mb-3 align-self-start d-none">
            <label for="actividad_economica">Actividad económica CIUU</label>
            <input type="text" class="form-control" id="actividad_economica" name="actividad_economica" disabled
                value="<?php echo $this->afiliacion->actividad_economica?>">
        </div>

        <div class="col-md-3 mb-3 align-self-end">
            <label for="cargo">Cargo</label>
            <select disabled class="form-control" id="cargo" name="cargo">
                <option value="<?php echo $this->afiliacion->cargo?>"><?php echo $this->afiliacion->cargo?></option>

            </select>
        </div>

        <div class="col-md-3 mb-3 align-self-start">
            <label for="modalidad_contrato">Modalidad de contrato</label>
            <input disabled type="text" class="form-control" id="modalidad_contrato" name="modalidad_contrato"
                value="<?php echo $this->afiliacion->modalidad_contrato?>">
        </div>
        <div class="col-md-3 mb-3 align-self-end">
            <label for="departamento_empresa">Departamento </label>
            <select id="departamento_empresa" class="form-control" name="departamento_empresa" disabled
                onchange='cambiar_datos2();'>
                <?php foreach ($this->departamentos as $key => $value): ?>
                <?php if($this->afiliacion->departamento_empresa==$value->StateId){?> <option selected
                    value="<?php echo $value->StateId ?>"
                    <?php if($this->afiliacion->departamento_empresa==$value->StateId){ echo 'selected'; } ?>>
                    <?php echo  utf8_encode($value->Description) ?></option>
                <?php }?>
                <?php endforeach ?>
            </select>
        </div>
        <div class="col-md-3 mb-3 align-self-end">
            <label for="ciudad_empresa">Ciudad</label>
            <select class="form-control" id="ciudad_empresa" name="ciudad_empresa" disabled
                oninvalid="console.log(this.name);">
                <?php foreach ($this->ciudades as $ciudad): ?>
                <?php if($this->afiliacion->ciudad_empresa==$ciudad->CityId){?> <option selected
                    value="<?php echo $ciudad->CityId; ?>"
                    <?php if($this->ciudad_empresa==$ciudad->CityId){ echo 'selected'; } ?>>
                    <?php echo  utf8_encode($ciudad->Municipio)." (".utf8_encode($ciudad->Departamento).")"; ?></option>
                <?php }?>
                <?php endforeach ?>
            </select>
        </div>




        <div class="col-md-3 mb-3 align-self-end">
            <label for="telefono">Teléfono Fijo</label>
            <input disabled type="number" class="form-control" id="telefono" name="telefono"
                value="<?php echo $this->afiliacion->telefono?>">
        </div>
        <div class="col-md-3 mb-3 align-self-end">
            <label for="ext">Ext</label>
            <input disabled type="number" class="form-control" id="ext" name="ext"
                value="<?php echo $this->afiliacion->ext?>">
        </div>
        <div class="col-md-3 mb-3 align-self-end">
            <label for="correo_laboral">Correo electrónico</label>
            <input disabled type="email" class="form-control" id="correo_laboral" name="correo_laboral"
                value="<?php echo $this->afiliacion->correo_laboral?>">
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
                pensionado, para que descuente el</span><input type="number" class="form-control  mx-2 col-md-2"
                id="porcentaje_aporteahorro" name="porcentaje_aporteahorro"
                value="<?php echo $this->afiliacion->porcentaje_aporteahorro?>" disabled value="0" min="0"> <span
                class="texto-azul2">% (mínimo el 5% y máximo el 10%), sobre mi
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
            <input disabled type="text" class="form-control" id="cuenta_nomina" name="cuenta_nomina"
                value="<?php echo $this->afiliacion->cuenta_nomina?>">
        </div>

        <div class="col-md-4 mb-3 align-self-end">
            <label for="banco">Banco</label>
            <input disabled type="text" class="form-control" id="banco" name="banco"
                value="<?php echo $this->afiliacion->banco?>">
        </div>
        <div class="col-md-4 mb-3 align-self-end">
            <label for="tipo_cuenta">Tipo de cuenta</label>
            <select disabled class="form-control" id="tipo_cuenta" name="tipo_cuenta">
                <option value="<?php echo $this->afiliacion->tipo_cuenta?>">
                    <?php echo $this->afiliacion->tipo_cuenta?>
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
            <input type="text" class="form-control" id="sueldo_pension" name="sueldo_pension" onkeyup="puntitos(this);"
                value="<?= number_format($this->afiliacion->sueldo_pension); ?>" disabled>
        </div>
        <div class="col-md-6 mb-3 align-self-end d-none">
            <label for="inmuebles">Inmuebles</label>
            <input type="text" class="form-control" id="inmuebles" name="inmuebles" onkeyup="puntitos(this);"
                value="<?= $this->afiliacion->inmuebles; ?>" disabled>
        </div>
        <div class="col-md-6 mb-3 align-self-end d-none">
            <label for="honorarios">Honorarios</label>
            <input type="text" class="form-control" id="honorarios" name="honorarios" onkeyup="puntitos(this);"
                value="<?= $this->afiliacion->honorarios; ?>" disabled>
        </div>
        <div class="col-md-6 mb-3 align-self-end d-none">
            <label for="vehiculos">Vehículos</label>
            <input type="text" class="form-control" id="vehiculos" name="vehiculos" onkeyup="puntitos(this);"
                value="<?= $this->afiliacion->vehiculos; ?>" disabled>
        </div>
        <div class="col-md-6 mb-3 align-self-end">
            <label for="ingresos_mensuales">Ingresos mensuales</label>
            <input type="text" class="form-control" id="ingresos_mensuales" name="ingresos_mensuales"
                value="<?= number_format($this->afiliacion->ingresos_mensuales); ?>" onkeyup="puntitos(this);" disabled>
        </div>
        <div class="col-md-6 mb-3 align-self-end">
            <label for="egresos_mensuales">Egresos (Gastos) mensuales</label>
            <input type="text" class="form-control" id="egresos_mensuales" name="egresos_mensuales"
                value="<?= number_format($this->afiliacion->egresos_mensuales); ?>" onkeyup="puntitos(this);" disabled>
        </div>
        <div class="col-md-6 mb-3 align-self-end">
            <label for="total_pasivos">Total pasivos</label>
            <input type="text" class="form-control" id="total_pasivos" name="total_pasivos"
                value="<?= number_format($this->afiliacion->total_pasivos); ?>" onkeyup="puntitos(this);" disabled>
        </div>
        <div class="col-md-6 mb-3 align-self-end">
            <label for="total_activos">Total activos</label>
            <input type="text" class="form-control" id="total_activos" name="total_activos"
                value="<?= number_format($this->afiliacion->total_activos); ?>" onkeyup="puntitos(this);" disabled>
        </div>
        <div class="col-md-6 mb-3 align-self-end">
            <label for="total_patrimonio">Total patrimonio</label>
            <input type="text" class="form-control" id="total_patrimonio" name="total_patrimonio"
                value="<?= number_format($this->afiliacion->total_patrimonio); ?>" onkeyup="puntitos(this);" disabled>
        </div>
        <div class="col-md-6 mb-3 align-self-end">
            <label for="otros_ingresos">Otros Ingresos</label>
            <input type="text" class="form-control" id="otros_ingresos" name="otros_ingresos"
                value="<?= number_format($this->afiliacion->otros_ingresos); ?>" onkeyup="puntitos(this);" disabled>
        </div>
        <div class="col-md-6 mb-3 align-self-end d-none">
            <label for="otros_activos">Otros</label>
            <input type="text" class="form-control" id="otros_activos" name="otros_activos"
                value="<?= number_format($this->afiliacion->otros_activos); ?>" onkeyup="puntitos(this);" disabled>
        </div>











        <div class="col-md-6  mb-3 align-self-end">
            <label for="descripcion_otros_ingresos">Detalle de los ingresos</label>
            <input type="text" class="form-control" id="descripcion_otros_ingresos"
                value="<?= $this->afiliacion->descripcion_otros_ingresos; ?>" name="descripcion_otros_ingresos"
                disabled>
        </div>
        <div class="col-md-3  mb-3 align-self-end">
            <label for="declara_renta">¿declara renta?</label>
            <input type="text" class="form-control" id="declara_renta" value="<?= $this->afiliacion->declara_renta; ?>"
                name="declara_renta" disabled>
        </div>


        <div class="col-md-3  mb-3 align-self-end d-none">
            <label for="suma_aporte">Valor aporte mensual a FONKOBA</label>
            <input type="text" class="form-control" id="suma_aporte" value="<?= $this->afiliacion->suma_aporte; ?>"
                name="suma_aporte" disabled>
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
            <input type="text" class="form-control" id="porcentaje_aporteahorro"
                value="<?= $this->afiliacion->porcentaje_aporteahorro; ?>" name="porcentaje_aporteahorro" disabled>
        </div>
        <div class="col-md-3  mb-3 align-self-end">
            <label for="sistema_pago">Sistema de pago</label>
            <input type="text" class="form-control" id="sistema_pago" value="<?= $this->afiliacion->sistema_pago; ?>"
                name="sistema_pago" disabled>
        </div>
        <div class="col-md-4 mb-3 align-self-end">
            <label for="entidad_bancaria">Porcentaje a aportar sobre su salario básico</label>
            <input type="text" class="form-control" id="entidad_bancaria"
                value="<?= $this->afiliacion->entidad_bancaria; ?>" name="entidad_bancaria" disabled>
        </div>
        <div class="col-md-4 mb-3 align-self-end">
            <label for="cuenta_tipo_banco">Porcentaje a aportar sobre su salario básico</label>
            <input type="text" class="form-control" id="cuenta_tipo_banco"
                value="<?= $this->afiliacion->cuenta_tipo_banco; ?>" name="cuenta_tipo_banco" disabled>
        </div>
        <div class="col-md-4 mb-3 align-self-end">
            <label for="cuenta_numero">Porcentaje a aportar sobre su salario básico</label>
            <input type="text" class="form-control" id="cuenta_numero" value="<?= $this->afiliacion->cuenta_numero; ?>"
                name="cuenta_numero" disabled>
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
            <input type="text" class="form-control" id="tipo_vivienda" value="<?= $this->afiliacion->tipo_vivienda; ?>"
                name="tipo_vivienda" disabled>
        </div>
        <div class="col-md-3 mb-3 align-self-end">
            <label for="matricula_vivienda">No. Matrícula</label>
            <input type="text" class="form-control" id="matricula_vivienda"
                value="<?= $this->afiliacion->matricula_vivienda; ?>" name="matricula_vivienda" disabled>
        </div>
        <div class="col-md-3 mb-3 align-self-end">
            <label for="direccion_vivienda">Dirección</label>
            <input type="text" class="form-control" id="direccion_vivienda"
                value="<?= $this->afiliacion->direccion_vivienda; ?>" name="direccion_vivienda" disabled>
        </div>
        <div class="col-md-3 mb-3 align-self-end">
            <label for="ciudad_vivienda">Ciudad</label>
            <select disabled class="form-control" id="ciudad_vivienda" name="ciudad_vivienda">
                <?php foreach ($this->ciudades as $ciudad): ?>
                <?php if($this->afiliacion->ciudad_vivienda==$ciudad->CityId){?> <option selected
                    value="<?php echo $ciudad->CityId; ?>"
                    <?php if($this->ciudad_vivienda==$ciudad->CityId){ echo 'selected'; } ?>>
                    <?php echo  utf8_encode($ciudad->Municipio)." (".utf8_encode($ciudad->Departamento).")"; ?></option>
                <?php }?>
                <?php endforeach ?>
            </select>
        </div>
        <div class="col-md-4 mb-3 align-self-end">
            <label for="vivienda_valor_comercial">Valor comercial</label>
            <input type="text" class="form-control" id="vivienda_valor_comercial" name="vivienda_valor_comercial"
                onkeyup="puntitos(this);" value="<?= number_format($this->afiliacion->vivienda_valor_comercial); ?>"
                disabled>
        </div>
        <div class="col-md-4 mb-3 align-self-end">
            <label for="hipoteca">Hipoteca</label>
            <input type="text" class="form-control" id="hipoteca" value="<?= $this->afiliacion->hipoteca; ?>"
                name="hipoteca" disabled>
        </div>
        <div class="col-md-3 mb-3 align-self-end">
            <label for="saldo_hipoteca">Saldo Deuda</label>
            <input type="text" class="form-control" id="saldo_hipoteca" name="saldo_hipoteca" onkeyup="puntitos(this);"
                value="<?= number_format($this->afiliacion->saldo_hipoteca); ?>" disabled>
        </div>
        <div class="col-md-12 d-flex mb-3 align-self-end">
            <label for="vivienda_afavor" class="col-3">A favor de</label>
            <input type="text" class="form-control" id="vivienda_afavor"
                value="<?= $this->afiliacion->vivienda_afavor; ?>" name="vivienda_afavor" disabled>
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
            <input type="text" class="form-control" id="posee_vehiculo"
                value="<?= $this->afiliacion->posee_vehiculo; ?>" name="posee_vehiculo" disabled>
        </div>
        <div class="col-md-6 mb-3 align-self-end">
            <label for="vehiculo_marca">Marca</label>
            <input type="text" class="form-control" id="vehiculo_marca"
                value="<?= $this->afiliacion->vehiculo_marca; ?>" name="vehiculo_marca" disabled>
        </div>
        <div class="col-md-3 mb-3 align-self-end">
            <label for="vehiculo_modelo">Modelo</label>
            <input type="text" class="form-control" id="vehiculo_modelo"
                value="<?= $this->afiliacion->vehiculo_modelo; ?>" name="vehiculo_modelo" disabled>
        </div>
        <div class="col-md-3 mb-3 align-self-end">
            <label for="vehiculo_placa">Placa</label>
            <input type="text" class="form-control" id="vehiculo_placa"
                value="<?= $this->afiliacion->vehiculo_placa; ?>" name="vehiculo_placa" disabled>
        </div>
        <div class="col-md-3 mb-3 align-self-end d-none">
            <label for="vehiculo_tipo">Tipo</label>
            <input type="text" class="form-control" id="vehiculo_tipo" value="<?= $this->afiliacion->vehiculo_tipo; ?>"
                name="vehiculo_tipo" disabled>
        </div>
        <div class="col-md-3 mb-3 align-self-end">
            <label for="saldo_prenda">Saldo deuda</label>
            <input type="text" class="form-control" id="saldo_prenda"
                value="<?= number_format($this->afiliacion->saldo_prenda); ?>" name="saldo_prenda"
                onkeyup="puntitos(this);" disabled>
        </div>
        <div class="col-md-3 mb-3 align-self-end">
            <label for="prenda">Prenda</label>
            <input type="text" class="form-control" id="prenda" value="<?= $this->afiliacion->prenda; ?>" name="prenda"
                disabled>

        </div>
        <div class="col-md-6 mb-3 align-self-end">
            <label for="prenda_valor_comercial">Valor comercial</label>
            <input type="text" class="form-control" id="prenda_valor_comercial"
                value="<?= number_format($this->afiliacion->prenda_valor_comercial); ?>" name="prenda_valor_comercial"
                onkeyup="puntitos(this);" disabled>
        </div>
        <div class="col-md-6  mb-3 align-self-end">
            <label for="prenda_afavor">A favor de</label>
            <input type="text" class="form-control" value="<?= $this->afiliacion->prenda_afavor; ?>" id="prenda_afavor"
                name="prenda_afavor" disabled>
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
            <input type="text" class="form-control" value="<?= $this->afiliacion->envio_correspondencia; ?>"
                id="envio_correspondencia" name="envio_correspondencia" disabled>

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
            <select disabled class="form-control" id="poder_publico" name="poder_publico" onchange="pep(this)" required
                oninvalid="console.log(this.name);">
                <option value="<?= $this->afiliacion->poder_publico; ?>"><?= $this->afiliacion->poder_publico; ?></option>
            </select>
        </div>
        <div class="col-md-6 mb-3 align-self-end">
            <label for="recursos_publicos">Administra recursos públicos?</label>
            <select disabled class="form-control" id="recursos_publicos" name="recursos_publicos" required
                oninvalid="console.log(this.name);">
                <option value="<?= $this->afiliacion->recursos_publicos; ?>"><?= $this->afiliacion->recursos_publicos; ?></option>
            </select>
        </div>
        <div class="col-md-6 mb-3 align-self-end align-self-end d-none">
            <label for="reconocimiento_publico">¿Goza de reconocimiento público?</label>
            <select disabled class="form-control" id="reconocimiento_publico" name="reconocimiento_publico">
            <option value="<?= $this->afiliacion->reconocimiento_publico; ?>"><?= $this->afiliacion->reconocimiento_publico; ?></option>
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
            <select disabled class="form-control" id="operaciones_moneda_extranjera" name="operaciones_moneda_extranjera"
                required oninvalid="console.log(this.name);">
                <option value="<?= $this->afiliacion->operaciones_moneda_extranjera; ?>"><?= $this->afiliacion->operaciones_moneda_extranjera; ?></option>
            </select>
        </div>
        <div class="col-md-6 mb-3 align-self-end">
            <label for="cuentas_moneda_extranjera">¿Posee cuentas en moneda extranjera?</label>
            <select disabled class="form-control" id="cuentas_moneda_extranjera" name="cuentas_moneda_extranjera" required
                oninvalid="console.log(this.name);">
                <option value="<?= $this->afiliacion->cuentas_moneda_extranjera; ?>"><?= $this->afiliacion->cuentas_moneda_extranjera; ?></option>
            </select>
        </div>
        <div class="col-md-12 mb-3 align-self-end ">
            <label for="tipo_transaccion">Tipo de transaccion</label>
            <select disabled class="form-control" id="tipo_transaccion" name="tipo_transaccion">
            <option value="<?= $this->afiliacion->tipo_transaccion; ?>"><?= $this->afiliacion->tipo_transaccion; ?></option>
            </select>
        </div>
        <div class="col-md-p mb-3 align-self-end">
            <label for="banco_pep">Banco</label>
            <input disabled value="<?= $this->afiliacion->banco_pep; ?>" type="text" class="form-control" id="banco_pep" name="banco_pep">
        </div>
        <div class="col-md-p mb-3 align-self-end">
            <label for="cuenta_pep">Nº de cuenta</label>
            <input disabled value="<?= $this->afiliacion->cuenta_pep; ?>" type="text" class="form-control" id="cuenta_pep" name="cuenta_pep">
        </div>
        <div class="col-md-p mb-3 align-self-end">
            <label for="moneda">Moneda</label>
            <input disabled value="<?= $this->afiliacion->moneda; ?>" type="text" class="form-control" id="moneda" name="moneda">
        </div>
        <div class="col-md-p mb-3 align-self-end">
            <label for="ciudad_pep">Ciudad</label>
            <input disabled value="<?= $this->afiliacion->ciudad_pep; ?>" type="text" class="form-control" id="ciudad_pep" name="ciudad_pep">
        </div>
        <div class="col-md-p mb-3 align-self-end">
            <label for="pais">País</label>
            <input disabled value="<?= $this->afiliacion->pais_pep; ?>" type="text" class="form-control" id="pais_pep" name="pais_pep">
        </div>
    </div>
    <div class="row">
        <div class="fondo-azul-claro p-3 text-center w-100 rounded-pill mt-5">
            <h4 class="m-0"> <strong>DESCRIPCIÓN DEL GRUPO FAMILIAR</strong> </h4>
        </div>
    </div>
    <?php foreach($this->afiliacionGf as $key =>$value){?>
    <div class="row my-4 py-4 px-2 caja-form">
        <div class="col-md-6 mb-3 align-self-end">
            <label for="nombres_familia">Nombres</label>
            <input disabled type="text" class="form-control" id="nombres_familia" name="nombres_familia"
                value="<?php echo $value->nombres_familia?>">
        </div>

        <div class="col-md-6 mb-3 align-self-end">
            <label for="apellidos_familia">Apellidos</label>
            <input disabled type="text" class="form-control" id="apellidos_familia" name="apellidos_familia"
                value="<?php echo $value->apellidos_familia?>">
        </div>
        <div class="col-md-3 mb-3 align-self-end">
            <label for="fecha_nacimiento_familia">Fecha de nacimiento</label>
            <input disabled type="date" class="form-control" id="fecha_nacimiento_familia"
                name="fecha_nacimiento_familia" value="<?php echo $value->fecha_nacimiento_familia?>">
        </div>
        <div class="col-md-3 mb-3 align-self-end">
            <label for="lugar_nacimiento_familia">Lugar de nacimiento</label>
            <select disabled class="form-control" id="lugar_nacimiento_familia" name="lugar_nacimiento_familia">
                <option value="" selected>Seleccione...</option>
                <?php foreach ($this->ciudades as $ciudad): ?>
                <?php if($value->lugar_nacimiento_familia==$ciudad->codigo){?> <option selected
                    value="<?php echo $ciudad->codigo; ?>"
                    <?php if($this->ciudad_documento==$ciudad->codigo){ echo 'selected'; } ?>>
                    <?php echo  utf8_encode($ciudad->nombre)." (".utf8_encode($ciudad->departamento).")"; ?>
                </option>
                <?php }?>
                <?php endforeach ?>
            </select>
        </div>

        <div class="col-md-3 mb-3 align-self-end">
            <label for="documento_familia">Documento</label>
            <input disabled type="text" class="form-control" id="documento_familia" name="documento_familia"
                value="<?php echo $value->documento_familia?>">
        </div>
        <div class="col-md-3 mb-3 align-self-end">
            <label for="tipo_identificacion_familia">Tipo de identificación</label>
            <select disabled class="form-control" id="tipo_identificacion_familia" name="tipo_identificacion_familia">
                <option value="<?php echo $value->tipo_identificacion_familia?>">
                    <?php echo $value->tipo_identificacion_familia?></option>

            </select>
        </div>
        <div class="col-md-3 mb-3 align-self-end">
            <label for="parentesco_familia">Parentesco</label>
            <input disabled type="text" class="form-control" id="parentesco_familia" name="parentesco_familia"
                value="<?php echo $value->parentesco_familia?>">
        </div>
        <div class="col-md-5 mb-3 align-self-end d-none">
            <label for="devolucion_fallecimiento">% devolución aportes y ahorro en caso de fallecimiento</label>
            <input disabled type="number" class="form-control" id="devolucion_fallecimiento"
                name="devolucion_fallecimiento" value="<?php echo $value->devolucion_fallecimiento?>">
        </div>

    </div>
    <?php } ?>
    <div class="row">
        <div class="fondo-azul-claro p-3 text-center w-100 rounded-pill mt-5">
            <h4 class="m-0"> <strong>DATOS BENEFICIARIO</strong> </h4>
        </div>
    </div>
    <?php foreach($this->afiliacionB as $key =>$value){?>
    <div class="row my-4 py-4 px-2 caja-form">
        <div class="col-md-6 mb-3 align-self-end">
            <label for="nombres_beneficiario">Nombres</label>
            <input disabled type="text" class="form-control" id="nombres_beneficiario" name="nombres_beneficiario"
                value="<?php echo $value->nombres_beneficiario?>">
        </div>

        <div class="col-md-3 mb-3 align-self-end">
            <label for="documento_beneficiario">Documento</label>
            <input disabled type="text" class="form-control" id="documento_beneficiario" name="documento_beneficiario"
                value="<?php echo $value->documento_beneficiario?>">
        </div>
        <div class="col-md-3 mb-3 align-self-end">
            <label for="tipo_identificacion_beneficiario">Tipo de identificación</label>
            <select disabled class="form-control" id="tipo_identificacion_beneficiario"
                name="tipo_identificacion_beneficiario">
                <option value="<?php echo $value->tipo_identificacion_beneficiario?>">
                    <?php echo $value->tipo_identificacion_beneficiario?></option>

            </select>
        </div>
        <div class="col-md-3 mb-3 align-self-end">
            <label for="parentesco_beneficiario">Parentesco</label>
            <input disabled type="text" class="form-control" id="parentesco_beneficiario" name="parentesco_beneficiario"
                value="<?php echo $value->parentesco_beneficiario?>">
        </div>
        <div class="col-md-5 mb-3 align-self-end ">
            <label for="devolucion_beneficiario">% devolución aportes y ahorro en caso de fallecimiento</label>
            <input disabled type="number" class="form-control" id="devolucion_beneficiario"
                name="devolucion_beneficiario" value="<?php echo $value->devolucion_beneficiario?>">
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
            <input disabled type="text" class="form-control" id="nombres_referencias_familiares"
                name="nombres_referencias_familiares"
                value="<?php echo $this->afiliacion->nombres_referencias_familiares?>">
        </div>
        <div class="col-md-6 mb-3 align-self-end">
            <label for="apellidos_referencias_familiares">Apellidos</label>
            <input disabled type="text" class="form-control" id="apellidos_referencias_familiares"
                name="apellidos_referencias_familiares"
                value="<?php echo $this->afiliacion->apellidos_referencias_familiares?>">
        </div>
        <div class="col-md-6 mb-3 align-self-end">
            <label for="celular_referencias_familiares">Celular</label>
            <input disabled type="text" class="form-control" id="celular_referencias_familiares"
                name="celular_referencias_familiares"
                value="<?php echo $this->afiliacion->celular_referencias_familiares?>">
        </div>
        <div class="col-md-6 mb-3 align-self-end">
            <label for="parentesco_referencias_familiares">Parentesco</label>
            <input disabled type="text" class="form-control" id="parentesco_referencias_familiares"
                name="parentesco_referencias_familiares"
                value="<?php echo $this->afiliacion->parentesco_referencias_familiares?>">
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
            <input disabled type="text" class="form-control" id="nombres_referencias_personales"
                name="nombres_referencias_personales"
                value="<?php echo $this->afiliacion->nombres_referencias_personales?>">
        </div>
        <div class="col-md-6 mb-3 align-self-end">
            <label for="apellidos_referencias_personales">Apellidos</label>
            <input disabled type="text" class="form-control" id="apellidos_referencias_personales"
                name="apellidos_referencias_personales"
                value="<?php echo $this->afiliacion->apellidos_referencias_personales?>">
        </div>
        <div class="col-md-6 mb-3 align-self-end">
            <label for="celular_referencias_personales">Celular</label>
            <input disabled type="text" class="form-control" id="celular_referencias_personales"
                name="celular_referencias_personales"
                value="<?php echo $this->afiliacion->celular_referencias_personales?>">
        </div>
        <div class="col-md-6 mb-3 align-self-end">
            <label for="parentesco_referencias_personales">Parentesco</label>
            <input disabled type="text" class="form-control" id="parentesco_referencias_personales"
                name="parentesco_referencias_personales"
                value="<?php echo $this->afiliacion->parentesco_referencias_personales?>">
        </div>
    </div>


    <div class="row my-4 py-4 px-2 caja-form">
        <div class="col-md-12 mb-3 text-justify">
            <span class="texto-azul2">Manifiesto que la procedencia de los recursos con los que efectúo el (los)
                pagos, abonos, consignaciones o cualquier tipo de transacción objetos de la presente solicitud, son
                de origen lícito y corresponden a <input disabled type="text"
                    value="<?= $this->afiliacion->declaracion_origen; ?>" name="declaracion_origen"
                    class="form-control d-inline" required style="width:200px"> adicionalmente bajo la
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
            <input type="text" class="form-control" id="autorizo_correo"
                value="<?= $this->afiliacion->autorizo_correo; ?>" name="autorizo_correo" disabled>
        </div>
        <div class="col-md-6 mb-3 align-self-end">
            <label for="autorizo_celular">Autoriza recibir información a través de mensajes de texto a su celular
            </label>
            <input type="text" class="form-control" id="autorizo_celular"
                value="<?= $this->afiliacion->autorizo_celular; ?>" name="autorizo_celular" disabled>
        </div>
        <div class="col-md-6 mb-3 align-self-end">
            <label for="plan_exequial">Desea adquirir información para un plan de previsión exequial? </label>
            <input type="text" class="form-control" id="plan_exequial" value="<?= $this->afiliacion->plan_exequial; ?>"
                name="plan_exequial" disabled>
        </div>
        <div class="col-md-6 mb-3 align-self-end">
            <label for="seguro_vida">Desea adquirir información sobre seguros de vida? </label>
            <input type="text" class="form-control" id="seguro_vida" value="<?= $this->afiliacion->seguro_vida; ?>"
                name="seguro_vida" disabled>
        </div>
        <div class="col-12">
            <p class="color-verde">Como constancia de haber leído y aceptado lo anterior, declaro que la informacion
                que he suministrado es exacta en todas sus partes y me obligo a confirmar los datos suministrados y
                actualizarlo anualmente</p>
        </div>
        <div class="col-md-6 mb-3 align-self-end">
            <label for="autorizacion_nombres">Nombres</label>
            <input disabled type="text" class="form-control" id="autorizacion_nombres" name="autorizacion_nombres"
                value="<?php echo $this->afiliacion->autorizacion_nombres?>" required>
        </div>
        <div class="col-md-6 mb-3 align-self-end">
            <label for="autorizacion_cedula">CC</label>
            <input disabled type="text" class="form-control" id="autorizacion_cedula" name="autorizacion_cedula"
                value="<?php echo $this->afiliacion->autorizacion_cedula?>" required>
        </div>


        <div class="form-check checkbox col-md-4 d-flex mb-3 justify-content-end mt-2 align-self-end">

            <label class="container-radio">Autorizo
                <input disabled checked type="checkbox" class="form-check-input" name="declaracion" value="0"
                    id="declaracion" required>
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
                <p class="color-verde">Fotocopia de cédula legible al 150% y certificado laboral.
                </p>
            </div>
            <?php if($this->afiliacion->archivo_cedula!=""){ ?>
            <div class="row col-12 mb-3">
                <div class="col-md-3 align-self-center">
                    <span class="color-verde">Cédula</span>
                </div>
                <div class="col-md-9" id="">
                    <a class="btn btn-azul" href="/images/<?php echo $this->afiliacion->archivo_cedula?>"
                        target="_blank">Clic para ver el documento</a>
                </div>
            </div>
            <?php } ?>
            <?php if($this->afiliacion->archivo_desprendible!=""){ ?>
            <div class="row col-12 mb-3">
                <div class="col-md-3 align-self-center">
                    <span class="color-verde">Certificado Laboral</span>
                </div>
                <div class="col-md-9" id="">
                    <a class="btn btn-azul" href="/images/<?php echo $this->afiliacion->archivo_desprendible?>"
                        target="_blank">Clic para ver el documento</a>
                </div>
            </div>
            <?php } ?>
            <?php if($this->afiliacion->archivo_contrato!=""){ ?>
            <div class="row col-12 mb-3">
                <div class="col-md-3 align-self-center">
                    <span class="color-verde">Acta de inicio y/o contrato</span>
                </div>
                <div class="col-md-9" id="">
                    <a class="btn btn-azul" href="/images/<?php echo $this->afiliacion->archivo_contrato?>"
                        target="_blank">Clic para ver el documento</a>

                </div>
            </div>
            <?php } ?>
        </div>
    </div>
    <?php if(count($this->existe) == 0){ ?>
    <form class="mt-4" method="post" action="/page/general/guardar">
        <?php if($this->aprobador->user_level==12){?>
            <div id="signatureShow" class="d-flex align-items-baseline">
                <span class="mr-2 font-weight-bold">Firma: </span>
                <h1 id="default"></h1>
            </div>
            <div class="fecha_firma mb-3">
                <span class="font-weight-bold">Fecha: </span><span> <?php echo date("Y-m-d");  ?></span>
            </div>
            <div class="form-group row align-items-center">
                <label for="signature" class="mb-0 mr-2">Nombre</label>
                <input type="text" class="form-control col-md-4" name="firma" id="signature"
                    placeholder="Ingrese su nombre" onkeyup="showSignature()" required>
                <a href="#" class="col-md-3 btn btn-font" data-toggle="modal" data-target="#exampleModal">Escoja el
                    estilo
                    de la firma</a>
            </div>
        
        <div class="row form-group formulario caja-formulario">
            <div class="col-md-6 col-lg-3"><label>Validador:</label><br><span
                    class="negro"><?php echo $this->aprobador->user_names; ?></span></div>
            <div class="col-md-6 col-lg-3"><label>Revisado</label>
                <select name="aprobacion" class="form-control" required>
                    <option value="" <?php if($this->aprobacion==""){ echo 'selected';} ?>></option>
                    <option value="1" <?php if($this->aprobacion=="1"){ echo 'selected';} ?>>SI</option>
                </select>
            </div>
           
        </div>
      
        <?php } ?>
        <input type="hidden" name="font" id="font-input" value="default">
        <input type="hidden" name="id" value="<?php echo $_GET["id"]?>">
        <input type="hidden" name="f" value="<?php echo $_GET["f"]?>">
        <input name="fecha" type="hidden" value="<?php echo date("Y-m-d H:i:s") ?>" />
        <input name="usuario" type="hidden" value="<?php echo $this->aprobador->user_id; ?>" />
        <div class="text-center my-5">
            <button type="submit" name="submit" value="aprobar" class="btn btn-send-signature">Enviar</button>
        </div>
    </form>
    <?php } else {?>
    <div class="col-12 text-center">Usted ya dio su opinión respecto a la solicitud de afiliacion</div>
    <?php } ?>

    <?php } else { ?>
    <?php if($this->afiliacion->validacion=="1" or $this->afiliacion->validacion=="4"){ ?>
    <div class="col-lg-12">

        <div align="center"><?php echo $this->tabla; ?></div>
        <br>
        <p align="center">La solicitud cambió de estado a:
            <b><?php echo $this->validaciones[$this->afiliacion->validacion]; ?></b> el
            <b><?php echo $this->afiliacion->fecha_validacion; ?></b>
        </p>
    </div>
    <?php } ?>
    <?php } ?>
</div>
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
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
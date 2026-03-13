<?php echo $this->afiliacion->validacion ?>
<?php if(($this->aprobador->user_id>0) and ($this->afiliacion->validacion=="0" || $this->afiliacion->validacion=="")){ ?>
<div class="container afiliaciones">
    <div class="row">
        <div class="fondo-azul-claro p-3 text-center w-100 rounded-pill">
            <h4 class="m-0"> <strong>DATOS E INFORMACIÓN DEL SOLICITANTE</strong> </h4>
        </div>
    </div>
    <div class="row my-4 py-4 px-2 caja-form">
        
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
        
        <div class="col-md-3 mb-3 align-self-end">
            <label for="fecha_expedicion">Fecha de expedición</label>
            <input disabled type="text" class="form-control" id="fecha_expedicion" name="fecha_expedicion"
                value="<?php echo $this->afiliacion->fecha_expedicion?>" required>
        </div>
        
        <div class="col-md-3 mb-3 align-self-end">
            <label for="autorizacion_expedicion">Lugar de expedición</label>
            <input disabled type="text" class="form-control" id="autorizacion_expedicion" name="autorizacion_expedicion"
                value="<?php echo $this->afiliacion->autorizacion_expedicion?>" required>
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
            <label for="cabezaf">Es usted cabeza de Familia ?</label>
            <input type="text" class="form-control" id="cabezaf" name="cabezaf"
                value="<?php echo $this->afiliacion->cabezaf?>" required>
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
            <label for="nacionalidad">Nacionalidad</label>
            <input type="text" class="form-control" id="nacionalidad" name="nacionalidad"
                value="<?php echo $this->afiliacion->nacionalidad?>" required>
        </div>
        <div class="col-md-3 mb-3 align-self-end">
            <label for="direccion_residencia">Dirección de domicilio</label>
            <input type="text" class="form-control" id="direccion_residencia" name="direccion_residencia"
                value="<?php echo $this->afiliacion->direccion_residencia?>" required>
        </div>
        
        <div class="col-md-3 mb-3 align-self-end">
            <label for="lugar_residencia">Lugar de domicilio</label>
                <input type="text" class="form-control" id="lugar_residencia" name="lugar_residencia"
                    value="<?php echo $this->afiliacion->lugar_residencia?>" required>
        </div>
        <div class="col-md-3 mb-3 align-self-end">
            <label for="localidad">localidad</label>
            <input disabled type="text" class="form-control" id="localidad" name="localidad"
            value="<?php echo $this->afiliacion->localidad?>">
        </div>
        
        <div class="col-md-3 mb-3 align-self-end">
            <label for="barrio">Barrio</label>
            <input disabled type="text" class="form-control" id="barrio" name="barrio"
            value="<?php echo $this->afiliacion->barrio?>">
        </div>
                <div class="col-md-3 mb-3 align-self-end">
            <label for="telefono_personal">Teléfono fijo</label>
            <input disabled type="text" class="form-control" id="telefono_personal" name="telefono_personal"
                value="<?php echo $this->afiliacion->telefono_personal?>">
        </div>

        <div class="col-md-3 mb-3 align-self-end">
            <label for="estrato">Estrato</label>
            <select disabled class="form-control" id="estrato" name="estrato">
                <option value="<?php echo $this->afiliacion->estrato?>"><?php echo $this->afiliacion->estrato?></option>

            </select>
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
        <div class="col-md-4 mb-3 align-self-end">
            <label for="estado_civil">Estado civil</label>
            <select disabled class="form-control" id="estado_civil" name="estado_civil">
                <option value="<?php echo $this->afiliacion->estado_civil?>"><?php echo $this->afiliacion->estado_civil?></option>
            </select>
        </div>
        <div class="col-md-4 mb-3 align-self-end">
            <label for="celular">Celular</label>
            <input disabled type="text" class="form-control" id="celular" name="celular"
                value="<?php echo $this->afiliacion->celular?>">
        </div>
        <div class="col-md-6 mb-3 align-self-end">
            <label for="correo">Correo electrónico personal</label>
            <input disabled type="email" class="form-control" id="correo" name="correo"
                value="<?php echo $this->afiliacion->correo?>">
        </div>
    </div>
    
    
    <div class="row">
            <div class="fondo-azul-claro p-3 text-center w-100 rounded-pill">
                <h4 class="m-0"> <strong>VINCULO DEL ASOCIADO</strong> </h4>
            </div>
        </div>
        <div class="row my-4 py-4 px-2 caja-form">
            <div class="col-md-8 mb-3 align-self-end">
                <label for="empresa">Nombre de la empresa</label>
                <input disabled type="text" class="form-control" id="empresa" name="empresa"  value="<?php echo $this->afiliacion->empresa?>">
            </div>
            <div class="col-md-4 mb-3 align-self-end">
                <label for="fecha_ingreso">Fecha de ingreso a la entidad</label>
                <input disabled type="date" placeholder="yyyy-mm-dd"
                    pattern="(?:19|20)[0-9]{2}-(?:(?:0[1-9]|1[0-2])-(?:0[1-9]|1[0-9]|2[0-9])|(?:(?!02)(?:0[1-9]|1[0-2])-(?:30))|(?:(?:0[13578]|1[02])-31))"
                    class="form-control" id="fecha_ingreso" name="fecha_ingreso"  value="<?php echo $this->afiliacion->fecha_ingreso?>">
            </div>
            <div class="col-md-2 mb-3 align-self-end">
                <label for="telefono">Teléfono Fijo</label>
                <input disabled type="number" class="form-control" id="telefono" name="telefono" pattern="[0-9]{7}"
                    placeholder="Ingrese un número de 7 dígitos"  value="<?php echo $this->afiliacion->telefono?>">
            </div>
            <div class="col-md-2 mb-3 align-self-end">
                <label for="ext">Ext</label>
                <input disabled type="number" class="form-control" id="ext" name="ext" value="<?php echo $this->afiliacion->ext?>">
            </div>
            <div class="col-md-4 mb-3 align-self-end">
                <label for="direccion_empresa">Dirección de trabajo</label>
                <input disabled type="text" class="form-control" id="direccion_empresa" name="direccion_empresa"  value="<?php echo $this->afiliacion->direccion_empresa?>">
            </div>
            <div class="col-md-4 mb-3 align-self-end">
                <label for="departamento_empresa">Departamento </label>
                <select disabled id="departamento_empresa" class="form-control" name="departamento_empresa" 
                    <?php foreach ($this->departamentos as $key => $value): ?>
                    <?php if($this->afiliacion->departamento_empresa==$value->StateId){?> 
                    <option selected value="<?php echo $value->StateId ?>"
                        <?php if($this->afiliacion->departamento_empresa==$value->StateId){ echo 'selected'; } ?>>
                        <?php echo  utf8_encode($value->Description) ?></option>
                    <?php }?>
                    <?php endforeach ?>
                </select>
            </div>

            <div class="col-md-4 mb-3 align-self-end">
                <label for="ciudad_empresa">Ciudad</label>
                <select disabled class="form-control" id="ciudad_empresa" name="ciudad_empresa">
                    <?php foreach ($this->ciudades as $ciudad): ?>
                    <?php if($this->afiliacion->ciudad_empresa==$ciudad->CityId){?> <option selected
                        value="<?php echo $ciudad->CityId; ?>"
                        <?php if($this->ciudad_empresa==$ciudad->CityId){ echo 'selected'; } ?>>
                        <?php echo  utf8_encode($ciudad->Municipio)." (".utf8_encode($ciudad->Departamento).")"; ?></option>
                    <?php }?>
                    <?php endforeach ?>
                </select>
            </div>
            <div class="col-md-4 mb-3 align-self-end">
                <label for="cargo">Cargo</label>
                <input disabled type="text" class="form-control" id="cargo" name="cargo"  value="<?php echo $this->afiliacion->cargo?>">
            </div>
            <div class="col-md-4 mb-3 align-self-end">
                <label for="correo_laboral">Correo electrónico</label>
                <input disabled type="email" class="form-control" id="correo_laboral" name="correo_laboral"  value="<?php echo $this->afiliacion->correo_laboral?>">
            </div>
            <div class="col-md-4 mb-3 align-self-end">
                <label for="tipo_vinculacion">Ocupación</label>
                <select disabled class="form-control" id="tipo_vinculacion" name="tipo_vinculacion">
                    <option disabled value="<?php echo $this->afiliacion->tipo_vinculacion?>"><?php echo $this->afiliacion->tipo_vinculacion?></option>
                </select>
            </div>
            <div class="col-md-4 mb-3 align-self-end">
                <label for="tipo_contrato">Tipo de contrato</label>
                <select disabled class="form-control" id="tipo_contrato" name="tipo_contrato">
                    <option value="<?php echo $this->afiliacion->tipo_contrato?>"><?php echo $this->afiliacion->tipo_contrato?></option>
                </select>
            </div>            
            <div class="col-md-4 mb-3 align-self-end">
                <label for="modalidad_contrato">Modalidad de contrato</label>
                <select disabled class="form-control" id="modalidad_contrato" name="modalidad_contrato">
                    <option value="<?php echo $this->afiliacion->modalidad_contrato?>"><?php echo $this->afiliacion->modalidad_contrato?></option>
                </select>
            </div>
            <div class="col-md-4 mb-3 align-self-end ">
                <label for="salario">Salario basico</label>
                <input disabled type="text" class="form-control" id="salario" name="salario" value="<?php echo $this->afiliacion->salario?>">
            </div>
        </div>
    
        <div class="row">
            <div class="fondo-azul-claro p-3 text-center w-100 rounded-pill mt-5">
                <h4 class="m-0"> <strong>INFORMACIÓN FINANCIERA</strong> </h4>
            </div>
        </div>
        <div class="row my-4 py-4 px-2 caja-form">
            <div class="col-md-4 mb-3 align-self-end">
                <label for="name_banco">Nombre banco nomina</label>
                <select name="name_banco" id="name_banco"  class="form-control">
                    <option value="" <?php if($this->entidad_bancaria==""){ echo 'selected'; } ?>></option>
                    <?php foreach ($this->bancos as $key => $value): ?>
                    <option value="<?php echo $value->nombre; ?>"
                        <?php if($this->entidad_bancaria==$value->nombre){ echo 'selected';} ?>>
                        <?php echo $value->nombre; ?></option>
                    <?php endforeach ?>
                </select>

            </div>
            <div class="col-md-4 mb-3 align-self-end">
                <label for="tipo_cuentab">Tipo de cuenta</label>
                <select disabled class="form-control" id="tipo_cuentab" name="tipo_cuentab">
                    <option value="<?php echo $this->afiliacion->tipo_cuentab?>"><?php echo $this->afiliacion->tipo_cuentab?></option>
                </select>
            </div>
            <div class="col-md-4 mb-3 align-self-end">
                <label for="no_cuentab">Numero de cuenta</label>
                <input disabled type="text" class="form-control" id="no_cuentab" name="no_cuentab" value="<?php echo $this->afiliacion->no_cuentab?>">
            </div>
            <div class="col-md-4 mb-3 align-self-end">
                <label for="sueldo_pension">Sueldo o pensión</label>
                <input disabled type="text" class="form-control" id="sueldo_pension" name="sueldo_pension" onkeyup="puntitos(this);" value="<?php echo $this->afiliacion->sueldo_pension?>">
            </div>
            <div class="col-md-4 mb-3 align-self-end">
                <label for="ingresos_mensuales">Ingresos mensuales</label>
                <input disabled type="text" class="form-control" id="ingresos_mensuales" name="ingresos_mensuales" onkeyup="puntitos(this);" value="<?php echo $this->afiliacion->ingresos_mensuales?>">
            </div>
            <div class="col-md-4 mb-3 align-self-end">
                <label for="egresos_mensuales">Egresos (Gastos) mensuales</label>
                <input disabled type="text" class="form-control" id="egresos_mensuales" name="egresos_mensuales" onkeyup="puntitos(this);" value="<?php echo $this->afiliacion->egresos_mensuales?>">
            </div>
            <div class="col-md-4 mb-3 align-self-end">
                <label for="total_pasivos">Total pasivos</label>
                <input type="text" class="form-control" id="total_pasivos" name="total_pasivos" onkeyup="puntitos(this);" value="<?php echo $this->afiliacion->total_pasivos?>" >
            </div>
            <div class="col-md-4 mb-3 align-self-end">
                <label for="total_activos">Total activos</label>
                <input disabled type="text" class="form-control" id="total_activos" name="total_activos" onkeyup="puntitos(this);"  value="<?php echo $this->afiliacion->total_activos?>">
            </div>

            <div class="col-md-4 mb-3 align-self-end">
                <label for="total_patrimonio">Total patrimonio</label>
                <input disabled type="text" class="form-control" id="total_patrimonio" name="total_patrimonio" onkeyup="puntitos(this);" value="<?php echo $this->afiliacion->total_patrimonio?>">
            </div>
            <div class="col-md-4 mb-3 align-self-end">
                <label for="otros_ingresos">Otros ingresos</label>
                <input disabled type="text" class="form-control" id="otros_ingresos" name="otros_ingresos" value="<?php echo $this->afiliacion->otros_ingresos?>">
            </div>
            <div class="col-md-4 mb-3 align-self-end">
                <label for="descripcion_otros_ingresos">Detalle de los ingresos</label>
                <input disabled type="text" class="form-control" id="descripcion_otros_ingresos" name="descripcion_otros_ingresos" value="<?php echo $this->afiliacion->descripcion_otros_ingresos?>">
            </div>
            <div class="col-md-4 mb-3 align-self-end">
                <label for="declara_renta">¿Declara renta?</label>
                <select disabled class="form-control" id="declara_renta" name="declara_renta">
                    <option value="<?php echo $this->afiliacion->declara_renta?>"><?php echo $this->afiliacion->declara_renta?></option>
                </select>
            </div>
            <div class="col-md-3 mb-3 align-self-end d-none">
                <label for="suma_aporte">Valor aporte mensual a FONDEBRAUN</label>
                <input disabled type="text" class="form-control" id="suma_aporte" name="suma_aporte" onkeyup="puntitos(this);" value="<?php echo $this->afiliacion->suma_aporte?>">
            </div>
        </div>
        
        
                <div class="row">
            <div class="fondo-azul-claro p-3 text-center w-100 rounded-pill mt-5">
                <h4 class="m-0"> <strong>PEP'S Y OPERACIONES EN MONEDA EXTRANJERA</strong> </h4>
            </div>
        </div>
        <div class="row my-4 py-4 px-2 caja-form">
            <div class="col-md-12 mb-3 align-self-end">
                <div class="alert alert-info" role="alert" style="background-color: #469C2E !important;color: white;opacity: .9;">
                    PEP´S "Personaje expuesto públicamente"
                </div>
            </div>
            <div class="col-md-6 mb-3 align-self-end">
                <label for="poder_publico">¿Es usted Persona Expuesta Públicamente(PEP)?</label>
                <select disabled class="form-control" id="poder_publico" name="poder_publico">
                    <option value="<?php echo $this->afiliacion->poder_publico?>"><?php echo $this->afiliacion->poder_publico?></option>
                </select>
            </div>
            <div class="col-md-6 mb-3 align-self-end">
                <label for="recursos_publicos">Administra recursos públicos?</label>
                <select disabled class="form-control" id="recursos_publicos" name="recursos_publicos">
                    <option value="<?php echo $this->afiliacion->recursos_publicos?>"><?php echo $this->afiliacion->recursos_publicos?></option>
                </select>
            </div>
            <div class="col-md-6 mb-3 align-self-end align-self-end d-none">
                <label for="reconocimiento_publico">¿Goza de reconocimiento público?</label>
                <select disabled class="form-control" id="reconocimiento_publico" name="reconocimiento_publico">
                    <option value="<?php echo $this->afiliacion->reconocimiento_publico?>"><?php echo $this->afiliacion->reconocimiento_publico?></option>
                </select>
            </div>
            <div class="col-md-6 mb-3 align-self-end d-none">
                <label for="familiares">¿Tiene familiares hasta el segundo grado de consanguinidad y afinidad que
                    encajen
                    en los escenarios descritos previamente?</label>
                <select disabled class="form-control" id="familiares" name="familiares">
                    <option value="<?php echo $this->afiliacion->familiares?>"><?php echo $this->afiliacion->familiares?></option>
                </select>
            </div>
            <div class="col-md-6 mb-3 align-self-end">
                <label for="operaciones_moneda_extranjera">¿Realiza operaciones en moneda extranjera?</label>
                <select disabled class="form-control" id="operaciones_moneda_extranjera" name="operaciones_moneda_extranjera">
                    <option value="<?php echo $this->afiliacion->operaciones_moneda_extranjera?>"><?php echo $this->afiliacion->operaciones_moneda_extranjera?></option>
                </select>
            </div>
            <div class="col-md-6 mb-3 align-self-end">
                <label for="cuentas_moneda_extranjera">¿Posee cuentas en moneda extranjera?</label>
                <select disabled class="form-control" id="cuentas_moneda_extranjera" name="cuentas_moneda_extranjera">
                    <option value="<?php echo $this->afiliacion->cuentas_moneda_extranjera?>"><?php echo $this->afiliacion->cuentas_moneda_extranjera?></option>
                </select>
            </div>
            <div class="col-md-12 mb-3 align-self-end ">
                <label for="tipo_transaccion">Tipo de transaccion</label>
                <select disabled class="form-control" id="tipo_transaccion" name="tipo_transaccion">
                    <option value="<?php echo $this->afiliacion->tipo_transaccion?>"><?php echo $this->afiliacion->tipo_transaccion?></option>
                </select>
            </div>
            <div class="col-md-3 mb-3 align-self-end">
                <label for="banco_pep">Banco</label>
                <input type="text" class="form-control" id="banco_pep" name="banco_pep" value="<?php echo $this->afiliacion->banco_pep?>">
            </div>
            <div class="col-md-3 mb-3 align-self-end">
                <label for="cuenta_pep">Nº de cuenta</label>
                <input type="text" class="form-control" id="cuenta_pep" name="cuenta_pep" value="<?php echo $this->afiliacion->cuenta_pep?>">
            </div>
            <div class="col-md-3 mb-3 align-self-end">
                <label for="moneda">Moneda</label>
                <input type="text" class="form-control" id="moneda" name="moneda" value="<?php echo $this->afiliacion->moneda?>">
            </div>
            <div class="col-md-3 mb-3 align-self-end">
                <label for="ciudad_pep">Ciudad</label>
                <input type="text" class="form-control" id="ciudad_pep" name="ciudad_pep" value="<?php echo $this->afiliacion->ciudad_pep?>">
            </div>
            <div class="col-md-3 mb-3 align-self-end">
                <label for="pais">País</label>
                <input type="text" class="form-control" id="pais_pep" name="pais_pep" value="<?php echo $this->afiliacion->pais_pep?>">
            </div>
        </div>
 

    <div class="row">
            <div class="fondo-azul-claro p-3 text-center w-100 rounded-pill mt-5">
                <h4 class="m-0"> <strong>PORCENTAJE A APORTAR SOBRE SU SALARIO BASICO</strong> </h4>
            </div>
        </div>
        <div class="row my-4 py-4 px-2 caja-form ">
        <div class="col-md-12  mb-3 align-self-end">
            <label for="porcentaje_aporteahorro">Porcentaje a aportar sobre su salario básico</label>
            <input type="text" class="form-control" id="porcentaje_aporteahorro"
                value="<?= $this->afiliacion->porcentaje_aporteahorro; ?>" name="porcentaje_aporteahorro" disabled>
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
            <input type="text" class="form-control" id="cuenta_numero"
                value="<?= $this->afiliacion->cuenta_numero; ?>" name="cuenta_numero" disabled>
        </div>
        </div>
    <div class="row">
        <div class="fondo-azul-claro p-3 text-center w-100 rounded-pill mt-5">
            <h4 class="m-0"> <strong>BIENES RAICES</strong> </h4>
        </div>
    </div>
    <div class="row my-4 py-4 px-2 caja-form">
    <div class="col-md-4 mb-3 align-self-end">
            <label for="tipo_vivienda">Tipo de vivienda</label>
            <input type="text" class="form-control" id="tipo_vivienda" value="<?= $this->afiliacion->tipo_vivienda; ?>"
                name="tipo_vivienda" disabled>
        </div>
        <div class="col-md-4 mb-3 align-self-end">
            <label for="matricula_vivienda">No. Matrícula</label>
            <input type="text" class="form-control" id="matricula_vivienda" value="<?= $this->afiliacion->matricula_vivienda; ?>"
                name="matricula_vivienda" disabled>
        </div>
        <div class="col-md-4 mb-3 align-self-end">
            <label for="direccion_vivienda">Dirección</label>
            <input type="text" class="form-control" id="direccion_vivienda" value="<?= $this->afiliacion->direccion_vivienda; ?>"
                name="direccion_vivienda" disabled>
        </div>
        <div class="col-md-4 mb-3 align-self-end">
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
                onkeyup="puntitos(this);" value="<?= $this->afiliacion->vivienda_valor_comercial; ?>" disabled>
        </div>
        <div class="col-md-4 mb-3 align-self-end">
            <label for="hipoteca">Hipoteca</label>
            <input type="text" class="form-control" id="hipoteca" value="<?= $this->afiliacion->hipoteca; ?>"
                name="hipoteca" disabled>
        </div>
        <div class="col-md-3 mb-3 align-self-end">
                <label for="saldo_hipoteca">Saldo Deuda</label>
                <input type="text" class="form-control" id="saldo_hipoteca" name="saldo_hipoteca"
                    onkeyup="puntitos(this);" value="<?= $this->afiliacion->saldo_hipoteca; ?>" disabled>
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
            <label for="vehiculo_marca" >Marca</label>
            <input type="text" class="form-control" id="vehiculo_marca"
                value="<?= $this->afiliacion->vehiculo_marca; ?>" name="vehiculo_marca" disabled>
        </div>
        <div class="col-md-3 mb-3 align-self-end">
            <label for="vehiculo_modelo" >Modelo</label>
            <input type="text" class="form-control" id="vehiculo_modelo"
                value="<?= $this->afiliacion->vehiculo_modelo; ?>" name="vehiculo_modelo" disabled>
        </div>
        <div class="col-md-3 mb-3 align-self-end">
            <label for="vehiculo_placa" >Placa</label>
            <input type="text" class="form-control" id="vehiculo_placa"
                value="<?= $this->afiliacion->vehiculo_placa; ?>" name="vehiculo_placa" disabled>
        </div>
        <div class="col-md-3 mb-3 align-self-end">
            <label for="vehiculo_tipo" >Tipo</label>
            <input type="text" class="form-control" id="vehiculo_tipo" value="<?= $this->afiliacion->vehiculo_tipo; ?>"
                name="vehiculo_tipo" disabled>
        </div>
        <div class="col-md-3 mb-3 align-self-end">
            <label for="saldo_prenda">Saldo deuda</label>
            <input type="text" class="form-control" id="saldo_prenda"
                value="<?= $this->afiliacion->saldo_prenda; ?>" name="saldo_prenda"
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
                value="<?= $this->afiliacion->prenda_valor_comercial; ?>" name="prenda_valor_comercial"
                onkeyup="puntitos(this);" disabled>
        </div>
        <div class="col-md-6  mb-3 align-self-end">
            <label for="prenda_afavor" >A favor de</label>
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
        <label for="prenda_afavor" >Dirección envio correspondencia</label>
            <input type="text" class="form-control" value="<?= $this->afiliacion->envio_correspondencia; ?>" id="envio_correspondencia"
                name="envio_correspondencia" disabled>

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
            <select disabled class="form-control" id="tipo_identificacion_beneficiario" name="tipo_identificacion_beneficiario">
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
    
  
        <div class="row">
            <div class="fondo-azul-claro p-3 text-center w-100 rounded-pill mt-5">
                <h4 class="m-0"> <strong>AUTORIZACIÓN</strong> </h4>
            </div>
        </div>
        <div class="row my-4 py-4 px-2 caja-form">
            <div class="col-md-6 mb-3 align-self-end ">
                <label for="autorizo_correo">Autoriza recibir información a través de su correo electrónico </label>
                <select disabled class="form-control" id="autorizo_correo" name="autorizo_correo">
                    <option value="<?php echo $this->afiliacion->autorizo_celular?>"><?php echo $this->afiliacion->autorizo_correo?></option>
                </select>
            </div>
            <div class="col-md-6 mb-3 align-self-end ">
                <label for="autorizo_celular">Autoriza recibir información a través de mensajes de texto a su celular</label>

                <select disabled class="form-control" id="autorizo_celular" name="autorizo_celular">
                    <option value="<?php echo $this->afiliacion->autorizo_celular?>"><?php echo $this->afiliacion->autorizo_celular?></option>
                </select>
                
            </div>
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
                    <input type="checkbox" disabled checked class="" name="autorizaciones" value="0" id="autorizaciones">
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
                <span class="texto-azul2 ">Autorizo de manera libre, previa, expresa, voluntaria e informada al Fondo de
                    empleados de Koba Colombia, que en adelante se denominará FONDEBRAUN o a quien represente, o a quien
                    ceda sus derechos, o a quien ésta contrate para el ejercicio de los mismos, sus obligaciones o su
                    posición contractual a cualquier título, en relación con los productos o servicios de los que soy
                    titular, o como representante de éste, para que consulte, solicite, suministre, reporte, procese,
                    obtenga, recolecte, compile, confirme, intercambie, modifique, suprima, emplee, analice, estudie,
                    conserve, reciba y envíe mis datos personales, lo que incluye toda la información relativa a mi
                    comportamiento crediticio, financiero, comercial y de servicios. El alcance de la autorización
                    comprende la facultad para que FONDEBRAUN me envíe mensajes con contenidos institucionales,
                    informativos, publicidad, notificaciones, información del estado de mi cuenta, saldos, cuotas
                    pendientes de pago y demás información relativa al portafolio de servicios de FONDEBRAUN, a través de
                    correo electrónico y/o mensajes de texto al teléfono, entre otros. Esta autorización la realizo
                    también en calidad de padre, madre, representante o tutor legal de mis menores, para que los datos
                    incluidos en este documento y/o demás formularios que se deban diligenciar para el ingreso como
                    beneficiarios en FONDEBRAUN, sean incorporados a una base de datos bajo la responsabilidad de FONDEBRAUN,
                    así como que las fotografías tomadas en eventos de FONDEBRAUN, a mi o a mis beneficiarios, puedan
                    llegar a ser publicadas, cumpliendo con los propósitos y fines institucionales. Tendrán carácter
                    facultativo las respuestas que versen sobre datos sensibles o sobre datos de las niñas y niños y
                    adolescentes . Los datos biométricos son datos sensibles y, por tanto, no está obligado a autorizar
                    su tratamiento; la finalidad de estos datos es la identificación del titular para los procesos de
                    FONDEBRAUN. en los términos de la Ley 1581 de 2012 y demás normas concordantes, manifiesto de manera
                    expresa, que he sido informado del tratamiento al que serán sometidos mis datos y su finalidad,
                    conforme con el documento que declaro haber recibido del Fondo de empleados de KOBA COLOMBIA S.A.S
                    FONDEBRAUN.</span>
            </div>
            <div class="form-check checkbox col-md-12  mb-3 d-flex justify-content-center mt-2">
                <label>Autorizo&nbsp;</label>
                <label class="container-radio">
                    <input type="checkbox" disabled checked class="" name="autorizaciones" value="0" id="autorizaciones">
                    <span class="checkmark"></span>
                </label>
            </div>
        </div>
        
                <div class="row">
            <div class="fondo-azul-claro p-3 text-center w-100 rounded-pill mt-5">
                <h4 class="m-0"> <strong>DECLARACIÓN DE ORIGEN Y DESTINO DE FONDOS PERSONAS NATURALES </strong> </h4>
            </div>
        </div>
        <div class="row my-4 py-4 px-2 caja-form">
            <div class="col-md-12 mb-3 text-justify">
                <span class="texto-azul2">Manifiesto que la procedencia de los recursos con los que efectúo el (los)
                    pagos, abonos, consignaciones o cualquier tipo de transacción objetos de la presente solicitud, son
                    de origen lícito y corresponden a <input type="text" name="declaracion_origen"
                        class="form-control d-inline"  style="width:200px" placeholder="( salario, profesión, etc.)"> adicionalmente bajo la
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
                    personas, corrupción, peculado por apropiación, entre otras. Autorizo a FONDEBRAUN a cancelar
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
                    FONDEBRAUN a asumir los costos, gastos judiciales, incluidos los honorarios en que se incurran para la
                    defensa de dicho(s) dinero(s) con ocasión de cualquier actuación de cualquier naturaleza relacionada
                    y que se adelante con ocasión del origen de dicho dinero(s) ya sea judicial o extrajudicial y/o
                    administrativa y a indemnizar a FONDEBRAUN por los daños y perjuicios que se generen con ocasión de
                    dicha actuación, de tal suerte que resulte indemne por cualquiera de tales conceptos.</span>
            </div>
            <div class="col-md-6 mb-3 align-self-end ">
                <label for="plan_exequial">Desea adquirir información para un plan de previsión exequial?</label>
                
                <select disabled class="form-control" id="plan_exequial" name="plan_exequial">
                    <option value="<?php echo $this->afiliacion->plan_exequial?>"><?php echo $this->afiliacion->plan_exequial?></option>
                </select>
                
            </div>
            <div class="col-md-6 mb-3 align-self-end ">
                <label for="seguro_vida">Desea adquirir información sobre seguros de vida? </label>
                
                <select disabled class="form-control" id="autorizo_celular" name="autorizo_celular">
                    <option value="<?php echo $this->afiliacion->autorizo_celular?>"><?php echo $this->afiliacion->seguro_vida?></option>
                </select>
            </div>
            <div class="form-check checkbox col-md-12  mb-3 d-flex justify-content-center mt-2">
                <label>Autorizo&nbsp;</label>
                <label class="container-radio">
                    <input type="checkbox" disabled checked class="" name="declaracion" value="0" id="declaracion">
                    <span class="checkmark"></span>
                </label>
            </div>
        </div>
        
        <div class="row my-4 py-4 px-2 caja-form">
            <div class="col-12">
                <p class="color-verde">Como constancia de haber leído y aceptado lo anterior, declaro que la informacion
                    que he suministrado es exacta en todas sus partes y me obligo a confirmar los datos suministrados y
                    actualizarlo anualmente</p>
            </div>
            <div class="col-md-6 mb-3 align-self-end">
                <label disabled for="autorizacion_nombres">Nombre completo</label>
                <input type="text" class="form-control solotexto" id="autorizacion_nombres" name="autorizacion_nombres" value="<?php echo $this->afiliacion->autorizacion_nombres?>">
            </div>
            <div class="col-md-6 mb-3 align-self-end">
                <label for="autorizacion_cedula">CC</label>
                <input disabled type="text" class="form-control" id="autorizacion_cedula" name="autorizacion_cedula" value="<?php echo $this->afiliacion->autorizacion_cedula?>">
            </div>

            <div class="form-check checkbox col-md-12  mb-3 d-flex justify-content-center mt-2">
                <label>Autorizo&nbsp;</label>
                <label class="container-radio">
                    <input disabled checked type="checkbox" class="" name="declaracion" value="0" id="declaracion" >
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
                <p class="color-verde">Requisitos: Fotocopia de cédula legible al 150% y certificado laboral.</p>
            </div>
            <?php if($this->afiliacion->archivo_cedula!=""){ ?>
            <div class="row col-12 mb-3">
                <div class="col-md-3 align-self-center">
                    <span class="color-verde">Cédula</span>
                </div>
                <div class="col-md-9" id="">
                    <a class="btn btn-azul" href="/files/<?php echo $this->afiliacion->archivo_cedula?>"
                        target="_blank">Clic para ver el documento</a>
                </div>
            </div>
            <?php } ?>
            <?php if($this->afiliacion->archivo_desprendible!=""){ ?>
            <div class="row col-12 mb-3">
                <div class="col-md-3 align-self-center">
                    <span class="color-verde">Certificación laboral vigente</span>
                </div>
                <div class="col-md-9" id="">
                    <a class="btn btn-azul" href="/files/<?php echo $this->afiliacion->archivo_desprendible?>"
                        target="_blank">Clic para ver el documento</a>
                </div>
            </div>
            <?php } ?>
        </div>
    </div>
    <?php if(count($this->existe) == 0){ ?>
    <div class="container">
    <div class="row">
    <form class="mt-4 col-md-12" method="post" action="/page/general3/guardar">
        <?php if($this->aprobador->user_level==1){?>
            <div id="signatureShow" class="d-flex align-items-baseline col-md-12">
                <span class="mr-2 font-weight-bold">Firma: </span>
                <h1 id="default"></h1>
            </div>
            <div class="fecha_firma mb-3 col-md-12">
                <span class="font-weight-bold">Fecha: </span><span> <?php echo date("Y-m-d");  ?></span>
            </div>
            <div class="form-group align-items-center col-md-12 d-flex">
                <label for="signature" class="mb-0 mr-2">Nombre</label>
                <input type="text" class="form-control col-md-4" name="firma" id="signature"
                    placeholder="Ingrese su nombre" onkeyup="showSignature()" required>
                <a href="#" class="col-md-3 btn btn-font" data-toggle="modal" data-target="#exampleModal">Escoja el estilo de la firma</a>
            </div>
            
            <div class="col-lg-12"><label>Aprobado</label>
                <select name="aprobacion" class="form-control" required>
                    <option value="" <?php if($this->aprobacion==""){ echo 'selected';} ?>></option>
                    <option value="1" <?php if($this->aprobacion=="1"){ echo 'selected';} ?>>SI</option>
                    <option value="2" <?php if($this->aprobacion=="2"){ echo 'selected';} ?>>NO</option>
                </select>
            </div>
            
            <div class="col-md-12 col-lg-12">
                <label>Observación</label> <input type="text" name="observacion" id="observacion" value="" class="form-control" />
            </div>
      
        <?php } ?>
        <input type="hidden" name="font" id="font-input" value="default">
        <input type="hidden" name="id" value="<?php echo $_GET["id"]?>">
        <input type="hidden" name="f" value="<?php echo $_GET["f"]?>">
        <input name="fecha" type="hidden" value="<?php echo date("Y-m-d H:i:s") ?>" />
        <input name="usuario" type="hidden" value="<?php echo $this->aprobador->user_id; ?>" />
        <div class="col-md-12 text-center my-5">
            <button type="submit" name="submit" value="aprobar" class="btn btn-vinculaciones">Enviar</button>
        </div>
    </form>
    </div>
    </div>
    <?php } else {?>
    <div class="col-12 text-center">Usted ya dio su opinión respecto al crédito</div>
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

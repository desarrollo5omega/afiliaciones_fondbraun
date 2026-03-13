<div class="container py-5">
    <h2>Actualización de información</h2>
    <div class="alert alert-success" role="alert">
        FEJ te invita a completar y mantener actualizada tu información personal, así podremos ofrecerte la mejor
        comunicación e información.
    </div>

    <form action="/sistema/actualizacion/updateAsociados" class="form-perfil">
        <h4 class="mt-5">Información personal</h4>
        <div class="caja-form mb-3">
            <div class="form-row p-3 mx-0">
                <div class="col-md-6 mb-3">
                    <label for="nombre">NOMBRES Y APELLIDOS</label>  
                    <input type="text" class="form-control form-control-sm" id="nombre" name="nombre" placeholder="Nombres" value="<?php echo $this->asociados->nombre?>" >
                </div>
            </div>


            <div class="form-row p-3 mx-0">
                <div class="col-md-3 mb-3">
                    <label for="tipo_documento">TIPO DE DOCUMENTO</label>
                    <select  class="form-control form-control-sm" id="tipo_identificacion" name="tipo_identificacion">
                        <option value="" selected>Seleccione...</option>
                        <option <?php if(($this->asociados->tipo_identificacion)=="CC"){?>selected<?php } ?> value="CC">CC</option>
                        <option <?php if(($this->asociados->tipo_identificacion)=="CE"){?>selected<?php } ?> value="CE">CE</option>
                        <option <?php if(($this->asociados->tipo_identificacion)=="TI"){?>selected<?php } ?> value="TI">TI</option>
                        <option <?php if(($this->asociados->tipo_identificacion)=="NUIP"){?>selected<?php } ?> value="NUIP">NUIP</option>
                     </select>
                </div>
                
                <div class="col-md-3 mb-3">
                    <label for="">DOCUMENTO</label>
                    <input type="text" class="form-control form-control-sm" id="documentodis" value="<?php echo $this->asociados->documento ?>"
                        name="documentodis" disabled>
                    <input type="hidden" id="documento" name="documento" value="<?php echo $this->asociados->documento?>">
                </div>
                
                <div class="col-md-3 mb-3">
                    <label for="fecha_nacimiento">FECHA DE EXPEDICION</label>
                    <div class="input-group mb-3">
                        <div class="input-group-prepend">
                            <span class="input-group-text" id="basic-addon1"><i class="fas fa-calendar-alt"></i></span>
                        </div>
                        <input type="date" class="form-control form-control-sm" aria-label="fecha_expedicion"
                            id="fecha_expedicion" name="fecha_expedicion" aria-describedby="basic-addon1" value="<?php echo $this->asociados->fecha_expedicion?>">
                    </div>
                </div>

                <div class="col-md-3 mb-3">
                    <label for="">LUGAR DE EXPEDICIÓN</label>
                    <input type="text" class="form-control form-control-sm" id="autorizacion_expedicion"
                        placeholder="Lugar de expedición" name="autorizacion_expedicion" value="<?php echo $this->asociados->autorizacion_expedicion?>" >
                </div>

                <div class="col-md-3 mb-3">
                    <label for="">NACIONALIDAD</label>
                    <input type="text" class="form-control form-control-sm" id="nacionalidad"
                        placeholder="Nacionalidad" name="nacionalidad" value="<?php echo $this->asociados->nacionalidad?>" >
                </div>

                <div class="col-md-3 mb-3">
                    <label for="genero">GÉNERO</label>
                    <select  class="form-control form-control-sm" id="genero" name="genero">
                        <option value="" selected>Seleccione...</option>
                        <option <?php if(($this->asociados->genero)=="FENENINO"){?>selected<?php } ?> value="FENENINO">Femenino</option>
                        <option <?php if(($this->asociados->genero)=="MASCULINO"){?>selected<?php } ?> value="MASCULINO">Masculino</option>
                    </select>
                </div>
                
                <div class="col-md-3 mb-3">
                    <label for="fecha_nacimiento">FECHA DE NACIMIENTO</label>
                    <div class="input-group mb-3">
                        <div class="input-group-prepend">
                            <span class="input-group-text" id="basic-addon1"><i class="fas fa-calendar-alt"></i></span>
                        </div>
                        <input type="date" class="form-control form-control-sm" aria-label="fecha_nacimiento"
                            id="fecha_nacimiento" name="fecha_nacimiento" aria-describedby="basic-addon1" value="<?php echo $this->asociados->fecha_nacimiento?>" required>
                    </div>
                </div>

                <div class="col-md-3 mb-3">
                    <label for="lugar_nacimiento">Lugar de nacimiento</label>
                    <select class="form-control form-control-sm" id="lugar_nacimiento" name="lugar_nacimiento">
                        <option value="" selected>Seleccione...</option>
                        <?php foreach ($this->ciudades as $ciudad): ?>
                        <?php if($this->asociados->lugar_nacimiento==$ciudad->CityId){?> <option selected
                            value="<?php echo $ciudad->CityId; ?>"
                            <?php if($this->lugar_nacimiento==$ciudad->CityId){ echo 'selected'; } ?>>
                            <?php echo utf8_encode($ciudad->Municipio)." (".utf8_encode($ciudad->Departamento).")"; ?></option>
                        <?php } else {?> <option> <?php echo $ciudad->Departamento?> </option> <?php } ?> 
                        <?php endforeach ?>
                    
                    </select>
                </div>

                <div class="col-md-3 mb-3">
                    <label for="estado_civil">Estado civil</label>
                    <select class="form-control form-control-sm" id="estado_civil" name="estado_civil" >
                        <option value="" selected>Seleccione...</option>
                        <option <?php if(($this->asociados->estado_civil)=="SOLTERO"){?>selected<?php } ?> value="SOLTERO">Soltero</option>
                        <option <?php if(($this->asociados->estado_civil)=="CASADO"){?>selected<?php } ?> value="CASADO">Casado</option>
                        <option <?php if(($this->asociados->estado_civil)=="DIVORCIADO"){?>selected<?php } ?> value="DIVORCIADO">Divorciado</option>
                        <option <?php if(($this->asociados->estado_civil)=="VIUDO"){?>selected<?php } ?> value="VIUDO">Viudo</option>
                        <option <?php if(($this->asociados->estado_civil)=="UNIONLIBRE"){?>selected<?php } ?> value="UNIONLIBRE">Union Libre</option>
                        
                    </select>
                </div>

                <div class="col-md-3 mb-3">
                    <label for="personas_cargo">Personas a cargo</label>
                    <input type="number" class="form-control form-control-sm" id="personas_cargo" name="personas_cargo"
                        placeholder="Personas a cargo" value="<?php echo $this->asociados->personas_cargo?>">
                </div>

                <div class="col-md-3 mb-3">
                    <label for="numero_hijos">Nº de Hijos</label>
                    <input type="number" class="form-control form-control-sm" id="numero_hijos" name="numero_hijos" min="0"
                        placeholder="Numero de hijos" value="<?php echo $this->asociados->numero_hijos?>">
                </div>

                <div class="col-md-3 mb-3">
                    <label for="nivel_estudios">Nivel de estudios</label>
                    <select class="form-control form-control-sm" id="nivel_estudios" name="nivel_estudios">
                        <option value="" selected>Seleccione...</option>
                        <option <?php if(($this->asociados->nivel_estudios)=="NINGUNO"){?>selected<?php } ?> value="NINGUNO">Ninguno</option>
                        <option <?php if(($this->asociados->nivel_estudios)=="PRIMARIA"){?>selected<?php } ?> value="PRIMARIA">Primaria</option>
                        <option <?php if(($this->asociados->nivel_estudios)=="SECUNDARIA"){?>selected<?php } ?> value="SECUNDARIA">Secundaria</option>
                        <option <?php if(($this->asociados->nivel_estudios)=="BACHILLERATO"){?>selected<?php } ?> value="BACHILLERATO">Bachillerato</option>
                        <option <?php if(($this->asociados->nivel_estudios)=="TECNICO"){?>selected<?php } ?> value="TECNICO">Tecnico</option>
                        <option <?php if(($this->asociados->nivel_estudios)=="TECNOLOGO"){?>selected<?php } ?> value="TECNOLOGO">Tecnologo</option>
                        <option <?php if(($this->asociados->nivel_estudios)=="PREGRADO"){?>selected<?php } ?> value="PREGRADO">Pregrado</option>
                        <option <?php if(($this->asociados->nivel_estudios)=="POSGRADO"){?>selected<?php } ?> value="POSGRADO">Posgrado</option>
                        <option <?php if(($this->asociados->nivel_estudios)=="ESPECIALIZACION"){?>selected<?php } ?> value="ESPECIALIZACION">Especialización</option>
                    </select>
                </div>

                <div class="col-md-3 mb-3">
                    <label for="profesion">Profesión</label>
                    <input type="text" class="form-control form-control-sm" id="profesion" name="profesion"
                    placeholder="Profesión" value="<?php echo $this->asociados->profesion?>">
                </div>

                <div class="col-md-3 mb-3">
                    <label for="cooperativismo">¿Ha realizado cursos de cooperativismo?</label>
                    <select class="form-control form-control-sm" id="cooperativismo" name="cooperativismo">
                        <option value="" selected>Seleccione...</option>
                        <option <?php if(($this->asociados->cooperativismo)=="SI"){?>selected<?php } ?> value="SI">Si</option>
                        <option <?php if(($this->asociados->cooperativismo)=="NO"){?>selected<?php } ?> value="NO">NO</option>          
                    </select>
                </div>

                <div class="col-md-3 mb-3">
                    <label for="cabezahogar">¿Cabeza Hogar?</label>
                    <select class="form-control form-control-sm" id="cabezahogar" name="cabezahogar">
                        <option value="" selected>Seleccione...</option>
                        <option <?php if(($this->asociados->cabezahogar)=="SI"){?>selected<?php } ?> value="SI">Si</option>
                        <option <?php if(($this->asociados->cabezahogar)=="NO"){?>selected<?php } ?> value="NO">NO</option>          
                    </select>
                </div>

                <div class="col-md-3 mb-3">
                    <label for="direccion_residencia">Dirección de residencia</label>
                    <input type="text" class="form-control form-control-sm" id="direccion_residencia" name="direccion_residencia"
                        placeholder="Dirección de residencia" value="<?php echo $this->asociados->direccion_asociados?>">
                </div>

                <div class="col-md-3 mb-3">
                    <label for="barrio">Barrio</label>
                    <input type="text" class="form-control form-control-sm" id="barrio" name="barrio"
                        placeholder="Barrio" value="<?php echo $this->asociados->barrio?>">
                </div>

                <div class="col-md-3 mb-3 align-self-end">
                    <label for="estrato">Estrato</label>
                    <select class="form-control form-control-sm" id="estrato" name="estrato">
                        <option value="" selected>Seleccione...</option>
                        <option <?php if(($this->asociados->estrato)=="1"){?>selected<?php } ?> value="1">1</option>
                        <option <?php if(($this->asociados->estrato)=="2"){?>selected<?php } ?> value="2">2</option>
                        <option <?php if(($this->asociados->estrato)=="3"){?>selected<?php } ?> value="3">3</option>
                        <option <?php if(($this->asociados->estrato)=="4"){?>selected<?php } ?> value="4">4</option>
                        <option <?php if(($this->asociados->estrato)=="5"){?>selected<?php } ?> value="5">5</option>
                        <option <?php if(($this->asociados->estrato)=="6"){?>selected<?php } ?> value="6">6</option>
                    </select>
                </div>

                <div class="col-md-3 mb-3">
                    <label for="telefono_personal">Teléfono</label>
                    <input type="text" class="form-control form-control-sm" id="telefono_personal" name="telefono_personal"
                        placeholder="Teléfono" value="<?php echo $this->asociados->telefono_personal?>">
                </div>

                <div class="col-md-3 mb-3">
                    <label for="celular">Celular</label>
                    <input type="text" class="form-control form-control-sm" id="celular" name="celular"
                        placeholder="Celular" value="<?php echo $this->asociados->celular?>" required>
                </div>

                <div class="col-md-3 mb-3">
                    <label for="depto">Departamento</label>
                    <select id="depto" class="form-control form-control-sm" name="depto" onchange='cambiar_datos();'>
                        <option value="" selected>Departamento</option>
                        <?php foreach ($this->departamentos as $key => $value): ?>
                        <?php if($this->asociados->depto==$value->StateId){?> <option selected
                            value="<?php echo $value->StateId ?>"
                            <?php if($this->asociados->depto==$value->StateId){ echo 'selected'; } ?>>
                            <?php echo  utf8_encode($value->Description) ?></option>
                        <?php } else {?> <option> <?php echo $value->Description?> </option> <?php } ?> 
                        <?php endforeach ?>
                    </select>
                </div>

                <div class="col-md-3 mb-3">
                    <label for="correo">Correo electrónico personal</label>
                    <input type="email" class="form-control form-control-sm" id="correo" name="correo"
                        placeholder="Correo electrónico" value="<?php echo $this->asociados->correo?>" required>
                </div>
                
            </div>
        </div>


        <h4 class="mt-5">Información laboral</h4>
        <div class="caja-form mb-3">
            <div class="form-row p-3 mx-0">

                <div class="col-md-3 mb-3 ">
                    <label for="empresa">Nombre de la empresa</label>
                    <input type="text" class="form-control form-control-sm" id="empresa" name="empresa"
                        placeholder="Nombre de la empresa" value="<?php echo $this->asociados->empresa?>">
                </div>

                <div class="col-md-3 mb-3 ">
                    <label for="tipo_vinculacion">Ocupación</label>
                    <select class="form-control form-control-sm" id="tipo_vinculacion" name="tipo_vinculacion">
                        <option value="" selected>Seleccione...</option>
                        <option <?php if(($this->asociados->tipo_vinculacion)=="EMPLEADO"){?>selected<?php } ?> value="EMPLEADO">Empleado</option>
                        <option <?php if(($this->asociados->tipo_vinculacion)=="FUNCIONARIO"){?>selected<?php } ?> value="FUNCIONARIO">Funcionario</option>
                        <option <?php if(($this->asociados->tipo_vinculacion)=="PENSIONADO"){?>selected<?php } ?> value="PENSIONADO">Pensionado</option>
                        <option <?php if(($this->asociados->tipo_vinculacion)=="OTRO"){?>selected<?php } ?> value="OTRO">Otro</option>                   
                    </select>
                </div>

                <div class="col-md-3 mb-3 ">
                    <label for="fecha_ingreso">Fecha de ingreso a la entidad</label>
                    <input  type="date" class="form-control form-control-sm" id="fecha_ingreso" name="fecha_ingreso"
                        value="<?php echo $this->asociados->fecha_ingreso?>">
                </div>

                <div class="col-md-3 mb-3 ">
                    <label for="tipo_contrato">Tipo de contrato</label>
                    <input type="text" class="form-control form-control-sm" id="tipo_contrato" name="tipo_contrato" 
                        value="<?php echo $this->asociados->tipo_contrato?>">
                </div>

                <div class="col-md-3 mb-3 ">
                    <label for="correolaboral">Correo Laboral</label>
                    <input type="email" class="form-control form-control-sm" id="correolaboral" name="correolaboral" 
                        placeholder="Correo laboral" value="<?php echo $this->asociados->correolaboral?>">
                </div>

                <div class="col-md-3 mb-3 ">
                    <label for="cargo">Cargo</label>
                    <input type="text" class="form-control form-control-sm" id="cargo" name="cargo" 
                        placeholder="Cargo" value="<?php echo $this->asociados->cargo?>">
                </div>

                <div class="col-md-3 mb-3 ">
                    <label for="subdireccion_trabajo">Dirección donde labora</label>
                    <input type="text" class="form-control form-control-sm" id="subdireccion_trabajo" name="subdireccion_trabajo"
                        placeholder="Dirección laboral" value="<?php echo $this->asociados->subdireccion_trabajo?>">
                </div>

                <div class="col-md-3 mb-3 ">
                    <label for="envio_correspondencia">Dirección Envio Correspondiencia</label>
                    <select class="form-control form-control-sm" id="envio_correspondencia" name="envio_correspondencia">
                        <option value="" selected>Seleccione...</option>
                        <option <?php if(($this->asociados->envio_correspondencia)=="DOMICILIO"){?>selected<?php } ?> value="DOMICILIO">Domicilio</option>
                        <option <?php if(($this->asociados->envio_correspondencia)=="OFICINA"){?>selected<?php } ?> value="OFICINA">Oficina</option>
                        <option <?php if(($this->asociados->envio_correspondencia)=="CORREO ELECTRONICO"){?>selected<?php } ?> value="CORREO ELECTRONICO">Correo Electronico</option>
                        <option <?php if(($this->asociados->envio_correspondencia)=="OTRO"){?>selected<?php } ?> value="OTRO">Otro</option>                   
                    </select>
                </div>

                <div class="col-md-3 mb-3 ">
                    <label for="ingresolaboral">Ingreso Laboral</label>
                    <input type="text" class="form-control form-control-sm" id="ingresolaboral" name="ingresolaboral"
                        placeholder="ingreso laboral" onkeyup="puntitos(this);" value="<?= $this->asociados->ingresolaboral; ?>" >
                </div>

                <div class="col-md-3 mb-3 ">
                    <label for="telefono">Teléfono</label>
                    <input type="number" class="form-control form-control-sm" id="telefono" name="telefono"
                        placeholder="Teléfono laboral" value="<?php echo $this->asociados->telefono?>">
                </div>

                <div class="col-md-3 mb-3 ">
                    <label for="envio_correspondenia">Perfil</label>
                    <select class="form-control form-control-sm" id="envio_correspondenia" name="perfil">
                        <option value="" selected>Seleccione...</option>
                        <option <?php if(($this->asociados->perfil)=="ADMINISTRATIVO"){?>selected<?php } ?> value="ADMINISTRATIVO">Administrativo</option>
                        <option <?php if(($this->asociados->perfil)=="COMERCIAL"){?>selected<?php } ?> value="COMERCIAL">Comercial</option>
                    </select>
                </div>

            </div>
        </div>



        <h4 class="mt-5">Registro de Cuenta del Asociado</h4>
        <div class="caja-form mb-3">
            <div class="form-row p-3 mx-0">
                <div class="col-md-3 mb-3 ">
                    <label for="cuenta_nomina">Cuenta de nómina Nº</label>
                    <input type="text" class="form-control form-control-sm" id="cuenta_nomina" name="cuenta_nomina"
                        placeholder="Cuenta de nómina" value="<?php echo $this->asociados->cuenta_nomina?>">
                </div>

                <div class="col-md-3 mb-3 ">
                    <label for="banco">Banco</label>
                    <select class="form-control form-control-sm" id="banco" name="banco">
                        <option value="" selected>Seleccione...</option>
                        <option <?php if(($this->asociados->banco)=="DAVIVIENDA"){?>selected<?php } ?> value="DAVIVIENDA">Davivienda</option>
                        <option <?php if(($this->asociados->banco)=="COOPCENTRAL"){?>selected<?php } ?> value="COOPCENTRAL">Coopcentral</option>
                        <option <?php if(($this->asociados->banco)=="BBVA"){?>selected<?php } ?> value="BBVA">BBVA</option>
                        <option <?php if(($this->asociados->banco)=="PICHINCHA"){?>selected<?php } ?> value="PICHINCHA">Pichincha</option>
                        <option <?php if(($this->asociados->banco)=="PROCREDIT"){?>selected<?php } ?> value="PROCREDIT">Procredit</option>
                        <option <?php if(($this->asociados->banco)=="ITAU"){?>selected<?php } ?> value="ITAU">Itau</option>
                        <option <?php if(($this->asociados->banco)=="CAJASOCIAL"){?>selected<?php } ?> value="CAJASOCIAL">Caja Social</option>
                        <option <?php if(($this->asociados->banco)=="BANCOPOPULAR"){?>selected<?php } ?> value="BANCOPOPULAR">Banco Popular</option>
                        <option <?php if(($this->asociados->banco)=="BANCOAVVILLAS"){?>selected<?php } ?> value="BANCOAVVILLAS">Banco AV Villas</option>
                        <option <?php if(($this->asociados->banco)=="BANCOFALABELLA"){?>selected<?php } ?> value="BANCOFALABELLA">Banco Falabella</option>
                        <option <?php if(($this->asociados->banco)=="GNBSUDAMERIS"){?>selected<?php } ?> value="GNBSUDAMERIS">GNB Sudameris</option>
                        <option <?php if(($this->asociados->banco)=="BANCODEOCCIDENTE"){?>selected<?php } ?> value="BANCODEOCCIDENTE">Banco de Occidente</option>
                        <option <?php if(($this->asociados->banco)=="BANCOLOMBIA"){?>selected<?php } ?> value="BANCOLOMBIA">Bancolombia</option>
                        <option <?php if(($this->asociados->banco)=="BANCOAGRARIO"){?>selected<?php } ?> value="BANCOAGRARIO">Banco Agrario</option>
                        <option <?php if(($this->asociados->banco)=="BANCOOMEVA"){?>selected<?php } ?> value="BANCOOMEVA">Bancoomeva</option>
                        <option <?php if(($this->asociados->banco)=="SCTOTIBANK"){?>selected<?php } ?> value="SCOTIBANK">Scotibank</option>
                        <option <?php if(($this->asociados->banco)=="BANCODEBOGOTA"){?>selected<?php } ?> value="BANCODEBOGOTA">Banco de Bogotá</option>
                        <option <?php if(($this->asociados->banco)=="SANTANDER"){?>selected<?php } ?> value="SANTANDER">Santander</option>
                        <option <?php if(($this->asociados->banco)=="DAVIPLATA"){?>selected<?php } ?> value="DAVIPLATA">Daviplata</option>
                        <option <?php if(($this->asociados->banco)=="CONFIARCOOPERATIVAFINANCIERA"){?>selected<?php } ?> value="CONFIARCOOPERATIVAFINANCIERA">Confiar Cooperativa Financiera</option>
                        <option <?php if(($this->asociados->banco)=="BANCAMIA"){?>selected<?php } ?> value="BANCAMIA">Bancamia</option>        
                    </select>
                </div>

                <div class="col-md-3 mb-3 ">
                    <label for="tipo_cuenta">Tipo de cuenta</label>
                    <select class="form-control form-control-sm" id="tipo_cuenta" name="tipo_cuenta">
                        <option value="" selected>Seleccione...</option>
                        <option <?php if(($this->asociados->tipo_cuenta)=="AHORROS"){?>selected<?php } ?> value="AHORROS">Ahorros</option>
                        <option <?php if(($this->asociados->tipo_cuenta)=="CORRIENTE"){?>selected<?php } ?> value="CORRIENTE">Corriente</option>
                    </select>
                </div>

                <div class="col-md-3 mb-3 ">
                    <label for="declara_renta">¿Declara Renta?</label>
                    <select class="form-control form-control-sm" id="declara_renta" name="declara_renta">
                        <option value="" selected>Seleccione...</option>
                        <option <?php if(($this->asociados->declara_renta)=="SI"){?>selected<?php } ?> value="SI">Si</option>
                        <option <?php if(($this->asociados->declara_renta)=="NO"){?>selected<?php } ?> value="NO">No</option>
                    </select>
                </div>

            </div>
        </div>



        <h4 class="mt-5">Informacion Financiera</h4>
        <div class="caja-form mb-3">
            <div class="form-row p-3 mx-0">

                <div class="col-md-6 mb-3 text-center align-self-end">
                    <h4>Ingresos Mensuales</h4>
                </div>
                <div class="col-md-6 text-center  mb-3 align-self-end">
                    <h4>Activos</h4>
                </div>

                <div class="col-md-6 mb-3 ">
                    <label for="sueldo_pension">Sueldo Mensual</label>
                    <input type="text" class="form-control form-control-sm" id="sueldo_pension" name="sueldo_pension" onkeyup="puntitos(this);"
                        placeholder="Sueldo mensual" value="<?= $this->asociados->salud_pension; ?>" >
                </div>

                <div class="col-md-6 mb-3 ">
                    <label for="inmuebles">Inmuebles</label>
                    <input type="text" class="form-control form-control-sm" id="inmuebles" name="inmuebles" onkeyup="puntitos(this);"
                        placeholder="inmuebles" value="<?= $this->asociados->inmuebles; ?>" >
                </div>

                <div class="col-md-6 mb-3 ">
                    <label for="honorarios">Honorarios</label>
                    <input type="text" class="form-control form-control-sm" id="honorarios" name="honorarios" onkeyup="puntitos(this);"
                        placeholder="Honorarios" value="<?= $this->asociados->honorarios; ?>" >
                </div>

                <div class="col-md-6 mb-3 ">
                    <label for="vehiculos">Vehículos</label>
                    <input type="text" class="form-control form-control-sm" id="vehiculos" name="vehiculos" onkeyup="puntitos(this);"
                        placeholder="Vehículos" value="<?= $this->asociados->vehiculos; ?>" >
                </div>

                <div class="col-md-6 mb-3 ">
                    <label for="otros_ingresos">Otros</label>
                    <input type="text" class="form-control form-control-sm" id="otros_ingresos" name="otros_ingresos"
                        placeholder="Otros ingresos" value="<?= $this->asociados->otros_ingresos; ?>" onkeyup="puntitos(this);" >
                </div>

                <div class="col-md-6 mb-3 ">
                    <label for="otros_activos">Otros</label>
                    <input type="text" class="form-control form-control-sm" id="otros_activos" name="otros_activos"
                        placeholder="Otros activos" value="<?= $this->asociados->otros_activos; ?>" onkeyup="puntitos(this);" >
                </div>
                <div class="col-md-6 mb-3 ">
                    <label for="egresos_mensuales">Egresos (Gastos) mensuales</label>
                    <input type="text" class="form-control form-control-sm" id="egresos_mensuales" name="egresos_mensuales"
                        placeholder="Egresos mensuales" value="<?= $this->asociados->egresos_mensuales; ?>" onkeyup="puntitos(this);" >
                </div>

                <div class="col-md-6 mb-3 ">
                    <label for="total_pasivos">Total pasivos</label>
                    <input type="text" class="form-control form-control-sm" id="total_pasivos" name="total_pasivos"
                        placeholder="Total pasivos" value="<?= $this->asociados->total_pasivos; ?>" onkeyup="puntitos(this);" required>
                </div>

                <div class="col-md-6 mb-3 ">
                    <label for="total_activos">Total activos</label>
                    <input type="text" class="form-control form-control-sm" id="total_activos" name="total_activos"
                        placeholder="Total activos" value="<?= $this->asociados->total_activos; ?>" onkeyup="puntitos(this);" required>
                </div>

                <div class="col-md-6 mb-3 ">
                    <label for="total_patrimonio">Total patrimonio</label>
                    <input type="text" class="form-control form-control-sm" id="total_patrimonio" name="total_patrimonio"
                        placeholder="Total patrimonio" value="<?= $this->asociados->total_patrimonio; ?>" onkeyup="puntitos(this);" >
                </div>

                <div class="col-md-12 d-flex mb-3 ">
                    <label for="descripcion_otros_ingresos" class="col-3">Detalle de los ingresos</label>
                    <input type="text" class="form-control form-control-sm" id="descripcion_otros_ingresos"
                        placeholder="Detalle de los ingresos" value="<?= $this->asociados->descripcion_otros_ingresos; ?>" name="descripcion_otros_ingresos" >
                </div>
                
                <div class="col-md-4 mb-3 ">
                    <label for="tipo_vivienda">Tipo de vivienda</label>
                    <select class="form-control form-control-sm" id="tipo_vivienda" name="tipo_vivienda">
                        <option value="" selected>Seleccione...</option>
                        <option <?php if(($this->asociados->tipo_vivienda)=="PROPIA"){?>selected<?php } ?> value="PROPIA">Propia</option>
                        <option <?php if(($this->asociados->tipo_vivienda)=="ARRENDADA"){?>selected<?php } ?> value="ARRENDADA">Arrendada</option>
                        <option <?php if(($this->asociados->tipo_vivienda)=="FAMILIAR"){?>selected<?php } ?> value="FAMILIAR">Familiar</option>
                    </select>
                </div>

                <div class="col-md-4 mb-3 ">
                    <label for="vivienda_valor_comercial">Valor comercial</label>
                    <input type="text" class="form-control form-control-sm" id="vivienda_valor_comercial" name="vivienda_valor_comercial"
                        placeholder="valor_comercial" onkeyup="puntitos(this);" value="<?= $this->asociados->vivienda_valor_comercial; ?>" >
                </div>

                <div class="col-md-4 mb-3 ">
                    <label for="hipoteca">Hipoteca</label>
                    <select class="form-control form-control-sm" id="hipoteca" name="hipoteca">
                        <option value="" selected>Seleccione...</option>
                        <option <?php if(($this->asociados->hipoteca)=="SI"){?>selected<?php } ?> value="SI">Si</option>
                        <option <?php if(($this->asociados->hipoteca)=="NO"){?>selected<?php } ?> value="NO">No</option>
                    </select>
                </div>

                <div class="col-md-12 d-flex mb-3 ">
                    <label for="vivienda_afavor" class="col-3">A favor de</label>
                    <input type="text" class="form-control form-control-sm" id="vivienda_afavor"
                        placeholder="vivienda a favor" value="<?= $this->asociados->vivienda_afavor; ?>" name="vivienda_afavor" >
                </div>

                <div class="col-md-6 mb-3 ">
                    <label for="posee_vehiculo">¿Posee vehículo?</label>
                    <select class="form-control form-control-sm" id="posee_vehiculo" name="posee_vehiculo">
                        <option value="" selected>Seleccione...</option>
                        <option <?php if(($this->asociados->posee_vehiculo)=="SI"){?>selected<?php } ?> value="SI">Si</option>
                        <option <?php if(($this->asociados->posee_vehiculo)=="NO"){?>selected<?php } ?> value="NO">No</option>
                    </select>
                </div>

                <div class="col-md-6 mb-3 ">
                    <label for="vehiculo_marca" class="col-3">Marca</label>
                    <input type="text" class="form-control form-control-sm" id="vehiculo_marca"
                        placeholder="Marca del vehículo" value="<?= $this->asociados->vehiculo_marca; ?>" name="vehiculo_marca" >
                </div>

                <div class="col-md-4 d-flex mb-3 ">
                    <label for="vehiculo_modelo" class="col-3">Modelo</label>
                    <input type="text" class="form-control form-control-sm" id="vehiculo_modelo"
                        placeholder="Modelo del vehículo" value="<?= $this->asociados->vehiculo_modelo; ?>" name="vehiculo_modelo" >
                </div>

                <div class="col-md-4 d-flex mb-3 ">
                    <label for="vehiculo_placa" class="col-3">Placa</label>
                    <input type="text" class="form-control form-control-sm" id="vehiculo_placa"
                        placeholder="Placa del vehículo" value="<?= $this->asociados->vehiculo_placa; ?>" name="vehiculo_placa" >
                </div>

                <div class="col-md-4 d-flex mb-3 ">
                    <label for="vehiculo_tipo" class="col-3">Tipo</label>
                    <input type="text" class="form-control form-control-sm" id="vehiculo_tipo" value="<?= $this->asociados->vehiculo_tipo; ?>"
                        placeholder="Tipo del vehículo" name="vehiculo_tipo" >
                </div>

                <div class="col-md-6 mb-3">
                    <label for="prenda">Prenda</label>
                    <select class="form-control form-control-sm" id="prenda" name="prenda">
                        <option value="" selected>Seleccione...</option>
                        <option <?php if(($this->asociados->prenda)=="SI"){?>selected<?php } ?> value="SI">Si</option>
                        <option <?php if(($this->asociados->prenda)=="NO"){?>selected<?php } ?> value="NO">No</option>
                    </select>
                </div>

                <div class="col-md-6 mb-3 ">
                    <label for="prenda_valor_comercial">Valor comercial</label>
                    <input type="text" class="form-control form-control-sm" id="prenda_valor_comercial"
                        value="<?= $this->asociados->prenda_valor_comercial; ?>" name="prenda_valor_comercial"
                        placeholder="Valor comercial" onkeyup="puntitos(this);" >
                </div>

                <div class="col-md-12 d-flex mb-3 ">
                    <label for="prenda_afavor" class="col-3">A favor de</label>
                    <input type="text" class="form-control form-control-sm" value="<?= $this->asociados->prenda_afavor; ?>" id="prenda_afavor"
                        placeholder="A favor de" name="prenda_afavor" >
                </div>
            </div>
        </div>



        <h4 class="mt-5">PEP'S y Operaciones en Moneda Extranjera</h4>
        <div class="caja-form mb-3">
            <div class="form-row p-3 mx-0">

                <div class="col-md-6 mb-3">
                    <label for="poder_publico">¿Por su cargo o actividad ejerce algún grado de poder público?</label>
                    <select class="form-control form-control-sm" id="poder_publico" name="poder_publico">
                        <option value="" selected>Seleccione...</option>
                        <option <?php if(($this->asociados->poder_publico)=="SI"){?>selected<?php } ?> value="SI">Si</option>
                        <option <?php if(($this->asociados->poder_publico)=="NO"){?>selected<?php } ?> value="NO">No</option>
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="recursos_publicos">¿Maneja recursos públicos?</label>
                    <select class="form-control form-control-sm" id="recursos_publicos" name="recursos_publicos">
                        <option value="" selected>Seleccione...</option>
                        <option <?php if(($this->asociados->recursos_publicos)=="SI"){?>selected<?php } ?> value="SI">Si</option>
                        <option <?php if(($this->asociados->recursos_publicos)=="NO"){?>selected<?php } ?> value="NO">No</option>
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="reconocimiento_publico">¿Goza de reconocimiento público?</label>
                    <select class="form-control form-control-sm" id="reconocimiento_publico" name="reconocimiento_publico">
                        <option value="" selected>Seleccione...</option>
                        <option <?php if(($this->asociados->reconocimiento_publico)=="SI"){?>selected<?php } ?> value="SI">Si</option>
                        <option <?php if(($this->asociados->reconocimiento_publico)=="NO"){?>selected<?php } ?> value="NO">No</option>
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="familiares">¿Tiene familiares hasta el segundo grado de consanguinidad y afinidad que encajen en los escenarios descritos previamente?</label>
                    <select class="form-control form-control-sm" id="familiares" name="familiares">
                        <option value="" selected>Seleccione...</option>
                        <option <?php if(($this->asociados->familiares)=="SI"){?>selected<?php } ?> value="SI">Si</option>
                        <option <?php if(($this->asociados->familiares)=="NO"){?>selected<?php } ?> value="NO">No</option>
                    </select>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="operaciones_moneda_extranjera">¿Realiza operaciones en moneda extranjera?</label>
                    <select class="form-control form-control-sm" id="operaciones_moneda_extranjera" name="operaciones_moneda_extranjera">
                        <option value="" selected>Seleccione...</option>
                        <option <?php if(($this->asociados->operaciones_moneda_extranjera)=="SI"){?>selected<?php } ?> value="SI">Si</option>
                        <option <?php if(($this->asociados->operaciones_moneda_extranjera)=="NO"){?>selected<?php } ?> value="NO">No</option>
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="cuentas_moneda_extranjera">¿Posee cuentas en moneda extranjera?</label>
                    <select class="form-control form-control-sm" id="cuentas_moneda_extranjera" name="cuentas_moneda_extranjera">
                        <option value="" selected>Seleccione...</option>
                        <option <?php if(($this->asociados->cuentas_moneda_extranjera)=="SI"){?>selected<?php } ?> value="SI">Si</option>
                        <option <?php if(($this->asociados->cuentas_moneda_extranjera)=="NO"){?>selected<?php } ?> value="NO">No</option>
                    </select>
                </div>

                <div class="col-md-4 d-flex mb-3 ">
                    <label for="banco_pep" class="col-3">Banco</label>
                    <input type="text" class="form-control form-control-sm" id="banco_pep" value="<?= $this->asociados->banco_pep; ?>"
                        placeholder="Banco" 0name="banco_pep" >
                </div>

                <div class="col-md-4 d-flex mb-3 ">
                    <label for="cuenta_pep" class="col-3">No. de Cuenta</label>
                    <input type="text" class="form-control form-control-sm" id="cuenta_pep" value="<?= $this->asociados->cuenta_pep; ?>"
                        placeholder="Numero de cuenta" name="cuenta_pep" >
                </div>

                <div class="col-md-4 d-flex mb-3 ">
                    <label for="moneda" class="col-3">Moneda</label>
                    <input type="text" class="form-control form-control-sm" id="moneda" value="<?= $this->asociados->moneda; ?>"
                        placeholder="Moneda" name="moneda" >
                </div>

                <div class="col-md-4 d-flex mb-3 ">
                    <label for="ciudad_pep" class="col-3">Ciudad</label>
                    <input type="text" class="form-control form-control-sm" id="ciudad_pep" value="<?= $this->asociados->ciudad_pep; ?>"
                        placeholder="Ciudad" name="ciudad_pep" >
                </div>

                <div class="col-md-4 d-flex mb-3 ">
                    <label for="pais_pep" class="col-3">Pais</label>
                    <input type="text" class="form-control form-control-sm" id="pais_pep" value="<?= $this->asociados->pais_pep; ?>"
                        placeholder="Pais" name="pais_pep" >
                </div>

            </div>
        </div>





        <h4 class="mt-5">Referencia Personal</h4>
        <div class="caja-form mb-3">
            <div class="form-row p-3 mx-0">

                <div class="col-md-6 mb-3">
                <label for="nombres_referencias_familiares" class="col-3">Nombres</label>
                    <input type="text" class="form-control form-control-sm" id="nombres_referencias_familiares" value="<?= $this->asociados->nombres_referencias_familiares; ?>"
                        placeholder="Nombres" name="nombres_referencias_familiares" >
                </div>

                <div class="col-md-6 mb-3">
                <label for="apellidos_referencias_familiares" class="col-3">Apellidos</label>
                    <input type="text" class="form-control form-control-sm" id="apellidos_referencias_familiares" value="<?= $this->asociados->apellidos_referencias_familiares; ?>"
                        placeholder="Apellidos" name="apellidos_referencias_familiares" >
                </div>

                <div class="col-md-6 mb-3 ">
                <label for="celular_referencias_familiares">Celular</label>
                <input type="tel" class="form-control form-control-sm" id="celular_referencias_familiares"
                    name="celular_referencias_familiares" pattern="[0-9]{10}"
                    placeholder="Ingrese un número de 10 dígitos" value="<?= $this->asociados->celular_referencias_familiares; ?>" required>
                </div>

                <div class="col-md-6 mb-3">
                <label for="parentesco_referencias_familiares" class="col-3">Parentesco</label>
                    <input type="text" class="form-control form-control-sm" id="parentesco_referencias_familiares" value="<?= $this->asociados->parentesco_referencias_familiares; ?>"
                        placeholder="Parentesco" name="parentesco_referencias_familiares" >
                </div>

                <div class="col-md-6 mb-3">
                    <label for="asociado_referencias_familiares">¿Asociado Fesap?</label>
                    <select class="form-control form-control-sm" id="asociado_referencias_familiares" name="asociado_referencias_familiares">
                        <option value="" selected>Seleccione...</option>
                        <option <?php if(($this->asociados->asociado_referencias_familiares)=="SI"){?>selected<?php } ?> value="SI">Si</option>
                        <option <?php if(($this->asociados->asociado_referencias_familiares)=="NO"){?>selected<?php } ?> value="NO">No</option>
                    </select>
                </div>
                
                <input class="d-none" type="text" value="<?php echo date("Y-m-d")?>" name="fecha_actualizacion">

            </div>
        </div>


        <div class="alert alert-warning" role="alert">
            <div class="form-group">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" value="informacion" id="informacion"
                        name="informacion" required>
                    <label class="form-check-label" for="informacion">
                        Declaro que toda la información aquí ingresada es verídica y puede ser verificada por FEJ
                    </label>
                </div>
                <div class="help-block with-errors"></div>
            </div>
        </div>

        
        <div class="col-12 text-center">
            <button class="btn btn-naranja"><i class="fas fa-user mr-2"></i>GUARDAR</button>
        </div>
    </form>
</div>

<script>
$(document).ready(function() {
    cambiar_datos();
    salarioIntegral();
})

function cambiar_datos() {
    var departamento = $("#depto").val();
    console.log(departamento);
    $.post("/page/afiliacion/buscarCiudad", {
        "departamento": departamento
    }, function(res) {
        //   $("#tasa-interes").html(res.tasaInteres+" %");
        //   $("#tasa").val(res.tasaInteres);
        arrayCiudades(res);
    });
}

function arrayCiudades(res) {
    $('#residencia_ciudad').empty().append('<option selected="selected" value="">Selecione...</option>');

    for (let index = 0; index <= res.length - 1; index++) {
        if (typeof res !== 'undefined') {
            if (res[index]['Municipio'] != '') {
                $("#residencia_ciudad").append($("<option>", {
                    value: res[index]['CityId'],
                    text: res[index]['Municipio']
                }));
            }
        }
    }
}

function salarioIntegral(){
    var valsal=$("#salario_integral").val()
    if(valsal=="1"){
        $("#base_a").show();
        $("#base_ahorro").prop('',true);
    }
    if(valsal=="2"  || valsal==""){
        $("#base_a").hide();
        $("#base_ahorro").prop('',false);
        $("#base_ahorro option:first").prop("selected", "selected");
    }
}

function calcularAhorro(){
    console.log("entro")
    var ingreso=$("#ingreso_mensual_lab").val();
    var porcentaje=$("#porcentaje_ahorro").val()
    
    var base=$("#base_ahorro").val()
    if(base=="1"){
        ingreso=10765508;
    }
    if(base=="2"){
        ingreso=$("#ingreso_mensual_lab").val()
    }
    console.log(ingreso);
    console.log(porcentaje);
    var ahorro_mensual=ingreso*(porcentaje/100);
    number_format=(new Intl.NumberFormat("en-CO").format(ahorro_mensual))
    $("#ahorro_calculado2").val(number_format);
    $("#ahorro_calculado").val(ahorro_mensual);
}


$( document ).ready(function() {

//Capturas el cambio de algun input radio
$("input[type='radio']").change(function(){

  //Ocultas todo 
  $("#entidad").hide();
  $("#ciudad_ext").hide();

  //obtenes el valor de los dos sets de Radios
  var cuenta_extranjera = $("input[name='cuenta_extranjera']:checked").val();
  
  
  //tomas la decisión que queres en base a los dos valores
  //en este caso si selecciona "nombre" y "ciudad" mostras el input text para el Nombre
  if(cuenta_extranjera == "SI"){
  $("#entidad").show();
  $("#ciudad_ext").show();
  }
});
});


</script>

  
  <?php if($this->imprimir==1){  ?>
  <a href="/administracion/firmas/impresion" id="linkToPrint" style="background-color: #4CAF50; color: white; padding: 10px 20px; text-align: center; text-decoration: none; display: inline-block; font-size: 16px; border-radius: 5px; border: none; cursor: pointer; transition: background-color 0.3s; display: block;margin: auto; width: fit-content;">Exportar PDF</a>

  
  <div id="overlay" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.5); z-index: 1;"></div>

<div id="loader" style="display: none; position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); border: 16px solid #f3f3f3; border-top: 16px solid #3498db; border-radius: 50%; width: 120px; height: 120px; animation: spin 2s linear infinite; z-index:2"></div>

<script>
 console.log("loader1")
  document.getElementById('linkToPrint').addEventListener('click', function(e) {
  console.log("loader")
  e.preventDefault(); // Prevenir la navegación inmediata
    document.getElementById('overlay').style.display = 'block'; // Mostrar el overlay

  document.getElementById('loader').style.display = 'block'; // Mostrar el loader
  window.location.href = this.href; // Redirigir a la URL después de mostrar el loader
});
</script>
<style>

@keyframes spin {
  0% { transform: rotate(0deg); }
  100% { transform: rotate(360deg); }
}
</style>
<?php }?>

  <table>
      <tr>
          <td><img height="60" src="https://www.fondebraun.com/skins/page/images/logo.png"></td>
      </tr>
  </table>

  <div style="text-align: center;">
      <h4>DATOS E INFORMACIÓN DEL SOLICITANTE <?php echo $_SESSION['id_impresion'];?></h4>
      <h4><?php if(preg_match("/Actualizacion/i", $this->afiliacion->af_tipo_solicitud)){ echo "Actualización";}?><?php if(preg_match("/Afiliacion/i", $this->afiliacion->af_tipo_solicitud)){ echo "Afiliación";}?>
      </h4>
  </div>
<?php 
//print_r($this->afiliacion);
?>

  <table cellpadding="5" border="0" width="100%">
      <tr>
          <td>

              <div><strong>Nombres:</strong> <?php echo $this->afiliacion->af_nombres?></div>
              <div><strong>Fecha de nacimiento:</strong> <?php echo $this->afiliacion->af_fecha_nacimiento?></div>
              <div><strong>Dirección:</strong> <?php echo $this->afiliacion->af_direccion_domicilio?></div>
              <div><strong>Correo personal:</strong> <?php echo $this->afiliacion->af_correo_personal?></div>
              <div><strong>Profesión:</strong> <?php echo $this->afiliacion->af_profesion?></div>
              <div><strong>Tipo de documento:</strong> <?php echo $this->afiliacion->af_tipo_documento?></div>
              <div><strong>Lugar de expedición:</strong>
                    
                    <?php foreach ($this->ciudades as $ciudad): ?>
                    <?php if($this->afiliacion->af_lugar_expedicion==$ciudad->CityId){?> 
                        
                        <?php echo  utf8_encode($ciudad->Municipio)." (".utf8_encode($ciudad->Departamento).")"; ?>
                    <?php } ?>
                    <?php endforeach ?>
              </div>
              <div><strong>Cabeza de familia?:</strong> <?php echo $this->afiliacion->af_cafebeza_familia?></div>
              <div><strong>Nacionalidad:</strong> <?php echo $this->afiliacion->af_nacionalidad?></div>
              <div><strong>Estado civil:</strong> <?php echo $this->afiliacion->af_estado_civil?></div>
              <div><strong>Teléfono fijo:</strong> <?php echo $this->afiliacion->af_telefono_fijo?></div>
              <div><strong>Departamento:</strong>
                    
                    <?php foreach ($this->departamentos as $key => $value): ?>
                        <?php if($this->afiliacion->af_departamento==$value->StateId){ ?>
                        <?php echo utf8_encode($value->Description); ?>
                        <?php }?>
                    <?php endforeach ?>
              </div>
          </td>
          <td>
              <div><strong>Apellidos:</strong><?php echo $this->afiliacion->af_apellidos?></div>
              <div><strong>Lugar de nacimiento:</strong>
                    <?php foreach ($this->ciudades as $ciudad): ?>
                    <?php if($this->afiliacion->af_lugar_nacimiento==$ciudad->CityId){?> 
                        
                        <?php echo  utf8_encode($ciudad->Municipio)." (".utf8_encode($ciudad->Departamento).")"; ?>
                    <?php } ?>
                    <?php endforeach ?>
              </div>
              <div><strong>Lugar de domicilio:</strong>
                    <?php foreach ($this->ciudades as $ciudad): ?>
                    <?php if($this->afiliacion->af_lugar_domicilio==$ciudad->CityId){?> 
                        <?php echo  utf8_encode($ciudad->Municipio)." (".utf8_encode($ciudad->Departamento).")"; ?>
                    <?php } ?>
                    <?php endforeach ?>
              </div>
              <div><strong>Nivel de escolaridad:</strong> <?php echo $this->afiliacion->af_nivel_escolaridad?></div>
              <div><strong>Documento:</strong> <?php echo $this->afiliacion->af_num_documento?></div>
              <div><strong>Fecha de expedición:</strong> <?php echo $this->afiliacion->af_fecha_expedicion?></div>
              <div><strong>Estrato:</strong> <?php echo $this->afiliacion->af_estrato?></div>
              <div><strong>Barrio:</strong> <?php echo $this->afiliacion->af_barrio?></div>
              <div><strong>Celular:</strong> <?php echo $this->afiliacion->af_celular?></div>
              <div><strong>Género:</strong><?php if($this->afiliacion->af_genero=="M"){echo "Masculino";}else{ echo "Femenino";}?></div>
              <div><strong>Nivel de escolaridad:</strong> <?php echo $this->afiliacion->af_nivel_escolaridad?></div>
              <div><strong>Profesión:</strong> <?php echo $this->afiliacion->af_profesion?></div>

          </td>
      </tr>
  </table>
  </div>
  </div>
  <div style="border-bottom: 1px solid #000;">


      <h4 align="center">VÍNCULO DEL ASOCIADO</h4>

      <div>
          <table cellpadding="0" border="0" width="100%">
              <tr>
                  <td>

                      <div><strong>Nombre de la empresa:</strong> <?php echo $this->afiliacion->af_nombre_empresa?></div>
                      <div><strong>Dirección de la empresa:</strong><?php echo $this->afiliacion->af_direccion_empresa?></div>
                      <div><strong>Teléfono de la empresa:</strong> <?php echo $this->afiliacion->af_telefono_empresa?></div>
                      <div><strong>Tipo de contrato:</strong> <?php echo $this->afiliacion->af_tipo_contrato?></div>
                  </td>
                  <td>
                      <div><strong>Fecha de ingreso:</strong><?php echo $this->afiliacion->af_fecha_ingreso?></div>
                      <div><strong>Fecha de ingreso a la entidad:</strong> <?php echo $this->afiliacion->af_fecha_ingreso?></div>
                      <div><strong>Correo de la empresa:</strong> <?php echo $this->afiliacion->af_correo_empresa?></div>
                      <div><strong>Cargo:</strong> <?php echo $this->afiliacion->af_cargo?></div>
                  </td>
              </tr>
          </table>
      </div>
  </div>
  <br pagebreak="true" />

    <div style="border-bottom: 1px solid #000;">

    <h4 align="center">DESCRIPCIÓN DEL GRUPO FAMILIAR</h4>


    <?php foreach($this->afiliacionGf as $key =>$value){?>
    <table cellpadding="0" border="0" width="100%">
        <tr>
            <td style="padding-right: 15px;">
                <div><strong>Nombres:</strong> <?php echo $value->nombres_familia?></div>
                <div><strong>Fecha de nacimiento:</strong> <?php echo $value->fecha_nacimiento_familia?></div>
                <div><strong>Tipo de identificación:</strong> <?php echo $value->tipo_identificacion_familia?></div>
            </td>
            <td>
                <div><strong>Apellidos:</strong> <?php echo $value->apellidos_familia?></div>
                <div><strong>Documento:</strong> <?php echo $value->documento_familia?></div>
            </td>
        </tr>
    </table>
    <?php } ?>

    </div>

  <div style="border-bottom: 1px solid #000;">

      <h4 align="center">INFORMACIÓN SARLAFT</h4>


      <table cellpadding="0" border="0" width="100%">
          <tr>
              <td>
                  <div><strong>¿Es usted persona expuesta públicamente(PEP)?:</strong> <?php echo $this->afiliacion->af_pep_expuesta?></div>
                  <div><strong>¿Tiene familiares expuestos publicamente(PEP)?:</strong> <?php echo $this->afiliacion->af_pep_familiares?></div>
                  <div><strong>Administra recursos públicos?:</strong> <?php echo $this->afiliacion->af_pep_recursos?></div>
                  <div><strong>Administra recursos públicos?:</strong> <?php echo $this->afiliacion->af_pep_descripcion?></div>
              </td>
          </tr>
      </table>

  </div>

  <div style="border-bottom: 1px solid #000;">

      <h4 align="center">INFORMACIÓN FINANCIERA</h4>
      <table cellpadding="0" border="0" width="100%">

          <tr>
              <td>
                  <div><strong>Nombre banco nomina:</strong><?php echo $this->afiliacion->af_banco_nomina?></div>
                  <div><strong>Numero de cuenta</strong> <?php echo number_format($this->afiliacion->af_num_nomina)?></div>
                  <div><strong>Adicional al basico:</strong><?php echo number_format($this->afiliacion->af_adicional_basico)?></div>
                  <div><strong>Otros ingresos:</strong><?php echo number_format($this->afiliacion->af_otros_ingresos)?></div>
                  <div><strong>Total activos:</strong><?php echo number_format($this->afiliacion->af_activos)?></div>
                  <div><strong>Total pasivos:</strong><?php echo number_format($this->afiliacion->af_pasivos)?></div>
                  <div><strong>¿Cuales?:</strong><?php echo $this->afiliacion->af_me_cuales?></div>
                  <div><strong>Banco:</strong><?php echo $this->afiliacion->af_ext_banco?></div>
                  <div><strong>Moneda:</strong><?php echo $this->afiliacion->af_ext_moneda?></div>
                  <div><strong>País:</strong><?php echo $this->afiliacion->af_ext_pais?></div>
              </td>
              <td>
                  <div><strong>Tipo de cuenta</strong> <?php echo $this->afiliacion->af_tipo_nomina?></div>
                  <div><strong>Salario basico</strong><?php echo number_format($this->afiliacion->af_salario_basico)?></div>
                  <div><strong>Salario promedio</strong><?php echo number_format($this->afiliacion->af_salario_promedio)?></div>
                  <div><strong>Detalle Otros ingresos:</strong><?php echo $this->afiliacion->af_otro_descripcion?></div>
                  <div><strong>Total patrimonio:</strong><?php echo number_format($this->afiliacion->af_patrimonio	)?></div>
                  <div><strong>¿Realiza operacion en moneda extranjera?:</strong><?php echo $this->afiliacion->af_moneda_extranjera?></div>
                  <div><strong>¿Posee cuentas en moneda extranjera?:</strong><?php echo $this->afiliacion->af_cuenta_extranjera?></div>
                  <div><strong>Nº de cuenta:</strong><?php echo $this->afiliacion->af_ext_numcuenta?></div>
                  <div><strong>Ciudad:</strong><?php echo $this->afiliacion->af_ext_ciudad?></div>
              </td>
          </tr>
      </table>

  </div>
  <div style="border-bottom: 1px solid #000;">

      <h4 align="center">AUTORIZACIÓN DE DESCUENTOS</h4>
      <table cellpadding="5" border="0" width="100%">
          <tr>
              <td style="padding-right: 15px;">
              <p>
              Por la presente solicito se me admita como asociado Fondebraun y declaro que me someto a sus estatutos y autorizo 
              expresamente al pagador de que para mi salario me descuenten como donación a como gastos de papeleria y manejo, 
              por una vez, la suma de $59.000 y mensualmente como aportes la suma de <strong><?php echo number_format($this->afiliacion->af_desc_mensual)?></strong>
              a partir de <strong><?php echo $this->afiliacion->af_desc_fecha?></strong>, cuota que sera descotanda permanentemente y reajustada 
              automaticamente en la misma proporcion de cada incremente de mi salario.
              </p>
              </td>
          </tr>
      </table>

  </div>

  <div style="border-bottom: 1px solid #000;">

      <h4 align="center">AUTORIZACIONES</h4>


      <table cellpadding="0" border="0" width="100%">
          <tr>
              <td style="text-align:justify;">
                  Desde ahora autorizo irrevocablemente a mi empleador para descontar de mi salario y demás emolumentos a mi 
                  favor y pagar a favor de FONDEBRAUN las sumas que mensualmente se causen como consecuencia de obligaciones 
                  económicas adquiridas, dentro de los límites legales autorizados. De la misma forma autorizo para que con 
                  fines de control de mi capacidad de pago y tratamiento de datos personales, mi empleador o entidad pagadora 
                  y FONDEBRAUN se compartan entre sí la información relativa a mi salario, honorarios, devengos, créditos, 
                  descuentos y datos personales. La presente autorización se extiende en el evento que llegare a cambiar de 
                  empleador o entidad pagadora en los términos del artículo 7° de la Ley 1527 de 2012, permitiendo a FONDEBRAUN 
                  exigir al nuevo empleador o entidad pagadora el descuento de los dineros que se causen a mi favor, pudiendo 
                  descontarse hasta el 50% de mi salario, pensión u honorarios, en los términos que dan cuenta el artículo 55° 
                  del Decreto 1481de1989, con el fin de pagar los saldos insolutos a mi cargo. También autorizo para que 
                  descuente de mi salario en forma mensual o quincenal de manera proporcional según mi contrato de trabajo, 
                  los valores correspondientes a los siguientes conceptos a favor de FONDEBRAUN: 1) Aportes, el cual no podrá 
                  exceder el10% del salario básico según el artículo16 del Título Capítulo IV del Decreto1481de1989. 2 Fondo de 
                  solidaridad, si lo hubiere 3) Ahorros voluntarios si los hubiere 4) Y demás obligaciones que adquiera a través 
                  de FONDEBRAUN, Igualmente, Autorizo a FONDEBRAUN: (I) Consultar, reportar y procesar mi comportamiento crediticio, 
                  financiero o comercial ante las Centrales de Información Financiera legalmente constituidas, ya sean nacionales o 
                  extranjeras, así como ante cualquier entidad que administre o maneje bases de datos. En general, la presente 
                  autorización comprende la facultad para realizar cualquier tratamiento lícito de mis datos personales, comerciales 
                  y financieros. (II) En el evento de la terminación de mi contrato de trabajo, se retenga de la liquidación definitiva 
                  de la relación laboral, las sumas correspondientes al saldo insoluto de la obligación a mi cargo, en los términos 
                  que dan cuenta el artículo 56° del Decreto1481 de 1989. (III) Compensar contra mis aportes el saldo insoluto de 
                  la obligación en el evento de retiro de FONDEBRAUN por cualquier causa.
              </td>
          </tr>
          <tr>
              <td>
                  <div style="text-align: center;">
                      <strong>Autorizo</strong>
                  </div>
              </td>
          </tr>
      </table>

  </div>
  <!-- <br pagebreak="true" />  -->
  <div style="border-bottom: 1px solid #000;">
      <h4 align="center">TRATAMIENTO DE DATOS PERSONALES</h4>
      <table cellpadding="-3" border="0" width="100%">
          <tr>
            <td style="padding-right: 15px;">Declaro que he sido informado:<br>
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

              </td>
          </tr>
          <tr>
              <td>
                  <div style="text-align: center;">
                      <strong>Autorizo</strong>
                  </div>
              </td>
          </tr>
      </table>
  </div>

  <div style="border-bottom: 1px solid #000;">
      <h4 align="center">DECLARACIÓN DE BIENES Y FONDOS</h4>
      <table cellpadding="-3" border="0" width="100%">
          <tr>
            <td style="padding-right: 15px;">En nombre propio de manera voluntaria y dando
                certeza que todo lo aquí consignado es cierto, realizo la siguiente declaración de
                proveniencia de los recursos, con el propósito que se pueda dar cumplimiento a lo
                señalado al respecto en la circular externa 006 de 2014 expedida por la
                Superintendencia de Economía Solidaria relacionada con el control sobre el riesgo
                de Lavado de Activos y financiación del terrorismo, y demás normas legales
                concordante para apertura y manejo de cuentas de ahorros, certificados de depósito a
                término y certificados de ahorros a termino <br>
                1. Los recursos que entrego en depósito provienen de las siguientes fuentes:<br>
                <strong><?php echo $this->afiliacion->af_bienes?></strong>
                2. Declaro que mi patrimonio personal y familiar, muebles, inmuebles,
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
            </td>
          </tr>
          <tr>
              <td>
                  <div style="text-align: center;">
                      <strong>Autorizo</strong>
                  </div>
              </td>
          </tr>
      </table>
  </div>


  <div style="border-bottom: 1px solid #000;">
      <h4 align="center">DOCUMENTOS</h4>
      <table cellpadding="0" border="0" width="100%">
          <tr>
              <td style="padding-right: 15px;">
                  <div><strong>Requisitos:</strong></div>
                  <div>Fotocopia de cédula legible y documento de constancia de ingresos.</div>
              </td>
          </tr>
          <tr>
              <td>
                  <?php if($this->afiliacion->af_archivo_cedula!=""){ ?>
                  <div> <strong>Cédula</strong>
                      <a href="/files/<?php echo $this->afiliacion->af_archivo_cedula?>" target="_blank">Clic para ver el documento</a>
                  </div>
                  <?php }?>
                  
                  <?php if($this->afiliacion->af_archivo_constancia!=""){ ?>
                  <div> <strong>Desprendible de constancia:</strong>
                      <a href="/files/<?php echo $this->afiliacion->af_archivo_constancia?>" target="_blank">Clic para ver el documento</a>
                  </div>
                  <?php }?>
                  
                   <?php if($this->afiliacion->af_archivo_bancaria!=""){ ?>
                  <div> <strong>Archivo de  información bancaria:</strong>
                      <a href="/files/<?php echo $this->afiliacion->af_archivo_bancaria?>" target="_blank">Clic para ver el documento</a>
                  </div>
                  <?php }?>
                  
                   <?php if($this->afiliacion->af_archivo_laboral!=""){ ?>
                  <div> <strong>Archivo de certificación laboral:</strong>
                      <a href="/files/<?php echo $this->afiliacion->af_archivo_laboral?>" target="_blank">Clic para ver el documento</a>
                  </div>
                  <?php }?>
              </td>
          </tr>
      </table>
  </div>
    <div style="border-bottom: 1px solid #000;">
      <h4 align="center">VERIFICACIÓN GERENCIA</h4>
      <table cellpadding="5" border="0" width="100%">
          <tr>
              <td style="padding-right: 15px;">
                  <div><strong>Fecha y Hora:</strong><br><?php echo $this->gerencia->comite_fecha?></div>
              </td>
              <td>
                  <div><strong>Nombre completo de quién realiza la observacion:</strong><br><?php echo $this->nombreGerencia?></div>
              </td>
              
          </tr>
          <tr>
              <td>
                  <div><strong>Estado de la vinculación:</strong><br><?php if($this->gerencia->comite_aprobacion == "1"){ echo "APROBADO";} else if($this->gerencia->comite_aprobacion == "2") { echo "RECHAZADO"; }?> </div>
              </td>
              <td>
                  <div><strong>Validación de sueldo:</strong><br><?php if($this->gerencia->comite_sueldo == "1"){ echo "SI";} else if($this->gerencia->comite_sueldo == "2") { echo "NO"; }?></div>
              </td>
          </tr>
          <tr>
              
              <td>
                  <div><strong>Capacidad de pago:</strong><br><?php if($this->gerencia->comite_pago == "1"){ echo "SI";} else if($this->gerencia->comite_pago == "2") { echo "NO"; }?></div>
              </td>
              <td>
                  <div><strong>Empresa:</strong><br><?php echo $this->gerencia->comite_empresa?></div>
              </td>
          </tr>
          <tr>
              <td>
                  <div><strong>Observación:</strong><br><?php echo $this->gerencia->comite_observacion?></div>
              </td>
          </tr>
      </table>
  </div>
  <div style="border-bottom: 1px solid #000;">
      <h4 align="center">VERIFICACIÓN DE ASISTENTE DE PRESIDENCIA</h4>
      <table cellpadding="5" border="0" width="100%">
          <tr>
            <td style="padding-right: 15px;">
                  <div><strong>Fecha y Hora:</strong><br><?php echo $this->asistentePresidencia->comite_fecha?></div>
              </td>
              <td>
                  <div><strong>Nombre completo de quién realiza la observacion:</strong><br><?php echo $this->nombreAsistentePresidencia?></div>
              </td>
              <td>
                  <div><strong>Observaciones:</strong><br><?php echo $this->asistentePresidencia->comite_observacion?> </div>
              </td>
          </tr>
      </table>
  </div>
    <div style="border-bottom: 1px solid #000;">
      <h4 align="center">VERIFICACIÓN DE PRESIDENCIA</h4>
      <table cellpadding="5" border="0" width="100%">
          <tr>
            <td style="padding-right: 15px;">
                  <div><strong>Fecha y Hora:</strong><br><?php echo $this->presidencia->comite_fecha?></div>
              </td>
              <td>
                  <div><strong>Nombre completo de quién realiza la observacion:</strong><br><?php echo $this->nombrePresidencia?></div>
              </td>
              <td>
                  <div><strong>Observaciones:</strong><br><?php echo $this->presidencia->comite_observacion?> </div>
              </td>
              
          </tr>
      </table>
  </div>
  

  <div>
      <div>
          <table cellpadding="0" border="0" width="100%">
              <tr>
                  <td style="padding-right: 15px;">
                      <div><strong>Firma:</strong> <i><?php echo $this->content->firma?></i></div>
                      <div><strong>Fecha: </strong><?php echo $this->content->fecha_firma?></div>
                  </td>
              </tr>
          </table>
      </div>
  </div>

  <table style="display:none">
      <td>Firma persona(s) autorizada(s) de la entidad y/o pagador ______________________________<br>Fecha: <span style="color: #B7B7B7; text-decoration: underline;">DD/MM/AAAA</span>
      </td>
  </table>
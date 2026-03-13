var videos = [];

$(document).ready(function () {
  AOS.init();
  
  $(".dropdown-toggle").dropdown();
  $(".carouselsection").carousel({
    quantity: 4,
    sizes: {
      900: 3,
      500: 1,
    },
  });

$(".card-header").on("click", function () {
    var card = $(this).closest(".card");
    var icono = $(this).find(".icono-convenios");
    
    if (card.hasClass("panel-hide")) {
         icono.css("transform", "rotate(0deg)");
    } else {
       
        icono.css("transform", "rotate(180deg)");
    }
    
    // Toggle panel-hide class
    card.toggleClass("panel-hide");
});





  $(".validmail").keyup(function () {
    validarcorreo();
  });

  $(function () {
    var width = $(window).width();
    if (width > 870) {
      var nav = $(".header-content").offset().top;
      $(window).on("scroll", function () {
        if ($(window).scrollTop() > nav) {
          $(".header-content").addClass("header-sticky");
          $(".nav li ul").css("background-color", "rgba(211,211,211)");

          //$(".botonera ul").addClass("justify-content-start");
        } else {
          $(".header-content").removeClass("header-sticky");
          $(".nav li ul").css("background-color", "rgba(211,211,211,0.7)");
          //$(".botonera ul").removeClass("justify-content-start");
        }
      });
    }
    $(window).resize(function () {
      var nav = $(".header-content").offset().top;
      $(window).on("scroll", function () {
        if ($(window).scrollTop() > nav) {
          $(".header-content").addClass("header-sticky");
          //$(".botonera ul").addClass("justify-content-end");
        } else {
          $(".header-content").removeClass("header-sticky");
          //$(".botonera ul").removeClass("justify-content-end");
        }
      });
    });
  });
 /* $(".collapse")
    .on("shown.bs.collapse", function () {
      $(this)
        .parent()
        .find("#icono")
        .removeClass("fa-angle-down")
        .addClass("fa-angle-up");
      $(this)
        .parent()
        .find(".icono-principios")
        .removeClass("fa-angle-down")
        .addClass("fa-angle-up");
      $(this)
        .parent()
        .find(".card-header")
        .removeClass("panel-hide")
        .addClass("panel-show");
      
    })
    .on("hidden.bs.collapse", function () {
      $(this)
        .parent()
        .find("#icono")
        .removeClass("fa-angle-up")
        .addClass("fa-angle-down");
      $(this)
        .parent()
        .find(".icono-principios")
        .removeClass("fa-angle-up")
        .addClass("fa-angle-down");
      $(this)
        .parent()
        .find(".card-header")
        .removeClass("panel-show")
        .addClass("panel-hide");
     
    });*/
  $(".banner-video-youtube").each(function () {
    console.log($(this).attr("data-video"));
    var datavideo = $(this).attr("data-video");
    var idvideo = $(this).attr("id");
    var playerDefaults = {
      autoplay: 0,
      autohide: 1,
      modestbranding: 0,
      rel: 0,
      showinfo: 0,
      controls: 0,
      disablekb: 1,
      enablejsapi: 0,
      iv_load_policy: 3,
    };
    var video = { videoId: datavideo, suggestedQuality: "hd720" };
    videos[videos.length] = new YT.Player(idvideo, {
      videoId: datavideo,
      playerVars: playerDefaults,
      events: {
        onReady: onAutoPlay,
        onStateChange: onFinish,
      },
    });
  });
  function onAutoPlay(event) {
    event.target.playVideo();
    event.target.mute();
  }
  function onFinish(event) {
    if (event.data === 0) {
      event.target.playVideo();
    }
  }
  $("header .menu-responsive").on("click", function () {
    if ($("header .botonera-resposive").is(":visible")) {
      $("header .botonera-resposive").hide(300);
    } else {
      $("header .botonera-resposive").show(300);
    }
  });
});
$(function () {
  $("header nav a").click(function () {
    if (
      location.pathname.replace(/^\//, "") ==
        this.pathname.replace(/^\//, "") &&
      location.hostname == this.hostname
    ) {
      var $target = $(this.hash);

      $target =
        ($target.length && $target) || $("[name=" + this.hash.slice(1) + "]");

      if ($target.length) {
        var targetOffset = $target.offset().top - $("header").height();

        $("html,body").animate({ scrollTop: targetOffset }, 1000);

        return false;
      }
    }
  });
  $(".file-image").fileinput({
    maxFileSize: 2048,
    previewFileType: "image",
    allowedFileExtensions: ["jpg", "jpeg", "gif", "png"],
    browseClass: "btn  btn-verde",
    showUpload: false,
    showRemove: false,
    browseIcon: '<i class="fas fa-image"></i> ',
    browseLabel: "Imagen",
    language: "es",
    dropZoneEnabled: false,
  });

  $(".file-document").fileinput({
    maxFileSize: 2048,
    previewFileType: "image",
    browseLabel: "Examinar",
    browseClass: "btn  btn-cafe",
    allowedFileExtensions: ["pdf", "jpg", "jpeg", "gif", "png"],
    showUpload: false,
    showRemove: false,
    browseIcon: '<i class="fas fa-folder-open"></i> ',
    language: "es",
    dropZoneEnabled: false,
  });

  $(".file-robot").fileinput({
    maxFileSize: 2048,
    previewFileType: "image",
    allowedFileExtensions: ["txt", ".txt"],
    browseClass: "btn btn-success btn-file-robot",
    showUpload: false,
    showRemove: false,
    browseLabel: "Robot",
    browseIcon: '<i class="fas fa-robot"></i> ',
    language: "es",
    dropZoneEnabled: false,
    showPreview: false,
  });

  $(".file-sitemap").fileinput({
    maxFileSize: 2048,
    previewFileType: "image",
    allowedFileExtensions: ["xml", ".xml"],
    browseClass: "btn btn-success btn-file-sitemap",
    showUpload: false,
    showRemove: false,
    browseLabel: "SiteMap",
    browseIcon: '<i class="fas fa-sitemap"></i> ',
    language: "es",
    dropZoneEnabled: false,
    showPreview: false,
  });

  if ($("#linea") && $("#id1").val() != "") {
    //seleccionar_linea();
    //$("#linea").change();
  }
  if ($("#recoge")) {
    //recoger();
  }
  $("#simulador #cuotas").on("keyup", function () {
    var value = $(this).val();
    max = $("#simulador #cuotas").attr("max");

    val = Number(value);
    if (Number(max) < val) {
      $(this).val(max);
    }
    if (value < 1) {
      $(this).val("");
    }
  });
  $("#simulador #cuotas").on("keyup", function () {
    var id = $("#lineacredito").val();
    var cuotas = $(this).val();
    //console.log(cuotas);

    $.post(
      "/page/simulador/datalinearangoc",
      { id: id, cuotas: cuotas },
      function (res) {
        //console.log("entro");
        $("#simulador #tasa-anual").html(res.tasa + "%");
      }
    );
  });

  $("#simulador #valor").on("keyup", function () {
    var id = $("#lineacredito").val();
    var valor = $(this).val();

    $.post(
      "/page/simulador/datalinearangom",
      { id: id, valor: valor },
      function (res) {
        $("#simulador #tasa-anual").html(res.tasa + "%");
      }
    );
  });

  $("#simulador #lineacredito").on("change", function () {
    var id = $(this).val();
    var demo = $("#demo").val();
    $("#cuotas").val("");
    $("#valor").val("");
    $("#simulador #tasa-anual").html("");
    $.post("/page/simulador/datalinea", { id: id }, function (res) {
      //$("#simulador #tasa-anual").html(res.linea_credito_efectivo_anual+"%");
      $("#simulador #descripcion-simulador").html(
        res.linea_credito_descripcion
      );
      $("#simulador #notas-simulador").html(res.linea_credito_notas);
      $("#simulador #tipocredito").find("option").remove().end();
      if (parseFloat(res.linea_credito_fijo) == 1) {
        $("#simulador #tipocredito").append(
          '<option value="1">Cuota Fija</option>'
        );
      }
      if (parseFloat(res.linea_credito_variable) == 1 || demo == "1") {
        $("#simulador #tipocredito").append(
          '<option value="2">Cuota Variable</option>'
        );
      }
      if (parseFloat(res.linea_credito_max_monto) > 0) {
        $("#simulador #valor").attr(
          "placeholder",
          "Máximo " + addCommas(res.linea_credito_max_monto)
        );
        $("#simulador #valor").attr("max", res.linea_credito_max_monto);
      }
      if (parseFloat(res.linea_credito_max_meses) > 0) {
        $("#simulador #cuotas").attr(
          "placeholder",
          "Máximo " + addCommas(res.linea_credito_max_meses)
        );
        $("#simulador #cuotas").attr("max", res.linea_credito_max_meses);
      }
    });
  });

  $("#simulador #cuotas").on("change", function () {
    var value = $(this).val();

    if (parseInt(value) > 1) {
      var maximo = Number(value) / 6;
    } else {
      var maximo = 0;
    }
    console.log(maximo);
    $("#simulador #cuotasext").find("option").remove().end();
    $("#simulador #cuotasext").append('<option value="">Ninguna</option>');

    if (parseInt(maximo) > 1) {
      for (var i = 1; i <= parseInt(maximo); i++) {
        $("#simulador #cuotasext").append(
          '<option value="' + i + '">' + i + "</option>"
        );
      }
    }
  });
  $("#simulador #cuotasext").on("change", function () {
    var value = $(this).val();
    var valuep = $("#simulador #valor").val();
    var max = ((parseInt(valuep) / 100) * 70) / parseInt(value);
    $("#valorex").attr("max", parseInt(max));
  });

  function addCommas(nStr) {
    nStr += "";
    x = nStr.split(".");
    x1 = x[0];
    x2 = x.length > 1 ? "." + x[1] : "";
    var rgx = /(\d+)(\d{3})/;
    while (rgx.test(x1)) {
      x1 = x1.replace(rgx, "$1" + "," + "$2");
    }
    return x1 + x2;
  }
});
function generarsimulacion() {
  if (
    $("#lineacredito").val().length < 1 ||
    $("#valor").val().length < 1 ||
    $("#cuotas").val().length < 1
  ) {
    var texto = "";
    if ($("#lineacredito").val().length < 1) {
      texto = texto + " la linea de crédito es obligatoria";
    }
  } else {
    $("#cajasimulacion").show();
    $.post(
      "/page/simulador/simular",
      $("#simulador").serialize(),
      function (res) {
        $("#cajasimulacion").html(res);
      }
    );
  }
}

(function () {
  $(document).ready(function () {
    $(".botonCategorias").first().addClass("active");

    var contenido = $(".contenidoCategorias .active").attr("data-filter");
    $(".contenidoImagenes").hide(0);
    $(".contenidoImagenes")
      .filter("." + contenido)
      .show();

    $(".botonCategorias").click(function (e) {
      e.preventDefault();
      var filtro = $(this).attr("data-filter");

      $(".contenidoImagenes")
        .not("." + filtro)
        .hide();
      $(".contenidoImagenes")
        .filter("." + filtro)
        .show();
    });

    $(".categoriasHome .contenidoCategorias .container a").click(function () {
      $(this).addClass("active").siblings().removeClass("active");
    });
  });
})();






function login() {
  // Obtener valores de los campos del formulario
  const user = $("#login_form #user").val();
  const password = $("#login_form #password").val();
  const csrf = $("#login_form #csrf").val();

  const autologin = $("#login_form #autologin").val();

  // Limpiar estados de error anteriores
  $("#login_form #user, #login_form #password").parent().removeClass("has-error");
  $("#error_login").removeClass("error-login").html("");

  // Validación básica de campos requeridos
  if (!user || !password) {
    // Si algún campo está vacío, mostrar errores específicos
    if (!user) {
      $("#login_form #user").parent().addClass("has-error");
    }
    if (!password) {
      $("#login_form #password").parent().addClass("has-error");
    }
    $("#error_login").addClass("error-login").html("El Usuario y la Contraseña son Obligatorios.");
    return false;
  }

  // Datos para enviar al servidor
  const loginData = { user, password, csrf, autologin };
  console.log(loginData);
  // Realizar petición POST para login
  $.post("/sistema/login/login", loginData)
    .done(handleLoginResponse)
    .fail(handleLoginError);

  return false; // Prevenir recarga de página
}

function handleLoginResponse(res) {
  // Loguear la respuesta del servidor
  console.log(res);

  if (res.isError) {
    // Mostrar mensaje de error si la validación del servidor falla
    $("#login_form #user, #login_form #password").val("");
    $("#error_login").addClass("error-login").html("El Usuario o Contraseña son incorrectos.");
  } else {
    // Redireccionar basado en la respuesta del servidor
    const { state, intervalo, sesiones, idInicio, user_ultima_act } = res;
    //if (state === 1 && intervalo >= 1) {
    const year = new Date().getFullYear();
    /*if (user_ultima_act =="" || user_ultima_act!=year) {
      window.location = `/page/afiliacion?tipo=act&idSesion=${idInicio}`;
    } else*/
    if (state === 1) {
      
      window.location = "/sistema/panel";
    } else if (state === 2) {
      
      window.location = "/sistema/tributario";
    }
  }
}

function handleLoginError(jqXHR, textStatus, errorThrown) {
  // Manejar errores de la petición como problemas de red
  console.log("Error en la petición: ", textStatus, errorThrown);
  $("#error_login").addClass("error-login").html("Error en el servidor. Intente nuevamente.");
}






function routeUser(res) {
  // Enrutamiento basado en el estado de la sesión
  const { state, intervalo, sesiones, idInicio } = res;
  if (state === 1 && intervalo === 1) {
    window.location = `/page/afiliacion?tipo=act&idSesion=${idInicio}`;
  } else if (state === 1) {
    window.location = "/sistema/panel";
  } else if (state === 2) {
    window.location = "/sistema/tributario";
  }
}






function cerrar() {
  $("#popup").hide(500);
}
function valorar() {
  var valoracion = $("input:radio[name=valoracion]:checked").val();

  $.post(
    "/sistema/perfil/valoracion",
    { valoracion: valoracion },
    function (res) {
      $(".envio").css("display", "block");
      $(".formulario").css("display", "none");
    }
  );
}

/*Afiliaicones*/
function cambio_hipoteca() {
  hipote = $("#hipoteca").val();
  favor = $("#vivienda_afavor");

  if (hipote == "SI") {
    favor.prop("required", true);
  } else if (hipote == "NO") {
    favor.prop("required", false);
  }
}

function validarcorreo() {
  var correo = $("#correo").val();
  var correo2 = $("#correo2").val();

  if (correo != correo2) {
    $(".alert-email").html("<p>Los dos correos personales son distintos</p>");
    $(".alert-email").slideDown();
    return false;
  }

  $(".alert-email").html("");
  $(".alert-email").slideUp();

  return false;
}

/*function validarDocumento() {
    var documento = $("#documento").val();
    var documento2 = $("#documento2").val();

    if (documento == documento2) {
        return true;
    } else {
        alert("Las 2 cédulas no coinciden")
        event.preventDefault();
        return false;
    }
}*/

function puntitos(donde) {
  var caracter = donde.value.charAt(donde.value.length - 1);
  var pat = /[\*,\+,\(,\),\?,\,$,\[,\],\^]/;
  var valor = donde.value;
  var largo = valor.length;
  var crtr = true;

  if (isNaN(caracter) || pat.test(caracter) == true) {
    if (pat.test(caracter) == true) {
      //caracter = '\' + caracter;
    }
    carcter = new RegExp(caracter, "g");
    valor = valor.replace(carcter, "");
    donde.value = valor;
    crtr = false;
  } else {
    var nums = new Array();
    cont = 0;
    for (m = 0; m < largo; m++) {
      if (valor.charAt(m) == "." || valor.charAt(m) == " ") {
        continue;
      } else {
        nums[cont] = valor.charAt(m);
        cont++;
      }
    }
  }

  var cad1 = "",
    cad2 = "",
    tres = 0;
  if (largo > 3 && crtr == true) {
    for (k = nums.length - 1; k >= 0; k--) {
      cad1 = nums[k];
      cad2 = cad1 + cad2;
      tres++;
      if (tres % 3 == 0) {
        if (k != 0) {
          cad2 = "." + cad2;
        }
      }
    }
    donde.value = cad2;
  }
  if (donde.value == "") {
    //donde.value=0;
  }
}

function puntitos2(donde) {
  var caracter = donde.charAt(donde.length - 1);
  var pat = /[\*,\+,\(,\),\?,\,$,\[,\],\^]/;
  var valor = donde;
  var largo = valor.length;
  var crtr = true;

  if (isNaN(caracter) || pat.test(caracter) == true) {
    if (pat.test(caracter) == true) {
      //caracter = '\' + caracter;
    }
    carcter = new RegExp(caracter, "g");
    valor = valor.replace(carcter, "");
    donde = valor;
    crtr = false;
  } else {
    var nums = new Array();
    cont = 0;
    for (m = 0; m < largo; m++) {
      if (valor.charAt(m) == "." || valor.charAt(m) == " ") {
        continue;
      } else {
        nums[cont] = valor.charAt(m);
        cont++;
      }
    }
  }

  var cad1 = "",
    cad2 = "",
    tres = 0;
  if (largo > 3 && crtr == true) {
    for (k = nums.length - 1; k >= 0; k--) {
      cad1 = nums[k];
      cad2 = cad1 + cad2;
      tres++;
      if (tres % 3 == 0) {
        if (k != 0) {
          cad2 = "." + cad2;
        }
      }
    }
    donde = cad2;
  }
  if (donde == "") {
    //donde.value=0;
  }
}

/*function valcorreo(){
var correo=$("#correo").val();
const excep1=/gmail/i;
const excep2=/gmail-group/i;
console.log(correo);
if(correo.match(excep1) || correo.match(excep2)){
    $("#errorcorreo").text("");
    $("#error-correo-gmail").addClass("d-none");
    $("#error-correo-gmail div").text("");
    return false;
}else{
    $("#error-correo-gmail").removeClass("d-none");
    $("#errorcorreo").text("El correo electronico personal debe tener el dominio @gmail o @gmail-group");
    $("#error-correo-gmail div").text("El correo electronico personal debe tener el dominio @gmail o @gmail-group");
    return true;
}

}*/

function devolucionB() {
  var total = 0;
  $("input[name='beneficiario[devolucion_beneficiario][]']").each(function () {
    total = total + Number($(this).val());
  });
  if (total != 100) {
    $(".error-porcentaje").removeClass("d-none");

    return true;
  } else {
    $(".error-porcentaje").addClass("d-none");
    return false;
  }
}

function cambiar_datos() {
  var departamento = $("#af_dep_nacimiento").val();
  //console.log(departamento);
  $.post(
    "/page/afiliacion/buscarCiudad",
    {
      departamento: departamento,
    },
    function (res) {
      // $("#af_lugar_nacimiento").html(res.tasaInteres+" %");
      // $("#af_lugar_nacimiento").val(res.tasaInteres);
      arrayCiudades(res);
    }
  );
}

function arrayCiudades(res) {
  $("#af_lugar_nacimiento")
    .empty()
    .append('<option selected="selected" value="">Seleccione...</option>');

  for (let index = 0; index <= res.length - 1; index++) {
    if (typeof res !== "undefined") {
      if (res[index]["Municipio"] != "") {
        $("#af_lugar_nacimiento").append(
          $("<option>", {
            value: res[index]["CityId"],
            text: res[index]["Municipio"],
          })
        );
      }
    }
  }
}

function cambiar_datos2() {
  var departamento = $("#af_departamento").val();
  console.log(departamento);
  $.post(
    "/page/afiliacion/buscarCiudad",
    {
      departamento: departamento,
    },
    function (res) {
      //   $("#tasa-interes").html(res.tasaInteres+" %");
      //   $("#tasa").val(res.tasaInteres);
      arrayCiudades2(res);
    }
  );
}

function arrayCiudades2(res) {
  $("#af_lugar_domicilio")
    .empty()
    .append('<option selected="selected" value="">Seleccione...</option>');

  for (let index = 0; index <= res.length - 1; index++) {
    if (typeof res !== "undefined") {
      if (res[index]["Municipio"] != "") {
        $("#af_lugar_domicilio").append(
          $("<option>", {
            value: res[index]["CityId"],
            text: res[index]["Municipio"],
          })
        );
      }
    }
  }
}

function valerrores() {
  var documento = $("#af_num_documento").val();
  var tipo_solicitud = $("#af_tipo_solicitud").val();
  var bool = false;
  //console.log(documento);
  $.post(
    "/page/afiliacion/validarUsuario",
    {
      documento: documento,
      tipo_solicitud: tipo_solicitud,
    },
    function (res) {
      // console.log(res)

      // if (tipo_solicitud == "Afiliacion") {
      if (parseInt(res.solicitud) > 0 && tipo_solicitud === "Afiliacion") {
        $(".errorusuario").removeClass("d-none");
        bool = true;
      } else {
        $(".errorusuario").addClass("d-none");
        bool = false;
      }
      // }
      /*}else{
            $(".errorusuario").addClass("d-none");
            $(".message-user").html("identificacion no disponible");
                bool= false;
        }*/
      /*     console.log("val correo:" + valcorreo());
            //console.log("prueba ");
            // console.log("prueba "+bool);
            console.log("devulucion" + devolucionB());
            if (valcorreo() == true || bool == true || devolucionB() == true) {
                $("#boton-firma").prop("disabled", true);
                console.log("entro verdadero");
            } else if (valcorreo() == false && bool == false && devolucionB() == false) {
                console.log("entro falso");
                $("#boton-firma").prop("disabled", false);
            } */
    }
  );
}
function invalidInput(x) {
  let value = x.id;
  console.log(value);
  //$("label[for='"+value+"']").css("color","#dc3545");
}

$(function () {
  $(".doc-item-theme").on("click", function () {
    let id = $(this).attr("data-id");
    $("#" + id).slideToggle();
  });
});

function validarFechaDescuento() {
  let fechaDescuento = document.getElementById("af_desc_fecha");
  let ultimoDia = document.getElementById("lastDay");

  let partes = fechaDescuento.value.split("-");

  let year = +partes[0]; // "2023"
  let month = +partes[1]; // "07"
  // Utilizar el día 30 como fecha por defecto
  let day = 30;

  // Verificar si es febrero y si el día 30 es válido
  if (month === 02) {
    const lastDay = new Date(year, month, 0).getDate();
    if (lastDay < 30) {
      day = lastDay;
    }
  }

  // Crear la fecha en formato YYYY-MM-DD
  const date = `${year}-${month.toString().padStart(2, "0")}-${day
    .toString()
    .padStart(2, "0")}`;

  fechaDescuento.type = "date";
  fechaDescuento.min = date;

  fechaDescuento.value = date;
  ultimoDia.innerText = day;
}

function changeInputType() {
  // Obtener el elemento input existente
  let input = document.getElementById("af_desc_fecha");

  input.type = "month";
}

function calcularDescuento2() {
  let salarioPromedio = document.getElementById("af_salario_basico");
  let descuentoMensual = document.getElementById("af_desc_mensual");

  // Utilizando replace() con una expresión regular para eliminar los puntos
  let cadenaSinPuntos = salarioPromedio.value.replace(/\./g, "");

  descuentoMensual.value = (+cadenaSinPuntos * 5) / 100;

  return puntitos(descuentoMensual);
}

function calcularDescuento() {

  let salarioPromedioInput = document.getElementById("af_salario_basico");
  let descuentoMensualInput = document.getElementById("af_desc_mensual");

  // Remover los puntos y convertir a número
  let salarioSinPuntos = +salarioPromedioInput.value.replace(/\./g, "");

  // Validación básica del salario
  if (isNaN(salarioSinPuntos) || salarioSinPuntos <= 0) {
    alert("Por favor ingresa un salario válido.");
    return;  // Salir de la función si el salario no es válido
  }

  // Calcular el descuento del 5%
  let descuentoCalculado = (salarioSinPuntos * 5) / 100;

  // Aplicar la función para agregar puntos y actualizar el valor del descuento mensual
  descuentoMensualInput.value = puntitosCol(descuentoCalculado);

  // Podrías necesitar devolver el valor o realizar otra acción aquí, según el diseño de tu aplicación
}




function puntitosCol(valor) {
  // Redondear hacia arriba al siguiente múltiplo de 1000
  let redondeado = Math.ceil(valor / 1000) * 1000;

  // Formatear el número para tener puntos como separadores de miles
  return new Intl.NumberFormat('es-CO', {
    style: 'decimal',
    minimumFractionDigits: 0,
    maximumFractionDigits: 0
  }).format(redondeado);
}

document.addEventListener('DOMContentLoaded', function() {
let timeout = null; // Variable para almacenar el temporizador

function validarSalario() {
    const salarioMinimo = +document.getElementById('salariominimo').value;
    let salarioBasico = +document.getElementById('af_salario_basico').value.replace(/\./g, '');

    if (salarioBasico < salarioMinimo) {
        alert(`El salario básico debe ser al menos ${agregarPuntos(salarioMinimo)}.`);
        document.getElementById('af_salario_basico').value = agregarPuntos(document.getElementById('salariominimo').value)
        calcularDescuentoAutorizacion()
    }
}

document.getElementById('af_salario_basico').addEventListener('input', function (event) {
    clearTimeout(timeout);
    console.log("prueba")
    const rawValue = event.target.value.replace(/\./g, "");
    event.target.value = agregarPuntos(rawValue); // Actualizar con formato
    timeout = setTimeout(validarSalario, 2000);
});
});

function redondearYFormatear(elemento) {
  let valorSinPuntos = +elemento.value.replace(/\./g, "");
  let valorRedondeado = Math.ceil(valorSinPuntos / 1000) * 1000;
  elemento.value = new Intl.NumberFormat('es-CO', {
    style: 'decimal',
    minimumFractionDigits: 0,
    maximumFractionDigits: 0
  }).format(valorRedondeado);
}

function calcularDescuentoAutorizacion() {
  let salarioPromedio = document.getElementById("af_salario_basico");
  let descuentoMensual = document.getElementById("af_desc_mensual");
  const tooltip = document.getElementById("tooltip");

  // Validar y preparar datos
  let salarioSinPuntos = +salarioPromedio.value.replace(/\./g, "");
  if (isNaN(salarioSinPuntos) || salarioSinPuntos <= 0) {
    tooltip.textContent = "Ingresa un salario válido";
    tooltip.style.display = "block";
    return;
  }

  // Calcular descuentos mínimo y máximo
  let minDescuento = Math.ceil(salarioSinPuntos * 0.05);
  let maxDescuento = Math.ceil(salarioSinPuntos * 0.10);

  // Convertir y ajustar el valor de descuento
  redondearYFormatear(descuentoMensual);
  let descuentoSinPuntos = +descuentoMensual.value.replace(/\D/g, ""); // Eliminar no dígitos

  tooltip.style.display = "block";

  if (descuentoSinPuntos < minDescuento) {
    descuentoMensual.value = minDescuento;
    tooltip.textContent = `El valor mínimo de aportes es ${puntitosCol(minDescuento)}`;
  } else if (descuentoSinPuntos > maxDescuento) {
    descuentoMensual.value = maxDescuento;
    tooltip.textContent = `El valor máximo de aportes es ${puntitosCol(maxDescuento)}`;
  } else {
    tooltip.textContent = "";
    tooltip.style.display = "none";
  }

  // Reajustar formato después de comparar
  redondearYFormatear(descuentoMensual);
  ocultarTooltip();
}
// Función para agregar puntos cada tres números
function agregarPuntos(numero) {
  const numeroString = numero.toString(); // Convertir el número a una cadena
  let resultado = "";

  // Recorrer la cadena de números de atrás hacia adelante
  for (let i = numeroString.length - 1; i >= 0; i--) {
    const digito = numeroString[i];
    resultado = digito + resultado; // Agregar el dígito al inicio del resultado

    // Agregar un punto después de cada tercer dígito (excepto para el primer dígito)
    if ((numeroString.length - i) % 3 === 0 && i !== 0) {
      resultado = "." + resultado;
    }
  }

  return resultado;
}
function ocultarTooltip(){
  setTimeout(() => {
    tooltip.style.display = "none";
  }, 3000);
}



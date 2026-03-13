$(document).ready(function () {
  tinyMCE.init({
    mode: "specific_textareas",
    editor_selector: "tinyeditor",
    theme: "modern",
    color_picker_callback: function (callback, value) {
      callback("#FF0000");
    },
    block_formats: "Parrafo=p;Titulo 1=h2;Titulo 2=h3;Titulo 3=h4;Titulo 4=h5",
    language_url: "/scripts/tinymce/langs/es.js",
    language: "es",
    plugins:
      "contextmenu,textcolor,colorpicker,link ,responsivefilemanager, table ,visualblocks,code,paste,image, charmap, print, preview, anchor,advlist,media, table, contextmenu, paste, lists, lineheight ",
    external_filemanager_path: "/scripts/tinymce/plugins/filemanager/",
    filemanager_title: "Responsive Filemanager",
    external_plugins: {
      filemanager: "/scripts/tinymce/plugins/filemanager/plugin.min.js",
      responsivefilemanager:
        "/scripts/tinymce/plugins/responsivefilemanager/plugin.min.js",
    },
    theme_modern_toolbar_location: "bottom",
    paste_auto_cleanup_on_paste: true,

    fontsize_formats:
      "12px 14px 16px 18px 20px 22px 24px 26px 28px 30px 32px 36px 38px 40px 45px 50px 55px 60px 65px 70px 75px",
    toolbar:
      "mybutton,|,formatselect,|,fontsizeselect,forecolor,|,bold,italic,underline,|,alignleft, aligncenter, alignright, alignjustify,bullist,numlist,lineheightselect,|,link,unlink,image,media,responsivefilemanager,|,removeformat,code",
    lineheight_formats:
      "5px 6px 7px 8px 9px 10px 11px 12px 14px 16px 18px 20px 22px 24px 26px 30px 36px 40px 45px 50px 55px 60px",
    menubar: false,
    resize: true,
    textcolor_map: [
      "000000",
      "Black",
      "FFF",
      "white",
      "DCDCDC",
      "GAINSBORO",
      "D3D3D3",
      "LIGHTGRAY",
      "C0C0C0",
      "Silver",
      "A9A9A9",
      "DARKGRAY",
      "808080",
      "GRAY",
      "696969",
      "DIMGRAY",
      "778899",
      "LIGHTSLATEGRAY",
      "708090",
      "LIGHTSlategray",
      "1C542A",
      "VERDE OSCURO",
      "43A135",
      "VERDE CLARO",
      "F6F6F6",
      "GRIS CLARO",
      "807f7f",
      "GRIS TEXTOS",
      "F6F6F6",
      "OSCURO FOOTER",
      "111111",
      "GRIS FOOTER",
    ],
    browser_spellcheck: true,
    statusbar: true,
    relative_urls: false,
    image_title: true,
    image_advtab: true,
    style_formats: [
      {
        title: "Image Left",
        selector: "img",
        styles: {
          float: "left",
          margin: "0 10px 0 10px",
        },
      },
      {
        title: "Image Right",
        selector: "img",
        styles: {
          float: "right",
          margin: "0 10px 0 10px",
        },
      },
    ],
    setup: function (editor) {
      editor.on("init", function (e) {
        editor.getDoc().body.style.fontSize = "16px";
      });
      editor.addButton("mybutton", {
        type: "listbox",
        text: "Tema Claro",
        icon: false,
        onselect: function (e) {
          editor.getWin().document.body.style.backgroundColor = this.value();
        },
        values: [
          { text: "Tema Claro", value: "#FFFFFF" },
          { text: "Tema Oscuro", value: "#333333" },
        ],
      });
    },
  });

  $("input[name=font-radio]").click(function () {
    $("#contenido_fuente").val($(this).val());
  });

  $(".file-image").fileinput({
    maxFileSize: 20048,
    previewFileType: "image",
    allowedFileExtensions: ["jpg", "jpeg", "gif", "png", "ico"],
    browseClass: "btn  btn-verde",
    showUpload: false,
    showRemove: false,
    browseIcon: '<i class="fas fa-image"></i> ',
    browseLabel: "Imagen",
    language: "es",
    dropZoneEnabled: false,
  });

  $(".file-document").fileinput({
    maxFileSize: 20480,
    previewFileType: "image",
    browseLabel: "Archivo",
    browseClass: "btn  btn-cafe",
    allowedFileExtensions: ["pdf", "xlsx", "xls", "doc", "docx", "ico"],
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
  $('[data-toggle="tooltip"]').tooltip();
  $(".up_table,.down_table").click(function () {
    var row = $(this).parents("tr:first");
    var value = row.find("input").val();
    var content1 = row.find("input").attr("id");
    var content2 = 0;
    if ($(this).is(".up_table")) {
      if (row.prev().find("input").val() > 0) {
        row.find("input").val(row.prev().find("input").val());
        row.prev().find("input").val(value);
        content2 = row.prev().find("input").attr("id");
        row.insertBefore(row.prev());
      }
    } else {
      if (row.next().find("input").val() > 0) {
        row.find("input").val(row.next().find("input").val());
        row.next().find("input").val(value);
        content2 = row.next().find("input").attr("id");
        row.insertAfter(row.next());
      }
    }
    var route = $("#order-route").val();
    var csrf = $("#csrf").val();
    if (route != "") {
      $.post(route, { csrf: csrf, id1: content1, id2: content2 });
    }
  });

  $(".selectpagination").change(function () {
    var route = $("#page-route").val();
    var pages = $(this).val();
    $.post(route, { pages: pages }, function () {
      location.reload();
    });
  });

  $(".changetheme").on("change", function () {
    var color = "#FFFFFF";

    var contenedor = $(this).attr("data-campo-tiny");
    if ($(this).val() == 1) {
      color = "#333333";
    }
    var editor = window.tinyMCE.get(contenedor);
    editor.getWin().document.body.style.backgroundColor = color;
  });
  $(".switch-form").bootstrapSwitch({
    onText: "Si",
    offText: "No",
  });

  $("#contenido_tipo").on("change", function () {
    var value = $(this).val();
    if (parseInt(value) == 1 || parseInt(value) == 8) {
      //Si es un banner
      $(".no-seccion").hide();
      $(".no-banner").hide();
      $(".no-contenido").hide();
      $(".si-banner").show();
    } else if (parseInt(value) == 2) {
      //Si es un Contenedor
      $(".no-seccion").hide();
      $(".no-banner").hide();
      $(".no-contenido").hide();
      $(".si-seccion").show();
      $(".no-contenido2").show();

    } else if (parseInt(value) == 3) {
      //Si es un contenido simple
      $(".no-seccion").hide();
      $(".no-banner").hide();
      $(".no-contenido").hide();
      $(".si-contenido").show();
    } else if (parseInt(value) == 5) {
      //Si es un contenido de Contenedor
      $(".no-acordion").hide();
      $(".no-carrousel").hide();
      $(".no-contenido2").hide();
      $(".si-contenido2").show();
      $(".si-contenido").show();
      $(".no-colum").show();
    } else if (parseInt(value) == 6) {
      //Si es un contenido de Contenedor
      $(".no-contenido2").hide();
      $(".no-acordion").show();
      $(".no-carrousel").hide();
      $(".si-carrousel").show();
    } else if (parseInt(value) == 7) {
      //Si es un banner
      $(".no-acordion").hide();
      $(".no-contenido2").hide();
      $(".no-acordion").hide();
      $(".no-carrousel").hide();
      $(".si-acordion").show();
    }
  });
  $(".colorpicker")
    .colorpicker({
      onChange: function (e) {
        console.log("entro");
      },
    })
    .on("colorpickerChange colorpickerCreate", function (e) {
      console.log("entro");
      // console.log( e.colorpicker.picker.parents('.input-group'));
      //e.colorpicker.picker.parents('.input-group').find('input').css('background-color', e.value);
    })
    .on("create", function (e) {
      var val = $(this).val();
      $(this).css({ backgroundColor: $(this).val() });
    })
    .on("change", function (e) {
      var val = $(this).val();
      $(this).css({ backgroundColor: $(this).val() });
    });
});

function eliminarImagen(campo, ruta) {
  var csrf = $("#csrf").val();
  var csrf_section = $("#csrf_section").val();
  var id = $("#id").val();
  if (confirm("¿Esta seguro de borrar esta imagen?") == true) {
    $.post(
      ruta,
      { id: id, csrf: csrf, csrf_section: csrf_section, campo: campo },
      function (data) {
        if (parseInt(data.elimino) == 1) {
          $("#imagen_" + campo).hide();
        }
      }
    );
  }
  return false;
}
function eliminararchivo(campo, ruta) {
  var csrf = $("#csrf").val();
  var csrf_section = $("#csrf_section").val();
  var id = $("#id").val();
  if (confirm("¿Esta seguro de borrar este Archivo?") == true) {
    $.post(
      ruta,
      { id: id, csrf: csrf, csrf_section: csrf_section, campo: campo },
      function (data) {
        if (parseInt(data.elimino) == 1) {
          $("#archivo_" + campo).hide();
        }
      }
    );
  }
  return false;
}

$(document).ready(function () {
  $("#uploadArchive").on("submit", function (e) {
    e.preventDefault();
    let dataForm = new FormData(this);
    $("#showInfo").html(
      'Analizando archivo <img src="/skins/page/images/loading.gif" class="ml-3" style="width: 30px;">'
    );
    $.ajax({
      url: "/administracion/archivos/uploadexcel",
      type: "post",
      dataType: "json",
      data: dataForm,
      cache: false,
      contentType: false,
      processData: false,
      success: function (res) {
        uploadCertificates(res.file, "", "");
      },
    });
  });
  $(".btn-modal").on("click", function (e) {
    e.preventDefault();
    $("#modalCarga").modal("show");
  });
});

function uploadCertificates(file, state, loop) {
  $.ajax({
    url: "/administracion/archivos/carga",
    type: "post",
    dataType: "json",
    data: {
      file: file,
      loop: loop,
    },
    success: function (res) {
      console.log(res);
      if (res.state == true) {
        $("#showInfo").html(`${loop} registros cargados`);
        uploadCertificates(res.file, res.state, res.loop);
      } else {
        $("#modalCarga").modal("hide");
        Swal.fire({
          icon: "success",
          title: "Cargado correctamente",
        }).then(() => {
          location.reload();
        });
      }
    },
  });
}

$(document).ready(function () {
  $("#uploadArchiveAhorros").on("submit", function (e) {
    e.preventDefault();
    let dataForm = new FormData(this);
    $("#showInfoAhorros").html(
      'Analizando archivo <img src="/skins/page/images/loading.gif" class="ml-3" style="width: 30px;">'
    );
    $.ajax({
      url: "/administracion/archivos/uploadexcelahorros",
      type: "post",
      dataType: "json",
      data: dataForm,
      cache: false,
      contentType: false,
      processData: false,
      success: function (res) {
        uploadAhorros(res.file, "", "");
      },
    });
  });
  $(".btn-modalahorros").on("click", function (e) {
    e.preventDefault();
    $("#modalCargaAhorros").modal("show");
  });
});

function uploadAhorros(file, state, loop) {
  $.ajax({
    url: "/administracion/archivos/cargaahorros",
    type: "post",
    dataType: "json",
    data: {
      file: file,
      loop: loop,
    },
    success: function (res) {
      console.log(res);
      if (res.state == true) {
        $("#showInfoAhorros").html(`${loop} registros cargados`);
        uploadAhorros(res.file, res.state, res.loop);
      } else {
        $("#modalCargaAhorros").modal("hide");
        Swal.fire({
          icon: "success",
          title: "Cargado correctamente",
        }).then(() => {
          location.reload();
        });
      }
    },
  });
}

$(document).ready(function () {
  $("#uploadArchiveAportes").on("submit", function (e) {
    e.preventDefault();
    let dataForm = new FormData(this);
    $("#showInfoAhorros").html(
      'Analizando archivo <img src="/skins/page/images/loading.gif" class="ml-3" style="width: 30px;">'
    );
    $.ajax({
      url: "/administracion/archivos/uploadexcelaportes",
      type: "post",
      dataType: "json",
      data: dataForm,
      cache: false,
      contentType: false,
      processData: false,
      success: function (res) {
        uploadAportes(res.file, "", "");
      },
    });
  });
  $(".btn-modalaportes").on("click", function (e) {
    e.preventDefault();
    $("#modalCargaAportes").modal("show");
  });
});

function uploadAportes(file, state, loop) {
  $.ajax({
    url: "/administracion/archivos/cargaaportes",
    type: "post",
    dataType: "json",
    data: {
      file: file,
      loop: loop,
    },
    success: function (res) {
      console.log(res);
      if (res.state == true) {
        $("#showInfoAportes").html(`${loop} registros cargados`);
        uploadAportes(res.file, res.state, res.loop);
      } else {
        $("#modalCargaAportes").modal("hide");
        Swal.fire({
          icon: "success",
          title: "Cargado correctamente",
        }).then(() => {
          location.reload();
        });
      }
    },
  });
}

$(document).ready(function () {
  $("#uploadArchiveCartera").on("submit", function (e) {
    e.preventDefault();
    let dataForm = new FormData(this);
    $("#showInfoCartera").html(
      'Analizando archivo <img src="/skins/page/images/loading.gif" class="ml-3" style="width: 30px;">'
    );
    $.ajax({
      url: "/administracion/archivos/uploadexcelcartera",
      type: "post",
      dataType: "json",
      data: dataForm,
      cache: false,
      contentType: false,
      processData: false,
      success: function (res) {
        uploadCartera(res.file, "", "");
      },
    });
  });
  $(".btn-modalcartera").on("click", function (e) {
    e.preventDefault();
    $("#modalCargaCartera").modal("show");
  });
});

function uploadCartera(file, state, loop) {
  $.ajax({
    url: "/administracion/archivos/cargacartera",
    type: "post",
    dataType: "json",
    data: {
      file: file,
      loop: loop,
    },
    success: function (res) {
      console.log(res);
      if (res.state == true) {
        $("#showInfoCartera").html(`${loop} registros cargados`);
        uploadCartera(res.file, res.state, res.loop);
      } else {
        $("#modalCargaCartera").modal("hide");
        Swal.fire({
          icon: "success",
          title: "Cargado correctamente",
        }).then(() => {
          location.reload();
        });
      }
    },
  });
}

$(document).ready(function () {
  $("#uploadArchiveServicios").on("submit", function (e) {
    e.preventDefault();
    let dataForm = new FormData(this);
    $("#showInfoServicios").html(
      'Analizando archivo <img src="/skins/page/images/loading.gif" class="ml-3" style="width: 30px;">'
    );
    $.ajax({
      url: "/administracion/archivos/uploadexcelservicios",
      type: "post",
      dataType: "json",
      data: dataForm,
      cache: false,
      contentType: false,
      processData: false,
      success: function (res) {
        uploadServicios(res.file, "", "");
      },
    });
  });
  $(".btn-modalservicios").on("click", function (e) {
    e.preventDefault();
    $("#modalCargaServicios").modal("show");
  });
});

function uploadServicios(file, state, loop) {
  $.ajax({
    url: "/administracion/archivos/cargaservicios",
    type: "post",
    dataType: "json",
    data: {
      file: file,
      loop: loop,
    },
    success: function (res) {
      if (res.state == true) {
        $("#showInfoServicios").html(`${loop} registros cargados`);
        uploadServicios(res.file, res.state, res.loop);
      } else {
        $("#modalCargaServicios").modal("hide");
        Swal.fire({
          icon: "success",
          title: "Cargado correctamente",
        }).then(() => {
          location.reload();
        });
      }
    },
  });
}

$(document).ready(function () {
  $("#uploadArchiveAhorrosMesa").on("submit", function (e) {
    e.preventDefault();
    let dataForm = new FormData(this);
    $("#showInfoAhorrosMesa").html(
      'Analizando archivo <img src="/skins/page/images/loading.gif" class="ml-3" style="width: 30px;">'
    );
    console.log("res");
    $.ajax({
      url: "/administracion/archivosmesa/uploadexcelahorrosmesa",
      type: "post",
      dataType: "json",
      data: dataForm,
      cache: false,
      contentType: false,
      processData: false,
      success: function (res) {
        //console.log(res);
        uploadAhorrosMesa(res.file, "", "");
      },
    });
  });
  $(".btn-modalahorrosmesa").on("click", function (e) {
    e.preventDefault();
    $("#modalCargaAhorrosMesa").modal("show");
  });
});

function uploadAhorrosMesa(file, state, loop) {
  $.ajax({
    url: "/administracion/archivosmesa/cargaahorrosmesa",
    type: "post",
    dataType: "json",
    data: {
      file: file,
      loop: loop,
    },
    success: function (res) {
      console.log(res);
      if (res.state == true) {
        $("#showInfoAhorrosMesa").html(`${loop} registros cargados`);
        uploadAhorrosMesa(res.file, res.state, res.loop);
      } else {
        $("#modalCargaAhorrosMesa").modal("hide");
        Swal.fire({
          icon: "success",
          title: "Cargado correctamente",
        }).then(() => {
          location.reload();
        });
      }
    },
  });
}

$(document).ready(function () {
  $("#uploadArchiveAportesMesa").on("submit", function (e) {
    e.preventDefault();
    let dataForm = new FormData(this);
    $("#showInfoAportesMesa").html(
      'Analizando archivo <img src="/skins/page/images/loading.gif" class="ml-3" style="width: 30px;">'
    );

    $.ajax({
      url: "/administracion/archivosmesa/uploadexcelaportesmesa",
      type: "post",
      dataType: "json",
      data: dataForm,
      cache: false,
      contentType: false,
      processData: false,
      success: function (res) {
        console.log(res);
        uploadAportesMesa(res.file, "", "");
      },
    });
  });
  $(".btn-modalaportesmesa").on("click", function (e) {
    e.preventDefault();
    $("#modalCargaAportesMesa").modal("show");
  });
});

function uploadAportesMesa(file, state, loop) {
  $.ajax({
    url: "/administracion/archivosmesa/cargaaportesmesa",
    type: "post",
    dataType: "json",
    data: {
      file: file,
      loop: loop,
    },
    success: function (res) {
      console.log(res);
      if (res.state == true) {
        $("#showInfoAportesMesa").html(`${loop} registros cargados`);
        uploadAportesMesa(res.file, res.state, res.loop);
      } else {
        $("#modalCargaAportesMesa").modal("hide");
        Swal.fire({
          icon: "success",
          title: "Cargado correctamente",
        }).then(() => {
          location.reload();
        });
      }
    },
  });
}

$(document).ready(function () {
  $("#uploadArchiveCarteraMesa").on("submit", function (e) {
    e.preventDefault();
    let dataForm = new FormData(this);
    $("#showInfoCarteraMesa").html(
      'Analizando archivo <img src="/skins/page/images/loading.gif" class="ml-3" style="width: 30px;">'
    );
    $.ajax({
      url: "/administracion/archivosmesa/uploadexcelcarteramesa",
      type: "post",
      dataType: "json",
      data: dataForm,
      cache: false,
      contentType: false,
      processData: false,
      success: function (res) {
        uploadCarteraMesa(res.file, "", "");
      },
    });
  });
  $(".btn-modalcarteramesa").on("click", function (e) {
    e.preventDefault();
    $("#modalCargaCarteraMesa").modal("show");
  });
});

function uploadCarteraMesa(file, state, loop) {
  $.ajax({
    url: "/administracion/archivosmesa/cargacarteramesa",
    type: "post",
    dataType: "json",
    data: {
      file: file,
      loop: loop,
    },
    success: function (res) {
      console.log(res);
      if (res.state == true) {
        $("#showInfoCarteraMesa").html(`${loop} registros cargados`);
        uploadCarteraMesa(res.file, res.state, res.loop);
      } else {
        $("#modalCargaCarteraMesa").modal("hide");
        Swal.fire({
          icon: "success",
          title: "Cargado correctamente",
        }).then(() => {
          location.reload();
        });
      }
    },
  });
}

$(document).ready(function () {
  $("#uploadArchiveServiciosMesa").on("submit", function (e) {
    e.preventDefault();
    let dataForm = new FormData(this);
    $("#showInfoServiciosMesa").html(
      'Analizando archivo <img src="/skins/page/images/loading.gif" class="ml-3" style="width: 30px;">'
    );
    $.ajax({
      url: "/administracion/archivosmesa/uploadexcelserviciosmesa",
      type: "post",
      dataType: "json",
      data: dataForm,
      cache: false,
      contentType: false,
      processData: false,
      success: function (res) {
        uploadServiciosMesa(res.file, "", "");
      },
    });
  });
  $(".btn-modalserviciosmesa").on("click", function (e) {
    e.preventDefault();
    $("#modalCargaServiciosMesa").modal("show");
  });
});

function uploadServiciosMesa(file, state, loop) {
  $.ajax({
    url: "/administracion/archivosmesa/cargaserviciosmesa",
    type: "post",
    dataType: "json",
    data: {
      file: file,
      loop: loop,
    },
    success: function (res) {
      console.log(res);
      if (res.state == true) {
        $("#showInfoServiciosMesa").html(`${loop} registros cargados`);
        uploadServiciosMesa(res.file, res.state, res.loop);
      } else {
        $("#modalCargaServiciosMesa").modal("hide");
        Swal.fire({
          icon: "success",
          title: "Cargado correctamente",
        }).then(() => {
          location.reload();
        });
      }
    },
  });
}

document.addEventListener("DOMContentLoaded", function () {
  mesEstadoPenultimo = document.getElementById("info_pagina_mespenultimo");

  // Agregar un comentario explicativo sobre el propósito de este evento
  mesEstadoPenultimo
    ? mesEstadoPenultimo.addEventListener("change", async function () {
        console.log(mesEstadoPenultimo.value);
        if (mesEstadoPenultimo.value != "") {
          fetch(
            "/administracion/archivosmesa/updatemes/?mes=" +
              mesEstadoPenultimo.value,
            {
              method: "post",
              headers: {
                Accept: "application/json",
                "Content-Type": "application/json",
              },

              //make sure to serialize your JSON body
              body: JSON.stringify({
                mes: mesEstadoPenultimo.value,
              }),
            }
          ).then((response) => {
            // console.log(response);
            //do something awesome that makes the world a better place
          });
        }
      })
    : "";
});

document.addEventListener("DOMContentLoaded", function () {
  mes = document.getElementById("info_pagina_mes");
  // Agregar un comentario explicativo sobre el propósito de este evento
  mes
    ? mes.addEventListener("change", async function () {
        console.log(mes.value);
        if (mes.value != "") {
          fetch("/administracion/archivos/updatemes/?mes=" + mes.value, {
            method: "post",
            headers: {
              Accept: "application/json",
              "Content-Type": "application/json",
            },

            //make sure to serialize your JSON body
            body: JSON.stringify({
              mes: mes.value,
            }),
          }).then((response) => {
            //console.log(response);
            //do something awesome that makes the world a better place
          });
        }
      })
    : "";
});
// Actualizar el label con el nombre del archivo seleccionado para todos los inputs de archivo
document.addEventListener("DOMContentLoaded", function () {
  const fileInputs = document.querySelectorAll(
    'input[type="file"].custom-file-input'
  );

  fileInputs.forEach(function (input) {
    input.addEventListener("change", function (e) {
      const fileName = e.target.files[0]
        ? e.target.files[0].name
        : "Elegir archivo";
      const label = e.target.nextElementSibling;
      if (label && label.classList.contains("custom-file-label")) {
        label.textContent = fileName;
      }
    });
  });
});

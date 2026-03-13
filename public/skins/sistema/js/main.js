
$(document).ready(function() {
	$("#contenido_panel").css("min-height",($(window).height() - 80 ));
	$(".file-image").fileinput({
   		maxFileSize: 2048,
       	previewFileType: "image",
        allowedFileExtensions: ["jpg", "jpeg", "gif", "png"],
        previewClass: "bg-warning",
        showUpload: false,
        showRemove: false,
        browseIcon: "<i class=\"glyphicon glyphicon-picture\"></i> ",
        language:"es"
    });
    $("#simulador #lineacredito").on("change",function(){
		var id = $(this).val();
		$.post("/page/simulador/datalinea",{'id':id},function(res){
			$("#simulador #tasa-anual").html(res.linea_credito_efectivo_anual+"%");
			$("#simulador #descripcion-simulador").html(res.linea_credito_descripcion);
			$("#simulador #notas-simulador").html(res.linea_credito_notas);
			$('#simulador #tipocredito').find('option').remove().end();
			if(parseFloat(res.linea_credito_fijo) == 1){
				$("#simulador #tipocredito").append('<option value="1">Cuota Fija</option>');
			}
			if(parseFloat(res.linea_credito_variable) == 1){
				$("#simulador #tipocredito").append('<option value="2">Cuota Variable</option>');
			}
			if(parseFloat(res.linea_credito_max_monto) > 0){
				$("#simulador #valor").attr("placeholder","Maximo "+addCommas(res.linea_credito_max_monto));
				$("#simulador #valor").attr("max",res.linea_credito_max_monto);
			}
			if(parseFloat(res.linea_credito_max_meses) > 0){
				$("#simulador #cuotas").attr("placeholder","Maximo "+addCommas(res.linea_credito_max_meses));
				$("#simulador #cuotas").attr("max",res.linea_credito_max_meses);
			}
		});
	});
	$("#simulador #cuotas").on("change",function() {
		var value =  $(this).val();
		if(parseInt(value)>1){
			var maximo = Number(value)/6;
		} else {
			var maximo = 0;
		}
		$('#simulador #cuotasext').find('option').remove().end();
		$("#simulador #cuotasext").append('<option value="">Ninguna</option>');

		if (parseInt(maximo)>1) {
			for (var i = 1 ; i <= parseInt(maximo); i++) {
				$("#simulador #cuotasext").append('<option value="'+i+'">'+i+'</option>');
			}
		}
	});
	$("#simulador #cuotasext").on("change",function() {
		var value =  $(this).val();
		var valuep = $("#simulador #valor").val();
		var max = ((parseInt(valuep)/100)*70)/parseInt(value);
		$("#valorex").attr("max",parseInt(max));
	});
	function addCommas(nStr)
	{
		nStr += '';
		x = nStr.split('.');
		x1 = x[0];
		x2 = x.length > 1 ? '.' + x[1] : '';
		var rgx = /(\d+)(\d{3})/;
		while (rgx.test(x1)) {
			x1 = x1.replace(rgx, '$1' + ',' + '$2');
		}
		return x1 + x2;
	}
	function generarsimulacion(){
		if($("#lineacredito").val().length < 1 || $("#valor").val().length < 1 || $("#cuotas").val().length < 1 ){
			var texto = "";
			if($("#lineacredito").val().length < 1){
				texto = texto+" la linea de crédito es obligatoria";
			}
		} else {
			$("#cajasimulacion").show();
			$.post("/page/simulador/simular",$("#simulador").serialize(),function(res){
				$("#cajasimulacion").html(res);
			});
		}
	}
});
function generarsimulacion(){
  if($("#lineacredito").val().length < 1 || $("#valor").val().length < 1 || $("#cuotas").val().length < 1 ){
    var texto = "";
    if($("#lineacredito").val().length < 1){
      texto = texto+" la linea de crédito es obligatoria";
    }
  } else {
    $("#cajasimulacion").show();
    $.post("/page/simulador/simular",$("#simulador").serialize(),function(res){
      $("#cajasimulacion").html(res);
    });
  }
}
 
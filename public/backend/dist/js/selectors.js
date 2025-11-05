$(document).ready(function() {
    // Inicializar Select2 para el elemento con ID "pais"
    $("#pais").select2({
        allowClear: true
    });

    // Inicializar Select2 para el elemento con ID "departamento"
    $("#departamento").select2({
        allowClear: true
    });
	
	$("#menu").select2({
        allowClear: true
    });
});
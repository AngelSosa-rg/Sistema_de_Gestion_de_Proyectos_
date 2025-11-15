var tabla;

$(document).ready(function() {
    cargarSelects();
    listar();
});

// =====================================================
// LISTAR
// =====================================================
function listar() {
    tabla = $("#tabla_participaciones").DataTable({
        ajax: {
            url: "../../controllers/participaciones.controller.php?op=todos",
            type: "GET",
            dataSrc: ""
        },
        columns: [
            { data: "id" },
            { data: "empleado" },
            { data: "proyecto" },
            { data: "horas" },
            {
                data: null,
                render: function(data) {
                    return `
                        <button class="btn btn-warning btn-sm" onclick="editar(${data.id})">Editar</button>
                        <button class="btn btn-danger btn-sm" onclick="eliminar(${data.id})">Eliminar</button>
                    `;
                }
            }
        ]
    });
}

// =====================================================
// CARGAR SELECTS
// =====================================================
function cargarSelects(){
    // Empleados
    $.post("../../controllers/empleados.controller.php?op=todos", function(data){
        data = JSON.parse(data);
        let html = "";
        data.forEach(x=>{
            html += `<option value="${x.id}">${x.nombre}</option>`;
        });
        $("#empleado_id").html(html);
    });

    // Proyectos
    $.post("../../controllers/proyectos.controller.php?op=todos", function(data){
        data = JSON.parse(data);
        let html = "";
        data.forEach(x=>{
            html += `<option value="${x.id}">${x.nombre}</option>`;
        });
        $("#proyecto_id").html(html);
    });
}

// =====================================================
// NUEVO
// =====================================================
function nuevo() {
    $("#form_participacion")[0].reset();
    $("#id").val("");
    $("#modalParticipacion").modal("show");
}

// =====================================================
// EDITAR
// =====================================================
function editar(id){
    $.post("../../controllers/participaciones.controller.php?op=uno", {id:id}, function(data){
        data = JSON.parse(data);

        $("#id").val(data.id);
        $("#empleado_id").val(data.empleado_id);
        $("#proyecto_id").val(data.proyecto_id);
        $("#horas").val(data.horas);

        $("#modalParticipacion").modal("show");
    });
}

// =====================================================
// GUARDAR
// =====================================================
function guardar(){
    let formData = new FormData($("#form_participacion")[0]);
    let op = ($("#id").val() == "") ? "insertar" : "actualizar";

    $.ajax({
        url: "../../controllers/participaciones.controller.php?op=" + op,
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,
        success: function(){
            $("#modalParticipacion").modal("hide");
            tabla.ajax.reload();
        }
    });
}

// =====================================================
// ELIMINAR
// =====================================================
function eliminar(id){
    if(confirm("¿Eliminar participación?")){
        $.post("../../controllers/participaciones.controller.php?op=eliminar", {id:id}, function(){
            tabla.ajax.reload();
        });
    }
}
var tabla;

$(document).ready(function () {
    listar();
});

// =========================================
// LISTAR
// =========================================
function listar() {
    tabla = $("#tabla_proyectos").DataTable({
        ajax: {
            url: "../../controllers/proyectos.controller.php?op=todos",
            type: "GET",
            dataSrc: ""
        },
        columns: [
            { data: "id" },
            { data: "nombre" },
            { data: "descripcion" },
            { data: "fecha_inicio" },
            { data: "fecha_fin" },
            {
                data: null,
                render: function (row) {
                    return `
                        <button class="btn btn-warning btn-sm" onclick="editar(${row.id})">Editar</button>
                        <button class="btn btn-danger btn-sm" onclick="eliminar(${row.id})">Eliminar</button>
                    `;
                }
            }
        ]
    });
}

// =========================================
// NUEVO
// =========================================
function nuevo() {
    $("#form_proyecto")[0].reset();
    $("#id").val("");
    $("#modalProyecto").modal("show");
}

// =========================================
// EDITAR
// =========================================
function editar(id) {
    $.post("../../controllers/proyectos.controller.php?op=uno", { id: id }, function (data) {
        data = JSON.parse(data);

        $("#id").val(data.id);
        $("#nombre").val(data.nombre);
        $("#descripcion").val(data.descripcion);
        $("#fecha_inicio").val(data.fecha_inicio);
        $("#fecha_fin").val(data.fecha_fin);

        $("#modalProyecto").modal("show");
    });
}

// =========================================
// GUARDAR
// =========================================
function guardar() {
    let formData = new FormData($("#form_proyecto")[0]);
    let op = ($("#id").val() == "") ? "insertar" : "actualizar";

    $.ajax({
        url: "../../controllers/proyectos.controller.php?op=" + op,
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,
        success: function () {
            $("#modalProyecto").modal("hide");
            tabla.ajax.reload();
        }
    });
}

// =========================================
// ELIMINAR
// =========================================
function eliminar(id) {
    if (!confirm("¿Eliminar proyecto?")) return;

    $.post("../../controllers/proyectos.controller.php?op=eliminar", { id: id }, function () {
        tabla.ajax.reload();
    });
}
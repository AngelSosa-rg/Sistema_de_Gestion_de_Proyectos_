function init() {
    $("#form_empleado").on("submit", function (e) {
        GuardarEditar(e);
    });

    listarEmpleados();
}

// RUTA CORRECTA AL CONTROLADOR
const ruta = "../../api/controllers/empleado.controller.php?op=";

// =========================
// LISTAR EMPLEADOS
// =========================
function listarEmpleados() {
    let html = "";

    $.get(ruta + "todos", function (data) {
        let empleados = JSON.parse(data);

        $.each(empleados, function (i, emp) {
            html += `
                <tr>
                    <td>${i + 1}</td>
                    <td>${emp.Nombres}</td>
                    <td>${emp.Apellidos}</td>
                    <td>${emp.Cargo}</td>

                    <td>
                        <button class="btn btn-primary btn-sm" 
                            data-bs-toggle="modal" 
                            data-bs-target="#ModalEmpleado"
                            onclick="uno(${emp.EmpleadoId})">
                            Editar
                        </button>

                        <button class="btn btn-danger btn-sm" 
                            onclick="eliminar(${emp.EmpleadoId})">
                            Eliminar
                        </button>
                    </td>
                </tr>
            `;
        });

        $("#ListaEmpleados").html(html);
    });
}

// =========================
// INSERTAR / EDITAR
// =========================
function GuardarEditar(e) {
    e.preventDefault();

    let formData = new FormData($("#form_empleado")[0]);
    let EmpleadoId = $("#EmpleadoId").val();
    let accion = "";

    // Verifica si es insertar o actualizar
    if (EmpleadoId && EmpleadoId !== "0") {
        accion = ruta + "actualizar";
    } else {
        accion = ruta + "insertar";
    }

    $.ajax({
        url: accion,
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,
        success: function (resp) {
            console.log("RESPUESTA: ", resp);
            resp = JSON.parse(resp);

            if (resp === "ok") {
                alert("Registro guardado correctamente");
                listarEmpleados();
                limpiar();
            } else {
                alert("Error al guardar");
            }
        }
    });
}

// =========================
// OBTENER UN EMPLEADO
// =========================
function uno(id) {
    $.post(ruta + "uno", { EmpleadoId: id }, function (data) {
        let emp = JSON.parse(data);

        $("#tituloModal").text("Editar Empleado");
        $("#EmpleadoId").val(emp.EmpleadoId);
        $("#Nombres").val(emp.Nombres);
        $("#Apellidos").val(emp.Apellidos);
        $("#Cargo").val(emp.Cargo);
    });
}

// =========================
// ELIMINAR EMPLEADO
// =========================
function eliminar(id) {
    if (confirm("¿Está seguro de eliminar este registro?")) {
        $.post(ruta + "eliminar", { EmpleadoId: id }, function (resp) {
            resp = JSON.parse(resp);

            if (resp === "ok") {
                alert("Empleado eliminado correctamente");
                listarEmpleados();
                limpiar();
            } else {
                alert("Error al eliminar");
            }
        });
    }
}

function abrirModal() {
    limpiar();
    $("#tituloModal").text("Nuevo Empleado");
    $("#ModalEmpleado").modal("show");
}

// =========================
// LIMPIAR FORMULARIO
// =========================
function limpiar() {
    $("#EmpleadoId").val("");
    $("#Nombres").val("");
    $("#Apellidos").val("");
    $("#Cargo").val("");

    $("#ModalEmpleado").modal("hide");
}

init();

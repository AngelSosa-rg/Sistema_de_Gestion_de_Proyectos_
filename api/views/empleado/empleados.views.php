<?php 
// El head SIEMPRE va primero
include("../html/head.php"); 
?>

<body>

<?php 
// El header va dentro del body
include("../html/header.php");  
?>

<div class="container-xxl flex-grow-1 container-p-y">

    <h4 class="fw-bold py-3 mb-4">
        <span class="text-muted fw-light"></span> Gestión de Empleados
    </h4>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Lista de Empleados</h5>

            <button 
                type="button" 
                class="btn btn-primary"
                data-bs-toggle="modal"
                data-bs-target="#ModalEmpleado"
                onclick="abrirModal()"
            >
                Nuevo Empleado
            </button>
        </div>

        <div class="table-responsive text-nowrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nombres</th>
                        <th>Apellidos</th>
                        <th>Cargo</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody id="ListaEmpleados">
                    <!-- AJAX insertará los datos -->
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- MODAL EMPLEADO -->
<div class="modal fade" id="ModalEmpleado" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="tituloModal">Nuevo Empleado</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form id="form_empleado">
                <input type="hidden" id="EmpleadoId" name="EmpleadoId">

                <div class="modal-body">

                    <div class="form-group mb-2">
                        <label>Nombres</label>
                        <input type="text" id="Nombres" name="Nombres" class="form-control" required>
                    </div>

                    <div class="form-group mb-2">
                        <label>Apellidos</label>
                        <input type="text" id="Apellidos" name="Apellidos" class="form-control" required>
                    </div>

                    <div class="form-group mb-2">
                        <label>Cargo</label>
                        <input type="text" id="Cargo" name="Cargo" class="form-control" required>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">Guardar</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                </div>

            </form>
        </div>
    </div>
</div>

<?php include("../html/footer.php"); ?>
<?php include("../html/scripts.php"); ?>

<script src="./empleados.js"></script>

</body>
</html>
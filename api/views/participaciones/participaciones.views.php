<?php
session_start();
$_SESSION['rutas'] = 'Participaciones';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <?php include("../html/head.php"); ?>
</head>

<body>
<div class="layout-wrapper layout-content-navbar">
    <div class="layout-container">

        <!-- MENU -->
        <?php include("../html/menu.php"); ?>

        <div class="layout-page">

            <!-- HEADER -->
            <?php include("../html/header.php"); ?>

            <!-- CONTENT -->
            <div class="container-xxl flex-grow-1 container-p-y">

                <h4 class="fw-bold py-3 mb-4">Gestión de Participaciones</h4>

                <div class="card">
                    <div class="card-header d-flex justify-content-between">
                        <h5 class="mb-0">Listado</h5>
                        <button class="btn btn-primary" onclick="nuevo()">Nueva Participación</button>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="tabla_participaciones" class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Empleado</th>
                                        <th>Proyecto</th>
                                        <th>Horas</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
            <!-- /CONTENT -->

            <!-- FOOTER -->
            <?php include("../html/footer.php"); ?>
        </div>
    </div>
</div>

<!-- MODAL -->
<div class="modal fade" id="modalParticipacion" tabindex="-1">
    <div class="modal-dialog">
    <div class="modal-content">

        <div class="modal-header">
            <h5 class="modal-title">Participación</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">
            <form id="form_participacion">

                <input type="hidden" id="id" name="id">

                <div class="mb-3">
                    <label>Empleado</label>
                    <select class="form-control" id="empleado_id" name="empleado_id"></select>
                </div>

                <div class="mb-3">
                    <label>Proyecto</label>
                    <select class="form-control" id="proyecto_id" name="proyecto_id"></select>
                </div>

                <div class="mb-3">
                    <label>Horas Trabajadas</label>
                    <input type="number" id="horas" name="horas" class="form-control">
                </div>

            </form>
        </div>

        <div class="modal-footer">
            <button class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            <button class="btn btn-primary" onclick="guardar()">Guardar</button>
        </div>

    </div>
    </div>
</div>

<!-- SCRIPTS -->
<?php include("../html/scripts.php"); ?>

<!-- JS -->
<script src="participaciones.js"></script>

</body>
</html>
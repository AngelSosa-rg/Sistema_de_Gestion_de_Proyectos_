<?php
session_start();
$_SESSION['rutas'] = 'Proyectos';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <?php include("../html/head.php"); ?>
</head>

<body>
<div class="layout-wrapper layout-content-navbar">
    <div class="layout-container">

        <!-- YA NO USAS MENU -->
        <!-- <?php include("../html/menu.php"); ?> -->

        <div class="layout-page">

            <!-- HEADER -->
            <?php include("../html/header.php"); ?>

            <!-- CONTENT -->
            <div class="container-xxl flex-grow-1 container-p-y">

                <h4 class="fw-bold py-3 mb-4">
                    Gestión de Proyectos
                </h4>

                <div class="card">
                    <div class="card-header d-flex justify-content-between">
                        <h5 class="mb-0">Listado</h5>
                        <button class="btn btn-primary" onclick="nuevo()">Nuevo Proyecto</button>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="tabla_proyectos" class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Nombre</th>
                                        <th>Descripción</th>
                                        <th>Fecha Inicio</th>
                                        <th>Fecha Fin</th>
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
<div class="modal fade" id="modalProyecto" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Proyecto</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <form id="form_proyecto">

                    <input type="hidden" id="id" name="id">

                    <div class="mb-3">
                        <label>Nombre</label>
                        <input type="text" id="nombre" name="nombre" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label>Descripción</label>
                        <textarea id="descripcion" name="descripcion" class="form-control"></textarea>
                    </div>

                    <div class="mb-3">
                        <label>Fecha Inicio</label>
                        <input type="date" id="fecha_inicio" name="fecha_inicio" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label>Fecha Fin</label>
                        <input type="date" id="fecha_fin" name="fecha_fin" class="form-control">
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

<!-- ARCHIVO JS -->
<script src="proyectos.js"></script>

</body>
</html>
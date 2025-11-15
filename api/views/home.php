<?php
require_once('../config/sesiones.php');

// Solo permite ADMIN
if ($_SESSION['Rol'] == 'ADMINISTRADOR') {

    // Para marcar el menú actual
    $_SESSION['rutas'] = 'Dashboard';
?>
<!DOCTYPE html>
<html lang="es" class="light-style layout-menu-fixed" dir="ltr"
      data-theme="theme-default"
      data-assets-path="../public/assets/"
      data-template="vertical-menu-template-free">

<head>
    <?php include("html/head.php"); ?>
</head>

<body>
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">

            <!-- SIDEBAR MENU -->
            <?php include("html/menu.php"); ?>

            <!-- MAIN PAGE -->
            <div class="layout-page">

                <!-- HEADER -->
                <?php include("html/header.php"); ?>

                <!-- CONTENT -->
                <div class="content-wrapper">

                    <!-- PAGE CONTENT -->
                    <div class="container-xxl flex-grow-1 container-p-y">

                        <!-- Aquí se cargan los módulos dinámicos -->
                        <iframe name="base" id="base" src="graficos.php"
                                style="border: none; width: 100%; height: 1000px;"></iframe>
                    </div>

                    <!-- FOOTER -->
                    <?php include("html/footer.php"); ?>

                    <div class="content-backdrop fade"></div>
                </div>

            </div>
        </div>

        <!-- Overlay -->
        <div class="layout-overlay layout-menu-toggle"></div>
    </div>

    <!-- SCRIPTS -->
    <?php include("html/scripts.php"); ?>

</body>
</html>

<?php
} else {
    // Si no es admin → redirige a login
    header("Location: ../login.php");
}
?>
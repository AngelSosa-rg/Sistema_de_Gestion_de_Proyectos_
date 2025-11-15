<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Puedes ajustar este rol más adelante
if (!isset($_SESSION['Rol'])) {
    $_SESSION['Rol'] = 'ADMINISTRADOR';
}
?>
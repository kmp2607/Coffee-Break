<?php
// Archivo para proteger las páginas del admin
// Incluir este archivo al inicio de cada página admin

session_start();

// Verificar si el usuario está logueado
if (!isset($_SESSION['admin_id'])) {
    // Si no está logueado, redirigir al login
    header('Location: login.php');
    exit();
}

// Opcional: Actualizar última actividad (para timeout de sesión)
$_SESSION['ultima_actividad'] = time();
?>
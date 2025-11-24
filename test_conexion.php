<?php
// test-conexion.php
// Este archivo prueba la conexión a la base de datos

// Incluir el archivo de conexión
include('conexion.php');

// Si llegamos aquí, la conexión fue exitosa
echo "<h1 style='color: green;'>✅ ¡Conexión exitosa!</h1>";
echo "<p><strong>Host:</strong> " . mysqli_get_host_info($conexion) . "</p>";
echo "<p><strong>Versión de MySQL:</strong> " . mysqli_get_server_info($conexion) . "</p>";
echo "<p><strong>Base de datos:</strong> coffee_break</p>";
echo "<p><strong>Charset:</strong> " . mysqli_character_set_name($conexion) . "</p>";

// Cerrar conexión
mysqli_close($conexion);
?>



<?php
// ============================================
// ARCHIVO DE CONEXIÓN A LA BASE DE DATOS
// Coffee Break - Sistema de Cafetería
// ============================================

// Configuración de la base de datos
$host = "localhost";           // Servidor (siempre localhost en XAMPP)
$usuario = "root";             // Usuario por defecto de XAMPP
$password = "";                // Contraseña vacía por defecto en XAMPP
$base_datos = "coffee_break";  // Nombre de tu base de datos

// Crear conexión
$conexion = mysqli_connect($host, $usuario, $password, $base_datos);

// Verificar si la conexión fue exitosa
if (!$conexion) {
    die("❌ Error de conexión: " . mysqli_connect_error());
}

// Configurar el conjunto de caracteres a UTF-8
// Esto permite usar tildes, ñ y caracteres especiales
mysqli_set_charset($conexion, "utf8");

// Mensaje de confirmación (opcional - puedes comentarlo después)
// echo "✅ Conexión exitosa a la base de datos";
?>
```

---

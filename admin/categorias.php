<?php
// ============================================
// GESTIÓN DE CATEGORÍAS - COFFEE BREAK
// Archivo: admin/categorias.php
// ============================================

include('../conexion.php');
include('auth.php');

$mensaje = "";
$tipo_mensaje = "";

// ============================================
// CREATE - CREAR NUEVA CATEGORÍA
// ============================================
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['crear'])) {
    $nombre = mysqli_real_escape_string($conexion, $_POST['nombre']);
    $descripcion = mysqli_real_escape_string($conexion, $_POST['descripcion']);
    $activa = isset($_POST['activa']) ? 1 : 0;

    $sql = "INSERT INTO categorias (nombre, descripcion, activa) 
            VALUES ('$nombre', '$descripcion', $activa)";

    if (mysqli_query($conexion, $sql)) {
        $mensaje = "✅ Categoría creada exitosamente";
        $tipo_mensaje = "success";
    } else {
        $mensaje = "❌ Error al crear categoría: " . mysqli_error($conexion);
        $tipo_mensaje = "error";
    }
}

// ============================================
// DELETE - ELIMINAR CATEGORÍA
// ============================================
if (isset($_GET['eliminar'])) {
    $id = intval($_GET['eliminar']);

    $sql_check = "SELECT COUNT(*) as total FROM productos WHERE categoria_id = $id";
    $result_check = mysqli_query($conexion, $sql_check);
    $row_check = mysqli_fetch_assoc($result_check);

    if ($row_check['total'] > 0) {
        $mensaje = "⚠️ No se puede eliminar. Esta categoría tiene {$row_check['total']} producto(s) asociado(s).";
        $tipo_mensaje = "error";
    } else {
        $sql = "DELETE FROM categorias WHERE id = $id";

        if (mysqli_query($conexion, $sql)) {
            $mensaje = "✅ Categoría eliminada exitosamente";
            $tipo_mensaje = "success";
        } else {
            $mensaje = "❌ Error al eliminar: " . mysqli_error($conexion);
            $tipo_mensaje = "error";
        }
    }
}

// ============================================
// TOGGLE ACTIVA - ACTIVAR/DESACTIVAR
// ============================================
if (isset($_GET['toggle'])) {
    $id = intval($_GET['toggle']);

    $sql = "UPDATE categorias SET activa = NOT activa WHERE id = $id";

    if (mysqli_query($conexion, $sql)) {
        $mensaje = "✅ Estado de categoría actualizado";
        $tipo_mensaje = "success";
    } else {
        $mensaje = "❌ Error: " . mysqli_error($conexion);
        $tipo_mensaje = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Categorías - Coffee Break</title>

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #F5E6D3;
            padding: 20px;
        }

        .container {
            max-width: 1200px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
        }

        .header { text-align: center; margin-bottom: 30px; }
        h1 { color: #6F4E37; }

        .mensaje {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-weight: bold;
        }

        .success { background: #d4edda; color: #155724; }
        .error { background: #f8d7da; color: #721c24; }

        .form-section {
            background: #FFE4B5;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
        }

        input, textarea {
            width: 100%;
            padding: 10px;
            border-radius: 6px;
            margin-top: 5px;
            border: 1px solid #ccc;
        }

        button {
            background: #6F4E37;
            color: white;
            padding: 12px 25px;
            font-size: 16px;
            border-radius: 6px;
            cursor: pointer;
            border: none;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            padding: 12px;
            border-bottom: 1px solid #ccc;
        }
        th {
            background: #6F4E37;
            color: white;
        }

        .acciones a {
            padding: 6px 12px;
            border-radius: 5px;
            margin-right: 5px;
            text-decoration: none;
            font-size: 13px;
            color: white;
        }

        .btn-editar { background: #FF8C42; }
        .btn-toggle { background: #2196F3; }
        .btn-eliminar { background: #C1121F; }
    </style>
</head>

<body>
<div class="container">

    <div class="header">
        <h1>🏷️ Gestión de Categorías</h1>
    </div>

    <?php if (!empty($mensaje)): ?>
        <div class="mensaje <?php echo $tipo_mensaje; ?>">
            <?php echo $mensaje; ?>
        </div>
    <?php endif; ?>

    <!-- FORMULARIO CREAR -->
    <div class="form-section">
        <h2>➕ Agregar Nueva Categoría</h2>

        <form method="POST">
            <label>Nombre *</label>
            <input type="text" name="nombre" required>

            <br><br>

            <label>Descripción</label>
            <textarea name="descripcion"></textarea>

            <br><br>

            <label>
                <input type="checkbox" name="activa" checked> Categoría activa
            </label>

            <br><br>

            <button type="submit" name="crear">💾 Crear Categoría</button>
        </form>
    </div>

    <!-- TABLA -->
    <h2>📋 Lista de Categorías</h2>

    <table>
        <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Descripción</th>
            <th>Productos</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
        </thead>

        <tbody>
        <?php
        $sql = "SELECT c.id, c.nombre, c.descripcion, c.activa,
                       COUNT(p.id) AS total_productos
                FROM categorias c
                LEFT JOIN productos p ON c.id = p.categoria_id
                GROUP BY c.id
                ORDER BY c.id ASC";

        $resultado = mysqli_query($conexion, $sql);

        if (mysqli_num_rows($resultado) > 0) {
            while ($cat = mysqli_fetch_assoc($resultado)) {
                echo "<tr>";
                echo "<td>{$cat['id']}</td>";
                echo "<td><strong>{$cat['nombre']}</strong></td>";
                echo "<td>" . ($cat['descripcion'] ?: 'Sin descripción') . "</td>";
                echo "<td style='text-align:center;'>{$cat['total_productos']}</td>";
                echo "<td style='text-align:center;'>" . ($cat['activa'] ? 'Activa' : 'Inactiva') . "</td>";

                echo "<td class='acciones'>
                        <a href='editar-categoria.php?id={$cat['id']}' class='btn-editar'>✏️ Editar</a>
                        <a href='?toggle={$cat['id']}' class='btn-toggle'>" . ($cat['activa'] ? '🔒 Desactivar' : '✅ Activar') . "</a>
                        <a href='?eliminar={$cat['id']}' class='btn-eliminar' onclick=\"return confirm('¿Eliminar categoría?')\">🗑️ Eliminar</a>
                      </td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='6' style='text-align:center;'>No hay categorías registradas</td></tr>";
        }
        ?>
        </tbody>
    </table>

</div>

<?php mysqli_close($conexion); ?>
</body>
</html>

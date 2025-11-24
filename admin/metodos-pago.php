<?php
// admin/metodos-pago.php
include('../conexion.php');
include('auth.php');

$mensaje = "";

// CREATE
if (isset($_POST['crear'])) {
    $nombre = mysqli_real_escape_string($conexion, $_POST['nombre']);
    $descripcion = mysqli_real_escape_string($conexion, $_POST['descripcion']);
    $activo = isset($_POST['activo']) ? 1 : 0;
    
    $sql = "INSERT INTO metodos_pago (nombre, descripcion, activo) VALUES ('$nombre', '$descripcion', $activo)";
    $mensaje = mysqli_query($conexion, $sql) ? "✅ Método de pago creado" : "❌ Error al crear";
}

// UPDATE
if (isset($_POST['actualizar'])) {
    $id = intval($_POST['id']);
    $nombre = mysqli_real_escape_string($conexion, $_POST['nombre']);
    $descripcion = mysqli_real_escape_string($conexion, $_POST['descripcion']);
    $activo = isset($_POST['activo']) ? 1 : 0;
    
    $sql = "UPDATE metodos_pago SET nombre='$nombre', descripcion='$descripcion', activo=$activo WHERE id=$id";
    $mensaje = mysqli_query($conexion, $sql) ? "✅ Método actualizado" : "❌ Error al actualizar";
}

// DELETE
if (isset($_GET['eliminar'])) {
    $id = intval($_GET['eliminar']);
    $sql = "DELETE FROM metodos_pago WHERE id=$id";
    $mensaje = mysqli_query($conexion, $sql) ? "✅ Método eliminado" : "❌ Error al eliminar";
}

// TOGGLE
if (isset($_GET['toggle'])) {
    $id = intval($_GET['toggle']);
    $sql = "UPDATE metodos_pago SET activo = NOT activo WHERE id=$id";
    $mensaje = mysqli_query($conexion, $sql) ? "✅ Estado actualizado" : "❌ Error";
}

// GET para editar
$editando = null;
if (isset($_GET['editar'])) {
    $id = intval($_GET['editar']);
    $result = mysqli_query($conexion, "SELECT * FROM metodos_pago WHERE id=$id");
    $editando = mysqli_fetch_assoc($result);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Métodos de Pago - Coffee Break</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: Arial, sans-serif; 
            background: linear-gradient(135deg, #FFF8E7 0%, #F5E6D3 100%);
            padding: 20px; 
        }
        .container { 
            max-width: 1200px; 
            margin: 0 auto; 
            background: white; 
            padding: 30px; 
            border-radius: 15px; 
            box-shadow: 0 5px 20px rgba(0,0,0,0.1); 
        }
        h1 { color: #6F4E37; text-align: center; margin-bottom: 10px; }
        .subtitle { text-align: center; color: #999; margin-bottom: 30px; }
        .nav-links { margin-bottom: 20px; }
        .nav-links a { color: #FF8C42; text-decoration: none; font-weight: 600; margin-right: 20px; }
        .mensaje { 
            padding: 15px; 
            background: #d4edda; 
            color: #155724; 
            border-radius: 8px; 
            margin-bottom: 20px;
            border-left: 5px solid #28a745;
        }
        .form-box { 
            background: #FFF8E7; 
            padding: 25px; 
            border-radius: 10px; 
            margin-bottom: 30px; 
            border: 2px solid #D4A574; 
        }
        h2 { color: #6F4E37; margin-bottom: 20px; font-size: 1.3em; }
        .form-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px; }
        .form-group { margin-bottom: 15px; }
        .form-group.full { grid-column: 1 / -1; }
        label { display: block; font-weight: 600; margin-bottom: 5px; color: #333; }
        input[type="text"], textarea { 
            width: 100%; 
            padding: 10px; 
            border: 2px solid #ddd; 
            border-radius: 6px; 
            font-size: 14px; 
        }
        textarea { resize: vertical; min-height: 60px; }
        .checkbox-label { display: flex; align-items: center; gap: 8px; cursor: pointer; }
        .checkbox-label input { width: 18px; height: 18px; cursor: pointer; }
        button { 
            background: linear-gradient(135deg, #6F4E37 0%, #5a3d2b 100%);
            color: white; 
            padding: 12px 30px; 
            border: none; 
            border-radius: 8px; 
            cursor: pointer; 
            font-weight: bold; 
            font-size: 15px;
        }
        button:hover { transform: translateY(-2px); box-shadow: 0 4px 15px rgba(111, 78, 55, 0.3); }
        .btn-cancelar { background: #999; margin-left: 10px; }
        table { width: 100%; border-collapse: collapse; background: white; border-radius: 10px; overflow: hidden; }
        thead { background: linear-gradient(135deg, #6F4E37 0%, #5a3d2b 100%); }
        th { color: white; padding: 15px; text-align: left; font-weight: 600; text-transform: uppercase; }
        td { padding: 12px 15px; border-bottom: 1px solid #f0f0f0; }
        tr:hover { background: #FFF8E7; }
        .badge { 
            padding: 5px 10px; 
            border-radius: 15px; 
            font-size: 12px; 
            font-weight: bold; 
        }
        .badge-activo { background: #d4edda; color: #155724; }
        .badge-inactivo { background: #f8d7da; color: #721c24; }
        .btn-sm { 
            padding: 6px 12px; 
            font-size: 13px; 
            border-radius: 5px; 
            text-decoration: none; 
            display: inline-block; 
            margin: 0 3px;
        }
        .btn-editar { background: #FF8C42; color: white; }
        .btn-toggle { background: #2196F3; color: white; }
        .btn-eliminar { background: #C1121F; color: white; }
        @media (max-width: 768px) { .form-grid { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <div class="container">
        <h1>💳 Métodos de Pago</h1>
        <p class="subtitle">Coffee Break - Panel de Administración</p>
        
        <div class="nav-links">
            <a href="productos.php">← Productos</a>
            <a href="categorias.php">Categorías</a>
            <a href="inventario.php">Inventario</a>
        </div>
        
        <?php if ($mensaje): ?>
            <div class="mensaje"><?php echo $mensaje; ?></div>
        <?php endif; ?>
        
        <!-- FORMULARIO -->
        <div class="form-box">
            <h2><?php echo $editando ? '✏️ Editar Método de Pago' : '➕ Agregar Método de Pago'; ?></h2>
            <form method="POST">
                <?php if ($editando): ?>
                    <input type="hidden" name="id" value="<?php echo $editando['id']; ?>">
                <?php endif; ?>
                
                <div class="form-grid">
                    <div class="form-group">
                        <label>Nombre *</label>
                        <input type="text" name="nombre" 
                               value="<?php echo $editando['nombre'] ?? ''; ?>" 
                               placeholder="Ej: Efectivo" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="checkbox-label">
                            <input type="checkbox" name="activo" 
                                   <?php echo ($editando['activo'] ?? 1) ? 'checked' : ''; ?>>
                            <span>Activo (disponible)</span>
                        </label>
                    </div>
                    
                    <div class="form-group full">
                        <label>Descripción</label>
                        <textarea name="descripcion" 
                                  placeholder="Descripción del método de pago"><?php echo $editando['descripcion'] ?? ''; ?></textarea>
                    </div>
                </div>
                
                <button type="submit" name="<?php echo $editando ? 'actualizar' : 'crear'; ?>">
                    <?php echo $editando ? '💾 Actualizar' : '💾 Crear'; ?>
                </button>
                
                <?php if ($editando): ?>
                    <a href="metodos-pago.php" class="btn-cancelar" style="color: white; text-decoration: none; padding: 12px 30px; display: inline-block; border-radius: 8px;">
                        Cancelar
                    </a>
                <?php endif; ?>
            </form>
        </div>
        
        <!-- TABLA -->
        <h2>📋 Lista de Métodos de Pago</h2>
        <table>
            <thead>
                <tr>
                    <th width="60">ID</th>
                    <th>Nombre</th>
                    <th>Descripción</th>
                    <th width="100" style="text-align: center;">Estado</th>
                    <th width="220" style="text-align: center;">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT * FROM metodos_pago ORDER BY id ASC";
                $resultado = mysqli_query($conexion, $sql);
                
                if (mysqli_num_rows($resultado) > 0) {
                    while ($metodo = mysqli_fetch_assoc($resultado)) {
                        echo "<tr>";
                        echo "<td><strong>#{$metodo['id']}</strong></td>";
                        echo "<td><strong>{$metodo['nombre']}</strong></td>";
                        echo "<td>" . ($metodo['descripcion'] ?: '<em style="color: #999;">Sin descripción</em>') . "</td>";
                        echo "<td style='text-align: center;'>";
                        echo $metodo['activo'] 
                            ? "<span class='badge badge-activo'>✓ Activo</span>" 
                            : "<span class='badge badge-inactivo'>✗ Inactivo</span>";
                        echo "</td>";
                        echo "<td style='text-align: center;'>";
                        echo "<a href='?editar={$metodo['id']}' class='btn-sm btn-editar'>✏️ Editar</a>";
                        echo "<a href='?toggle={$metodo['id']}' class='btn-sm btn-toggle'>" 
                            . ($metodo['activo'] ? '🔒 Desactivar' : '✅ Activar') . "</a>";
                        echo "<a href='?eliminar={$metodo['id']}' class='btn-sm btn-eliminar' 
                                 onclick=\"return confirm('¿Eliminar {$metodo['nombre']}?')\">🗑️ Eliminar</a>";
                        echo "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='5' style='text-align: center; padding: 40px; color: #999;'>
                          💳 No hay métodos de pago registrados</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
    
    <script>
        // Auto-ocultar mensaje
        setTimeout(() => {
            const msg = document.querySelector('.mensaje');
            if (msg) {
                msg.style.transition = 'opacity 0.5s';
                msg.style.opacity = '0';
                setTimeout(() => msg.remove(), 500);
            }
        }, 4000);
    </script>
</body>
</html>
<?php mysqli_close($conexion); ?>
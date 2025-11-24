<?php
// ============================================
// GESTIÓN DE PRODUCTOS - COFFEE BREAK
// Archivo: admin/productos.php
// ============================================

// Incluir conexión a la base de datos
include('../conexion.php');
include('auth.php');

// Variable para mensajes
$mensaje = "";
$tipo_mensaje = "";

// ============================================
// CREATE - CREAR NUEVO PRODUCTO
// ============================================
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['crear'])) {
    // Escapar datos para prevenir SQL Injection
    $nombre = mysqli_real_escape_string($conexion, $_POST['nombre']);
    $descripcion = mysqli_real_escape_string($conexion, $_POST['descripcion']);
    $precio = floatval($_POST['precio']);
    $categoria_id = intval($_POST['categoria_id']);
    $disponible = isset($_POST['disponible']) ? 1 : 0;
    
    // Query para insertar
    $sql = "INSERT INTO productos (nombre, descripcion, precio, categoria_id, disponible) 
            VALUES ('$nombre', '$descripcion', $precio, $categoria_id, $disponible)";
    
    if (mysqli_query($conexion, $sql)) {
        $mensaje = "✅ Producto creado exitosamente";
        $tipo_mensaje = "success";
    } else {
        $mensaje = "❌ Error al crear producto: " . mysqli_error($conexion);
        $tipo_mensaje = "error";
    }
}

// ============================================
// DELETE - ELIMINAR PRODUCTO
// ============================================
if (isset($_GET['eliminar'])) {
    $id = intval($_GET['eliminar']);
    
    // Verificar si el producto está en algún pedido
    $sql_check = "SELECT COUNT(*) as total FROM detalle_pedidos WHERE producto_id = $id";
    $result_check = mysqli_query($conexion, $sql_check);
    $row_check = mysqli_fetch_assoc($result_check);
    
    if ($row_check['total'] > 0) {
        $mensaje = "⚠️ No se puede eliminar. El producto está en pedidos realizados.";
        $tipo_mensaje = "error";
    } else {
        $sql = "DELETE FROM productos WHERE id = $id";
        
        if (mysqli_query($conexion, $sql)) {
            $mensaje = "✅ Producto eliminado exitosamente";
            $tipo_mensaje = "success";
        } else {
            $mensaje = "❌ Error al eliminar: " . mysqli_error($conexion);
            $tipo_mensaje = "error";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Productos - Coffee Break</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #FFF8E7 0%, #F5E6D3 100%);
            padding: 20px;
            min-height: 100vh;
        }
        
        .container {
            max-width: 1400px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        
        .header {
            text-align: center;
            margin-bottom: 40px;
            border-bottom: 3px solid #D4A574;
            padding-bottom: 20px;
        }
        
        h1 {
            color: #6F4E37;
            font-size: 2.5em;
            margin-bottom: 10px;
        }
        
        .subtitle {
            color: #999;
            font-size: 1.1em;
        }
        
        .mensaje {
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 25px;
            font-weight: bold;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .success {
            background-color: #d4edda;
            color: #155724;
            border-left: 5px solid #28a745;
        }
        
        .error {
            background-color: #f8d7da;
            color: #721c24;
            border-left: 5px solid #dc3545;
        }
        
        .form-section {
            background: linear-gradient(135deg, #FFF8E7 0%, #FFE4B5 100%);
            padding: 30px;
            border-radius: 12px;
            margin-bottom: 40px;
            border: 2px solid #D4A574;
            box-shadow: 0 3px 10px rgba(0,0,0,0.05);
        }
        
        h2 {
            color: #6F4E37;
            margin-bottom: 25px;
            font-size: 1.6em;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group.full-width {
            grid-column: 1 / -1;
        }
        
        label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            color: #333;
            font-size: 0.95em;
        }
        
        input[type="text"],
        input[type="number"],
        textarea,
        select {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
            font-family: inherit;
            transition: all 0.3s;
        }
        
        input:focus,
        textarea:focus,
        select:focus {
            outline: none;
            border-color: #FF8C42;
            box-shadow: 0 0 0 3px rgba(255, 140, 66, 0.1);
        }
        
        textarea {
            resize: vertical;
            min-height: 100px;
        }
        
        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px;
            background: white;
            border-radius: 8px;
        }
        
        .checkbox-group input[type="checkbox"] {
            width: 20px;
            height: 20px;
            cursor: pointer;
        }
        
        .checkbox-group label {
            margin: 0;
            cursor: pointer;
        }
        
        button {
            background: linear-gradient(135deg, #6F4E37 0%, #5a3d2b 100%);
            color: white;
            padding: 14px 40px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(111, 78, 55, 0.3);
        }
        
        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(111, 78, 55, 0.4);
        }
        
        button:active {
            transform: translateY(0);
        }
        
        .table-section {
            margin-top: 40px;
        }
        
        .table-container {
            overflow-x: auto;
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.05);
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }
        
        thead {
            background: linear-gradient(135deg, #6F4E37 0%, #5a3d2b 100%);
        }
        
        th {
            color: white;
            padding: 15px;
            text-align: left;
            font-weight: 600;
            font-size: 0.95em;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        td {
            padding: 15px;
            border-bottom: 1px solid #f0f0f0;
        }
        
        tbody tr {
            transition: background-color 0.2s;
        }
        
        tbody tr:hover {
            background-color: #FFF8E7;
        }
        
        .badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            display: inline-block;
        }
        
        .badge-si {
            background-color: #d4edda;
            color: #155724;
        }
        
        .badge-no {
            background-color: #f8d7da;
            color: #721c24;
        }
        
        .precio {
            font-weight: bold;
            color: #06D6A0;
            font-size: 1.15em;
        }
        
        .acciones {
            display: flex;
            gap: 8px;
        }
        
        .btn-editar {
            background: linear-gradient(135deg, #FF8C42 0%, #FF6B35 100%);
            color: white;
            padding: 8px 16px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-size: 13px;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .btn-editar:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(255, 140, 66, 0.4);
        }
        
        .btn-eliminar {
            background: linear-gradient(135deg, #C1121F 0%, #a00e1a 100%);
            color: white;
            padding: 8px 16px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-size: 13px;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .btn-eliminar:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(193, 18, 31, 0.4);
        }
        
        .descripcion-corta {
            max-width: 300px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #999;
        }
        
        .empty-state-icon {
            font-size: 4em;
            margin-bottom: 20px;
        }
        
        .empty-state-text {
            font-size: 1.2em;
            margin-bottom: 10px;
        }
        
        .separator {
            border: none;
            border-top: 2px solid #eee;
            margin: 40px 0;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
            
            h1 {
                font-size: 2em;
            }
            
            .acciones {
                flex-direction: column;
            }
            
            .btn-editar,
            .btn-eliminar {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>☕ Gestión de Productos</h1>
            <p class="subtitle">Coffee Break - Panel de Administración</p>
        </div>
        
        <!-- MENSAJES DE ÉXITO O ERROR -->
        <?php if (!empty($mensaje)): ?>
            <div class="mensaje <?php echo $tipo_mensaje; ?>">
                <?php echo $mensaje; ?>
            </div>
        <?php endif; ?>
        
        <!-- ============================================ -->
        <!-- FORMULARIO PARA CREAR PRODUCTO -->
        <!-- ============================================ -->
        <div class="form-section">
            <h2>➕ Agregar Nuevo Producto</h2>
            <form method="POST" action="">
                <div class="form-grid">
                    <div class="form-group">
                        <label for="nombre">Nombre del Producto *</label>
                        <input type="text" id="nombre" name="nombre" required 
                               placeholder="Ej: Café Latte">
                    </div>
                    
                    <div class="form-group">
                        <label for="precio">Precio (COP) *</label>
                        <input type="number" id="precio" name="precio" step="0.01" 
                               required placeholder="5000" min="0">
                    </div>
                    
                    <div class="form-group">
                        <label for="categoria_id">Categoría *</label>
                        <select id="categoria_id" name="categoria_id" required>
                            <option value="">-- Seleccione una categoría --</option>
                            <?php
                            // Obtener categorías activas
                            $sql_cat = "SELECT id, nombre FROM categorias WHERE activa = 1 ORDER BY nombre";
                            $resultado_cat = mysqli_query($conexion, $sql_cat);
                            while ($cat = mysqli_fetch_assoc($resultado_cat)) {
                                echo "<option value='{$cat['id']}'>{$cat['nombre']}</option>";
                            }
                            ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Estado del Producto</label>
                        <div class="checkbox-group">
                            <input type="checkbox" name="disponible" id="disponible" checked>
                            <label for="disponible">Disponible para la venta</label>
                        </div>
                    </div>
                    
                    <div class="form-group full-width">
                        <label for="descripcion">Descripción *</label>
                        <textarea id="descripcion" name="descripcion" required 
                                  placeholder="Describe el producto (ingredientes, preparación, etc.)"></textarea>
                    </div>
                </div>
                
                <button type="submit" name="crear">
                    💾 Crear Producto
                </button>
            </form>
        </div>
        
        <hr class="separator">
        
        <!-- ============================================ -->
        <!-- TABLA PARA LEER (READ) PRODUCTOS -->
        <!-- ============================================ -->
        <div class="table-section">
            <h2>📦 Lista de Productos</h2>
            
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th style="width: 60px;">ID</th>
                            <th>Nombre</th>
                            <th>Descripción</th>
                            <th style="width: 120px;">Precio</th>
                            <th style="width: 150px;">Categoría</th>
                            <th style="width: 100px; text-align: center;">Disponible</th>
                            <th style="width: 180px; text-align: center;">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Query para leer todos los productos
                        $sql = "SELECT p.id, p.nombre, p.descripcion, p.precio, p.disponible, 
                                       c.nombre AS categoria
                                FROM productos p
                                LEFT JOIN categorias c ON p.categoria_id = c.id
                                ORDER BY p.id DESC";
                        
                        $resultado = mysqli_query($conexion, $sql);
                        
                        if (mysqli_num_rows($resultado) > 0) {
                            while ($producto = mysqli_fetch_assoc($resultado)) {
                                echo "<tr>";
                                echo "<td><strong>#{$producto['id']}</strong></td>";
                                echo "<td><strong>{$producto['nombre']}</strong></td>";
                                echo "<td><div class='descripcion-corta' title='{$producto['descripcion']}'>" 
                                     . substr($producto['descripcion'], 0, 60) 
                                     . (strlen($producto['descripcion']) > 60 ? "..." : "") 
                                     . "</div></td>";
                                echo "<td class='precio'>$" . number_format($producto['precio'], 0, ',', '.') . "</td>";
                                echo "<td>" . ($producto['categoria'] ?? '<em>Sin categoría</em>') . "</td>";
                                echo "<td style='text-align: center;'>";
                                if ($producto['disponible']) {
                                    echo "<span class='badge badge-si'>✓ Sí</span>";
                                } else {
                                    echo "<span class='badge badge-no'>✗ No</span>";
                                }
                                echo "</td>";
                                echo "<td>";
                                echo "<div class='acciones'>";
                                echo "<a href='editar-producto.php?id={$producto['id']}' class='btn-editar'>
                                        ✏️ Editar
                                      </a>";
                                echo "<a href='?eliminar={$producto['id']}' class='btn-eliminar' 
                                         onclick=\"return confirm('¿Estás seguro de eliminar este producto?\\n\\nNombre: {$producto['nombre']}\\nPrecio: \${$producto['precio']}')\">
                                        🗑️ Eliminar
                                      </a>";
                                echo "</div>";
                                echo "</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr>";
                            echo "<td colspan='7' class='empty-state'>";
                            echo "<div class='empty-state-icon'>📦</div>";
                            echo "<div class='empty-state-text'>No hay productos registrados</div>";
                            echo "<div style='color: #ccc;'>Agrega tu primer producto usando el formulario de arriba</div>";
                            echo "</td>";
                            echo "</tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        // Función para mostrar confirmación más detallada al eliminar
        function confirmarEliminar(id, nombre, precio) {
            return confirm(`¿Estás seguro de eliminar este producto?\n\nNombre: ${nombre}\nPrecio: $${precio}\n\nEsta acción no se puede deshacer.`);
        }
        
        // Auto-ocultar mensajes después de 5 segundos
        setTimeout(function() {
            const mensaje = document.querySelector('.mensaje');
            if (mensaje) {
                mensaje.style.transition = 'opacity 0.5s';
                mensaje.style.opacity = '0';
                setTimeout(function() {
                    mensaje.remove();
                }, 500);
            }
        }, 5000);
    </script>
</body>
</html>

<?php
// Cerrar conexión
mysqli_close($conexion);
?>
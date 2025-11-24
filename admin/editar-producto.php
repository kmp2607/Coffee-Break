<?php
// ============================================
// EDITAR PRODUCTO - COFFEE BREAK
// Archivo: admin/editar-producto.php
// ============================================

// Incluir conexión
include('../conexion.php');
include('auth.php');

// Verificar que se recibió un ID
if (!isset($_GET['id'])) {
    header('Location: productos.php');
    exit;
}

$id = intval($_GET['id']);

// Variable para mensajes
$mensaje = "";
$tipo_mensaje = "";

// ============================================
// UPDATE - ACTUALIZAR PRODUCTO
// ============================================
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['actualizar'])) {
    $nombre = mysqli_real_escape_string($conexion, $_POST['nombre']);
    $descripcion = mysqli_real_escape_string($conexion, $_POST['descripcion']);
    $precio = floatval($_POST['precio']);
    $categoria_id = intval($_POST['categoria_id']);
    $disponible = isset($_POST['disponible']) ? 1 : 0;
    
    $sql = "UPDATE productos 
            SET nombre = '$nombre', 
                descripcion = '$descripcion', 
                precio = $precio, 
                categoria_id = $categoria_id, 
                disponible = $disponible 
            WHERE id = $id";
    
    if (mysqli_query($conexion, $sql)) {
        $mensaje = "✅ Producto actualizado exitosamente";
        $tipo_mensaje = "success";
    } else {
        $mensaje = "❌ Error al actualizar: " . mysqli_error($conexion);
        $tipo_mensaje = "error";
    }
}

// ============================================
// READ - OBTENER DATOS DEL PRODUCTO
// ============================================
$sql = "SELECT * FROM productos WHERE id = $id";
$resultado = mysqli_query($conexion, $sql);

if (mysqli_num_rows($resultado) == 0) {
    echo "<script>
            alert('Producto no encontrado');
            window.location.href = 'productos.php';
          </script>";
    exit;
}

$producto = mysqli_fetch_assoc($resultado);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Producto - Coffee Break</title>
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
            max-width: 900px;
            margin: 0 auto;
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #D4A574;
            padding-bottom: 20px;
        }
        
        h1 {
            color: #6F4E37;
            font-size: 2.2em;
            margin-bottom: 10px;
        }
        
        .subtitle {
            color: #999;
            font-size: 1em;
        }
        
        .breadcrumb {
            margin-bottom: 30px;
            color: #666;
            font-size: 0.95em;
        }
        
        .breadcrumb a {
            color: #FF8C42;
            text-decoration: none;
        }
        
        .breadcrumb a:hover {
            text-decoration: underline;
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
            border: 2px solid #D4A574;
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
            min-height: 120px;
        }
        
        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px;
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
        
        .button-group {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }
        
        button {
            flex: 1;
            padding: 14px 30px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            transition: all 0.3s;
        }
        
        .btn-actualizar {
            background: linear-gradient(135deg, #06D6A0 0%, #05b387 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(6, 214, 160, 0.3);
        }
        
        .btn-actualizar:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(6, 214, 160, 0.4);
        }
        
        .btn-cancelar {
            background: linear-gradient(135deg, #999 0%, #777 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }
        
        .btn-cancelar:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
        }
        
        .info-box {
            background: #e3f2fd;
            border-left: 4px solid #2196F3;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 25px;
        }
        
        .info-box strong {
            display: block;
            margin-bottom: 5px;
            color: #1976D2;
        }
        
        @media (max-width: 768px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
            
            .button-group {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>✏️ Editar Producto</h1>
            <p class="subtitle">Coffee Break - Panel de Administración</p>
        </div>
        
        <div class="breadcrumb">
            <a href="productos.php">← Volver a la lista de productos</a>
        </div>
        
        <?php if (!empty($mensaje)): ?>
            <div class="mensaje <?php echo $tipo_mensaje; ?>">
                <?php echo $mensaje; ?>
            </div>
        <?php endif; ?>
        
        <div class="info-box">
            <strong>📝 Editando:</strong>
            Producto ID: #<?php echo $producto['id']; ?> - <?php echo htmlspecialchars($producto['nombre']); ?>
        </div>
        
        <div class="form-section">
            <form method="POST" action="">
                <div class="form-grid">
                    <div class="form-group">
                        <label for="nombre">Nombre del Producto *</label>
                        <input type="text" 
                               id="nombre" 
                               name="nombre" 
                               value="<?php echo htmlspecialchars($producto['nombre']); ?>" 
                               required>
                    </div>
                    
                    <div class="form-group">
                        <label for="precio">Precio (COP) *</label>
                        <input type="number" 
                               id="precio" 
                               name="precio" 
                               step="0.01" 
                               value="<?php echo $producto['precio']; ?>" 
                               required 
                               min="0">
                    </div>
                    
                    <div class="form-group">
                        <label for="categoria_id">Categoría *</label>
                        <select id="categoria_id" name="categoria_id" required>
                            <option value="">-- Seleccione una categoría --</option>
                            <?php
                            $sql_cat = "SELECT id, nombre FROM categorias WHERE activa = 1 ORDER BY nombre";
                            $resultado_cat = mysqli_query($conexion, $sql_cat);
                            while ($cat = mysqli_fetch_assoc($resultado_cat)) {
                                $selected = ($cat['id'] == $producto['categoria_id']) ? 'selected' : '';
                                echo "<option value='{$cat['id']}' $selected>{$cat['nombre']}</option>";
                            }
                            ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Estado del Producto</label>
                        <div class="checkbox-group">
                            <input type="checkbox" 
                                   name="disponible" 
                                   id="disponible" 
                                   <?php echo $producto['disponible'] ? 'checked' : ''; ?>>
                            <label for="disponible">Disponible para la venta</label>
                        </div>
                    </div>
                    
                    <div class="form-group full-width">
                        <label for="descripcion">Descripción *</label>
                        <textarea id="descripcion" 
                                  name="descripcion" 
                                  required><?php echo htmlspecialchars($producto['descripcion']); ?></textarea>
                    </div>
                </div>
                
                <div class="button-group">
                    <button type="submit" name="actualizar" class="btn-actualizar">
                        💾 Guardar Cambios
                    </button>
                    <button type="button" class="btn-cancelar" onclick="window.location.href='productos.php'">
                        ❌ Cancelar
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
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
        
        // Confirmación antes de cancelar si hay cambios
        const form = document.querySelector('form');
        const btnCancelar = document.querySelector('.btn-cancelar');
        let formModificado = false;
        
        form.addEventListener('change', function() {
            formModificado = true;
        });
        
        btnCancelar.addEventListener('click', function(e) {
            if (formModificado) {
                if (!confirm('¿Seguro que deseas cancelar? Los cambios no guardados se perderán.')) {
                    e.preventDefault();
                }
            }
        });
    </script>
</body>
</html>

<?php
// Cerrar conexión
mysqli_close($conexion);
?>
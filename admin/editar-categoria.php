<?php
// ============================================
// EDITAR CATEGORÍA - COFFEE BREAK (SIN ICONO)
// Archivo: admin/editar-categoria.php
// ============================================

include('../conexion.php');
include('auth.php');

if (!isset($_GET['id'])) {
    header('Location: categorias.php');
    exit;
}

$id = intval($_GET['id']);
$mensaje = "";
$tipo_mensaje = "";

// UPDATE
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['actualizar'])) {
    $nombre = mysqli_real_escape_string($conexion, $_POST['nombre']);
    $descripcion = mysqli_real_escape_string($conexion, $_POST['descripcion']);
    $activa = isset($_POST['activa']) ? 1 : 0;
    
    $sql = "UPDATE categorias 
            SET nombre = '$nombre', 
                descripcion = '$descripcion',
                activa = $activa
            WHERE id = $id";
    
    if (mysqli_query($conexion, $sql)) {
        $mensaje = "✅ Categoría actualizada exitosamente";
        $tipo_mensaje = "success";
    } else {
        $mensaje = "❌ Error: " . mysqli_error($conexion);
        $tipo_mensaje = "error";
    }
}

// READ
$sql = "SELECT * FROM categorias WHERE id = $id";
$resultado = mysqli_query($conexion, $sql);

if (mysqli_num_rows($resultado) == 0) {
    echo "<script>
            alert('Categoría no encontrada');
            window.location.href = 'categorias.php';
          </script>";
    exit;
}

$categoria = mysqli_fetch_assoc($resultado);

// Contar productos de esta categoría
$sql_productos = "SELECT COUNT(*) as total FROM productos WHERE categoria_id = $id";
$result_productos = mysqli_query($conexion, $sql_productos);
$row_productos = mysqli_fetch_assoc($result_productos);
$total_productos = $row_productos['total'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Categoría - Coffee Break</title>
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
        }
        
        .breadcrumb {
            margin-bottom: 30px;
            color: #666;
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
        
        .info-box {
            background: #e3f2fd;
            border-left: 4px solid #2196F3;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 25px;
        }
        
        .info-box strong {
            display: block;
            margin-bottom: 10px;
            color: #1976D2;
            font-size: 1.1em;
        }
        
        .info-item {
            margin: 8px 0;
            font-size: 0.95em;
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
        }
        
        input[type="text"],
        textarea {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
            font-family: inherit;
            transition: all 0.3s;
        }
        
        input:focus,
        textarea:focus {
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
            <h1>✏️ Editar Categoría</h1>
            <p class="subtitle">Coffee Break - Panel de Administración</p>
        </div>
        
        <div class="breadcrumb">
            <a href="categorias.php">← Volver a Categorías</a>
        </div>
        
        <?php if (!empty($mensaje)): ?>
            <div class="mensaje <?php echo $tipo_mensaje; ?>">
                <?php echo $mensaje; ?>
            </div>
        <?php endif; ?>
        
        <div class="info-box">
            <strong>📝 Editando Categoría</strong>
            <div class="info-item">
                <span>ID: #<?php echo $categoria['id']; ?> - 
                <?php echo htmlspecialchars($categoria['nombre']); ?></span>
            </div>
            <div class="info-item">
                <span>📦 <?php echo $total_productos; ?> producto(s) asociado(s)</span>
            </div>
            <div class="info-item">
                <span><?php echo $categoria['activa'] ? '✅ Activa' : '🔒 Inactiva'; ?></span>
            </div>
        </div>
        
        <div class="form-section">
            <form method="POST" action="">
                <div class="form-grid">

                    <div class="form-group">
                        <label for="nombre">Nombre de la Categoría *</label>
                        <input type="text" 
                               id="nombre" 
                               name="nombre" 
                               value="<?php echo htmlspecialchars($categoria['nombre']); ?>" 
                               required>
                    </div>

                    <div class="form-group full-width">
                        <label for="descripcion">Descripción</label>
                        <textarea id="descripcion" 
                                  name="descripcion"><?php echo htmlspecialchars($categoria['descripcion']); ?></textarea>
                    </div>

                    <div class="form-group">
                        <label>Estado</label>
                        <div class="checkbox-group">
                            <input type="checkbox" 
                                   name="activa" 
                                   id="activa" 
                                   <?php echo $categoria['activa'] ? 'checked' : ''; ?>>
                            <label for="activa">Categoría activa (visible en el sistema)</label>
                        </div>
                    </div>

                </div>
                
                <div class="button-group">
                    <button type="submit" name="actualizar" class="btn-actualizar">
                        💾 Guardar Cambios
                    </button>
                    <button type="button" class="btn-cancelar" onclick="window.location.href='categorias.php'">
                        ❌ Cancelar
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        setTimeout(function() {
            const mensaje = document.querySelector('.mensaje');
            if (mensaje) {
                mensaje.style.transition = 'opacity 0.5s';
                mensaje.style.opacity = '0';
                setTimeout(() => mensaje.remove(), 500);
            }
        }, 5000);
    </script>
</body>
</html>

<?php
mysqli_close($conexion);
?>

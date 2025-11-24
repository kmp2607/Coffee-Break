<?php
include('auth.php');
// ============================================
// CONTROL DE INVENTARIO - COFFEE BREAK
// Archivo: admin/inventario.php
// ============================================

include('../conexion.php');

$mensaje = "";
$tipo_mensaje = "";

// ============================================
// UPDATE - ACTUALIZAR STOCK
// ============================================
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['actualizar'])) {
    $producto_id = intval($_POST['producto_id']);
    $cantidad_disponible = intval($_POST['cantidad_disponible']);
    $cantidad_minima = intval($_POST['cantidad_minima']);
    
    // Verificar si ya existe registro de inventario
    $sql_check = "SELECT id FROM inventario WHERE producto_id = $producto_id";
    $result_check = mysqli_query($conexion, $sql_check);
    
    if (mysqli_num_rows($result_check) > 0) {
        // UPDATE
        $sql = "UPDATE inventario 
                SET cantidad_disponible = $cantidad_disponible,
                    cantidad_minima = $cantidad_minima
                WHERE producto_id = $producto_id";
    } else {
        // INSERT (si no existe)
        $sql = "INSERT INTO inventario (producto_id, cantidad_disponible, cantidad_minima)
                VALUES ($producto_id, $cantidad_disponible, $cantidad_minima)";
    }
    
    if (mysqli_query($conexion, $sql)) {
        $mensaje = "✅ Inventario actualizado exitosamente";
        $tipo_mensaje = "success";
    } else {
        $mensaje = "❌ Error: " . mysqli_error($conexion);
        $tipo_mensaje = "error";
    }
}

// ============================================
// AJUSTE RÁPIDO (sumar o restar)
// ============================================
if (isset($_GET['ajuste'])) {
    $producto_id = intval($_GET['producto_id']);
    $cantidad = intval($_GET['cantidad']);
    
    $sql = "UPDATE inventario 
            SET cantidad_disponible = cantidad_disponible + ($cantidad)
            WHERE producto_id = $producto_id";
    
    if (mysqli_query($conexion, $sql)) {
        $accion = $cantidad > 0 ? "agregadas" : "restadas";
        $mensaje = "✅ " . abs($cantidad) . " unidades $accion correctamente";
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
    <title>Control de Inventario - Coffee Break</title>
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
        
        .nav-links {
            margin-bottom: 20px;
        }
        
        .nav-links a {
            color: #FF8C42;
            text-decoration: none;
            font-weight: 600;
            margin-right: 20px;
            transition: color 0.3s;
        }
        
        .nav-links a:hover {
            color: #6F4E37;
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
            animation: slideDown 0.3s ease;
        }
        
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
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
        
        .stats-bar {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: linear-gradient(135deg, #6F4E37 0%, #5a3d2b 100%);
            color: white;
            padding: 25px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(111, 78, 55, 0.3);
        }
        
        .stat-card.warning {
            background: linear-gradient(135deg, #FF8C42 0%, #FF6B35 100%);
        }
        
        .stat-card.danger {
            background: linear-gradient(135deg, #C1121F 0%, #a00e1a 100%);
        }
        
        .stat-number {
            font-size: 2.5em;
            font-weight: bold;
            display: block;
            margin-bottom: 5px;
        }
        
        .stat-label {
            font-size: 0.9em;
            opacity: 0.95;
        }
        
        .filters {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 25px;
            display: flex;
            gap: 15px;
            align-items: center;
            flex-wrap: wrap;
        }
        
        .filter-label {
            font-weight: 600;
            color: #333;
        }
        
        .filter-btn {
            padding: 10px 20px;
            border: 2px solid #ddd;
            background: white;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .filter-btn:hover,
        .filter-btn.active {
            background: #6F4E37;
            color: white;
            border-color: #6F4E37;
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
        
        tbody tr.alerta-critica {
            background-color: #ffebee;
        }
        
        tbody tr.alerta-baja {
            background-color: #fff3e0;
        }
        
        .badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            display: inline-block;
        }
        
        .badge-ok {
            background-color: #d4edda;
            color: #155724;
        }
        
        .badge-bajo {
            background-color: #fff3cd;
            color: #856404;
        }
        
        .badge-critico {
            background-color: #f8d7da;
            color: #721c24;
        }
        
        .stock-display {
            font-size: 1.3em;
            font-weight: bold;
        }
        
        .stock-ok {
            color: #28a745;
        }
        
        .stock-bajo {
            color: #FF8C42;
        }
        
        .stock-critico {
            color: #C1121F;
        }
        
        .ajuste-rapido {
            display: flex;
            gap: 5px;
            align-items: center;
        }
        
        .btn-ajuste {
            width: 35px;
            height: 35px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 18px;
            font-weight: bold;
            transition: all 0.3s;
        }
        
        .btn-restar {
            background: linear-gradient(135deg, #C1121F 0%, #a00e1a 100%);
            color: white;
        }
        
        .btn-restar:hover {
            transform: scale(1.1);
            box-shadow: 0 4px 12px rgba(193, 18, 31, 0.4);
        }
        
        .btn-sumar {
            background: linear-gradient(135deg, #06D6A0 0%, #05b387 100%);
            color: white;
        }
        
        .btn-sumar:hover {
            transform: scale(1.1);
            box-shadow: 0 4px 12px rgba(6, 214, 160, 0.4);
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
        
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
            animation: fadeIn 0.3s;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        .modal-content {
            background: white;
            margin: 5% auto;
            padding: 30px;
            border-radius: 15px;
            width: 90%;
            max-width: 500px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.3);
            animation: slideUp 0.3s;
        }
        
        @keyframes slideUp {
            from {
                transform: translateY(50px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }
        
        .modal-header {
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #eee;
        }
        
        .modal-header h2 {
            color: #6F4E37;
            font-size: 1.5em;
        }
        
        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
            transition: color 0.3s;
        }
        
        .close:hover {
            color: #C1121F;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            color: #333;
        }
        
        input[type="number"] {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.3s;
        }
        
        input:focus {
            outline: none;
            border-color: #FF8C42;
            box-shadow: 0 0 0 3px rgba(255, 140, 66, 0.1);
        }
        
        .button-group {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }
        
        button[type="submit"] {
            flex: 1;
            background: linear-gradient(135deg, #06D6A0 0%, #05b387 100%);
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            transition: all 0.3s;
        }
        
        button[type="submit"]:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(6, 214, 160, 0.4);
        }
        
        .btn-cancelar-modal {
            flex: 1;
            background: #999;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            transition: all 0.3s;
        }
        
        .btn-cancelar-modal:hover {
            background: #777;
        }
        
        @media (max-width: 768px) {
            h1 {
                font-size: 2em;
            }
            
            .ajuste-rapido {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📦 Control de Inventario</h1>
            <p class="subtitle">Coffee Break - Gestión de Stock</p>
        </div>
        
        <div class="nav-links">
            <a href="productos.php">← Volver a Productos</a>
            <a href="categorias.php">Categorías</a>
        </div>
        
        <?php if (!empty($mensaje)): ?>
            <div class="mensaje <?php echo $tipo_mensaje; ?>">
                <?php echo $mensaje; ?>
            </div>
        <?php endif; ?>
        
        <!-- ESTADÍSTICAS -->
        <?php
        $sql_stats = "SELECT 
                        COUNT(*) as total_productos,
                        SUM(CASE WHEN i.cantidad_disponible <= i.cantidad_minima THEN 1 ELSE 0 END) as stock_bajo,
                        SUM(CASE WHEN i.cantidad_disponible = 0 THEN 1 ELSE 0 END) as sin_stock,
                        SUM(i.cantidad_disponible) as total_unidades
                      FROM inventario i";
        $result_stats = mysqli_query($conexion, $sql_stats);
        $stats = mysqli_fetch_assoc($result_stats);
        ?>
        
        <div class="stats-bar">
            <div class="stat-card">
                <span class="stat-number"><?php echo $stats['total_productos']; ?></span>
                <span class="stat-label">Productos en Inventario</span>
            </div>
            <div class="stat-card">
                <span class="stat-number"><?php echo number_format($stats['total_unidades']); ?></span>
                <span class="stat-label">Total Unidades</span>
            </div>
            <div class="stat-card warning">
                <span class="stat-number"><?php echo $stats['stock_bajo']; ?></span>
                <span class="stat-label">⚠️ Stock Bajo</span>
            </div>
            <div class="stat-card danger">
                <span class="stat-number"><?php echo $stats['sin_stock']; ?></span>
                <span class="stat-label">❌ Sin Stock</span>
            </div>
        </div>
        
        <!-- FILTROS -->
        <div class="filters">
            <span class="filter-label">Filtrar:</span>
            <button class="filter-btn active" onclick="filtrar('todos')">Todos</button>
            <button class="filter-btn" onclick="filtrar('ok')">✅ Stock OK</button>
            <button class="filter-btn" onclick="filtrar('bajo')">⚠️ Stock Bajo</button>
            <button class="filter-btn" onclick="filtrar('critico')">❌ Crítico</button>
        </div>
        
        <!-- TABLA DE INVENTARIO -->
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th style="width: 60px;">ID</th>
                        <th>Producto</th>
                        <th>Categoría</th>
                        <th style="width: 150px; text-align: center;">Stock Actual</th>
                        <th style="width: 120px; text-align: center;">Stock Mínimo</th>
                        <th style="width: 120px; text-align: center;">Estado</th>
                        <th style="width: 200px; text-align: center;">Ajuste Rápido</th>
                        <th style="width: 100px; text-align: center;">Acciones</th>
                    </tr>
                </thead>
                <tbody id="tabla-inventario">
                    <?php
                    $sql = "SELECT p.id, p.nombre, c.nombre AS categoria,
                                   i.cantidad_disponible, i.cantidad_minima,
                                   CASE 
                                       WHEN i.cantidad_disponible = 0 THEN 'critico'
                                       WHEN i.cantidad_disponible <= i.cantidad_minima THEN 'bajo'
                                       ELSE 'ok'
                                   END as estado
                            FROM productos p
                            LEFT JOIN categorias c ON p.categoria_id = c.id
                            LEFT JOIN inventario i ON p.id = i.producto_id
                            ORDER BY estado DESC, p.nombre ASC";
                    
                    $resultado = mysqli_query($conexion, $sql);
                    
                    if (mysqli_num_rows($resultado) > 0) {
                        while ($item = mysqli_fetch_assoc($resultado)) {
                            $stock = $item['cantidad_disponible'] ?? 0;
                            $minimo = $item['cantidad_minima'] ?? 10;
                            $estado = $item['estado'];
                            
                            $row_class = "";
                            $badge_class = "badge-ok";
                            $badge_text = "✅ OK";
                            $stock_class = "stock-ok";
                            
                            if ($estado == 'critico') {
                                $row_class = "alerta-critica";
                                $badge_class = "badge-critico";
                                $badge_text = "❌ Crítico";
                                $stock_class = "stock-critico";
                            } elseif ($estado == 'bajo') {
                                $row_class = "alerta-baja";
                                $badge_class = "badge-bajo";
                                $badge_text = "⚠️ Bajo";
                                $stock_class = "stock-bajo";
                            }
                            
                            echo "<tr class='$row_class' data-estado='$estado'>";
                            echo "<td><strong>#{$item['id']}</strong></td>";
                            echo "<td><strong>{$item['nombre']}</strong></td>";
                            echo "<td>" . ($item['categoria'] ?? '<em>Sin categoría</em>') . "</td>";
                            echo "<td style='text-align: center;'><span class='stock-display $stock_class'>$stock</span></td>";
                            echo "<td style='text-align: center;'>$minimo</td>";
                            echo "<td style='text-align: center;'><span class='badge $badge_class'>$badge_text</span></td>";
                            echo "<td style='text-align: center;'>
                                    <div class='ajuste-rapido'>
                                        <a href='?ajuste=1&producto_id={$item['id']}&cantidad=-1' 
                                           class='btn-ajuste btn-restar'
                                           onclick=\"return confirm('¿Restar 1 unidad?')\">−</a>
                                        <a href='?ajuste=1&producto_id={$item['id']}&cantidad=1' 
                                           class='btn-ajuste btn-sumar'
                                           onclick=\"return confirm('¿Agregar 1 unidad?')\">+</a>
                                    </div>
                                  </td>";
                            echo "<td style='text-align: center;'>
                                    <button class='btn-editar' onclick=\"abrirModal({$item['id']}, '{$item['nombre']}', $stock, $minimo)\">
                                        ✏️ Editar
                                    </button>
                                  </td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='8' style='text-align: center; padding: 40px; color: #999;'>
                              📦 No hay productos en el inventario</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- MODAL PARA EDITAR INVENTARIO -->
    <div id="modalEditar" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <span class="close" onclick="cerrarModal()">&times;</span>
                <h2>📦 Editar Inventario</h2>
                <p id="modal-producto-nombre" style="color: #666; margin-top: 5px;"></p>
            </div>
            
            <form method="POST" action="">
                <input type="hidden" id="modal-producto-id" name="producto_id">
                
                <div class="form-group">
                    <label for="modal-cantidad-disponible">Cantidad Disponible *</label>
                    <input type="number" 
                           id="modal-cantidad-disponible" 
                           name="cantidad_disponible" 
                           min="0" 
                           required>
                </div>
                
                <div class="form-group">
                    <label for="modal-cantidad-minima">Stock Mínimo (alerta) *</label>
                    <input type="number" 
                           id="modal-cantidad-minima" 
                           name="cantidad_minima" 
                           min="0" 
                           required>
                </div>
                
                <div class="button-group">
                    <button type="submit" name="actualizar">💾 Guardar</button>
                    <button type="button" class="btn-cancelar-modal" onclick="cerrarModal()">Cancelar</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Abrir modal
        function abrirModal(id, nombre, stock, minimo) {
            document.getElementById('modal-producto-id').value = id;
            document.getElementById('modal-producto-nombre').textContent = nombre;
            document.getElementById('modal-cantidad-disponible').value = stock;
            document.getElementById('modal-cantidad-minima').value = minimo;
            document.getElementById('modalEditar').style.display = 'block';
        }
        
        // Cerrar modal
        function cerrarModal() {
            document.getElementById('modalEditar').style.display = 'none';
        }
        
        // Cerrar modal al hacer clic fuera
        window.onclick = function(event) {
            const modal = document.getElementById('modalEditar');
            if (event.target == modal) {
                cerrarModal();
            }
        }
        
        // Filtrar tabla
        function filtrar(tipo) {
            const filas = document.querySelectorAll('#tabla-inventario tr[data-estado]');
            const botones = document.querySelectorAll('.filter-btn');
            
            // Actualizar botones activos
            botones.forEach(btn => btn.classList.remove('active'));
            event.target.classList.add('active');
            
            // Mostrar/ocultar filas
            filas.forEach(fila => {
                const estado = fila.getAttribute('data-estado');
                
                if (tipo === 'todos') {
                    fila.style.display = '';
                } else if (tipo === 'ok' && estado === 'ok') {
                    fila.style.display = '';
                } else if (tipo === 'bajo' && estado === 'bajo') {
                    fila.style.display = '';
                } else if (tipo === 'critico' && estado === 'critico') {
                    fila.style.display = '';
                } else {
                    fila.style.display = 'none';
                }
            });
        }
        
        // Auto-ocultar mensajes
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
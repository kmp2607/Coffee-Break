<?php
include('auth.php');
include('../conexion.php');

// OBTENER ESTADÍSTICAS
$stats = [];

// Total productos
$result = mysqli_query($conexion, "SELECT COUNT(*) as total FROM productos");
$stats['productos'] = mysqli_fetch_assoc($result)['total'];

// Total categorías activas
$result = mysqli_query($conexion, "SELECT COUNT(*) as total FROM categorias WHERE activa = 1");
$stats['categorias'] = mysqli_fetch_assoc($result)['total'];

// Productos con stock bajo
$result = mysqli_query($conexion, "SELECT COUNT(*) as total FROM inventario WHERE cantidad_disponible <= cantidad_minima");
$stats['stock_bajo'] = mysqli_fetch_assoc($result)['total'];

// Total pedidos
$result = mysqli_query($conexion, "SELECT COUNT(*) as total FROM pedidos");
$stats['pedidos_hoy'] = mysqli_fetch_assoc($result)['total'];

// Ventas totales
$result = mysqli_query($conexion, "SELECT COALESCE(SUM(total), 0) as ventas FROM pedidos");
$stats['ventas_hoy'] = mysqli_fetch_assoc($result)['ventas'];

// Pedidos pendientes
$result = mysqli_query($conexion, "SELECT COUNT(*) as total FROM pedidos WHERE estado = 'pendiente'");
$stats['pedidos_pendientes'] = mysqli_fetch_assoc($result)['total'];

// Últimos 5 pedidos (SIN columna fecha)
$ultimos_pedidos = mysqli_query($conexion, 
    "SELECT p.id, p.total, p.estado, u.nombre 
     FROM pedidos p 
     LEFT JOIN usuarios u ON p.usuario_id = u.id 
     ORDER BY p.id DESC LIMIT 5");

// Productos más vendidos (si hay pedidos)
$productos_top = mysqli_query($conexion,
    "SELECT p.nombre, SUM(dp.cantidad) as vendidos
     FROM detalle_pedidos dp
     JOIN productos p ON dp.producto_id = p.id
     GROUP BY p.id
     ORDER BY vendidos DESC
     LIMIT 5");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Coffee Break Admin</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #FFF8E7 0%, #F5E6D3 100%);
            padding: 20px;
        }
        .container {
            max-width: 1400px;
            margin: 0 auto;
        }
        header {
            background: linear-gradient(135deg, #6F4E37 0%, #5a3d2b 100%);
            color: white;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        header h1 {
            font-size: 2.5em;
            margin-bottom: 10px;
        }
        header p {
            font-size: 1.1em;
            opacity: 0.9;
        }
        .logout-btn {
            background: #C1121F;
            color: white;
            padding: 12px 25px;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
            transition: background 0.3s;
        }
        .logout-btn:hover {
            background: #8B0000;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.1);
            transition: transform 0.2s;
        }
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 25px rgba(0,0,0,0.15);
        }
        .stat-icon {
            font-size: 3em;
            margin-bottom: 10px;
        }
        .stat-value {
            font-size: 2.5em;
            font-weight: bold;
            color: #6F4E37;
            margin: 10px 0;
        }
        .stat-label {
            color: #666;
            font-size: 1em;
        }
        .modules-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .module-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            text-align: center;
            text-decoration: none;
            color: #333;
            box-shadow: 0 3px 15px rgba(0,0,0,0.1);
            transition: all 0.3s;
        }
        .module-card:hover {
            background: linear-gradient(135deg, #6F4E37 0%, #5a3d2b 100%);
            color: white;
            transform: translateY(-5px);
        }
        .module-icon {
            font-size: 3em;
            margin-bottom: 15px;
        }
        .module-name {
            font-size: 1.2em;
            font-weight: bold;
        }
        .section {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 20px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.1);
        }
        .section h2 {
            color: #6F4E37;
            margin-bottom: 20px;
            font-size: 1.5em;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th {
            background: #f8f9fa;
            padding: 12px;
            text-align: left;
            color: #6F4E37;
            font-weight: bold;
        }
        td {
            padding: 12px;
            border-bottom: 1px solid #eee;
        }
        .badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }
        .badge-pendiente { background: #fff3cd; color: #856404; }
        .badge-en_preparacion { background: #cce5ff; color: #004085; }
        .badge-listo { background: #d4edda; color: #155724; }
        .badge-entregado { background: #d1ecf1; color: #0c5460; }
        .badge-cancelado { background: #f8d7da; color: #721c24; }
        .precio { color: #06D6A0; font-weight: bold; }
        .alerta { background: #f8d7da; color: #721c24; padding: 15px; border-radius: 8px; margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <div>
                <h1>☕ Coffee Break - Panel de Administración</h1>
                <p>Bienvenido, <?php echo htmlspecialchars($_SESSION['admin_nombre']); ?></p>
            </div>
            <a href="logout.php" class="logout-btn">🚪 Cerrar Sesión</a>
        </header>

        <?php if ($stats['stock_bajo'] > 0): ?>
            <div class="alerta">
                ⚠️ <strong>Atención:</strong> Hay <?php echo $stats['stock_bajo']; ?> producto(s) con stock bajo. 
                <a href="inventario.php" style="color: #721c24; text-decoration: underline;">Ver inventario</a>
            </div>
        <?php endif; ?>

        <!-- ESTADÍSTICAS PRINCIPALES -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">📦</div>
                <div class="stat-value"><?php echo $stats['productos']; ?></div>
                <div class="stat-label">Productos Totales</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">🛒</div>
                <div class="stat-value"><?php echo $stats['pedidos_hoy']; ?></div>
                <div class="stat-label">Total Pedidos</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">💰</div>
                <div class="stat-value">$<?php echo number_format($stats['ventas_hoy'], 0, ',', '.'); ?></div>
                <div class="stat-label">Ventas Totales</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">⏳</div>
                <div class="stat-value"><?php echo $stats['pedidos_pendientes']; ?></div>
                <div class="stat-label">Pedidos Pendientes</div>
            </div>
        </div>

        <!-- MÓDULOS DE GESTIÓN -->
        <div class="section">
            <h2>🎛️ Módulos de Gestión</h2>
            <div class="modules-grid">
                <a href="productos.php" class="module-card">
                    <div class="module-icon">📦</div>
                    <div class="module-name">Productos</div>
                </a>
                
                <a href="categorias.php" class="module-card">
                    <div class="module-icon">🏷️</div>
                    <div class="module-name">Categorías</div>
                </a>
                
                <a href="inventario.php" class="module-card">
                    <div class="module-icon">📊</div>
                    <div class="module-name">Inventario</div>
                </a>
                
                <a href="metodos-pago.php" class="module-card">
                    <div class="module-icon">💳</div>
                    <div class="module-name">Métodos de Pago</div>
                </a>
                
                <a href="horarios.php" class="module-card">
                    <div class="module-icon">⏰</div>
                    <div class="module-name">Horarios</div>
                </a>
                
                <a href="#" class="module-card">
                    <div class="module-icon">📋</div>
                    <div class="module-name">Pedidos</div>
                </a>
            </div>
        </div>

        <!-- ÚLTIMOS PEDIDOS -->
        <div class="section">
            <h2>📋 Últimos Pedidos</h2>
            <?php if (mysqli_num_rows($ultimos_pedidos) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Cliente</th>
                            <th>Total</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($pedido = mysqli_fetch_assoc($ultimos_pedidos)): ?>
                        <tr>
                            <td>#<?php echo $pedido['id']; ?></td>
                            <td><?php echo htmlspecialchars($pedido['nombre']); ?></td>
                            <td class="precio">$<?php echo number_format($pedido['total'], 0, ',', '.'); ?></td>
                            <td>
                                <span class="badge badge-<?php echo $pedido['estado']; ?>">
                                    <?php echo ucfirst(str_replace('_', ' ', $pedido['estado'])); ?>
                                </span>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p style="text-align: center; color: #999; padding: 30px;">
                    No hay pedidos registrados todavía
                </p>
            <?php endif; ?>
        </div>

        <!-- PRODUCTOS MÁS VENDIDOS -->
        <div class="section">
            <h2>⭐ Productos Más Vendidos</h2>
            <?php if (mysqli_num_rows($productos_top) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th>Unidades Vendidas</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($producto = mysqli_fetch_assoc($productos_top)): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($producto['nombre']); ?></td>
                            <td><strong><?php echo $producto['vendidos']; ?></strong> unidades</td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p style="text-align: center; color: #999; padding: 30px;">
                    No hay ventas registradas todavía
                </p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
<?php mysqli_close($conexion); ?>
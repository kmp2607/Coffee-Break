<?php
include('../conexion.php');
include('auth.php');

// CAMBIAR ESTADO DEL PEDIDO
if (isset($_GET['cambiar_estado'])) {
    $pedido_id = intval($_GET['cambiar_estado']);
    $nuevo_estado = $_GET['estado'];
    mysqli_query($conexion, "UPDATE pedidos SET estado = '$nuevo_estado' WHERE id = $pedido_id");
    $mensaje = "✅ Estado actualizado correctamente";
}

// ELIMINAR PEDIDO
if (isset($_GET['eliminar'])) {
    $pedido_id = intval($_GET['eliminar']);
    mysqli_query($conexion, "DELETE FROM detalle_pedidos WHERE pedido_id = $pedido_id");
    mysqli_query($conexion, "DELETE FROM pedidos WHERE id = $pedido_id");
    $mensaje = "✅ Pedido eliminado correctamente";
}

// FILTRO DE ESTADO
$filtro = isset($_GET['filtro']) ? $_GET['filtro'] : 'todos';
$where = $filtro != 'todos' ? "WHERE p.estado = '$filtro'" : '';

// OBTENER PEDIDOS
$sql = "SELECT p.*, u.nombre as cliente, u.telefono, mp.nombre as metodo_pago
        FROM pedidos p
        LEFT JOIN usuarios u ON p.usuario_id = u.id
        LEFT JOIN metodos_pago mp ON p.metodo_pago_id = mp.id
        $where
        ORDER BY p.id DESC";
$pedidos = mysqli_query($conexion, $sql);

// ESTADÍSTICAS
$stats = [
    'total' => mysqli_fetch_assoc(mysqli_query($conexion, "SELECT COUNT(*) as total FROM pedidos"))['total'],
    'pendiente' => mysqli_fetch_assoc(mysqli_query($conexion, "SELECT COUNT(*) as total FROM pedidos WHERE estado = 'pendiente'"))['total'],
    'en_preparacion' => mysqli_fetch_assoc(mysqli_query($conexion, "SELECT COUNT(*) as total FROM pedidos WHERE estado = 'en_preparacion'"))['total'],
    'listo' => mysqli_fetch_assoc(mysqli_query($conexion, "SELECT COUNT(*) as total FROM pedidos WHERE estado = 'listo'"))['total']
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pedidos - Coffee Break</title>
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
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        h1 {
            color: #6F4E37;
            text-align: center;
            margin-bottom: 30px;
            font-size: 2em;
        }
        .mensaje {
            padding: 15px;
            background: #d4edda;
            color: #155724;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
        }
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: #FFF8E7;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            border: 2px solid #D4A574;
        }
        .stat-value {
            font-size: 2em;
            font-weight: bold;
            color: #6F4E37;
        }
        .stat-label { color: #666; margin-top: 5px; }
        .filtros {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }
        .filtro-btn {
            padding: 10px 20px;
            background: white;
            border: 2px solid #D4A574;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            color: #6F4E37;
            font-weight: bold;
            transition: all 0.3s;
        }
        .filtro-btn:hover, .filtro-btn.active {
            background: #6F4E37;
            color: white;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th {
            background: linear-gradient(135deg, #6F4E37 0%, #5a3d2b 100%);
            color: white;
            padding: 15px 10px;
            text-align: left;
            font-size: 14px;
        }
        td {
            padding: 12px 10px;
            border-bottom: 1px solid #eee;
            font-size: 14px;
        }
        tr:hover { background: #FFF8E7; }
        .badge {
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 11px;
            font-weight: bold;
            white-space: nowrap;
        }
        .badge-pendiente { background: #fff3cd; color: #856404; }
        .badge-en_preparacion { background: #cfe2ff; color: #084298; }
        .badge-listo { background: #d4edda; color: #155724; }
        .badge-entregado { background: #d1ecf1; color: #0c5460; }
        .badge-cancelado { background: #f8d7da; color: #721c24; }
        .btn {
            padding: 5px 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-size: 12px;
            margin: 2px;
        }
        .btn-ver { background: #0dcaf0; color: white; }
        .btn-estado { background: #0d6efd; color: white; }
        .btn-eliminar { background: #dc3545; color: white; }
        .precio { font-weight: bold; color: #06D6A0; font-size: 1.1em; }
        select {
            padding: 5px;
            border: 2px solid #ddd;
            border-radius: 5px;
            font-size: 12px;
        }
        .volver {
            display: inline-block;
            margin-bottom: 20px;
            padding: 10px 20px;
            background: #6c757d;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
        }
        .volver:hover { background: #5a6268; }
    </style>
</head>
<body>
    <div class="container">
        <a href="index.php" class="volver">← Volver al Dashboard</a>
        
        <h1>📋 Gestión de Pedidos</h1>
        
        <?php if (isset($mensaje)): ?>
            <div class="mensaje"><?php echo $mensaje; ?></div>
        <?php endif; ?>

        <!-- ESTADÍSTICAS -->
        <div class="stats">
            <div class="stat-card">
                <div class="stat-value"><?php echo $stats['total']; ?></div>
                <div class="stat-label">Total Pedidos</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?php echo $stats['pendiente']; ?></div>
                <div class="stat-label">⏳ Pendientes</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?php echo $stats['en_preparacion']; ?></div>
                <div class="stat-label">👨‍🍳 En Preparación</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?php echo $stats['listo']; ?></div>
                <div class="stat-label">✅ Listos</div>
            </div>
        </div>

        <!-- FILTROS -->
        <div class="filtros">
            <a href="?filtro=todos" class="filtro-btn <?php echo $filtro == 'todos' ? 'active' : ''; ?>">
                📊 Todos
            </a>
            <a href="?filtro=pendiente" class="filtro-btn <?php echo $filtro == 'pendiente' ? 'active' : ''; ?>">
                ⏳ Pendientes
            </a>
            <a href="?filtro=en_preparacion" class="filtro-btn <?php echo $filtro == 'en_preparacion' ? 'active' : ''; ?>">
                👨‍🍳 En Preparación
            </a>
            <a href="?filtro=listo" class="filtro-btn <?php echo $filtro == 'listo' ? 'active' : ''; ?>">
                ✅ Listos
            </a>
            <a href="?filtro=entregado" class="filtro-btn <?php echo $filtro == 'entregado' ? 'active' : ''; ?>">
                📦 Entregados
            </a>
            <a href="?filtro=cancelado" class="filtro-btn <?php echo $filtro == 'cancelado' ? 'active' : ''; ?>">
                ❌ Cancelados
            </a>
        </div>

        <!-- TABLA DE PEDIDOS -->
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Cliente</th>
                    <th>Teléfono</th>
                    <th>Total</th>
                    <th>Método Pago</th>
                    <th>Estado Actual</th>
                    <th>Cambiar Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($pedidos) > 0): ?>
                    <?php while ($pedido = mysqli_fetch_assoc($pedidos)): ?>
                    <tr>
                        <td><strong>#<?php echo $pedido['id']; ?></strong></td>
                        <td><?php echo htmlspecialchars($pedido['cliente']); ?></td>
                        <td><?php echo $pedido['telefono']; ?></td>
                        <td class="precio">$<?php echo number_format($pedido['total'], 0, ',', '.'); ?></td>
                        <td><?php echo $pedido['metodo_pago']; ?></td>
                        <td>
                            <span class="badge badge-<?php echo $pedido['estado']; ?>">
                                <?php 
                                $estados_texto = [
                                    'pendiente' => '⏳ Pendiente',
                                    'en_preparacion' => '👨‍🍳 En Preparación',
                                    'listo' => '✅ Listo',
                                    'entregado' => '📦 Entregado',
                                    'cancelado' => '❌ Cancelado'
                                ];
                                echo $estados_texto[$pedido['estado']];
                                ?>
                            </span>
                        </td>
                        <td>
                            <form method="GET" style="display: inline;">
                                <input type="hidden" name="cambiar_estado" value="<?php echo $pedido['id']; ?>">
                                <select name="estado" onchange="this.form.submit()">
                                    <option value="">Cambiar a...</option>
                                    <option value="pendiente">⏳ Pendiente</option>
                                    <option value="en_preparacion">👨‍🍳 En Preparación</option>
                                    <option value="listo">✅ Listo</option>
                                    <option value="entregado">📦 Entregado</option>
                                    <option value="cancelado">❌ Cancelado</option>
                                </select>
                            </form>
                        </td>
                        <td>
                            <a href="ver-pedido.php?id=<?php echo $pedido['id']; ?>" class="btn btn-ver">
                                👁️ Ver Detalle
                            </a>
                            <a href="?eliminar=<?php echo $pedido['id']; ?>" class="btn btn-eliminar"
                               onclick="return confirm('¿Eliminar este pedido?')">
                                🗑️ Eliminar
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" style="text-align: center; padding: 30px; color: #999;">
                            No hay pedidos registrados
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
<?php mysqli_close($conexion); ?>
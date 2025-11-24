<?php
include('../conexion.php');
include('auth.php');

$pedido_id = intval($_GET['id']);

// OBTENER DATOS DEL PEDIDO
$sql = "SELECT p.*, u.nombre as cliente, u.email, u.telefono, mp.nombre as metodo_pago
        FROM pedidos p
        LEFT JOIN usuarios u ON p.usuario_id = u.id
        LEFT JOIN metodos_pago mp ON p.metodo_pago_id = mp.id
        WHERE p.id = $pedido_id";
$resultado = mysqli_query($conexion, $sql);
$pedido = mysqli_fetch_assoc($resultado);

if (!$pedido) {
    die("❌ Pedido no encontrado");
}

// OBTENER DETALLE DE PRODUCTOS
$sql_detalle = "SELECT dp.*, p.nombre as producto
                FROM detalle_pedidos dp
                JOIN productos p ON dp.producto_id = p.id
                WHERE dp.pedido_id = $pedido_id";
$detalle = mysqli_query($conexion, $sql_detalle);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalle Pedido #<?php echo $pedido_id; ?></title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #FFF8E7 0%, #F5E6D3 100%);
            padding: 20px;
        }
        .container {
            max-width: 900px;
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
        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }
        .info-card {
            background: #FFF8E7;
            padding: 20px;
            border-radius: 10px;
            border: 2px solid #D4A574;
        }
        .info-label {
            color: #666;
            font-size: 0.9em;
            margin-bottom: 5px;
        }
        .info-value {
            color: #6F4E37;
            font-size: 1.2em;
            font-weight: bold;
        }
        .badge {
            display: inline-block;
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 0.9em;
            font-weight: bold;
        }
        .badge-pendiente { background: #fff3cd; color: #856404; }
        .badge-en_preparacion { background: #cfe2ff; color: #084298; }
        .badge-listo { background: #d4edda; color: #155724; }
        .badge-entregado { background: #d1ecf1; color: #0c5460; }
        .badge-cancelado { background: #f8d7da; color: #721c24; }
        h2 {
            color: #6F4E37;
            margin: 30px 0 20px 0;
            padding-bottom: 10px;
            border-bottom: 2px solid #D4A574;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th {
            background: #6F4E37;
            color: white;
            padding: 12px;
            text-align: left;
        }
        td {
            padding: 12px;
            border-bottom: 1px solid #eee;
        }
        .total-row {
            background: #FFF8E7;
            font-weight: bold;
            font-size: 1.2em;
        }
        .precio { color: #06D6A0; font-weight: bold; }
    </style>
</head>
<body>
    <div class="container">
        <a href="pedidos.php" class="volver">← Volver a Pedidos</a>
        
        <h1>📋 Detalle del Pedido #<?php echo $pedido_id; ?></h1>

        <!-- INFORMACIÓN DEL PEDIDO -->
        <div class="info-grid">
            <div class="info-card">
                <div class="info-label">Cliente</div>
                <div class="info-value"><?php echo htmlspecialchars($pedido['cliente']); ?></div>
            </div>
            
            <div class="info-card">
                <div class="info-label">Teléfono</div>
                <div class="info-value"><?php echo $pedido['telefono']; ?></div>
            </div>
            
            <div class="info-card">
                <div class="info-label">Email</div>
                <div class="info-value"><?php echo $pedido['email']; ?></div>
            </div>
            
            <div class="info-card">
                <div class="info-label">Método de Pago</div>
                <div class="info-value"><?php echo $pedido['metodo_pago']; ?></div>
            </div>
            
            <div class="info-card">
                <div class="info-label">Estado</div>
                <div class="info-value">
                    <span class="badge badge-<?php echo $pedido['estado']; ?>">
                        <?php 
                        $estados = [
                            'pendiente' => '⏳ Pendiente',
                            'en_preparacion' => '👨‍🍳 En Preparación',
                            'listo' => '✅ Listo',
                            'entregado' => '📦 Entregado',
                            'cancelado' => '❌ Cancelado'
                        ];
                        echo $estados[$pedido['estado']];
                        ?>
                    </span>
                </div>
            </div>
            
            <div class="info-card">
                <div class="info-label">Total del Pedido</div>
                <div class="info-value precio">
                    $<?php echo number_format($pedido['total'], 0, ',', '.'); ?>
                </div>
            </div>
        </div>

        <?php if ($pedido['notas']): ?>
        <div class="info-card">
            <div class="info-label">Notas del Pedido</div>
            <div class="info-value"><?php echo htmlspecialchars($pedido['notas']); ?></div>
        </div>
        <?php endif; ?>

        <!-- PRODUCTOS DEL PEDIDO -->
        <h2>🛒 Productos</h2>
        <table>
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Precio Unitario</th>
                    <th>Cantidad</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($item = mysqli_fetch_assoc($detalle)): ?>
                <tr>
                    <td><?php echo htmlspecialchars($item['producto']); ?></td>
                    <td>$<?php echo number_format($item['precio_unitario'], 0, ',', '.'); ?></td>
                    <td><?php echo $item['cantidad']; ?></td>
                    <td class="precio">$<?php echo number_format($item['subtotal'], 0, ',', '.'); ?></td>
                </tr>
                <?php endwhile; ?>
                
                <tr class="total-row">
                    <td colspan="3" style="text-align: right;">TOTAL:</td>
                    <td class="precio">$<?php echo number_format($pedido['total'], 0, ',', '.'); ?></td>
                </tr>
            </tbody>
        </table>
    </div>
</body>
</html>
<?php mysqli_close($conexion); ?>
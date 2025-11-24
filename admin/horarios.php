<?php
include('auth.php');
include('../conexion.php');


// ACTUALIZAR HORARIO
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = intval($_POST['id']);
    $hora_apertura = $_POST['hora_apertura'];
    $hora_cierre = $_POST['hora_cierre'];
    $abierto = isset($_POST['abierto']) ? 1 : 0;
    $notas = mysqli_real_escape_string($conexion, $_POST['notas']);
    
    $sql = "UPDATE horarios_atencion SET 
            hora_apertura = '$hora_apertura', 
            hora_cierre = '$hora_cierre', 
            abierto = $abierto, 
            notas = '$notas' 
            WHERE id = $id";
    
    mysqli_query($conexion, $sql);
    $mensaje = "✅ Horario actualizado correctamente";
}

// LEER HORARIOS
$sql = "SELECT * FROM horarios_atencion ORDER BY 
        FIELD(dia_semana, 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado', 'Domingo')";
$resultado = mysqli_query($conexion, $sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Horarios - Coffee Break</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #FFF8E7 0%, #F5E6D3 100%);
            padding: 20px;
        }
        .container {
            max-width: 1000px;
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
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th {
            background: linear-gradient(135deg, #6F4E37 0%, #5a3d2b 100%);
            color: white;
            padding: 15px;
            text-align: left;
        }
        td {
            padding: 15px;
            border-bottom: 1px solid #eee;
        }
        tr:hover { background: #FFF8E7; }
        input[type="time"], input[type="text"] {
            padding: 8px;
            border: 2px solid #ddd;
            border-radius: 5px;
            width: 100%;
            font-size: 14px;
        }
        input[type="checkbox"] {
            width: 20px;
            height: 20px;
            cursor: pointer;
        }
        button {
            background: linear-gradient(135deg, #6F4E37 0%, #5a3d2b 100%);
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
        }
        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(111, 78, 55, 0.3);
        }
        .dia {
            font-weight: bold;
            color: #6F4E37;
            font-size: 1.1em;
        }
        .estado {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }
        .abierto { background: #d4edda; color: #155724; }
        .cerrado { background: #f8d7da; color: #721c24; }
    </style>
</head>
<body>
    <div class="container">
        <h1>⏰ Horarios de Atención</h1>
        
        <?php if (isset($mensaje)): ?>
            <div class="mensaje"><?php echo $mensaje; ?></div>
        <?php endif; ?>

        <table>
            <thead>
                <tr>
                    <th>Día</th>
                    <th>Apertura</th>
                    <th>Cierre</th>
                    <th>Abierto</th>
                    <th>Notas</th>
                    <th>Acción</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($horario = mysqli_fetch_assoc($resultado)): ?>
                <form method="POST">
                    <tr>
                        <td class="dia">
                            <?php echo $horario['dia_semana']; ?>
                            <input type="hidden" name="id" value="<?php echo $horario['id']; ?>">
                        </td>
                        <td>
                            <input type="time" name="hora_apertura" 
                                   value="<?php echo $horario['hora_apertura']; ?>">
                        </td>
                        <td>
                            <input type="time" name="hora_cierre" 
                                   value="<?php echo $horario['hora_cierre']; ?>">
                        </td>
                        <td style="text-align: center;">
                            <input type="checkbox" name="abierto" 
                                   <?php echo $horario['abierto'] ? 'checked' : ''; ?>>
                        </td>
                        <td>
                            <input type="text" name="notas" 
                                   value="<?php echo htmlspecialchars($horario['notas']); ?>" 
                                   placeholder="Ej: Horario extendido">
                        </td>
                        <td>
                            <button type="submit">💾 Guardar</button>
                        </td>
                    </tr>
                </form>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
<?php mysqli_close($conexion); ?>
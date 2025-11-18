<?php
include('conexion.php');
session_start();

if (!isset($_GET['id'])) {
    echo "<h3>Error: No se especificó la compra.</h3>";
    exit;
}

$id_compra = $_GET['id'];

// 🔹 Obtener datos generales de la compra
$sql = "SELECT c.id_Compra, c.RFC, c.Fecha, c.TotalCompra
        FROM tblcompra c
        WHERE c.id_Compra = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_compra);
$stmt->execute();
$compra = $stmt->get_result()->fetch_assoc();

if (!$compra) {
    echo "<h3>Error: Compra no encontrada.</h3>";
    exit;
}

// 🔹 Obtener detalle de productos (usando No_Serie, no id)
$sql_detalle = "SELECT 
                    d.No_Serie, 
                    p.vchNombre AS producto, 
                    p.vchDescripcion AS descripcion,
                    d.Cantidad, 
                    d.PrecioCompra, 
                    (d.Cantidad * d.PrecioCompra) AS subtotal
                FROM tbldetallecompra d
                INNER JOIN tblproductos p ON d.No_Serie = p.vchNo_Serie
                WHERE d.id_Compra = ?";
$stmt_det = $conn->prepare($sql_detalle);
$stmt_det->bind_param("i", $id_compra);
$stmt_det->execute();
$detalle = $stmt_det->get_result();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Detalle de Compra</title>
    <style>
        body { font-family: Arial; background-color: #f4f4f4; margin: 40px; }
        .container { background: white; padding: 25px; border-radius: 10px; width: 90%; margin: auto; box-shadow: 0 0 10px rgba(0,0,0,0.3); }

        h2, h3 
        { text-align: center; 
            color: #095d6a; 
            margin-bottom: 10px; 
        }
        .info { margin-bottom: 20px; }
        .info p { margin: 5px 0; font-size: 15px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: center; }
        th { background-color: #095d6a; color: white; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        .total { text-align: right; font-weight: bold; padding-right: 20px; }
        .btn { display: inline-block; padding: 8px 15px; background: #095d6a;  color: white; border-radius: 5px; text-decoration: none; margin-top: 20px; }
        .btn { background-color: #28a745; }
        .btn:hover { background-color: #1e7e34; }
    </style>
</head>
<body>

<div class="container">
    <h2>🧾 Detalle de la Compra</h2>

    <div class="info">
        <p><strong>ID Compra:</strong> <?= htmlspecialchars($compra['id_Compra']); ?></p>
        <p><strong>Proveedor (RFC):</strong> <?= htmlspecialchars($compra['RFC']); ?></p>
        <p><strong>Fecha:</strong> <?= htmlspecialchars($compra['Fecha']); ?></p>
        <p><strong>Total:</strong> $<?= number_format($compra['TotalCompra'], 2); ?></p>
    </div>

    <table>
        <tr>
            <th>No. Serie</th>
            <th>Producto</th>
            <th>Descripción</th>
            <th>Precio Compra</th>
            <th>Cantidad</th>
            <th>Subtotal</th>
        </tr>

        <?php
        $total = 0;
        if ($detalle->num_rows > 0) {
            while ($fila = $detalle->fetch_assoc()) {
                echo "<tr>
                        <td>{$fila['No_Serie']}</td>
                        <td>{$fila['producto']}</td>
                        <td>{$fila['descripcion']}</td>
                        <td>$" . number_format($fila['PrecioCompra'], 2) . "</td>
                        <td>{$fila['Cantidad']}</td>
                        <td>$" . number_format($fila['subtotal'], 2) . "</td>
                      </tr>";
                $total += $fila['subtotal'];
            }
        } else {
            echo "<tr><td colspan='6'>No hay productos registrados en esta compra.</td></tr>";
        }
        ?>
        <tr>
            <td colspan="5" class="total">TOTAL</td>
            <td><strong>$<?= number_format($total, 2); ?></strong></td>
        </tr>
    </table>

    <div style="text-align:center;">
        <a href="compra.php" class="btn">⬅️ Volver</a>
    </div>
</div>

</body>
</html>

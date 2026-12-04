<?php
require_once 'src/Conexion.php';
$pdo = Conexion::conectar();
$pagos = $pdo->query("SELECT * FROM pagos ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Pagos POO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <h3 class="mb-3">Registro de Pagos (Interfaces POO)</h3>

    <form action="procesar.php" method="POST" class="card p-3 mb-4 shadow-sm">
        <div class="row g-3">
            <div class="col-md-5">
                <label class="form-label">Monto Base ($)</label>
                <input type="number" step="0.01" min="0.01" name="monto_base" class="form-control" required>
            </div>
            <div class="col-md-5">
                <label class="form-label">Modalidad de Pago</label>
                <select name="metodo" class="form-select" required>
                    <option value="tarjeta">Tarjeta (+5% recargo)</option>
                    <option value="transferencia">Transferencia (0% ajuste)</option>
                    <option value="efectivo">Efectivo (-3% descuento)</option>
                </select>
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">Procesar</button>
            </div>
        </div>
    </form>

    <h5>Historial Registrado</h5>
    <table class="table table-bordered table-striped bg-white">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Método</th>
                <th>Monto Base</th>
                <th>Ajuste</th>
                <th>Monto Final</th>
                <th>Fecha</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($pagos as $p): ?>
            <tr>
                <td><?= $p['id'] ?></td>
                <td><?= htmlspecialchars($p['metodo']) ?></td>
                <td>$<?= number_format($p['monto_base'], 2) ?></td>
                <td>$<?= number_format($p['ajuste'], 2) ?></td>
                <td><strong>$<?= number_format($p['monto_final'], 2) ?></strong></td>
                <td><?= $p['creado_en'] ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>
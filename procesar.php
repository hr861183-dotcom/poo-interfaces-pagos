<?php
require_once 'src/Conexion.php';
require_once 'src/PagoTarjeta.php';
require_once 'src/PagoTransferencia.php';
require_once 'src/PagoEfectivo.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $montoBase = (float) $_POST['monto_base'];
    $tipo = $_POST['metodo'];

    $pago = match ($tipo) {
        'tarjeta' => new PagoTarjeta(),
        'transferencia' => new PagoTransferencia(),
        'efectivo' => new PagoEfectivo(),
        default => die('Método inválido')
    };

    $ajuste = $pago->calcularAjuste($montoBase);
    $montoFinal = $pago->calcularTotal($montoBase);
    $nombreMetodo = $pago->obtenerNombre();

    $pdo = Conexion::conectar();
    $stmt = $pdo->prepare("INSERT INTO pagos (metodo, monto_base, ajuste, monto_final) VALUES (?, ?, ?, ?)");
    $stmt->execute([$nombreMetodo, $montoBase, $ajuste, $montoFinal]);

    header("Location: index.php");
    exit;
}
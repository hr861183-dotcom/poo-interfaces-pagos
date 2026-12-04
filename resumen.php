<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Evidencia - Sistema de Pagos POO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <h2>Sistema de Pagos con Interfaces y Contratos en PHP</h2>
    <p>Se implementó la interfaz <code>MetodoPago</code> como contrato común para las clases <code>PagoTarjeta</code> (+5%), <code>PagoTransferencia</code> (0%) y <code>PagoEfectivo</code> (-3%), conectando el formulario con MySQL mediante PDO.</p>

    <h5>Estructura del Proyecto</h5>
    <ul>
        <li><code>index.php</code> y <code>procesar.php</code>: Interfaz Bootstrap y controlador.</li>
        <li><code>src/</code>: Interfaz <code>MetodoPago</code>, clase <code>Conexion</code> e implementaciones concretas.</li>
        <li><code>database.sql</code>: Script de base de datos <code>poo_pagos</code>.</li>
        <li><code>docs/</code>: Documentación y evidencias de ejecución local.</li>
    </ul>

    <h5>Evidencias de Ejecución Local</h5>
    <div class="row g-3 mt-1">
        <div class="col-md-6">
            <div class="card p-2">
                <p class="fw-bold mb-1">1. Formulario e Historial en Localhost</p>
                <img src="captura_app.png" alt="Captura del sistema funcionando" class="img-fluid rounded">
            </div>
        </div>
        <div class="col-md-6">
            <div class="card p-2">
                <p class="fw-bold mb-1">2. Registros en MySQL (phpMyAdmin)</p>
                <img src="captura_mysql.png" alt="Captura de registros en MySQL" class="img-fluid rounded">
            </div>
        </div>
    </div>
</div>
</body>
</html>
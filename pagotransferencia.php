<?php
require_once 'MetodoPago.php';

class PagoTransferencia implements MetodoPago {
    public function calcularAjuste(float $montoBase): float {
        return 0.00;
    }

    public function calcularTotal(float $montoBase): float {
        return $montoBase;
    }

    public function obtenerNombre(): string {
        return 'Transferencia (0%)';
    }
}
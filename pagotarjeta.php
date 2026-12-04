<?php
require_once 'MetodoPago.php';

class PagoTarjeta implements MetodoPago {
    public function calcularAjuste(float $montoBase): float {
        return round($montoBase * 0.05, 2);
    }

    public function calcularTotal(float $montoBase): float {
        return $montoBase + $this->calcularAjuste($montoBase);
    }

    public function obtenerNombre(): string {
        return 'Tarjeta (+5%)';
    }
}
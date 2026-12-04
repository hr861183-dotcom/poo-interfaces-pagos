<?php
require_once 'MetodoPago.php';

class PagoEfectivo implements MetodoPago {
    public function calcularAjuste(float $montoBase): float {
        return round(-($montoBase * 0.03), 2);
    }

    public function calcularTotal(float $montoBase): float {
        return $montoBase + $this->calcularAjuste($montoBase);
    }

    public function obtenerNombre(): string {
        return 'Efectivo (-3%)';
    }
}
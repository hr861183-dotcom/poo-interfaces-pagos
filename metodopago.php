<?php
interface MetodoPago {
    public function calcularAjuste(float $montoBase): float;
    public function calcularTotal(float $montoBase): float;
    public function obtenerNombre(): string;
}
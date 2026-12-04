SQL
USE poo_pagos;

CREATE TABLE IF NOT EXISTS pagos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    metodo VARCHAR(30) NOT NULL,
    monto_base DECIMAL(10, 2) NOT NULL,
    ajuste DECIMAL(10, 2) NOT NULL,
    monto_final DECIMAL(10, 2) NOT NULL,
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
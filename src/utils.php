<?php
// src/utils.php
declare(strict_types=1);

class Utils
{
    public static function validarCredenciales(string $usuario, string $pass): array
    {
        if (trim($usuario) === '' || trim($pass) === '') {
            return ['valido' => false, 'mensaje' => 'Usuario o contraseña incorrectos'];
        }
        return ['valido' => true, 'mensaje' => ''];
    }

    public static function calcularCambio(float $total, float $montoRecibido): float
    {
        return round(max($montoRecibido - $total, 0.0), 2);
    }

    public static function calcularTotal(array $detalle): float
    {
        $subtotal = 0.0;
        foreach ($detalle as $producto) {
            $subtotal += (float) ($producto['subtotal'] ?? 0.0);
        }
        return $subtotal;
    }

    public static function evaluarUmbral(float $stockActual, float $stockMinimo): bool
    {
        return $stockActual <= $stockMinimo;
    }

    public static function validarMontoRecibido(float $monto, float $total): array
    {
        if ($monto > 1000) {
            return ['valido' => false, 'mensaje' => 'El monto recibido no puede ser mayor a $1,000.00.'];
        }
        if ($monto < $total) {
            return ['valido' => false, 'mensaje' => 'El monto recibido es menor al total.'];
        }
        return ['valido' => true, 'mensaje' => ''];
    }

    public static function calcularNuevoStock(float $stockActual, float $cantidad, string $tipoMovimiento): float
    {
        if ($tipoMovimiento === 'entrada') {
            return $stockActual + $cantidad;
        }
        if ($tipoMovimiento === 'salida' || $tipoMovimiento === 'merma') {
            return max($stockActual - $cantidad, 0.0);
        }
        return $stockActual;
    }

    public static function sumarIngresosPorMetodoPago(array $pagos, string $metodo): float
    {
        $total = 0.0;
        foreach ($pagos as $pago) {
            if ($pago['metodo_pago'] === $metodo) {
                $total += (float) $pago['monto_recibido'];
            }
        }
        return $total;
    }

    public static function calcularSubtotal(float $precio, int $cantidad): float
    {
        return round($precio * $cantidad, 2);
    }
}
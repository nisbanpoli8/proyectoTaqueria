<?php
// controllers/MesasController.php

declare(strict_types=1);

require_once __DIR__ . '/../models/Mesa.php';

class MesasController
{
    private const ESTADO_LIBRE = 'libre';
    private const ESTADO_OCUPADA = 'ocupada';
    private const ESTADO_CUENTA = 'reservada'; 

    public function index(): void
    {
        $mesas = $this->obtenerMesas();
        $filtros = [
            'todas' => count($mesas),
            'libres' => 0,
            'ocupadas' => 0,
            'cuenta' => 0,
        ];

        foreach ($mesas as &$mesa) {
            $estado = $this->estadoMesa((int) $mesa['id']);
            $mesa['estado'] = $estado;

            if ($estado === self::ESTADO_LIBRE) {
                $filtros['libres']++;
            } elseif ($estado === self::ESTADO_OCUPADA) {
                $filtros['ocupadas']++;
            } elseif ($estado === self::ESTADO_CUENTA) {
                $filtros['cuenta']++;
            }
        }
        unset($mesa);

        $vista = $_GET['vista'] ?? 'todas';

        require_once __DIR__ . '/../views/mesas.php';
    }

    public function ocupar(): void
    {
        $idMesa = (int) ($_POST['id_mesa'] ?? 0);
        $comensales = (int) ($_POST['comensales'] ?? 0);

        if ($idMesa > 0) {
            $modelo = new Mesa();
            // Actualiza la BD en lugar de la sesión
            $modelo->actualizarEstado($idMesa, self::ESTADO_OCUPADA);

            if ($comensales > 0) {
                $_SESSION['mesas_comensales'][$idMesa] = $comensales;
            }
        }

        header('Location: index.php?action=mesas');
        exit;
    }

    public function liberar(): void
    {
        $idMesa = (int) ($_GET['id'] ?? 0);

        if ($idMesa > 0) {
            $modelo = new Mesa();
            // Actualiza la BD en lugar de la sesión
            $modelo->actualizarEstado($idMesa, self::ESTADO_LIBRE);
            unset($_SESSION['mesas_comensales'][$idMesa]);
        }

        header('Location: index.php?action=mesas');
        exit;
    }

    public function solicitarCuenta(): void
    {
        $idMesa = (int)($_GET['id'] ?? 0);

        if ($idMesa <= 0) {
            header('Location: index.php?action=mesas');
            exit;
        }

        $pdo = getDatabaseConnection();

        // 1. Buscar la orden activa en la BD
        $stmtOrden = $pdo->prepare("SELECT id FROM ordenes WHERE id_mesa = :id_mesa AND estado IN ('pendiente', 'en_preparacion', 'listo', 'servido') LIMIT 1");
        $stmtOrden->execute([':id_mesa' => $idMesa]);
        $idOrden = $stmtOrden->fetchColumn();

        // SI NO HAY ORDEN, BLOQUEAMOS INMEDIATAMENTE
        if (!$idOrden) {
            $_SESSION['flash_error'] = 'No se puede solicitar la cuenta: La mesa no tiene una orden activa.';
            header('Location: index.php?action=mesas');
            exit;
        }

        // 2. Si hay orden, verificar si tiene productos
        $stmtDetalle = $pdo->prepare("SELECT COUNT(*) FROM detalle_ordenes WHERE id_orden = :id_orden");
        $stmtDetalle->execute([':id_orden' => $idOrden]);
        $cantidadProductos = (int)$stmtDetalle->fetchColumn();

        // SI LA ORDEN NO TIENE PRODUCTOS, BLOQUEAMOS
        if ($cantidadProductos === 0) {
            $_SESSION['flash_error'] = 'No se puede solicitar la cuenta: La comanda no tiene productos seleccionados.';
            header('Location: index.php?action=mesas');
            exit;
        }

        // 3. Si pasa todo, cambiar estado de mesa
        $stmtUpdate = $pdo->prepare("UPDATE mesas SET disponibilidad = 'reservada' WHERE id = :id");
        $stmtUpdate->execute([':id' => $idMesa]);

        $_SESSION['flash_success'] = 'Cuenta solicitada. La mesa está lista para el cobro.';
        header('Location: index.php?action=mesas');
        exit;
    }
    
    private function obtenerMesas(): array
    {
        $modelo = new Mesa();
        $mesas = $modelo->obtenerTodas();

        foreach ($mesas as &$mesa) {
            $mesa['estado'] = $this->estadoMesa((int) $mesa['id']);
            $mesa['comensales'] = $_SESSION['mesas_comensales'][(int) $mesa['id']] ?? 0;
        }
        unset($mesa);

        return $mesas;
    }

    /**
     * Lee el estado directamente de la BD (no de la sesión)
     * y lo devuelve en minúsculas (como está en el ENUM).
     */
    private function estadoMesa(int $idMesa): string
    {
        $modelo = new Mesa();
        $mesa = $modelo->obtenerPorId($idMesa);

        if ($mesa === null) {
            return self::ESTADO_LIBRE;
        }

        $disponibilidad = strtolower((string) ($mesa['disponibilidad'] ?? 'libre'));

        return in_array($disponibilidad, [self::ESTADO_LIBRE, self::ESTADO_OCUPADA, self::ESTADO_CUENTA], true)
            ? $disponibilidad
            : self::ESTADO_LIBRE;
    }
}
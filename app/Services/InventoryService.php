<?php

namespace App\Services;

use App\Exceptions\InsufficientStockException;
use App\Models\Material;
use App\Models\MovimientoInventario;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Throwable;

class InventoryService
{
    /**
     * Registra un nuevo movimiento de inventario y actualiza el stock del material.
     *
     * @param array $data Los datos validados para el movimiento.
     * @return MovimientoInventario
     * @throws InsufficientStockException|\Throwable
     */
    public function registrarMovimiento(array $data): MovimientoInventario
    {
        return DB::transaction(function () use ($data) {
            $material = Material::findOrFail($data['material_id']);
            $user = Auth::user();
            $data['user_id'] = $user->id;

            // Regla: No se puede dar salida si el stock es insuficiente
            if ($data['tipo_movimiento'] === 'salida' && $data['cantidad'] > $material->stock_actual) {
                throw new InsufficientStockException(
                    'No hay stock suficiente para el material "' . $material->nombre . '". Stock actual: ' . $material->stock_actual
                );
            }

            // Regla: Ajustes mayores al 10% requieren aprobación
            if ($data['tipo_movimiento'] === 'ajuste') {
                $diferencia = abs($data['cantidad']);
                $porcentajeCambio = ($material->stock_actual > 0) ? ($diferencia / $material->stock_actual) * 100 : 101; // Si no hay stock, cualquier ajuste es > 100%

                if ($porcentajeCambio > 10 && !$user->hasRole(['administrador', 'supervisor'])) {
                    $data['status'] = 'pendiente';
                } else {
                    $data['status'] = 'aprobado';
                }
            } else {
                $data['status'] = 'aprobado';
            }
            
            $data['fecha_movimiento'] = now();

            // Crear el movimiento
            $movimiento = MovimientoInventario::create($data);

            // Actualizar el stock solo si el movimiento está aprobado
            if ($movimiento->status === 'aprobado') {
                $this->actualizarStockMaterial($movimiento);
            }

            // Registrar log específico (adicional a la auditoría general)
            $this->logSpecificMovement($movimiento);

            return $movimiento;
        });
    }

    /**
     * Actualiza la columna stock_actual en el material correspondiente.
     */
    protected function actualizarStockMaterial(MovimientoInventario $movimiento): void
    {
        $material = $movimiento->material;
        $cantidad = $movimiento->cantidad;

        switch ($movimiento->tipo_movimiento) {
            case 'entrada':
                $material->increment('stock_actual', $cantidad);
                break;
            case 'salida':
                $material->decrement('stock_actual', $cantidad);
                break;
            case 'ajuste':
                // Para ajustes, la cantidad representa el nuevo stock total
                $material->stock_actual = $cantidad;
                $material->save();
                break;
        }
    }

    /**
     * Crea un registro de log específico para el movimiento.
     */
    protected function logSpecificMovement(MovimientoInventario $movimiento): void
    {
        DB::table('system_logs')->insert([
            'nivel' => 'INFO',
            'origen' => 'InventoryService',
            'mensaje' => sprintf(
                'Movimiento de inventario #%d (%s) registrado para el material #%d. Cantidad: %s. Estado: %s.',
                $movimiento->id,
                $movimiento->tipo_movimiento,
                $movimiento->material_id,
                $movimiento->cantidad,
                $movimiento->status
            ),
            'meta' => json_encode($movimiento->toArray()),
            'created_at' => now(),
        ]);
    }
}
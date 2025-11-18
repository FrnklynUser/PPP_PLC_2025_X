<?php

namespace App\Livewire\Admin;

use App\Models\Material;
use Livewire\Component;
use Livewire\WithPagination;

class MaterialsTable extends Component
{
    use WithPagination;

    public string $search = '';
    public string $sortField = 'id';
    public string $sortDirection = 'asc';

    // Actualizar la tabla cuando se busca
    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    // Ordenar por un campo
    public function sortBy(string $field): void
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortDirection = 'asc';
        }

        $this->sortField = $field;
    }

    public function deleteMaterial(Material $material): void
    {
        // Verificar si tiene movimientos antes de eliminar
        if ($material->movimientosInventario()->count() > 0) {
            $this->dispatch('swal:error', [
                'title' => 'Error',
                'text' => 'No se puede eliminar el material porque tiene movimientos de inventario asociados.',
            ]);
            return;
        }

        $material->delete();

        $this->dispatch('swal:success', [
            'title' => '¡Eliminado!',
            'text' => 'El material ha sido eliminado exitosamente.',
        ]);
    }

    public function render()
    {
        $materials = Material::query()
            ->with('proveedor') // Carga la relación para evitar N+1
            ->where(function ($query) {
                $query->where('nombre', 'like', '%' . $this->search . '%')
                      ->orWhere('descripcion', 'like', '%' . $this->search . '%');
            })
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate(10);

        return view('livewire.admin.materials-table', [
            'materials' => $materials,
        ]);
    }
}
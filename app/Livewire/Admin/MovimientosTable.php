<?php

namespace App\Livewire\Admin;

use App\Models\Material;
use App\Models\MovimientoInventario;
use App\Models\System\User;
use Livewire\Component;
use Livewire\WithPagination;

class MovimientosTable extends Component
{
    use WithPagination;

    // Propiedades para filtros
    public string $search = '';
    public string $filterTipo = '';
    public string $filterMaterial = '';
    public string $filterUser = '';
    public string $filterFechaDesde = '';
    public string $filterFechaHasta = '';

    // Propiedades para ordenación
    public string $sortField = 'fecha_movimiento';
    public string $sortDirection = 'desc';

    // Propiedades para los dropdowns de filtros
    public $allMaterials;
    public $allUsers;

    public function mount(): void
    {
        $this->allMaterials = Material::orderBy('nombre')->get();
        $this->allUsers = User::orderBy('name')->get();
    }

    // Hooks para resetear la paginación cuando un filtro cambia
    public function updated($propertyName): void
    {
        if (in_array($propertyName, ['search', 'filterTipo', 'filterMaterial', 'filterUser', 'filterFechaDesde', 'filterFechaHasta'])) {
            $this->resetPage();
        }
    }

    public function sortBy(string $field): void
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortDirection = 'asc';
        }
        $this->sortField = $field;
    }

    public function render()
    {
        $query = MovimientoInventario::query()
            ->with(['material', 'user']); // Carga ansiosa para optimizar

        // Aplicar filtros
        $query->when($this->filterTipo, function ($q) {
            $q->where('tipo_movimiento', $this->filterTipo);
        });

        $query->when($this->filterMaterial, function ($q) {
            $q->where('material_id', $this->filterMaterial);
        });

        $query->when($this->filterUser, function ($q) {
            $q->where('user_id', $this->filterUser);
        });

        $query->when($this->filterFechaDesde, function ($q) {
            $q->whereDate('fecha_movimiento', '>=', $this->filterFechaDesde);
        });

        $query->when($this->filterFechaHasta, function ($q) {
            $q->whereDate('fecha_movimiento', '<=', $this->filterFechaHasta);
        });
        
        $query->when($this->search, function ($q) {
            $q->whereHas('material', function($qr) {
                $qr->where('nombre', 'like', '%'.$this->search.'%');
            })->orWhere('descripcion', 'like', '%'.$this->search.'%');
        });

        // Aplicar ordenación
        $movimientos = $query->orderBy($this->sortField, $this->sortDirection)->paginate(15);

        return view('livewire.admin.movimientos-table', [
            'movimientos' => $movimientos,
        ]);
    }
}
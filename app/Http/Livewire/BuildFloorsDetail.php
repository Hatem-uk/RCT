<?php

namespace App\Http\Livewire;

use App\Models\Build;
use App\Models\Floor;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class BuildFloorsDetail extends Component
{
    use WithPagination, AuthorizesRequests;

    public Build $build;
    public Floor $floor;

    public $selected = [];
    public $editing = false;
    public $allSelected = false;
    public $showingModal = false;
    public $modalTitle = 'New Floor';

    protected $rules = [
        'floor.name' => ['required', 'max:255', 'string'],
        'floor.size' => ['required', 'numeric'],
    ];

    public function mount(Build $build): void
    {
        $this->build = $build;
        $this->resetFloorData();
    }

    public function resetFloorData(): void
    {
        $this->floor = new Floor();
        $this->dispatchBrowserEvent('refresh');
    }

    public function newFloor(): void
    {
        $this->editing = false;
        $this->modalTitle = trans('crud.build_floors.new_title');
        $this->resetFloorData();
        $this->showModal();
    }

    public function editFloor(Floor $floor): void
    {
        $this->editing = true;
        $this->modalTitle = trans('crud.build_floors.edit_title');
        $this->floor = $floor;
        $this->dispatchBrowserEvent('refresh');
        $this->showModal();
    }

    public function showModal(): void
    {
        $this->resetErrorBag();
        $this->showingModal = true;
    }

    public function hideModal(): void
    {
        $this->showingModal = false;
    }

    public function save(): void
    {
        $this->validate();

        if (!$this->floor->build_id) {
            //$this->authorize('create', Floor::class);
            $this->floor->build_id = $this->build->id;
        } else {
            //$this->authorize('update', $this->floor);
        }

        $this->floor->save();
        $this->hideModal();
    }

    public function destroySelected(): void
    {
        //$this->authorize('delete-any', Floor::class);
        Floor::whereIn('id', $this->selected)->delete();
        $this->selected = [];
        $this->allSelected = false;
        $this->resetFloorData();
    }

    public function toggleFullSelection(): void
    {
        if (!$this->allSelected) {
            $this->selected = [];
            return;
        }

        foreach ($this->build->floors as $floor) {
            array_push($this->selected, $floor->id);
        }
    }

    public function render()
    {
        return view('livewire.build-floors-detail', [
            'floors' => $this->build->floors()->paginate(20),
        ]);
    }
}

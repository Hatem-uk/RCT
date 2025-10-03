<?php

namespace App\Http\Livewire;

use App\Models\Build;
use App\Models\Complex;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class BuildComplexesDetail extends Component
{
    use WithPagination, AuthorizesRequests;

    public Build $build;
    public Complex $complex;

    public $selected = [];
    public $editing = false;
    public $allSelected = false;
    public $showingModal = false;
    public $modalTitle = 'New Complex';

    protected $rules = [
        'complex.floorcount' => ['required', 'numeric'],
        'complex.departmentcount' => ['required', 'numeric'],
    ];

    public function mount(Build $build): void
    {
        $this->build = $build;
        $this->resetComplexData();
    }

    public function resetComplexData(): void
    {
        $this->complex = new Complex();
        $this->dispatchBrowserEvent('refresh');
    }

    public function newComplex(): void
    {
        $this->editing = false;
        $this->modalTitle = trans('crud.build_complexes.new_title');
        $this->resetComplexData();
        $this->showModal();
    }

    public function editComplex(Complex $complex): void
    {
        $this->editing = true;
        $this->modalTitle = trans('crud.build_complexes.edit_title');
        $this->complex = $complex;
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

        if (!$this->complex->build_id) {
            //$this->authorize('create', Complex::class);
            $this->complex->build_id = $this->build->id;
        } else {
            //$this->authorize('update', $this->complex);
        }

        $this->complex->save();
        $this->hideModal();
    }

    public function destroySelected(): void
    {
        //$this->authorize('delete-any', Complex::class);
        Complex::whereIn('id', $this->selected)->delete();
        $this->selected = [];
        $this->allSelected = false;
        $this->resetComplexData();
    }

    public function toggleFullSelection(): void
    {
        if (!$this->allSelected) {
            $this->selected = [];
            return;
        }

        foreach ($this->build->complexes as $complex) {
            array_push($this->selected, $complex->id);
        }
    }

    public function render()
    {
        return view('livewire.build-complexes-detail', [
            'complexes' => $this->build->complexes()->paginate(20),
        ]);
    }
}

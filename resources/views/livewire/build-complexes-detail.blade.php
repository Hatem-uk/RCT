<div>
    <div class="mb-4">
         <button class="btn btn-primary" wire:click="newComplex">
            <i class="icon ion-md-add"></i>
            @lang('crud.common.new')
        </button>
         <button
            class="btn btn-danger"
             {{ empty($selected) ? 'disabled' : '' }}
            onclick="confirm('Are you sure?') || event.stopImmediatePropagation()"
            wire:click="destroySelected"
        >
            <i class="icon ion-md-trash"></i>
            @lang('crud.common.delete_selected')
        </button>
     </div>

    <x-modal id="build-complexes-modal" wire:model="showingModal">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{ $modalTitle }}</h5>
                <button
                    type="button"
                    class="close"
                    data-dismiss="modal"
                    aria-label="Close"
                >
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <div>
                    <x-inputs.group class="col-sm-12">
                        <x-inputs.number
                            name="complex.floorcount"
                            label="Floorcount"
                            wire:model="complex.floorcount"
                            max="255"
                            placeholder="Floorcount"
                        ></x-inputs.number>
                    </x-inputs.group>

                    <x-inputs.group class="col-sm-12">
                        <x-inputs.number
                            name="complex.departmentcount"
                            label="Departmentcount"
                            wire:model="complex.departmentcount"
                            max="255"
                            placeholder="Departmentcount"
                        ></x-inputs.number>
                    </x-inputs.group>
                </div>
            </div>

            @if($editing) @endif

            <div class="modal-footer">
                <button
                    type="button"
                    class="btn btn-light float-left"
                    wire:click="$toggle('showingModal')"
                >
                    <i class="icon ion-md-close"></i>
                    @lang('crud.common.cancel')
                </button>

                <button type="button" class="btn btn-primary" wire:click="save">
                    <i class="icon ion-md-save"></i>
                    @lang('crud.common.save')
                </button>
            </div>
        </div>
    </x-modal>

    <div class="table-responsive">
        <table class="table table-borderless table-hover">
            <thead>
                <tr>
                    <th>
                        <input
                            type="checkbox"
                            wire:model="allSelected"
                            wire:click="toggleFullSelection"
                            title="{{ trans('crud.common.select_all') }}"
                        />
                    </th>
                    <th class="text-right">
                        @lang('crud.build_complexes.inputs.floorcount')
                    </th>
                    <th class="text-right">
                        @lang('crud.build_complexes.inputs.departmentcount')
                    </th>
                    <th></th>
                </tr>
            </thead>
            <tbody class="text-gray-600">
                @foreach ($complexes as $complex)
                <tr class="hover:bg-gray-100">
                    <td class="text-left">
                        <input
                            type="checkbox"
                            value="{{ $complex->id }}"
                            wire:model="selected"
                        />
                    </td>
                    <td class="text-right">
                        {{ $complex->floorcount ?? '-' }}
                    </td>
                    <td class="text-right">
                        {{ $complex->departmentcount ?? '-' }}
                    </td>
                    <td class="text-right" style="width: 134px;">
                        <div
                            role="group"
                            aria-label="Row Actions"
                            class="relative inline-flex align-middle"
                        >
                             <button
                                type="button"
                                class="btn btn-light"
                                wire:click="editComplex({{ $complex->id }})"
                            >
                                <i class="icon ion-md-create"></i>
                            </button>
                         </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3">{{ $complexes->render() }}</td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

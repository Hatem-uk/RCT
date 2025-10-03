@php $editing = isset($areaspace) @endphp

<div class="row">
    <x-inputs.group class="col-sm-12">
        <x-inputs.number
            name="size"
            label="Size"
            :value="old('size', ($editing ? $areaspace->size : ''))"
            max="255"
            step="0.01"
            placeholder="Size"
            required
        ></x-inputs.number>
    </x-inputs.group>

    <x-inputs.group class="col-sm-12">
        <x-inputs.number
            name="price"
            label="Price"
            :value="old('price', ($editing ? $areaspace->price : ''))"
            max="255"
            step="0.01"
            placeholder="Price"
        ></x-inputs.number>
    </x-inputs.group>
</div>

@php $editing = isset($complex) @endphp

<div class="row">
    <x-inputs.group class="col-sm-12">
        <x-inputs.number
            name="floorcount"
            label="عدد الطوابق"
            :value="old('floorcount', ($editing ? $complex->floorcount : ''))"
            placeholder="عدد الطوابق"
            required
        ></x-inputs.number>
    </x-inputs.group>

    <x-inputs.group class="col-sm-12">
        <x-inputs.number
            name="departmentcount"
            label="عدد الأقسام"
            :value="old('departmentcount', ($editing ? $complex->departmentcount : ''))"
            placeholder="عدد الأقسام"
            required
        ></x-inputs.number>
    </x-inputs.group>

    <x-inputs.group class="col-sm-12">
        <x-inputs.select name="build_id" label="المبنى" required>
            @php $selected = old('build_id', ($editing ? $complex->build_id : '')) @endphp
            <option disabled {{ empty($selected) ? 'selected' : '' }}>يرجى اختيار المبنى</option>
            @foreach($builds as $value => $label)
            <option value="{{ $value }}" {{ $selected == $value ? 'selected' : '' }} >{{ $label }}</option>
            @endforeach
        </x-inputs.select>
    </x-inputs.group>
</div>

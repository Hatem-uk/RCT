@php $editing = isset($floor) @endphp

<div class="row">
    <x-inputs.group class="col-sm-12">
        <x-inputs.text
            name="name_ar"
            label="الاسم يالعربى"
            :value="old('name_ar', ($editing ? $appData->name : ''))"
            placeholder="الاسم يالعربى"
            required
        ></x-inputs.text>
    </x-inputs.group>
    <x-inputs.group class="col-sm-12">
        <x-inputs.text
            name="name_en"
            label="الاسم بالانجليزى"
            :value="old('name_en', ($editing ? $appData->name : ''))"
            placeholder="الاسم بالانجليزى"
            required
        ></x-inputs.text>
    </x-inputs.group>

    <x-inputs.group class="col-sm-12">
        <x-inputs.number
            name="size"
            label="الحجم"
            :value="old('size', ($editing ? $floor->size : ''))"
             placeholder="الحجم"
            required
        ></x-inputs.number>
    </x-inputs.group>


    <x-inputs.group class="col-sm-12">
        <x-inputs.select name="build_id" label="المبنى" required>
            @php $selected = old('build_id', ($editing ? $floor->build_id : '')) @endphp
            <option disabled {{ empty($selected) ? 'selected' : '' }}>يرجى اختيار المبنى</option>
            @foreach($builds as $value => $label)
            <option value="{{ $value }}" {{ $selected == $value ? 'selected' : '' }} >{{ $label }}</option>
            @endforeach
        </x-inputs.select>
    </x-inputs.group>

</div>

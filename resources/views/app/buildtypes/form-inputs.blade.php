@php $editing = isset($buildtype) @endphp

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
            name="price"
            label="السعر"
            :value="old('price', ($editing ? $buildtype->price : ''))"
            step="0.01"
            placeholder="السعر"
            required
        ></x-inputs.number>
    </x-inputs.group>
</div>

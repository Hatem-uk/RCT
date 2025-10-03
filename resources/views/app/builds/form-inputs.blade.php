@php $editing = isset($build) @endphp

<div class="row">
    <x-inputs.group class="col-sm-12">
        <x-inputs.text
            name="name_ar"
            label="الاسم (بالعربية)"
            :value="old('name_ar', ($editing ? $appData->name : ''))"
            placeholder="الاسم (بالعربية)"
            required
        ></x-inputs.text>
    </x-inputs.group>
    <x-inputs.group class="col-sm-12">
        <x-inputs.text
            name="name_en"
            label="الاسم (بالإنجليزية)"
            :value="old('name_en', ($editing ? $appData->name : ''))"
            placeholder="الاسم (بالإنجليزية)"
            required
        ></x-inputs.text>
    </x-inputs.group>


</div>

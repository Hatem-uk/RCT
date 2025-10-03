@php $editing = isset($appData) @endphp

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
        <div
            x-data="imageViewer('{{ $editing && $appData->image ? \asset($appData->image) : '' }}')"
        >
            <x-inputs.partials.label
                name="image"
                label="صورة"
            ></x-inputs.partials.label
            ><br />

            <!-- Show the image -->
            <template x-if="imageUrl">
                <img
                    :src="imageUrl"
                    class="object-cover rounded border border-gray-200"
                    style="width: 100px; height: 100px;"
                />
            </template>

            <!-- Show the gray box when image is not available -->
            <template x-if="!imageUrl">
                <div
                    class="border rounded border-gray-200 bg-gray-100"
                    style="width: 100px; height: 100px;"
                ></div>
            </template>

            <div class="mt-2">
                <input
                    type="file"
                    name="image"
                    id="image"
                    @change="fileChosen"
                />
            </div>

            @error('image') @include('components.inputs.partials.error')
            @enderror
        </div>
    </x-inputs.group>

    <x-inputs.group class="col-sm-12">
        <x-inputs.textarea
            name="terms_ar"
            label="الشروط يالعربى"
            required
        >{{ old('terms_ar', ($editing ? $appData->terms : '')) }}</x-inputs.textarea>
    </x-inputs.group>
    <x-inputs.group class="col-sm-12">
        <x-inputs.textarea
            name="terms_en"
            label="الشروط بالانجليزى"
            required
        >{{ old('terms_en', ($editing ? $appData->terms : '')) }}</x-inputs.textarea>
    </x-inputs.group>
</div>

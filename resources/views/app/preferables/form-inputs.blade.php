@php $editing = isset($preferable) @endphp

<div class="row text-right">
    <x-inputs.group class="col-sm-12">
        <x-inputs.partials.label
            name="file"
            label="الملف"
        ></x-inputs.partials.label><br />

        <input type="file" name="file" id="file" class="form-control-file" dir="rtl"/>

        @if($editing && $preferable->file)
        <div class="mt-2">
            <a href="{{ asset($preferable->file) }}" target="_blank"
                ><i class="icon ion-md-download"></i>&nbsp;تحميل</a
            >
        </div>
        @endif
        @error('file') 
            @include('components.inputs.partials.error') 
        @enderror
    </x-inputs.group>

    <x-inputs.group class="col-sm-12">
        <x-inputs.textarea
            name="description"
            label="الوصف"
            required
        >{{ old('description', ($editing ? $preferable->description : '')) }}</x-inputs.textarea>
    </x-inputs.group>
</div>

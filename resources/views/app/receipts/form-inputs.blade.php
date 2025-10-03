@php $editing = isset($receipt) @endphp

<div class="row">
    <x-inputs.group class="col-sm-12">
        <x-inputs.partials.label
            name="file"
            label="الملف"
        ></x-inputs.partials.label
        ><br />

                <input type="file" class="form-control" id="file" name="file" >

        @if($editing && $receipt->file)
        <div class="mt-2">
            <a href="{{ asset($receipt->file) }}" target="_blank"
                ><i class="icon ion-md-download"></i>&nbsp;تحميل</a
            >
        </div>
        @endif @error('file') @include('components.inputs.partials.error')
        @enderror
    </x-inputs.group>

    <x-inputs.group class="col-sm-12">
        <x-inputs.textarea
            name="description"
            label="رقم الطلب"
            
            >{{ old('description', ($editing ? $receipt->description : ''))
            }}</x-inputs.textarea
        >
    </x-inputs.group>
</div>
@php $editing = isset($terms) @endphp

<div class="row">
    <x-inputs.group class="col-sm-12">
        <x-inputs.textarea name="terms" label="Terms"  required
            >{{ old('terms', ($editing ? $terms->terms : ''))
            }}</x-inputs.textarea
        >
    </x-inputs.group>
</div>

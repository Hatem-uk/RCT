@php $editing = isset($condition) @endphp

<div class="row">
    <x-inputs.group class="col-sm-12">
        <x-inputs.textarea
            name="condition"
            label="Condition"
            required
            >{{ old('condition', ($editing ? $condition->condition : ''))
            }}</x-inputs.textarea
        >
    </x-inputs.group>
</div>

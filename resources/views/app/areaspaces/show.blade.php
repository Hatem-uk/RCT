@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">
                <a href="{{ route('areaspaces.index') }}" class="mr-4"
                    ><i class="icon ion-md-arrow-back"></i
                ></a>
                @lang('crud.areaspaces.show_title')
            </h4>

            <div class="mt-4">
                <div class="mb-4">
                    <h5>@lang('crud.areaspaces.inputs.size')</h5>
                    <span>{{ $areaspace->size ?? '-' }}</span>
                </div>
                <div class="mb-4">
                    <h5>@lang('crud.areaspaces.inputs.price')</h5>
                    <span>{{ $areaspace->price ?? '-' }}</span>
                </div>
            </div>

            <div class="mt-4">
                <a href="{{ route('areaspaces.index') }}" class="btn btn-light">
                    <i class="icon ion-md-return-left"></i>
                    @lang('crud.common.back')
                </a>

                 <a
                    href="{{ route('areaspaces.create') }}"
                    class="btn btn-light"
                >
                    <i class="icon ion-md-add"></i> @lang('crud.common.create')
                </a>
             </div>
        </div>
    </div>
</div>
@endsection

@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="card">
            <div class="card-body">
                {{-- <h4 class="card-title">
                <a href="{{ route('notifications.index') }}" class="mr-4"
                    ><i class="icon ion-md-arrow-back"></i
                ></a>
                @lang('crud.notifications.create_title')
            </h4> --}}
                @if (session('message'))
                    <div class="alert alert-default-info  alert-dismissible fade show" role="alert">
                        {{ session('message') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <x-form method="POST" action="{{ route('sendNotifications.post') }}" class="mt-4"
                    enctype="multipart/form-data">
                    <div class="row">


                        <x-inputs.group class="col-sm-12">
                            <x-inputs.textarea name="title" label="Title"  
                                required>{{ old('title') }}</x-inputs.textarea>
                        </x-inputs.group>

                        <input type="hidden" name="id" value="{{ $id }}">
                        <input type="hidden" name="type" value="{{ $type }}">


                        <x-inputs.group class="col-sm-12">
                            <x-inputs.textarea name="text" label="Text" 
                                required>{{ old('text') }}</x-inputs.textarea>
                        </x-inputs.group>


                        @if ($file)
                            <x-inputs.group class="col-sm-12">
                                <x-inputs.file name="file" label="Upload Document"   />
                            </x-inputs.group>
                        @endif


                    </div>
                    <div class="mt-4">
                        {{-- <a href="{{ route('notifications.index') }}" class="btn btn-light">
                            <i class="icon ion-md-return-left text-primary"></i>
                            @lang('crud.common.back')
                        </a> --}}

                        <button type="submit" class="btn btn-primary float-right">
                            <i class="icon ion-md-save"></i>
                            @lang('crud.common.create')
                        </button>
                    </div>
                </x-form>
            </div>
        </div>
    </div>
@endsection

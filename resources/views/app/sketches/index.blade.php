@extends('layouts.app')

@section('content')
<div class="container">
    <div class="searchbar mt-0 mb-4">
        <div class="row">
            <div class="col-md-6">
                <form>
                    <div class="input-group">
                        <input
                            id="indexSearch"
                            type="text"
                            name="search"
                            placeholder="{{ __('crud.common.search') }}"
                            value="{{ $search ?? '' }}"
                            class="form-control"
                            autocomplete="off"
                        />
                        <div class="input-group-append">
                            <button type="submit" class="btn btn-primary">
                                <i class="icon ion-md-search"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
            <div class="col-md-6 text-right">
                 <a
                    href="{{ route('sketches.create') }}"
                    class="btn btn-primary"
                >
                    <i class="icon ion-md-add"></i> @lang('crud.common.create')
                </a>
             </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div style="display: flex; justify-content: space-between;">
                <h4 class="card-title">@lang('crud.sketches.index_title')</h4>
            </div>

            <div class="table-responsive">
                <table class="table table-borderless table-hover">
                    <thead>
                        <tr>
                            <th class="text-left">
                                    ID

                            </th>
                            <th class="text-left">
                                @lang('crud.sketches.inputs.name')
                            </th>
                            <th class="text-left">
                                @lang('crud.sketches.inputs.image')
                            </th>
                            <th class="text-left">
                                @lang('crud.sketches.inputs.description')
                            </th>

                            <th class="text-center">
                                @lang('crud.common.actions')
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sketches as $sketch)
                        <tr>
                            <td>{{ $sketch->id ?? '-' }}</td>
                            <td>{{ $sketch->name ?? '-' }}</td>
                            <td>
                                <x-partials.thumbnail
                                    src="{{ asset($sketch->image) }}"
                                />
                            </td>
                            <td>{{ $sketch->description ?? '-' }}</td>
                            <td class="text-center" style="width: 134px;">
                                <div
                                    role="group"
                                    aria-label="Row Actions"
                                    class="btn-group"
                                >

                                     <a
                                        href="{{ route('sketches.show', $sketch) }}"
                                    >
                                        <button
                                            type="button"
                                            class="btn btn-info btn-sm"
                                        >
                                            <i class="icon ion-md-eye"></i>
                                        </button>
                                    </a>
                                     <a
                                        href="{{ route('sketches.edit', $sketch) }}"
                                    >
                                        <button
                                            type="button"
                                            class="btn btn-warning btn-sm mb-1"
                                        >
                                            <i class="icon ion-md-create"></i>
                                        </button>
                                    </a>
                                     <form
                                        action="{{ route('sketches.destroy', $sketch) }}"
                                        method="POST"
                                        onsubmit="return confirm('{{ __('crud.common.are_you_sure') }}')"
                                    >
                                        @csrf @method('DELETE')
                                        <button
                                            type="submit"
                                            class="btn btn-danger btn-sm"
                                        >
                                            <i class="icon ion-md-trash"></i>
                                        </button>
                                    </form>
                                 </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5">
                                @lang('crud.common.no_items_found')
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="5">{!! $sketches->render() !!}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

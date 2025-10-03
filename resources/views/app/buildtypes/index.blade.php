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
                    href="{{ route('buildtypes.create') }}"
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
                <h4 class="card-title">@lang('crud.buildtypes.index_title')</h4>
            </div>

            <div class="table-responsive">
                <table class="table table-borderless table-hover">
                    <thead>
                        <tr>
                            <th class="text-left">
                                @lang('crud.buildtypes.inputs.name')
                            </th>
                            <th class="text-right">
                                @lang('crud.buildtypes.inputs.price')
                            </th>
                            <th class="text-center">
                                @lang('crud.common.actions')
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($buildtypes as $buildtype)
                        <tr>
                            <td>{{ $buildtype->name ?? '-' }}</td>
                            <td>{{ $buildtype->price ?? '-' }}</td>
                            <td class="text-center" style="width: 134px;">
                                <div
                                    role="group"
                                    aria-label="Row Actions"
                                    class="btn-group"
                                >
                                     <a
                                        href="{{ route('buildtypes.show', $buildtype) }}"
                                    >
                                        <button
                                            type="button"
                                            class="btn btn-info  mb-1">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </a>
                                     <a
                                        href="{{ route('buildtypes.edit', $buildtype) }}"
                                    >
                                        <button
                                            type="button"
                                            class="btn btn-warning  mb-1">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                    </a>

                                     <form
                                        action="{{ route('buildtypes.destroy', $buildtype) }}"
                                        method="POST"
                                        onsubmit="return confirm('{{ __('crud.common.are_you_sure') }}')"
                                    >
                                        @csrf @method('DELETE')
                                        <button
                                            type="submit"
                                            class="btn btn-danger  ">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                 </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3">
                                @lang('crud.common.no_items_found')
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3">
                                <div class="d-flex justify-content-center">
                                    {!! $buildtypes->links() !!} <!-- Add links for pagination -->
                                </div>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

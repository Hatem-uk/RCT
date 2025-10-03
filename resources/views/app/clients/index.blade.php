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
                            placeholder="البحث"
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
                 <a href="{{ route('clients.create') }}" class="btn btn-primary">
                    <i class="icon ion-md-add"></i> إنشاء
                </a>
             </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div style="display: flex; justify-content: space-between;">
                <h4 class="card-title">قائمة العملاء</h4>
            </div>

            <div class="table-responsive">
                <table class="table table-borderless table-hover">
                    <thead>
                        <tr>
                            <th class="text-left">الاسم</th>
                            <th class="text-left">الصورة</th>
                            <th class="text-left">الوصف</th>
                            <th class="text-center">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($clients as $client)
                        <tr>
                            <td>{{ $client->name ?? '-' }}</td>
                            <td>
                                <x-partials.thumbnail
                                    src="{{ $client->image ? \asset($client->image) : '' }}"
                                />
                            </td>
                            <td>{{ $client->description ?? '-' }}</td>
                            <td class="text-center" style="width: 134px;">
                                <div
                                    role="group"
                                    aria-label="إجراءات الصف"
                                    class="btn-group"
                                >
                                     <a href="{{ route('clients.show', $client) }}">
                                        <button type="button" class="btn btn-info btn-sm mb-1">
                                            <i class="icon ion-md-eye"></i>
                                        </button>
                                    </a>
                                     <a href="{{ route('clients.edit', $client) }}">
                                        <button type="button" class="btn  btn-warning btn-sm mb-1">
                                            <i class="icon ion-md-create"></i>
                                        </button>
                                    </a>

                                     <form
                                        action="{{ route('clients.destroy', $client) }}"
                                        method="POST"
                                        onsubmit="return confirm('هل أنت متأكد؟')"
                                    >
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            <i class="icon ion-md-trash"></i>
                                        </button>
                                    </form>
                                 </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4">لا توجد عناصر</td>
                        </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="4">{!! $clients->render() !!}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

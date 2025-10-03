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
                            placeholder="بحث..."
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
                    href="{{ route('all-app-data.create') }}"
                    class="btn btn-primary"
                >
                    <i class="icon ion-md-add"></i> إنشاء
                </a>
             </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div style="display: flex; justify-content: space-between;">
                <h4 class="card-title">بيانات التطبيق</h4>
            </div>

            <div class="table-responsive">
                <table class="table table-borderless table-hover">
                    <thead>
                        <tr>
                            <th class="text-left">الاسم</th>
                            <th class="text-left">الصورة</th>
                            <th class="text-left">الشروط</th>
                            <th class="text-center">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($allAppData as $appData)
                        <tr>
                            <td>{{ $appData->name ?? '-' }}</td>
                            <td>
                                <x-partials.thumbnail
                                    src="{{ $appData->image ? \asset($appData->image) : '' }}"
                                />
                            </td>
                            <td>{{ $appData->terms ?? '-' }}</td>
                            <td class="text-center" style="width: 134px;">
                                <div
                                    role="group"
                                    aria-label="إجراءات الصف"
                                    class="btn-group"
                                >
                                     <a
                                        href="{{ route('all-app-data.show', $appData) }}"
                                    >
                                        <button
                                            type="button"
                                            class="btn btn-primary mb-1"
                                        >
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </a>

                                     <a
                                        href="{{ route('all-app-data.edit', $appData) }}"
                                    >
                                        <button
                                            type="button"
                                            class="btn btn-warning mb-1"
                                        >
                                            <i class="fas fa-edit"></i>
                                        </button>
                                    </a>
 
                                     <form
                                        action="{{ route('all-app-data.destroy', $appData) }}"
                                        method="POST"
                                        onsubmit="return confirm('هل أنت متأكد؟')"
                                    >
                                        @csrf @method('DELETE')
                                        <button
                                            type="submit"
                                            class="btn btn-danger"
                                        >
                                            <i class="fas fa-trash-alt"></i>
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
                            <td colspan="4">
                                <div class="d-flex justify-content-center">
                                    {!! $allAppData->links() !!}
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

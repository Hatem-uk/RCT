@extends('layouts.app')

@section('content')
<div class="container rtl">
    <div class="searchbar mt-0 mb-4">
        <div class="row">
            <div class="col-md-6">
                <form>
                    <div class="input-group">
                        <input
                            id="indexSearch"
                            type="text"
                            name="search"
                            placeholder="ابحث"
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
                 <a href="{{ route('floors.create') }}" class="btn btn-primary">
                    <i class="icon ion-md-add"></i> إضافة طابق
                </a>
             </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div style="display: flex; justify-content: space-between;">
                <h4 class="card-title">قائمة الطوابق</h4>
            </div>

            <div class="table-responsive">
                <table class="table table-borderless table-hover">
                    <thead>
                        <tr>
                            <th class="text-left">الاسم</th>
                            <th class="text-right">الحجم</th>
                            <th class="text-left">المبنى</th>
                            <th class="text-center">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($floors as $floor)
                        <tr>
                            <td>{{ $floor->name ?? '-' }}</td>
                            <td>{{ $floor->size ?? '-' }}</td>
                            <td>{{ optional($floor->build)->name ?? '-' }}</td>
                            <td class="text-center" style="width: 134px;">
                                <div role="group" aria-label="Row Actions" class="btn-group">
                                     <a href="{{ route('floors.show', $floor) }}">
                                        <button type="button" class="btn btn-info mb-1">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </a>
                                     <a href="{{ route('floors.edit', $floor) }}">
                                        <button type="button" class="btn btn-warning mb-1">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                    </a>
                                     <form action="{{ route('floors.destroy', $floor) }}" method="POST" onsubmit="return confirm('هل أنت متأكد؟')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-danger">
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
                                {!! $floors->links() !!} <!-- Changed render() to links() -->
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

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
                 <a
                    href="{{ route('conditions.create') }}"
                    class="btn btn-primary"
                >
                    <i class="icon ion-md-add"></i> إنشاء جديد
                </a>
             </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div style="display: flex; justify-content: space-between;">
                <h4 class="card-title">قائمة الشروط</h4>
            </div>

            <div class="table-responsive">
                <table class="table table-borderless table-hover">
                    <thead>
                        <tr>
                            <th class="text-left">الشرط</th>
                            <th class="text-center">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($conditions as $condition)
                        <tr>
                            <td>{{ $condition->condition ?? '-' }}</td>
                            <td class="text-center" style="width: 134px;">
                                <div
                                    role="group"
                                    aria-label="Row Actions"
                                    class="btn-group"
                                >
                                     <a
                                        href="{{ route('conditions.show', $condition) }}"
                                    >
                                        <button
                                            type="button"
                                            class="btn btn-info btn-sm mb-1"
                                        >
                                            <i class="icon ion-md-eye"></i>
                                        </button>
                                    </a>
                                      <a
                                        href="{{ route('conditions.edit', $condition) }}"
                                    >
                                        <button
                                            type="button"
                                            class="btn btn-warning btn-sm mb-1"
                                        >
                                            <i class="icon ion-md-create"></i>
                                        </button>
                                    </a>

                                     <form
                                        action="{{ route('conditions.destroy', $condition) }}"
                                        method="POST"
                                        onsubmit="return confirm('هل أنت متأكد؟')"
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
                            <td colspan="2">لم يتم العثور على أي بنود</td>
                        </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="2">{!! $conditions->render() !!}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

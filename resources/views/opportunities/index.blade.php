@extends('layouts.app')

@section('content')
<div class="container">
    <h1>فرص الاستثمار</h1>
    <a href="{{ route('opportunities.create') }}" class="btn btn-primary">إضافة فرصة جديدة</a>
<!-- Alert Message -->
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif
    <table class="table mt-3">
        <thead>
            <tr>
                <th>الرقم</th>
                <th>التصنيف</th>
                <th>الموقع</th>
                <th>السعر الإجمالي</th>
                <th>سعر الفرصة</th>
                <th>عدد الفرص</th>
                <th>النسبة المئوية</th>
                <th>الإجراءات</th>
            </tr>
        </thead>
        <tbody>
            @if($opportunities->isEmpty())
                <tr>
                    <td colspan="7" class="text-center">لا توجد فرص متاحة حالياً.</td>
                </tr>
            @else
                @foreach($opportunities as $opportunity)
                    <tr>
                        <td>{{ $opportunity->id }}</td>
                        <td>{{ $opportunity->name }}</td>
                        <td>{{ $opportunity->location }}</td>
                        <td>{{ $opportunity->total_price }}</td>
                        <td>{{ $opportunity->opportunity_price }}</td>
                        <td>{{ $opportunity->opportunity_count }}</td>
                        <td>%{{ $opportunity->percent_number }}</td>
<td class="actions-column">
    <div class="d-flex justify-content-start align-items-center gap-2">
        <a href="{{ route('opportunities.show', $opportunity->id) }}" class="btn btn-info">
            <i class="fas fa-eye"></i>
        </a>
        <a href="{{ route('opportunities.edit', $opportunity->id) }}" class="btn btn-warning">
            <i class="fas fa-edit"></i>
        </a>
        <form action="{{ route('opportunities.destroy', $opportunity->id) }}" method="POST" class="d-inline-block m-0">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">
                <i class="fas fa-trash-alt"></i>
            </button>
        </form>
    </div>
</td>

           </tr>
                @endforeach
            @endif
        </tbody>
    </table>

    <!-- Pagination Links -->
    <div class="d-flex justify-content-center">
        {{ $opportunities->links() }}
    </div>
</div>



<script>
    document.addEventListener('DOMContentLoaded', function () {
        const deleteButtons = document.querySelectorAll('.delete-button');

        deleteButtons.forEach(button => {
            button.addEventListener('click', function (e) {
                e.preventDefault();

                if (confirm('هل أنت متأكد من أنك تريد حذف هذه الفرصة؟')) {
                    this.closest('form').submit();
                }
            });
        });
    });
</script>

@endsection

<!-- Style for Hover Effect -->
<style>
    .table tbody tr:hover {
        background-color: #f1f1f1; /* اللون الخلفي عند hover */
        cursor: pointer; /* تغيير شكل المؤشر عند المرور */
    }
    .table .btn {
        margin-right: 5px;
    }
    .table .btn i {
        margin-right: 5px;
    }
</style>

@extends('layouts.app')

@section('content')

<div class="container mt-5">
    <!-- Alerts -->
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <a href="{{ route('houses.create') }}" class="btn btn-primary mb-3">
        اضافة عرض عقارى جديد
    </a>

    <div class="row justify-content-center">
        <div class="card-body">
            <table class="table table-hover table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>الصور</th>
                        <th>النوع</th>
                        <th>المساحة</th>
                        <th>المدينة</th>
                        <th>الحى</th>
                        <th>السعر</th>
                        <th>الحالة</th>
                        <th>حالة المستخدم</th>
                        <th>التاريخ</th>
                        <th>الاجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($houses->sortByDesc('created_at') as $house)
                        <tr>
                            <td>{{ $house->id }}</td>
                            <td class="images-column">
                                <img src="{{ asset($house->image1) }}" alt="Image 1" class="img-thumbnail">
                            </td>
                            <td>{{ $house->house_type }}</td>
                            <td>{{ $house->house_space }} sq. ft.</td>
                            <td>{{ $house->city_name }}</td>
                            <td>{{ $house->district_name }}</td>
                            <td>{{ number_format($house->price, 0, '', ',') }}</td>
                            <td>
                                <form action="{{ route('houses.updateStatus', $house->id) }}" method="POST" id="statusForm">
                                    @csrf
                                    <select name="status" id="status" class="form-control" onchange="document.getElementById('statusForm').submit();">
                                        <option value="" disabled {{ $house->status == null ? 'selected' : '' }}>اختر الحالة</option>
                                        <option value="pending" {{ $house->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="approve" {{ $house->status === 'approve' ? 'selected' : '' }}>Approve</option>
                                        <option value="refused" {{ $house->status === 'refused' ? 'selected' : '' }}>Refused</option>
                                    </select>
                                </form>
                            </td>
                            <td>
                                <span class="badge text-{{ $house->user_status === 'approved' ? 'success' : 'danger' }}">
                                    {{ $house->user_status }}
                                </span>
                                <strong>: حالة المستخدم</strong><br>
                                <strong>شروط متفق عليها:</strong> 
                                <span class="{{ $house->agreed_terms ? 'text-success' : 'text-danger' }}">
                                    {{ $house->agreed_terms ? 'نعم' : 'لا' }}
                                </span><br>
                                @if ($house->user_files->isNotEmpty())
                                    <strong>الملفات:</strong>
                                    <ul class="list-unstyled">
                                        @foreach ($house->user_files as $file)
                                            <li>
                                                <a href="{{ asset($file->file_path) }}" target="_blank" class="text-decoration-none text-info">
                                                    {{ basename($file->file_path) }}
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                @else
                                    <em>لا توجد ملفات متاحة</em>
                                @endif
                            </td>
                            <td>{{ $house->created_at->format('d M Y') }}</td>
                            <td class="actions-column">
                                <div class="d-flex align-items-center">
                                    <a href="{{ route('houses.show', $house->id) }}" class="btn btn-primary btn-sm mx-1">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('houses.edit', $house->id) }}" class="btn btn-warning btn-sm mx-1">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="{{ route('sendNotifications', ['id' => $house->id, 'type' => 'houses']) }}" class="btn btn-info btn-sm mx-1">
                                        <i class="fas fa-bell"></i>
                                    </a>
                                    <form action="{{ route('houses.destroy', $house->id) }}" method="POST" class="d-inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm mx-1" onclick="return confirm('Are you sure you want to delete this house?')">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="d-flex justify-content-center">
                {{ $houses->links() }}
            </div>
        </div>
    </div>
</div>

<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

<style>
    .card {
        border-radius: 8px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }
    .navbar-brand {
        font-weight: bold;
    }
    .img-thumbnail {
        max-width: 100px;
        max-height: 100px;
    }
    .badge {
        font-size: 0.75rem;
    }
    .table-hover tbody tr:hover {
        background-color: #f8f9fa;
    }
    .table-bordered {
        border-color: #dee2e6;
    }
    .btn {
        margin-right: 5px;
    }
    .btn i {
        margin-right: 5px;
    }
    .alert {
        margin-bottom: 20px;
        border-radius: 5px;
        font-size: 1rem;
    }
    .alert .btn-close {
        top: 12px;
        right: 15px;
    }
</style>

@endsection

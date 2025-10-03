@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2 class="mb-4">
        شراكة وتعاون - مخططات
    </h2>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="إغلاق"></button>
        </div>
    @endif

    <div class="table-responsive">
        <table class="table table-hover table-bordered">
            <thead>
                <tr>
                    <th>رقم</th>
                    <th>اسم المدينة</th>
                    <th>اسم الحي</th>
                    <th>السعر</th>
                    <th>الموقع</th>
                    <th>الحالة</th>
                    <th>حالة المستخدم</th>
                    <th>التاريخ</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($schemas->sortByDesc('created_at') as $schema)
                    <tr>
                        <td>{{ $schema->id }}</td>
                        <td>{{ $schema->city_name }}</td>
                        <td>{{ $schema->district_name }}</td>
                        <td>
                                    {{ is_numeric($schema->price) ? number_format((float)$schema->price, 0, '.', ',') : 'غير متوفر' }}

                            </td>
                        <td>{{ $schema->location }}</td>
                        <td>
                            <form action="{{ route('formschema.updateStatus', $schema->id) }}" method="POST" id="statusForm">
                                @csrf
                                <!-- Status Dropdown -->
                                <div class="form-group">
                                    <label for="status">الحاله</label>
                                    <select name="status" id="status" class="form-control" onchange="document.getElementById('statusForm').submit();">
                                        <option value="" disabled {{ $schema->status == null ? 'selected' : '' }}>اختر الحالة</option>
                                        <option value="pending" {{ $schema->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="approve" {{ $schema->status == 'approve' ? 'selected' : '' }}>Approve</option>
                                        <option value="refused" {{ $schema->status == 'refused' ? 'selected' : '' }}>Refused</option>
                                    </select>
                                </div>
                            </form>
                        </td>
                        <td>
                            <div class="mb-3">
                                <strong>حالة المستخدم:</strong>
                                <span class="badge
                                    @if($schema->user_status == 'pending')
                                        bg-warning
                                    @elseif($schema->user_status == 'approve')
                                        bg-success
                                    @elseif($schema->user_status == 'refused')
                                        bg-danger
                                    @else
                                        bg-secondary
                                    @endif">
                                    {{ $schema->user_status }}
                                </span>
                            </div>
                            <div class="mb-3">
                                <strong>شروط متفق عليها:</strong>
                                <span class="{{ $schema->agreed_terms ? 'text-success' : 'text-danger' }}">
                                    {{ $schema->agreed_terms ? 'نعم' : 'لا' }}
                                </span>
                            </div>
                            <div class="mb-3">
                                <strong>الملفات:</strong>
                                @if ($schema->user_files->isNotEmpty())
                                    <ul class="list-unstyled">
                                        @foreach ($schema->user_files as $file)
                                            <li class="d-flex justify-content-between align-items-center mb-1">
                                                <a href="{{ asset($file->file_path) }}" target="_blank" class="link-primary">
                                                    {{ basename($file->file_path) }}
                                                </a>
                                                <span class="badge bg-secondary">{{ \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $file->created_at)->diffForHumans() }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                @else
                                    <span class="text-muted">لا توجد ملفات</span>
                                @endif
                            </div>
                        </td>
                        <td>{{ $schema->created_at->format('d M Y') }}</td>
                        <td>
                            <div class="d-flex align-items-center">
                                <!-- View Button -->
                                <a href="{{ route('formschema.show', $schema->id) }}" class="btn btn-info btn-sm mx-1" title="عرض التفاصيل">
                                    <i class="fas fa-eye"></i>
                                </a>
 <a href="{{ route('formschema.edit', $schema->id) }}" class="btn btn-warning btn-sm mx-1">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                <!-- Send Notification Button -->
                                <a href="{{ route('sendNotifications', ['id' => $schema->id, 'type' => 'formschema']) }}" class="btn btn-primary btn-sm mx-1" title="إرسال إشعار">
                                    <i class="fas fa-bell"></i>
                                </a>

                                <!-- Delete Button -->
                                <form action="{{ route('formschema.destroy', $schema->id) }}" method="POST" onsubmit="return confirm('هل أنت متأكد أنك تريد حذف هذا المخطط؟')" style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm mx-1" title="حذف">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Font Awesome Icons -->
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

<!-- Custom CSS for RTL support -->
<style>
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
    .alert-dismissible .btn-close {
        position: absolute;
        right: 10px;
        top: 50%;
        transform: translateY(-50%);
    }
    .user-status-cell strong {
        color: #333;
    }
    .user-status-cell em {
        color: #6c757d;
    }
</style>
@endsection

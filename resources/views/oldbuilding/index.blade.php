@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2 class="mb-4">
        شراكة وتعاون - مبنى قديم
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
                    <th>الرقم التعريفي</th>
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
                @foreach ($oldBuildings->sortByDesc('created_at') as $oldBuilding)
                    <tr>
                        <td>{{ $oldBuilding->id }}</td>
                        <td>{{ $oldBuilding->city_name }}</td>
                        <td>{{ $oldBuilding->district_name }}</td>

                        <td>                             {{ is_numeric($oldBuilding->price) ? number_format((float)$oldBuilding->price, 0, '.', ',') : 'غير متوفر' }}
</td>
                        <td>{{ $oldBuilding->location }}</td>
                        <td>
                            <form action="{{ route('oldBuilding.updateStatus', $oldBuilding->id) }}" method="POST" id="statusForm">
                                @csrf
                                <!-- Status Dropdown -->
                                <div class="form-group">
                                    <label for="status">الحاله</label>
                                    <select name="status" id="status" class="form-control" onchange="document.getElementById('statusForm').submit();">
                                        <option value="" disabled {{ $oldBuilding->status == null ? 'selected' : '' }}>اختر الحالة</option>
                                        <option value="pending" {{ $oldBuilding->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="approve" {{ $oldBuilding->status == 'approve' ? 'selected' : '' }}>Approve</option>
                                        <option value="refused" {{ $oldBuilding->status == 'refused' ? 'selected' : '' }}>Refused</option>
                                    </select>
                                </div>
                            </form>
                                          </td>
                        <td>
                            <strong>حالة المستخدم:</strong>
                            <span class="badge
                                @if($oldBuilding->user_status == 'pending')
                                    bg-warning
                                @elseif($oldBuilding->user_status == 'approve')
                                    bg-success
                                @elseif($oldBuilding->user_status == 'refused')
                                    bg-danger
                                @else
                                    bg-secondary
                                @endif">
                                {{ $oldBuilding->user_status }}
                            </span>
                            <br>
                            <strong>شروط متفق عليها:</strong>
                            <span class="{{ $oldBuilding->agreed_terms ? 'text-success' : 'text-danger' }}">
                                {{ $oldBuilding->agreed_terms ? 'نعم' : 'لا' }}
                            </span>
                            <br>
                            @if ($oldBuilding->user_files->isNotEmpty())
                                <strong>الملفات:</strong>
                                <ul class="list-unstyled">
                                    @foreach ($oldBuilding->user_files as $file)
                                        <li>
                                            <a href="{{ asset($file->file_path) }}" target="_blank" class="link-primary">
                                                {{ $file->file_path }}
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            @else
                                <em>لا توجد ملفات متاحة</em>
                            @endif
                        </td>
                        <td>{{ $oldBuilding->created_at->format('d M Y') }}</td>
                        <td>
                            <div class="d-flex align-items-center">
                                <a href="{{ route('oldbuildings.show', $oldBuilding->id) }}" class="btn btn-primary btn-sm mx-1" title="عرض التفاصيل">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('sendNotifications', ['id' => $oldBuilding->id, 'type' => 'oldbuilding']) }}" class="btn btn-info btn-sm mx-1" title="إرسال إشعار">
                                    <i class="fas fa-bell"></i>
                                </a>
                                <form action="{{ route('oldbuildings.destroy', $oldBuilding->id) }}" method="POST" onsubmit="return confirm('هل أنت متأكد أنك تريد حذف هذا المبنى القديم؟')" style="display:inline-block;">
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

<!-- Custom CSS -->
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
    .alert-dismissible .btn-close {
        position: absolute;
        right: 10px;
        top: 50%;
        transform: translateY(-50%);
    }
</style>
@endsection

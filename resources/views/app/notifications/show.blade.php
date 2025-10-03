@extends('layouts.app')

@section('content')
    <div class="container mt-5" id="printable-area" dir="rtl">
        <div class="row">
            <div class="col-md-8">
                <div class="card mb-4">
                    <div class="card-header bg-secondary text-white">
                        <h2 class="card-title mb-0" style="text-align: center;">تفاصيل الإشعار</h2>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <p class="mb-1" style="text-align: right;"><strong>العنوان:</strong> {{ $notificationData->title }}</p>
<p class="mb-1" style="text-align: right;"><strong>التاريخ:</strong> 
    {{ \Carbon\Carbon::parse($notification->created_at)->format('l, d M Y') }}
</p>


<p class="mb-1" style="text-align: right;"><strong>مكان الاشعار:</strong> {{ $notificationData->type ?? 'غير متوفر' }}</p>
                            </div>
                        </div>
                        <hr>
                        <div class="mb-3" style="text-align: right;">
                            <p><strong>الرسالة:</strong></p>
                            <p>{{ $notificationData->message }}</p>
                        </div>
                    </div>
                </div>

                @if($user_files || $admin_files)
                    <div class="card mb-4">
                        <div class="card-header bg-secondary text-white">
                            <h2 class="card-title mb-0" style="text-align: right;">الملفات</h2>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                @if ($user_files)
                                    <div class="col-md-12 mb-3">
                                        <h4 class="mb-3" style="text-align: right;">ملفات المستخدم</h4>
                                        <ul class="list-group">
                                            @foreach($user_files as $file)
                                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                                    <span style="max-width: 70%;" class="text-truncate">{{ basename($file->file_path) }}</span>
                                                    <a href="{{ asset($file->file_path) }}" class="btn btn-primary btn-sm" download>تحميل</a>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                @if ($admin_files)
                                    <div class="col-md-12 mb-3">
                                        <h4 class="mb-3" style="text-align: right;">ملفات المسؤول</h4>
                                        <ul class="list-group">
                                            @foreach($admin_files as $file)
                                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                                    <span style="max-width: 70%;" class="text-truncate">{{ basename($file->file_path) }}</span>
                                                    <a href="{{ asset($file->file_path) }}" class="btn btn-primary btn-sm" download>تحميل</a>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @else
                    <div class="alert alert-warning">
                        <p class="mb-0" style="text-align: right;">لا توجد ملفات متاحة.</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Print Button -->
        <div class="text-center mt-4">
            <button class="btn btn-secondary" onclick="printPage()">طباعة</button>
        </div>
    </div>

    <script>
        function printPage() {
            window.print();
        }
    </script>

    <style>
        .card {
            border: 1px solid #dee2e6; /* Light Gray */
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s ease-in-out;
        }
        .card:hover {
            transform: translateY(-5px); /* Hover effect */
        }
        .card-header {
            background-color: #20262f; /* Dark Slate Gray */
            border-bottom: none;
            border-radius: 10px 10px 0 0;
            padding: 1.25rem 1.5rem; /* Increased padding */
            text-align: right;
        }
        .card-body {
            padding: 1.5rem;
            text-align: right;
        }
        .btn-primary {
            background-color: #3fa0a1; /* Ocean Green */
            border-color: #3fa0a1;
            padding: 0.5rem 1rem; /* Adjusted button padding */
            transition: background-color 0.3s ease, border-color 0.3s ease, box-shadow 0.3s ease;
        }
        .btn-primary:hover {
            background-color: #1f2630; /* Dark Blue-Gray */
            border-color: #1f2630;
        }
        .img-fluid {
            max-width: 100%;
            height: auto;
            border-radius: 8px;
            transition: transform 0.3s ease;
        }
        .rounded {
            border-radius: 8px;
        }

        @media print {
            .btn-secondary, .btn-primary {
                display: none; /* Hide buttons during print */
            }
            .container {
                margin: 0;
                padding: 0;
            }
            #printable-area {
                page-break-after: always;
            }
        }
    </style>
@endsection

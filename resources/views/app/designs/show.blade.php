@extends('layouts.app')

@section('content')
    <div class="container mt-5" id="printable-area" dir="rtl">
        <div class="row">
            <div class="col-md-8">
                <div class="card mb-4">
                    <div class="card-header bg-secondary text-white">
                        <h2 class="card-title mb-0" style="text-align: center;" dir="rtl">تفاصيل التصميم</h2>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <p class="mb-1" style="text-align: right;"><strong>اسم التصميم:</strong> {{ $design->name }}</p>
                                <p class="mb-1" style="text-align: right;"><strong>السعر:</strong> {{ $design->price }}</p>
                            </div>
                        </div>
                        <hr>
                        <div class="mb-3" style="text-align: right;">
                            <p><strong>الوصف:</strong></p>
                            <p>{{ $design->description }}</p>
                        </div>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-header bg-secondary text-white">
                        <h2 class="card-title mb-0" style="text-align: right;">الصور</h2>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            @if ($design->image)
                                <div class="col-md-3 mb-3">
                                    <img src="{{ asset($design->image) }}" alt="الصورة الرئيسية" class="img-fluid rounded shadow">
                                    <a href="{{ asset($design->image) }}" download class="btn btn-primary btn-sm mt-2">تحميل الصورة الرئيسية</a>
                                </div>
                            @endif
                            @if ($design->image1)
                                <div class="col-md-3 mb-3">
                                    <img src="{{ asset($design->image1) }}" alt="صورة 1" class="img-fluid rounded shadow">
                                    <a href="{{ asset($design->image1) }}" download class="btn btn-primary btn-sm mt-2">تحميل الصورة 1</a>
                                </div>
                            @endif
                            @if ($design->image2)
                                <div class="col-md-3 mb-3">
                                    <img src="{{ asset($design->image2) }}" alt="صورة 2" class="img-fluid rounded shadow">
                                    <a href="{{ asset($design->image2) }}" download class="btn btn-primary btn-sm mt-2">تحميل الصورة 2</a>
                                </div>
                            @endif
                            @if ($design->image3)
                                <div class="col-md-3 mb-3">
                                    <img src="{{ asset($design->image3) }}" alt="صورة 3" class="img-fluid rounded shadow">
                                    <a href="{{ asset($design->image3) }}" download class="btn btn-primary btn-sm mt-2">تحميل الصورة 3</a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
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
        .status-pending {
            color: #ff6347; /* Tomato */
        }
        .status-approved {
            color: #3cb371; /* MediumSeaGreen */
        }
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
        .btn-primary:focus {
            box-shadow: 0 0 0 0.2rem rgba(63, 160, 161, 0.5); /* Lighter Ocean Green */
        }
        .btn-secondary {
            background-color: #6c757d; /* Gray */
            border-color: #6c757d;
        }
        .btn-secondary:hover {
            background-color: #5a6268; /* Darker Gray */
            border-color: #545b62;
        }
        .img-fluid {
            max-width: 100%;
            height: auto;
            border-radius: 8px;
            transition: transform 0.3s ease;
        }
        .img-fluid:hover {
            transform: scale(1.05); /* Image zoom effect on hover */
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
            .img-fluid {
                max-width: 100%; /* Ensure images are scaled correctly for print */
            }
        }
    </style>
@endsection

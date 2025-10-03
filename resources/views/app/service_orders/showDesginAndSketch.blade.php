@extends('layouts.app')

@section('content')
    <div class="container mt-5" id="printable-area" dir="rtl">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <!-- تفاصيل الطلب -->
                <div class="card mb-4">
                    <div class="card-header bg-secondary text-white text-center">
                        <h2 class="card-title mb-0">تفاصيل الطلب</h2>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <p><strong>العميل:</strong> {{ optional($order->user)->name ?? '-' }}</p>
                                <p><strong>التكلفة:</strong> {{ $order->cost }}</p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>الموافقة على الشروط:</strong>
                                    <span class="{{ $order->agreed_terms ? 'text-success' : 'text-danger' }}">
                                        {{ $order->agreed_terms ? 'نعم' : 'لا' }}
                                    </span>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- تفاصيل التصميم أو المخطط -->
                <div class="card mb-4">
                    <div class="card-header bg-secondary text-white text-center">
                        <h2 class="card-title mb-0">تفاصيل التصميم / المخطط</h2>
                    </div>
                    <div class="card-body">
                        <p><strong>الإسم:</strong> {{ $design->name ?? $sketch->name ?? '-' }}</p>
                        <p><strong>الوصف:</strong> {{ $design->description ?? $sketch->description ?? '-' }}</p>
                        <p><strong>السعر:</strong> {{ $design->price ?? $sketch->price ?? '-' }}</p>
                    </div>
                </div>

                <!-- الصور والملفات -->
                <div class="card mb-4">
                    <div class="card-header bg-secondary text-white text-center">
                        <h2 class="card-title mb-0">الصور والملفات</h2>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            @php
                                $images = $design && $design->image ? [$design->image, $design->image1, $design->image2, $design->image3]
                                                                    : ($sketch ? [$sketch->image, $sketch->image1, $sketch->image2, $sketch->image3] : []);
                            @endphp

                            @foreach ($images as $image)
                                @if ($image)
                                    <div class="col-md-3 mb-3">
                                        <img src="{{ asset($image) }}" alt="صورة" class="img-fluid rounded shadow">
                                        <a href="{{ asset($image) }}" download class="btn btn-primary btn-sm d-block mt-2 text-center">تحميل الصورة</a>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- زر الطباعة -->
                <div class="text-center mt-4">
                    <button class="btn btn-secondary px-4 py-2" onclick="printPage()">طباعة</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function printPage() {
            window.print();
        }
    </script>

    <style>
        .container {
            direction: rtl;
            text-align: right;
        }
        .card {
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            border: none;
        }
        .card-title {
            text-align: center;
            font-size: 1.4rem;
        }
        .btn-primary {
            background-color: #3fa0a1;
            border-color: #3fa0a1;
        }
        .btn-primary:hover {
            background-color: #1f2630;
            border-color: #1f2630;
        }
        .img-fluid {
            max-width: 100%;
            border-radius: 8px;
            transition: transform 0.3s ease-in-out;
        }
        .img-fluid:hover {
            transform: scale(1.05);
        }
        .text-success {
            font-weight: bold;
        }
        .text-danger {
            font-weight: bold;
        }
        @media print {
            .btn-secondary, .btn-primary {
                display: none;
            }
        }
    </style>
@endsection

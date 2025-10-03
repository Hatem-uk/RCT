@extends('layouts.app')

@section('content')
    @php
        use App\Models\Preferable;
        use App\Models\DesignAndSketch;
        use App\Models\SketchAndDesign;
    @endphp

    <div class="container mt-5" id="printable-area" dir="rtl">
        <div class="row">
            <div class="col-md-8">
                <div class="card mb-4">
                    <div class="card-header bg-secondary text-white">
                        <h2 class="card-title mb-0 text-center" dir="rtl">تفاصيل الطلب</h2>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <strong>رقم الهوية:</strong> {{ $order->service_user->cardNumber ?? '-' }} <br>
                                <strong>المساحة:</strong> {{ $order->service_user->space ?? '-' }} <br>
                                <strong>المدينة:</strong> {{ $order->service_user->city ?? '-' }} <br>
                                <strong>الشارع:</strong> {{ $order->service_user->street ?? '-' }} <br>
                                <strong>الموقع:</strong> 
                                @if ($order->service_user->location)
                                    <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($order->service_user->location) }}" target="_blank">{{ $order->service_user->location }}</a>
                                @else
                                    -
                                @endif
                                <br>
                            </div>
                            <div class="col-md-4">
                                <strong>الدولة:</strong> {{ $order->service_user->country ?? '-' }} <br>
                                <strong>الحالة:</strong> {{ $order->service_user->status ?? '-' }} <br>
                                <strong>تاريخ الإنشاء:</strong> {{ $order->service_user->created_at ?? '-' }} <br>
                                <strong>تاريخ التحديث:</strong> {{ $order->service_user->updated_at ?? '-' }} <br>
                                <p class="mb-1 text-right text-success"><strong class="text-dark">الموافقة على الشروط</strong>
                                    <span class="{{ $order->agreed_terms ? 'text-success' : 'text-danger' }}">
                                        {{ $order->agreed_terms ? 'نعم' : 'لا' }}
                                    </span>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-header bg-secondary text-white">
                        <h2 class="card-title mb-0 text-right">الصور والملفات</h2>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            @if ($order->service_user->image1)
                                <div class="col-md-4 mb-3">
                                    <img src="{{ asset($order->service_user->image1) }}" alt="صورة فحص التربه"
                                         class="img-fluid rounded shadow">
                                    <a href="{{ asset($order->service_user->image1) }}" download
                                       class="btn btn-primary btn-sm mt-2">تحميل فحص التربة</a>
                                </div>
                            @endif
                            @if ($order->service_user->image2)
                                <div class="col-md-4 mb-3">
                                    <img src="{{ asset($order->service_user->image2) }}" alt="السجل التجارى"
                                         class="img-fluid rounded shadow">
                                    <a href="{{ asset($order->service_user->image2) }}" download
                                       class="btn btn-primary btn-sm mt-2">تحميل السجل التجارى</a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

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
        .status-pending { color: #ff6347; }
        .status-approved { color: #3cb371; }
        .card {
            border: 1px solid #dee2e6;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s ease-in-out;
        }
        .card:hover { transform: translateY(-5px); }
        .card-header {
            background-color: #20262f;
            border-bottom: none;
            border-radius: 10px 10px 0 0;
            padding: 1.25rem 1.5rem;
            text-align: right;
        }
        .card-body { padding: 1.5rem; text-align: right; }
        .btn-primary {
            background-color: #3fa0a1;
            border-color: #3fa0a1;
            padding: 0.5rem 1rem;
            transition: all 0.3s ease;
        }
        .btn-primary:hover { background-color: #1f2630; border-color: #1f2630; }
        .btn-primary:focus { box-shadow: 0 0 0 0.2rem rgba(63, 160, 161, 0.5); }
        .btn-secondary { background-color: #6c757d; border-color: #6c757d; }
        .btn-secondary:hover { background-color: #5a6268; border-color: #545b62; }
        .img-fluid {
            max-width: 100%;
            height: auto;
            border-radius: 8px;
            transition: transform 0.3s ease;
        }
        .img-fluid:hover { transform: scale(1.05); }
        .rounded { border-radius: 8px; }
        @media print {
            .btn-secondary, .btn-primary { display: none; }
            .container { margin: 0; padding: 0; }
            #printable-area { page-break-after: always; }
            .img-fluid { max-width: 100%; }
        }
    </style>
@endsection

@extends('layouts.app')

@section('content')
   @php
        use App\Models\Preferable;
        use App\Models\DesignAndSketch;
        use App\Models\SketchAndDesign;
    @endphp
  @php
                                    $designSketch = DesignAndSketch::where('orderNumber', $order->number)->first();
                                    $sketchAndDesign = SketchAndDesign::where('orderNumber', $order->number)->first();
                                    $designSketchID = $designSketch ? $designSketch->design_id : '-';
                                    $sketchID = $sketchAndDesign ? $sketchAndDesign->sketch_id : '-';
                                    $preferable = Preferable::where('orderNumber', $order->number)->first();
                                    $preferableId = $preferable ? $preferable->file : '-';
                                @endphp
    <div class="container mt-5" id="printable-area" dir="rtl">
        <div class="row">
            <div class="col-md-8">
                <div class="card mb-4">
                    <div class="card-header bg-secondary text-white">
                        <h2 class="card-title mb-0" style="text-align: center;" dir="rtl">تفاصيل الطلب</h2>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <p class="mb-1" style="text-align: right;"><strong>الأسم:</strong> {{ optional($order->product)->name ?? '-' }}</p>
                                <p class="mb-1" style="text-align: right;"><strong>رقم الطلب:</strong> {{ $order->number }}</p>
                                <p class="mb-1" style="text-align: right;"><strong>رقم التواصل:</strong>  {{ optional($order->user)->phone ?? '-' }}</p>
                                <p style="text-align: right; color: {{ $order->identity_number ? 'black' : 'red' }};">
                                    <strong>رقم الهوية :</strong>
                                    {{ $order->identity_number ?? 'غير متوفر' }}
                                </p>

                                <p style="text-align: right; color: {{ $order->client_birth ? 'black' : 'red' }};">
                                    <strong>تاريخ الميلاد :</strong>
                                    {{ $order->client_birth ?? 'غير متوفر' }}
                                </p>

                                <p class="mb-1" style="text-align: right;"><strong>التكلفة:</strong> {{ $order->cost }}   </p>
                                <p class="mb-1" style="text-align: right;"><strong>الحالة:</strong>
                                    <span class="status-{{ $order->status }}">{{ $order->status }}</span>
                                </p>
                                <p class="mb-1" style="text-align: right;"><strong>الاتفاق:</strong> {{ $order->agreement ? 'موجود' : 'غير موجود' }}</p>
                            </div>
                            <div class="col-md-4">
                                <p class="mb-1" style="text-align: right;"><strong>الموقع:</strong>
                                    <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($order->location) }}" target="_blank" class="text-primary">
                                        {{ $order->location }}
                                    </a>
                                </p>
                                <p class="mb-1" style="text-align: right;"><strong>المساحة:</strong> {{ $order->area }}</p>

                                <p class="mb-1 " style="text-align: right;"><strong>يوجد مسبح:</strong>

                                       <span class="{{ $order->has_pool ? 'text-success' : 'text-danger' }}">           {{ $order->has_pool ? 'نعم' : 'لا' }}   </span>
                                </p>
                            </div>
                         <div class="col-md-4">
                              <p class="mb-1" style="text-align: right;  "><strong style="color:black">
                                نوع البناء :
                                 </strong> {{ optional($order->buildtype)->name ?? '-' }}</p>

                                  <p class="mb-1" style="text-align: right;  "><strong style="color:black">
                                الية البناء :
                                 </strong> {{ optional($order->build)->name ?? '-' }}</p>

                                  <p class="mb-1" style="text-align: right;  "><strong style="color:black">
                                فلل او عمائر :
                                 </strong> {{ $order->main_type ?? '-' }}</p>

                                  <p class="mb-1" style="text-align: right; "><strong style="color:black">
                                التصميم
                                 </strong> {{ $designSketchID }}</p>
                                 <p class="mb-1" style="text-align: right;  "><strong style="color:black">
                                المخطط
                                 </strong> {{ $sketchID }}</p>

                                 <p class="mb-1" style="text-align: right; color:green"><strong style="color:black">
                                الموافقة على الشروط
                                 </strong>

                     <span class="{{ $order->agreed_terms ? 'text-success' : 'text-danger' }}">{{ $order->agreed_terms ? 'نعم' : 'لا' }}</span>

                                 </p>

                              </div>
                        </div>
                        <!--<hr>-->
                        <!--<div class="mb-3" style="text-align: right;">-->
                        <!--    <p><strong>وصف إضافي:</strong></p>-->
                        <!--    <p>{{ $order->description }}</p>-->
                        <!--</div>-->
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-header bg-secondary text-white">
                        <h2 class="card-title mb-0" style="text-align: right;">الصور والملفات</h2>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            @if ($order->landcheckimage)
                                <div class="col-md-4 mb-3">
                                    <img src="{{ asset($order->landcheckimage) }}" alt="صورة فحص التربه" class="img-fluid rounded shadow">
                                    <a href="{{ asset($order->landcheckimage) }}" download class="btn btn-primary btn-sm mt-2">تحميل  فحص التربة</a>
                                </div>
                            @endif
                            @if ($order->electronicimage)
                                <div class="col-md-4 mb-3">
                                    <img src="{{ asset($order->electronicimage) }}" alt="الصك الإلكتروني" class="img-fluid rounded shadow">
                                    <a href="{{ asset($order->electronicimage) }}" download class="btn btn-primary btn-sm mt-2">تحميل الصك الإلكتروني</a>
                                </div>
                            @endif
                            @if ($order->nationalidimage)
    <div class="col-md-4 mb-3">
        <img src="{{ asset($order->nationalidimage) }}" alt="السجل التجارى" class="img-fluid rounded shadow">
        <a href="{{ asset($order->nationalidimage) }}" download class="btn btn-primary btn-sm mt-2">تحميل السجل التجارى</a>
    </div>
@else
    <div class="d-none"></div> <!-- This hides the block if there is no image -->
@endif

                        </div>
                    </div>
                </div>
            </div>

            <!--<div class="col-md-4">-->
            <!--    <div class="card mb-4">-->
                    <!--<div class="card-header bg-secondary text-white">-->
                    <!--    <h2 class="card-title mb-0" style="text-align: right;">ملفات إضافية</h2>-->
                    <!--</div>-->
                    <!--<div class="card-body" style="text-align: right;">-->
                    <!--    @foreach($order->admin_files as $file)-->
                    <!--        <p class="mb-1"><strong>ملف من الإدارة:</strong> <a href="{{ asset($file->path) }}"   class="btn btn-primary btn-sm">تحميل</a></p>-->
                    <!--    @endforeach-->
                    <!--    @foreach($order->user_files as $file)-->
                    <!--        <p class="mb-1"><strong>ملف من المستخدم:</strong> <a href="{{ asset($file->path) }}" download class="btn btn-primary btn-sm">تحميل</a></p>-->
                    <!--    @endforeach-->
                    <!--</div>-->
            <!--    </div>-->
            <!--</div>-->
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

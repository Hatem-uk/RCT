@extends('layouts.app')

@section('content')
    <div class="container mt-5" id="printable-area" dir="rtl">
        <div class="row">
            <div class="col-md-8">
                <div class="card mb-4">
                    <div class="card-header bg-secondary text-white">
                        <h2 class="card-title mb-0" style="text-align: center;" dir="rtl">تفاصيل العقار</h2>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <p class="mb-1" style="text-align: right;"><strong>نوع العقار:</strong> {{ $house->house_type }}</p>
                                <p class="mb-1" style="text-align: right;"><strong>مساحة العقار:</strong> {{ $house->house_space  }}   </p>
                                <p class="mb-1" style="text-align: right;"><strong>اسم المدينة:</strong> {{ $house->city_name }}</p>
                                <p class="mb-1" style="text-align: right;"><strong>اسم الحي:</strong> {{ $house->district_name }}</p>
                                <p class="mb-1" style="text-align: right;">
  <p class="mb-1" style="text-align: right;">
    <strong>رقم التواصل:</strong>  
    <a href="javascript:void(0);" onclick="showContactOptions()" style="color: #007bff; text-decoration: underline; cursor: pointer;">
        {{ $house->client_phone ?? '-' }}
    </a>
</p>

<!-- Hidden buttons that will appear when clicking on the phone number -->
<div id="contactOptions" style="display: none; text-align: right;">
    <a href="https://wa.me/{{ $house->client_phone ?? '-' }}" target="_blank" class="btn btn-custom btn-custom2" style="margin-right: 10px;">
        <i class="fab fa-whatsapp"></i> 
    </a>
    <a href="tel:{{ $house->client_phone ?? '-' }}" class="btn btn-custom btn-custom1">
        <i class="fas fa-phone-alt"></i> 
    </a>
</div>

<style>
.btn-custom1{
            background-color: #007bff; /* Base background color */

}
.btn-custom2{
            background-color:green; /* Base background color */

}
    .btn-custom {
        border: none; /* Remove default button border */
        border-radius: 5px; /* Rounded corners */
        padding: 8px 12px; /* Consistent padding */
        transition: background-color 0.3s ease, transform 0.3s ease;
        display: inline-flex; /* Ensure buttons are inline and flex to align icon */
        align-items: center; /* Center icons vertically */
        font-size: 14px; /* Adjust font size for consistency */
        color: white; /* Set text color to white */
        text-decoration: none; /* Remove underline */
    }

    .btn-custom:hover {
        transform: scale(1.05); /* Slight scale effect on hover */
     }
</style>

<!-- JavaScript to toggle the display of contact options -->
<script>
    function showContactOptions() {
        var contactDiv = document.getElementById("contactOptions");
        contactDiv.style.display = (contactDiv.style.display === "none") ? "block" : "none";
    }
</script>

                            </div>
                            <div class="col-md-6">
<p class="mb-1" style="text-align: right;">
    <strong>السعر:</strong> {{ number_format($house->price, 0, '', ',') }}
</p>
                                <p class="mb-1" style="text-align: right;"><strong>الحالة:</strong> 
                                    <span class="status-{{ $house->status }}">{{ $house->status }}</span>
                                </p>
                                <strong style="text-align: right;">الموقع:</strong>
                                  <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($house->location) }}" target="_blank" class="text-primary">
                    {{ $house->location }}
                </a>
                            </div>
                        </div>
                        <hr>
                        <div class="mb-3" style="text-align: right;">
                            <p><strong>الوصف:</strong></p>
                            <p>{{ $house->description }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="card mb-4">
                    <div class="card-header bg-secondary text-white">
                        <h2 class="card-title mb-0" style="text-align: right;">الصور</h2>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            @if ($house->image1)
                                <div class="col-md-3 mb-3">
                                    <img src="{{ asset($house->image1) }}" alt="صورة 1" class="img-fluid rounded shadow">
                                    <a href="{{ asset($house->image1) }}" download class="btn btn-primary btn-sm mt-2">تحميل الصورة 1</a>
                                </div>
                            @endif
                            @if ($house->image2)
                                <div class="col-md-3 mb-3">
                                    <img src="{{ asset($house->image2) }}" alt="صورة 2" class="img-fluid rounded shadow">
                                    <a href="{{ asset($house->image2) }}" download class="btn btn-primary btn-sm mt-2">تحميل الصورة 2</a>
                                </div>
                            @endif
                            @if ($house->image3)
                                <div class="col-md-3 mb-3">
                                    <img src="{{ asset($house->image3) }}" alt="صورة 3" class="img-fluid rounded shadow">
                                    <a href="{{ asset($house->image3) }}" download class="btn btn-primary btn-sm mt-2">تحميل الصورة 3</a>
                                </div>
                            @endif
                            @if ($house->image4)
                                <div class="col-md-3 mb-3">
                                    <img src="{{ asset($house->image4) }}" alt="صورة 4" class="img-fluid rounded shadow">
                                    <a href="{{ asset($house->image4) }}" download class="btn btn-primary btn-sm mt-2">تحميل الصورة 4</a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card mb-4">
                    <div class="card-header bg-secondary text-white">
                        <h2 class="card-title mb-0" style="text-align: right;">الملفات</h2>
                    </div>
                    <div class="card-body" style="text-align: right;">
                        <p class="mb-1"><strong>ملف الهوية:</strong> <a href="{{ asset($house->identity) }}" download class="btn btn-primary btn-sm">تحميل</a></p>
                        <p class="mb-1"><strong>ملف الصك الإلكتروني:</strong> <a href="{{ asset($house->electronic_instrument) }}" download class="btn btn-primary btn-sm">تحميل</a></p>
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

@extends('layouts.app')

@section('content')
<div class="container mt-5" dir="rtl">
    <div class="card mb-4">
        <div class="card-header bg-secondary text-white">
            <h2 class="card-title mb-0" style="text-align: center;">تفاصيل المبنى القديم</h2>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-6">
                    <p class="mb-1" style="text-align: right;"><strong>رقم المبنى:</strong> {{ $oldBuilding->id }}</p> 
<p class="mb-1" style="text-align: right;">
    <strong>رقم التواصل:</strong>  
    <a href="javascript:void(0);" onclick="showContactOptions()">{{ optional($oldBuilding->user)->phone ?? '-' }}</a>
</p>

<!-- Hidden buttons that will appear when clicking on the phone number -->
<div id="contactOptions" style="display: none; text-align: right;">
    <a href="https://wa.me/{{ optional($oldBuilding->user)->phone }}" target="_blank" class="btn btn-success btn-sm" style="margin-right: 10px;">
        <i class="fab fa-whatsapp"></i>
    </a>
    <a href="tel:{{ optional($oldBuilding->user)->phone }}" class="btn btn-primary btn-sm">
        <i class="fas fa-phone-alt"></i>
    </a>
</div>

<!-- JavaScript to toggle the display of contact options -->
<script>
    function showContactOptions() {
        var contactDiv = document.getElementById("contactOptions");
        if (contactDiv.style.display === "none") {
            contactDiv.style.display = "block";
        } else {
            contactDiv.style.display = "none";
        }
    }
</script>
                    <p class="mb-1" style="text-align: right;"><strong>المدينة:</strong> {{ $oldBuilding->city_name }}</p>
                    <p class="mb-1" style="text-align: right;"><strong>الحي:</strong> {{ $oldBuilding->district_name }}</p>
                </div>
                <div class="col-md-6">
<p class="mb-1" style="text-align: right;">
    <strong>السعر:</strong>
   {{ is_numeric($oldBuilding->price) ? number_format((float)$oldBuilding->price, 0, '.', ',') : 'غير متوفر' }}
   </p>
                    <p class="mb-1" style="text-align: right;"><strong>الحالة:</strong> {{ ucfirst($oldBuilding->status) }}</p>
                    <p style="text-align: right;"><strong>الموقع:</strong>
                        <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($oldBuilding->location) }}" target="_blank" class="text-primary">
                            {{ $oldBuilding->location }}
                        </a>
                    </p>    
                </div>
            </div>
            <hr>
            <div class="mb-3" style="text-align: right;">
                <p><strong>ملف الهوية:</strong> <a href="{{ asset($oldBuilding->identity) }}" target="_blank" class="btn btn-primary btn-sm">عرض الملف</a></p>
                <p><strong>ملف الصك الإلكتروني:</strong> <a href="{{ asset($oldBuilding->electronic_instrument) }}" target="_blank" class="btn btn-primary btn-sm">عرض الملف</a></p>
            </div>
            <div class="text-center mt-4">
                <a href="{{ route('oldbuildings.index') }}" class="btn btn-secondary" style="text-align: right;">العودة</a>
            </div>
        </div>
    </div>
</div>

<!-- CSS to match the previous design -->
<style>
    .card {
        border: 1px solid #dee2e6;
        border-radius: 10px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        transition: transform 0.2s ease-in-out;
    }
    .card:hover {
        transform: translateY(-5px);
    }
    .card-header {
        background-color: #20262f;
        border-bottom: none;
        border-radius: 10px 10px 0 0;
        padding: 1.25rem 1.5rem;
        text-align: center;
    }
    .card-body {
        padding: 1.5rem;
    }
    .btn-primary {
        background-color: #3fa0a1;
        border-color: #3fa0a1;
        transition: background-color 0.3s ease, border-color 0.3s ease, box-shadow 0.3s ease;
    }
    .btn-primary:hover {
        background-color: #1f2630;
        border-color: #1f2630;
    }
    .btn-primary:focus {
        box-shadow: 0 0 0 0.2rem rgba(63, 160, 161, 0.5);
    }
    .btn-secondary {
        background-color: #6c757d;
        border-color: #6c757d;
    }
    .btn-secondary:hover {
        background-color: #5a6268;
        border-color: #545b62;
    }
</style>
@endsection

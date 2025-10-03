@extends('layouts.app')

@section('content')
    <div class="container mt-5" dir="rtl" style="text-align: right;">
        <h1>إضافة منزل</h1>

        @if (session('alert'))
            <div class="alert alert-{{ session('alert.type') }} alert-dismissible fade show" role="alert">
                <strong>{{ session('alert.title') }}</strong> {{ session('alert.message') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <form action="{{ route('houses.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label for="identity" class="form-label">ملف الهوية</label>
                <input type="file" class="form-control" id="identity" name="identity" required>
            </div>

            <div class="mb-3">
                <label for="electronic_instrument" class="form-label">ملف الصك الإلكتروني</label>
                <input type="file" class="form-control" id="electronic_instrument" name="electronic_instrument" required>
            </div>

            <div class="mb-3">
                <label for="house_type_ar" class="form-label">نوع العقار (بالعربية)</label>
                <select class="form-control" id="house_type_ar" name="house_type_ar" required>
                    <option value="سكنى">سكنى</option>
                    <option value="تجارى">تجارى</option>
                </select>
            </div>


            <div class="mb-3">
                <label for="house_type_en" class="form-label">نوع العقار (بالإنجليزية)</label>

                    <select class="form-control" id="house_type_en" name="house_type_en" required>
                        <option value="Residential">Residential</option>
                        <option value="Commercial">Commercial</option>
                    </select>
                </div>



            <div class="mb-3">
                <label for="client_phone" class="form-label">رقم التواصل </label>
                <input type="text" class="form-control" id="client_phone" name="client_phone" required>
            </div>

            <div class="mb-3">
                <label for="house_name_ar" class="form-label">اسم المنزل (بالعربية)</label>
                <input type="text" class="form-control" id="house_name_ar" name="house_name_ar" required>
            </div>

            <div class="mb-3">
                <label for="house_name_en" class="form-label">اسم المنزل (بالإنجليزية)</label>
                <input type="text" class="form-control" id="house_name_en" name="house_name_en" required>
            </div>

            <div class="mb-3">
                <label for="city_name_ar" class="form-label">اسم المدينة (بالعربية)</label>
                <input type="text" class="form-control" id="city_name_ar" name="city_name_ar" required>
            </div>

            <div class="mb-3">
                <label for="city_name_en" class="form-label">اسم المدينة (بالإنجليزية)</label>
                <input type="text" class="form-control" id="city_name_en" name="city_name_en" required>
            </div>

            <div class="mb-3">
                <label for="district_name_ar" class="form-label">اسم الحي (بالعربية)</label>
                <input type="text" class="form-control" id="district_name_ar" name="district_name_ar" required>
            </div>

            <div class="mb-3">
                <label for="district_name_en" class="form-label">اسم الحي (بالإنجليزية)</label>
                <input type="text" class="form-control" id="district_name_en" name="district_name_en" required>
            </div>

            <div class="mb-3">
                <label for="description_ar" class="form-label">الوصف (بالعربية)</label>
                <textarea class="form-control" id="description_ar" name="description_ar" rows="3" required></textarea>
            </div>

            <div class="mb-3">
                <label for="description_en" class="form-label">الوصف (بالإنجليزية)</label>
                <textarea class="form-control" id="description_en" name="description_en" rows="3" required></textarea>
            </div>

            <div class="mb-3">
                <label for="location" class="form-label">الموقع</label>
                <input type="text" class="form-control" id="location" name="location" required>
                <small>اختر الموقع عن طريق الخريطة</small>
            </div>

            <!-- Button to open the map modal -->
            <button type="button" class="btn btn-secondary mb-3" data-bs-toggle="modal" data-bs-target="#mapModal">
                افتح الخريطة لاختيار الموقع
            </button>

            <div class="mb-3">
                <label for="house_space" class="form-label">مساحة المنزل</label>
                <input type="number" class="form-control" id="house_space" name="house_space" required>
            </div>


                <div class="mb-3">
                    <label for="price" class="form-label">  السعر</label>
                    <input type="number" class="form-control" id="price" name="price" required>
                </div>
            @for ($i = 1; $i <= 4; $i++)
                <div class="mb-3">
                    <label for="image{{ $i }}" class="form-label">الصورة {{ $i }}</label>
                    <input type="file" class="form-control" id="image{{ $i }}" name="image{{ $i }}">
                </div>
            @endfor
<div class="mb-3">
    <label for="status" class="form-label">الحالة</label>
    <select class="form-control" id="status" name="status" required>
        <option value="pending">قيد الانتظار</option>
        <option value="approved">مقبول</option>
        <option value="rejected">مرفوض</option>
    </select>
</div>

            <button type="submit" class="btn btn-primary">إرسال</button>
        </form>
    </div>

    <!-- Modal for Google Map -->
    <div class="modal fade" id="mapModal" tabindex="-1" aria-labelledby="mapModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="mapModalLabel">اختر موقعك على الخريطة</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="map" class="map-container" style="height: 400px; cursor: pointer;"></div> <!-- Map container -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                </div>
            </div>
        </div>
    </div>

    <style>
        .form-label {
            font-weight: bold;
            color: #3fa0a1; /* Ocean Green */
        }

        .form-control {
            border-color: #ebebeb; /* Light Gray */
        }

        .form-control:focus {
            border-color: #3fa0a1; /* Ocean Green */
            box-shadow: 0 0 0 0.2rem rgba(63, 160, 161, 0.25); /* Light Ocean Green */
        }

        .btn-primary {
            background-color: #3fa0a1; /* Ocean Green */
            border-color: #3fa0a1;
        }

        .btn-primary:hover {
            background-color: #1f2630; /* Dark Blue-Gray */
            border-color: #1f2630;
        }

        .alert {
            margin-top: 20px;
            border-radius: 0.5rem;
            font-size: 1.1rem;
            padding: 1rem 1.5rem;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
            transition: opacity 0.5s ease-in-out;
        }

        .map-container {
            border: 1px solid #ddd;
            transition: all 0.3s ease-in-out; /* Smooth transition when expanding */
        }
    </style>

    <script src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_MAPS_API_KEY') }}&callback=initMap" async defer></script>
    <script>
        var map, marker;

        function initMap() {
            // Initialize the map
            map = new google.maps.Map(document.getElementById('map'), {
                center: { lat: 24.7136, lng: 46.6753 }, // Default to Riyadh, Saudi Arabia
                zoom: 10
            });

            // Handle click event on map to add marker
            map.addListener('click', function(e) {
                var lat = e.latLng.lat();
                var lng = e.latLng.lng();

                // Store latitude and longitude as a comma-separated string in the input field
                document.getElementById('location').value = lat + ',' + lng;

                // Remove old marker if it exists
                if (marker) {
                    marker.setMap(null);
                }

                // Add a marker on the map where the user clicked
                marker = new google.maps.Marker({
                    position: { lat: lat, lng: lng },
                    map: map
                });
            });
        }
    </script>
@endsection

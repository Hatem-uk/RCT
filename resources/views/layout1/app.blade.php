@php
use Illuminate\Support\Facades\Auth;
@endphp
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <link rel="icon" type="image/x-icon" href="/assets/l.png">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Libre+Franklin:wght@500&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <link rel="stylesheet" href="{{asset('/css/main.css')}}">
    <link rel="stylesheet" href="{{asset('/css/contact.css')}}">
    
    <!-- Leaflet CSS for maps -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

    <style>
        /* Ensure html and body take full height */
        html, body {
            height: 100%;
            margin: 0;
            display: flex;
            flex-direction: column;
        }

        /* Flexbox container for body content */
        body {
            display: flex;
            flex-direction: column;
            justify-content: space-between; /* Push the footer to the bottom */
        }

        /* Footer Styling */
        .footer {
            background-color: #1f2630;
            color: #ebebeb;
            width: 100%;
            text-align: center;
            padding: 1rem 0;
        }

        .container {
            flex-grow: 1; /* Takes available space, pushing the footer to the bottom */
        }

        .custom-image-size {
            max-width: 130px; /* Set the maximum width */
            height: auto;     /* Maintain aspect ratio */
        }
        
        .image-spacing {
            margin-left: 25px; /* Adjust as needed */
            margin-right: 25px; /* Adjust as needed */
        }

        .custom-footer-text {
            letter-spacing: 1px;
            font-size: 0.875rem; /* Adjust if needed */
            color: #6c757d; /* Adjust if needed */
        }
        
        .modal-body {
            background-color: rgba(255, 255, 255, 0.2); /* Semi-transparent white background */
            backdrop-filter: blur(10px); /* Frosted glass effect */
            -webkit-backdrop-filter: blur(10px); /* Support for Safari */
            border-radius: 10px; /* Rounded corners */
            border: 1px solid rgba(255, 255, 255, 0.3); /* Soft border */
            padding: 20px;
        }

        /* Optional: Remove default box shadow of modal */
        .modal-content {
            background-color: transparent; /* Make the modal content transparent */
            border: none; /* Remove modal border */
            box-shadow: none; /* Remove default box-shadow */
        }

        .custom-footer-link {
            color: #007bff; /* Adjust if needed */
            text-decoration: none; /* Removes underline */
        }
        
        p {
            font-size: 15px;
            font-weight: 500;
            line-height: 100px;
            letter-spacing: 0.01em;
            text-align: right;
        }

        /* Social Icons Styling */
        .social-icons {
            animation: fadeInUp 1s ease-out;
        }

        .icon-link i {
            font-size: 2rem;
            color: #fff;
            transition: transform 0.4s ease, color 0.4s ease;
            padding: 0.5rem;
            border-radius: 50%;
            background-color: #1f2630;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
        }

        .icon-link:hover i {
            transform: scale(1.4) rotate(10deg);
            color: #fff;
        }

        .icon-link.whatsapp:hover i {
            background-color: #25D366;
        }

        .icon-link.email:hover i {
            background-color: #3fa0a1;
        }

        .icon-link.twitter:hover i {
            background-color: #1DA1F2;
        }

        /* Entrance animation */
        @keyframes fadeInUp {
            0% {
                opacity: 0;
                transform: translateY(30px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Pulse animation on hover (subtle heartbeat) */
        .icon-link:hover i {
            animation: pulse 0.8s ease-in-out;
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.2); }
            100% { transform: scale(1); }
        }
    </style>
</head>

<body>
    <!-- First Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{url('/')}}">
                <div class="logorct"><img src="/assets/rtc-logo.svg" alt="logo"></div>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav1" aria-controls="navbarNav1" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            

            <div class="collapse navbar-collapse" id="navbarNav1">
                <ul class="navbar-nav ms-auto d-flex justify-content-between bbb">
                    <li class="nav-item">
                        <a class="nav-link active text-center" aria-current="page" href="{{url('/#1')}}">الرئيسية</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-center" href="{{url('/#2')}}">المميزات</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-center" href="{{url('/#3')}}">شركاء النجاح</a>
                    </li>
                    
                    <li class="nav-item">
                        <a class="nav-link text-center" href="{{url('/#4')}}">تواصل معنا</a>
                    </li>
                    
                    <li class="nav-item">
                        <a class="nav-link text-center" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#supportModal">
                            الدعم والمساعدة
                        </a>
                    </li>
                    
                    <li class="nav-item">
                        <a class="nav-link text-center" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#partnerModal">
                            كن شريكا
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Support Modal -->
    <div class="modal fade" id="supportModal" tabindex="-1" aria-labelledby="supportModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content">
                <div class="modal-body text-center">
                    <!-- WhatsApp Button -->
                    <a class="btn btn-success modal-btn" href="https://wa.me/+966569988788" target="_blank">
                        <i class="bi bi-whatsapp"></i>
                    </a>
                    <br>
                    <!-- Phone Number Button -->
                    <a class="btn btn-primary modal-btn" href="tel:+966569988788">
                        <i class="bi bi-telephone"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
<!-- Partner Modal -->
<div class="modal fade" id="partnerModal" tabindex="-1" aria-labelledby="partnerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content">
            <div class="modal-body text-center">
                <!-- Login Button -->
                <a class="btn btn-primary modal-btn mb-2" href="{{ route('seller.login') }}">
                    تسجيل الدخول
                </a>
                <br>
                <!-- Register Button -->
                <a class="btn btn-success modal-btn" href="{{ route('seller.register') }}">
                    التسجيل كمستخدم جديد
                </a>
            </div>
        </div>
    </div>
</div>

    <div class="container m-10">
        @yield('content')
    </div>

    <footer class="footer">
        <div class="container py-1">
            <!-- Footer Navigation -->
            <div class="row d-flex justify-content-center align-items-center text-center py-2">
    <div class="col-6 col-md-3 mb-2">
        <h6 class="footer-heading">
            <a href="{{ url('/ar/whoWeAre') }}" class="text-decoration-none text-white">
                من نحن
            </a>
        </h6>
    </div>
    <div class="col-6 col-md-3 mb-2">
        <h6 class="footer-heading">
            <a href="{{ url('/ar/terms') }}" class="text-decoration-none text-white">
                الشروط والأحكام
            </a>
        </h6>
    </div>
    <div class="col-6 col-md-3 mb-2">
        <h6 class="footer-heading">
            <a href="{{ url('/ar/conditions') }}" class="text-decoration-none text-white">
                سياسة الخصوصية
            </a>
        </h6>
    </div>
    <div class="col-6 col-md-3 mb-2">
        <h6 class="footer-heading">
            <a href="{{ url('/ar/Intellectual_policy/front') }}" class="text-decoration-none text-white">
                سياسة الملكية الفكرية
            </a>
        </h6>
    </div>
</div>


            <!-- Copyright and Development Info -->
            <div class="row d-flex justify-content-center align-items-center text-center py-2">
                <div class="col-12">
                    <h6 class="text-uppercase mb-1" style="letter-spacing: 1px; font-size: 0.875rem; color: #6c757d;">
                        Copyright ©
                     <a href="{{ Auth::check() ? url('/dashboard') : url('/login') }}" style="color: #007bff; text-decoration: none;">
    RCT 2025
</a>

                    </h6>
                    <h6>
                        <a href="https://futureapptechnology.com/" class="text-decoration-none text-white">
                            <span style="font-size: 0.9rem;">
                                Development Future App Technology
                            </span>
                        </a>
                    </h6>
             
    <h6>
    <a href="https://eauthenticate.saudibusiness.gov.sa/certificate-details/0000194841" class="text-decoration-none text-white">
        <img src="{{ asset('images/Logo1.svg') }}" alt="logo" style="height: 35px;">
    </a>
</h6>

                </div>
                
            </div>

            <!-- Social Media Icons -->
            <div class="row justify-content-center ">
                <div class="col-auto">
                    <!-- Social Icons -->
                    <div class="social-icons d-flex justify-content-center gap-4 mt-1">
                        <!-- WhatsApp -->
                        <a href="https://wa.me/+966569988788" target="_blank" aria-label="WhatsApp" class="icon-link whatsapp">
                            <i class="fa-brands fa-whatsapp"></i>
                        </a>

                        <!-- Email -->
                        <a href="mailto:support@apprct.info" aria-label="Email" class="icon-link email">
                            <i class="fa-solid fa-envelope"></i>
                        </a>

                        <!-- X (Twitter) -->
                        <a href="https://x.com/rctapplication" target="_blank" aria-label="Twitter" class="icon-link twitter">
                            <i class="fa-brands fa-x-twitter"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </footer>
 

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Leaflet JS for maps -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Map initialization script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Riyadh coordinates
            const riyadhLat = 24.7136;
            const riyadhLng = 46.6753;
            
            // Initialize the map
            const map = L.map('map').setView([riyadhLat, riyadhLng], 12);
            
            // Add tile layer (OpenStreetMap style)
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
                maxZoom: 18
            }).addTo(map);
            
            // Add marker in Riyadh
            const marker = L.marker([riyadhLat, riyadhLng]).addTo(map);
            
            // Add popup to marker
            marker.bindPopup(`
                <div style="text-align: center;">
                    <h5 style="margin: 0 0 10px 0; color: #007bff;">RCT App - الرياض</h5>
                    <p style="margin: 0; font-size: 14px;">المملكة العربية السعودية</p>
                    <p style="margin: 5px 0 0 0; font-size: 12px; color: #666;">نحن هنا لخدمتك</p>
                </div>
            `);
            
            // Style the map container when it comes into view
            const mapElement = document.getElementById('map');
            if (mapElement) {
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            map.invalidateSize(); // Refresh map size when visible
                        }
                    });
                });
                observer.observe(mapElement);
            }
        });
    </script>
</body>
</html>
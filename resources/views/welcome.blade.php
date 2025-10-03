<!DOCTYPE html>
<html lang="en" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>©RCT</title>
    <link rel="icon" type="image/x-icon" href="/assets/l.png">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Libre+Franklin:wght@500&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <link rel="stylesheet" href="/css/main.css">

</head>

<style>
 .custom-image-size {
    max-width: 130px; /* Set the maximum width */
    height: auto;     /* Maintain aspect ratio */
}
.image-spacing {
    margin-left: 25px; /* Adjust as needed */
    margin-right: 25px; /* Adjust as needed */
}

/* styles.css or your relevant stylesheet */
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



</style>
<body class="">
    
    <!-- Navigation Header -->
    <header >
        <nav class="navbar navbar-expand-lg navbar-light">
            <div class="container-fluid">
                <a class="navbar-brand" href="#">
                    <div class="logorct"><img src="/assets/rtc-logo.svg" alt="logo"></div>
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto d-flex justify-content-between bbb">
                        <li class="nav-item">
                            <a class="nav-link active  text-center" aria-current="page" href="#1">الرئيسية</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link  text-center" href="#2">المميزات</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-center" href="#3">شركاء النجاح</a>
                        </li>
                      
      <!-- Navigation Item -->
<li class="nav-item">
    <a class="nav-link  text-center" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#supportModal">
      الدعم والمساعدة
    </a>
  </li>
  
  <li class="nav-item">
  <a href="{{url('/whoWeAre')}}" class="text-decoration-none text-white">  من نحن </a>  
                 </li>
                        <li class="nav-item">
 <a href="{{url('/conditions')}}" class="text-decoration-none text-white">
                    الخصوصية 
                 </a>                          </li>
                        <li class="nav-item">
  <a href="{{url('/terms')}}" class="text-decoration-none text-white">
                    الشروط والأحكام 
                 </a>
                 
                 </li>
  <!-- Modal -->
  <div class="modal fade" id="supportModal" tabindex="-1" aria-labelledby="supportModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-sm"> <!-- Smaller modal -->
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
    
  
                          
                      
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <!-- Main Section -->
   <section class="container" id="1">
    <div class="container text-center">
        <div class="row ">
            <!-- Content Section -->
            <div class="col-12 col-md-6 mb-4 mb-md-0 content1">
                <h2>
                    <span class="content-color">اكتشف التطبيق</span>
                    الجديد لإنشاء العقارات وأحصل على التسعيرات
                    <span class="content-color">والضمانات والجودة</span>
                    والتصفح بكل يُسر وسهولة
                </h2>
                <div class="appIcon d-flex justify-content-center justify-content-md-start">
                    <a href="#" class="play me-3"></a>
                    <a href="#" class="apple"></a>
                </div>
            </div>
            <!-- Image Section -->
            <div class="col-12 col-md-6 mt-4 mt-md-0">
                <div class="image1orct text-center text-md-end">
                    <img src="/assets/image1" alt="logo" class="img-fluid">
                </div>
            </div>
        </div>
    </div>
</section>

        <!-- Section with col-12 containing two col-6 divs -->
  <section class="section-custom" id="2">
    <div class="container">
        <div class="row">
            <!-- Content List -->
            <div class="col-12 col-lg-8 content-list">
                <h1 class="section2 text-center text-md-end mb-4">أهم مميزات تطبيقك</h1>
                <ul class="list-unstyled">
                    <li class="mb-4 d-flex align-items-start">
                        <img src="/assets/image11.png" alt="icon 1" class="icon me-3">
                        <div>
                            <span class="section2H">واجهة تفاعلية:</span>
                            <p class="section2p">
                                نقدم نموذج إدخال متقدم يوفر تجربة سلسة للمستخدمين لإدخال معلومات العقار بدقة، متضمناً العنوان، المواصفات، السعر، والصور، بأسلوب احترافي يضمن سهولة الاستخدام وكفاءة الأداء.
                            </p>
                        </div>
                    </li>
                    <li class="mb-4 d-flex align-items-start">
                        <img src="/assets/i2.png" alt="icon 2" class="icon me-3">
                        <div>
                            <span class="section2H">شراكات استراتيجية:</span>
                            <p class="section2p">
                                إتاحة تطوير العقارات لتحقيق أرباح إضافية.
                            </p>
                        </div>
                    </li>
                    <li class="mb-4 d-flex align-items-start">
                        <img src="/assets/i3.png" alt="icon 3" class="icon me-3">
                        <div>
                            <span class="section2H">عروض عقاريه:</span>
                            <p class="section2p">
                                يقدم التطبيق عروض عقاريه حصرية والتسويق العقاري.
                            </p>
                        </div>
                    </li>
                    <li class="mb-4 d-flex align-items-start">
                        <img src="/assets/i33.png" alt="icon 4" class="icon me-3">
                        <div>
                            <span class="section2H">تحليل التكاليف و المشاريع:</span>
                            <p class="section2p">
                                يقدم التطبيق حساب كافة التكاليف ليتمكن المستخدم من اختيار العرض المناسب.
                            </p>
                        </div>
                    </li>
                    <li class="mb-4 d-flex align-items-start">
                        <img src="/assets/i4.png" alt="icon 5" class="icon me-3">
                        <div>
                            <span class="section2H">التخطيط والتصميم الهندسي:</span>
                            <p class="section2p">
                                تمتع بتجربة فريدة مع RCT الذي يجمع بين التكنولوجيا المتقدمة والخبرة في مجال العقارات لإنشاء تصاميم دقيقة ومخططات شاملة.
                            </p>
                        </div>
                    </li>
                    <li class="mb-4 d-flex align-items-start">
                        <img src="/assets/i5.png" alt="icon 6" class="icon me-3">
                        <div>
                            <span class="section2H">الحلول المنزلية:</span>
                            <p class="section2p">
                                يمكن للمستخدمين شراء جميع احتياجاتهم المنزلية من مكان واحد من الأثاث وحتى الديكور.
                            </p>
                        </div>
                    </li>
                    <li class="d-flex align-items-start">
                        <img src="/assets/i6.png" alt="icon 7" class="icon me-3">
                        <div>
                            <span class="section2H">الإجراءات والتراخيص الرسمية:</span>
                            <p class="section2p">
                                يعمل التطبيق على إنجاز التراخيص الحكومية وفحص التربة.
                            </p>
                        </div>
                    </li>
                </ul>
            </div>

            <!-- Image Section -->
            <div class="col-12 col-lg-4 d-flex align-items-center justify-content-center">
                <img src="/assets/image2.png" alt="image" class="img-fluid section2img">
            </div>
        </div>
    </div>
</section>



        
      
<!-- section3 -->
<section class="section3">
  <div class="text-center mb-4">
    <h1 class="section3H my-5 text-center">كيف يبني لك التطبيق منزل أحلامك</h1>
  </div>

  <div class="container">
    <div class="row steps">
      <div class="col-12 col-md-4 col-sm-6 mb-4">
<img src="{{ asset('assets/image61.png') }}" alt="image5" class="img-fluid">
        <div class="custom-block">
          <p class="custom-text">الدخول عن طريق رقم الجوال</p>
        </div>
      </div>
      <div class="col-12 col-md-4 col-sm-6 mb-4">
<img src="{{ asset('assets/image62.png') }}" alt="image5" class="img-fluid">
        <div class="custom-block">
          <p class="custom-text">أكمل طلبك بكل يسر وسهولة</p>
        </div>
      </div>
      <div class="col-12 col-md-4 col-sm-6">
<img src="{{ asset('assets/image63.png') }}" alt="image5" class="img-fluid">
        <div class="custom-block">
          <p class="custom-text">إختر أفضل التصاميم والمخططات لبناء منزل أحلامك</p>
        </div>
      </div>
      <div class="col-12 col-md-4 col-sm-6 mb-4">
<img src="{{ asset('assets/image64.png') }}" alt="image5" class="img-fluid">
        <div class="custom-block">
          <p class="custom-text">عرض آخر العروض العقارية المتاحة مع تحديثات فورية</p>
        </div>
      </div>
      <div class="col-12 col-md-4 col-sm-4 mb-6">
<img src="{{ asset('assets/image65.png') }}" alt="image5" class="img-fluid">
        <div class="custom-block">
          <p class="custom-text">إتاحة خاصية اختيار الخدمة عند إرسال طلب عقار</p>
        </div>
      </div>
      <div class="col-12 col-md-4 col-sm-6 mb-4">
<img src="{{ asset('assets/image66.png') }}" alt="image5" class="img-fluid">
        <div class="custom-block">
          <p class="custom-text">إتاحة تتبع طلباتك بكل سهولة عبر التطبيق</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!--section 4-->
<section class="section-custom partners" id="3">
  <div class="container">
    <!-- Title Section -->
    <div class="row d-flex justify-content-center align-items-center text-center mb-4">
      <div class="col-12">
        <h1>شركاء النجاح</h1>
      </div>
    </div>

    <!-- Subtitle Section -->
    <div class="row d-flex justify-content-center align-items-center text-center mb-4">
      <div class="col-12">
        <h2>
          لأن جودة البناء مسؤوليتنا وتحقيق الأحلام هدفنا 
          الشركات ذات الجودة العالية شريكاً لنا
        </h2>
      </div>
    </div>

    <!-- Partners Image Section with Carousel -->
  <div class="row text-center text-md-start">
    <div class="col-12">
        @php
            // Split the clients array into chunks of 3
            $clientChunks = $clients->chunk(3);
        @endphp

        <div id="partnersCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                @foreach($clientChunks as $key => $clientChunk)
                    <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                        <div class="d-flex justify-content-center">
                            @foreach($clientChunk as $client)
<div class="mx-3 image-spacing">
                                    <img src="{{ asset($client->image) }}" alt="partnersImage{{ $loop->parent->iteration }}" 
                                         class="d-block custom-image-size">
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>


    <!-- Controls -->
    <button class="carousel-control-prev" type="button" data-bs-target="#partnersCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#partnersCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
    </button>
</div>


    </div>
</div>
  </div>
</section>


<footer class="footer" style="background-color: #1f2630; color: #ebebeb;">
    <div class="container py-3">
        <!-- Footer Navigation -->
        <div class="row d-flex justify-content-center align-items-center text-center py-2">
            <div class="col-12 col-md-4 mb-2">
                <h6 class="footer-heading">
                 <a href="{{url('/whoWeAre')}}" class="text-decoration-none text-white">
                     
                     
                من نحن
                 </a>   
                
                </h6>
            </div>
            <div class="col-12 col-md-4 mb-2">
                <h6 class="footer-heading">
                     <a href="{{url('/terms')}}" class="text-decoration-none text-white">
                    الشروط والأحكام 
                 </a>   
                    </h6>
            </div>
            <div class="col-12 col-md-4 mb-2">
                <h6 class="footer-heading">
                     <a href="{{url('/conditions')}}" class="text-decoration-none text-white">
                    الخصوصية 
                 </a>   
                    </h6>
            </div>
        </div>

        <!-- Copyright and Development Info -->
        <div class="row d-flex justify-content-center align-items-center text-center py-2">
            <div class="col-12">
               <h6 class="text-uppercase mb-1" style="letter-spacing: 1px; font-size: 0.875rem; color: #6c757d;">
    Copyright ©
    <a href="{{ route('login') }}" style="color: #007bff; text-decoration: none;">
        RCT 2024
    </a>
</h6>

                <p>
                    <a href="https://futureapptechnology.com/" class="text-decoration-none text-white">
                        <span style="font-size: 0.9rem;">
                            Development Future App Technology
                        </span>
                    </a>
                </p>
            </div>
        </div>

        <!-- Social Media Icons -->
        <div class="row justify-content-center mt-3">
            <div class="col-auto">
                <div class="social-icons d-flex justify-content-center">
                    <!-- WhatsApp -->
                    <a href="https://wa.me/+966569988788" target="_blank" aria-label="WhatsApp" class="text-white mx-2">
                        <i class="bi bi-whatsapp"></i>
                    </a>
                    
                    <!-- Email -->
                    <a href="mailto:your-email@example.com" aria-label="Email" class="text-white mx-2">
                        <i class="bi bi-envelope-fill"></i>
                    </a>
                    
                    <!-- X (Twitter) -->
                    <a href="https://twitter.com/YOUR_USERNAME" target="_blank" aria-label="X (Twitter)" class="text-white mx-2">
                        <i class="bi bi-twitter"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</footer>





    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

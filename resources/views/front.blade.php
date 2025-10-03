 
@extends('layout1.app')

@section('content')

    <!-- Main Section -->
   <section class="container" id="1">
    <div class="container text-center">
        <div class="row  ">
            <!-- Content Section -->
            <div class="col-12 col-md-6 mb-4 mb-md-0 content1">
                <h2>
                    <span class="content-color">اكتشف التطبيق</span>
                    الجديد لإنشاء العقارات وأحصل على التسعيرات
                    <span class="content-color">والضمانات والجودة</span>
                    والتصفح بكل يُسر وسهولة
                </h2>
                <div class="appIcon row d-flex justify-content-center justify-content-md-start">
                    <a href="{{url('https://play.google.com/store/apps/details?id=com.rct.app&pcampaignid=web_share')}}" class="play me-3"></a>
                    <a href="{{url('https://apps.apple.com/sa/app/rct/id6737491921')}}" class="apple"></a>
                </div>


            </div>
            <!-- Image Section -->
            <div class="col-12 col-md-6 mt-4 mt-md-0">
                <div class="image1orct text-center text-md-end">
                    <img src="/assets/image11.png" alt="logo" class="img-fluid">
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
                        <img src="/assets/i6.png" alt="icon 1" class="icon me-3">
                         <div>
                            <span class="section2H">واجهة تفاعلية:</span>
                            <p class="section2p">
                                نقدم نموذج إدخال متقدم يوفر تجربة سلسة للمستخدمين لإدخال معلومات العقار بدقة، متضمناً العنوان، المواصفات، السعر، والصور، بأسلوب احترافي يضمن سهولة الاستخدام وكفاءة الأداء.
                            </p>
                        </div>
                    </li>   <li class="mb-4 d-flex align-items-start">
                        <img src="/assets/i1.png" alt="icon 1" class="icon me-3">
                         <div>
                            <span class="section2H"> خدمة استثمارية
  :</span>
                            <p class="section2p">
 تمكنك من الاستثمار في العقارات وتحقيق الأرباح، وتملّك العقارات.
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
                                يقدم التطبيق عروض عقاريه حصرية    .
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
      <div class="col-12 col-md-4 col-sm-4 mb-6">
        <img src="{{ asset('assets/image67.jpg') }}" alt="image5" class="img-fluid">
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

<!-- Contact Section -->
<section class="section-custom contact-section" id="4">
  <div class="container">
    <div class="row mb-5">
      <div class="col-12 text-center">
        <h1 class="contact-title mb-3">تواصل معنا</h1>
       </div>
    </div>

    <div class="row">
      <!-- FAQ Section - Left Side -->
      <div class="col-12 col-lg-6 mb-4 mb-lg-0">
        <div class="contact-info">
       
          <!-- Arabic FAQ -->
          <div class="mb-4">
            <h4 class="faq-title">الأسئلة الشائعة</h4>
            
            <div class="accordion" id="faqAccordionArabic">
              @for($i = 1; $i <= 8; $i++)
              <div class="accordion-item mb-2">
                <h2 class="accordion-header" id="heading{{ $i }}Ar">
                  <button class="accordion-button {{ $i != 1 ? 'collapsed' : '' }}" type="button" 
                          data-bs-toggle="collapse" 
                          data-bs-target="#collapse{{ $i }}Ar" 
                          aria-expanded="{{ $i == 1 ? 'true' : 'false' }}" 
                          aria-controls="collapse{{ $i }}Ar">
                    <span class="accordion-number">{{ $i }}</span> {{ __('faq.question_' . $i) }}
                  </button>
                </h2>
                <div id="collapse{{ $i }}Ar" 
                     class="accordion-collapse collapse {{ $i == 1 ? 'show' : '' }}" 
                     aria-labelledby="heading{{ $i }}Ar" 
                     data-bs-parent="#faqAccordionArabic">
                  <div class="accordion-body">
                    {{ __('faq.answer_' . $i) }}
                  </div>
                </div>
              </div>
              @endfor
            </div>
          </div>

        </div>
      </div>

      <!-- Contact Form - Right Side -->
      <div class="col-12 col-lg-6">
        <div class="contact-form-container">
          <h3>أرسل لنا رسالة ونحن على أتم الاستعداد للرد</h3>
          
          @if(session('success'))
          <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          </div>
          @endif

          @if(session('error'))
          <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          </div>
          @endif

          <form action="{{ route('contact.send') }}" method="POST" class="contact-form">
            @csrf
            
            <div class="row">
              <div class="col-md-6 mb-3">
                <label for="name" class="form-label">الاسم <span class="text-danger">*</span></label>
                <input type="text" name="name" id="name" class="form-control" required 
                       value="{{ old('name') }}" placeholder="أدخل اسمك">
                @error('name')
                  <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
              </div>
              
              <div class="col-md-6 mb-3">
                <label for="email" class="form-label">البريد الإلكتروني <span class="text-danger">*</span></label>
                <input type="email" name="email" id="email" class="form-control" required 
                       value="{{ old('email') }}" placeholder="أدخل بريدك الإلكتروني">
                @error('email')
                  <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
              </div>
            </div>

            <div class="row">
              <div class="col-md-6 mb-3">
                <label for="phone" class="form-label">رقم الهاتف</label>
                <input type="tel" name="phone" id="phone" class="form-control" 
                       value="{{ old('phone') }}" placeholder="أدخل رقم هاتفك">
                @error('phone')
                  <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
              </div>
              
              <div class="col-md-6 mb-3">
                <label for="subject" class="form-label">الموضوع <span class="text-danger">*</span></label>
                <select name="subject" id="subject" class="form-control" required>
                  <option value="">اختر الموضوع</option>
                  <option value="general" {{ old('subject') == 'general' ? 'selected' : '' }}>استفسار عام</option>
                  <option value="investment" {{ old('subject') == 'investment' ? 'selected' : '' }}>الاستثمارات</option>
                  <option value="technical" {{ old('subject') == 'technical' ? 'selected' : '' }}>الدعم الفني</option>
                  <option value="partnership" {{ old('subject') == 'partnership' ? 'selected' : '' }}>الشراكة</option>
                  <option value="other" {{ old('subject') == 'other' ? 'selected' : '' }}>أخرى</option>
                </select>
                @error('subject')
                  <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
              </div>
            </div>

            <div class="mb-3">
    <label for="message" class="form-label">
        الرسالة <span class="text-danger">*</span>
    </label>
    <textarea name="message" id="message" 
              class="form-control {{ $errors->has('message') ? 'is-invalid' : '' }}" 
              rows="5" required placeholder="أدخل رسالتك هنا...">{{ old('message') }}</textarea>

    <!-- عداد الحروف -->
    <small id="charCount" class="form-text text-muted">
        0 / 10 أحرف
    </small>

    @error('message')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
<script>
document.addEventListener("DOMContentLoaded", function () {
    const messageField = document.getElementById("message");
    const charCount = document.getElementById("charCount");
    const minLength = 10;

    function updateCount() {
        const length = messageField.value.length;
        charCount.textContent = `${length} / ${minLength} أحرف`;

        if (length >= minLength) {
            messageField.classList.remove("is-invalid");
            messageField.classList.add("is-valid"); // ✅ أخضر
            charCount.style.color = "green";
        } else {
            messageField.classList.remove("is-valid");
            messageField.classList.add("is-invalid"); // ❌ أحمر
            charCount.style.color = "red";
        }
    }

    // تحديث عند الكتابة
    messageField.addEventListener("input", updateCount);

    // تشغيل مرة عند تحميل الصفحة (عشان لو في old input)
    updateCount();
});
</script>


            <div class="text-center">
              <button type="submit" class="btn btn-primary btn-contact">
                <i class="fas fa-paper-plane me-2"></i>إرسال الرسالة
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

   
     
  </div>
</section>


@endsection

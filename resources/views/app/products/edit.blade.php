@extends('layouts.app')

@section('content')
    <div class="container mt-5" dir="rtl" style="text-align: right;">
        <h1>{{ __('Edit Products') }}</h1>

        @if (session('alert'))
            <div class="alert alert-{{ session('alert.type', 'info') }} alert-dismissible fade show" role="alert">
                <strong>{{ session('alert.title', 'Notice:') }}</strong> {{ session('alert.message') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif


        <div class="row">
            <div class="col-12">
                <div class="card">
                    <form action="{{ route('products.update', $product->id) }}" method="POST"
                          enctype="multipart/form-data">
                        @csrf
                        @method('PATCH')
                        <div class="card-body">
                            <div class="row">
                                <div class="col-12 col-lg-6 col-md-6 col-xl-12">
                                    <div class="mb-3">
                                        <label class="form-label" for="category">{{ __('Name Arabic') }}</label>
                                        <input name="name_ar" class="form-control" id="name_ar" type="text"
                                               value="{{ $product->getTranslation('name', 'ar') }}"
                                               placeholder="{{ __('Name Arabic') }}"/>
                                    </div>
                                </div>
                                <div class="col-12 col-lg-6 col-md-6 col-xl-12">
                                    <div class="mb-3">
                                        <label class="form-label" for="category">{{ __('Name English') }}</label>
                                        <input name="name_en" class="form-control" id="name_en" type="text"
                                               value="{{ $product->getTranslation('name', 'en') }}"
                                               placeholder="{{ __('Name English') }}"/>
                                    </div>
                                </div>

                                <div class="col-12 col-lg-6 col-md-6 col-xl-12">
                                    <div class="mb-3">
                                        <label class="form-label" for="sellers">{{ __('Sellers') }}</label>
                                        <select class="form-control" name="seller_id" id="sellers">
                                            <option>{{ __('Sellers') }}</option>
                                            @foreach($sellers as $id => $name)
                                                <option
                                                    {{ $product->seller_id == $id ? 'selected': '' }} value="{{ $id }}">{{ $name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-12 col-lg-6 col-md-6 col-xl-12">
                                    <div class="mb-3">
                                        <label class="form-label" for="category">{{ __('Category') }}</label>
                                        <select class="form-control" name="category_id" id="category">
                                        </select>
                                    </div>
                                </div>

                                <div class="col-12 col-lg-6 col-md-6 col-xl-12">
                                    <div class="mb-3">
                                        <label class="form-label" for="category">{{ __('Sub Category') }}</label>
                                        <select class="form-control" name="sub_category_id" id="sub_category">
                                        </select>
                                    </div>
                                </div>
<div class="col-12 col-lg-6 col-md-6 col-xl-12">
    <div class="mb-3">
        <label class="form-label" for="normalPrice">{{ __('Price') }}</label>
        <input name="normalPrice" class="form-control" id="normalPrice" type="number" min="0"
               value="{{ $product->normalPrice }}"
               placeholder="{{ __('Price') }}" oninput="calculateFinalPrice()"/>
    </div>
</div>

<div class="col-12 col-lg-6 col-md-6 col-xl-12">
    <div class="mb-3">
        <label class="form-label" for="discount">{{ __('Discount') }}</label>
        <input name="discount" class="form-control" id="discount" type="number" min="0"
               value="{{ $product->discount }}"
               placeholder="{{ __('Discount') }}" oninput="calculateFinalPrice()"/>
    </div>
</div>
  <!-- حقل الضريبة -->
  <div class="col-12 col-lg-6 col-md-6 col-xl-12">
    <div class="mb-3">
      <label class="form-label" for="tax">{{ __('Tax') }}</label>
      <input name="tax" class="form-control" id="tax" type="text" readonly placeholder="15%" value="{{ $product->tax }}"/>
    </div>
  </div>
<!-- الفيلد الجديد لحساب السعر النهائي بعد الخصم والضريبة -->
<div class="col-12 col-lg-6 col-md-6 col-xl-12">
    <div class="mb-3">
        <label class="form-label" for="final_price">{{ __('Final Price') }}</label>
        <input name="price" class="form-control" id="final_price" type="text" readonly
         value="{{ $product->price }}"
               placeholder="{{ __('Final Price') }}"/>
    </div>
</div>

<script>
    function calculateFinalPrice() {
        // الحصول على السعر والمدى (الخصم) من حقول الإدخال
        let price = parseFloat(document.getElementById('normalPrice').value) || 0;
        let discount = parseFloat(document.getElementById('discount').value) || 0;
        
        // حساب الضريبة بنسبة 15% من السعر الأصلي
        let tax = price * 0.15;
        // تحديث حقل الضريبة بقيمة الضريبة المُحتسبة (بتنسيق عشري من خانتين)
        document.getElementById('tax').value = tax.toFixed(2);
        
        // إذا أردت الاستمرار في حساب السعر النهائي:
        // إضافة الضريبة إلى السعر
        let totalWithTax = price + tax;
        // حساب قيمة الخصم على المجموع (السعر + الضريبة)
        let discountAmount = totalWithTax * (discount / 100);
        // حساب السعر النهائي بعد تطبيق الخصم
        let finalPrice = totalWithTax - discountAmount;
        
        // عرض السعر النهائي في الحقل المناسب
        document.getElementById('final_price').value = finalPrice.toFixed(2);
    }
</script>



                                <div class="col-12 col-lg-6 col-md-6 col-xl-12">
                                    <div class="mb-3">
                                        <label class="form-label" for="quantity">{{ __('Quantity') }}</label>
                                        <input name="quantity" class="form-control" id="quantity" type="number" min="0"
                                               value="{{ $product->quantity }}"
                                               placeholder="{{ __('Quantity') }}"/>
                                    </div>
                                </div>


                                <div class="col-12 col-lg-6 col-md-6 col-xl-12">
                                    <div class="mb-3">
                                        <label class="form-label" for="category">{{ __('Image') }}</label>
                                        <input name="image" accept="image/*" type="file" class="form-control"
                                               id="image"/>
                                    </div>
                                </div>
                                  <div class="col-12 col-lg-6 col-md-6 col-xl-12">
                                    <div class="mb-3">
                                        <label class="form-label" for="category">{{ __('Image') }}</label>
                                        <input name="image1" accept="image/*" type="file" class="form-control"
                                               id="image"/>
                                    </div>
                                </div>
                                  <div class="col-12 col-lg-6 col-md-6 col-xl-12">
                                    <div class="mb-3">
                                        <label class="form-label" for="category">{{ __('Image') }}</label>
                                        <input name="image2" accept="image/*" type="file" class="form-control"
                                               id="image"/>
                                    </div>
                                </div>
                                <div class="col-12 col-lg-6 col-md-6 col-xl-12">
                                    <div class="mb-3">
                                        <label class="form-label" for="category">{{ __('City') }}</label>
                                        <select class="form-control" name="city_id" id="city">
                                            @php
                                                $lang = app()->getLocale();
                                            @endphp
                                            @foreach($cities as $id => $city)
                                                <option {{ $product->city_id == $city->id ? 'selected' : '' }}
                                                        value="{{ $city->id }}">{{ $lang == 'ar' ? $city['name_ar'] : $city['name_en'] }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-12 col-lg-6 col-md-6 col-xl-12">
                                    <div class="mb-3">
                                        <label class="form-label" for="category">{{ __('Description Arabic') }}</label>
                                        <textarea name="description_ar" class="form-control" id="description_ar"
                                                  rows="8"
                                                  placeholder="{{ __('Description Arabic') }}">{{ $product->getTranslation('description', 'ar') }}</textarea>
                                    </div>
                                </div>

                                <div class="col-12 col-lg-6 col-md-6 col-xl-12">
                                    <div class="mb-3">
                                        <label class="form-label" for="category">{{ __('Description English') }}</label>
                                        <textarea name="description_en" class="form-control" id="description_en"
                                                  rows="8"
                                                  placeholder="{{ __('Description English') }}">{{ $product->getTranslation('description', 'en') }}</textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="text-center">
                                <button type="submit" class="btn btn-primary px-5">{{ __('Submit') }}</button>
                            </div>
                        </div>
                    </form>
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

    <script>
        const seller = document.getElementById('sellers');
        seller.addEventListener('change', getCategory);

        async function getCategory() {
            const sellerId = seller.value;
            const url = `${window.location.origin}/dashboard/getCategory/${sellerId}`;
            const response = await fetch(url);

            if (!response.ok) {
                throw new Error('can not fetch: ' + response.statusText)
            }

            const data = await response.json();
            category.innerHTML = '';
            data.data.forEach((ele) => {
                const option = document.createElement('option');
                option.value = ele.id;
                option.innerHTML = ele.name['ar'];
                category.appendChild(option);
                getSubCategory(ele.id)
            });
        }

        getCategory();

        const category = document.getElementById('category');

        category.addEventListener('change', () => getSubCategory(category.value));

        async function getSubCategory(categoryId) {
            const url = `${window.location.origin}/dashboard/subcategories/${categoryId}`;
            const response = await fetch(url);

            if (!response.ok) {
                throw new Error('can not fetch: ' + response.statusText)
            }

            const data = await response.json();
            const subCategoryElement = document.getElementById('sub_category');
            subCategoryElement.innerHTML = '';
            const currentLang = document.documentElement.lang || 'ar';
            data.data.forEach((ele) => {
                console.log(ele)
                const option = document.createElement('option');
                option.value = ele.id;
                option.innerHTML = ele.name[currentLang] || ele.name.ar
                subCategoryElement.appendChild(option);
            });
        }
    </script>
@endsection

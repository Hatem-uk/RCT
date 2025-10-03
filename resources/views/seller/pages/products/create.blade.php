@extends('seller.layouts.master')
@section('title', __('Create Products'))

@section('content')
    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <h1 class="my-4">{{ __('Create Products') }}</h1>

                    @if (session('alert'))
                        <div class="alert alert-{{ session('alert.type', 'danger') }} alert-dismissible fade show" role="alert">
                            <strong>{{ session('alert.title', 'Notice:') }}</strong> {{ session('alert.message') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <form action="{{ route('seller.products.store') }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-12 col-lg-6 col-md-6 col-xl-12">
                                                <div class="mb-3">
                                                    <label class="form-label" for="category">{{ __('Name Arabic') }}</label>
                                                    <input name="name_ar" class="form-control" id="name_ar" type="text" required
                                                           placeholder="{{ __('Name Arabic') }}"/>
                                                </div>
                                            </div>
                                            <div class="col-12 col-lg-6 col-md-6 col-xl-12">
                                                <div class="mb-3">
                                                    <label class="form-label" for="category">{{ __('Name English') }}</label>
                                                    <input name="name_en" class="form-control" id="name_en" type="text" required
                                                           placeholder="{{ __('Name English') }}"/>
                                                </div>
                                            </div>

                                            <div class="col-12 col-lg-6 col-md-6 col-xl-12">
                                                <div class="mb-3">
                                                    <label class="form-label" for="sellers">{{ __('Sellers') }}</label>
                                                    <select class="form-control" name="seller_id" id="sellers">
                                                        <option value="{{ auth('seller')->id() }}">{{ auth('seller')->user()->name ?? 'N/A' }}</option>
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
                                                           placeholder="{{ __('Price') }}" oninput="calculateFinalPrice()"/>
                                                </div>
                                            </div>

                                            <div class="col-12 col-lg-6 col-md-6 col-xl-12">
                                                <div class="mb-3">
                                                    <label class="form-label" for="discount">{{ __('Discount') }}</label>
                                                    <input name="discount" class="form-control" id="discount" type="number" min="0"
                                                           placeholder="{{ __('Discount') }}" oninput="calculateFinalPrice()"/>
                                                </div>
                                            </div>
                                            
                                            <div class="col-12 col-lg-6 col-md-6 col-xl-12">
                                                <div class="mb-3">
                                                    <label class="form-label" for="tax">{{ __('Tax') }}</label>
                                                    <input name="tax" class="form-control" id="tax" type="text" readonly placeholder="15%" value="15%"/>
                                                </div>
                                            </div>
                                            
                                            <div class="col-12 col-lg-6 col-md-6 col-xl-12">
                                                <div class="mb-3">
                                                    <label class="form-label" for="final_price">{{ __('Final Price') }}</label>
                                                    <input name="price" class="form-control" id="final_price" type="text" readonly
                                                           placeholder="{{ __('Final Price') }}"/>
                                                </div>
                                            </div>

                                            <div class="col-12 col-lg-6 col-md-6 col-xl-12">
                                                <div class="mb-3">
                                                    <label class="form-label" for="quantity">{{ __('Quantity') }}</label>
                                                    <input name="quantity" class="form-control" id="quantity" type="number" min="0"
                                                           placeholder="{{ __('Quantity') }}" required/>
                                                </div>
                                            </div>

                                            <div class="col-12 col-lg-6 col-md-6 col-xl-12">
                                                <div class="mb-3">
                                                    <label class="form-label" for="category">{{ __('Image') }}</label>
                                                    <input name="image" accept="image/*" type="file" class="form-control"
                                                           id="image" required/>
                                                </div>
                                            </div>
                                            
                                            <div class="col-12 col-lg-6 col-md-6 col-xl-12">
                                                <div class="mb-3">
                                                    <label class="form-label" for="category">{{ __('Image') }}</label>
                                                    <input name="image1" accept="image/*" type="file" class="form-control"
                                                           id="image" required/>
                                                </div>
                                            </div>
                                            
                                            <div class="col-12 col-lg-6 col-md-6 col-xl-12">
                                                <div class="mb-3">
                                                    <label class="form-label" for="category">{{ __('Image') }}</label>
                                                    <input name="image2" accept="image/*" type="file" class="form-control"
                                                           id="image" required/>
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
                                                            <option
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
                                                              placeholder="{{ __('Description Arabic') }}" required></textarea>
                                                </div>
                                            </div>

                                            <div class="col-12 col-lg-6 col-md-6 col-xl-12">
                                                <div class="mb-3">
                                                    <label class="form-label" for="category">{{ __('Description English') }}</label>
                                                    <textarea name="description_en" class="form-control" id="description_en"
                                                              rows="8"
                                                              placeholder="{{ __('Description English') }}" required></textarea>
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
            </div>
        </div>
    </section>
@endsection

@section('js')
    <script>
        const seller = document.getElementById('sellers');
        seller.addEventListener('change', getCategory);

        async function getCategory() {
            const sellerId = seller.value;
            const url = `${window.location.origin}/seller/getCategory/${sellerId}`;
            const response = await fetch(url);

            if (!response.ok) {
                throw new Error('can not fetch: ' + response.statusText)
            }

            const data = await response.json();
            const optionEle = document.createElement('option');
            category.innerHTML = '';
            optionEle.innerHTML = 'select';
            category.appendChild(optionEle);
            data.data.forEach((ele) => {
                const option = document.createElement('option');
                option.value = ele.id;
                option.innerHTML = ele.name['ar'];
                category.appendChild(option);
            });
        }

        getCategory();

        const category = document.getElementById('category');

        category.addEventListener('change', () => getSubCategory(category.value));

        async function getSubCategory(categoryId) {
            const url = `${window.location.origin}/seller/subcategories/${categoryId}`;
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
@endsection
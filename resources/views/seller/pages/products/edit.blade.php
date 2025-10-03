@extends('seller.layouts.master')
@section('title', __('Edit Products'))

@section('content')
    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <h1 class="my-4">{{ __('Edit Products') }}</h1>

                    @if (session('alert'))
                        <div class="alert alert-{{ session('alert.type', 'danger') }} alert-dismissible fade show" role="alert">
                            <strong>{{ session('alert.title', 'Notice:') }}</strong> {{ session('alert.message') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <form action="{{ route('seller.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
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
                                                           value="{{ $product->price }}"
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
                                            
                                            <div class="col-12 col-lg-6 col-md-6 col-xl-12">
                                                <div class="mb-3">
                                                    <label class="form-label" for="tax">{{ __('Tax') }}</label>
                                                    <input name="tax" class="form-control" id="tax" type="text" readonly placeholder="15%"  />
                                                </div>
                                            </div>
                                            
                                            <div class="col-12 col-lg-6 col-md-6 col-xl-12">
                                                <div class="mb-3">
                                                    <label class="form-label" for="final_price">{{ __('Final Price') }}</label>
                                                    <input name="price" class="form-control" id="final_price" type="text" readonly
                                                           value="{{ $product->price * (1 + 0.15) * (1 - $product->discount/100) }}"
                                                           placeholder="{{ __('Final Price') }}"/>
                                                </div>
                                            </div>

                                            <div class="col-12 col-lg-6 col-md-6 col-xl-12">
                                                <div class="mb-3">
                                                    <label class="form-label" for="quantity">{{ __('Quantity') }}</label>
                                                    <input name="quantity" class="form-control" id="quantity"
                                                           value="{{ $product->quantity }}"
                                                           type="number" min="0"
                                                           placeholder="{{ __('Quantity') }}"/>
                                                </div>
                                            </div>

                                            <div class="col-12 col-lg-6 col-md-6 col-xl-12">
                                                <div class="mb-3">
                                                    <label class="form-label" for="category">{{ __('Image') }}</label>
                                                    <input name="image" accept="image/*" type="file" class="form-control"
                                                           id="image"/>
                                                    @if($product->image)
                                                        <div class="mt-2">
                                                            <img src="{{ asset($product->image) }}" width="100" alt="Current Image">
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                            
                                            <div class="col-12 col-lg-6 col-md-6 col-xl-12">
                                                <div class="mb-3">
                                                    <label class="form-label" for="category">{{ __('Image 2') }}</label>
                                                    <input name="image1" accept="image/*" type="file" class="form-control"
                                                           id="image1"/>
                                                    @if($product->image1)
                                                        <div class="mt-2">
                                                            <img src="{{ asset($product->image1) }}" width="100" alt="Current Image 2">
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                            
                                            <div class="col-12 col-lg-6 col-md-6 col-xl-12">
                                                <div class="mb-3">
                                                    <label class="form-label" for="category">{{ __('Image 3') }}</label>
                                                    <input name="image2" accept="image/*" type="file" class="form-control"
                                                           id="image2"/>
                                                    @if($product->image2)
                                                        <div class="mt-2">
                                                            <img src="{{ asset($product->image2) }}" width="100" alt="Current Image 3">
                                                        </div>
                                                    @endif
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
            
            // Set the current category if available
            @if($product->category_id)
                document.getElementById('category').value = {{ $product->category_id }};
                getSubCategory({{ $product->category_id }});
            @endif
        }

        // Initialize categories on page load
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
                const option = document.createElement('option');
                option.value = ele.id;
                option.innerHTML = ele.name[currentLang] || ele.name.ar;
                subCategoryElement.appendChild(option);
            });
            
            // Set the current subcategory if available
            @if($product->sub_category_id)
                setTimeout(() => {
                    document.getElementById('sub_category').value = {{ $product->sub_category_id }};
                }, 300);
            @endif
        }

        function calculateFinalPrice() {
            // Get price and discount from input fields
            let price = parseFloat(document.getElementById('normalPrice').value) || 0;
            let discount = parseFloat(document.getElementById('discount').value) || 0;
            
            // Calculate tax (15% of original price)
            let tax = price * 0.15;
            // Update tax field with calculated value
            document.getElementById('tax').value = tax.toFixed(2) ;
            
            // Calculate total with tax
            let totalWithTax = price + tax;
            // Calculate discount amount on total (price + tax)
            let discountAmount = totalWithTax * (discount / 100);
            // Calculate final price after discount
            let finalPrice = totalWithTax - discountAmount;
            
            // Display final price in the appropriate field
            document.getElementById('final_price').value = finalPrice.toFixed(2);
        }

        // Calculate initial final price on page load
        document.addEventListener('DOMContentLoaded', function() {
            calculateFinalPrice();
        });
    </script>
@endsection
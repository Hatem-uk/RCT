@extends('layouts.app')

@section('content')
    <div class="container mt-5" dir="rtl">
        <div class="row">
            <div class="col-md-8">
                <!-- Opportunity Details -->
                <div class="card mb-4">
                    <div class="card-header bg-secondary text-white">
                        <h2 class="card-title mb-0" style="text-align: center;" dir="rtl">تفاصيل الفرصة</h2>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <p class="mb-1" style="text-align: right;"><strong>الموقع:</strong> {{ $opportunity->location }}</p>
                                <p class="mb-1" style="text-align: right;"><strong>السعر الكلي:</strong> {{ $opportunity->total_price }}</p>
                                <p class="mb-1" style="text-align: right;"><strong>سعر الفرصة:</strong> {{ $opportunity->opportunity_price }}</p>
                                <p class="mb-1" style="text-align: right;"><strong>العائد المادى:</strong> {{ $opportunity->percent_number }}%</p>
                                <p class="mb-1" style="text-align: right;"><strong>مدة الفرصة:</strong> {{ $opportunity->number_time }}</p>
                                <p class="mb-1" style="text-align: right;"><strong>عدد الفرص:</strong> {{ $opportunity->opportunity_count }}</p>
                            </div>
                            <div class="col-md-6">
                                <p class="mb-1" style="text-align: right;"><strong>الوصف:</strong> {{ $opportunity->description }}</p>
                            </div>
                        </div>
                        <hr>

                        <!-- Payments and User Info -->
                        <div class="mb-3" style="text-align: right;">
                            <strong>تفاصيل المدفوعات:</strong>
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>اسم المستخدم</th>
                                        <th>البريد الإلكتروني</th>
                                        <th>رقم الهاتف</th>
                                        <th>عدد الفرص</th>
                                        <th>المبلغ المدفوع</th>
                                        <th>تاريخ الدفع</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($userDetails as $key => $user)
                                        <tr>
                                            <td style="text-align: center;">{{ $key + 1 }}</td>
                                            <td style="text-align: center;">{{ $user['user_name'] }}</td>
                                            <td style="text-align: center;">{{ $user['user_email'] }}</td>
                                         <td style="text-align: center;">
    <!-- Display user phone number -->
    <a href="javascript:void(0);" onclick="showContactOptions({{ $key }})">
        {{ $user['user_phone'] }}
    </a>
    
    <!-- Hidden contact options (WhatsApp and Call buttons) -->
    <div id="contactOptions{{ $key }}" style="display: none; text-align: right;">
        <a href="https://wa.me/{{ $user['user_phone'] }}" target="_blank" class="btn btn-success btn-sm" style="margin-right: 10px;">
            <i class="fab fa-whatsapp"></i>
        </a>
        <a href="tel:{{ $user['user_phone'] }}" class="btn btn-primary btn-sm">
            <i class="fas fa-phone-alt"></i>
        </a>
    </div>
</td>

<!-- JavaScript to toggle the display of contact options -->
<script>
    // Toggle the display of contact options for each user
    function showContactOptions(index) {
        var contactDiv = document.getElementById('contactOptions' + index);
        // Toggle visibility of the contact options
        if (contactDiv.style.display === 'none') {
            contactDiv.style.display = 'block';
        } else {
            contactDiv.style.display = 'none';
        }
    }
</script>

                                            <td style="text-align: center;">{{ $user['opportunity_count'] }}</td>
                                            <td style="text-align: center;">{{ $user['amount'] }}</td>
                                            <td style="text-align: center;">{{ $user['payment_date'] }}</td>
                                            <td style="text-align: center;">
            <a href="{{ route('users-oper', ['user_id' => $user['user_id'], 'opportunity_id' => $opportunity->id]) }}" class="btn btn-info btn-sm">عرض التفاصيل</a>
        </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

 
                <!-- Options -->
                <div class="card mb-4">
                    <div class="card-header bg-secondary text-white">
                        <h2 class="card-title mb-0" style="text-align: center;" dir="rtl">الخيارات</h2>
                    </div>
                    <div class="card-body" style="text-align: right;">
                        <a href="{{ route('opportunities.index') }}" class="btn btn-secondary">الرجوع إلى القائمة</a>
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
        /* Styling for the table and other elements */
    </style>
@endsection

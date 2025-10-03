
    <!DOCTYPE html>
<!-- saved from url=(0032)http://127.0.0.1:5501/index.html -->
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('Register') }}</title>
    <style>
        body, html {
            margin: 0;
            padding: 0;
            height: 100%;
            position: relative;
            background:#1f2630 !important  ;
        }

        .container {
            display: grid;
            grid-template-columns: 20% 80% ;
            height: 100vh;
        }

        .column {
                        height: 100vh;

            border: 1px solid black;
            padding: 10px;
            background-size: cover;
            background-position: center;
            color: white;
            display: flex;
            justify-content: center;
            align-items: center;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
        }
.column:nth-child(1) {
    background-image: url('/seller/images/back.jpg');
    background-size: cover;
    background-position: center;
border-right: 10px solid #1f2630;
}

/* لإخفاء أي محتوى داخلي */
.column:nth-child(1)::before {
    content: "";
    display: block;
    width: 100%;
    height: 100%;
}


        .column:nth-child(2) {
            background-image: url('/seller/images/Rectangle\ 13.png');
  background-size: cover;
    background-position: center;
border-left: 3px solid #1f2630;
        }
 

        .centered-div {
            opacity: 1;
            width: 70%;
            height: 80vh;
            background-color: white;
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
            align-items: center;
            z-index: 9;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        
        

        .logo-container {
            display: flex;
            align-items: center;
        }

        .logo {
            padding-bottom: 5px;
            margin-left: 10px;
            width: 60px;
            height: auto;
            margin-right: 10px; /* Adds space between logo and text */
        }

        .logo-text {
            font-size: 24px;
            font-weight: bold;
            color: #333;
            font-family: 'Arial', sans-serif;
        }

    .nav {
    display: flex;
    justify-content: space-around;
    width: 100%;
    padding: 10px 0;
    background-color: #f4f6f9;
    border-radius: 5px;
    margin-bottom: 50px;
    animation: fadeIn 1s ease-in-out;
}

.nav a {
    font-family: "Source Sans Pro", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol";
    margin: 10px;
    font-size: 20px;
    font-weight: 500;
    line-height: 24.24px;
    text-align: left;
    text-decoration: none;
    transition: color 0.3s, transform 0.3s;
    color: #DCD8D8;
    position: relative;
    animation: slideIn 0.5s ease-out forwards;
    opacity: 0;
}

.nav a:hover {
    color: black;
    transform: translateY(-3px);
}

.nav a::after {
    content: '';
    position: absolute;
    width: 0;
    height: 2px;
    background-color: black;
    bottom: -5px;
    left: 0;
    transition: width 0.3s;
}

.nav a:hover::after {
    width: 100%;
}

.nav a:nth-child(1) { animation-delay: 0.1s; }
.nav a:nth-child(2) { animation-delay: 0.2s; }
.nav a:nth-child(3) { animation-delay: 0.3s; }
.nav a:nth-child(4) { animation-delay: 0.4s; }

@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateX(-20px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

@keyframes fadeIn {
    from {
        opacity: 0;
    }
    to {
        opacity: 1;
    }
}

    
      
 
      .form-section {
   font-family: "Source Sans Pro", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol";
   
        font-size: 15px;
    font-weight: bold;

      }
      
      h2 {
  
    font-size: 30px;
    font-weight: bold;
    
 
}
        .content {

            display: grid;
            grid-template-columns: 40% 50%;
            width: 100%;
            height: 100%;
            color: #333;
            position: relative;
            align-items: start; /* Align items to the start (top) of the grid cells */

        }

        .image-section {
            position: absolute;
            top: 50%;
            left: 0;
            width: 200px;
            height: 500px;
            background-image: url('/seller/images/mobile1.jpg');
            background-size: contain;
            background-repeat: no-repeat;
            background-position: center;
            transform: translate(-50%, -50%);
            z-index: -1;
        }

        .form-section {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 100%;
            position: relative;
            margin-bottom: 20px !important;
        }
 
        .form-section form, .form-section form #first, .form-section form #second,.form-section form #third,.form-section form #fourth {
            top: 0;
            width: 100%;
            display: flex;
            flex-direction: column;
        }

        .form-section #first input, .form-section #second input ,.form-section form #third input,.form-section form #fourth input{
            padding: 10px;
            margin: 10px 0;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        .form-section #first button, .form-section #second button  ,.form-section form #third button,.form-section form #fourth button{
            padding: 10px;
            background-color: #1f2630;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

      

        body {
            margin: 0;
            padding: 0;
            height: 100vh;
            background-color: white;
            position: relative;
        }
        @keyframes fadeIn {
    from {
        opacity: 0;
    }
    to {
        opacity: 1;
    }
}

.fade-in {
    animation: fadeIn 0.5s ease-in-out;
}

        /* Show the form section on small screens */
        @media (max-width: 767px) {

            .form-section {
                margin: 50% !important;
                margin-left: 0px !important;
                width: 100% !important;
                margin: 0 auto;
                display: flex !important;
                flex-direction: column;

            }

        from, #first, #first input {
            width: 100%;
        }

            .form-section input,
            .form-section button {
                width: 100%;
                padding: 15px;
                font-size: 16px;
            }

            /* Optional: Adjust the image section */
            .image-section, .nav {
                display: none;
            }
        }


        .d-none {
            display: none !important;
        }
     
    </style>
</head>
<body>
 
<div class="container">
    <div class="column"></div>
    <div class="column">
        <!-- Custom Shape Divider for Column 2 -->

    </div>
    <div class="div">
        <!-- Custom Shape Divider for Column 3 -->

    </div>
</div>

<div class="centered-div">
    <!-- Navigation bar -->
<div class="nav">
    <a class="nav-link text-center" href="{{url('/#3')}}">شركاء النجاح</a>
            <a class="nav-link  text-center" href="{{url('/#2')}}">المميزات</a>
            <a href="{{url('/#1')}}">الصفحة الرئيسة</a>
     <div class="logo-container">
         
        <img src="{{ asset('seller/images/logo.png') }}" alt="Logo" class="logo"/>
    </div>
</div>

    <!-- Content below navigation with two sections: Image and Form -->
    <div class="content">
        <!-- Left side: Image (half outside the content) -->
        <div class="image-section"></div>
        .
        <!-- Right side: Form -->
  <div class="form-section">
    <form dir="rtl" action="{{ route('seller.register') }}" method="post" enctype="multipart/form-data">
        @csrf
        <h2 class="form-heading">التسجيل كتاجر جديد</h2>

        <!-- Step 1 -->
        <div id="first">
            <h4>المعلومات الشخصية</h4>
            <label for="name_en">الأسم بالأنجليزى</label>
            <input type="text" name="name_en" required>

            <label for="name_ar">الأسم بالعربية</label>
            <input type="text" name="name_ar" required>

            <label for="id_card">رقم الهوية</label>
            <input type="text"   name="id_card" required>

            <button type="button" id="next-1">التالي</button>
        </div>

        <!-- Step 2 -->
        <div id="second" class="d-none">
            <h4>معلومات الحساب</h4>
            <label for="email">البريد الألكتروني</label>
            <input type="email" name="email" required>

            <label for="password">كلمة السر</label>
            <input type="password" name="password" required>

            <label for="phone">الهاتف</label>
            <input type="tel" name="phone" maxlength="10" pattern="[0-9]{10}" required>

            <button type="button" id="prev-1">السابق</button>
            <button type="button" id="next-2">التالي</button>
        </div>

        <!-- Step 3 -->
        <div id="third" class="d-none">
            <h4>معلومات المتجر</h4>
            <label for="category">التصنيف</label>
            <select name="category_id[]" multiple required>
                @foreach($categories as $id => $name)
                    <option value="{{ $id }}">{{ $name }}</option>
                @endforeach
            </select>

            <label for="neighborhood_en">الحى (بالانجليزى)</label>
            <input type="text" name="neighborhood_en" required>

            <label for="neighborhood_ar">الحي (بالعربية)</label>
            <input type="text" name="neighborhood_ar" required>

            <button type="button" class="prev" id="prev-2">السابق</button>
            <button type="button" id="next-3">التالي</button>
        </div>

        <!-- Step 4 -->
        <div id="fourth" class="d-none">
            <h4>المستندات المطلوبة</h4>
            <label for="logo">الشعار</label>
            <input type="file" accept="image/*" name="logo" required>

            <label for="commercial_register">السجل التجارى</label>
            <input type="file" accept="image/*" name="commercial_register" required>

            <label for="tax_certificate">الشهادة الضريبية</label>
            <input type="file" accept="image/*" name="tax_certificate" required>

            <button type="button" id="prev-3">السابق</button>
            <button type="submit">تسجيل البيانات</button>
        </div>
    </form>
</div>
<script>
document.addEventListener("DOMContentLoaded", function () {
    const steps = ["first", "second", "third", "fourth"];
    let currentStep = 0;

    function showStep(stepIndex) {
        steps.forEach((step, index) => {
            const stepElement = document.getElementById(step);
            if (index === stepIndex) {
                stepElement.classList.remove('d-none');
                stepElement.classList.add('fade-in');
            } else {
                stepElement.classList.add('d-none');
                stepElement.classList.remove('fade-in');
            }
        });
    }

    function validateStep(stepIndex) {
        let isValid = true;
        let emptyFields = [];
        
        document.getElementById(steps[stepIndex]).querySelectorAll('input[required], select[required]').forEach(input => {
            if (!input.value.trim()) {
                isValid = false;
                emptyFields.push(input.previousElementSibling.innerText || input.name);
                input.classList.add('border-danger');
            } else {
                input.classList.remove('border-danger');
            }
        });

        if (!isValid) {
            alert("الرجاء ملء جميع الحقول المطلوبة: \n" + emptyFields.join("\n"));
        }

        return isValid;
    }

    document.getElementById('next-1').addEventListener('click', function () {
        if (validateStep(0)) {
            currentStep = 1;
            showStep(currentStep);
        }
    });

    document.getElementById('prev-1').addEventListener('click', function () {
        currentStep = 0;
        showStep(currentStep);
    });

    document.getElementById('next-2').addEventListener('click', function () {
        if (validateStep(1)) {
            currentStep = 2;
            showStep(currentStep);
        }
    });

    document.getElementById('prev-2').addEventListener('click', function () {
        currentStep = 1;
        showStep(currentStep);
    });

    document.getElementById('next-3').addEventListener('click', function () {
        if (validateStep(2)) {
            currentStep = 3;
            showStep(currentStep);
        }
    });

    document.getElementById('prev-3').addEventListener('click', function () {
        currentStep = 2;
        showStep(currentStep);
    });

});
    
       
       
  


</script>


    </div>
</div>

</body>

</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>عقار</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f9; /* Light gray background */
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        .navbar {
            background-color: #343a40; /* Dark gray navbar */
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .navbar-brand {
            color: #fff; /* White navbar brand text */
            font-weight: bold;
            font-size: 1.5rem;
        }
        .navbar-toggler {
            border-color: #fff; /* White color for navbar toggler */
        }
        .nav-link {
            color: #f4f6f9; /* Light gray for nav links */
            font-weight: bold;
        }
        .nav-link:hover {
            color: #ebebeb; /* Slightly darker gray on hover */
        }
        .navbar-nav .nav-item {
            margin-right: 15px; /* Space between nav items */
        }
        .navbar-nav .nav-link {
            padding: 0.5rem 1rem;
        }
        .navbar-nav .nav-item:last-child {
            margin-right: 0;
        }
        .navbar-nav .nav-link p {
            margin-bottom: 0;
            font-size: 0.9rem;
        }
        .container {
            max-width: 1200px; /* Limit container width for content */
        }
        .py-4 {
            padding-top: 4rem;
            padding-bottom: 4rem;
        }
        .card {
            border: 1px solid #dee2e6;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            background-color: #fff;
            margin-bottom: 20px;
        }
        .card-header {
            background-color: #343a40;
            color: #fff;
            border-bottom: 1px solid #dee2e6;
            border-radius: 8px 8px 0 0;
            font-size: 1.25rem;
        }
        .table-hover tbody tr:hover {
            background-color: #f1f1f1;
        }
        .table-striped tbody tr:nth-of-type(odd) {
            background-color: #f9f9f9;
        }
        .thead-dark th {
            background-color: #343a40;
            color: #ebebeb;
            text-transform: uppercase;
            font-weight: bold;
        }
        .btn-primary {
            background-color: #3fa0a1;
            border-color: #3fa0a1;
        }
        .btn-primary:hover {
            background-color: #1f2630;
            border-color: #1f2630;
        }
        .btn-warning {
            background-color: #ffc107;
            border-color: #ffc107;
        }
        .btn-warning:hover {
            background-color: #e0a800;
            border-color: #e0a800;
        }
        .btn-danger {
            background-color: #dc3545;
            border-color: #dc3545;
        }
        .btn-danger:hover {
            background-color: #c82333;
            border-color: #c82333;
        }
        .img-thumbnail {
            border: 1px solid #dee2e6;
            border-radius: 0.25rem;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            max-width: 100px;
            max-height: 100px;
            margin-right: 5px;
        }
        .badge {
            font-size: 0.75rem;
            padding: 0.35em 0.65em;
            border-radius: 0.25rem;
        }
        .bg-success {
            background-color: #28a745;
        }
        .bg-danger {
            background-color: #dc3545;
        }
        footer {
            background-color: #343a40;
            color: #f4f6f9;
            padding: 1rem 0;
            text-align: center;
            margin-top: auto;
            width: 100%;
        }
        .footer-links {
            color: #f4f6f9;
            margin: 0 5px;
        }
        .footer-links:hover {
            color: #ebebeb;
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div id="app">
        <nav class="navbar navbar-expand-md navbar-dark shadow-sm">
            <div class="container">
                <a class="navbar-brand" href="{{ route('houses.index') }}">
                    RCT 
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <!-- Left Side Of Navbar -->
                    <ul class="navbar-nav me-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('houses.index') }}">كل العقارات</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('houses.pending') }}">العقارات المعلقه</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('houses.approved') }}">العقارات المقبوله</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('houses.create') }}">اضافه عقار</a>
                        </li>
                        <!-- Add more navigation links as needed -->
                    </ul>

                    <!-- Right Side Of Navbar -->
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <a href="{{ route('home') }}" class="nav-link">
                                <p>لوحه التحكم الرئيسيه</p>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <main class="py-4">
            @yield('content')
        </main>
    </div>

    <footer>
        &copy; 2024 RCT. All rights reserved. 
       
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

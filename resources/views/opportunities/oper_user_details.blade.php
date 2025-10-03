@extends('layouts.app')

@section('content')
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
            color: #333;
        }
        .container {
            width: 80%;
            margin: auto;
            padding: 20px;
        }
        .error {
            color: red;
            font-size: 18px;
            margin-top: 20px;
        }
        .details-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        .details-table th, .details-table td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }
        .details-table th {
            background-color: #343a40;
            color: white;
        }
        .print-btn, .back-btn {
            background-color: #28a745;
            color: white;
            padding: 10px 20px;
            border: none;
            cursor: pointer;
            font-size: 16px;
            margin-bottom: 20px;
        }
        .back-btn {
            background-color: #007bff; /* Blue color for Back button */
        }
        .back-btn:hover {
            background-color: #0056b3;
        }
        .print-btn:hover {
            background-color: #218838;
        }
    </style>

    <div class="container">
        <h2>تفاصيل العملية للمستخدم</h2>

        <!-- Back Button -->
        <a href="javascript:history.back()" class="back-btn">رجوع</a>

        <!-- Print Button -->
        <button class="print-btn" onclick="window.print()">طباعة</button>

        @if (isset($error))
            <div class="error">
                <p>{{ $error }}</p>
            </div>
        @else
            <p>{{ $message }}</p>

            <table class="details-table">
                <thead>
                    <tr>
                        <th>اسم المستخدم</th>
                        <th>رقم الهوية</th>
                        <th>تاريخ الهوية</th>
                        <th>الهاتف</th>
                        <th>الصورة</th>
                        <th>تاريخ الإضافة</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($data as $detail)
                        <tr>
                            <td>{{ $detail['user_name'] }}</td>
                            <td>{{ $detail['card_number'] }}</td>
                            <td>{{ $detail['card_date'] }}</td>
                            <td>{{ $detail['phone'] }}</td>
                            <td><img src="{{ $detail['image'] }}" alt="User Image" width="50"></td>
                            <td>{{ $detail['created_at'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

@endsection

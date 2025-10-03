
@extends('layouts.app')

@section('content')
    <div class="container mt-5" id="printable-area" dir="rtl">
        <div class="row">
            <div class="col-md-8">
                <div class="card mb-4">
                    <div class="card-header bg-secondary text-white">
                        <h2 class="card-title mb-0" style="text-align: center;">تفاصيل العميل</h2>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <p class="mb-1" style="text-align: right;"><strong>اسم العميل:</strong> {{ $client->name ?? '-' }}</p>
                                <p class="mb-1" style="text-align: right;"><strong>الوصف:</strong> {{ $client->description ?? '-' }}</p>
                            </div>
                            <div class="col-md-6">
                                <div class="text-center">
                                    <h5>الصورة</h5>
                                    <x-partials.thumbnail
                                        src="{{ $client->image ? asset($client->image) : '' }}"
                                        size="150"
                                    />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Print Button -->
        <div class="text-center mt-4">
                <a href="{{ route('clients.index') }}" class="btn btn-light">
                    <i class="icon ion-md-return-left"></i>
                    العودة
                </a>

                 <a href="{{ route('clients.create') }}" class="btn btn-light">
                    <i class="icon ion-md-add"></i> إنشاء
                </a>
 
            <button class="btn btn-secondary" onclick="printPage()">طباعة</button>
        </div>
    </div>

    <script>
        function printPage() {
            window.print();
        }
    </script>

    <style>
        .card {
            border: 1px solid #dee2e6; /* Light Gray */
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s ease-in-out;
        }
        .card:hover {
            transform: translateY(-5px); /* Hover effect */
        }
        .card-header {
            background-color: #20262f; /* Dark Slate Gray */
            border-bottom: none;
            border-radius: 10px 10px 0 0;
            padding: 1.25rem 1.5rem; /* Increased padding */
            text-align: right;
        }
        .card-body {
            padding: 1.5rem;
            text-align: right;
        }
        .btn-secondary {
            background-color: #6c757d; /* Gray */
            border-color: #6c757d;
        }
        .btn-secondary:hover {
            background-color: #5a6268; /* Darker Gray */
            border-color: #545b62;
        }
        .img-fluid {
            max-width: 100%;
            height: auto;
            border-radius: 8px;
            transition: transform 0.3s ease;
        }
        .rounded {
            border-radius: 8px;
        }

        @media print {
            .btn-secondary {
                display: none; /* Hide buttons during print */
            }
            .container {
                margin: 0;
                padding: 0;
            }
            #printable-area {
                page-break-after: always;
            }
            .img-fluid {
                max-width: 100%; /* Ensure images are scaled correctly for print */
            }
        }
    </style>
@endsection

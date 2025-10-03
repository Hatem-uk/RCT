@php use App\Models\DesignAndSketch;use App\Models\Preferable;use App\Models\SketchAndDesign; @endphp
@extends('layouts.app')

@section('content')

    <div class="container mt-5">
        @if (session('alert'))
            <div class="alert alert-{{ session('alert.type', 'info') }} alert-dismissible fade show" role="alert">
                <strong>{{ session('alert.title', 'Notice:') }}</strong> {{ session('alert.message') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        <div class="row justify-content-center">
            <div class="searchbar mt-0 mb-4 col-12">
                <div class="row">

                    <div class="table-responsive">
                        <div class="card-body">
                            <table class="table table-hover table-striped">
                                <thead>
                                <tr>
                                    <th class="text-right">@lang('Name')</th>
                                    <th class="text-right">@lang('Quantity')</th>
                                    <th class="text-right">@lang('crud.orders.inputs.cost')</th>
                                    <th class="text-left">@lang('crud.orders.inputs.location')</th>
                                    <th class="text-left">@lang('crud.orders.inputs.status')</th>
                                    <th class="text-left">@lang('crud.orders.inputs.agreement')</th>
                                    <th class="text-left">@lang('crud.orders.inputs.number')</th>
                                    <th class="text-left">@lang('crud.orders.inputs.user_id')</th>
                                    <th class="text-left">@lang('crud.orders.inputs.areaspace_id')</th>
                                    <th class="text-left">حالة القبول</th>
                                    <th class="text-left">@lang('crud.orders.inputs.build_id')</th>
                                    <th class="text-left">@lang('crud.orders.inputs.buildtype_id')</th>
                                    <th class="text-left">@lang('crud.orders.inputs.design_id')</th>
                                    <th class="text-left">المخطط</th>
                                    <th class="text-left"> حسب الرغبة</th>
                                    <th class="text-left">@lang('crud.orders.inputs.landcheckimage')</th>
                                    <th class="text-left">الصك الالكترونى</th>
                                    <th class="text-left">@lang('crud.orders.inputs.nationalidimage')</th>
                                    <th class="text-left">@lang('Type')</th>
                                    <th class="text-left">Date</th>
                                    <th>
                                        حاله المستخدم
                                    </th>
                                    <th class="text-center">@lang('crud.common.actions')</th>
                                </tr>
                                </thead>
                                <tbody>
                                @forelse($orders as $order)
                                    @php
                                        $designSketch = \App\Models\DesignAndSketch::where('orderNumber', $order->number)->first();
                                        $sketchAndDesign = \App\Models\SketchAndDesign::where('orderNumber', $order->number)->first();
                                        $designSketchID = $designSketch ? $designSketch->design_id : '-';
                                        $sketchID = $sketchAndDesign ? $sketchAndDesign->sketch_id : '-';
                                        $preferable = Preferable::where('orderNumber', $order->number)->first();
                                        $preferableId = $preferable ? $preferable->file : '-';
                                    @endphp
                                    <tr>
                                        <td>{{ $order->product->name ?? '-' }}</td>
                                        <td>{{ $order->quantity ?? '-' }}</td>
                                        <td>{{ $order->cost ?? '-' }}</td>
                                        <td>{{ $order->location ?? '-' }}</td>
                                        <td>{{ $order->status ?? '-' }}</td>
                                        <td>{{ $order->agreement ?? '-' }}</td>
                                        <td>{{ $order->number ?? '-' }}</td>
                                        <td>{{ optional($order->user)->name ?? '-' }}</td>
                                        <td>{{ $order->area ?? '-' }}</td>
                                        <td>{{ $order->has_pool ? 'yes' : 'no' }}</td>
                                        <td>{{ optional($order->build)->name ?? '-' }}</td>
                                        <td>{{ optional($order->buildtype)->name ?? '-' }}</td>
                                        <td>{{ $designSketchID }}</td>
                                        <td>{{ $sketchID }}</td>
                                        <td><a href="{{ asset($preferableId) }}" target="_blank"><i
                                                    class="fas fa-file text-primary"></i> عرض</a></td>
                                        <td><a href="{{ asset($order->landcheckimage) }}" target="_blank">
                                                <x-partials.thumbnail src="{{ asset($order->landcheckimage) }}"/>
                                            </a></td>
                                        <td><a href="{{ asset($order->electronicimage) }}" target="_blank">
                                                <x-partials.thumbnail src="{{ asset($order->electronicimage) }}"/>
                                            </a></td>
                                        <td><a href="{{ asset($order->nationalidimage) }}" target="_blank">
                                                <x-partials.thumbnail src="{{ asset($order->nationalidimage) }}"/>
                                            </a></td>
                                        <td> {{ $order?->product?->getTable() ?? $order->serviceUser?->service?->getTable() ?? $order?->Opportunity?->getTable() ?? 'None' }}</td>
                                        <td>{{ Carbon\Carbon::parse($order->parse)->format('d/m/Y') ?? '-' }}</td>
                                        <td>

    <span class="badge text-{{ $order->user_status === 'approved' ? 'success' : 'danger' }}">
 {{ $order->user_status }}</span>
                                            <strong> :
                                                حالة المستخدم
                                            </strong>

                                            <br>
                                            <strong>شروط متفق عليها:</strong> <span
                                                class="{{ $order->agreed_terms ? 'text-success' : 'text-danger' }}">{{ $order->agreed_terms ? 'نعم' : 'لا' }}</span><br>
                                            @if ($order->user_files->isNotEmpty())
                                                <strong>الملفات:</strong>
                                                <ul class="list-unstyled">
                                                    @foreach ($order->user_files as $file)
                                                        <li>
                                                            <a href="{{ asset($file->file_path) }}" target="_blank"
                                                               class="text-decoration-none text-info">
                                                                {{ basename($file->file_path) }}
                                                            </a>
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            @else
                                                <em>لا توجد ملفات متاحة</em>
                                            @endif
                                        </td>
                                        <td class="text-center" style="width: 134px;">
                                            <div role="group" aria-label="Row Actions" class="btn-group">
                                                     <a href="{{ route('orders.show', $order) }}">
                                                        <button type="button" class="btn  btn-primary btn-sm mb-1"
                                                                title="View">
                                                            <i class="fas fa-eye "></i>
                                                        </button>
                                                    </a>
                                             </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="21">@lang('crud.common.no_items_found')</td>
                                    </tr>
                                @endforelse
                                </tbody>
                            </table>
                            <div class="d-flex justify-content-center">
                                {{ $orders->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

    <style>
        .card {
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .navbar-brand {
            font-weight: bold;
        }

        .img-thumbnail {
            max-width: 100px;
            max-height: 100px;
        }

        .badge {
            font-size: 0.75rem;
        }

        .table-hover tbody tr:hover {
            background-color: #f8f9fa;
        }

        .table-bordered {
            border-color: #dee2e6;
        }

        .btn {
            margin-right: 5px;
        }

        .btn i {
            margin-right: 5px;
        }

        .alert-dismissible .btn-close {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
        }

        .alert-dismissible .btn-close {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
        }


        .user-status-cell strong {
            color: #333;
        }

        .user-status-cell em {
            color: #6c757d;
        }

    </style>

@endsection

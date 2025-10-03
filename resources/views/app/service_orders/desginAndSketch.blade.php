@extends('layouts.app')

@section('content')


    <div class="container">
        <div class="searchbar mt-0 mb-4">
            <div class="row">
                <div class="col-md-6">
                    
                </div>
                <div class="col-md-6 text-right">
                    <a href="{{ route('orders.create') }}" class="btn btn-primary">
                        <i class="icon ion-md-add"></i> @lang('crud.common.create')
                    </a>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div style="display: flex; justify-content: space-between;">
                    <h4 class="card-title">@lang('crud.orders.index_title')</h4>
                </div>

                <div class="table-responsive">
                    <table class="table table-borderless table-hover">
                        <thead>
                        <tr>
                            <th>#</th>  <!-- New Count Column -->
                            <th class="text-right">@lang('crud.orders.inputs.cost')</th>
                            <th class="text-left">@lang('crud.orders.inputs.design_id')</th>
                            <th class="text-left">@lang('crud.orders.inputs.sketch_id')</th>
                            <th class="text-left">@lang('Clients')</th>
                            <th class="text-left">@lang('Date')</th>
                            <th>حاله المستخدم</th>
                            <th class="text-center">@lang('crud.common.actions')</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($orders as $index => $order)
                            <tr>
                                <td>{{ $index + 1 }}</td> <!-- Displaying Count -->
                                <td>{{ $order->cost ?? '-' }}</td>
                                <td>{{ $order->design_id ?? '-' }}</td>
                                <td>{{ $order->sketch_id ?? '-' }}</td>
                                <td>{{ optional($order->user)->name ?? '-' }}</td>
                                <td>{{ Carbon\Carbon::parse($order->parse)->format('d/m/Y') ?? '-' }}</td>
                                <td>
                                    <span class="badge text-{{ $order->user_status === 'approved' ? 'success' : 'danger' }}">
                                        {{ $order->user_status }}
                                    </span>
                                    <strong>: حالة المستخدم</strong>
                                    <br>
                                    <strong>شروط متفق عليها:</strong>
                                    <span class="{{ $order->agreed_terms ? 'text-success' : 'text-danger' }}">
                                        {{ $order->agreed_terms ? 'نعم' : 'لا' }}
                                    </span>
                                    <br>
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
                                        <a href="{{ route('desginAndSketch_orders.showDesginAndSketch', $order) }}">
                                            <button type="button" class="btn btn-primary btn-sm mb-1" title="View">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </a>
                                        <a href="{{ route('sendNotifications', ['id' => $order->id, 'type' => 'orders']) }}"
                                           class="btn btn-info btn-sm mb-1" title="Send Notification">
                                            <i class="fas fa-bell"></i>
                                        </a>
                                        <a href="{{ route('partial-payments', ['id' => $order->id, 'type' => 'orders']) }}"
                                           class="btn btn-light btn-sm mb-1" title="Partial Payments">
                                            <i class="fas fa-coins"></i>
                                        </a>
                                        <form action="{{ route('service_orders.destroy', $order) }}" method="POST"
                                              onsubmit="return confirm('{{ __('crud.common.are_you_sure') }}')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" title="Delete">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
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
                    <tfoot>
                    <tr>
                        <td colspan="20">{!! $orders->links() !!}</td>
                    </tr>
                    </tfoot>
                </div>
            </div>
        </div>
    </div>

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
            background-color: #F5F5F7;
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
        .user-status-cell strong {
            color: #333;
        }
        .user-status-cell em {
            color: #6c757d;
        }
    </style>
@endsection

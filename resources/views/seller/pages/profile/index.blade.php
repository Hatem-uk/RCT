@extends('seller.layouts.master')
@section('title', __('Profile'))
@section('content')
    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="row p-5">
                <div class="col-md-12">

                    <!-- Profile Image -->
                    <div class="card card-primary card-outline">
                        <div class="card-body box-profile">
                            <div class="text-center">
                                <img class="profile-user-img img-fluid img-circle" src="{{ asset(optional(auth()->user())->logo ?? '') }}"
                                    alt="User profile picture">
                            </div>

                            <h3 class="profile-username text-center">{{ optional(auth()->user())->name ?? '' }}</h3>


                            <ul class="list-group list-group-unbordered mb-3">
                                <li class="list-group-item">
                                    <b>{{ __('Name') }}</b> <a class="float-right">{{ optional(auth()->user())->name ?? 'NONE' }}</a>
                                </li>
                                <li class="list-group-item">
                                    <b>{{ __('Email') }}</b> <a class="float-right">{{ optional(auth()->user())->email ?? 'NONE' }}</a>
                                </li>
                                <li class="list-group-item">
                                    <b>{{ __('Website') }}</b> <a class="float-right">{{ optional(auth()->user())->website ?? 'NONE' }}</a>
                                </li>
                                <li class="list-group-item">
                                    <b>{{ __('Phone') }}</b> <a class="float-right">{{ optional(auth()->user())->phone ?? 'NONE' }}</a>
                                </li>
                                <li class="list-group-item">
                                    <b>{{ __('Bank Account Number') }}</b> <a class="float-right">{{ optional(auth()->user())->bank_account_number ?? 'NONE' }}</a>
                                </li>
                                <li class="list-group-item">
                                    <b>{{ __('Status') }}</b> <a class="float-right">{{ optional(auth()->user())->status ?? 'NONE' }}</a>
                                </li>
                                <li class="list-group-item">
                                    <b>{{ __('Neighborhood') }}</b> <a class="float-right">{{ optional(auth()->user())->neighborhood ?? 'NONE' }}</a>
                                </li>
                                <li class="list-group-item">
                                    <b>{{ __('Id Card') }}</b> <a class="float-right">{{ optional(auth()->user())->id_card ?? 'NONE' }}</a>
                                </li>
                                <li class="list-group-item">
                                    <b>{{ __('Commercial Register') }}</b> <a class="float-right">
                                        <img src="{{ asset(optional(auth()->user())->commercial_register ?? '') }}" alt="Commercial Register" class="img-fluid" style="width: 200px;height: 100px;object-fit: cover">
                                    </a>
                                </li>
                                <li class="list-group-item">
                                    <b>{{ __('Tax Certificate') }}</b> <a class="float-right">
                                        <img src="{{ asset(optional(auth()->user())->tax_certificate ?? '') }}" alt="Tax Certificate" class="img-fluid" style="width: 200px;height: 100px;object-fit: cover">
                                    </a>
                                </li>
                            </ul>

                            <a href="{{ route('seller.profile.edit') }}" class="btn btn-primary btn-block"><b>{{ __('Edit') }}</b></a>
                        </div>
                        <!-- /.card-body -->
                    </div>
                    <!-- /.card -->
                </div>

            </div>
            <!-- /.row -->
        </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
@endsection

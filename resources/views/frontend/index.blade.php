@extends('layouts.app')

@section('title', 'Dashboard - CRM')

@section('content')
    <!-- start page title -->
    {{-- <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Dashboard</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="javascript: void(0);">CRM</a></li>
                        <li class="breadcrumb-item active">Dashboard</li>
                    </ol>
                </div>
            </div>
        </div>
    </div> --}}
    <!-- end page title -->

    {{-- <div class="row">
        <div class="col-xl-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex">
                        <div class="flex-1 overflow-hidden">
                            <p class="text-truncate font-size-14 mb-2">Total Orders</p>
                            <h4 class="mb-0">1,235</h4>
                        </div>
                        <div class="text-primary">
                            <i class="uil-shopping-cart-alt font-size-24"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex">
                        <div class="flex-1 overflow-hidden">
                            <p class="text-truncate font-size-14 mb-2">Total Revenue</p>
                            <h4 class="mb-0">$35,723</h4>
                        </div>
                        <div class="text-primary">
                            <i class="uil-usd-circle font-size-24"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex">
                        <div class="flex-1 overflow-hidden">
                            <p class="text-truncate font-size-14 mb-2">Total Customers</p>
                            <h4 class="mb-0">8,564</h4>
                        </div>
                        <div class="text-primary">
                            <i class="uil-users-alt font-size-24"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex">
                        <div class="flex-1 overflow-hidden">
                            <p class="text-truncate font-size-14 mb-2">Average Price</p>
                            <h4 class="mb-0">$16.2</h4>
                        </div>
                        <div class="text-primary">
                            <i class="uil-chart font-size-24"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> --}}

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Welcome to CRM Dashboard</h4>
                    <p class="card-text">This is your main dashboard where you can manage your customer relationships, track sales, and monitor business performance.</p>
                </div>
            </div>
        </div>
    </div>
@endsection
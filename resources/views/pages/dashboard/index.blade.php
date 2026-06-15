@extends('layout.template')

@section('page_title', 'Dashboard')
@section('active_page', 'dashboard')
    
@section('content')
    <div class="row">
        <!--begin::Col-->
        <div class="col-lg-3 col-6">
            <!--begin::Small Box Widget 1-->
            <div class="small-box text-bg-primary">
                <div class="inner">
                    <h3>{{ $total_drivers }}</h3>

                    <p>Total Driver</p>
                </div>
                <img src="{{ asset('assets/icons/available_driver_icon.svg') }}" class="small-box-icon" style="opacity: 0.15"
                    alt="Icon Driver" srcset="">
            </div>
            <!--end::Small Box Widget 1-->
        </div>
        <!--end::Col-->
        <div class="col-lg-3 col-6">
            <!--begin::Small Box Widget 2-->
            <div class="small-box text-bg-success">
                <div class="inner">
                    <h3>{{ $total_trucks }}</h3>

                    <p>Total Trucks</p>
                </div>
                <img src="{{ asset('assets/icons/truck_icon.svg') }}" class="small-box-icon" style="opacity: 0.15"
                    alt="Icon Truck" srcset="">
            </div>
            <!--end::Small Box Widget 2-->
        </div>
        <!--end::Col-->
        <div class="col-lg-3 col-6">
            <!--begin::Small Box Widget 3-->
            <div class="small-box text-bg-primary">
                <div class="inner">
                    <h3>{{ $total_available_drivers }}</h3>

                    <p>Available Driver</p>
                </div>
                <img src="{{ asset('assets/icons/driver_icon.svg') }}" class="small-box-icon" style="opacity: 0.15"
                    alt="Icon Driver" srcset="">
            </div>
            <!--end::Small Box Widget 3-->
        </div>
        <!--end::Col-->
        <div class="col-lg-3 col-6">
            <!--begin::Small Box Widget 4-->
            <div class="small-box text-bg-success">
                <div class="inner">
                    <h3>{{ $total_idle_trucks }}</h3>

                    <p>Idle Trucks</p>
                </div>
                <img src="{{ asset('assets/icons/idle_truck_icon.svg') }}" class="small-box-icon" style="opacity: 0.5"
                    alt="Icon Driver" srcset="">

            </div>
            <!--end::Small Box Widget 4-->
        </div>
        <!--end::Col-->
    </div>
    <!--end::Row-->

@endsection

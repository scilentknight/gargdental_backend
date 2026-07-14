@extends('backend.layout.master')

@section('content')
<section class="section profile">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-6">

                <div class="card mb-4">
                    <div class="card-body pt-3">

                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="card-title mb-0">Brand Details</h5>
                        </div>

                        {{-- Brand Name --}}
                        <div class="row mb-2">
                            <div class="col-lg-6 col-md-6 fw-bold">Brand Name</div>
                            <div class="col-lg-6 col-md-6">
                                {{ $brand->brand_name }}
                            </div>
                        </div>

                        {{-- Order Wise --}}
                        <div class="row mb-2">
                            <div class="col-lg-6 col-md-6 fw-bold">Order</div>
                            <div class="col-lg-6 col-md-6">
                                {{ $brand->order_wise ?? '-' }}
                            </div>
                        </div>

                        {{-- Brand Image --}}
                        <div class="row mb-3">
                            <div class="col-lg-6 col-md-6 fw-bold">Brand Image</div>
                            <div class="col-lg-6 col-md-6">
                                <img src="{{ $brand->image_full_url }}"
                                     alt="Brand Image"
                                     height="100"
                                     width="100">
                            </div>
                        </div>

                        <div class="text-center mt-4">
                            <a href="{{ route('backend.brands.index') }}"
                               class="btn btn-secondary">
                                Back
                            </a>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>
</section>
@endsection

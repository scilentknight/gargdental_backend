@extends('backend.layout.master')

@section('content')
<section class="section register min-vh-80 d-flex flex-column align-items-center justify-content-center py-4">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-md-6 d-flex flex-column align-items-center justify-content-center">

                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title text-center">Add Brand</h5>

                        <form class="row g-3"
                              method="POST"
                              action="{{ route('backend.brands.store') }}"
                              enctype="multipart/form-data">
                            @csrf

                            {{-- Brand Name --}}
                            <div class="col-md-6">
                                <label class="form-label">Brand Name</label>
                                <input type="text"
                                       class="form-control"
                                       name="brand_name"
                                       placeholder="Brand Name"
                                       required>
                            </div>

                            {{-- Order Wise --}}
                            <div class="col-md-6">
                                <label class="form-label">Order</label>
                                <input type="number"
                                       class="form-control"
                                       name="order_wise"
                                       placeholder="Order (1,2,3...)">
                            </div>

                            {{-- Image --}}
                            <div class="col-md-6">
                                <label class="form-label">Image</label>
                                <input type="file"
                                       class="form-control"
                                       name="image"
                                       required>
                            </div>

                            <div class="col-12 text-center mt-3">
                                <button type="submit" class="btn btn-success">
                                    Add Brand
                                </button>
                                <a href="{{ route('backend.brands.index') }}"
                                   class="btn btn-secondary ms-2">
                                    Cancel
                                </a>
                            </div>

                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>
</section>
@endsection

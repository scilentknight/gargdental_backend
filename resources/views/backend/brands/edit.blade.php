@extends('backend.layout.master')

@section('content')
<section class="section profile">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-6">
                <div class="card mb-6">
                    <div class="card-body pt-3">
                        <div class="tab-content pt-2">
                            <div class="tab-pane fade show active profile-overview">

                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h5 class="card-title mb-0">Edit Brand Details</h5>
                                </div>

                                <form action="{{ route('backend.brands.update', $brand->id) }}"
                                      method="POST"
                                      enctype="multipart/form-data">
                                    @csrf
                                    @method('POST')

                                    {{-- Brand Name --}}
                                    <div class="mb-3">
                                        <label class="form-label">Brand Name</label>
                                        <input type="text"
                                               class="form-control"
                                               name="brand_name"
                                               value="{{ old('brand_name', $brand->brand_name) }}"
                                               required>
                                    </div>

                                    {{-- Order Wise --}}
                                    <div class="mb-3">
                                        <label class="form-label">Order</label>
                                        <input type="number"
                                               class="form-control"
                                               name="order_wise"
                                               value="{{ old('order_wise', $brand->order_wise) }}">
                                    </div>

                                    {{-- Uploaded Image --}}
                                    <div class="mb-3">
                                        <label class="form-label">Uploaded Image</label><br>
                                        <img src="{{ $brand->image_full_url }}"
                                             alt="Brand Image"
                                             height="100"
                                             width="100">
                                    </div>

                                    {{-- New Image --}}
                                    <div class="mb-3">
                                        <label class="form-label">Change Image</label>
                                        <input type="file"
                                               class="form-control"
                                               name="image">
                                    </div>

                                    <div class="text-center">
                                        <button type="submit" class="btn btn-primary">
                                            Update Brand
                                        </button>
                                        <a href="{{ route('backend.brands.index') }}"
                                           class="btn btn-secondary">
                                            Back
                                        </a>
                                    </div>

                                </form>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@extends('backend.layout.master')
@section('content')

<section class="section profile">
  <div class="container">
    <div class="row justify-content-center">

      <div class="col-xl-8">

        <div class="card mb-6">
          <div class="card-body pt-3">
            <div class="tab-content pt-2">

              <div class="tab-pane fade show active profile-overview">

                <div style="display:flex; justify-content:space-between; align-items:center;">
                  <h5 class="card-title">Promotion File Details</h5>
                </div>

                <!-- Product Code -->
                <div class="row mb-3">
                  <div class="col-lg-4 col-md-4 label">Product Code</div>
                  <div class="col-lg-8 col-md-8">
                    {{ $promotion->product_code }}
                  </div>
                </div>

                <!-- Images Section -->
                <div class="row mb-3 align-items-center">

                  <!-- LEFT: Mobile Image -->
                  <div class="col-lg-6 col-md-6 mb-3 mb-md-0">
                    <label class="label d-block mb-2">Mobile Image</label>

                    @if(!empty($promotion->mobile_file_path))
                      <img
                        src="{{ asset('public/storage/backend/promotion_files/' . $promotion->mobile_file_path) }}"
                        alt="Mobile Promotion Image"
                        style="max-width:100%; border:1px solid #ddd; padding:6px; border-radius:4px;">
                    @else
                      <p class="text-muted">No mobile image available</p>
                    @endif
                  </div>

                  <!-- RIGHT: Desktop Image / Video -->
                  <div class="col-lg-6 col-md-6">
                    <label class="label d-block mb-2">Image / Video</label>

                    @if(in_array(pathinfo($promotion->file_path, PATHINFO_EXTENSION), ['mp4','webm','ogg']))
                      <video autoplay controls loop width="100%" class="promotion-slider-img">
                        <source
                          src="{{ asset('public/storage/backend/promotion_files/' . $promotion->file_path) }}"
                          type="video/{{ pathinfo($promotion->file_path, PATHINFO_EXTENSION) }}">
                        Your browser does not support the video tag.
                      </video>
                    @else
                      <img
                        class="promotion-slider-img"
                        src="{{ asset('public/storage/backend/promotion_files/' . $promotion->file_path) }}"
                        alt="Promotion Image"
                        style="max-width:100%; border:1px solid #ddd; padding:6px; border-radius:4px;">
                    @endif
                  </div>

                </div>

                <!-- Status -->
                <div class="row mb-4">
                  <div class="col-lg-4 col-md-4 label">Publish</div>
                  <div class="col-lg-8 col-md-8">
                    {{ $promotion->status }}
                  </div>
                </div>

                <!-- Back Button -->
                <div class="text-center">
                  <form method="GET" action="{{ route('backend.website.promotion') }}">
                    <button type="submit" class="btn btn-secondary">
                      Back
                    </button>
                  </form>
                </div>

              </div>

            </div>
          </div>
        </div>

      </div>

    </div>
  </div>
</section>

@endsection

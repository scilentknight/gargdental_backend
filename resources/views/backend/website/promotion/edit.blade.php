@extends('backend.layout.master')
@section('content')

<section class="section register min-vh-80 d-flex flex-column align-items-center justify-content-center py-4">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8 col-md-6 d-flex flex-column align-items-center justify-content-center">

        <div class="card mb-6">
          <div class="card-body">
            <h5 class="card-title">
              <center>Update Promotion Details</center>
            </h5>

            <!-- Multi Columns Form -->
            <form class="row g-3" method="post"
              action="{{ route('backend.website.promotion_update', $promotion->id) }}"
              enctype="multipart/form-data">
              @csrf

              <!-- Desktop File -->
              <div class="col-md-6">
                <label for="upload" class="form-label">
                  <b>File (png, gif, jpeg, mp4, webm, ogg)</b>
                </label>

                <div id="preview-container" class="mb-3">
                  @if(in_array(pathinfo($promotion->file_path, PATHINFO_EXTENSION), ['mp4','webm','ogg']))
                    <video autoplay controls loop width="40%" class="promotion-slider-img">
                      <source src="{{ dynamicAsset('public/storage/backend/promotion_files/' . $promotion->file_path) }}"
                        type="video/{{ pathinfo($promotion->file_path, PATHINFO_EXTENSION) }}">
                    </video>
                  @else
                    <img class="promotion-slider-img"
                      src="{{ dynamicAsset('public/storage/backend/promotion_files/' . $promotion->file_path) }}"
                      style="max-width:40%;">
                  @endif
                </div>

                <input type="file" id="upload" name="file_path"
                  accept="image/png,image/gif,image/jpeg,video/mp4,video/webm,video/ogg"
                  onchange="previewFile()" />
              </div>

              <!-- Mobile Image -->
              <div class="col-md-12 mt-3">
                <label for="mobile_upload" class="form-label">
                  <b>Mobile Image (png, jpg, jpeg)</b>
                </label>

                <div id="mobile-preview-container" class="mb-3">
                  <img class="promotion-slider-img"
                    src="{{ dynamicAsset('public/storage/backend/promotion_files/' . $promotion->mobile_file_path) }}"
                    style="max-width:40%;">
                </div>

                <input type="file" id="mobile_upload" name="mobile_file_path"
                  accept="image/png,image/jpeg,image/jpg"
                  onchange="previewMobileFile()" />
              </div>

              <!-- Product -->
              <div class="col-md-6">
                <label class="form-label"><b>Product</b></label>
                <select class="form-select" name="product_code">
                  <option value="" disabled>Select</option>
                  @foreach($products as $product)
                    <option value="{{ $product->product_code }}"
                      {{ $product->product_code == $promotion->product_code ? 'selected' : '' }}>
                      {{ $product->product_name }}
                    </option>
                  @endforeach
                </select>
              </div>

              <table class="mt-4">
                <tr>
                  <th>
                    <button type="submit" class="btn btn-success">
                      Update Promotion Details
                    </button>
                  </th>
            </form>

                  <th>
                    <form method="get" action="{{ route('backend.website.promotion') }}">
                      <button type="submit" class="btn btn-secondary">Cancel</button>
                    </form>
                  </th>
                </tr>
              </table>

          </div>
        </div>

      </div>
    </div>
  </div>
</section>

<script>
  function previewFile() {
    const file = document.getElementById('upload').files[0];
    const container = document.getElementById('preview-container');
    container.innerHTML = '';

    if (!file) return;

    const url = URL.createObjectURL(file);

    if (file.type.startsWith('image/')) {
      const img = document.createElement('img');
      img.src = url;
      img.style.width = '150px';
      container.appendChild(img);
    } else if (file.type.startsWith('video/')) {
      const video = document.createElement('video');
      video.src = url;
      video.controls = true;
      video.style.width = '100%';
      container.appendChild(video);
    }
  }

  function previewMobileFile() {
    const file = document.getElementById('mobile_upload').files[0];
    const container = document.getElementById('mobile-preview-container');
    container.innerHTML = '';

    if (!file) return;

    const img = document.createElement('img');
    img.src = URL.createObjectURL(file);
    img.style.width = '150px';
    container.appendChild(img);
  }
</script>

@endsection

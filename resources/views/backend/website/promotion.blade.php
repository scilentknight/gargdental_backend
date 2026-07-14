@extends('backend.layout.master')
@section('content')

<div class="pagetitle">
  <h1>Promotion</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item">
        <a class="nav-link" href="{{ route('backend.dashboard') }}">
          <i class="fa fa-dashboard"></i> Dashboard
        </a>
      </li>
      <li class="breadcrumb-item active">Promotion</li>
    </ol>
  </nav>
</div>

<div class="card shadow mb-4">
  <div class="card-header py-3 d-flex justify-content-between align-items-center">
    <h4 class="card-title mb-0">Promotion Files</h4>
    <button data-bs-toggle="modal" data-bs-target="#addPromotionModal" class="btn btn-primary">
      <i class="fa fa-plus"></i> Add Promotion
    </button>
  </div>

  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-bordered align-middle" width="100%">
        <thead class="table-light">
          <tr>
            <th>S.N.</th>
            <th>Product Code</th>
            <th>Desktop Media</th>
            <th>Mobile Image</th>
            <th>Offer</th>
            <th>Publish</th>
            <th>Action</th>
          </tr>
        </thead>

        <tbody>
          @foreach ($promotionData as $index => $promotion)
          <tr>
            <td>{{ $index + 1 }}</td>

            <td>
              <span class="fw-bold">{{ $promotion->product_code }}</span>
            </td>

            <!-- Desktop Image / Video -->
            <td>
              <span class="badge bg-primary mb-1">Desktop</span><br>

              @if(in_array(pathinfo($promotion->file_path, PATHINFO_EXTENSION), ['mp4','webm','ogg']))
                <video controls width="120">
                  <source src="{{ dynamicAsset('public/storage/backend/promotion_files/' . $promotion->file_path) }}">
                </video>
              @else
                <img src="{{ dynamicAsset('public/storage/backend/promotion_files/' . $promotion->file_path) }}"
                     style="max-width:120px;border:1px solid #ddd;padding:4px;">
              @endif
            </td>

            <!-- Mobile Image -->
            <td>
              <span class="badge bg-success mb-1">Mobile</span><br>

              @if($promotion->mobile_file_path)
                <img src="{{ dynamicAsset('public/storage/backend/promotion_files/' . $promotion->mobile_file_path) }}"
                     style="max-width:90px;border:1px solid #ddd;padding:4px;">
              @else
                <span class="text-muted">Not added</span>
              @endif
            </td>

            <!-- Is Offer -->
            <td>
              <div class="form-check form-switch">
                <input class="form-check-input redirect-url"
                  type="checkbox"
                  data-url="{{ route('backend.website.promotion_offer', [$promotion->id, $promotion->is_offer ? 0 : 1]) }}"
                  {{ $promotion->is_offer ? 'checked' : '' }}>
              </div>
            </td>

            <!-- Publish -->
            <td>
              <div class="form-check form-switch">
                <input class="form-check-input redirect-url"
                  type="checkbox"
                  data-url="{{ route('backend.website.promotion_status', [$promotion->id, $promotion->status ? 0 : 1]) }}"
                  {{ $promotion->status ? 'checked' : '' }}>
              </div>
            </td>

            <!-- Action -->
            <td class="text-center">
              <form method="post" action="{{ route('backend.website.promotion_view') }}" class="d-inline">
                @csrf
                <input type="hidden" name="id" value="{{ $promotion->id }}">
                <button class="btn btn-link p-0">
                  <i class="fa fa-info-circle text-info fs-4"></i>
                </button>
              </form>

              <a href="{{ route('backend.website.promotion_edit', $promotion->id) }}" class="mx-1">
                <i class="fa fa-edit text-primary fs-4"></i>
              </a>

              <button data-bs-toggle="modal" data-bs-target="#deletePromotion{{ $promotion->id }}"
                class="btn btn-link p-0">
                <i class="fa fa-trash text-danger fs-4"></i>
              </button>
            </td>
          </tr>

          <!-- Delete Modal -->
          <div class="modal fade" id="deletePromotion{{ $promotion->id }}">
            <div class="modal-dialog modal-dialog-centered">
              <div class="modal-content">
                <div class="modal-header">
                  <h5 class="modal-title text-danger">Delete Promotion</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                  Are you sure you want to delete this promotion file?
                </div>
                <div class="modal-footer">
                  <form method="post" action="{{ route('backend.website.promotion_delete', $promotion->id) }}">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger">Delete</button>
                  </form>
                  <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                </div>
              </div>
            </div>
          </div>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Add Promotion Modal -->
<div class="modal fade" id="addPromotionModal">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Add Promotion</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <form method="post" action="{{ route('backend.website.promotion_add') }}" enctype="multipart/form-data">
        @csrf
        <div class="modal-body">

          <label class="fw-bold">Desktop Image / Video</label>
          <small class="text-muted d-block mb-1">(Shown on desktop website)</small>
          <div id="preview-container" class="mb-2"></div>
          <input type="file" name="file_path" class="form-control" onchange="previewFile()" required>

          <label class="fw-bold mt-3">Mobile Image</label>
          <small class="text-muted d-block mb-1">(Shown on mobile devices)</small>
          <div id="mobile-preview-container" class="mb-2"></div>
          <input type="file" name="mobile_file_path" class="form-control" onchange="previewMobileFile()">

          <label class="fw-bold mt-3">Product</label>
          <select class="form-select" name="product_code" required>
            <option disabled selected>Select Product</option>
            @foreach($products as $product)
              <option value="{{ $product->product_code }}">{{ $product->product_name }}</option>
            @endforeach
          </select>

        </div>

        <div class="modal-footer">
          <button class="btn btn-success">Save Promotion</button>
          <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </form>

    </div>
  </div>
</div>

@endsection

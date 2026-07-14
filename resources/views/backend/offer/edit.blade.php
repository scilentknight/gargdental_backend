@extends('backend.layout.master')
@section('content')<form action="{{ route('backend.offer.update', $offer->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="mb-3">
        <label class="form-label">Title</label>
        <input type="text" name="title" value="{{ old('title', $offer->title) }}" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Offer Image</label>
        <input type="file" name="offer_image" class="form-control">
        @if($offer->offer_image)
            <div class="mt-2">
                <img src="{{ $offer->offer_image_full_url }}" alt="Offer Image" width="150" style="border:1px solid #ccc; padding:2px;">
            </div>
        @endif
    </div>

    <div class="mb-3">
        <label class="form-label">Start Date</label>
        <input type="date" name="start_date" value="{{ old('start_date', $offer->start_date) }}" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">End Date</label>
        <input type="date" name="end_date" value="{{ old('end_date', $offer->end_date) }}" class="form-control">
    </div>

    <div class="mb-3 form-check form-switch">
        <input type="checkbox" name="is_active" value="1" class="form-check-input" id="offerActive" {{ $offer->is_active ? 'checked' : '' }}>
        <label class="form-check-label" for="offerActive">Active</label>
    </div>

    <button type="submit" class="btn btn-primary">Update Offer</button>
</form>
@endsection
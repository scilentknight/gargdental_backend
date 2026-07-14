@extends('backend.layout.master')

@section('content')

<section class="section profile">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-6">
                <div class="card mb-6">
                    <div class="card-body pt-3">
                        <div class="tab-content pt-2">
                            <div class="tab-pane fade show active profile-overview" id="profile-overview">
                                <div style="display: flex; justify-content: space-between; align-items: center;">
                                    <h5 class="card-title">Edit Team Member</h5>
                                </div>

                                <form action="{{ route('backend.compliance.our-team.update', $ourTeam->id) }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')

                                    <div class="col-md-12 mb-3">
                                        <label class="form-label">Name</label>
                                        <input type="text" name="team_name" class="form-control" 
                                               value="{{ old('team_name', $ourTeam->team_name) }}" required>
                                    </div>

                                    <div class="col-md-12 mb-3">
                                        <label class="form-label">Role</label>
                                        <input type="text" name="team_role" class="form-control" 
                                               value="{{ old('team_role', $ourTeam->team_role) }}" required>
                                    </div>

                                    <div class="col-md-12 mb-3">
                                        <label class="form-label">Image</label>
                                        <input type="file" name="team_image" class="form-control">
                                        @if($ourTeam->team_image)
                                            <img src="{{ asset('storage/app/public/' . $ourTeam->team_image) }}" width="60" class="mt-2 rounded">
                                        @endif
                                    </div>

                                    <div class="col-md-12 mb-3">
                                        <label class="form-label">LinkedIn</label>
                                        <input type="url" name="team_linkedin" class="form-control" 
                                               value="{{ old('team_linkedin', $ourTeam->team_linkedin) }}">
                                    </div>

                                    <div class="col-md-12 mb-3">
                                        <label class="form-label">Email</label>
                                        <input type="email" name="team_email" class="form-control" 
                                               value="{{ old('team_email', $ourTeam->team_email) }}">
                                    </div>

                                    <div class="col-md-12 mb-4">
                                        <label class="form-label">Status</label>
                                        <select name="status" class="form-control">
                                            <option value="1" {{ old('status', $ourTeam->status) == 1 ? 'selected' : '' }}>Active</option>
                                            <option value="0" {{ old('status', $ourTeam->status) == 0 ? 'selected' : '' }}>Inactive</option>
                                        </select>
                                    </div>

                                    <div class="text-center">
                                        <button type="submit" class="btn btn-primary">Update Member</button>
                                        <a href="{{ route('backend.compliance.our-team.index') }}" class="btn btn-secondary">Back</a>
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

@extends('backend.layout.master')

@section('content')

<section class="section register min-vh-80 d-flex flex-column align-items-center justify-content-center py-4">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8 col-md-6 d-flex flex-column align-items-center justify-content-center">

        <div class="card mb-6">
          <div class="card-body">
            <h5 class="card-title"><center>Add Team Member</center></h5>

            <form class="row g-3" method="POST" action="{{ route('backend.compliance.our-team.store') }}" enctype="multipart/form-data">
              @csrf

              <div class="col-md-12">
                <label class="form-label">Name</label>
                <input type="text" name="team_name" class="form-control" value="{{ old('team_name') }}" placeholder="Enter name" required>
              </div>

              <div class="col-md-12">
                <label class="form-label">Role</label>
                <input type="text" name="team_role" class="form-control" value="{{ old('team_role') }}" placeholder="Enter role" required>
              </div>

              <div class="col-md-12">
                <label class="form-label">Image</label>
                <input type="file" name="team_image" class="form-control">
              </div>

              <div class="col-md-12">
                <label class="form-label">LinkedIn</label>
                <input type="url" name="team_linkedin" class="form-control" value="{{ old('team_linkedin') }}" placeholder="https://linkedin.com/in/...">
              </div>

              <div class="col-md-12">
                <label class="form-label">Email</label>
                <input type="email" name="team_email" class="form-control" value="{{ old('team_email') }}" placeholder="Enter email">
              </div>

              <div class="col-md-12">
                <label class="form-label">Status</label>
                <select name="status" class="form-control">
                  <option value="1" {{ old('status') == 1 ? 'selected' : '' }}>Active</option>
                  <option value="0" {{ old('status') == 0 ? 'selected' : '' }}>Inactive</option>
                </select>
              </div>

              <table>
                <tr>
                  <th>
                  <div class="d-flex justify-content-evenly">
                  <button type="submit" class="btn btn-success">Add Our Team</button>
                  <a href="{{ route('backend.compliance.our-team.index') }}" class="btn btn-secondary">Back</a>
                  </div>
                  </th>
                  <th>
                  </th>
                </tr>
              </table>

            </form>
          </div>
        </div>

      </div>
    </div>
  </div>
</section>

@endsection

@extends('backend.layout.master')
@section('content')

<div class="pagetitle">
  <h1>Our Team</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item">
        <a class="nav-link" style="border:none" href="{{ route('backend.dashboard') }}">
          <i class="fa fa-dashboard"></i><span> Dashboard</span>
        </a>
      </li>
      <li class="breadcrumb-item active">Our Team</li>
    </ol>
  </nav>
</div>

<div class="card shadow mb-4">
  <div class="card-header py-3 d-flex justify-content-between">
    <h4 class="card-title mb-0">Our Team Members</h4>
    <a href="{{ route('backend.compliance.our-team.create') }}" class="btn btn-primary">Add New</a>
  </div>

  <div class="card-body">
    <div class="mb-3">
      <label for="statusFilter" class="form-label">Filter by Status</label>
      <select id="statusFilter" class="form-select" style="width:200px;">
        <option value="">All</option>
        <option value="1">Active</option>
        <option value="0">Inactive</option>
      </select>
    </div>

    <div class="table-responsive">
      <table class="table table-bordered" id="ourTeamTable" width="100%" cellspacing="0"
             data-url="{{ route('backend.compliance.our-team.index') }}">
        <thead>
          <tr>
            <th>S.N.</th>
            <th>Name</th>
            <th>Role</th>
            <th>Image</th>
            <th>LinkedIn</th>
            <th>Email</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
      </table>
    </div>
  </div>
</div>

@endsection

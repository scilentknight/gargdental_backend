@extends('backend.layout.master')
@section('title','User Groups')
@push('css_or_js')
<style>
    /* Card Header Icon */
    .card-header-icon img { width: 40px; height: 40px; }

    /* Table Styling */
    .table th, .table td { vertical-align: middle; }
    .table thead { background-color: #f7f7f7; }
    .table tbody tr:hover { background-color: #f1f8ff; }

    /* Badges */
    .badge-soft-dark { background-color: #e2e3e5; color: #495057; }

    /* Switch toggle */
    .form-switch .form-check-input {
        width: 50px;
        height: 25px;
        margin-left: 0;
    }
    .form-switch .form-check-input:checked {
        background-color: #4e73df;
    }

    /* Switch label spacing */
    .form-switch .form-check-label {
        margin-left: 10px;
        font-weight: 500;
    }

    /* Buttons */
    .btn--primary { background-color: #4e73df; border: none; color: #fff; }
    .btn--primary:hover { background-color: #2e59d9; color: #fff; }
    .btn--reset { background-color: #f8f9fc; border: 1px solid #d1d3e2; color: #6c757d; }

    /* Empty data */
    .empty--data { text-align: center; padding: 40px; }
    .empty--data img { max-width: 200px; margin-bottom: 20px; }

    /* Tooltip for modules */
    [data-toggle="tooltip"] { cursor: pointer; }

    /* Icon spacing */
    .module-icon { margin-right: 6px; }
</style>
@endpush

@section('content')
@if ($message = Session::get('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ $message }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif
<div class="content container-fluid">

    <!-- Page Header -->
    <div class="page-header d-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800 d-flex align-items-center">
            <img src="{{dynamicAsset('/public/assets/admin/img/role.png')}}" class="mr-2" alt="Role Icon">
            User Groups
        </h1>
    </div>

    <!-- Create Role Card -->
    <div class="card mb-4 shadow-sm">
    <div class="card-body">
        <form action="{{route('backend.custom-role.store')}}" method="post">
            @csrf
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label" for="name">Group Name</label>
                    <input type="text" name="name" class="form-control" placeholder="Role Name Example" maxlength="191">
                </div>
            </div>

            <h5 class="mb-3">Manage Module Permissions</h5>

            <div class="row">
                <!-- Products Module Card -->
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <div class="card-header bg-primary text-white d-flex align-items-center">
                            <span class="module-icon">📦</span>
                            <h6 class="mb-0 ml-2">Products</h6>
                        </div>
                        <div class="card-body">
                            <div class="form-switch mb-2">
                                <input class="form-check-input" type="checkbox" name="modules[]" value="product-add" id="product-add">
                                <label class="form-check-label" for="product-add">Add Product</label>
                            </div>
                            <div class="form-switch mb-2">
                                <input class="form-check-input" type="checkbox" name="modules[]" value="product-edit" id="product-edit">
                                <label class="form-check-label" for="product-edit">Edit Product</label>
                            </div>
                            <div class="form-switch mb-2">
                                <input class="form-check-input" type="checkbox" name="modules[]" value="product-view" id="product-view">
                                <label class="form-check-label" for="product-view">View Products</label>
                            </div>
                            <div class="form-switch">
                                <input class="form-check-input" type="checkbox" name="modules[]" value="product-status" id="product-status">
                                <label class="form-check-label" for="product-status">Change Status</label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Orders Module Card -->
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <div class="card-header bg-success text-white d-flex align-items-center">
                            <span class="module-icon">🛒</span>
                            <h6 class="mb-0 ml-2">Manage Orders</h6>
                        </div>
                       <div class="card-body">
                                        <div class="form-switch mb-2">
                                            <input class="form-check-input" type="checkbox" name="modules[]" value="order-view" id="order-view">
                                            <label class="form-check-label" for="order-view">Order View</label>
                                        </div>
                                    </div>
                    </div>
                </div>

                <!-- Categories Module Card -->
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <div class="card-header bg-info text-white d-flex align-items-center">
                            <span class="module-icon">📂</span>
                            <h6 class="mb-0 ml-2">Categories</h6>
                        </div>
                        <div class="card-body">
                            <div class="form-switch mb-2">
                                <input class="form-check-input" type="checkbox" name="modules[]" value="categories-add" id="categories-add">
                                <label class="form-check-label" for="categories-add">Add Category</label>
                            </div>
                            <div class="form-switch mb-2">
                                <input class="form-check-input" type="checkbox" name="modules[]" value="categories-edit" id="categories-edit">
                                <label class="form-check-label" for="categories-edit">Edit Category</label>
                            </div>
                            <div class="form-switch mb-2">
                                <input class="form-check-input" type="checkbox" name="modules[]" value="categories-view" id="categories-view">
                                <label class="form-check-label" for="categories-view">View Categories</label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Customers Module Card -->
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <div class="card-header bg-warning text-white d-flex align-items-center">
                            <span class="module-icon">👤</span>
                            <h6 class="mb-0 ml-2">Customers</h6>
                        </div>
                        <div class="card-body">
                            <div class="form-switch mb-2">
                                <input class="form-check-input" type="checkbox" name="modules[]" value="customer-view" id="customer-view">
                                <label class="form-check-label" for="customer-view">View Customers</label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Brands Module Card -->
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <div class="card-header bg-danger text-white d-flex align-items-center">
                            <span class="module-icon">🏷️</span>
                            <h6 class="mb-0 ml-2">Brands</h6>
                        </div>
                        <div class="card-body">
                            <div class="form-switch mb-2">
                                <input class="form-check-input" type="checkbox" name="modules[]" value="brands-add" id="brands-add">
                                <label class="form-check-label" for="brands-add">Add Brand</label>
                            </div>
                            <div class="form-switch mb-2">
                                <input class="form-check-input" type="checkbox" name="modules[]" value="brands-edit" id="brands-edit">
                                <label class="form-check-label" for="brands-edit">Edit Brand</label>
                            </div>
                            <div class="form-switch mb-2">
                                <input class="form-check-input" type="checkbox" name="modules[]" value="brands-view" id="brands-view">
                                <label class="form-check-label" for="brands-view">View Brands</label>
                            </div>
                            <div class="form-switch mb-2">
                                <input class="form-check-input" type="checkbox" name="modules[]" value="brands-status" id="brands-status">
                                <label class="form-check-label" for="brands-status">Status Brands</label>
                            </div>
                             <div class="form-switch mb-2">
                                <input class="form-check-input" type="checkbox" name="modules[]" value="brands-top" id="brands-top">
                                <label class="form-check-label" for="brands-top">Status Top</label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Clinic Setup Module Card -->
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <div class="card-header bg-secondary text-white d-flex align-items-center">
                            <span class="module-icon">🏥</span>
                            <h6 class="mb-0 ml-2">Manage Clinic Setup</h6>
                        </div>
                        <div class="card-body">
                            <div class="form-switch mb-2">
                                <input class="form-check-input" type="checkbox" name="modules[]" value="view-setup-page" id="view-setup-page">
                                <label class="form-check-label" for="view-setup-page">View Setup Page</label>
                            </div>
                            <div class="form-switch mb-2">
                                <input class="form-check-input" type="checkbox" name="modules[]" value="view-setup-request-list" id="view-setup-request-list">
                                <label class="form-check-label" for="view-setup-request-list">View Setup Request List</label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Coupons Module Card -->
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <div class="card-header bg-dark text-white d-flex align-items-center">
                            <span class="module-icon">🎟️</span>
                            <h6 class="mb-0 ml-2">Coupons</h6>
                        </div>
                        <div class="card-body">
                            <div class="form-switch mb-2">
                                <input class="form-check-input" type="checkbox" name="modules[]" value="coupons-add" id="coupons-add">
                                <label class="form-check-label" for="coupons-add">Add Coupon</label>
                            </div>
                            <div class="form-switch mb-2">
                                <input class="form-check-input" type="checkbox" name="modules[]" value="coupons-edit" id="coupons-edit">
                                <label class="form-check-label" for="coupons-edit">Edit Coupon</label>
                            </div>
                            <div class="form-switch mb-2">
                                <input class="form-check-input" type="checkbox" name="modules[]" value="coupons-view" id="coupons-view">
                                <label class="form-check-label" for="coupons-view">View Coupons</label>
                            </div>
                            <div class="form-switch">
                                            <input class="form-check-input" type="checkbox" name="modules[]" value="coupons-status" id="coupons-status">
                                            <label class="form-check-label" for="coupons-status">Status Coupon</label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Analytics Module Card -->
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <div class="card-header bg-success text-white d-flex align-items-center">
                            <span class="module-icon">👥</span>
                            <h6 class="mb-0 ml-2">System Users</h6>
                        </div>
                        <div class="card-body">
                            <div class="form-switch">
                                            <input class="form-check-input" type="checkbox" name="modules[]" value="users-view" id="users-view">
                                            <label class="form-check-label" for="users-view">Users Add</label>
                                        </div>
                                        <div class="form-switch">
                                            <input class="form-check-input" type="checkbox" name="modules[]" value="custom-role-view" id="custom-role-view">
                                            <label class="form-check-label" for="custom-role-view">Manage Permissions</label>
                                        </div>
                        </div>
                    </div>
                </div>
                
            <div class="col-md-4 mb-4">
    <div class="card h-100">
        <div class="card-header bg-success text-white d-flex align-items-center">
            <span class="module-icon">📜</span>
            <h6 class="mb-0 ml-2">Audit Management</h6>
        </div>
        <div class="card-body">
            <div class="form-switch">
                <input class="form-check-input" type="checkbox" name="modules[]" value="system-audit" id="system-audit">
                <label class="form-check-label" for="system-audit">Audit Logs View</label>
            </div>
        </div>
    </div>
</div>
            </div>

            <div class="mt-4 d-flex justify-content-end gap-2">
                <button type="reset" id="reset_btn" class="btn btn--reset">Reset</button>
                <button type="submit" class="btn btn--primary">Submit</button>
            </div>
        </form>
    </div>
</div>
   <div class="card shadow mb-4">
  <div class="card-header py-3">
    <h4 class="card-title" style="display: inline-block;">User Group Table</h4>
  </div>&nbsp;

  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-bordered" id="userGroupsTable" data-url="{{ route('backend.custom-role.list') }}" width="100%" cellspacing="0">
        <thead>
          <tr>
            <th>S.N.</th>
            <th>Group Name</th>
            <th>Modules Permission</th>
            <th>Created At</th>
            <th class="text-center">Action</th>
          </tr>
        </thead>
      </table>
    </div>
  </div>
</div>
@endsection

@push('script_2')
<script>
"use strict";

// Search Form AJAX
$('#search-form').on('submit', function (e) {
    e.preventDefault();
    let formData = new FormData(this);
    $.ajaxSetup({ headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')} });
    $.post({
        url: '{{route('backend.custom-role.search')}}',
        data: formData,
        cache: false,
        contentType: false,
        processData: false,
        beforeSend: function() { $('#loading').show(); },
        success: function(data) {
            $('#set-rows').html(data.view);
            $('#itemCount').html(data.count);
            $('.page-area').hide();
        },
        complete: function() { $('#loading').hide(); },
    });
});

// Datatable Initialization
$(document).ready(function() {
    $.HSCore.components.HSDatatables.init($('#columnSearchDatatable'));
});

// Reset Button
$('#reset_btn').click(function(){ location.reload(true); });

// Select All Checkboxes (if added later)
$('#select-all').on('change', function(){
    $('.check--item-wrapper .check-item .form-check-input').prop('checked', this.checked);
});
</script>
@endpush

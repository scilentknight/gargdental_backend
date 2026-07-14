@extends('backend.layout.master')
@section('title','User Group')
@push('css_or_js')

@endpush

@section('content')
<div class="content container-fluid">

    <!-- Page Heading -->
    <div class="page-header">
        <h1 class="page-header-title mb-2 text-capitalize">
            <div class="card-header-icon d-inline-flex mr-2 img">
                <img src="{{dynamicAsset('/public/assets/admin/img/role.png')}}" alt="public">
            </div>
            <span>
                User Role Permission Management
            </span>
        </h1>
    </div>

    <!-- Content Row -->
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <form action="{{route('backend.custom-role.update',[$role['id']])}}" method="post">
                    @csrf
                        <div class="form-group">
                            <label for="name">Role Name</label>
                            <input type="text" name="name" class="form-control" id="name" value="{{$role['name']}}" placeholder="Enter a role name" required>
                        </div>

                        <label class="input-label " for="modules">Module Permission : </label>
                        <hr>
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
                                            <input class="form-check-input" type="checkbox" name="modules[]" value="product-add" id="product-add" {{in_array('product-add',(array)json_decode($role['modules']))?'checked':''}}>
                                            <label class="form-check-label" for="product-add">Add Product</label>
                                        </div>
                                        <div class="form-switch mb-2">
                                            <input class="form-check-input" type="checkbox" name="modules[]" value="product-edit" id="product-edit" {{in_array('product-edit',(array)json_decode($role['modules']))?'checked':''}}>
                                            <label class="form-check-label" for="product-edit">Edit Product</label>
                                        </div>
                                        <div class="form-switch mb-2">
                                            <input class="form-check-input" type="checkbox" name="modules[]" value="product-view" id="product-view" {{in_array('product-view',(array)json_decode($role['modules']))?'checked':''}}>
                                            <label class="form-check-label" for="product-view">View Products</label>
                                        </div>
                                        <div class="form-switch">
                                            <input class="form-check-input" type="checkbox" name="modules[]" value="product-status" id="product-status" {{in_array('product-status',(array)json_decode($role['modules']))?'checked':''}}>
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
                                        <h6 class="mb-0 ml-2">Orders</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="form-switch mb-2">
                                            <input class="form-check-input" type="checkbox" name="modules[]" value="order-view" id="order-view" {{in_array('order-view',(array)json_decode($role['modules']))?'checked':''}}>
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
                                            <input class="form-check-input" type="checkbox" name="modules[]" value="categories-add" id="categories-add" {{in_array('categories-add',(array)json_decode($role['modules']))?'checked':''}}>
                                            <label class="form-check-label" for="categories-add">Add Category</label>
                                        </div>
                                        <div class="form-switch mb-2">
                                            <input class="form-check-input" type="checkbox" name="modules[]" value="categories-edit" id="categories-edit" {{in_array('categories-edit',(array)json_decode($role['modules']))?'checked':''}}>
                                            <label class="form-check-label" for="categories-edit">Edit Category</label>
                                        </div>
                                        <div class="form-switch mb-2">
                                            <input class="form-check-input" type="checkbox" name="modules[]" value="categories-view" id="categories-view" {{in_array('categories-view',(array)json_decode($role['modules']))?'checked':''}}>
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
                                            <input class="form-check-input" type="checkbox" name="modules[]" value="customer-view" id="customer-view" {{in_array('customer-view',(array)json_decode($role['modules']))?'checked':''}}>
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
                                            <input class="form-check-input" type="checkbox" name="modules[]" value="brands-add" id="brands-add" {{in_array('brands-add',(array)json_decode($role['modules']))?'checked':''}}>
                                            <label class="form-check-label" for="brands-add">Add Brand</label>
                                        </div>
                                        <div class="form-switch mb-2">
                                            <input class="form-check-input" type="checkbox" name="modules[]" value="brands-edit" id="brands-edit" {{in_array('brands-edit',(array)json_decode($role['modules']))?'checked':''}}>
                                            <label class="form-check-label" for="brands-edit">Edit Brand</label>
                                        </div>
                                        <div class="form-switch mb-2">
                                            <input class="form-check-input" type="checkbox" name="modules[]" value="brands-view" id="brands-view" {{in_array('brands-view',(array)json_decode($role['modules']))?'checked':''}}>
                                            <label class="form-check-label" for="brands-view">View Brands</label>
                                        </div>
                                        <div class="form-switch mb-2">
                                  <input class="form-check-input" type="checkbox" name="modules[]" value="brands-status" id="brands-status" {{in_array('brands-status',(array)json_decode($role['modules']))?'checked':''}}>
                                <label class="form-check-label" for="brands-status">Status Brands</label>
                            </div>
                             <div class="form-switch mb-2">
                                <input class="form-check-input" type="checkbox" name="modules[]" value="brands-top" id="brands-top" {{in_array('brands-top',(array)json_decode($role['modules']))?'checked':''}}>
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
                                            <input class="form-check-input" type="checkbox" name="modules[]" value="view-setup-page" id="view-setup-page" {{in_array('view-setup-page',(array)json_decode($role['modules']))?'checked':''}}>
                                            <label class="form-check-label" for="view-setup-page">View Setup Page</label>
                                        </div>
                                        <div class="form-switch mb-2">
                                            <input class="form-check-input" type="checkbox" name="modules[]" value="view-setup-request-list" id="view-setup-request-list" {{in_array('view-setup-request-list',(array)json_decode($role['modules']))?'checked':''}}>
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
                                            <input class="form-check-input" type="checkbox" name="modules[]" value="coupons-add" id="coupons-add" {{in_array('coupons-add',(array)json_decode($role['modules']))?'checked':''}}>
                                            <label class="form-check-label" for="coupons-add">Add Coupon</label>
                                        </div>
                                        <div class="form-switch mb-2">
                                            <input class="form-check-input" type="checkbox" name="modules[]" value="coupons-edit" id="coupons-edit" {{in_array('coupons-edit',(array)json_decode($role['modules']))?'checked':''}}>
                                            <label class="form-check-label" for="coupons-edit">Edit Coupon</label>
                                        </div>
                                        <div class="form-switch mb-2">
                                            <input class="form-check-input" type="checkbox" name="modules[]" value="coupons-view" id="coupons-view" {{in_array('coupons-view',(array)json_decode($role['modules']))?'checked':''}}>
                                            <label class="form-check-label" for="coupons-view">View Coupons</label>
                                        </div>
                                        <div class="form-switch">
                                            <input class="form-check-input" type="checkbox" name="modules[]" value="coupons-status" id="coupons-status" {{in_array('coupons-status',(array)json_decode($role['modules']))?'checked':''}}>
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
                                            <input class="form-check-input" type="checkbox" name="modules[]" value="users-view" id="users-view" {{in_array('users-view',(array)json_decode($role['modules']))?'checked':''}}>
                                            <label class="form-check-label" for="users-view">Users Add</label>
                                        </div>
                                        <div class="form-switch">
                                            <input class="form-check-input" type="checkbox" name="modules[]" value="custom-role-view" id="custom-role-view" {{in_array('custom-role-view',(array)json_decode($role['modules']))?'checked':''}}>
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
                <input class="form-check-input" type="checkbox" name="modules[]" value="system-audit" id="system-audit" {{in_array('system-audit',(array)json_decode($role['modules']))?'checked':''}}>
                <label class="form-check-label" for="system-audit">Audit Logs View</label>
            </div>
        </div>
    </div>
</div>
                            
                        </div>

                        <button type="submit" class="btn btn-primary">Update</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('script')
@endpush
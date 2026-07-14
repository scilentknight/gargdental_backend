@extends('backend.layout.master')

@section('title', 'Audit Logs')

@section('content')
<style>
    /* Custom Professional Table Styling */
    .custom-table-container {
        background: white;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        margin-top: 20px;
    }
    .table thead th {
        background-color: #f8fafd;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.5px;
        font-weight: 600;
        color: #677788;
        border-bottom: 1px solid #e7eaf3;
        padding: 12px 15px;
        white-space: nowrap;
    }
    .table tbody td {
        padding: 12px 15px;
        vertical-align: middle;
        border-top: 1px solid #f0f0f0;
    }
    
    /* Action Badge Styling */
    .badge-soft-update { background: #e7f6f8; color: #00c9db; border: 1px solid #d1f2f5; }
    .badge-soft-create { background: #f0faf7; color: #00c9a7; border: 1px solid #d4f0e9; }
    .badge-soft-delete { background: #fff2f2; color: #ed4c78; border: 1px solid #ffe5e5; }
    
    /* Filter Container */
    .filter-container {
        display: flex;
        gap: 15px;
        align-items: flex-end;
        flex-wrap: wrap;
        margin-bottom: 20px;
        padding: 20px;
        background: #f8fafd;
        border-radius: 8px;
        border: 1px solid #e7eaf3;
    }
    
    .filter-group {
        flex: 1;
        min-width: 200px;
    }
    
    .filter-label {
        display: block;
        margin-bottom: 8px;
        font-size: 0.875rem;
        font-weight: 600;
        color: #495057;
    }
    
    .filter-select, .filter-input {
        width: 100%;
        padding: 8px 12px;
        border: 1px solid #ced4da;
        border-radius: 4px;
        font-size: 0.875rem;
        transition: all 0.2s;
    }
    
    .filter-select:focus, .filter-input:focus {
        border-color: #377dff;
        box-shadow: 0 0 0 0.2rem rgba(55, 125, 255, 0.25);
        outline: none;
    }
    
    .date-range-container {
        display: flex;
        gap: 10px;
        align-items: center;
    }
    
    .date-input {
        flex: 1;
    }
    
    .filter-buttons {
        display: flex;
        gap: 10px;
        align-items: center;
        margin-top: 5px;
    }
    
    .btn-filter {
        padding: 8px 20px;
        font-size: 0.875rem;
    }
    
    .btn-reset {
        padding: 8px 15px;
        font-size: 0.875rem;
    }
    
    .quick-date-btn {
        padding: 6px 12px;
        font-size: 0.75rem;
        margin-right: 5px;
        margin-bottom: 5px;
        border: 1px solid #dee2e6;
        background: white;
        border-radius: 4px;
        cursor: pointer;
        transition: all 0.2s;
    }
    
    .quick-date-btn:hover {
        background: #f8f9fa;
        border-color: #377dff;
    }
    
    .quick-date-btn.active {
        background: #377dff;
        color: white;
        border-color: #377dff;
    }
    
    .quick-dates-container {
        display: flex;
        flex-wrap: wrap;
        gap: 5px;
        margin-top: 10px;
    }

    /* --- Custom Modal Styling --- */
    .modal {
        display: none !important;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: 1050;
        overflow-y: auto;
    }
    
    .modal.show-modal {
        display: block !important;
        background-color: rgba(0, 0, 0, 0.5);
    }
    
    .modal-dialog {
        position: relative;
        width: auto;
        margin: 30px auto;
        max-width: 900px;
    }
    
    .modal-content {
        background-color: #fff;
        border-radius: 8px;
        box-shadow: 0 5px 15px rgba(0,0,0,.2);
    }
    
    .modal-header {
        padding: 15px 20px;
        border-bottom: 1px solid #e9ecef;
        background-color: #f8f9fa;
        border-top-left-radius: 8px;
        border-top-right-radius: 8px;
    }
    
    .modal-body {
        padding: 20px;
        max-height: 70vh;
        overflow-y: auto;
    }
    
    body.modal-open {
        overflow: hidden;
    }

    /* Modal Table Styling */
    .modal-table-container {
        max-height: 300px;
        overflow-y: auto;
        border: none;
        border-radius: 5px;
        margin-bottom: 25px;
        background: #fff;
    }
    
    .modal-table {
        margin-bottom: 0;
        width: 100%;
        border-collapse: collapse;
        border: 1px solid #e0e0e0;
    }
    
    .modal-table thead {
        position: sticky;
        top: 0;
        z-index: 10;
    }
    
    .modal-table thead th {
        background-color: #f8f9fa;
        padding: 10px 15px;
        border-bottom: 2px solid #dee2e6;
        font-weight: 600;
        color: #333;
        text-align: left;
    }
    
    .modal-table tbody td {
        padding: 10px 15px;
        border-bottom: 1px solid #f0f0f0;
        word-break: break-word;
        vertical-align: top;
    }
    
    .modal-table tbody tr:last-child td {
        border-bottom: none;
    }
    
    .modal-table tbody tr:hover {
        background-color: #f8f9fa;
    }
    
    /* Highlight changed values in new data */
    .changed-value {
        color: #155724;
        font-weight: 500;
        border-left: 3px solid #28a745 !important;
        padding-left: 10px;
        background-color: #f8fff9;
    }
    
    .changes-label {
        font-size: 0.875rem;
        font-weight: 700;
        margin-bottom: 10px;
        display: block;
        padding-bottom: 5px;
        border-bottom: 2px solid;
    }
    
    .old-data-label {
        color: #dc3545;
        border-bottom-color: #dc3545;
    }
    
    .new-data-label {
        color: #28a745;
        border-bottom-color: #28a745;
    }
    
    /* Value display */
    .json-value {
        font-family: 'SFMono-Regular', Consolas, 'Liberation Mono', Menlo, monospace;
        font-size: 12px;
        background: #f8f9fa;
        padding: 4px 8px;
        border-radius: 4px;
        word-break: break-all;
        white-space: pre-wrap;
        border-left: 3px solid #6c757d;
    }
    
    .value-null {
        color: #6c757d;
        font-style: italic;
        background: #f8f9fa;
        padding: 2px 6px;
        border-radius: 3px;
    }
    
    .value-empty {
        color: #6c757d;
        font-style: italic;
        background: #f8f9fa;
        padding: 2px 6px;
        border-radius: 3px;
    }
    
    /* Sensitive data styling */
    .sensitive-value {
        background: #fff3cd;
        color: #856404;
        padding: 2px 6px;
        border-radius: 3px;
        font-style: italic;
        border: 1px solid #ffeaa7;
    }
    
    /* No data message */
    .no-data-message {
        text-align: center;
        padding: 40px 20px;
        color: #6c757d;
        background: #f8f9fa;
        border-radius: 5px;
        border: 1px dashed #dee2e6;
    }
    
    /* Relationship data styling */
    .relationship-value {
        background: #e7f3ff;
        padding: 8px;
        border-radius: 4px;
        border: 1px solid #cfe2ff;
        margin-top: 5px;
    }
    
    .relationship-key {
        font-weight: 600;
        color: #0d6efd;
        font-size: 0.85rem;
    }
    
    .relationship-item {
        padding: 3px 0;
        border-bottom: 1px dashed #dee2e6;
    }
    
    .relationship-item:last-child {
        border-bottom: none;
    }
    
    /* Log info header */
    .log-info-header {
        background: #f8f9fa;
        padding: 15px;
        border-radius: 6px;
        margin-bottom: 20px;
        border: 1px solid #e9ecef;
    }
    
    .info-row {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
        margin-bottom: 5px;
    }
    
    .info-item {
        flex: 1;
        min-width: 200px;
    }
    
    .info-label {
        font-weight: 600;
        color: #495057;
        font-size: 0.85rem;
        margin-bottom: 2px;
    }
    
    .info-value {
        color: #212529;
        font-size: 0.9rem;
        word-break: break-all;
    }
    
    .truncate-text {
        max-width: 200px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        display: inline-block;
        vertical-align: middle;
    }
    
    @media (max-width: 768px) {
        .filter-container {
            flex-direction: column;
        }
        
        .filter-group {
            min-width: 100%;
        }
        
        .date-range-container {
            flex-direction: column;
        }
        
        .filter-buttons {
            width: 100%;
            justify-content: space-between;
        }
        
        .table-responsive {
            overflow-x: auto;
        }
        
        .modal-dialog {
            margin: 10px;
            max-width: 95%;
        }
        
        .modal-table-container {
            max-height: 250px;
        }
        
        .info-item {
            min-width: 100%;
        }
    }
</style>

<div class="content container-fluid">
    <div class="page-header">
        <div class="row align-items-center">
            <div class="col-sm mb-2 mb-sm-0">
                <h1 class="page-header-title"><i class="tio-filter-list"></i> Audit Logs</h1>
                <p class="page-header-text">Track all administrative actions across the system.</p>
            </div>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="card">
        <div class="card-body" style="padding: 20px;">
            <form action="{{ route('backend.audit.index') }}" method="GET" id="auditFilterForm">
                <div class="filter-container">
                    <!-- Date Range -->
                    <div class="filter-group">
                        <label class="filter-label">Date Range</label>
                        <div class="date-range-container">
                            <input type="date" name="from_date" value="{{ request('from_date') }}" class="filter-input date-input" id="fromDate">
                            <span>to</span>
                            <input type="date" name="to_date" value="{{ request('to_date') }}" class="filter-input date-input" id="toDate">
                        </div>
                        
                        <!-- Quick Date Filters -->
                        <div class="quick-dates-container">
                            <button type="button" class="quick-date-btn" data-days="1">Today</button>
                            <button type="button" class="quick-date-btn" data-days="7">Last 7 Days</button>
                            <button type="button" class="quick-date-btn" data-days="30">Last 30 Days</button>
                            <button type="button" class="quick-date-btn" data-month="1">This Month</button>
                            <button type="button" class="quick-date-btn" data-month="3">Last 3 Months</button>
                            <button type="button" class="quick-date-btn" data-year="1">This Year</button>
                            <button type="button" class="quick-date-btn" data-clear="1">Clear Dates</button>
                        </div>
                    </div>
                    
                    <!-- Role Filter -->
                    <div class="filter-group">
                        <label class="filter-label">Filter by Role</label>
                        <select name="role_id" class="filter-select">
                            <option value="">All Roles</option>
                            @foreach($roles as $role)
                                <option value="{{ $role->id }}" {{ request('role_id') == $role->id ? 'selected' : '' }}>
                                    {{ $role->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <!-- Admin Filter -->
                    <div class="filter-group">
                        <label class="filter-label">Filter by Admin</label>
                        <select name="admin_id" class="filter-select">
                            <option value="">All Admins</option>
                            @foreach($admins as $admin)
                                <option value="{{ $admin->id }}" {{ request('admin_id') == $admin->id ? 'selected' : '' }}>
                                    {{ $admin->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <!-- Module Filter -->
                    <div class="filter-group">
                        <label class="filter-label">Filter by Module</label>
                        <select name="module" class="filter-select">
                            <option value="">All Modules</option>
                            @foreach($modules as $module)
                                <option value="{{ $module }}" {{ request('module') == $module ? 'selected' : '' }}>
                                    {{ $module }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <!-- Model Type Filter -->
                    <div class="filter-group">
    <label class="filter-label">Filter by Model</label>
    <select name="model_type" class="filter-select">
        <option value="">All Models</option>
        @foreach($logs->pluck('model_type')->unique()->filter() as $modelType)
            @php
                $modelName = class_basename($modelType);
            @endphp
            <option value="{{ $modelType }}" {{ request('model_type') == $modelType ? 'selected' : '' }}>
                {{ $modelName }}
            </option>
        @endforeach
    </select>
</div>
                    
                    <!-- Action Filter -->
                    <div class="filter-group">
                        <label class="filter-label">Filter by Action</label>
                        <select name="action" class="filter-select">
                            <option value="">All Actions</option>
                            <option value="create" {{ request('action') == 'create' ? 'selected' : '' }}>Create</option>
                            <option value="update" {{ request('action') == 'update' ? 'selected' : '' }}>Update</option>
                            <option value="delete" {{ request('action') == 'delete' ? 'selected' : '' }}>Delete</option>
                        </select>
                    </div>
                    
                    <!-- Search -->
                    <div class="filter-group">
                        <label class="filter-label">Search</label>
                        <input type="text" name="search" value="{{ request('search') }}" class="filter-input" placeholder="Search IP, details...">
                    </div>
                </div>
                
                <!-- Filter Buttons -->
                <div class="filter-buttons">
                    <button type="submit" class="btn btn-primary btn-filter">
                        <i class="tio-filter-list"></i> Apply Filters
                    </button>
                    
                    <a href="{{ route('backend.audit.index') }}" class="btn btn-outline-secondary btn-reset">
                        <i class="tio-clear"></i> Reset Filters
                    </a>
                    
                    <div class="ml-auto">
                        <a href="{{ route('backend.audit.export', request()->all()) }}" class="btn btn-success">
                            <i class="tio-download-to"></i> Export Excel
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Audit Logs Table -->
    <div class="card custom-table-container">
        <div class="card-header border-0">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Audit Logs ({{ $logs->total() }} records)</h5>
                <div class="text-muted">
                    Showing {{ $logs->firstItem() }} to {{ $logs->lastItem() }} of {{ $logs->total() }} entries
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover table-borderless table-thead-bordered table-nowrap table-align-middle card-table">
                <thead>
                    <tr>
                        <th>SL</th>
                        <th>Admin</th>
                        <th>Role</th>
                        <th>Action</th>
                        <th>Module</th>
                        <!--<th>Model</th>-->
                        <!--<th>Model ID</th>-->
                        <th>IP Address</th>
                        <th>Time</th>
                        <th class="text-center">Changes</th>
                    </tr>
                </thead>

                <tbody>
                @foreach($logs as $key => $log)
                    @php
                        // Prepare data for modal - observer stores full records
                        $oldData = $log->old_data;
                        $newData = $log->new_data;
                        
                        // Convert to array for data attribute
                        $oldDataJson = !empty($oldData) ? (is_string($oldData) ? $oldData : json_encode($oldData)) : '{}';
                        $newDataJson = !empty($newData) ? (is_string($newData) ? $newData : json_encode($newData)) : '{}';
                    @endphp
                    <tr>
                        <td>{{ $logs->firstItem() + $key }}</td>
                        <td>
                            <span class="font-weight-bold text-dark">
                                {{ $log->admin ? $log->admin->name : 'Deleted Admin' }}
                                </span>
                        </td>
                        <td>
                            <!--<span class="badge badge-soft-info">-->
                                {{ $log->admin->role->name ?? 'N/A' }}
                            <!--</span>-->
                        </td>
                        <td>
                            @php($action = strtolower($log->action))
                            <span class="badge {{ $action == 'update' ? 'badge-soft-update' : ($action == 'create' ? 'badge-soft-create' : 'badge-soft-delete') }} text-capitalize px-3 py-1">
                                {{ $action }}
                            </span>
                        </td>
                        <td>
                            <!--<span class="badge badge-soft-secondary text-uppercase">-->
                                {{ $log->module }}
                            <!--</span>-->
                        </td>
                        <!--<td>-->
                        <!--    <span class="text-dark" title="{{ $log->model_type }}">-->
                        <!--        {{ class_basename($log->model_type) }}-->
                        <!--    </span>-->
                        <!--</td>-->
                        <!--<td>-->
                        <!--    <code>{{ $log->model_id }}</code>-->
                        <!--</td>-->
                        <td><code>{{ $log->ip }}</code></td>
                        <td>
                            <div class="d-flex flex-column">
                                <span class="text-dark">{{ $log->created_at->format('d M Y') }}</span>
                                <small class="text-muted">{{ $log->created_at->format('h:i A') }}</small>
                            </div>
                        </td>
                        <td class="text-center">
                            <button class="btn btn-outline-primary btn-sm shadow-sm view-details-btn" 
                                    data-log-id="{{ $log->id }}"
                                    data-model-type="{{ $log->model_type }}"
                                    data-model-id="{{ $log->model_id }}"
                                    data-action="{{ $log->action }}"
                                    data-module="{{ $log->module }}"
                                    data-admin="{{ $log->admin ? $log->admin->name : 'Deleted Admin' }}"
                                    data-role="{{ $log->admin->role->name ?? 'N/A' }}"
                                    data-ip="{{ $log->ip }}"
                                    data-user-agent="{{ $log->user_agent }}"
                                    data-created-at="{{ $log->created_at->format('d M Y, h:i A') }}"
                                    data-old-data='{{ $oldDataJson }}'
                                    data-new-data='{{ $newDataJson }}'>
                                <i class="tio-visible"></i> View
                            </button>
                        </td>
                    </tr>
                @endforeach
                
                @if($logs->isEmpty())
                <tr>
                    <td colspan="10" class="text-center py-4">
                        <div class="text-muted">
                            <i class="tio-search" style="font-size: 48px;"></i>
                            <p class="mt-2">No audit logs found</p>
                            @if(request()->anyFilled(['search', 'from_date', 'to_date', 'role_id', 'admin_id', 'module', 'action']))
                                <a href="{{ route('backend.audit.index') }}" class="btn btn-sm btn-outline-primary mt-2">
                                    Clear filters
                                </a>
                            @endif
                        </div>
                    </td>
                </tr>
                @endif
                </tbody>
            </table>
        </div>

        @if($logs->hasPages())
        <div class="card-footer">
            <div class="d-flex justify-content-center justify-content-sm-between align-items-center">
                <div class="text-muted d-none d-sm-block">
                    Showing {{ $logs->firstItem() }} to {{ $logs->lastItem() }} of {{ $logs->total() }} entries
                </div>
                <div>
                    {!! $logs->appends(request()->input())->links() !!}
                </div>
            </div>
        </div>
        @endif
    </div>
</div>

<!-- Single Modal for all logs -->
<div class="modal" id="auditLogModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content shadow-lg border-0">
            <div class="modal-header bg-light">
                <h5 class="modal-title font-weight-bold">Activity Details #<span id="modalLogId"></span></h5>
                <button type="button" class="close" id="closeModalBtn" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body bg-white">
                <!-- Log Information Header -->
                <div class="log-info-header">
                    <div class="info-row">
                        <div class="info-item">
                            <div class="info-label">Action</div>
                            <div class="info-value">
                                <span id="modalAction" class="badge text-capitalize"></span>
                            </div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Model</div>
                            <div class="info-value">
                                <span id="modalModelType"></span> (ID: <span id="modalModelId"></span>)
                            </div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Module</div>
                            <div class="info-value" id="modalModule"></div>
                        </div>
                    </div>
                    
                    <div class="info-row">
                        <div class="info-item">
                            <div class="info-label">Admin</div>
                            <div class="info-value">
                                <span id="modalAdmin"></span> (<span id="modalRole"></span>)
                            </div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">IP Address</div>
                            <div class="info-value" id="modalIp"></div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Time</div>
                            <div class="info-value" id="modalCreatedAt"></div>
                        </div>
                    </div>
                    
                    <div class="info-row">
                        <div class="info-item">
                            <div class="info-label">User Agent</div>
                            <div class="info-value">
                                <span id="modalUserAgent" class="truncate-text" title=""></span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Old Data Table (for update and delete actions) -->
                <div id="oldDataSection" class="mb-4" style="display: none;">
                    <span class="changes-label old-data-label">
                        <i class="tio-arrow-backward mr-1"></i> Old Data (Complete Record)
                    </span>
                    <div class="modal-table-container" id="oldDataContainer">
                        <!-- Old data table will be inserted here -->
                    </div>
                </div>

                <!-- New Data Table (for create and update actions) -->
                <div id="newDataSection" class="mb-3" style="display: none;">
                    <span class="changes-label new-data-label">
                        <i class="tio-arrow-forward mr-1"></i> New Data (Complete Record)
                    </span>
                    <div class="modal-table-container" id="newDataContainer">
                        <!-- New data table will be inserted here -->
                    </div>
                </div>
                
                <!-- No data message -->
                <div id="noDataMessage" class="no-data-message" style="display: none;">
                    <i class="tio-info-outlined" style="font-size: 48px; color: #6c757d;"></i>
                    <p class="mt-2 text-muted">No data available for this action</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" id="closeModalBtn2">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('auditLogModal');
    const closeModalBtns = document.querySelectorAll('#closeModalBtn, #closeModalBtn2');
    const body = document.body;
    const fromDateInput = document.getElementById('fromDate');
    const toDateInput = document.getElementById('toDate');
    const quickDateBtns = document.querySelectorAll('.quick-date-btn');
    const oldDataSection = document.getElementById('oldDataSection');
    const newDataSection = document.getElementById('newDataSection');
    const noDataMessage = document.getElementById('noDataMessage');

    // Show modal function
    function showModal() {
        modal.classList.add('show-modal');
        body.classList.add('modal-open');
    }

    // Hide modal function
    function hideModal() {
        modal.classList.remove('show-modal');
        body.classList.remove('modal-open');
    }

    // Format value for display - handles nested objects and arrays
    function formatValue(key, value, depth = 0) {
        if (value === null || value === undefined) {
            return '<span class="value-null">NULL</span>';
        }
        
        if (value === '**HIDDEN**') {
            return '<span class="sensitive-value">**HIDDEN**</span>';
        }
        
        const valueType = typeof value;
        
        if (value === true || value === false) {
            return value ? '<span class="text-success">true</span>' : '<span class="text-danger">false</span>';
        }
        
        if (value === '') {
            return '<span class="value-empty">(Empty)</span>';
        }
        
        // Handle arrays
        if (Array.isArray(value)) {
            if (value.length === 0) {
                return '<span class="value-empty">[Empty Array]</span>';
            }
            
            let html = '<div class="relationship-value">';
            value.forEach((item, index) => {
                if (typeof item === 'object' && item !== null) {
                    html += `<div class="relationship-item">
                                <div class="relationship-key">Item ${index + 1}:</div>
                                <div>${formatObject(item, depth + 1)}</div>
                            </div>`;
                } else {
                    html += `<div class="relationship-item">${formatValue(key, item, depth + 1)}</div>`;
                }
            });
            html += '</div>';
            return html;
        }
        
        // Handle objects
        if (valueType === 'object') {
            return formatObject(value, depth);
        }
        
        // Handle numbers
        if (!isNaN(value) && value !== '') {
            const num = Number(value);
            if (!isNaN(num) && isFinite(value)) {
                return num;
            }
        }
        
        // Handle dates
        const dateFormats = [
            /^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}/,
            /^\d{4}-\d{2}-\d{2}$/,
            /^\d{2}\/\d{2}\/\d{4}/,
            /^\d{4}\/\d{2}\/\d{2}/
        ];
        
        let isDate = false;
        for (const format of dateFormats) {
            if (format.test(String(value))) {
                isDate = true;
                break;
            }
        }
        
        if (isDate && !isNaN(Date.parse(value))) {
            try {
                const date = new Date(value);
                if (date instanceof Date && !isNaN(date.getTime())) {
                    if (date.getFullYear() > 1900) {
                        return date.toLocaleString();
                    }
                }
            } catch (e) {
                // Not a valid date
            }
        }
        
        // Default string
        return String(value).replace(/</g, '&lt;').replace(/>/g, '&gt;');
    }

    // Format object recursively
    function formatObject(obj, depth) {
        if (depth > 2) {
            return '<div class="json-value">' + JSON.stringify(obj, null, 2) + '</div>';
        }
        
        const keys = Object.keys(obj);
        if (keys.length === 0) {
            return '<span class="value-empty">{}</span>';
        }
        
        let html = '<div class="relationship-value" style="margin-left: ' + (depth * 10) + 'px;">';
        keys.forEach(key => {
            html += `<div class="relationship-item">
                        <div class="relationship-key">${key}:</div>
                        <div>${formatValue(key, obj[key], depth + 1)}</div>
                    </div>`;
        });
        html += '</div>';
        return html;
    }

    // Create table from data
    function createDataTable(data, action, isNewData = false) {
        if (!data || Object.keys(data).length === 0) {
            return `
                <div class="no-data-message">
                    <i class="tio-info-outlined" style="font-size: 32px; color: #6c757d;"></i>
                    <p class="mt-2 text-muted">No ${isNewData ? 'new' : 'old'} data available</p>
                </div>
            `;
        }
        
        const keys = Object.keys(data);
        let html = `
            <table class="modal-table">
                <thead>
                    <tr>
                        <th width="30%">Field</th>
                        <th width="70%">Value</th>
                    </tr>
                </thead>
                <tbody>
        `;
        
        // Special handling for relationship data
        const isModelData = keys.some(key => typeof data[key] === 'object');
        
        keys.forEach(key => {
            const value = data[key];
            html += `
                <tr>
                    <td><strong>${key}</strong></td>
                    <td>${formatValue(key, value)}</td>
                </tr>
            `;
        });
        
        html += `
                </tbody>
            </table>
        `;
        
        return html;
    }

    // Close modal when clicking on close buttons
    closeModalBtns.forEach(btn => {
        btn.addEventListener('click', hideModal);
    });

    // Close modal when clicking outside
    modal.addEventListener('click', function(e) {
        if (e.target === modal) {
            hideModal();
        }
    });

    // Close modal with Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && modal.classList.contains('show-modal')) {
            hideModal();
        }
    });

    // Add click event to all view buttons
    document.querySelectorAll('.view-details-btn').forEach(button => {
        button.addEventListener('click', function() {
            // Set basic information
            const logId = this.getAttribute('data-log-id');
            const modelType = this.getAttribute('data-model-type');
            const modelId = this.getAttribute('data-model-id');
            const action = this.getAttribute('data-action');
            const module = this.getAttribute('data-module');
            const admin = this.getAttribute('data-admin');
            const role = this.getAttribute('data-role');
            const ip = this.getAttribute('data-ip');
            const userAgent = this.getAttribute('data-user-agent');
            const createdAt = this.getAttribute('data-created-at');
            
            document.getElementById('modalLogId').textContent = logId;
            document.getElementById('modalAction').textContent = action;
            document.getElementById('modalAction').className = `badge ${action === 'update' ? 'badge-soft-update' : (action === 'create' ? 'badge-soft-create' : 'badge-soft-delete')} text-capitalize px-3 py-1`;
            document.getElementById('modalModelType').textContent = modelType.split('\\').pop();
            document.getElementById('modalModelId').textContent = modelId;
            document.getElementById('modalModule').textContent = module;
            document.getElementById('modalAdmin').textContent = admin;
            document.getElementById('modalRole').textContent = role;
            document.getElementById('modalIp').textContent = ip;
            document.getElementById('modalCreatedAt').textContent = createdAt;
            document.getElementById('modalUserAgent').textContent = userAgent;
            document.getElementById('modalUserAgent').title = userAgent;
            
            // Parse data
            let oldData = {};
            let newData = {};
            
            try {
                const oldDataJson = this.getAttribute('data-old-data');
                oldData = oldDataJson && oldDataJson !== '{}' ? JSON.parse(oldDataJson) : {};
            } catch (e) {
                console.error('Error parsing old data:', e);
                oldData = {};
            }
            
            try {
                const newDataJson = this.getAttribute('data-new-data');
                newData = newDataJson && newDataJson !== '{}' ? JSON.parse(newDataJson) : {};
            } catch (e) {
                console.error('Error parsing new data:', e);
                newData = {};
            }
            
            // Show/hide sections based on action
            oldDataSection.style.display = (action === 'update' || action === 'delete') && Object.keys(oldData).length > 0 ? 'block' : 'none';
            newDataSection.style.display = (action === 'create' || action === 'update') && Object.keys(newData).length > 0 ? 'block' : 'none';
            
            // Create tables
            document.getElementById('oldDataContainer').innerHTML = createDataTable(oldData, action, false);
            document.getElementById('newDataContainer').innerHTML = createDataTable(newData, action, true);
            
            // Show no data message if no data at all
            const hasOldData = Object.keys(oldData).length > 0;
            const hasNewData = Object.keys(newData).length > 0;
            
            if (!hasOldData && !hasNewData) {
                noDataMessage.style.display = 'block';
            } else {
                noDataMessage.style.display = 'none';
            }
            
            showModal();
        });
    });

    // Quick date filter functionality
    function setDateRange(fromDate, toDate) {
        fromDateInput.value = fromDate;
        toDateInput.value = toDate;
        
        // Remove active class from all buttons
        quickDateBtns.forEach(btn => btn.classList.remove('active'));
    }

    // Function to format date as YYYY-MM-DD
    function formatDate(date) {
        const d = new Date(date);
        const year = d.getFullYear();
        const month = String(d.getMonth() + 1).padStart(2, '0');
        const day = String(d.getDate()).padStart(2, '0');
        return `${year}-${month}-${day}`;
    }

    // Add click event to quick date buttons
    quickDateBtns.forEach(button => {
        button.addEventListener('click', function() {
            const days = this.getAttribute('data-days');
            const month = this.getAttribute('data-month');
            const year = this.getAttribute('data-year');
            const clear = this.getAttribute('data-clear');
            const today = new Date();
            
            if (clear) {
                setDateRange('', '');
                this.classList.add('active');
                return;
            }
            
            // Remove active class from all buttons
            quickDateBtns.forEach(btn => btn.classList.remove('active'));
            
            // Add active class to clicked button
            this.classList.add('active');
            
            if (days) {
                const fromDate = new Date();
                fromDate.setDate(today.getDate() - parseInt(days) + 1);
                setDateRange(formatDate(fromDate), formatDate(today));
            } 
            else if (month) {
                const fromDate = new Date();
                fromDate.setMonth(today.getMonth() - parseInt(month) + 1, 1);
                setDateRange(formatDate(fromDate), formatDate(today));
            }
            else if (year) {
                const fromDate = new Date(today.getFullYear(), 0, 1);
                setDateRange(formatDate(fromDate), formatDate(today));
            }
        });
    });

    // Initialize quick date buttons based on current filter
    function initQuickDateButtons() {
        const fromDate = fromDateInput.value;
        const toDate = toDateInput.value;
        
        if (!fromDate || !toDate) {
            return;
        }
        
        const today = new Date();
        const from = new Date(fromDate);
        const to = new Date(toDate);
        
        // Check if it matches "Today"
        if (formatDate(today) === toDate && formatDate(today) === fromDate) {
            quickDateBtns[0].classList.add('active');
        }
        // Check if it matches "Last 7 Days"
        else if (formatDate(today) === toDate) {
            const sevenDaysAgo = new Date();
            sevenDaysAgo.setDate(today.getDate() - 6);
            if (formatDate(sevenDaysAgo) === fromDate) {
                quickDateBtns[1].classList.add('active');
            }
        }
        // Check if it matches "Last 30 Days"
        else if (formatDate(today) === toDate) {
            const thirtyDaysAgo = new Date();
            thirtyDaysAgo.setDate(today.getDate() - 29);
            if (formatDate(thirtyDaysAgo) === fromDate) {
                quickDateBtns[2].classList.add('active');
            }
        }
        // Check if it matches "This Month"
        else if (from.getDate() === 1 && to.getDate() === today.getDate() && 
                 from.getMonth() === today.getMonth() && from.getFullYear() === today.getFullYear()) {
            quickDateBtns[3].classList.add('active');
        }
        // Check if it matches "This Year"
        else if (from.getMonth() === 0 && from.getDate() === 1 && 
                 to.getMonth() === today.getMonth() && to.getDate() === today.getDate() &&
                 from.getFullYear() === today.getFullYear()) {
            quickDateBtns[5].classList.add('active');
        }
    }

    // Initialize on page load
    initQuickDateButtons();
});
</script>
@endsection
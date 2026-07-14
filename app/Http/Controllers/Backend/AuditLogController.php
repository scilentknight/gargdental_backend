<?php
namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Exports\AuditLogsExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;
use App\Models\Admin;
use App\Models\AdminRole;

class AuditLogController extends Controller
{
   public function index(Request $request)
{
    // Get filter parameters
    $search = $request->get('search');
    $fromDate = $request->get('from_date');
    $toDate = $request->get('to_date');
    $roleId = $request->get('role_id');
    $adminId = $request->get('admin_id');
    $module = $request->get('module');
    $action = $request->get('action');
    
    // Start query
    $query = AuditLog::with(['admin.role']);
    
    // Apply filters
    if ($search) {
        $query->where(function($q) use ($search) {
            $q->where('ip', 'like', "%{$search}%")
              ->orWhere('module', 'like', "%{$search}%")
              ->orWhereHas('admin', function($q) use ($search) {
                  $q->where('name', 'like', "%{$search}%");
              });
        });
    }
    
    if ($fromDate) {
        $query->whereDate('created_at', '>=', $fromDate);
    }
    
    if ($toDate) {
        $query->whereDate('created_at', '<=', $toDate);
    }
    
    if ($roleId) {
        $query->whereHas('admin.role', function($q) use ($roleId) {
            $q->where('id', $roleId);
        });
    }
    
    if ($adminId) {
        $query->where('admin_id', $adminId);
    }
    
    if ($module) {
        $query->where('module', $module);
    }
    
    if ($action) {
        $query->where('action', $action);
    }
    
    // Get logs with pagination
    $logs = $query->latest()->paginate(20);
    
    // Get filter options data
    $roles = AdminRole::orderBy('name')->get();
    $admins = Admin::with('role')->orderBy('name')->get();
    
    // Get unique modules for filter
    $modules = AuditLog::distinct()->pluck('module');
    
    return view('backend.audit.index', compact(
        'logs',
        'roles',
        'admins',
        'modules'
    ));
}

    public function export(Request $request)
    {
        $search = $request->get('search');

        $logs = AuditLog::with(['admin.role'])
            ->when($search, function ($q) use ($search) {
                $q->where('ip', 'like', "%{$search}%")
                  ->orWhere('module', 'like', "%{$search}%")
                  ->orWhere('action', 'like', "%{$search}%")
                  ->orWhereHas('admin', function ($query) use ($search) {
                      $query->where('name', 'like', "%{$search}%")
                            ->orWhereHas('role', function ($r) use ($search) {
                                $r->where('name', 'like', "%{$search}%");
                            });
                  });
            })
            ->get();

        return Excel::download(
            new AuditLogsExport($logs),
            'audit_logs_' . now()->format('Y_m_d') . '.xlsx'
        );
    }
}

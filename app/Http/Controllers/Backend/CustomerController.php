<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;

class CustomerController extends Controller
{
    /**
     * Customers listing (DataTable)
     */
    public function index(Request $request, DataTables $dataTables)
    {
        if ($request->ajax()) {

            $query = User::where('is_email_verified', 1);

            return $dataTables->eloquent($query)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                    $view = route('backend.customers.view');
                    return view(
                        'backend.customers.partials.actions',
                        compact('row', 'view')
                    )->render();
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('backend.customers.index');
    }

    /**
     * View customer details
     */
    public function view(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:users,id',
        ]);

        $customer = User::with([
            'addresses' => function ($query) {
                $query->where('address_type', 'H')
                    ->orWhere(function ($subQuery) {
                        $subQuery->where('address_type', '!=', 'H')
                                 ->limit(1);
                    });
            },
            'addresses.province',
            'addresses.city',
            'addresses.zone',
        ])->findOrFail($request->id);

        $orderCount = $customer->orders()->count();

        return view(
            'backend.customers.view',
            compact('customer', 'orderCount')
        );
    }

    /**
     * Delete customer (AJAX)
     */
    public function delete(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:users,id',
        ]);

        $customer = User::findOrFail($request->id);

        DB::transaction(function () use ($customer) {
            $customer->addresses()->delete();
            $customer->orders()->delete();
            $customer->delete();
        });

        return response()->json([
            'success' => true,
            'message' => 'Customer deleted successfully.',
        ]);
    }
}

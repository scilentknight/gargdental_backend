<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\ConnectIPSTransaction;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function cipsTransactions()
    {
        return view('backend.reports.cips');
    }

public function getCipsTransactions()
{
    $transactions = ConnectIPSTransaction::select(
        'connectips_transactions.id',
        'connectips_transactions.reference_id',
        'connectips_transactions.txn_amt',
        'connectips_transactions.status',
        'connectips_transactions.status_desc',
        'connectips_transactions.created_at',
        'users.full_name as customer_name'
    )
    ->leftJoin('orders', 'orders.transaction_id', '=', 'connectips_transactions.reference_id')
    ->leftJoin('users', 'users.id', '=', 'orders.customer_id')
    ->orderBy('connectips_transactions.created_at', 'DESC');


    return datatables()->of($transactions)
        ->addIndexColumn()
        ->editColumn('txn_amt', function ($row) {
            return number_format($row->txn_amt / 100, 2);
        })
        ->editColumn('created_at', function ($row) {
            return \Carbon\Carbon::parse($row->created_at)->format('Y-m-d');
        })
        ->filterColumn('customer_name', function ($query, $keyword) {
            $query->whereRaw("LOWER(users.full_name) like ?", ["%".strtolower($keyword)."%"]);
        })
        ->make(true);
}



}

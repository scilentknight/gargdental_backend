@extends('backend.layout.master')
@section('content')

<div class="pagetitle">
  <h1>CIPS Transaction Query</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item">
        <a class="nav-link" style="border:none" href="{{ route('backend.dashboard') }}">
          <i class="fa fa-dashboard"></i><span> Dashboard</span>
        </a>
      </li>
      <li class="breadcrumb-item active">CIPS Transaction Query</li>
    </ol>
  </nav>
</div>

<div class="card shadow mb-4">
  <div class="card-header py-3">
    <h4 class="card-title" style="display: inline-block;">CIPS Transactions</h4>
  </div>&nbsp;

  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-bordered" id="cipsTransactionTable" 
             data-url="{{ route('backend.reports.cips.data') }}" width="100%" cellspacing="0">
        <thead>
          <tr>
            <th>S.N.</th>
            <th>Transaction ID</th>
            <th>Customer Name</th>
            <th>Total Amount</th>
            <th>Status Description</th>
            <th>Status</th>
            <th>Transaction Date</th>
          </tr>
        </thead>
      </table>
    </div>
  </div>
</div>

@endsection


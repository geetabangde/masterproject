@extends('admin.layouts.app')
@section('content')
<div class="page-content">
<div class="container-fluid">
   <!-- start page title -->
   <div class="row">
      <div class="col-12">
         <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0 font-size-18">Purchase</h4>
            <div class="page-title-right">
               <ol class="breadcrumb m-0">
                  <li class="breadcrumb-item"><a href="javascript: void(0);">Dashboard</a></li>
                  <li class="breadcrumb-item active">Purchase</li>
               </ol>
            </div>
         </div>
      </div>
   </div>

   <!-- Purchase Listing Page -->
   <div class="row listing-form">
      <div class="col-12">
         <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                  <h4 class="card-title">🧾 Purchase List</h4>
                </div>
               <a href="{{ route('admin.purchase.create') }}" class="btn btn-primary waves-effect waves-light" id="addVoucherBtn">
                  <i class="fas fa-plus"></i> Add
               </a>
            </div>
            <div class="card-body">
              <table id="datatable" class="table table-bordered dt-responsive nowrap w-100">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Date</th>
                            <th>Contract No.</th>
                            <th>Buyer</th>
                            <th>Seller</th>
                            <th>Commodity</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($purchases as $key => $purchase)
                        <tr>
                            <td>{{ $key+1 }}</td>
                            <td>{{ $purchase->raw_date }}</td>
                            <td>{{ $purchase->raw_contract_no }}</td>
                            <td>{{ $purchase->raw_buyer_name }}</td>
                            <td>{{ $purchase->raw_seller_name }}</td>
                            <td>{{ $purchase->raw_commodity }}</td>
                            <td>{{ $purchase->raw_price }}</td>
                            <td>{{ $purchase->raw_quantity }}</td>
                            <td>
                                <a href="{{ route('admin.purchase.edit', $purchase->id) }}" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i>
                                </a>
                                 <a href="{{ route('admin.purchase.view', $purchase->id) }}" class="btn btn-sm btn-light" data-bs-toggle="tooltip" title="View">
                                    <i class="fas fa-eye text-primary"></i>
                                 </a>
                                 <a href="{{ route('admin.purchase.delete', $purchase->id) }}"  onclick="return confirm('Are you sure?')" class="btn btn-sm btn-light" data-bs-toggle="tooltip" title="Delete">
                                    <i class="fas fa-trash text-danger"></i>
                                 </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted">No purchases found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
         </div>
      </div>
   </div>
</div>
@endsection

@extends('admin.layouts.app')
@section('content')
<div class="page-content">
   <div class="container-fluid">
      <div class="row ledger-add-form">
         <div class="col-12">
            <div class="card">
               <div class="card-header d-flex justify-content-between align-items-center">
                  <div>
                     <h4>📒 View Purchase Details</h4>
                     <p>Review the details of the selected purchase.</p>
                  </div>
                  <a href="{{ route('admin.purchase.index') }}" class="btn btn-primary">
                     ⬅ Back to Listing
                  </a>
               </div>

               <div class="card-body">
                   <div class="row">
                       <div class="col-md-6">
                           <p><strong>Date:</strong> {{ $purchase->raw_date }}</p>
                       </div>
                       <div class="col-md-6">
                           <p><strong>Contract No.:</strong> {{ $purchase->raw_contract_no }}</p>
                       </div>
                       <div class="col-md-6">
                           <p><strong>Buyer Name:</strong> {{ $purchase->raw_buyer_name }}</p>
                       </div>
                       <div class="col-md-6">
                           <p><strong>Seller Name:</strong> {{ $purchase->raw_seller_name }}</p>
                       </div>
                       <div class="col-md-6">
                           <p><strong>Commodity:</strong> {{ $purchase->raw_commodity }}</p>
                       </div>
                       <div class="col-md-6">
                           <p><strong>Specification:</strong> {{ $purchase->raw_specification ?? '-' }}</p>
                       </div>
                       <div class="col-md-6">
                           <p><strong>Price:</strong> {{ $purchase->raw_price }}</p>
                       </div>
                       <div class="col-md-6">
                           <p><strong>Packing:</strong> {{ $purchase->raw_packing ?? '-' }}</p>
                       </div>
                       <div class="col-md-6">
                           <p><strong>Delivery:</strong> {{ $purchase->raw_delivery ?? '-' }}</p>
                       </div>
                       <div class="col-md-6">
                           <p><strong>Quantity:</strong> {{ $purchase->raw_quantity }}</p>
                       </div>
                       <div class="col-md-6">
                           <p><strong>Bags Condition:</strong> {{ $purchase->raw_bags_condition ?? '-' }}</p>
                       </div>
                       <div class="col-md-6">
                           <p><strong>Payment Terms:</strong> {{ $purchase->raw_payment_terms ?? '-' }}</p>
                       </div>
                       <div class="col-md-12 mt-3">
                           <p><strong>Terms & Conditions:</strong></p>
                           <p>{{ $purchase->raw_terms_conditions ?? '-' }}</p>
                       </div>
                   </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>
@endsection

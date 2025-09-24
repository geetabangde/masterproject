@extends('admin.layouts.app')
@section('content')
<div class="page-content">
   <div class="container-fluid">
      <div class="row ledger-add-form">
         <div class="col-12">
            <div class="card">
               <div class="card-header d-flex justify-content-between align-items-center">
                  <div>
                     <h4>📒 Add Purchase</h4>
                  </div>
                  <a href="{{ route('admin.purchase') }}" class="btn btn-primary" style="background-color:#ca2639;border:none;">
                     ⬅ Back
                  </a>
               </div>

               <form action="{{ route('admin.purchase.store') }}" method="POST">
                  @csrf
                  <div class="card-body">
                     <div class="row">
                    

                        <!-- ---------------- Raw Material Section ---------------- -->
                        <h5 class="mt-4 mb-3">🌾 Raw Material</h5>

                        <div class="col-md-4 mb-3">
                           <label class="form-label">Date</label>
                           <input type="date" name="raw_date" class="form-control @error('raw_date') is-invalid @enderror" value="{{ old('raw_date') }}">
                           @error('raw_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                           <label class="form-label">Contract No.</label>
                           <input type="text" name="raw_contract_no" class="form-control @error('raw_contract_no') is-invalid @enderror" value="{{ old('raw_contract_no') }}">
                           @error('raw_contract_no') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                           <label class="form-label">Buyer Name</label>
                           <input type="text" name="raw_buyer_name" class="form-control @error('raw_buyer_name') is-invalid @enderror" value="{{ old('raw_buyer_name') }}">
                           @error('raw_buyer_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                           <label class="form-label">Seller Name</label>
                           <input type="text" name="raw_seller_name" class="form-control @error('raw_seller_name') is-invalid @enderror" value="{{ old('raw_seller_name') }}">
                           @error('raw_seller_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                           <label class="form-label">Commodity</label>
                           <input type="text" name="raw_commodity" class="form-control @error('raw_commodity') is-invalid @enderror" value="{{ old('raw_commodity') }}">
                           @error('raw_commodity') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                           <label class="form-label">Specification</label>
                           <input type="text" name="raw_specification" class="form-control @error('raw_specification') is-invalid @enderror" value="{{ old('raw_specification') }}">
                           @error('raw_specification') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                           <label class="form-label">Price</label>
                           <input type="number" step="0.01" name="raw_price" class="form-control @error('raw_price') is-invalid @enderror" value="{{ old('raw_price') }}">
                           @error('raw_price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                           <label class="form-label">Packing</label>
                           <input type="text" name="raw_packing" class="form-control @error('raw_packing') is-invalid @enderror" value="{{ old('raw_packing') }}">
                           @error('raw_packing') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                           <label class="form-label">Delivery</label>
                           <input type="text" name="raw_delivery" class="form-control @error('raw_delivery') is-invalid @enderror" value="{{ old('raw_delivery') }}">
                           @error('raw_delivery') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                           <label class="form-label">Quantity</label>
                           <input type="number" name="raw_quantity" class="form-control @error('raw_quantity') is-invalid @enderror" value="{{ old('raw_quantity') }}">
                           @error('raw_quantity') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                           <label class="form-label">Bags Condition</label>
                           <input type="text" name="raw_bags_condition" class="form-control @error('raw_bags_condition') is-invalid @enderror" value="{{ old('raw_bags_condition') }}">
                           @error('raw_bags_condition') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                           <label class="form-label">Payment Terms</label>
                           <input type="text" name="raw_payment_terms" class="form-control @error('raw_payment_terms') is-invalid @enderror" value="{{ old('raw_payment_terms') }}">
                           @error('raw_payment_terms') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-12 mb-3">
                           <label class="form-label">Terms & Conditions</label>
                           <textarea name="raw_terms_conditions" class="form-control @error('raw_terms_conditions') is-invalid @enderror">{{ old('raw_terms_conditions') }}</textarea>
                           @error('raw_terms_conditions') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                     </div>

                     <div class="text-end">
                        <button type="submit" class="btn btn-primary">Save Purchase</button>
                     </div>
                  </div>
               </form>
            </div>
         </div>
      </div>
   </div>
</div>
@endsection
@extends('admin.layouts.app')
@section('content')
<div class="page-content">
   <div class="container-fluid">
      <div class="row ledger-add-form">
         <div class="col-12">
            <div class="card">
               <div class="card-header d-flex justify-content-between align-items-center">
                  <div>
                     <h4>📒 Add Purchase</h4>
                  </div>
                  <a href="{{ route('admin.purchase') }}" class="btn btn-primary" style="background-color:#ca2639;border:none;">
                     ⬅ Back
                  </a>
               </div>

               <form action="{{ route('admin.purchase.store') }}" method="POST">
                  @csrf
                  <div class="card-body">
                     <div class="row">
                    

                        <!-- ---------------- Raw Material Section ---------------- -->
                        <h5 class="mt-4 mb-3">🌾 Raw Material</h5>

                        <div class="col-md-4 mb-3">
                           <label class="form-label">Date</label>
                           <input type="date" name="raw_date" class="form-control @error('raw_date') is-invalid @enderror" value="{{ old('raw_date') }}">
                           @error('raw_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                           <label class="form-label">Contract No.</label>
                           <input type="text" name="raw_contract_no" class="form-control @error('raw_contract_no') is-invalid @enderror" value="{{ old('raw_contract_no') }}">
                           @error('raw_contract_no') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                           <label class="form-label">Buyer Name</label>
                           <input type="text" name="raw_buyer_name" class="form-control @error('raw_buyer_name') is-invalid @enderror" value="{{ old('raw_buyer_name') }}">
                           @error('raw_buyer_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                           <label class="form-label">Seller Name</label>
                           <input type="text" name="raw_seller_name" class="form-control @error('raw_seller_name') is-invalid @enderror" value="{{ old('raw_seller_name') }}">
                           @error('raw_seller_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                           <label class="form-label">Commodity</label>
                           <input type="text" name="raw_commodity" class="form-control @error('raw_commodity') is-invalid @enderror" value="{{ old('raw_commodity') }}">
                           @error('raw_commodity') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                           <label class="form-label">Specification</label>
                           <input type="text" name="raw_specification" class="form-control @error('raw_specification') is-invalid @enderror" value="{{ old('raw_specification') }}">
                           @error('raw_specification') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                           <label class="form-label">Price</label>
                           <input type="number" step="0.01" name="raw_price" class="form-control @error('raw_price') is-invalid @enderror" value="{{ old('raw_price') }}">
                           @error('raw_price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                           <label class="form-label">Packing</label>
                           <input type="text" name="raw_packing" class="form-control @error('raw_packing') is-invalid @enderror" value="{{ old('raw_packing') }}">
                           @error('raw_packing') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                           <label class="form-label">Delivery</label>
                           <input type="text" name="raw_delivery" class="form-control @error('raw_delivery') is-invalid @enderror" value="{{ old('raw_delivery') }}">
                           @error('raw_delivery') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                           <label class="form-label">Quantity</label>
                           <input type="number" name="raw_quantity" class="form-control @error('raw_quantity') is-invalid @enderror" value="{{ old('raw_quantity') }}">
                           @error('raw_quantity') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                           <label class="form-label">Bags Condition</label>
                           <input type="text" name="raw_bags_condition" class="form-control @error('raw_bags_condition') is-invalid @enderror" value="{{ old('raw_bags_condition') }}">
                           @error('raw_bags_condition') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                           <label class="form-label">Payment Terms</label>
                           <input type="text" name="raw_payment_terms" class="form-control @error('raw_payment_terms') is-invalid @enderror" value="{{ old('raw_payment_terms') }}">
                           @error('raw_payment_terms') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-12 mb-3">
                           <label class="form-label">Terms & Conditions</label>
                           <textarea name="raw_terms_conditions" class="form-control @error('raw_terms_conditions') is-invalid @enderror">{{ old('raw_terms_conditions') }}</textarea>
                           @error('raw_terms_conditions') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                     </div>

                     <div class="text-end">
                        <button type="submit" class="btn btn-primary">Save Purchase</button>
                     </div>
                  </div>
               </form>
            </div>
         </div>
      </div>
   </div>
</div>
@endsection
@extends('admin.layouts.app')
@section('content')
<div class="page-content">
   <div class="container-fluid">
      <div class="row ledger-add-form">
         <div class="col-12">
            <div class="card">
               <div class="card-header d-flex justify-content-between align-items-center">
                  <div>
                     <h4>📒 Add Purchase</h4>
                  </div>
                  <a href="{{ route('admin.purchase') }}" class="btn btn-primary" style="background-color:#ca2639;border:none;">
                     ⬅ Back
                  </a>
               </div>

               <form action="{{ route('admin.purchase.store') }}" method="POST">
                  @csrf
                  <div class="card-body">
                     <div class="row">
                        <!-- ---------------- Bags Section ---------------- -->
                        <h5 class="mb-3">🛍️ Bags</h5>

                        <div class="col-md-4 mb-3">
                           <label class="form-label">Date</label>
                           <input type="date" name="bags_date" class="form-control @error('bags_date') is-invalid @enderror" value="{{ old('bags_date') }}">
                           @error('bags_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                           <label class="form-label">Contract No.</label>
                           <input type="text" name="bags_contract_no" class="form-control @error('bags_contract_no') is-invalid @enderror" value="{{ old('bags_contract_no') }}">
                           @error('bags_contract_no') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                           <label class="form-label">Buyer Name</label>
                           <input type="text" name="bags_buyer_name" class="form-control @error('bags_buyer_name') is-invalid @enderror" value="{{ old('bags_buyer_name') }}">
                           @error('bags_buyer_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                           <label class="form-label">Seller Name</label>
                           <input type="text" name="bags_seller_name" class="form-control @error('bags_seller_name') is-invalid @enderror" value="{{ old('bags_seller_name') }}">
                           @error('bags_seller_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                           <label class="form-label">Packing</label>
                           <input type="text" name="bags_packing" class="form-control @error('bags_packing') is-invalid @enderror" value="{{ old('bags_packing') }}">
                           @error('bags_packing') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                           <label class="form-label">Number of Container</label>
                           <input type="number" name="bags_number_of_container" class="form-control @error('bags_number_of_container') is-invalid @enderror" value="{{ old('bags_number_of_container') }}">
                           @error('bags_number_of_container') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                           <label class="form-label">Marking</label>
                           <input type="text" name="bags_marking" class="form-control @error('bags_marking') is-invalid @enderror" value="{{ old('bags_marking') }}">
                           @error('bags_marking') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                           <label class="form-label">Price</label>
                           <input type="number" step="0.01" name="bags_price" class="form-control @error('bags_price') is-invalid @enderror" value="{{ old('bags_price') }}">
                           @error('bags_price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                           <label class="form-label">Quantity</label>
                           <input type="number" name="bags_quantity" class="form-control @error('bags_quantity') is-invalid @enderror" value="{{ old('bags_quantity') }}">
                           @error('bags_quantity') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                           <label class="form-label">Broker</label>
                           <input type="text" name="bags_broker" class="form-control @error('bags_broker') is-invalid @enderror" value="{{ old('bags_broker') }}">
                           @error('bags_broker') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                           <label class="form-label">Delivery At</label>
                           <input type="text" name="bags_delivery_at" class="form-control @error('bags_delivery_at') is-invalid @enderror" value="{{ old('bags_delivery_at') }}">
                           @error('bags_delivery_at') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-12 mb-3">
                           <label class="form-label">Remark</label>
                           <textarea name="bags_remark" class="form-control @error('bags_remark') is-invalid @enderror">{{ old('bags_remark') }}</textarea>
                           @error('bags_remark') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <!-- ---------------- Raw Material Section ---------------- -->
                        <h5 class="mt-4 mb-3">🌾 Raw Material</h5>

                        <div class="col-md-4 mb-3">
                           <label class="form-label">Date</label>
                           <input type="date" name="raw_date" class="form-control @error('raw_date') is-invalid @enderror" value="{{ old('raw_date') }}">
                           @error('raw_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                           <label class="form-label">Contract No.</label>
                           <input type="text" name="raw_contract_no" class="form-control @error('raw_contract_no') is-invalid @enderror" value="{{ old('raw_contract_no') }}">
                           @error('raw_contract_no') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                           <label class="form-label">Buyer Name</label>
                           <input type="text" name="raw_buyer_name" class="form-control @error('raw_buyer_name') is-invalid @enderror" value="{{ old('raw_buyer_name') }}">
                           @error('raw_buyer_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                           <label class="form-label">Seller Name</label>
                           <input type="text" name="raw_seller_name" class="form-control @error('raw_seller_name') is-invalid @enderror" value="{{ old('raw_seller_name') }}">
                           @error('raw_seller_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                           <label class="form-label">Commodity</label>
                           <input type="text" name="raw_commodity" class="form-control @error('raw_commodity') is-invalid @enderror" value="{{ old('raw_commodity') }}">
                           @error('raw_commodity') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                           <label class="form-label">Specification</label>
                           <input type="text" name="raw_specification" class="form-control @error('raw_specification') is-invalid @enderror" value="{{ old('raw_specification') }}">
                           @error('raw_specification') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                           <label class="form-label">Price</label>
                           <input type="number" step="0.01" name="raw_price" class="form-control @error('raw_price') is-invalid @enderror" value="{{ old('raw_price') }}">
                           @error('raw_price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                           <label class="form-label">Packing</label>
                           <input type="text" name="raw_packing" class="form-control @error('raw_packing') is-invalid @enderror" value="{{ old('raw_packing') }}">
                           @error('raw_packing') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                           <label class="form-label">Delivery</label>
                           <input type="text" name="raw_delivery" class="form-control @error('raw_delivery') is-invalid @enderror" value="{{ old('raw_delivery') }}">
                           @error('raw_delivery') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                           <label class="form-label">Quantity</label>
                           <input type="number" name="raw_quantity" class="form-control @error('raw_quantity') is-invalid @enderror" value="{{ old('raw_quantity') }}">
                           @error('raw_quantity') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                           <label class="form-label">Bags Condition</label>
                           <input type="text" name="raw_bags_condition" class="form-control @error('raw_bags_condition') is-invalid @enderror" value="{{ old('raw_bags_condition') }}">
                           @error('raw_bags_condition') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                           <label class="form-label">Payment Terms</label>
                           <input type="text" name="raw_payment_terms" class="form-control @error('raw_payment_terms') is-invalid @enderror" value="{{ old('raw_payment_terms') }}">
                           @error('raw_payment_terms') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-12 mb-3">
                           <label class="form-label">Terms & Conditions</label>
                           <textarea name="raw_terms_conditions" class="form-control @error('raw_terms_conditions') is-invalid @enderror">{{ old('raw_terms_conditions') }}</textarea>
                           @error('raw_terms_conditions') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                     </div>

                     <div class="text-end">
                        <button type="submit" class="btn btn-primary">Save Purchase</button>
                     </div>
                  </div>
               </form>
            </div>
         </div>
      </div>
   </div>
</div>
@endsection

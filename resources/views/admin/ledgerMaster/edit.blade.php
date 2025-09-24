@extends('admin.layouts.app')
@section('content')
<div class="page-content">
   <div class="container-fluid">
      <div class="row ledger-add-form">
         <div class="col-12">
            <div class="card">
               <div class="card-header d-flex justify-content-between align-items-center">
                  <div>
                     <h4>✏️ Edit Ledger Master</h4>
                  </div>
                  <a href="{{ route('admin.ledgerMaster') }}" class="btn btn-primary">
                     ⬅ Back
                  </a>
               </div>

               <form action="{{ route('admin.ledgerMaster.update', $ledgerMaster->id) }}" method="post">
                  @csrf
               
                  <div class="card-body">
                     <div class="row">
                        <!-- Left Column -->
                        <div class="col-md-6">
                           <h5>📋 Basic Details</h5>
                           <div class="mb-3">
                              <label class="form-label">Ledger Master Name</label>
                              <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                 value="{{ old('name', $ledgerMaster->name) }}">
                              @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                           </div>
                           <div class="mb-3">
                              <label class="form-label">Email</label>
                              <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                 value="{{ old('email', $ledgerMaster->email) }}">
                              @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                           </div>
                           <div class="mb-3">
                              <label class="form-label">Password <small>(Leave blank if not changing)</small></label>
                              <input type="password" name="password" class="form-control @error('password') is-invalid @enderror">
                              @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                           </div>
                           <div class="mb-3">
                              <label class="form-label">Contact Number</label>
                              <input type="text" name="contact_number" class="form-control @error('contact_number') is-invalid @enderror"
                                 value="{{ old('contact_number', $ledgerMaster->contact_number) }}">
                              @error('contact_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
                           </div>
                           <div class="mb-3">
                              <label class="form-label">PAN Number</label>
                              <input type="text" name="pan_number" oninput="this.value=this.value.toUpperCase()"
                                 class="form-control @error('pan_number') is-invalid @enderror"
                                 value="{{ old('pan_number', $ledgerMaster->pan_number) }}">
                              @error('pan_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
                           </div>
                           <div class="mb-3">
                              <label class="form-label">TAN Number</label>
                              <input type="text" name="tan_number" class="form-control @error('tan_number') is-invalid @enderror"
                                 value="{{ old('tan_number', $ledgerMaster->tan_number) }}">
                              @error('tan_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
                           </div>
                        </div>

                        <!-- Right Column -->
                        <div class="col-md-6">
                           <h5>🏦 Bank Details</h5>
                           <div class="mb-3">
                              <label class="form-label">Bank Name</label>
                              <input type="text" name="bank_name" class="form-control @error('bank_name') is-invalid @enderror"
                                 value="{{ old('bank_name', $ledgerMaster->bank_name) }}">
                              @error('bank_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                           </div>
                           <div class="mb-3">
                              <label class="form-label">Account Number</label>
                              <input type="text" name="account_number" class="form-control @error('account_number') is-invalid @enderror"
                                 value="{{ old('account_number', $ledgerMaster->account_number) }}">
                              @error('account_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
                           </div>
                           <div class="mb-3">
                              <label class="form-label">Account Type</label>
                              <select name="account_type" class="form-control @error('account_type') is-invalid @enderror">
                                 <option value="">-- Select Account Type --</option>
                                 <option value="saving" {{ old('account_type', $ledgerMaster->account_type)=='saving' ? 'selected' : '' }}>Saving</option>
                                 <option value="current" {{ old('account_type', $ledgerMaster->account_type)=='current' ? 'selected' : '' }}>Current</option>
                                 <option value="salary" {{ old('account_type', $ledgerMaster->account_type)=='salary' ? 'selected' : '' }}>Salary</option>
                              </select>
                              @error('account_type') <div class="invalid-feedback">{{ $message }}</div> @enderror
                           </div>
                           <div class="mb-3">
                              <label class="form-label">IFSC Code</label>
                              <input type="text" name="ifsc_code" oninput="this.value=this.value.toUpperCase()"
                                 class="form-control @error('ifsc_code') is-invalid @enderror"
                                 value="{{ old('ifsc_code', $ledgerMaster->ifsc_code) }}">
                              @error('ifsc_code') <div class="invalid-feedback">{{ $message }}</div> @enderror
                           </div>

                          
                            <h5>🏠 Locations</h5>
                            <div id="addressContainer">
                            @php 
                                $addresses = is_array($ledgerMaster->address) ? $ledgerMaster->address : json_decode($ledgerMaster->address, true); 
                            @endphp
                            @if(!empty($addresses))
                            @foreach ($addresses as $i => $address)
                            <div class="address-group border rounded p-3 mb-3">
                                <div class="mb-3">
                                    <label class="form-label">Address</label>
                                    <input type="text" name="address[{{ $i }}][consignment_address]" class="form-control"
                                        value="{{ old("address.$i.consignment_address", $address['consignment_address'] ?? '') }}" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">PIN Code</label>
                                    <input type="text" name="address[{{ $i }}][pincode]" class="form-control"
                                        value="{{ old("address.$i.pincode", $address['pincode'] ?? '') }}" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">State</label>
                                    <input type="text" name="address[{{ $i }}][state]" class="form-control"
                                        value="{{ old("address.$i.state", $address['state'] ?? '') }}" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Country</label>
                                    <select name="address[{{ $i }}][country]" class="form-control" required>
                                        <option value="India" {{ (old("address.$i.country", $address['country'] ?? '')=='India') ? 'selected' : '' }}>India</option>
                                        <option value="USA" {{ (old("address.$i.country", $address['country'] ?? '')=='USA') ? 'selected' : '' }}>USA</option>
                                        <option value="UK" {{ (old("address.$i.country", $address['country'] ?? '')=='UK') ? 'selected' : '' }}>UK</option>
                                        <option value="Canada" {{ (old("address.$i.country", $address['country'] ?? '')=='Canada') ? 'selected' : '' }}>Canada</option>
                                    </select>
                                </div>
                                <div class="text-end">
                                    <button type="button" class="btn btn-danger" onclick="removeAddress(this)">❌ Remove</button>
                                </div>
                            </div>
                            @endforeach
                            @endif
                            </div>

                            <div class="text-end mb-3">
                            <button type="button" class="btn btn-success" onclick="addAddress()">➕ Add Address</button>
                            </div>

                        </div>
                     </div>

                     <div class="row">
                        <div class="col-12 text-end">
                           <button type="submit" class="btn btn-primary">Update Ledger Master</button>
                        </div>
                     </div>
                  </div>
               </form>

            </div>
         </div>
      </div>
   </div>
</div>

<script>
   let addressIndex = {{ count($addresses ?? []) }};

   function addAddress() {
       let container = document.getElementById('addressContainer');
       let html = `
       <div class="address-group border rounded p-3 mb-3">
           <div class="mb-3">
               <label class="form-label">Address</label>
               <input type="text" name="address[${addressIndex}][consignment_address]" class="form-control" placeholder="Enter Consignment Address" required>
           </div>
           <div class="mb-3">
               <label class="form-label">PIN Code</label>
               <input type="text" name="address[${addressIndex}][pincode]" class="form-control" placeholder="Enter PIN Code" required>
           </div>
           <div class="mb-3">
               <label class="form-label">State</label>
               <input type="text" name="address[${addressIndex}][state]" class="form-control" placeholder="Enter State" required>
           </div>
           <div class="mb-3">
               <label class="form-label">Country</label>
               <select name="address[${addressIndex}][country]" class="form-control" required>
                   <option value="India" selected>India</option>
                   <option value="USA">USA</option>
                   <option value="UK">UK</option>
                   <option value="Canada">Canada</option>
               </select>
           </div>
           <div class="text-end">
               <button type="button" class="btn btn-danger" onclick="removeAddress(this)">❌ Remove</button>
           </div>
       </div>`;
       container.insertAdjacentHTML('beforeend', html);
       addressIndex++;
   }

   function removeAddress(button) {
       button.closest('.address-group').remove();
   }
</script>


@endsection

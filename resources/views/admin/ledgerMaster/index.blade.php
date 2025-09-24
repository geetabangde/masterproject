@extends('admin.layouts.app')
@section('content')
<div class="page-content">
<div class="container-fluid">
   <!-- start page title -->
   <div class="row">
      <div class="col-12">
         <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0 font-size-18">Ledger Master</h4>
            <div class="page-title-right">
               <ol class="breadcrumb m-0">
                  <li class="breadcrumb-item"><a href="javascript:void(0);">Dashboard</a></li>
                  <li class="breadcrumb-item active">Ledger Master</li>
               </ol>
            </div>
         </div>
      </div>
   </div>

   <!-- Ledger Listing Page -->
   <div class="row listing-form">
      <div class="col-12">
         <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
               <div>
                  <h4 class="card-title">🧾 Ledger Master List</h4>
               </div>
               <a href="{{ route('admin.ledgerMaster.create') }}" class="btn btn-primary waves-effect waves-light">
                  <i class="fas fa-plus"></i> Add Ledger Master
               </a>
            </div>

            <div class="card-body">
              <table id="datatable" class="table table-bordered dt-responsive nowrap w-100">
                     <thead>
                        <tr>
                           <th>#</th>
                           <th>Ledger Name</th>
                           <th>PAN Number</th>
                           <th>TAN Number</th>
                           <th class="w-25">Location</th>
                           <th>Actions</th>
                        </tr>
                     </thead>
                     <tbody>
                        @foreach($ledgerMaster as $user)
                        <tr>
                           <td>{{ $loop->iteration }}</td>
                           <td>{{ $user->name }}</td>
                           <td>{{ $user->pan_number }}</td>
                           <td>{{ $user->tan_number }}</td>
                           <td class="w-25">
                              @php
                                $addresses = json_decode($user->address, true);
                              @endphp
                              @if (!empty($addresses) && is_array($addresses))
                                 @foreach ($addresses as $address)
                                    <div class="text-wrap mb-2">
                                       <p>
                                          <strong>{{ $address['consignment_address'] ?? '' }}</strong><br>
                                          <span>
                                             Pincode: {{ $address['pincode'] ?? '' }}<br>
                                             State: {{ $address['state'] ?? '' }}<br>
                                             Country: {{ $address['country'] ?? 'India' }}
                                          </span>
                                       </p>
                                    </div>
                                 @endforeach
                              @else
                                 <p>No Address Available</p>
                              @endif
                           </td>
                           <td class="text-center">
                              <div class="d-flex align-items-center gap-2">
                                 <a href="{{ route('admin.ledgerMaster.view', $user->id) }}" class="btn btn-sm btn-light" data-bs-toggle="tooltip" title="View">
                                    <i class="fas fa-eye text-primary"></i>
                                 </a>
                                <a href="{{ route('admin.ledgerMaster.edit', $user->id) }}" class="btn btn-sm btn-light" data-bs-toggle="tooltip" title="Edit">
                                    <i class="fas fa-pen text-warning"></i>
                                </a>
                                 <a href="{{ route('admin.ledgerMaster.delete', $user->id) }}" class="btn btn-sm btn-light" data-bs-toggle="tooltip" title="Delete">
                                    <i class="fas fa-trash text-danger"></i>
                                 </a>
                              </div>
                           </td>
                        </tr>
                        @endforeach
                     </tbody>
                  </table>
            </div>
         </div>
      </div>
   </div>
   <!-- container-fluid -->
</div>
@endsection

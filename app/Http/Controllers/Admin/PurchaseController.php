<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Purchase;
class PurchaseController extends Controller
{
public function index()
{
    $purchases = Purchase::latest()->get();

    return view('admin.purchase.index', compact('purchases'));
}

 public function create()
{
    return view('admin.purchase.create');
}
  public function store(Request $request)
    {
        
        $request->validate([
            'raw_date'           => 'required|date',
            'raw_contract_no'    => 'required|string|max:255',
            'raw_buyer_name'     => 'required|string|max:255',
            'raw_seller_name'    => 'required|string|max:255',
            'raw_commodity'      => 'required|string|max:255',
            'raw_specification'  => 'nullable|string|max:255',
            'raw_price'          => 'required|numeric',
            'raw_packing'        => 'nullable|string|max:255',
            'raw_delivery'       => 'nullable|string|max:255',
            'raw_quantity'       => 'required|integer',
            'raw_bags_condition' => 'nullable|string|max:255',
            'raw_payment_terms'  => 'nullable|string|max:255',
            'raw_terms_conditions' => 'nullable|string',
        ]);

      
        Purchase::create($request->all());

        return redirect()->route('admin.purchase')
            ->with('success', 'Purchase created successfully!');
    }
    public function edit($id)
{
    $purchase = Purchase::findOrFail($id);

    return view('admin.purchase.edit', compact('purchase'));
}
public function destroy($id)
{
    try {
        $purchase = Purchase::findOrFail($id); 

        $purchase->delete();

        return back()->with('success', 'Purchase deleted successfully.');

    } catch (\Exception $e) {
        return back()->with('error', 'Something went wrong! ' . $e->getMessage());
    }
}
public function update(Request $request, $id)
{
    
    $purchase = Purchase::findOrFail($id);

   
    $request->validate([
        'raw_date' => 'required|date',
        'raw_contract_no' => 'required|string|max:255',
        'raw_buyer_name' => 'required|string|max:255',
        'raw_seller_name' => 'required|string|max:255',
        'raw_commodity' => 'required|string|max:255',
        'raw_specification' => 'nullable|string|max:255',
        'raw_price' => 'required|numeric',
        'raw_packing' => 'nullable|string|max:255',
        'raw_delivery' => 'nullable|string|max:255',
        'raw_quantity' => 'required|numeric',
        'raw_bags_condition' => 'nullable|string|max:255',
        'raw_payment_terms' => 'nullable|string|max:255',
        'raw_terms_conditions' => 'nullable|string',
    ]);

    
    $purchase->update([
        'raw_date' => $request->raw_date,
        'raw_contract_no' => $request->raw_contract_no,
        'raw_buyer_name' => $request->raw_buyer_name,
        'raw_seller_name' => $request->raw_seller_name,
        'raw_commodity' => $request->raw_commodity,
        'raw_specification' => $request->raw_specification,
        'raw_price' => $request->raw_price,
        'raw_packing' => $request->raw_packing,
        'raw_delivery' => $request->raw_delivery,
        'raw_quantity' => $request->raw_quantity,
        'raw_bags_condition' => $request->raw_bags_condition,
        'raw_payment_terms' => $request->raw_payment_terms,
        'raw_terms_conditions' => $request->raw_terms_conditions,
    ]);

   
    return redirect()->route('admin.purchase')->with('success', 'Purchase updated successfully.');
}
public function show($id)
{
    $purchase = Purchase::findOrFail($id);

    return view('admin.purchase.view', compact('purchase'));
}

}

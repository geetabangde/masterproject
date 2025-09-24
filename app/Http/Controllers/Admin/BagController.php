<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin;
use App\Models\Bag;

class BagController extends Controller
{
    public function index()
{
     $bags = Bag::latest()->get();

    return view('admin.bags.index',compact('bags'));
}
 public function create()
{
   $ledgers=Admin::all();
  
    return view('admin.bags.create',compact('ledgers'));
}
public function store(Request $request)
{
    $request->validate([
        'bags_date' => 'nullable|date',
        'bags_contract_no' => 'nullable|string|max:255',
        'bags_buyer_name' => 'nullable|string|max:255',
        'bags_seller_name' => 'nullable|string|max:255',
        'bags_packing' => 'nullable|string|max:255',
        'bags_number_of_container' => 'nullable|integer',
        'bags_marking' => 'nullable|string|max:255',
        'bags_price' => 'nullable|numeric',
        'bags_quantity' => 'nullable|numeric',
        'bags_broker' => 'nullable|string|max:255',
        'bags_delivery_at' => 'nullable|string|max:255',
        'bags_remark' => 'nullable|string',
    ]);

    // Mapping request -> model fields
    Bag::create([
        'date' => $request->bags_date,
        'contract_no' => $request->bags_contract_no,
        'buyer_name' => $request->bags_buyer_name,
        'seller_name' => $request->bags_seller_name,
        'packing' => $request->bags_packing,
        'number_of_container' => $request->bags_number_of_container,
        'marking' => $request->bags_marking,
        'price' => $request->bags_price,
        'quantity' => $request->bags_quantity,
        'broker' => $request->bags_broker,
        'delivery_at' => $request->bags_delivery_at,
        'remark' => $request->bags_remark,
        // agar margin_bags chahiye to form me bhi input add karo
        // 'margin_bags' => $request->margin_bags,
    ]);

    return redirect()->route('admin.bags.index')
                     ->with('success', 'Bags contract saved successfully!');
}

}

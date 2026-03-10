<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vendor;

class VendorController extends Controller
{

    public function index()
    {
        $vendors = Vendor::all();
        return view('vendors.index',compact('vendors'));
    }


    public function create()
    {
        return view('vendors.create');
    }


    public function store(Request $request)
    {
        Vendor::create($request->all());

        return redirect()->route('vendors.index')
        ->with('success','Vendor Added Successfully');
    }


    public function edit($id)
    {
        $vendor = Vendor::find($id);

        return view('vendors.edit',compact('vendor'));
    }


    public function update(Request $request,$id)
    {
        $vendor = Vendor::find($id);

        $vendor->update($request->all());

        return redirect()->route('vendors.index');
    }


    public function destroy($id)
    {
        Vendor::destroy($id);

        return redirect()->route('vendors.index');
    }

}

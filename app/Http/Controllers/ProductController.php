<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Vendor;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{

    public function index()
    {

        $products = Product::with('vendor','category')->latest()->paginate(10);

        return view('products.index',compact('products'));

    }

    public function create()
    {

        $vendors = Vendor::all();

        $categories = Category::all();

        return view('products.create',compact('vendors','categories'));

    }

    public function store(Request $request)
    {

        $request->validate([

            'name'=>'required',
            'vendor_id'=>'required',
            'category_id'=>'required',
            'price'=>'required'

        ]);

        if($request->hasFile('image')){

            $image = $request->file('image')->store('products','public');

        }

        Product::create([

            'vendor_id'=>$request->vendor_id,
            'category_id'=>$request->category_id,
            'name'=>$request->name,
            'description'=>$request->description,
            'price'=>$request->price,
            'stock'=>$request->stock,
            'image'=>$image ?? null,
            'status'=>$request->status

        ]);

        return redirect()->route('products.index')->with('success','Product Added');

    }

    public function edit(Product $product)
    {

        $vendors = Vendor::all();

        $categories = Category::all();

        return view('products.edit',compact('product','vendors','categories'));

    }

    public function update(Request $request, Product $product)
    {

        $data = $request->all();

        if($request->hasFile('image')){

            $data['image'] = $request->file('image')->store('products','public');

        }

        $product->update($data);

        return redirect()->route('products.index')->with('success','Product Updated');

    }

    public function destroy(Product $product)
    {

        $product->delete();

        return redirect()->route('products.index');

    }

}

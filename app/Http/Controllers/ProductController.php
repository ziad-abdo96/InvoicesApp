<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Product;
use App\Models\Section;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $sections = Section::select('section_name', 'id')->get();
        $products = Product::with('section')->get();
        return view('products.index', compact('sections', 'products'));
    }



    public function store(StoreProductRequest $request)
    {
        Product::create([
            'product_name' => $request->product_name,
            'description'  => $request->description,
            'section_id'   => $request->section_id,
        ]);

        return redirect()->back()->with('success', 'تم اضافة المنتج بنجاح');
    }


    //to get products by section
    public function show($sectionId)
    {
        $products = Product::where('section_id', $sectionId)->get(['id', 'product_name']);
        return response()->json($products);
    }


    public function update(UpdateProductRequest $request, Product $product)
    {

        $product->update($request->only(['product_name', 'description', 'section_id']));

        return redirect()->back()->with('success', 'تم التعديل');
    }


    public function destroy(Product $product)
    {
        $product->delete();
        return back()->with('success', 'تم الحذف');
    }
}

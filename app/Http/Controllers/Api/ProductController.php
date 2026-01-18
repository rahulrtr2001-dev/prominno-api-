<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use PDF;

class ProductController extends Controller
{
    // public function addProduct(Request $request)
    // {
    //     // ✅ Validation
    //     $request->validate([
    //         'name' => 'required|string',
    //         'description' => 'required|string',
    //         'brands' => 'required|array',
    //         'brands.*.name' => 'required|string',
    //         'brands.*.detail' => 'required|string',
    //         'brands.*.price' => 'required|numeric',
    //         'brands.*.image' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
    //     ]);

    //     // ✅ Authenticated seller
    //     $seller = $request->user();

    //     // ✅ Create Product FIRST
    //     $product = Product::create([
    //         'seller_id' => $seller->id,
    //         'name' => $request->name,
    //         'description' => $request->description,
    //     ]);

    //     // ✅ Create Brands with Image
    //     foreach ($request->brands as $index => $brandData) {

    //         if ($request->hasFile("brands.$index.image")) {
    //             $brandData['image'] = $request
    //                 ->file("brands.$index.image")
    //                 ->store('brands', 'public');
    //         }

    //         $product->brands()->create($brandData);
    //     }

    //     return response()->json([
    //         'message' => 'Product added successfully',
    //         'product' => $product->load('brands'),
    //     ], 201);
    // }


    public function addProduct(Request $request)
{
    $request->validate([
        'name' => 'required|string',
        'description' => 'required|string',
        'brands' => 'required|array',
        'brands.*.name' => 'required|string',
        'brands.*.detail' => 'required|string',
        'brands.*.price' => 'required|numeric',
        'brands.*.image' => 'nullable|image|mimes:jpg,png,jpeg|max:5120'
    ]);

    $seller = $request->user(); // Sanctum authenticated seller

    // ✅ Create product FIRST
    $product = Product::create([
        'seller_id' => $seller->id,
        'name' => $request->name,
        'description' => $request->description,
    ]);

    // ✅ Create brands
    foreach ($request->brands as $index => $brandData) {

        if ($request->hasFile("brands.$index.image")) {
            $path = $request->file("brands.$index.image")
                ->store('brands', 'public');

            $brandData['image'] = $path;
        }

        $product->brands()->create($brandData);
    }

    return response()->json([
        'status' => true,
        'message' => 'Product added successfully',
        'product' => $product->load('brands')
    ], 201);
}

    public function listProducts(Request $request)
    {
        $seller = $request->user();

        $products = Product::with('brands')
            ->where('seller_id', $seller->id)
            ->paginate(10);

        return response()->json($products);
    }

    public function deleteProduct(Request $request, $id)
    {
        $seller = $request->user();

        $product = Product::where('id', $id)
            ->where('seller_id', $seller->id)
            ->firstOrFail();

        $product->delete();

        return response()->json(['message' => 'Product deleted successfully']);
    }

    public function viewPdf($id)
    {
        $product = Product::with('brands')->findOrFail($id);
        $totalPrice = $product->brands->sum('price');

        $pdf = PDF::loadView('pdf.product', compact('product', 'totalPrice'));

        return $pdf->stream('product.pdf');
    }
}

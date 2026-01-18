<?php


namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class ProductController extends Controller
{
    /**
     * =========================
     * ADD PRODUCT (SELLER)
     * =========================
     */
    public function addProduct(Request $request)
    {
        try {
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

            // Create Product
            $product = Product::create([
                'seller_id' => $seller->id,
                'name' => $request->name,
                'description' => $request->description,
            ]);

            // Create Brands
            foreach ($request->brands as $index => $brandData) {

                if ($request->hasFile("brands.$index.image")) {
                    $brandData['image'] = $request
                        ->file("brands.$index.image")
                        ->store('brands', 'public');
                }

                $product->brands()->create($brandData);
            }

            return response()->json([
                'status' => true,
                'message' => 'Product added successfully',
                'data' => $product->load('brands')
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to add product',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * =========================
     * PRODUCT LIST (PAGINATION)
     * =========================
     */
    public function listProducts(Request $request)
    {
        try {
            $seller = $request->user();

            $products = Product::with('brands')
                ->where('seller_id', $seller->id)
                ->paginate(10);

            return response()->json([
                'status' => true,
                'message' => 'Product list fetched',
                'data' => $products
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Unable to fetch products'
            ], 500);
        }
    }

    /**
     * =========================
     * DELETE PRODUCT
     * =========================
     */
    public function deleteProduct(Request $request, $id)
    {
        try {
            $seller = $request->user();

            $product = Product::where('id', $id)
                ->where('seller_id', $seller->id)
                ->firstOrFail();

            $product->delete();

            return response()->json([
                'status' => true,
                'message' => 'Product deleted successfully'
            ], 200);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'status' => false,
                'message' => 'Product not found or unauthorized'
            ], 404);
        }
    }

    /**
     * =========================
     * VIEW PRODUCT PDF (SELLER ONLY)
     * =========================
     */
    public function viewPdf(Request $request, $id)
    {
        try {
            $seller = $request->user();

            $product = Product::with('brands')
                ->where('id', $id)
                ->where('seller_id', $seller->id)
                ->firstOrFail();

            $totalPrice = $product->brands->sum('price');

            $pdf = Pdf::loadView('pdf.product', [
                'product' => $product,
                'totalPrice' => $totalPrice
            ]);

            return $pdf->stream('product.pdf');

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'status' => false,
                'message' => 'Product not found or unauthorized'
            ], 404);
        }
    }
}



// namespace App\Http\Controllers\Api;

// use App\Http\Controllers\Controller;
// use Illuminate\Http\Request;
// use App\Models\Product;
// use PDF;

// class ProductController extends Controller
// {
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


//     public function addProduct(Request $request)
// {
//     $request->validate([
//         'name' => 'required|string',
//         'description' => 'required|string',
//         'brands' => 'required|array',
//         'brands.*.name' => 'required|string',
//         'brands.*.detail' => 'required|string',
//         'brands.*.price' => 'required|numeric',
//         'brands.*.image' => 'nullable|image|mimes:jpg,png,jpeg|max:5120'
//     ]);

//     $seller = $request->user(); // Sanctum authenticated seller

//     // ✅ Create product FIRST
//     $product = Product::create([
//         'seller_id' => $seller->id,
//         'name' => $request->name,
//         'description' => $request->description,
//     ]);

//     // ✅ Create brands
//     foreach ($request->brands as $index => $brandData) {

//         if ($request->hasFile("brands.$index.image")) {
//             $path = $request->file("brands.$index.image")
//                 ->store('brands', 'public');

//             $brandData['image'] = $path;
//         }

//         $product->brands()->create($brandData);
//     }

//     return response()->json([
//         'status' => true,
//         'message' => 'Product added successfully',
//         'product' => $product->load('brands')
//     ], 201);
// }

//     public function listProducts(Request $request)
//     {
//         $seller = $request->user();

//         $products = Product::with('brands')
//             ->where('seller_id', $seller->id)
//             ->paginate(10);

//         return response()->json($products);
//     }

//     public function deleteProduct(Request $request, $id)
//     {
//         $seller = $request->user();

//         $product = Product::where('id', $id)
//             ->where('seller_id', $seller->id)
//             ->firstOrFail();

//         $product->delete();

//         return response()->json(['message' => 'Product deleted successfully']);
//     }

//     public function viewPdf($id)
//     {
//         $product = Product::with('brands')->findOrFail($id);
//         $totalPrice = $product->brands->sum('price');

//         $pdf = PDF::loadView('pdf.product', compact('product', 'totalPrice'));

//         return $pdf->stream('product.pdf');
//     }
// }

<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use PDF;

class ProductController extends Controller
{
    // Show Add Product Form
    public function create()
    {
        return view('admin.add_product'); // Admin folder
    }

    // Store Product
    public function store(Request $request)
    {
        $request->validate([
            'product_name' => 'required|string|max:255',
            'product_description' => 'required|string',
            'brand_name.*' => 'required|string|max:255',
            'brand_detail.*' => 'required|string|max:255',
            'brand_price.*' => 'required|numeric|min:0',
            'brand_image.*' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $brandsData = [];

        // Loop through brand inputs
        foreach ($request->brand_name as $index => $name) {
            $brand = [
                'brand_name' => $name,
                'detail' => $request->brand_detail[$index] ?? null,
                'price' => $request->brand_price[$index] ?? 0,
            ];

            // Handle image upload
            if ($request->hasFile("brand_image.$index")) {
                $path = $request->file("brand_image.$index")->store('brands', 'public');
                $brand['image'] = $path;
            }

            $brandsData[] = $brand;
        }

        // Save product
        Product::create([
            'seller_id' => Auth::id(),
            'product_name' => $request->product_name,
            'product_description' => $request->product_description,
            'brands' => json_encode($brandsData),
            'brand_name'         => json_encode($name),
        ]);

       return redirect()->route('seller.dashboard')->with('success', 'Product added successfully');
    }

    // Show All Products (Seller specific)
    public function index()
    {
        $products = Product::where('seller_id', Auth::id())->latest()->paginate(10); // Paginated
        return view('admin.all_products', compact('products'));
    }

    // Show Product Details
    public function show($id)
    {
        $product = Product::findOrFail($id);
        $brands = json_decode($product->brands, true); // decode JSON
        $totalPrice = collect($brands)->sum('price');
        return view('admin.product_details', compact('product', 'brands', 'totalPrice'));
    }

    // Delete Product
 // Delete Product
public function destroy($id)
{
    $product = Product::findOrFail($id);

    // Decode brands safely
    $brands = json_decode($product->brands, true) ?? [];

    // Delete brand images if they exist
    foreach ($brands as $brand) {
        if (!empty($brand['image']) && file_exists(storage_path('app/public/' . $brand['image']))) {
            unlink(storage_path('app/public/' . $brand['image']));
        }
    }

    // Delete the product record
    $product->delete();

    return redirect()->route('seller.dashboard')->with('success', 'Product deleted successfully');
}
    // Generate PDF for Product
public function generatePDF($id)
{
    $product = Product::findOrFail($id);

    // Decode JSON safely; default to empty array if null
    $brands = json_decode($product->brands, true) ?? [];

    // Calculate total price
    $totalPrice = collect($brands)->sum('price');

    $pdf = PDF::loadView('admin.product_pdf', compact('product', 'brands', 'totalPrice'));
    return $pdf->stream("product_{$product->id}.pdf");
}

}
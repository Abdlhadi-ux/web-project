<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    private array $categories = [
        1 => 'Entry',
        2 => 'Mid-Range',
        3 => 'Ultra',
        4 => 'Workstation',
    ];

    // ── Dashboard ─────────────────────────────────────────────────
    public function dashboard()
    {
        $products = Product::with('category')->orderByDesc('id')->get();
        return view('admin.dashboard', [
            'products'   => $products,
            'categories' => $this->categories,
        ]);
    }

    // ── Add Product ───────────────────────────────────────────────
    public function store(Request $request)
    {
        $request->validate([
            'model_name'     => 'required|string|max:100|unique:products',
            'category_id'    => 'required|integer|in:1,2,3,4',
            'cpu'            => 'required|string|max:100',
            'gpu'            => 'required|string|max:100',
            'ram'            => 'nullable|string|max:60',
            'storage'        => 'nullable|string|max:100',
            'price'          => 'required|numeric|min:0.01',
            'old_price'      => 'nullable|numeric|min:0.01',
            'stock_quantity' => 'nullable|integer|min:0|max:9999',
            'is_featured'    => 'nullable|boolean',
            'image'          => 'nullable|image|max:5120|mimes:jpeg,png,webp',
        ]);

        // Handle image upload
        $imageUrl = null;
        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            $file     = $request->file('image');
            $ext      = $file->getClientOriginalExtension();
            $filename = 'pc_' . uniqid('', true) . '_' . bin2hex(random_bytes(4)) . '.' . $ext;

            // Store in public/uploads/
            $file->move(public_path('uploads'), $filename);
            $imageUrl = 'uploads/' . $filename;
        }

        $product = Product::create([
            'model_name'     => $request->model_name,
            'category_id'    => $request->category_id,
            'cpu'            => $request->cpu,
            'gpu'            => $request->gpu,
            'ram'            => $request->ram ?? '',
            'storage'        => $request->storage ?? '',
            'price'          => $request->price,
            'old_price'      => $request->old_price ?: null,
            'stock_quantity' => $request->stock_quantity ?? 0,
            'is_featured'    => $request->boolean('is_featured'),
            'image_url'      => $imageUrl,
        ]);

        return redirect()->route('admin.dashboard')
            ->with('success', "Product \"{$product->model_name}\" added (ID #{$product->id}).");
    }

    // ── Delete Product ────────────────────────────────────────────
    public function destroy(int $id)
    {
        $product = Product::findOrFail($id);
        $name    = $product->model_name;
        $product->delete();

        return redirect()->route('admin.dashboard')
            ->with('success', "Product \"{$name}\" deleted successfully.");
    }
}
